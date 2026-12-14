<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $produk = Produk::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('kode_produk', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode_produk')
            ->paginate(10)
            ->withQueryString();

        return view('produk.index', compact('produk', 'search'));
    }

    public function create(): View
    {
        return view('produk.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduk($request);

        Produk::create($validated);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Data produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk): View
    {
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $this->validateProduk($request, $produk->id);

        $produk->update($validated);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        if ($produk->detailTitip()->exists()) {
            return redirect()
                ->route('produk.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah digunakan dalam riwayat transaksi penitipan.');
        }

        $produk->delete();

        return redirect()
            ->route('produk.index')
            ->with('success', 'Data produk berhasil dihapus.');
    }

    public function tambahStok(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate(
            [
                'jumlah_tambah' => ['required', 'integer', 'min:1'],
            ],
            [
                'jumlah_tambah.required' => 'Jumlah penambahan stok wajib diisi.',
                'jumlah_tambah.integer' => 'Jumlah penambahan stok harus berupa bilangan bulat.',
                'jumlah_tambah.min' => 'Jumlah penambahan stok minimal 1.',
            ]
        );

        DB::transaction(function () use ($produk, $validated) {
            Produk::whereKey($produk->id)->increment('stok_gudang', (int) $validated['jumlah_tambah']);
        });

        return redirect()
            ->route('produk.index')
            ->with('success', "Stok produk {$produk->nama_produk} berhasil ditambah sebanyak {$validated['jumlah_tambah']} {$produk->satuan}.");
    }

    private function validateProduk(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate(
            [
                'kode_produk' => [
                    'required',
                    'string',
                    'max:50',
                    Rule::unique('produk', 'kode_produk')->ignore($ignoreId),
                ],
                'nama_produk' => ['required', 'string', 'max:255'],
                'satuan' => ['required', 'string', 'max:50'],
                'harga_modal' => ['required', 'integer', 'min:0'],
                'harga_titip' => ['required', 'integer', 'gt:harga_modal'],
                'harga_jual' => ['required', 'integer', 'gte:harga_titip'],
                'stok_gudang' => ['required', 'integer', 'min:0'],
            ],
            [
                'kode_produk.required' => 'Kode produk wajib diisi.',
                'kode_produk.unique' => 'Kode produk sudah digunakan.',
                'nama_produk.required' => 'Nama produk wajib diisi.',
                'satuan.required' => 'Satuan produk wajib diisi.',
                'harga_modal.required' => 'Harga modal wajib diisi.',
                'harga_modal.integer' => 'Harga modal harus berupa angka bulat.',
                'harga_modal.min' => 'Harga modal tidak boleh negatif.',
                'harga_titip.required' => 'Harga titip wajib diisi.',
                'harga_titip.integer' => 'Harga titip harus berupa angka bulat.',
                'harga_titip.gt' => 'Harga titip harus lebih besar dari harga modal.',
                'harga_jual.required' => 'Harga jual wajib diisi.',
                'harga_jual.integer' => 'Harga jual harus berupa angka bulat.',
                'harga_jual.gte' => 'Harga jual harus lebih besar atau sama dengan harga titip.',
                'stok_gudang.required' => 'Stok gudang wajib diisi.',
                'stok_gudang.integer' => 'Stok gudang harus berupa bilangan bulat.',
                'stok_gudang.min' => 'Stok gudang tidak boleh negatif.',
            ]
        );
    }
}
