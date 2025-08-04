@extends('layouts.app')
@section('content')
<x-navbar />
<div class="max-w-xl mx-auto bg-glasswhite/80 rounded-3xl p-6 shadow-glass mt-10">
    <form action="{{ route('dashboard.linktrees.update', $linktree) }}" method="POST" class="flex flex-col gap-4">
        @csrf @method('PUT')
        <label class="font-bold text-glassblue">Judul</label>
        <input type="text" name="title" required class="rounded-lg border-gray-300" value="{{ $linktree->title }}">
        <label class="font-bold text-glassblue">URL</label>
        <input type="url" name="url" required class="rounded-lg border-gray-300" value="{{ $linktree->url }}">
        <label class="font-bold text-glassblue">Icon</label>
        <input type="text" name="icon" class="rounded-lg border-gray-300" value="{{ $linktree->icon }}">
        <button class="bg-glassblue text-white px-4 py-2 rounded-xl shadow-glass hover:scale-105 transition">Update</button>
    </form>
</div>
@endsection
