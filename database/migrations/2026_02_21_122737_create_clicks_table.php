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
        Schema::create('clicks', function (Blueprint $table) {
            $table->id()->comment('Идентификатор');
            $table->foreignId('link_id')->constrained()->cascadeOnDelete()->comment('Идентификатор ссылки');
            $table->string('ip_address', 45)->comment('IP-адрес');
            $table->string('user_agent', 500)->comment('Браузер');
            $table->string('referer', 500)->nullable()->comment('Откуда пришёл');
            $table->timestamp('clicked_at')->comment('Время клика');            
            $table->comment('Клики по ссылкам');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clicks');
    }
};
