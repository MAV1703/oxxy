<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Токен для уникальных ссылок
            $table->uuid('token')->unique()->nullable()->after('id');
            
            // Флаг отмены заказа (по умолчанию false)
            $table->boolean('is_cancelled')->default(false)->after('status_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['token', 'is_cancelled']);
        });
    }
};