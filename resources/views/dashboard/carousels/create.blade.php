@extends('layouts.app')
@section('content')
<x-navbar />
<div class="max-w-xl mx-auto bg-glasswhite/80 rounded-3xl p-6 shadow-glass mt-10">
    <form action="{{ route('dashboard.carousels.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
        @csrf
        <label class="font-bold text-glassblue">Gambar</label>
        <input type="file" name="image" required class="rounded-lg border-gray-300">
        <label class="font-bold text-glassblue">Caption</label>
        <input type="text" name="caption" class="rounded-lg border-gray-300" placeholder="Judul singkat (opsional)">
        <button class="bg-glassblue text-white px-4 py-2 rounded-xl shadow-glass hover:scale-105 transition">Simpan</button>
    </form>
</div>
@endsection
