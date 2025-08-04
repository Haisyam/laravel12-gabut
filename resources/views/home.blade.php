@extends('layouts.app')

@section('content')
<x-navbar />

<div class="max-w-4xl mx-auto flex flex-col gap-8">
    {{-- Carousel --}}
    <div class="relative rounded-3xl overflow-hidden shadow-glass bg-glasswhite/70 backdrop-blur-sm">
        <div id="carousel" class="relative h-64">
            @foreach($carousels as $i => $carousel)
                <div class="absolute inset-0 transition-all duration-700 ease-in-out {{ $i === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}" data-carousel-slide>
                    <img src="{{ asset('storage/'.$carousel->image) }}" alt="" class="w-full h-64 object-cover">
                    @if($carousel->caption)
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 px-4 py-2 bg-glassblue/60 rounded-xl text-white shadow-glass text-center font-semibold">
                        {{ $carousel->caption }}
                    </div>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-20">
            @foreach($carousels as $i => $carousel)
                <button class="w-3 h-3 rounded-full bg-white border border-glassblue {{ $i === 0 ? 'opacity-100 scale-125' : 'opacity-60' }}" data-carousel-dot></button>
            @endforeach
        </div>
    </div>

    {{-- Linktree --}}
    <div class="rounded-3xl p-6 bg-glasswhite/70 shadow-glass backdrop-blur-sm flex flex-col gap-3">
        <h2 class="font-bold text-2xl text-glassblue mb-2">Temukan Kami:</h2>
        <div class="flex flex-wrap gap-4">
            @foreach($linktrees as $link)
            <a href="{{ $link->url }}" target="_blank"
                class="flex items-center gap-2 px-6 py-3 bg-glassblue/70 text-white rounded-xl shadow-glass transition hover:bg-glassblue hover:scale-105">
                @if($link->icon)
                    <i class="{{ $link->icon }}"></i>
                @endif
                {{ $link->title }}
            </a>
            @endforeach
        </div>
    </div>

    {{-- Popup Info --}}
    @if($popup)
    <div id="popup-modal"
        class="fixed inset-0 flex items-center justify-center bg-black/40 z-50 hidden">
        <div class="bg-glasswhite/90 rounded-3xl shadow-glass p-8 max-w-md relative">
            <button onclick="document.getElementById('popup-modal').classList.add('hidden')"
                class="absolute top-3 right-3 bg-glassblue/80 text-white rounded-full p-1 shadow-glass hover:bg-red-500 transition">&times;</button>
            <h3 class="text-xl font-bold text-glassblue mb-2">{{ $popup->title }}</h3>
            <div class="text-gray-800">
                {!! nl2br(e($popup->content)) !!}
            </div>
        </div>
    </div>
    <script>
        window.onload = () => {
            setTimeout(() => document.getElementById('popup-modal').classList.remove('hidden'), 800);
        }
    </script>
    @endif

</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        let slides = document.querySelectorAll('[data-carousel-slide]');
        let dots = document.querySelectorAll('[data-carousel-dot]');
        let current = 0;
        function showSlide(i) {
            slides.forEach((s, idx) => {
                s.classList.toggle('opacity-100', idx === i);
                s.classList.toggle('opacity-0', idx !== i);
                s.classList.toggle('z-10', idx === i);
                s.classList.toggle('z-0', idx !== i);
            });
            dots.forEach((d, idx) => {
                d.classList.toggle('opacity-100', idx === i);
                d.classList.toggle('scale-125', idx === i);
                d.classList.toggle('opacity-60', idx !== i);
            });
        }
        dots.forEach((d, i) => d.addEventListener('click', () => {
            current = i;
            showSlide(current);
        }));
        setInterval(() => {
            current = (current + 1) % slides.length;
            showSlide(current);
        }, 3500);
    });
</script>
@endsection
