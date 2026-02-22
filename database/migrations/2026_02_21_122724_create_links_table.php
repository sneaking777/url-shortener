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
        Schema::create('links', function (Blueprint $table) {
            $table->id()->comment('Идентификатор');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->comment('Идентификатор пользователя');                                                                                                                                   
            $table->string('code', 10)->unique()->comment('Короткий код');                                                                                                                                                            
            $table->text('original_url')->comment('Оригинальный URL');
            $table->timestamp('expires_at')->nullable()->comment('Срок действия');            
            $table->timestamps();
            $table->comment('Ссылки');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('links');
    }
};
