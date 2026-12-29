<?php

use App\Models\Dokumen;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function akunPeranDokumen(string $peran): User
{
    $user = User::factory()->create();
    $user->role = $peran;
    $user->save();

    return $user;
}

beforeEach(function (): void {
    $akademik = Kategori::create(['nama' => 'Akademik']);
    $operasional = Kategori::create(['nama' => 'Operasional']);

    Dokumen::create([
        'nomor' => 'DK001',
        'judul' => 'Panduan Praktikum',
        'kategori_id' => $akademik->id,
    ]);

    Dokumen::create([
        'nomor' => 'DK002',
        'judul' => 'SOP Laboratorium',
        'kategori_id' => $operasional->id,
    ]);
});

test('admin mencari SOP hanya mendapat DK002 dan melihat kolom aksi', function () {
    $this->actingAs(akunPeranDokumen('admin'))
        ->get(route('dokumen.index', ['cari' => 'SOP']))
        ->assertOk()
        ->assertSee('DK002')
        ->assertDontSee('DK001')
        ->assertSee('Aksi');
});

test('pembaca mencari SOP hanya mendapat DK002 tanpa kolom aksi', function () {
    $this->actingAs(akunPeranDokumen('pembaca'))
        ->get(route('dokumen.index', ['cari' => 'SOP']))
        ->assertOk()
        ->assertSee('DK002')
        ->assertDontSee('DK001')
        ->assertDontSee('Aksi');
});

test('filter kategori Operasional menampilkan dokumen pada kategori tersebut', function () {
    $operasional = Kategori::where('nama', 'Operasional')->firstOrFail();

    $this->actingAs(akunPeranDokumen('pembaca'))
        ->get(route('dokumen.index', ['kategori_id' => $operasional->id]))
        ->assertOk()
        ->assertSee('DK002')
        ->assertDontSee('DK001');
});

test('pencarian dan filter kategori dapat digabung', function () {
    $operasional = Kategori::where('nama', 'Operasional')->firstOrFail();

    $this->actingAs(akunPeranDokumen('admin'))
        ->get(route('dokumen.index', ['cari' => 'SOP', 'kategori_id' => $operasional->id]))
        ->assertOk()
        ->assertSee('DK002')
        ->assertDontSee('DK001');
});

test('pencarian tanpa hasil menampilkan pesan dokumen tidak ditemukan', function () {
    $this->actingAs(akunPeranDokumen('pembaca'))
        ->get(route('dokumen.index', ['cari' => 'TidakAda']))
        ->assertOk()
        ->assertSee('Dokumen tidak ditemukan.')
        ->assertDontSee('DK001');
});

test('kategori_id yang tidak ada ditolak oleh validasi', function () {
    $this->actingAs(akunPeranDokumen('pembaca'))
        ->get(route('dokumen.index', ['kategori_id' => 999]))
        ->assertSessionHasErrors('kategori_id');
});

test('judul berisi tag HTML ditampilkan sebagai teks', function () {
    $akademik = Kategori::where('nama', 'Akademik')->firstOrFail();
    Dokumen::create([
        'nomor' => 'DK003',
        'judul' => '<b>Uji</b>',
        'kategori_id' => $akademik->id,
    ]);

    $this->actingAs(akunPeranDokumen('admin'))
        ->get(route('dokumen.index'))
        ->assertOk()
        ->assertSee('&lt;b&gt;Uji&lt;/b&gt;', false)
        ->assertDontSee('<b>Uji</b>', false);
});
