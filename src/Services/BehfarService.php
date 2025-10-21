<?php

namespace IAliReza\BehfarPayment\Services;

use Exception;
use GuzzleHttp\Client;
use IAliReza\BehfarPayment\Contracts\BehfarInterface;
use IAliReza\BehfarPayment\Exceptions\BehfarException;
use IAliReza\BehfarPayment\Models\BehfarTransaction;
use Illuminate\Support\Facades\Log;

class BehfarService implements BehfarInterface
{
    protected $client;
    protected $config;

    public function __construct()
    {
        $this->config = config('behfar');

        $this->client = new Client([
            'base_uri' => $this->config['base_url'],
            'timeout' => $this->config['timeout'],
            'verify' => $this->config['verify_ssl'],
            'headers' => [
                'Authorization' => 'Bearer ' . $this->config['token'],
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ]);
    }

    public function init(array $sections, string $redirectUrl)
    {
        $payload = [
            'sections' => $sections,
            'redirectUrl' => $redirectUrl,
        ];

        try {
            $response = $this->client->post('/bipg/merchant/Init', [
                'json' => $payload
            ]);

            $data = json_decode($response->getBody(), true);

            // ذخیره تراکنش
            BehfarTransaction::create([
                'bipg_payment_id' => $data['bipgPaymentId'],
                'terminal_id' => $sections[0]['terminalId'],
                'amount' => $sections[0]['amount'],
                'status' => 'initiated',
                'resp_code' => $data['respCode'],
                'description' => $data['desc'],
            ]);

            // ساخت لینک پرداخت
            if (!$data['failed']) {
                $data['payment_url'] = $this->config['cpg_url'] . '/bipg?bipgPaymentId=' . $data['bipgPaymentId'];
            }

            return $data;

        } catch (Exception $e) {
            Log::error('Behfar Init Error: ' . $e->getMessage());
            throw new BehfarException('Initialization failed: ' . $e->getMessage());
        }
    }

    public function verify(string $bipgPaymentId)
    {
        try {
            $response = $this->client->post('/bipg/merchant/Verify', [
                'json' => ['bipgPaymentID' => $bipgPaymentId]
            ]);

            $data = json_decode($response->getBody(), true);

            // آپدیت وضعیت تراکنش
            $transaction = BehfarTransaction::where('bipg_payment_id', $bipgPaymentId)->first();
            if ($transaction) {
                $transaction->update([
                    'status' => 'verified',
                    'resp_code' => $data['respCode'],
                    'description' => $data['desc'],
                    'original_amount' => $data['originalAmount'] ?? null,
                    'paid_amount' => $data['paidAmount'] ?? null,
                ]);
            }

            return $data;

        } catch (Exception $e) {
            Log::error('Behfar Verify Error: ' . $e->getMessage());
            throw new BehfarException('Verification failed: ' . $e->getMessage());
        }
    }

    public function settle(string $bipgPaymentId)
    {
        return $this->finalizeTransaction($bipgPaymentId, 'settle');
    }

    protected function finalizeTransaction(string $bipgPaymentId, string $action)
    {
        $endpoint = $action === 'settle' ? '/bipg/merchant/Settle' : '/bipg/merchant/Reverse';

        try {
            $response = $this->client->post($endpoint, [
                'json' => ['bipgPaymentID' => $bipgPaymentId]
            ]);

            $data = json_decode($response->getBody(), true);

            // آپدیت وضعیت تراکنش
            $transaction = BehfarTransaction::where('bipg_payment_id', $bipgPaymentId)->first();
            if ($transaction) {
                $transaction->update([
                    'status' => $action,
                    'resp_code' => $data['respCode'],
                    'description' => $data['desc'],
                ]);
            }

            return $data;

        } catch (Exception $e) {
            Log::error("Behfar {$action} Error: " . $e->getMessage());
            throw new BehfarException(ucfirst($action) . ' failed: ' . $e->getMessage());
        }
    }

    public function reverse(string $bipgPaymentId)
    {
        return $this->finalizeTransaction($bipgPaymentId, 'reverse');
    }
}
