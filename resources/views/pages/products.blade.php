@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', ($locale == 'en' ? 'Products' : 'Produits') . ' - BeautéLab')

@section('content')
<!-- Page Header -->
<section class="py-20 bg-gradient-to-br from-card via-background to-card">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-4">
            <span class="bg-gradient-to-r from-primary to-accent bg-clip-text text-transparent">
                {{ $locale == 'en' ? 'Our Products' : 'Nos Produits' }}
            </span>
        </h1>
        <p class="text-xl text-muted-foreground max-w-2xl mx-auto">
            {{ $locale == 'en' ? 'Discover our range of advanced dermatological solutions' : 'Découvrez notre gamme de solutions dermatologiques avancées' }}
        </p>
    </div>
</section>

<!-- Filters -->
<section class="py-8 bg-card/50 sticky top-[73px] z-40 border-b border-border">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap gap-3 items-center justify-center">
            <a href="{{ route($locale . '.products') }}" class="px-4 py-2 rounded-lg {{ !request('category') && !request('tag') ? 'bg-primary text-white' : 'border border-border hover:border-primary' }} transition-all">
                {{ $locale == 'en' ? 'All' : 'Tous' }}
            </a>
            
            @foreach($categories as $category)
            <a href="{{ route($locale . '.products', ['category' => $category->slug]) }}" 
               class="px-4 py-2 rounded-lg {{ request('category') == $category->slug ? 'bg-primary text-white' : 'border border-border hover:border-primary' }} transition-all">
                {{ $category->name }}
            </a>
            @endforeach
            
            @foreach($tags as $tag)
            <a href="{{ route($locale . '.products', ['tag' => $tag->slug]) }}" 
               class="px-4 py-2 rounded-lg {{ request('tag') == $tag->slug ? 'bg-success text-white' : 'border border-border hover:border-success' }} transition-all">
                {{ $tag->name }}
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Products Grid -->
<section class="py-16">
    <div class="container mx-auto px-4">
        @if($products->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($products as $product)
            <a href="{{ route($locale . '.product.details', $product->slug) }}" 
               class="card rounded-xl overflow-hidden hover:shadow-medical hover:-translate-y-2 transition-all duration-300 group">
                @if($product->image_url)
                <div class="aspect-square overflow-hidden bg-muted">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                </div>
                @endif
                <div class="p-5">
                    <div class="flex items-center gap-2 mb-2">
                        @if($product->category)
                        <span class="text-xs px-2 py-1 rounded-full bg-primary/10 text-primary font-medium">{{ $product->category->name }}</span>
                        @endif
                        @if($product->tag)
                        <span class="text-xs px-2 py-1 rounded-full bg-success/10 text-success font-medium">{{ $product->tag->name }}</span>
                        @endif
                    </div>
                    <h3 class="text-lg font-bold mb-2 group-hover:text-primary transition-colors">{{ $product->name }}</h3>
                    <p class="text-muted-foreground text-sm line-clamp-3">{{ Str::limit($product->getDescription(), 120) }}</p>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <div class="text-center py-20">
            <i data-lucide="package-x" class="h-20 w-20 mx-auto mb-4 text-muted-foreground"></i>
            <h3 class="text-2xl font-bold mb-2">{{ $locale == 'en' ? 'No products found' : 'Aucun produit trouvé' }}</h3>
            <p class="text-muted-foreground">{{ $locale == 'en' ? 'Try adjusting your filters' : 'Essayez d\'ajuster vos filtres' }}</p>
        </div>
        @endif
    </div>
</section>
@endsection
