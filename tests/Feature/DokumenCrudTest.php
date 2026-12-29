<?php

use App\Models\Dokumen;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->actingAs(User::factory()->admin()->create());
});

function buatKategoriDokumen(string $nama = 'Akademik'): Kategori
{
    return Kategori::create(['nama' => $nama]);
}

test('halaman indeks menampilkan dokumen beserta kategorinya', function () {
    $kategori = buatKategoriDokumen();
    Dokumen::create([
        'nomor' => 'DK001',
        'judul' => 'Panduan Praktikum',
        'kategori_id' => $kategori->id,
    ]);

    $this->get(route('dokumen.index'))
        ->assertOk()
        ->assertSee('DK001')
        ->assertSee('Panduan Praktikum')
        ->assertSee('Akademik');
});

test('form tambah dokumen menampilkan pilihan kategori', function () {
    buatKategoriDokumen('Operasional');

    $this->get(route('dokumen.create'))
        ->assertOk()
        ->assertSee('Tambah Dokumen')
        ->assertSee('Operasional');
});

test('dokumen valid dapat disimpan', function () {
    $kategori = buatKategoriDokumen();

    $this->post(route('dokumen.store'), [
        'nomor' => 'DK003',
        'judul' => 'SOP Peminjaman',
        'kategori_id' => $kategori->id,
    ])->assertRedirect(route('dokumen.index'))
        ->assertSessionHas('status', 'Dokumen ditambahkan.');

    $this->assertDatabaseHas('dokumens', [
        'nomor' => 'DK003',
        'judul' => 'SOP Peminjaman',
        'kategori_id' => $kategori->id,
    ]);
});

test('nomor dokumen duplikat ditolak dan data lama tidak berubah', function () {
    $kategori = buatKategoriDokumen();
    Dokumen::create([
        'nomor' => 'DK001',
        'judul' => 'Panduan Praktikum',
        'kategori_id' => $kategori->id,
    ]);

    $this->from(route('dokumen.create'))
        ->post(route('dokumen.store'), [
            'nomor' => 'DK001',
            'judul' => 'Dokumen Lain',
            'kategori_id' => $kategori->id,
        ])
        ->assertRedirect(route('dokumen.create'))
        ->assertSessionHasErrors('nomor');

    expect(Dokumen::count())->toBe(1);
    expect(Dokumen::first()->judul)->toBe('Panduan Praktikum');
});

test('judul kosong ditolak oleh validasi', function () {
    $kategori = buatKategoriDokumen();

    $this->from(route('dokumen.create'))
        ->post(route('dokumen.store'), [
            'nomor' => 'DK010',
            'judul' => '',
            'kategori_id' => $kategori->id,
        ])
        ->assertRedirect(route('dokumen.create'))
        ->assertSessionHasErrors('judul');

    expect(Dokumen::count())->toBe(0);
});

test('dokumen dapat diubah dan dihapus', function () {
    $kategori = buatKategoriDokumen();
    $dokumen = Dokumen::create([
        'nomor' => 'DK003',
        'judul' => 'SOP Peminjaman',
        'kategori_id' => $kategori->id,
    ]);

    $this->put(route('dokumen.update', $dokumen), [
        'nomor' => 'DK003',
        'judul' => 'SOP Peminjaman Revisi',
        'kategori_id' => $kategori->id,
    ])->assertRedirect(route('dokumen.index'));

    expect($dokumen->fresh()->judul)->toBe('SOP Peminjaman Revisi');

    $this->delete(route('dokumen.destroy', $dokumen))
        ->assertRedirect(route('dokumen.index'));

    $this->assertDatabaseMissing('dokumens', ['id' => $dokumen->id]);
});
