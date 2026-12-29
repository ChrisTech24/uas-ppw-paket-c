<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DokumenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'kategori_id' => ['nullable', 'integer', 'exists:kategoris,id'],
        ]);

        $cari = trim((string) ($filter['cari'] ?? ''));
        $kategoriId = $filter['kategori_id'] ?? null;

        $kategoris = Kategori::orderBy('nama')->get();
        $dokumens = Dokumen::with('kategori')
            ->when($cari !== '', fn ($q) => $q->where('judul', 'like', '%'.$cari.'%'))
            ->when($kategoriId, fn ($q, $id) => $q->where('kategori_id', $id))
            ->orderBy('nomor')
            ->get();

        return view('dokumen.index', compact('dokumens', 'kategoris', 'cari', 'kategoriId'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('dokumen.form', [
            'dokumen' => new Dokumen,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nomor' => ['required', 'max:20', 'unique:dokumens,nomor'],
            'judul' => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ], [
            'nomor.required' => 'Nomor dokumen wajib diisi.',
            'nomor.max' => 'Nomor dokumen maksimal 20 karakter.',
            'nomor.unique' => 'Nomor dokumen sudah digunakan.',
            'judul.required' => 'Judul dokumen wajib diisi.',
            'judul.max' => 'Judul dokumen maksimal 255 karakter.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
        ]);

        Dokumen::create($data);

        return redirect()->route('dokumen.index')->with('status', 'Dokumen ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dokumen $dokumen): View
    {
        return view('dokumen.form', [
            'dokumen' => $dokumen,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dokumen $dokumen): RedirectResponse
    {
        $data = $request->validate([
            'nomor' => ['required', 'max:20', Rule::unique('dokumens', 'nomor')->ignore($dokumen->id)],
            'judul' => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ], [
            'nomor.required' => 'Nomor dokumen wajib diisi.',
            'nomor.max' => 'Nomor dokumen maksimal 20 karakter.',
            'nomor.unique' => 'Nomor dokumen sudah digunakan.',
            'judul.required' => 'Judul dokumen wajib diisi.',
            'judul.max' => 'Judul dokumen maksimal 255 karakter.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
        ]);

        $dokumen->update($data);

        return redirect()->route('dokumen.index')->with('status', 'Dokumen diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dokumen $dokumen): RedirectResponse
    {
        $dokumen->delete();

        return redirect()->route('dokumen.index')->with('status', 'Dokumen dihapus.');
    }
}
