@if ($errors->any())
    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="kode_produk" class="block text-sm font-medium text-slate-700 mb-1">
            Kode Produk <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="kode_produk"
            name="kode_produk"
            value="{{ old('kode_produk', $produk->kode_produk ?? '') }}"
            required
            placeholder="Contoh: PRD-005"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
    </div>

    <div>
        <label for="satuan" class="block text-sm font-medium text-slate-700 mb-1">
            Satuan <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="satuan"
            name="satuan"
            value="{{ old('satuan', $produk->satuan ?? '') }}"
            required
            placeholder="Contoh: Bungkus, Pcs, Toples"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
    </div>

    <div class="sm:col-span-2">
        <label for="nama_produk" class="block text-sm font-medium text-slate-700 mb-1">
            Nama Produk <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="nama_produk"
            name="nama_produk"
            value="{{ old('nama_produk', $produk->nama_produk ?? '') }}"
            required
            placeholder="Contoh: Keripik Pisang Cokelat"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
    </div>

    <div>
        <label for="harga_modal" class="block text-sm font-medium text-slate-700 mb-1">
            Harga Modal / HPP (Rp) <span class="text-red-500">*</span>
        </label>
        <input
            type="number"
            id="harga_modal"
            name="harga_modal"
            min="0"
            value="{{ old('harga_modal', $produk->harga_modal ?? '') }}"
            required
            placeholder="Contoh: 6000"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
    </div>

    <div>
        <label for="harga_titip" class="block text-sm font-medium text-slate-700 mb-1">
            Harga Titip ke Warung (Rp) <span class="text-red-500">*</span>
        </label>
        <input
            type="number"
            id="harga_titip"
            name="harga_titip"
            min="1"
            value="{{ old('harga_titip', $produk->harga_titip ?? '') }}"
            required
            placeholder="Contoh: 8500"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
        <p class="mt-1 text-xs text-slate-500">Harus lebih besar dari harga modal.</p>
    </div>

    <div>
        <label for="harga_jual" class="block text-sm font-medium text-slate-700 mb-1">
            Harga Jual Eceran (Rp) <span class="text-red-500">*</span>
        </label>
        <input
            type="number"
            id="harga_jual"
            name="harga_jual"
            min="1"
            value="{{ old('harga_jual', $produk->harga_jual ?? '') }}"
            required
            placeholder="Contoh: 10000"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
        <p class="mt-1 text-xs text-slate-500">Harus lebih besar atau sama dengan harga titip.</p>
    </div>

    <div>
        <label for="stok_gudang" class="block text-sm font-medium text-slate-700 mb-1">
            Stok Gudang <span class="text-red-500">*</span>
        </label>
        <input
            type="number"
            id="stok_gudang"
            name="stok_gudang"
            min="0"
            value="{{ old('stok_gudang', $produk->stok_gudang ?? 0) }}"
            required
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
    </div>
</div>
