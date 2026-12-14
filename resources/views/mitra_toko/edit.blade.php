@extends('layouts.app')

@section('title', 'Ubah Mitra Toko')
@section('header', 'Ubah Mitra Toko')

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <form method="POST" action="{{ route('mitra-toko.update', $mitraToko) }}" class="space-y-6">
            @csrf
            @method('PUT')

            @include('mitra_toko._form', ['mitraToko' => $mitraToko])

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('mitra-toko.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors">
                    Perbarui Mitra Toko
                </button>
            </div>
        </form>
    </div>
@endsection
