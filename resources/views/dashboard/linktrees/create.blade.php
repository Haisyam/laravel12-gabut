@extends('layouts.app')
@section('content')
<x-navbar />
<div class="max-w-xl mx-auto bg-glasswhite/80 rounded-3xl p-6 shadow-glass mt-10">
    <form action="{{ route('dashboard.linktrees.store') }}" method="POST" class="flex flex-col gap-4">
        @csrf
        <label class="font-bold text-glassblue">Judul</label>
        <input type="text" name="title" required class="rounded-lg border-gray-300">
        <label class="font-bold text-glassblue">URL</label>
        <input type="url" name="url" required class="rounded-lg border-gray-300">
        <label class="font-bold text-glassblue">Icon (opsional, e.g: fa fa-instagram)</label>
        <input type="text" name="icon" class="rounded-lg border-gray-300">
        <button class="bg-glassblue text-white px-4 py-2 rounded-xl shadow-glass hover:scale-105 transition">Simpan</button>
    </form>
</div>
@endsection
