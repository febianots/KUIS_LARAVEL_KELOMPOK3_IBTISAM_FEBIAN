@extends('layouts.app')
@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Daftar Penyewa</h1>
        <a href="{{ route('penyewa.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            + Tambah Penyewa Baru
        </a>
    </div>
    {{-- Tabel daftar penyewa --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th    >
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kamar Disewa</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($penyewa as $penyewa)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $penyewa->nama }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $penyewa->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($penyewa->kontrakSewa && $penyewa->kontrakSewa->kamar)
                            {{ $penyewa->kontrakSewa->kamar->nomor_kamar }}
                        @else
                            Tidak ada
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('penyewa.show', $penyewa) }}" class="text-blue-600 hover:text-blue-900">Detail</a>
                        <a href="{{ route('penyewa.edit', $penyewa) }}" class="text-yellow-600 hover:text-yellow-900 ml-4">Edit</a>
                        <form action="{{ route('penyewa.destroy', $penyewa) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 ml-4" onclick="return confirm('Yakin ingin menghapus penyewa ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection