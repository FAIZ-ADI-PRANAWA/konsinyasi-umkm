@php
    $isEdit = isset($mitraToko);
    $tipeKomisi = old('tipe_komisi', $mitraToko->tipe_komisi ?? 'selisih_harga');
    $statusAktif = old('status_aktif', $mitraToko->status_aktif ?? true);
@endphp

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
        <label for="nama_toko" class="block text-sm font-medium text-slate-700 mb-1">
            Nama Toko / Warung <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="nama_toko"
            name="nama_toko"
            value="{{ old('nama_toko', $mitraToko->nama_toko ?? '') }}"
            required
            placeholder="Contoh: Warung Berkah"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
    </div>

    <div>
        <label for="nama_pemilik" class="block text-sm font-medium text-slate-700 mb-1">
            Nama Pemilik
        </label>
        <input
            type="text"
            id="nama_pemilik"
            name="nama_pemilik"
            value="{{ old('nama_pemilik', $mitraToko->nama_pemilik ?? '') }}"
            placeholder="Contoh: Ibu Siti"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
    </div>

    <div class="sm:col-span-2">
        <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1">
            Alamat Lengkap <span class="text-red-500">*</span>
        </label>
        <textarea
            id="alamat"
            name="alamat"
            rows="3"
            required
            placeholder="Masukkan alamat lengkap toko/warung"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >{{ old('alamat', $mitraToko->alamat ?? '') }}</textarea>
    </div>

    <div>
        <label for="no_wa" class="block text-sm font-medium text-slate-700 mb-1">
            Nomor WhatsApp <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="no_wa"
            name="no_wa"
            value="{{ old('no_wa', $mitraToko->no_wa ?? '') }}"
            required
            placeholder="081234567890 atau 6281234567890"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
        <p class="mt-1 text-xs text-slate-500">Nomor berawalan 08... akan otomatis dikonversi menjadi 628...</p>
    </div>

    <div>
        <label for="tipe_komisi" class="block text-sm font-medium text-slate-700 mb-1">
            Skema Komisi <span class="text-red-500">*</span>
        </label>
        <select
            id="tipe_komisi"
            name="tipe_komisi"
            required
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
            <option value="selisih_harga" {{ $tipeKomisi === 'selisih_harga' ? 'selected' : '' }}>
                Selisih Harga (Harga Jual - Harga Titip)
            </option>
            <option value="persentase" {{ $tipeKomisi === 'persentase' ? 'selected' : '' }}>
                Persentase (% dari Omzet Kotor)
            </option>
        </select>
    </div>

    <div id="nilai_komisi_wrapper" class="{{ $tipeKomisi === 'persentase' ? '' : 'hidden' }}">
        <label for="nilai_komisi" class="block text-sm font-medium text-slate-700 mb-1">
            Persentase Komisi (%) <span class="text-red-500">*</span>
        </label>
        <input
            type="number"
            id="nilai_komisi"
            name="nilai_komisi"
            step="0.01"
            min="0"
            max="100"
            value="{{ old('nilai_komisi', $mitraToko->nilai_komisi ?? 0) }}"
            placeholder="Contoh: 10"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
        <p class="mt-1 text-xs text-slate-500">Masukkan angka persen komisi mitra, misal 10 untuk 10%.</p>
    </div>

    <div class="flex items-center pt-2">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
            <input
                type="checkbox"
                name="status_aktif"
                value="1"
                {{ $statusAktif ? 'checked' : '' }}
                class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
            >
            <span>Mitra Toko Aktif</span>
        </label>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tipeSelect = document.getElementById('tipe_komisi');
        const wrapper = document.getElementById('nilai_komisi_wrapper');
        const nilaiInput = document.getElementById('nilai_komisi');

        function toggleKomisi() {
            if (tipeSelect.value === 'persentase') {
                wrapper.classList.remove('hidden');
                nilaiInput.setAttribute('required', 'required');
            } else {
                wrapper.classList.add('hidden');
                nilaiInput.removeAttribute('required');
                nilaiInput.value = 0;
            }
        }

        tipeSelect.addEventListener('change', toggleKomisi);
        toggleKomisi();
    });
</script>
@endpush
