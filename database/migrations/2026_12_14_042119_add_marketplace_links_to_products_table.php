<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('tokopedia_url', 500)->nullable()->after('image');
            $table->string('shopee_url', 500)->nullable()->after('tokopedia_url');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['tokopedia_url', 'shopee_url']);
        });
    }
};