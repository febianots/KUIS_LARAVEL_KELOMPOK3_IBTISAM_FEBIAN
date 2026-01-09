@extends('layouts.app')
@section('content')
    <h1 class="text-2xl font-bold mb-4">Manajemen Pembayaran</h1>
    {{-- Konten manajemen pembayaran akan ditambahkan di sini --}}

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('pembayaran.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Catat Pembayaran
        </a>
        <a href="{{ route('pembayaran.index') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            List Pembayaran
        </a>
        <a href="{{ route('pembayaran.edit', $pembayaran) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
            Edit Pembayaran
        </a>
        <a href="{{ route('pembayaran.destroy', $pembayaran) }}" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
            Hapus Pembayaran
        </a>
    </div>

@endsection
