@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', $product->name . ' - BeautéLab')

@section('content')
<!-- Product Details -->
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Product Images -->
            <div class="space-y-4">
                @if($product->image_url)
                <div class="aspect-square rounded-2xl overflow-hidden bg-muted shadow-medical">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                </div>
                @endif
                
                @if($product->images_urls && count($product->images_urls) > 0)
                <div class="grid grid-cols-4 gap-4">
                    @foreach($product->images_urls as $imageUrl)
                    <div class="aspect-square rounded-lg overflow-hidden bg-muted cursor-pointer hover:ring-2 hover:ring-primary transition-all">
                        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
            
            <!-- Product Info -->
            <div class="space-y-6">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        @if($product->category)
                        <span class="px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-medium">{{ $product->category->name }}</span>
                        @endif
                        @if($product->tag)
                        <span class="px-3 py-1 rounded-full bg-success/10 text-success text-sm font-medium">{{ $product->tag->name }}</span>
                        @endif
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $product->name }}</h1>
                </div>
                
                @if($product->getDescription())
                <div class="card p-6 rounded-xl">
                    <h2 class="text-xl font-bold mb-3 flex items-center">
                        <i data-lucide="info" class="h-5 w-5 mr-2 text-primary"></i>
                        {{ $locale == 'en' ? 'Description' : 'Description' }}
                    </h2>
                    <p class="text-muted-foreground leading-relaxed whitespace-pre-line">{{ $product->getDescription() }}</p>
                </div>
                @endif
                
                @if($product->getIngrediant())
                <div class="card p-6 rounded-xl">
                    <h2 class="text-xl font-bold mb-3 flex items-center">
                        <i data-lucide="flask-conical" class="h-5 w-5 mr-2 text-primary"></i>
                        {{ $locale == 'en' ? 'Ingredients' : 'Ingrédients' }}
                    </h2>
                    <p class="text-muted-foreground leading-relaxed whitespace-pre-line">{{ $product->getIngrediant() }}</p>
                </div>
                @endif
                
                @if($product->getUse())
                <div class="card p-6 rounded-xl">
                    <h2 class="text-xl font-bold mb-3 flex items-center">
                        <i data-lucide="clipboard-list" class="h-5 w-5 mr-2 text-primary"></i>
                        {{ $locale == 'en' ? 'How to Use' : 'Mode d\'Emploi' }}
                    </h2>
                    <p class="text-muted-foreground leading-relaxed whitespace-pre-line">{{ $product->getUse() }}</p>
                </div>
                @endif
                
                <a href="{{ route($locale . '.contact') }}" class="btn-primary text-white px-8 py-4 rounded-lg hover:shadow-glow transition-all inline-flex items-center text-lg font-medium w-full justify-center">
                    <i data-lucide="phone" class="h-5 w-5 mr-2"></i>
                    {{ $locale == 'en' ? 'Contact for Orders' : 'Contactez pour Commander' }}
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
@if($relatedProducts->count() > 0)
<section class="py-20 bg-card/50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold mb-8">
            {{ $locale == 'en' ? 'Related Products' : 'Produits Similaires' }}
        </h2>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $relatedProduct)
            <a href="{{ route($locale . '.product.details', $relatedProduct->slug) }}" 
               class="card rounded-xl overflow-hidden hover:shadow-medical hover:-translate-y-2 transition-all duration-300 group">
                @if($relatedProduct->image_url)
                <div class="aspect-square overflow-hidden bg-muted">
                    <img src="{{ $relatedProduct->image_url }}" alt="{{ $relatedProduct->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                </div>
                @endif
                <div class="p-5">
                    <h3 class="text-lg font-bold mb-2 group-hover:text-primary transition-colors">{{ $relatedProduct->name }}</h3>
                    <p class="text-muted-foreground text-sm line-clamp-2">{{ Str::limit($relatedProduct->getDescription(), 80) }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
