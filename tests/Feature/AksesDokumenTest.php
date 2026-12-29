<?php

use App\Models\Dokumen;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function akunAksesDokumen(string $peran): User
{
    $user = User::factory()->create();
    $user->role = $peran;
    $user->save();

    return $user;
}

test('tamu dialihkan ke halaman login', function () {
    $this->get('/dokumen')->assertRedirect('/login');
});

test('pembaca dapat melihat daftar dokumen', function () {
    $this->actingAs(akunAksesDokumen('pembaca'))
        ->get('/dokumen')
        ->assertOk();
});

test('pembaca dilarang membuka form tambah dokumen', function () {
    $this->actingAs(akunAksesDokumen('pembaca'))
        ->get('/dokumen/create')
        ->assertForbidden();
});

test('admin dapat membuka form tambah dokumen', function () {
    $this->actingAs(akunAksesDokumen('admin'))
        ->get('/dokumen/create')
        ->assertOk();
});

test('pembaca dilarang menyimpan dokumen sehingga data tidak berubah', function () {
    $kategori = Kategori::create(['nama' => 'Akademik']);

    $this->actingAs(akunAksesDokumen('pembaca'))
        ->post(route('dokumen.store'), [
            'nomor' => 'DK003',
            'judul' => 'Dokumen Larangan',
            'kategori_id' => $kategori->id,
        ])
        ->assertForbidden();

    expect(Dokumen::count())->toBe(0);
});
