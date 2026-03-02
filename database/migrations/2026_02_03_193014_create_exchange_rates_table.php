<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->string('base_currency_code', 3);
            $table->string('quote_currency_code', 3);
            $table->date('rate_date');
            $table->decimal('rate', 18, 8);
            $table->string('source')->default('exchangeratesapi');
            $table->timestamps();

            $table->unique(['base_currency_code', 'quote_currency_code', 'rate_date'], 'ex_rates_base_quote_date_uq');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exchange_rates');
    }
};
