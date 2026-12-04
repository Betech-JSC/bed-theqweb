<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media_files', function (Blueprint $table) {
            // Lưu dữ liệu ảnh nén WebP dạng Base64 để tồn tại bền vững trên Vercel Container
            $table->longText('content_base64')->nullable()->after('size');
        });
    }

    public function down(): void
    {
        Schema::table('media_files', function (Blueprint $table) {
            $table->dropColumn('content_base64');
        });
    }
};
