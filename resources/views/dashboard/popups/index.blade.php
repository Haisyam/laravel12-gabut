@extends('layouts.app')
@section('content')
<x-navbar />
<div class="max-w-3xl mx-auto mt-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-glassblue">Popup</h2>
        <a href="{{ route('dashboard.popups.create') }}"
           class="bg-glassblue text-white px-4 py-2 rounded-xl shadow-glass hover:scale-105 transition">+ Tambah</a>
    </div>
    <div class="grid gap-4">
        @foreach($popups as $item)
        <div class="bg-glasswhite/90 rounded-xl p-4 shadow-glass">
            <div class="font-bold text-glassblue">{{ $item->title }}</div>
            <div class="text-gray-800">{{ Str::limit($item->content, 80) }}</div>
            <div class="flex items-center gap-3 mt-2">
                <span class="text-xs {{ $item->is_active ? 'text-green-600' : 'text-gray-400' }}">
                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
                <a href="{{ route('dashboard.popups.edit', $item) }}" class="text-blue-500">Edit</a>
                <form action="{{ route('dashboard.popups.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="text-red-500">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
