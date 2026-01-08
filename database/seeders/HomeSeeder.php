<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Home;

class HomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Home::create([
            // Hero Section
            'h_title_en' => 'BeautéLab - Gateway to Innovation in Dermatology',
            'h_title_fr' => 'BeautéLab - Porte d\'entrée vers l\'innovation en dermatologie',
            'h_description_en' => 'We represent distinguished French formulation in the field of dermatology and beauty in the Middle East, relying on advanced French technologies to provide innovative, scientifically proven, and clinically tested solutions.',
            'h_description_fr' => 'Nous représentons une formulation française distinguée dans le domaine de la dermatologie et de la beauté au Moyen-Orient, en nous appuyant sur des technologies françaises avancées pour fournir des solutions innovantes, scientifiquement prouvées et cliniquement testées.',
            
            // About Section
            'About_en' => 'BeautéLab represents distinguished French formulation in dermatology and beauty. We combine French elegance with scientific precision to deliver advanced solutions in aesthetic dermatology.',
            'About_fr' => 'BeautéLab représente une formulation française distinguée en dermatologie et beauté. Nous combinons l\'élégance française avec la précision scientifique pour offrir des solutions avancées en dermatologie esthétique.',
            
            // Vision Section
            'Vision_en' => 'To be the leading provider of innovative dermatological solutions in the Middle East, setting new standards in aesthetic medicine through French expertise and scientific excellence.',
            'Vision_fr' => 'Être le principal fournisseur de solutions dermatologiques innovantes au Moyen-Orient, en établissant de nouvelles normes en médecine esthétique grâce à l\'expertise française et à l\'excellence scientifique.',
            
            // Mission Section
            'Mission_en' => 'Our mission is to provide cutting-edge French dermatological products backed by scientific research, ensuring safety, efficacy, and exceptional results for our clients.',
            'Mission_fr' => 'Notre mission est de fournir des produits dermatologiques français de pointe soutenus par la recherche scientifique, garantissant sécurité, efficacité et résultats exceptionnels pour nos clients.',
            
            // Values Section
            'Values_en' => 'Excellence, Innovation, Integrity, Safety, and Scientific Precision are the core values that drive everything we do.',
            'Values_fr' => 'Excellence, Innovation, Intégrité, Sécurité et Précision Scientifique sont les valeurs fondamentales qui orientent tout ce que nous faisons.',
            
            // History Section
            'history_en' => '15+ years of excellence in bringing French innovation to the Middle East beauty industry.',
            'history_fr' => 'Plus de 15 ans d\'excellence en apportant l\'innovation française à l\'industrie de la beauté du Moyen-Orient.',
        ]);
    }
}
