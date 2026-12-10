<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Đồng bộ khóa site_email sang hocvientheq@gmail.com để khớp 100% NAP với 7 kênh Social Entity.
     */
    public function up(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        Setting::updateOrCreate(
            ['key' => 'site_email'],
            ['label' => 'Email Liên Hệ', 'value' => 'hocvientheq@gmail.com']
        );
    }

    /**
     * Hoàn tác site_email về giá trị mặc định cũ để đảm bảo rollback an toàn.
     */
    public function down(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        Setting::updateOrCreate(
            ['key' => 'site_email'],
            ['label' => 'Email Liên Hệ', 'value' => 'contact@theq.vn']
        );
    }
};
