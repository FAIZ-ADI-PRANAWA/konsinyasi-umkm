<?php

namespace App\Http\Controllers;

use App\Models\MitraToko;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MitraTokoController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $mitraToko = MitraToko::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nama_toko', 'like', "%{$search}%");
            })
            ->orderBy('nama_toko')
            ->paginate(10)
            ->withQueryString();

        return view('mitra_toko.index', compact('mitraToko', 'search'));
    }

    public function create(): View
    {
        return view('mitra_toko.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMitra($request);

        MitraToko::create($validated);

        return redirect()
            ->route('mitra-toko.index')
            ->with('success', 'Data mitra toko berhasil ditambahkan.');
    }

    public function edit(MitraToko $mitraToko): View
    {
        return view('mitra_toko.edit', compact('mitraToko'));
    }

    public function update(Request $request, MitraToko $mitraToko): RedirectResponse
    {
        $validated = $this->validateMitra($request);

        $mitraToko->update($validated);

        return redirect()
            ->route('mitra-toko.index')
            ->with('success', 'Data mitra toko berhasil diperbarui.');
    }

    public function destroy(MitraToko $mitraToko): RedirectResponse
    {
        if ($mitraToko->transaksiTitip()->exists()) {
            return redirect()
                ->route('mitra-toko.index')
                ->with('error', 'Mitra toko tidak dapat dihapus karena sudah memiliki riwayat transaksi penitipan.');
        }

        $mitraToko->delete();

        return redirect()
            ->route('mitra-toko.index')
            ->with('success', 'Data mitra toko berhasil dihapus.');
    }

    /**
     * Validasi input mitra toko dan normalisasi nomor WhatsApp serta nilai komisi.
     */
    private function validateMitra(Request $request): array
    {
        $rules = [
            'nama_toko' => ['required', 'string', 'max:255'],
            'nama_pemilik' => ['nullable', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'no_wa' => ['required', 'string', 'max:30'],
            'tipe_komisi' => ['required', 'in:selisih_harga,persentase'],
            'nilai_komisi' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'status_aktif' => ['nullable', 'boolean'],
        ];

        if ($request->input('tipe_komisi') === 'persentase') {
            $rules['nilai_komisi'] = ['required', 'numeric', 'gt:0', 'max:100'];
        }

        $validated = $request->validate($rules, [
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'alamat.required' => 'Alamat toko wajib diisi.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'tipe_komisi.required' => 'Tipe komisi wajib dipilih.',
            'tipe_komisi.in' => 'Tipe komisi tidak valid.',
            'nilai_komisi.required' => 'Persentase komisi wajib diisi untuk skema persentase.',
            'nilai_komisi.numeric' => 'Nilai komisi harus berupa angka.',
            'nilai_komisi.gt' => 'Persentase komisi harus lebih besar dari 0.',
            'nilai_komisi.max' => 'Persentase komisi maksimal 100%.',
        ]);

        $validated['no_wa'] = $this->normalizeWhatsapp($validated['no_wa']);
        $validated['nilai_komisi'] = $validated['tipe_komisi'] === 'selisih_harga'
            ? 0
            : (float) $validated['nilai_komisi'];
        $validated['status_aktif'] = $request->boolean('status_aktif');

        return $validated;
    }

    /**
     * Konversi nomor WhatsApp awalan 08... menjadi 628... dan bersihkan karakter non-angka.
     */
    private function normalizeWhatsapp(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '08')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }
}
