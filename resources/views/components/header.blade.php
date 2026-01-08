@php
    $locale = app()->getLocale();
    $currentRoute = request()->route()->getName();
@endphp

<header class="sticky top-0 z-50 border-b border-border bg-card/95 backdrop-blur-lg shadow-md">
    <div class="container mx-auto px-4 py-3">
        <div class="flex items-center justify-between">
            <a href="{{ route($locale . '.home') }}" class="flex items-center space-x-2 hover:opacity-90 transition-opacity">
                @if($setting && $setting->site_logo)
                    <img src="{{ Storage::url($setting->site_logo) }}" alt="{{ $setting->site_name ?? 'BeautéLab' }}" class="h-10 w-auto">
                @else
                    <i data-lucide="beaker" class="h-8 w-8 text-primary"></i>
                    <span class="text-2xl font-bold bg-gradient-to-r from-primary to-accent bg-clip-text text-transparent">
                        {{ $setting->site_name ?? 'BeautéLab' }}
                    </span>
                @endif
            </a>

            <nav class="hidden lg:flex items-center space-x-6">
                <a href="{{ route($locale . '.home') }}" 
                   class="nav-link {{ str_contains($currentRoute, 'home') ? 'active' : '' }}">
                    {{ $locale == 'en' ? 'Home' : 'Accueil' }}
                </a>
                <a href="{{ route($locale . '.about') }}" 
                   class="nav-link {{ str_contains($currentRoute, 'about') ? 'active' : '' }}">
                    {{ $locale == 'en' ? 'About' : 'À Propos' }}
                </a>
                <a href="{{ route($locale . '.products') }}" 
                   class="nav-link {{ str_contains($currentRoute, 'product') ? 'active' : '' }}">
                    {{ $locale == 'en' ? 'Products' : 'Produits' }}
                </a>
                <a href="{{ route($locale . '.research') }}" 
                   class="nav-link {{ str_contains($currentRoute, 'research') ? 'active' : '' }}">
                    {{ $locale == 'en' ? 'Research' : 'Recherche' }}
                </a>
                <a href="{{ route($locale . '.contact') }}" class="nav-link {{ str_contains($currentRoute, 'contact') ? 'active' : '' }}">
                    {{ $locale == 'en' ? 'Contact' : 'Contact' }}
                </a>
            </nav>

            <div class="hidden lg:flex items-center space-x-3">
                <!-- Language Switcher -->
                <!-- Language Switcher -->
                <div class="relative group z-50">
                    <button class="flex items-center space-x-2 px-3 py-2 rounded-lg border border-border hover:border-primary/50 transition-all bg-card/50">
                        <i data-lucide="globe" class="h-4 w-4 text-muted-foreground group-hover:text-primary transition-colors"></i>
                        <span class="text-sm font-medium">{{ strtoupper($locale) }}</span>
                        <i data-lucide="chevron-down" class="h-3 w-3 text-muted-foreground group-hover:rotate-180 transition-transform duration-300"></i>
                    </button>
                    
                    <!-- Invisible bridge to prevent closing when moving mouse -->
                    <div class="absolute -bottom-2 left-0 w-full h-2 bg-transparent"></div>

                    <div class="absolute right-0 top-full mt-2 w-40 card rounded-xl shadow-xl border border-border overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transform translate-y-2 group-hover:translate-y-0 transition-all duration-300 z-50">
                        <div class="p-1">
                            <a href="{{ route('en.' . str_replace($locale . '.', '', $currentRoute), request()->route()->parameters()) }}" 
                               class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-primary/10 transition-colors {{ $locale == 'en' ? 'bg-muted/50' : '' }}">
                                <span class="text-xl">🇬🇧</span>
                                <span class="text-sm font-medium {{ $locale == 'en' ? 'text-primary' : '' }}">English</span>
                                @if($locale == 'en')
                                    <i data-lucide="check" class="h-3 w-3 text-primary ml-auto"></i>
                                @endif
                            </a>
                            <a href="{{ route('fr.' . str_replace($locale . '.', '', $currentRoute), request()->route()->parameters()) }}" 
                               class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-primary/10 transition-colors {{ $locale == 'fr' ? 'bg-muted/50' : '' }}">
                                <span class="text-xl">🇫🇷</span>
                                <span class="text-sm font-medium {{ $locale == 'fr' ? 'text-primary' : '' }}">Français</span>
                                @if($locale == 'fr')
                                    <i data-lucide="check" class="h-3 w-3 text-primary ml-auto"></i>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ route($locale . '.contact') }}" class="btn-primary text-white px-4 py-2 rounded-lg hover:shadow-lg transition-all duration-300 inline-flex items-center">
                    <i data-lucide="phone" class="h-4 w-4 mr-2"></i>
                    <span class="text-sm font-medium">{{ $locale == 'en' ? 'Contact Us' : 'Nous Contacter' }}</span>
                </a>
            </div>

            <button id="mobile-menu-btn" class="lg:hidden p-2 hover:bg-muted/50 rounded-lg transition-colors">
                <i data-lucide="menu" class="h-6 w-6"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden mt-4 pb-4 border-t border-border pt-4">
            <nav class="flex flex-col space-y-3">
                <a href="{{ route($locale . '.home') }}" class="mobile-nav-link">
                    {{ $locale == 'en' ? 'Home' : 'Accueil' }}
                </a>
                <a href="{{ route($locale . '.about') }}" class="mobile-nav-link">
                    {{ $locale == 'en' ? 'About' : 'À Propos' }}
                </a>
                <a href="{{ route($locale . '.products') }}" class="mobile-nav-link">
                    {{ $locale == 'en' ? 'Products' : 'Produits' }}
                </a>
                <a href="{{ route($locale . '.research') }}" class="mobile-nav-link">
                    {{ $locale == 'en' ? 'Research' : 'Recherche' }}
                </a>
                <a href="{{ route($locale . '.contact') }}" class="mobile-nav-link">
                    {{ $locale == 'en' ? 'Contact' : 'Contact' }}
                </a>

                <div class="pt-3 border-t border-border mt-3">
                    <p class="text-xs text-muted-foreground mb-2">{{ $locale == 'en' ? 'Language' : 'Langue' }}</p>
                    <div class="flex gap-2">
                        <a href="{{ route('en.' . str_replace($locale . '.', '', $currentRoute), request()->route()->parameters()) }}" 
                           class="flex-1 flex items-center justify-center space-x-2 px-3 py-2 {{ $locale == 'en' ? 'bg-primary/10 text-primary' : 'border border-border' }} rounded-lg hover:bg-muted/50 transition-colors">
                            <span>🇬🇧</span>
                            <span class="text-sm">EN</span>
                        </a>
                        <a href="{{ route('fr.' . str_replace($locale . '.', '', $currentRoute), request()->route()->parameters()) }}" 
                           class="flex-1 flex items-center justify-center space-x-2 px-3 py-2 {{ $locale == 'fr' ? 'bg-primary/10 text-primary' : 'border border-border' }} rounded-lg hover:bg-muted/50 transition-colors">
                            <span>🇫🇷</span>
                            <span class="text-sm">FR</span>
                        </a>
                    </div>
                </div>

                <a href="{{ route($locale . '.contact') }}" class="btn-primary text-white px-4 py-3 rounded-lg hover:shadow-lg transition-all duration-300 inline-flex items-center justify-center mt-3">
                    <i data-lucide="phone" class="h-4 w-4 mr-2"></i>
                    {{ $locale == 'en' ? 'Contact Us' : 'Nous Contacter' }}
                </a>
            </nav>
        </div>
    </div>
</header>
