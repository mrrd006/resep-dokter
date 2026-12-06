<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ObatController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PEMBATASAN AKSES FARMASI
    |--------------------------------------------------------------------------
    */

    private function pastikanFarmasi(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'farmasi',
            403,
            'Akses hanya untuk petugas farmasi.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DAFTAR OBAT
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan daftar obat dan jumlah stok seluruh batch.
     */
    public function index(Request $request)
    {
        $this->pastikanFarmasi();

        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $search = trim($validated['search'] ?? '');

        $obats = Obat::query()
            ->withSum('batchObats', 'stok_tersedia')

            ->when($search !== '', function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where(
                        'kode_obat',
                        'like',
                        "%{$search}%"
                    )

                    ->orWhere(
                        'nama_obat',
                        'like',
                        "%{$search}%"
                    );

                });

            })

            ->orderBy('nama_obat')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('farmasi.obat.index', compact(
            'obats',
            'search'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | TAMBAH OBAT
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan formulir penambahan obat.
     */
    public function create()
    {
        $this->pastikanFarmasi();

        return view('farmasi.obat.create');
    }


    /**
     * Menyimpan data obat baru.
     */
    public function store(Request $request)
    {
        $this->pastikanFarmasi();

        $validated = $request->validate([

            'kode_obat' => [
                'required',
                'string',
                'max:30',
                'unique:obats,kode_obat',
            ],

            'nama_obat' => [
                'required',
                'string',
                'max:150',
            ],

            'kategori' => [
                'nullable',
                'string',
                'max:100',
            ],

            'bentuk_sediaan' => [
                'required',
                'string',
                'max:50',
            ],

            'satuan' => [
                'required',
                'string',
                'max:30',
            ],

            'stok_minimum' => [
                'required',
                'integer',
                'min:0',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:5000',
            ],

        ]);

        // Semua obat baru otomatis aktif.
        $validated['aktif'] = true;

        Obat::create($validated);

        return redirect()
            ->route('farmasi.obat.index')
            ->with(
                'success',
                'Data obat berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT OBAT
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan formulir edit obat.
     */
    public function edit(Obat $obat)
    {
        $this->pastikanFarmasi();

        return view('farmasi.obat.edit', compact(
            'obat'
        ));
    }


    /**
     * Memperbarui data obat.
     */
    public function update(Request $request, Obat $obat)
    {
        $this->pastikanFarmasi();

        $validated = $request->validate([

            'kode_obat' => [
                'required',
                'string',
                'max:30',
                Rule::unique('obats', 'kode_obat')
                    ->ignore($obat->id),
            ],

            'nama_obat' => [
                'required',
                'string',
                'max:150',
            ],

            'kategori' => [
                'nullable',
                'string',
                'max:100',
            ],

            'bentuk_sediaan' => [
                'required',
                'string',
                'max:50',
            ],

            'satuan' => [
                'required',
                'string',
                'max:30',
            ],

            'stok_minimum' => [
                'required',
                'integer',
                'min:0',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:5000',
            ],

        ]);

        $obat->update($validated);

        return redirect()
            ->route('farmasi.obat.index')
            ->with(
                'success',
                'Data obat berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | NONAKTIFKAN OBAT
    |--------------------------------------------------------------------------
    */

    /**
     * Menonaktifkan obat tanpa menghapus data dan riwayat stok.
     */
    public function destroy(Obat $obat)
    {
        $this->pastikanFarmasi();

        if (!$obat->aktif) {

            return redirect()
                ->route('farmasi.obat.index')
                ->with(
                    'error',
                    'Obat sudah dalam status nonaktif.'
                );
        }

        $obat->update([
            'aktif' => false,
        ]);

        return redirect()
            ->route('farmasi.obat.index')
            ->with(
                'success',
                'Obat berhasil dinonaktifkan. Riwayat data tetap tersimpan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | AKTIFKAN KEMBALI OBAT
    |--------------------------------------------------------------------------
    */

    /**
     * Mengaktifkan kembali obat yang sebelumnya dinonaktifkan.
     */
    public function restore(Obat $obat)
    {
        $this->pastikanFarmasi();

        if ($obat->aktif) {

            return redirect()
                ->route('farmasi.obat.index')
                ->with(
                    'error',
                    'Obat sudah berstatus aktif.'
                );
        }

        $obat->update([
            'aktif' => true,
        ]);

        return redirect()
            ->route('farmasi.obat.index')
            ->with(
                'success',
                'Obat berhasil diaktifkan kembali.'
            );
    }
}
