@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', ($locale == 'en' ? 'About Us' : 'À Propos') . ' - BeautéLab')

@section('content')
<!-- Page Header -->
<section class="py-20 bg-gradient-to-br from-card via-background to-card">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-4">
            <span class="bg-gradient-to-r from-primary to-accent bg-clip-text text-transparent">
                {{ $locale == 'en' ? 'About BeautéLab' : 'À Propos de BeautéLab' }}
            </span>
        </h1>
        <p class="text-xl text-muted-foreground max-w-3xl mx-auto">
            {{ $locale == 'en' ? 'French Excellence in Dermatology' : 'Excellence Française en Dermatologie' }}
        </p>
    </div>
</section>

<!-- About Content -->
@if($home->getAbout())
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-4xl font-bold mb-6">{{ $locale == 'en' ? 'Who We Are' : 'Qui Nous Sommes' }}</h2>
                <p class="text-muted-foreground text-lg leading-relaxed whitespace-pre-line">{{ $home->getAbout() }}</p>
            </div>
            @if($home->about_image_url)
            <div class="rounded-2xl overflow-hidden shadow-medical">
                <img src="{{ $home->about_image_url }}" alt="About BeautéLab" class="w-full h-full object-cover">
            </div>
            @endif
        </div>
    </div>
</section>
@endif

<!-- Vision & Mission -->
<section class="py-20 bg-card/50">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-8">
            @if($home->getVision())
            <div class="card p-8 rounded-2xl">
                <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center mb-6">
                    <i data-lucide="eye" class="h-8 w-8 text-primary"></i>
                </div>
                <h2 class="text-3xl font-bold mb-4">{{ $locale == 'en' ? 'Our Vision' : 'Notre Vision' }}</h2>
                <p class="text-muted-foreground leading-relaxed whitespace-pre-line">{{ $home->getVision() }}</p>
            </div>
            @endif
            
            @if($home->getMission())
            <div class="card p-8 rounded-2xl">
                <div class="w-16 h-16 rounded-full bg-success/10 flex items-center justify-center mb-6">
                    <i data-lucide="target" class="h-8 w-8 text-success"></i>
                </div>
                <h2 class="text-3xl font-bold mb-4">{{ $locale == 'en' ? 'Our Mission' : 'Notre Mission' }}</h2>
                <p class="text-muted-foreground leading-relaxed whitespace-pre-line">{{ $home->getMission() }}</p>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Values -->
@if($home->getValues())
<section class="py-20">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-12">{{ $locale == 'en' ? 'Our Values' : 'Nos Valeurs' }}</h2>
        <div class="max-w-3xl mx-auto card p-8 rounded-2xl">
            <p class="text-muted-foreground text-lg leading-relaxed whitespace-pre-line">{{ $home->getValues() }}</p>
        </div>
    </div>
</section>
@endif
@endsection
