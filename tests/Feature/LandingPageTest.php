<?php

use Database\Seeders\BuildingSeeder;
use Database\Seeders\FacilityItemSeeder;
use Database\Seeders\RoomSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders the SMKS NU Tasikmalaya landing page with official KSP 2026/2027 data and 3D campus link', function (): void {
    $this->seed([BuildingSeeder::class, RoomSeeder::class, FacilityItemSeeder::class]);

    $response = $this->get(route('home'));

    $response->assertSuccessful()
        ->assertSee('SMKS NU TASIKMALAYA')
        ->assertSee('20253319')
        ->assertSee('242')
        ->assertSee('BAIK')
        ->assertSee('2028')
        ->assertSee('Rekayasa Perangkat Lunak')
        ->assertSee('Teknik Sepeda Motor')
        ->assertSee('PT. Kianos Multi Solusindo')
        ->assertSee('PT. Astra Honda Motor')
        ->assertSee('UMB Smart City Hackathon 2024')
        ->assertSee('0265 313275')
        ->assertSee('smknu.tasikmalayakota@gmail.com')
        ->assertSee('Drs. H. Aceng Mubarok, M.Pd.')
        ->assertSee('Ade Hanifah, S.Pd., Gr.')
        ->assertSee('Nizar Suryadi, S.T., Gr.')
        ->assertSee('Siti Nurhalimah, S.IP., M.H.')
        ->assertSee('guru-01.webp')
        ->assertSee('hero-smks-nu.webp')
        ->assertSee('5.202 JP')
        ->assertSee('Permendikbudristek No. 12 Tahun 2024')
        ->assertSee('Aswaja An-Nahdliyah')
        ->assertSee('Internet of Things (IoT)')
        ->assertSee('Pengelolaan Manajemen Bengkel')
        ->assertSee('53%')
        ->assertSee('https://nurasi.com')
        ->assertSee('Masuk Siswa')
        ->assertSee('Masuk Guru')
        ->assertDontSee('7440744647200012')
        ->assertDontSee('081320752589')
        ->assertSee(route('campus.index'));
});

it('exposes official school NPSN metadata from the campus api', function (): void {
    $this->seed([BuildingSeeder::class, RoomSeeder::class]);

    $this->getJson(route('api.campus'))
        ->assertSuccessful()
        ->assertJsonPath('school.npsn', '20253319')
        ->assertJsonPath('school.phone', '0265 313275')
        ->assertJsonPath('school.email', 'smknu.tasikmalayakota@gmail.com');
});

it('serves the 3D digital twin campus page at /campus-3d with a link back home', function (): void {
    $this->seed([BuildingSeeder::class, RoomSeeder::class]);

    $response = $this->get(route('campus.index'));

    $response->assertSuccessful()
        ->assertSee('SMKS NU TASIKMALAYA')
        ->assertSee('Inspeksi Gerbang')
        ->assertSee(route('home'));
});
