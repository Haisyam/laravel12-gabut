@extends('layouts.app')

@section('content')
<x-navbar />
<div class="max-w-3xl mx-auto mt-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-glassblue">Carousel</h2>
        <a href="{{ route('dashboard.carousels.create') }}"
           class="bg-glassblue text-white px-4 py-2 rounded-xl shadow-glass hover:scale-105 transition">+ Tambah</a>
    </div>
    <div class="grid gap-4">
        @foreach($carousels as $item)
        <div class="flex items-center bg-glasswhite/90 rounded-xl p-4 shadow-glass gap-4">
            <img src="{{ asset('storage/'.$item->image) }}" class="h-20 w-32 rounded-lg object-cover shadow-glass" alt="">
            <div class="flex-1">
                <div class="font-semibold">{{ $item->caption }}</div>
                <div class="flex gap-2 mt-2">
                    <a href="{{ route('dashboard.carousels.edit', $item) }}" class="text-blue-500">Edit</a>
                    <form action="{{ route('dashboard.carousels.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus?')">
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
