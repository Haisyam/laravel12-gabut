@extends('layouts.app')
@section('content')
<x-navbar />
<div class="max-w-xl mx-auto bg-glasswhite/80 rounded-3xl p-6 shadow-glass mt-10">
    <form action="{{ route('dashboard.popups.store') }}" method="POST" class="flex flex-col gap-4">
        @csrf
        <label class="font-bold text-glassblue">Judul</label>
        <input type="text" name="title" required class="rounded-lg border-gray-300">
        <label class="font-bold text-glassblue">Isi Konten</label>
        <textarea name="content" required class="rounded-lg border-gray-300 min-h-[80px]"></textarea>
        <label class="flex items-center gap-2 font-semibold text-glassblue">
            <input type="checkbox" name="is_active" value="1" class="rounded">
            Aktifkan Popup Ini
        </label>
        <button class="bg-glassblue text-white px-4 py-2 rounded-xl shadow-glass hover:scale-105 transition">Simpan</button>
    </form>
</div>
@endsection
