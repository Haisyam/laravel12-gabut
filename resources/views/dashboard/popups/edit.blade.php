@extends('layouts.app')
@section('content')
<x-navbar />
<div class="max-w-xl mx-auto bg-glasswhite/80 rounded-3xl p-6 shadow-glass mt-10">
    <form action="{{ route('dashboard.popups.update', $popup) }}" method="POST" class="flex flex-col gap-4">
        @csrf @method('PUT')
        <label class="font-bold text-glassblue">Judul</label>
        <input type="text" name="title" required class="rounded-lg border-gray-300" value="{{ $popup->title }}">
        <label class="font-bold text-glassblue">Isi Konten</label>
        <textarea name="content" required class="rounded-lg border-gray-300 min-h-[80px]">{{ $popup->content }}</textarea>
        <label class="flex items-center gap-2 font-semibold text-glassblue">
            <input type="checkbox" name="is_active" value="1" class="rounded" {{ $popup->is_active ? 'checked' : '' }}>
            Aktifkan Popup Ini
        </label>
        <button class="bg-glassblue text-white px-4 py-2 rounded-xl shadow-glass hover:scale-105 transition">Update</button>
    </form>
</div>
@endsection
