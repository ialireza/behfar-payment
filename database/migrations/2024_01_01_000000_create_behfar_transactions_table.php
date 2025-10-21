<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('behfar_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('bipg_payment_id');
            $table->integer('terminal_id');
            $table->bigInteger('amount');
            $table->bigInteger('original_amount')->nullable();
            $table->bigInteger('paid_amount')->nullable();
            $table->string('status');
            $table->integer('resp_code');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('bipg_payment_id');
            $table->index('terminal_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('behfar_transactions');
    }
};
