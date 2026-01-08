@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', $home->getHeroTitle() ?? 'BeautéLab')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-background via-card to-background">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSAwIDEwIEwgNjAgMTAgTSAxMCAwIEwgMTAgNjAiIGZpbGw9Im5vbmUiIHN0cm9rZT0iIzMzMyIgc3Ryb2tlLXdpZHRoPSIxIi8+PC9wYXR0ZXJuPjwvZGVmcz48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSJ1cmwoI2dyaWQpIi8+PC9zdmc+')] opacity-30"></div>
    </div>
    
    <div class="container mx-auto px-4 py-20 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-hero space-y-6">
                <!-- Hero content unchanged -->
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold leading-tight">
                    <span class="bg-gradient-to-r from-primary via-primary-glow to-accent bg-clip-text text-transparent">
                        {{ $home->getHeroTitle() ?? ($locale == 'en' ? 'BeautéLab' : 'BeautéLab') }}
                    </span>
                </h1>
                <p class="text-xl text-muted-foreground leading-relaxed">
                    {{ $home->getHeroDescription() ?? ($locale == 'en' ? 'Gateway to Innovation in Dermatology' : 'Porte d\'entrée vers l\'innovation en dermatologie') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route($locale . '.products') }}" class="btn-primary text-white px-8 py-4 rounded-lg hover:shadow-glow transition-all duration-300 inline-flex items-center text-lg font-medium">
                        <i data-lucide="beaker" class="h-5 w-5 mr-2"></i>
                        {{ $locale == 'en' ? 'Explore Products' : 'Découvrir Produits' }}
                    </a>
                    <a href="{{ route($locale . '.contact') }}" class="border-2 border-primary text-primary px-8 py-4 rounded-lg hover:bg-primary hover:text-white transition-all duration-300 inline-flex items-center text-lg font-medium">
                        <i data-lucide="phone" class="h-5 w-5 mr-2"></i>
                        {{ $locale == 'en' ? 'Contact Us' : 'Nous Contacter' }}
                    </a>
                </div>
            </div>
            
            @if($home->hero_image_url)
            <div class="animate-hero hidden lg:block">
                <img src="{{ $home->hero_image_url }}" alt="BeautéLab" class="rounded-2xl shadow-medical">
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Scientific Excellence & French Quality Section -->
@if($home->why_title_en || $home->why_cards)
<section class="py-20 bg-card">
    <div class="container mx-auto px-4 text-center">
        <div class="inline-flex items-center px-4 py-2 rounded-full bg-primary/10 text-primary text-sm font-medium mb-6">
            <i data-lucide="sparkles" class="h-4 w-4 mr-2"></i>
            {{ $locale == 'en' ? 'Why BeautéLab?' : 'Pourquoi BeautéLab?' }}
        </div>
        
        <h2 class="text-4xl md:text-5xl font-bold mb-6">
            {{ $home->getTranslation('why_title', $locale) ?? ($locale == 'en' ? 'Scientific Excellence & French Quality' : 'Excellence Scientifique & Qualité Française') }}
        </h2>
        <p class="text-muted-foreground text-lg max-w-2xl mx-auto mb-16">
            {{ $home->getTranslation('why_description', $locale) }}
        </p>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @if($home->why_cards)
                @foreach($home->why_cards as $card)
                <div class="card p-8 rounded-xl bg-background/50 hover:bg-background transition-all hover:shadow-lg border border-border group">
                    <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-primary/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i data-lucide="{{ $card['icon'] ?? 'star' }}" class="h-8 w-8 text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-4">{{ $locale == 'en' ? ($card['title_en'] ?? '') : ($card['title_fr'] ?? '') }}</h3>
                    <p class="text-muted-foreground text-sm">
                        {{ $locale == 'en' ? ($card['desc_en'] ?? '') : ($card['desc_fr'] ?? '') }}
                    </p>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</section>
@endif

<!-- Backed by Science & Research Section -->
@if($home->sci_title_en || $home->sci_features)
<section class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/40 z-0"></div>
    <div class="absolute inset-0 z-[-1]">
        @if($home->sci_image)
            <img src="{{ Storage::url($home->sci_image) }}" class="w-full h-full object-cover opacity-50" alt="Science Background">
        @else
            <img src="{{ asset('images/microscope.png') }}" class="w-full h-full object-cover opacity-50" alt="Lab Background">
        @endif
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <div class="w-full lg:w-1/2 space-y-8">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-primary/20 text-primary text-sm font-medium border border-primary/20">
                    <i data-lucide="flask-conical" class="h-4 w-4 mr-2"></i>
                    {{ $locale == 'en' ? 'Research & Development' : 'Recherche & Développement' }}
                </div>
                
                <h2 class="text-4xl md:text-5xl font-bold leading-tight text-white">
                    {{ $home->getTranslation('sci_title', $locale) ?? ($locale == 'en' ? 'Backed by Science & Research' : 'Soutenu par la Science & la Recherche') }}
                </h2>
                
                <p class="text-gray-300 text-lg leading-relaxed">
                    {{ $home->getTranslation('sci_description', $locale) }}
                </p>
                
                <div class="space-y-6">
                    @if($home->sci_features)
                        @foreach($home->sci_features as $feature)
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-full bg-success/20 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check-circle-2" class="h-5 w-5 text-success"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white mb-2">{{ $locale == 'en' ? ($feature['title_en'] ?? '') : ($feature['title_fr'] ?? '') }}</h4>
                                <p class="text-gray-400 text-sm">{{ $locale == 'en' ? ($feature['desc_en'] ?? '') : ($feature['desc_fr'] ?? '') }}</p>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>

                <div class="pt-4">
                    <div class="inline-flex items-center gap-4 px-6 py-4 rounded-xl bg-card/10 backdrop-blur-md border border-white/10">
                        <div class="text-primary font-bold text-2xl">ISO 13485</div>
                        <div class="h-8 w-px bg-white/10"></div>
                        <div class="text-sm text-gray-300">{{ $locale == 'en' ? 'Internationally Certified' : 'Certifié Internationalement' }}</div>
                    </div>
                </div>
            </div>
            
            <div class="w-full lg:w-1/2 relative hidden lg:block">
               <!-- Image placement if needed -->
            </div>
        </div>
    </div>
