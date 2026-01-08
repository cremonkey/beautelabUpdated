@extends('layouts.app')

@section('title', app()->getLocale() == 'en' ? 'Contact Us - BeautéLab' : 'Contactez-Nous - BeautéLab')

@section('content')
<div class="pt-32 pb-20 relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 z-0">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary/20 rounded-full blur-[100px] opacity-30 animate-pulse-slow"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-secondary/20 rounded-full blur-[100px] opacity-30 animate-pulse-slow" style="animation-delay: 1s;"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-16 animate-fade-in-up">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-primary/10 text-primary text-sm font-medium mb-6">
                    <i data-lucide="mail-plus" class="h-4 w-4 mr-2"></i>
                    {{ app()->getLocale() == 'en' ? 'Get in Touch' : 'Contactez-Nous' }}
                </div>
                <h1 class="text-4xl md:text-5xl font-bold mb-6">
                    {{ app()->getLocale() == 'en' ? 'We\'d Love to Hear from You' : 'Nous Aimerions Avoir de Vos Nouvelles' }}
                </h1>
                <p class="text-muted-foreground text-lg">
                    {{ app()->getLocale() == 'en' ? 'Have a question about our products or partnership opportunities? Fill out the form below.' : 'Vous avez des questions sur nos produits ou des opportunités de partenariat ? Remplissez le formulaire ci-dessous.' }}
                </p>
            </div>

            <!-- Form Container -->
            <div class="bg-card/50 backdrop-blur-xl border border-border/50 rounded-2xl p-8 md:p-12 shadow-2xl animate-fade-in-up" style="animation-delay: 0.1s;">
                
                @if(session('success'))
                <div class="mb-8 p-4 rounded-lg bg-success/20 border border-success/30 text-success flex items-center">
                    <i data-lucide="check-circle" class="h-5 w-5 mr-3"></i>
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ route(app()->getLocale() . '.contact.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="name" class="text-sm font-medium text-foreground">
                                {{ app()->getLocale() == 'en' ? 'Full Name' : 'Nom Complet' }} <span class="text-primary">*</span>
                            </label>
                            <input type="text" id="name" name="name" required class="w-full bg-background/50 border border-input rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none" placeholder="{{ app()->getLocale() == 'en' ? 'John Doe' : 'Jean Dupont' }}">
                        </div>
                        
                        <div class="space-y-2">
                            <label for="email" class="text-sm font-medium text-foreground">
                                {{ app()->getLocale() == 'en' ? 'Email Address' : 'Adresse Email' }} <span class="text-primary">*</span>
                            </label>
                            <input type="email" id="email" name="email" required class="w-full bg-background/50 border border-input rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none" placeholder="john@example.com">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="phone" class="text-sm font-medium text-foreground">
                                {{ app()->getLocale() == 'en' ? 'Phone (Optional)' : 'Téléphone (Optionnel)' }}
                            </label>
                            <input type="tel" id="phone" name="phone" class="w-full bg-background/50 border border-input rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none" placeholder="+33 6 12 34 56 78">
                        </div>
                        
                        <div class="space-y-2">
                            <label for="subject" class="text-sm font-medium text-foreground">
                                {{ app()->getLocale() == 'en' ? 'Subject' : 'Sujet' }}
                            </label>
                            <input type="text" id="subject" name="subject" class="w-full bg-background/50 border border-input rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none" placeholder="{{ app()->getLocale() == 'en' ? 'Product Inquiry' : 'Demande sur un produit' }}">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="message" class="text-sm font-medium text-foreground">
                            {{ app()->getLocale() == 'en' ? 'Message' : 'Message' }} <span class="text-primary">*</span>
                        </label>
                        <textarea id="message" name="message" required rows="5" class="w-full bg-background/50 border border-input rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none resize-none" placeholder="{{ app()->getLocale() == 'en' ? 'How can we help you?' : 'Comment pouvons-nous vous aider ?' }}"></textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full md:w-auto btn-primary text-white px-8 py-4 rounded-lg hover:shadow-glow transition-all duration-300 inline-flex items-center justify-center font-bold text-lg group">
                            <span>{{ app()->getLocale() == 'en' ? 'Send Message' : 'Envoyer le Message' }}</span>
                            <i data-lucide="send" class="ml-2 h-5 w-5 group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
