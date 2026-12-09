<?php

use App\Models\Article;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nâng cấp chiều sâu + 30 câu FAQ đuôi dài cho 10 bài SEO (giữ nguyên 100% cột image/views)
     * và đồng bộ các khóa settings thương hiệu Học Viện Đào Tạo Spa TheQ.
     */
    public function up(): void
    {
        if (Schema::hasTable('articles')) {
            $upgrades = array_merge(
                require database_path('data/seo_faq_upgrades_part1.php'),
                require database_path('data/seo_faq_upgrades_part2.php')
            );

            foreach (Article::where('content', 'like', '%\rightarrow%')->get() as $art) {
                Article::where('id', $art->id)->update([
                    'content' => str_replace('$\rightarrow$', '→', (string) $art->content),
                ]);
            }

            foreach ($upgrades as $slug => $deepDiveHtml) {
                $article = Article::where('slug', $slug)->first();
                if (!$article) {
                    continue;
                }
                $base = str_replace('$\rightarrow$', '→', (string) $article->content);
                $clean = preg_replace('/<section class="seo-deep-dive">[\s\S]*?<\/section>/i', '', $base) ?? $base;

                // Chỉ cập nhật cột content và updated_at, tuyệt đối không ghi đè cột image hoặc views
                Article::where('id', $article->id)->update([
                    'content' => $clean . $deepDiveHtml,
                    'updated_at' => now(),
                ]);
            }
        }

        if (Schema::hasTable('settings')) {
            $brandSettings = [
                'footer_brand_desc' => [
                    'label' => 'Mô Tả Thương Hiệu Footer',
                    'value' => 'Học Viện Đào Tạo Spa & Thẩm Mỹ Quốc Tế TheQ chuyên đào tạo nghề Chăm sóc da, Phun xăm thẩm mỹ, Massage trị liệu và Quản lý Spa chuẩn y khoa, cam kết 100% việc làm.',
                ],
                'blog_topbar_text' => [
                    'label' => 'Dòng Chữ Topbar Blog',
                    'value' => 'Học Viện Đào Tạo Spa & Thẩm Mỹ Quốc Tế TheQ | Cẩm Nang Nghề Spa',
                ],
                'blog_hero_breadcrumb' => [
                    'label' => 'Breadcrumb Hero Blog',
                    'value' => 'Cẩm Nang Đào Tạo Nghề Spa',
                ],
                'blog_hero_title' => [
                    'label' => 'Tiêu Đề Hero Blog',
                    'value' => 'Học Viện Đào Tạo Spa & Thẩm Mỹ Quốc Tế TheQ',
                ],
                'blog_hero_desc' => [
                    'label' => 'Mô Tả Hero Blog',
                    'value' => 'Chuyên trang chia sẻ lộ trình học nghề Spa, kỹ thuật Chăm sóc da, Massage trị liệu, Phun xăm thẩm mỹ và Kinh nghiệm mở Spa chuẩn y khoa cam kết 100% việc làm.',
                ],
            ];

            foreach ($brandSettings as $key => $item) {
                Setting::updateOrCreate(['key' => $key], ['value' => $item['value'], 'label' => $item['label']]);
            }
        }
    }

    /**
     * Hoàn tác sạch khối seo-deep-dive mà không làm mất nội dung gốc hay ảnh bài viết.
     */
    public function down(): void
    {
        if (!Schema::hasTable('articles')) {
            return;
        }

        foreach (Article::where('content', 'like', '%seo-deep-dive%')->get() as $article) {
            $restored = preg_replace('/<section class="seo-deep-dive">[\s\S]*?<\/section>/i', '', (string) $article->content);
            Article::where('id', $article->id)->update(['content' => $restored]);
        }
    }
};
