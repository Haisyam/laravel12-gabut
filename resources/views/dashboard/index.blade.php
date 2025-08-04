@extends('layouts.app')

@section('content')
<x-navbar />

<div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">
    <a href="{{ route('dashboard.carousels.index') }}" class="rounded-3xl bg-glassblue/80 text-white p-6 flex flex-col items-center gap-2 shadow-glass hover:scale-105 transition">Carousel</a>
    <a href="{{ route('dashboard.linktrees.index') }}" class="rounded-3xl bg-glassblue/80 text-white p-6 flex flex-col items-center gap-2 shadow-glass hover:scale-105 transition">Linktree</a>
    <a href="{{ route('dashboard.popups.index') }}" class="rounded-3xl bg-glassblue/80 text-white p-6 flex flex-col items-center gap-2 shadow-glass hover:scale-105 transition">Popup</a>
</div>
@endsection
