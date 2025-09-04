{{-- resources/views/search/index.blade.php --}}
@extends('layouts.app')
@section('title','Search')
@section('content')
    <x-hero.conic title="Hasil Pencarian" subtitle="Kata kunci: '{{ $q }}'">
        <x-slot:actions>
            <a href="{{ url()->previous() }}" class="btn btn-light">Kembali</a>
        </x-slot:actions>
    </x-hero.conic>

    <div class="mt-6 text-sm text-slate-600">
        Belum ada hasil langsung untuk kata kunci tersebut. Coba buka menu terkait pada navigasi.
    </div>
@endsection
