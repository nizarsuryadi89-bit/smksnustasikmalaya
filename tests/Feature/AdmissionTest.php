<?php

use App\Models\Admission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the SPMB open registration headline on the landing page', function (): void {
    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('sudah mulai menerima pendaftaran murid baru')
        ->assertSee('Daftar Sekarang')
        ->assertSee(route('spmb.index'));
});

it('allows a prospective student to register online and view their printable receipt', function (): void {
    $this->get(route('spmb.index'))
        ->assertSuccessful()
        ->assertSee('Formulir Pendaftaran Online')
        ->assertSee('PPLG / Rekayasa Perangkat Lunak');

    $response = $this->post(route('spmb.store'), [
        'major' => 'pplg',
        'full_name' => 'Rizki Pratama',
        'nisn' => '0012345678',
        'gender' => 'L',
        'birth_place' => 'Tasikmalaya',
        'birth_date' => '2011-05-14',
        'origin_school' => 'SMPN 1 Tasikmalaya',
        'parent_name' => 'Budi Santoso',
        'phone' => '081234567890',
        'address' => 'Jl. Argasari No. 10, Tasikmalaya',
        'status' => 'diterima',
    ]);

    $response->assertRedirect(route('spmb.success'));

    $admission = Admission::query()->where('full_name', 'Rizki Pratama')->firstOrFail();

    expect($admission->status)->toBe('menunggu');
    expect($admission->registration_number)->toStartWith('SPMB-');

    $this->get(route('spmb.success'))
        ->assertSuccessful()
        ->assertSee($admission->registration_number)
        ->assertSee('Rizki Pratama')
        ->assertSee('Cetak Bukti');
});

it('validates SPMB registration fields properly', function (): void {
    $this->post(route('spmb.store'), [
        'major' => 'invalid-major',
        'nisn' => 'abc',
        'gender' => 'X',
    ])->assertSessionHasErrors([
        'major',
        'full_name',
        'nisn',
        'gender',
        'birth_place',
        'birth_date',
        'origin_school',
        'parent_name',
        'phone',
        'address',
    ]);
});

it('allows status lookup only with matching registration number and birth date without leaking private phone or address', function (): void {
    $admission = Admission::factory()->create([
        'registration_number' => 'SPMB-2026-0042',
        'full_name' => 'Siti Aisyah',
        'birth_date' => '2011-08-20',
        'phone' => '089911223344',
        'address' => 'Alamat Rahasia Nomor 99',
        'status' => 'diterima',
        'admin_notes' => 'Silakan daftar ulang hari Senin.',
    ]);

    $this->post(route('spmb.status'), [
        'registration_number' => 'SPMB-2026-0042',
        'birth_date' => '2010-01-01',
    ])->assertSuccessful()
        ->assertSee('Data pendaftaran tidak ditemukan')
        ->assertDontSee('Siti Aisyah')
        ->assertDontSee('089911223344');

    $this->post(route('spmb.status'), [
        'registration_number' => 'SPMB-2026-0042',
        'birth_date' => '2011-08-20',
    ])->assertSuccessful()
        ->assertSee('Siti Aisyah')
        ->assertSee('Diterima')
        ->assertSee('Silakan daftar ulang hari Senin.')
        ->assertDontSee('089911223344')
        ->assertDontSee('Alamat Rahasia Nomor 99');
});

it('protects admin SPMB routes and allows admin to verify, export CSV, and delete applicants', function (): void {
    $admission = Admission::factory()->create([
        'registration_number' => 'SPMB-2026-0001',
        'full_name' => '=Formula Name',
        'major' => 'tbsm',
    ]);

    $this->get(route('admin.admissions.index'))
        ->assertRedirect(route('admin.login'));

    $regularUser = User::factory()->create();
    $this->actingAs($regularUser)
        ->get(route('admin.admissions.index'))
        ->assertForbidden();

    $admin = User::factory()->create();
    $admin->is_admin = true;
    $admin->save();

    $this->actingAs($admin)
        ->get(route('admin.admissions.index'))
        ->assertSuccessful()
        ->assertSee('SPMB-2026-0001');

    $this->actingAs($admin)
        ->patch(route('admin.admissions.update-status', $admission), [
            'status' => 'diverifikasi',
            'admin_notes' => 'Berkas lengkap.',
        ])->assertRedirect(route('admin.admissions.show', $admission));

    expect($admission->fresh()->status)->toBe('diverifikasi');

    $export = $this->actingAs($admin)
        ->get(route('admin.admissions.export'));

    $export->assertSuccessful()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');

    expect($export->streamedContent())->toContain("'=Formula Name");

    $this->actingAs($admin)
        ->delete(route('admin.admissions.destroy', $admission))
        ->assertRedirect(route('admin.admissions.index'));

    $this->assertDatabaseMissing('admissions', ['id' => $admission->id]);
});
