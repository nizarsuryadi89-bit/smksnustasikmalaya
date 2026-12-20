<?php

use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\BuildingSeeder;
use Database\Seeders\FacilityItemSeeder;
use Database\Seeders\RoomSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('redirects guests and forbids non-admins from the hero editor', function (): void {
    $this->get(route('admin.hero.edit'))
        ->assertRedirect(route('admin.login'));

    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.hero.edit'))
        ->assertForbidden();
});

it('allows an admin to update, reflect on landing page, and reset the hero header', function (): void {
    Storage::fake('public');
    $this->seed([BuildingSeeder::class, RoomSeeder::class, FacilityItemSeeder::class]);

    $admin = User::factory()->create();
    $admin->is_admin = true;
    $admin->save();

    $banner = UploadedFile::fake()->image('hero-baru.jpg', 1280, 720);

    $this->actingAs($admin)
        ->put(route('admin.hero.update'), [
            'hero_eyebrow' => 'SPMB 2027/2028 Dibuka',
            'hero_title' => 'Sekolah Vokasi Unggul Tasikmalaya',
            'hero_highlight' => 'Unggul',
            'hero_description' => 'Pendaftaran siswa baru gelombang pertama telah dibuka secara resmi.',
            'hero_badge_title' => 'Gelombang 1',
            'hero_badge_subtitle' => 'Januari – Maret 2027',
            'hero_image' => $banner,
        ])
        ->assertRedirect(route('admin.hero.edit'));

    $storedPath = SiteSetting::query()->where('key', 'hero_image_path')->value('value');
    expect($storedPath)->not->toBeNull();
    Storage::disk('public')->assertExists($storedPath);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('SPMB 2027/2028 Dibuka')
        ->assertSee('<span>Unggul</span>', false)
        ->assertSee('Pendaftaran siswa baru gelombang pertama telah dibuka secara resmi.')
        ->assertSee('Gelombang 1')
        ->assertSee('Januari – Maret 2027');

    $this->actingAs($admin)
        ->delete(route('admin.hero.reset'))
        ->assertRedirect(route('admin.hero.edit'));

    Storage::disk('public')->assertMissing($storedPath);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('hero-smks-nu.webp')
        ->assertSee('<span>BAIK</span>', false);
});
