<?php

use App\Models\Article;
use App\Models\User;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\BuildingSeeder;
use Database\Seeders\FacilityItemSeeder;
use Database\Seeders\RoomSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('redirects guests from admin news panel to admin login', function (): void {
    $this->get(route('admin.articles.index'))
        ->assertRedirect(route('admin.login'));

    $this->get(route('admin.articles.create'))
        ->assertRedirect(route('admin.login'));
});

it('forbids non-admin users from accessing admin news panel and logging into admin', function (): void {
    $user = User::factory()->create([
        'is_admin' => false,
        'password' => bcrypt('secret1234'),
    ]);

    $this->post(route('admin.login.store'), [
        'email' => $user->email,
        'password' => 'secret1234',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();

    $this->actingAs($user)
        ->get(route('admin.articles.index'))
        ->assertForbidden();
});

it('allows an admin to log in, create with cover image, edit, toggle publish, delete, and log out', function (): void {
    Storage::fake('public');

    $admin = User::factory()->create([
        'email' => 'admin@smknutasikmalaya.sch.id',
        'password' => bcrypt('admin-pass-123'),
    ]);
    $admin->is_admin = true;
    $admin->save();

    $this->post(route('admin.login.store'), [
        'email' => 'admin@smknutasikmalaya.sch.id',
        'password' => 'admin-pass-123',
    ])->assertRedirect(route('admin.articles.index'));

    $this->assertAuthenticatedAs($admin);

    $this->actingAs($admin)
        ->get(route('admin.articles.index'))
        ->assertSuccessful()
        ->assertSee('Admin Portal Berita');

    $cover = UploadedFile::fake()->image('kegiatan.jpg', 800, 500);

    $this->actingAs($admin)
        ->post(route('admin.articles.store'), [
            'title' => 'Pengumuman PPDB 2027/2028',
            'category' => 'ppdb',
            'excerpt' => 'Pendaftaran gelombang awal dibuka.',
            'content' => "Paragraf pertama pengumuman.\n\nParagraf kedua detail syarat.",
            'image' => $cover,
            'is_published' => '1',
        ])
        ->assertRedirect(route('admin.articles.index'));

    $article = Article::query()->where('title', 'Pengumuman PPDB 2027/2028')->firstOrFail();

    expect($article->is_published)->toBeTrue();
    expect($article->image_path)->not->toBeNull();
    Storage::disk('public')->assertExists($article->image_path);

    $this->actingAs($admin)
        ->put(route('admin.articles.update', $article), [
            'title' => 'Pengumuman PPDB 2027/2028 Diperbarui',
            'category' => 'pengumuman',
            'content' => 'Konten telah diperbarui oleh admin.',
            'is_published' => '1',
        ])
        ->assertRedirect(route('admin.articles.index'));

    $article->refresh();
    expect($article->title)->toBe('Pengumuman PPDB 2027/2028 Diperbarui');
    expect($article->category)->toBe('pengumuman');

    $this->actingAs($admin)
        ->patch(route('admin.articles.toggle-publish', $article))
        ->assertRedirect();

    $article->refresh();
    expect($article->is_published)->toBeFalse();

    $oldImage = $article->image_path;

    $this->actingAs($admin)
        ->delete(route('admin.articles.destroy', $article))
        ->assertRedirect(route('admin.articles.index'));

    $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    Storage::disk('public')->assertMissing($oldImage);

    $this->actingAs($admin)
        ->post(route('admin.logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});

it('shows only published articles to the public while allowing admin draft preview', function (): void {
    $this->seed([BuildingSeeder::class, RoomSeeder::class, FacilityItemSeeder::class, ArticleSeeder::class]);

    $draft = Article::factory()->draft()->create([
        'title' => 'Draft Rahasia Sekolah',
        'slug' => 'draft-rahasia-sekolah',
    ]);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Berita Sekolah Terbaru')
        ->assertSee('KSP 2026/2027')
        ->assertDontSee('Draft Rahasia Sekolah');

    $this->get(route('news.index'))
        ->assertSuccessful()
        ->assertSee('Portal Berita')
        ->assertDontSee('Draft Rahasia Sekolah');

    $this->get(route('news.show', $draft))
        ->assertNotFound();

    $admin = User::factory()->create();
    $admin->is_admin = true;
    $admin->save();

    $this->actingAs($admin)
        ->get(route('news.show', $draft))
        ->assertSuccessful()
        ->assertSee('Draft Rahasia Sekolah')
        ->assertSee('Mode Pratinjau Admin');
});
