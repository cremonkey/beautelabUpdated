@php
    $locale = app()->getLocale();
    $setting = \App\Models\Setting::first();
@endphp

<footer class="bg-card border-t border-border mt-20">
    <div class="container mx-auto px-4 py-12">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
            <!-- Brand Section -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <i data-lucide="beaker" class="h-8 w-8 text-primary"></i>
                    <span class="text-2xl font-bold bg-gradient-to-r from-primary to-accent bg-clip-text text-transparent">
                        BeautéLab
                    </span>
                </div>
                <p class="text-muted-foreground text-sm leading-relaxed">
                    @if($locale == 'en')
                        Distinguished French formulation in dermatology and beauty.
                    @else
                        Formulation française distinguée en dermatologie et beauté.
                    @endif
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="font-semibold mb-4">{{ $locale == 'en' ? 'Quick Links' : 'Liens Rapides' }}</h3>
                <ul class="space-y-2">
                    <li><a href="{{ route($locale . '.home') }}" class="text-muted-foreground hover:text-primary transition-colors text-sm">{{ $locale == 'en' ? 'Home' : 'Accueil' }}</a></li>
                    <li><a href="{{ route($locale . '.about') }}" class="text-muted-foreground hover:text-primary transition-colors text-sm">{{ $locale == 'en' ? 'About Us' : 'À Propos' }}</a></li>
                    <li><a href="{{ route($locale . '.products') }}" class="text-muted-foreground hover:text-primary transition-colors text-sm">{{ $locale == 'en' ? 'Products' : 'Produits' }}</a></li>
                    <li><a href="{{ route($locale . '.research') }}" class="text-muted-foreground hover:text-primary transition-colors text-sm">{{ $locale == 'en' ? 'Research' : 'Recherche' }}</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="font-semibold mb-4">{{ $locale == 'en' ? 'Contact' : 'Contact' }}</h3>
                <ul class="space-y-2 text-sm text-muted-foreground">
                    @if($setting)
                        @if($setting->site_email)
                            <li class="flex items-start">
                                <i data-lucide="mail" class="h-4 w-4 mr-2 mt-0.5 flex-shrink-0"></i>
                                <a href="mailto:{{ $setting->site_email }}" class="hover:text-primary transition-colors">{{ $setting->site_email }}</a>
                            </li>
                        @endif
                        @if($setting->site_phone)
                            <li class="flex items-start">
                                <i data-lucide="phone" class="h-4 w-4 mr-2 mt-0.5 flex-shrink-0"></i>
                                <a href="tel:{{ $setting->site_phone }}" class="hover:text-primary transition-colors">{{ $setting->site_phone }}</a>
                            </li>
                        @endif
                        @if($setting->site_address)
                            <li class="flex items-start">
                                <i data-lucide="map-pin" class="h-4 w-4 mr-2 mt-0.5 flex-shrink-0"></i>
                                <span>{{ $setting->site_address }}</span>
                            </li>
                        @endif
                    @endif
                </ul>
            </div>

            <!-- Social Media -->
            <div>
                <h3 class="font-semibold mb-4">{{ $locale == 'en' ? 'Follow Us' : 'Suivez-Nous' }}</h3>
                <div class="flex space-x-3">
                    @if($setting && $setting->site_facebook)
                        <a href="{{ $setting->site_facebook }}" target="_blank" class="w-10 h-10 rounded-full bg-muted flex items-center justify-center hover:bg-primary hover:text-white transition-all">
                            <i data-lucide="facebook" class="h-5 w-5"></i>
                        </a>
                    @endif
                    @if($setting && $setting->site_instagram)
                        <a href="{{ $setting->site_instagram }}" target="_blank" class="w-10 h-10 rounded-full bg-muted flex items-center justify-center hover:bg-primary hover:text-white transition-all">
                            <i data-lucide="instagram" class="h-5 w-5"></i>
                        </a>
                    @endif
                    @if($setting && $setting->site_twitter)
                        <a href="{{ $setting->site_twitter }}" target="_blank" class="w-10 h-10 rounded-full bg-muted flex items-center justify-center hover:bg-primary hover:text-white transition-all">
                            <i data-lucide="twitter" class="h-5 w-5"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-t border-border pt-8 text-center text-sm text-muted-foreground">
            <p>
                © {{ date('Y') }} BeautéLab. 
                @if($locale == 'en')
                    All rights reserved.
                @else
                    Tous droits réservés.
                @endif
            </p>
        </div>
    </div>
</footer>
