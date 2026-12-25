@extends('layout.app')

@section('title', 'Daftar Mahasiswa')

@section('content')
<x-alert type="success">
    <x-slot:title>Pengumuman</x-slot:title>
    Praktikum Pertemuan 3 tentang Blade Templating berjalan lancar!
</x-alert>
    <h2 class="mb-3">Daftar Mahasiswa Praktikum</h2>

    @if(count($mahasiswa) > 0)
        <div class="alert alert-info">
            Terdapat {{ count($mahasiswa) }} mahasiswa terdaftar.
        </div>
    @else
        <div class="alert alert-warning">
            Belum ada data mahasiswa terdaftar.
        </div>
    @endif

    <ul class="list-group mb-4">
        @foreach($mahasiswa as $item)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $item['nama'] }} (NIM: {{ $item['nim'] }})

                @if($item['status'] == 'Aktif')
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-danger">Tidak Aktif</span>
                @endif
            </li>
        @endforeach
    </ul>
@endsection