</section>
@endif

<!-- Solutions Section -->
@if($tags->count() > 0)
<section class="py-20 bg-card/50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12 animate-features">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">
                {{ $locale == 'en' ? 'Our Solutions' : 'Nos Solutions' }}
            </h2>
            <p class="text-muted-foreground text-lg">
                {{ $locale == 'en' ? 'Advanced dermatological solutions' : 'Solutions dermatologiques avancées' }}
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($tags as $index => $tag)
            <a href="{{ route($locale . '.products', ['tag' => $tag->slug]) }}" 
               class="animate-solutions card p-6 rounded-xl hover:shadow-medical hover:border-primary/50 transition-all duration-300 text-center group"
               style="--stagger-index: {{ $index }};">
                <div class="w-12 h-12 mx-auto mb-4 rounded-full bg-primary/10 flex items-center justify-center group-hover:bg-primary/20 transition-colors">
                    <i data-lucide="sparkles" class="h-6 w-6 text-primary"></i>
                </div>
                <h3 class="font-semibold group-hover:text-primary transition-colors">{{ $tag->name }}</h3>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12 animate-products">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">
                {{ $locale == 'en' ? 'Featured Products' : 'Produits Vedettes' }}
            </h2>
            <p class="text-muted-foreground text-lg">
                {{ $locale == 'en' ? 'Our most popular solutions' : 'Nos solutions les plus populaires' }}
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredProducts as $index => $product)
            <a href="{{ route($locale . '.product.details', $product->slug) }}" 
               class="animate-products card rounded-xl overflow-hidden hover:shadow-medical hover:-translate-y-2 transition-all duration-300 group"
               style="--stagger-index: {{ $index }};">
                @if($product->image_url)
                <div class="aspect-square overflow-hidden bg-muted">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                </div>
                @endif
                <div class="p-6">
                    @if($product->category)
                    <span class="text-xs font-medium text-primary">{{ $product->category->name }}</span>
                    @endif
                    <h3 class="text-xl font-bold mt-2 mb-2 group-hover:text-primary transition-colors">{{ $product->name }}</h3>
                    <p class="text-muted-foreground text-sm line-clamp-2">{{ Str::limit($product->getDescription(), 100) }}</p>
                </div>
            </a>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route($locale . '.products') }}" class="btn-primary text-white px-8 py-3 rounded-lg hover:shadow-lg transition-all inline-flex items-center">
                {{ $locale == 'en' ? 'View All Products' : 'Voir Tous Produits' }}
                <i data-lucide="arrow-right" class="h-4 w-4 ml-2"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Contact Section -->
<!-- Detailed Contact Section -->
<section id="contact" class="py-20 bg-card/50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12 animate-contact">
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-primary/10 text-primary text-sm font-medium mb-6">
                <i data-lucide="user-check" class="h-4 w-4 mr-2"></i>
                {{ $locale == 'en' ? 'Get in Touch' : 'Contactez-Nous' }}
            </div>
            <h2 class="text-4xl md:text-5xl font-bold mb-4">
                {{ $locale == 'en' ? 'We\'re Here to Serve You' : 'Nous Sommes Ici pour Vous Servir' }}
            </h2>
            <p class="text-muted-foreground text-lg">
                {{ $locale == 'en' ? 'Our team of experts is ready to provide consultation and support' : 'Notre équipe d\'experts est prête à fournir consultation et support' }}
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <div class="card p-8 rounded-xl text-center hover:shadow-glow transition-all duration-300 group">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-primary/10 flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all">
                    <i data-lucide="phone" class="h-8 w-8"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">{{ $locale == 'en' ? 'Call Us' : 'Appelez-Nous' }}</h3>
                <p class="text-muted-foreground mb-4">{{ $locale == 'en' ? 'Contact us directly' : 'Contactez-nous directement' }}</p>
                <a href="tel:+33612638323" class="text-primary font-bold hover:underline text-lg decoration-2 underline-offset-4">+33 6 12 63 83 23</a>
            </div>

            <div class="card p-8 rounded-xl text-center hover:shadow-glow transition-all duration-300 group">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-primary/10 flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all">
                    <i data-lucide="mail" class="h-8 w-8"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">{{ $locale == 'en' ? 'Email Us' : 'Envoyez-nous un Email' }}</h3>
                <p class="text-muted-foreground mb-4">{{ $locale == 'en' ? 'Send your inquiry' : 'Envoyez votre demande' }}</p>
                <a href="mailto:info@beautelab.fr" class="text-primary font-bold hover:underline text-lg decoration-2 underline-offset-4">info@beautelab.fr</a>
            </div>

            <div class="card p-8 rounded-xl text-center hover:shadow-glow transition-all duration-300 group">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-primary/10 flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all">
                    <i data-lucide="map-pin" class="h-8 w-8"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">{{ $locale == 'en' ? 'Visit Us' : 'Visitez-Nous' }}</h3>
                <p class="text-muted-foreground mb-4">{{ $locale == 'en' ? 'Our headquarters in France' : 'Notre siège social en France' }}</p>
                <span class="text-primary font-bold text-lg">Strasbourg, France</span>
            </div>
        </div>
    </div>
</section>
@endsection
