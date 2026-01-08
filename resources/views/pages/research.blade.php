@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', ($locale == 'en' ? 'Research' : 'Recherche') . ' - BeautéLab')

@section('content')
<!-- Page Header -->
<section class="py-20 bg-gradient-to-br from-card via-background to-card">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-4">
            <span class="bg-gradient-to-r from-primary to-accent bg-clip-text text-transparent">
                {{ $locale == 'en' ? 'Scientific Research' : 'Recherche Scientifique' }}
            </span>
        </h1>
        <p class="text-xl text-muted-foreground max-w-3xl mx-auto">
            {{ $locale == 'en' ? 'Innovation backed by science' : 'Innovation soutenue par la science' }}
        </p>
    </div>
</section>

<!-- Research Features -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="card p-8 rounded-2xl text-center">
                <div class="w-20 h-20 mx-auto rounded-full bg-primary/10 flex items-center justify-center mb-6">
                    <i data-lucide="microscope" class="h-10 w-10 text-primary"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">
                    {{ $locale == 'en' ? 'Clinical Studies' : 'Études Cliniques' }}
                </h3>
                <p class="text-muted-foreground">
                    {{ $locale == 'en' ? 'All our products undergo rigorous clinical testing to ensure safety and efficacy' : 'Tous nos produits subissent des tests cliniques rigoureux pour garantir sécurité et efficacité' }}
                </p>
            </div>
            
            <div class="card p-8 rounded-2xl text-center">
                <div class="w-20 h-20 mx-auto rounded-full bg-success/10 flex items-center justify-center mb-6">
                    <i data-lucide="flask-conical" class="h-10 w-10 text-success"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">
                    {{ $locale == 'en' ? 'French Technology' : 'Technologie Française' }}
                </h3>
                <p class="text-muted-foreground">
                    {{ $locale == 'en' ? 'Developed using advanced French formulation techniques and pharmaceutical standards' : 'Développé avec des techniques de formulation françaises avancées et normes pharmaceutiques' }}
                </p>
            </div>
            
            <div class="card p-8 rounded-2xl text-center">
                <div class="w-20 h-20 mx-auto rounded-full bg-accent/10 flex items-center justify-center mb-6">
                    <i data-lucide="award" class="h-10 w-10 text-accent"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">
                    {{ $locale == 'en' ? 'Proven Results' : 'Résultats Prouvés' }}
                </h3>
                <p class="text-muted-foreground">
                    {{ $locale == 'en' ? 'Scientifically validated outcomes with measurable improvements' : 'Résultats scientifiquement validés avec améliorations mesurables' }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Research Areas -->
<section class="py-20 bg-card/50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">
            {{ $locale == 'en' ? 'Our Research Areas' : 'Nos Domaines de Recherche' }}
        </h2>
        
        <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            @foreach($researchItems as $item)
            <div class="card p-6 rounded-xl hover:shadow-lg transition-all duration-300">
                <div class="flex flex-col md:flex-row gap-6 items-start">
                    @if($item->image_url)
                    <div class="w-full md:w-1/3 aspect-video md:aspect-square rounded-lg overflow-hidden bg-muted flex-shrink-0">
                        <img src="{{ $item->image_url }}" alt="{{ $item->getTitle() }}" class="w-full h-full object-cover">
                    </div>
                    @endif
                    
                    <div class="flex-1">
                        <h3 class="text-xl font-bold mb-3 flex items-center">
                            @if(!$item->image_url)
                            <i data-lucide="microscope" class="h-6 w-6 mr-3 text-primary"></i>
                            @endif
                            {{ $item->getTitle() }}
                        </h3>
                        <p class="text-muted-foreground">
                            {{ $item->getDescription() }}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
            
            @if($researchItems->count() == 0)
            <div class="text-center col-span-2 py-12">
                <p class="text-muted-foreground">{{ $locale == 'en' ? 'No research items found.' : 'Aucun élément de recherche trouvé.' }}</p>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection
