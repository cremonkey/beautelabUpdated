<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BeautéLab - Gateway to Innovation in Dermatology')</title>
    <meta name="description" content="@yield('description', 'BeautéLab represents distinguished French formulation in dermatology and beauty')">
    @if(isset($setting) && $setting->site_favicon)
        <link rel="icon" type="image/png" href="{{ Storage::url($setting->site_favicon) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: 'hsl(220, 20%, 5%)',
                        foreground: 'hsl(210, 20%, 98%)',
                        card: 'hsl(220, 18%, 8%)',
                        'card-foreground': 'hsl(210, 20%, 98%)',
                        primary: 'hsl(210, 90%, 55%)',
                        'primary-glow': 'hsl(210, 90%, 65%)',
                        secondary: 'hsl(220, 18%, 12%)',
                        muted: 'hsl(220, 15%, 15%)',
                        'muted-foreground': 'hsl(210, 15%, 70%)',
                        accent: 'hsl(180, 75%, 50%)',
                        success: 'hsl(140, 70%, 55%)',
                        warning: 'hsl(45, 90%, 60%)',
                        border: 'hsl(220, 15%, 20%)',
                    }
                }
            }
        }
    </script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    @stack('styles')
    
    <style>
        body {
            background-color: hsl(220, 20%, 5%);
            color: hsl(210, 20%, 98%);
        }

        .card {
            background-color: hsl(220, 18%, 8%);
            border: 1px solid hsl(220, 15%, 20%);
            transition: all 0.3s ease;
        }

        .shadow-medical {
            box-shadow: 0 8px 32px -8px hsl(210 90% 55% / 0.3);
        }

        .shadow-card {
            box-shadow: 0 4px 16px -4px rgb(0 0 0 / 0.4);
        }

        .shadow-glow {
            box-shadow: 0 0 40px hsl(210 90% 65% / 0.5);
        }

        .btn-primary {
            background: linear-gradient(135deg, hsl(210, 90%, 55%), hsl(210, 90%, 65%));
            transition: all 0.3s ease;
        }

        /* Navigation Styles */
        .nav-link {
            position: relative;
            color: hsl(210, 15%, 70%);
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            font-weight: 500;
            font-size: 0.938rem;
        }

        .nav-link:hover {
            color: hsl(210, 90%, 55%);
            background-color: hsl(220, 18%, 12%);
        }

        .nav-link.active {
            color: hsl(210, 90%, 55%);
            background-color: hsl(210, 90%, 55%, 0.1);
        }

        .mobile-nav-link {
            color: hsl(210, 20%, 98%);
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .mobile-nav-link:hover {
            background-color: hsl(220, 18%, 12%);
            color: hsl(210, 90%, 55%);
        }

        /* Language Switcher */
        .language-switcher:hover .lang-dropdown {
            display: block;
        }

        .lang-option:first-child {
            border-bottom: 1px solid hsl(220, 15%, 20%);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Section-specific animations */
        .animate-hero {
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .animate-hero.active {
            opacity: 1;
            transform: translateX(0);
        }

        .animate-features {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.5s ease-out;
        }

        .animate-features.active {
            opacity: 1;
            transform: translateY(0);
        }

        .animate-solutions {
            opacity: 0;
            transform: scale(0.9);
            transition: all 0.4s ease-out;
        }

        .animate-solutions.active {
            opacity: 1;
            transform: scale(1);
        }

        .animate-products {
            opacity: 0;
            transform: translateX(50px);
            transition: all 0.5s ease-out;
        }

        .animate-products.active {
            opacity: 1;
            transform: translateX(0);
        }

        .animate-research {
            opacity: 0;
            transition: opacity 0.6s ease-out;
        }

        .animate-research.active {
            opacity: 1;
        }

        .animate-contact {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.5s ease-out;
        }

        .animate-contact.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Stagger effect for children */
        .stagger-item {
            transition-delay: calc(var(--stagger-index, 0) * 0.1s);
        }

        /* Smooth transitions on all interactive elements */
        a,
        button {
            transition: all 0.25s ease;
        }
    </style>
</head>
<body class="min-h-screen">
    @include('components.header')
    
    <main>
        @yield('content')
    </main>
    
    @include('components.footer')
    
    @stack('scripts')
    
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
        
        // Animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        // Observe all elements with animation classes
        document.querySelectorAll('[class*="animate-"]').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>
