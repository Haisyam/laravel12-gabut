@extends('layouts.app')
@section('content')
<x-navbar />
<div class="max-w-xl mx-auto bg-glasswhite/80 rounded-3xl p-6 shadow-glass mt-10">
    <form action="{{ route('dashboard.carousels.update', $carousel) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
        @csrf @method('PUT')
        <label class="font-bold text-glassblue">Gambar</label>
        <input type="file" name="image" class="rounded-lg border-gray-300">
        <img src="{{ asset('storage/'.$carousel->image) }}" class="w-32 rounded-lg shadow mb-3" alt="">
        <label class="font-bold text-glassblue">Caption</label>
        <input type="text" name="caption" class="rounded-lg border-gray-300" value="{{ $carousel->caption }}">
        <button class="bg-glassblue text-white px-4 py-2 rounded-xl shadow-glass hover:scale-105 transition">Update</button>
    </form>
</div>
@endsection
