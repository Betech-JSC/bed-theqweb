<?php

use App\Models\Article;
use App\Models\Author;
use App\Models\User;

it('renders wave-1 semantic html and public cache headers on homepage', function () {
    $author = Author::create(['name' => 'Master Test', 'slug' => 'master-test']);
    Article::create([
        'title' => 'Lộ trình học spa chuẩn y khoa',
        'slug' => 'lo-trinh-hoc-spa-test',
        'description' => 'Mô tả ngắn chuẩn SEO',
        'content' => '<p>NOI_DUNG_CHI_TIET_KHONG_TAI_O_TRANG_CHU</p>',
        'author_id' => $author->id,
        'status' => 'published',
    ]);

    $response = $this->get('/');

    $response->assertStatus(200)
        ->assertSee('<h1>Học Viện Đào Tạo Spa &amp; Thẩm Mỹ Quốc Tế TheQ</h1>', false)
        ->assertSee('/tin-tuc/lo-trinh-hoc-spa-test', false)
        ->assertSee('inertia="canonical"', false)
        ->assertSee('inertia="description"', false)
        ->assertDontSee('NOI_DUNG_CHI_TIET_KHONG_TAI_O_TRANG_CHU', false);

    expect($response->headers->get('Cache-Control'))->toContain('public', 's-maxage=300');
    expect($response->headers->get('Vary'))->toContain('X-Inertia');
    expect($response->headers->getCookies())->toHaveCount(0);
    expect($response->headers->has('Set-Cookie'))->toBeFalse();
});

it('redirects /tin-tuc to homepage with 301', function () {
    $this->get('/tin-tuc')->assertStatus(301)->assertRedirect('/');
});

it('renders wave-1 article body and author meta without duplicate canonicals', function () {
    $author = Author::create(['name' => 'ThS Minh Thư', 'slug' => 'minh-thu-test']);
    Article::create([
        'title' => 'Học phí spa trọn gói',
        'slug' => 'hoc-phi-spa-test',
        'description' => 'Chi tiết bảng giá',
        'content' => '<h2>Học phí trọn gói</h2><p>Nội dung bài viết đầy đủ cho Googlebot.</p>',
        'author_id' => $author->id,
        'status' => 'published',
    ]);

    $articleRes = $this->get('/tin-tuc/hoc-phi-spa-test');
    $articleRes->assertStatus(200)
        ->assertSee('<h1>Học phí spa trọn gói</h1>', false)
        ->assertSee('Nội dung bài viết đầy đủ cho Googlebot.', false)
        ->assertSee('/tin-tuc/hoc-phi-spa-test', false);
    expect($articleRes->headers->get('Cache-Control'))->toContain('public', 's-maxage=300');

    $authorRes = $this->get('/tac-gia/minh-thu-test');
    $authorRes->assertStatus(200)
        ->assertSee('<h1>ThS Minh Thư</h1>', false)
        ->assertSee('inertia="description"', false)
        ->assertSee('inertia="canonical"', false);
});

it('excludes /tin-tuc and empty authors from sitemap.xml', function () {
    $activeAuthor = Author::create(['name' => 'Tác giả có bài', 'slug' => 'tac-gia-co-bai']);
    Author::create(['name' => 'Tác giả rỗng', 'slug' => 'tac-gia-rong']);
    Article::create([
        'title' => 'Bài viết hợp lệ',
        'slug' => 'bai-viet-hop-le',
        'content' => '<p>Nội dung</p>',
        'author_id' => $activeAuthor->id,
        'status' => 'published',
    ]);

    $response = $this->get('/sitemap.xml');

    $response->assertStatus(200)
        ->assertSee('/tin-tuc/bai-viet-hop-le', false)
        ->assertSee('/tac-gia/tac-gia-co-bai', false)
        ->assertDontSee('/tin-tuc</loc>', false)
        ->assertDontSee('/tac-gia/tac-gia-rong</loc>', false);
    expect($response->headers->get('Cache-Control'))->toContain('public');
});

it('never caches inertia xhr requests or authenticated admin requests', function () {
    $inertiaRes = $this->withHeaders(['X-Inertia' => 'true'])->get('/');
    expect((string) $inertiaRes->headers->get('Cache-Control'))->not->toContain('s-maxage=300');

    $user = User::factory()->create();
    $authRes = $this->actingAs($user)->get('/');
    expect((string) $authRes->headers->get('Cache-Control'))->not->toContain('s-maxage=300');
});

it('enriches seo articles with faq section while preserving uploaded image and supports rollback', function () {
    $this->get('/')->assertSee('<html lang="vi">', false);

    $article = Article::create([
        'title' => 'Lộ trình học spa',
        'slug' => 'lo-trinh-hoc-nghe-spa-cho-nguoi-moi',
        'image' => '/uploads/db/26/giu-nguyen-anh.webp',
        'content' => '<p>Bước 1 $\rightarrow$ Bước 2</p>',
        'status' => 'published',
    ]);

    $migration = require database_path('migrations/2026_12_09_000001_upgrade_seo_articles_faq_and_brand_settings.php');
    $migration->up();

    $article->refresh();
    expect($article->image)->toBe('/uploads/db/26/giu-nguyen-anh.webp');
    expect($article->content)->toContain('→', 'seo-deep-dive')->not->toContain('$\rightarrow$');
    expect(\App\Models\Setting::where('key', 'footer_brand_desc')->value('value'))->toContain('Học Viện Đào Tạo Spa');

    $migration->down();
    expect($article->refresh()->content)->not->toContain('seo-deep-dive');
});

it('syncs site_email nap setting to hocvientheq@gmail.com and supports rollback', function () {
    expect(\App\Models\Setting::where('key', 'site_email')->value('value'))->toBe('hocvientheq@gmail.com');

    $migration = require database_path('migrations/2026_12_09_000002_sync_nap_email_and_social_settings.php');
    $migration->down();
    expect(\App\Models\Setting::where('key', 'site_email')->value('value'))->toBe('contact@theq.vn');

    $migration->up();
    expect(\App\Models\Setting::where('key', 'site_email')->value('value'))->toBe('hocvientheq@gmail.com');
});
