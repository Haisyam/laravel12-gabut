@extends('layouts.app')
@section('content')
<x-navbar />
<div class="max-w-3xl mx-auto mt-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-glassblue">Linktree</h2>
        <a href="{{ route('dashboard.linktrees.create') }}"
           class="bg-glassblue text-white px-4 py-2 rounded-xl shadow-glass hover:scale-105 transition">+ Tambah</a>
    </div>
    <div class="grid gap-4">
        @foreach($linktrees as $item)
        <div class="flex items-center bg-glasswhite/90 rounded-xl p-4 shadow-glass gap-4">
            <div class="text-3xl mr-4">
                @if($item->icon)
                <i class="{{ $item->icon }}"></i>
                @endif
            </div>
            <div class="flex-1">
                <div class="font-semibold">{{ $item->title }}</div>
                <div class="text-sm text-gray-500">{{ $item->url }}</div>
                <div class="flex gap-2 mt-2">
                    <a href="{{ route('dashboard.linktrees.edit', $item) }}" class="text-blue-500">Edit</a>
                    <form action="{{ route('dashboard.linktrees.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
