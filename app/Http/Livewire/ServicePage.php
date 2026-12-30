<?php

namespace App\Http\Livewire;

use App\Support\Projects;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ServicePage extends Component
{
    public string $slug;

    public function mount(string $slug): void
    {
        abort_unless(array_key_exists($slug, self::services()), 404);

        $this->slug = $slug;
    }

    public static function services(): array
    {
        return [
            'site-web' => [
                'title' => 'Création de site web',
                'summary' => 'Sites vitrines rapides, adaptés au téléphone et pensés pour convaincre, pour les PME, les commerces et les indépendants.',
                'project_type' => 'site-vitrine',
                'budget' => '500-1000',
                'items' => ['Design adapté au téléphone', 'Pages essentielles', 'Formulaire de contact', 'Référencement technique de base', 'Formation à la livraison'],
            ],
            'ecommerce' => [
                'title' => 'Création de site e-commerce',
                'summary' => 'Boutiques en ligne performantes avec catalogue, panier, paiement, gestion des commandes et suivi commercial.',
                'project_type' => 'e-commerce',
                'budget' => '1000-3000',
                'items' => ['Catalogue produits', 'Tunnel de commande', 'Paiement et livraison', 'Tableau de bord ventes', 'Optimisation des ventes'],
            ],
            'logiciel-metier' => [
                'title' => 'Logiciel métier sur mesure',
                'summary' => 'Applications web, ERP, POS et tableaux de bord construits autour de vos opérations internes.',
                'project_type' => 'logiciel-metier',
                'budget' => '3000-5000',
                'items' => ['Analyse des processus', 'Rôles et permissions', 'Rapports et exports', 'Intégrations API', 'Support évolutif'],
            ],
            'emails-professionnels' => [
                'title' => 'Emails professionnels',
                'summary' => 'Adresses email privées et professionnelles rattachées au domaine de votre entreprise, comme nom@entreprise.com.',
                'project_type' => 'emails-professionnels',
                'budget' => 'a-definir',
                'items' => ['Adresses email personnalisées', 'Configuration du nom de domaine', 'Sécurisation SPF, DKIM et DMARC', 'Webmail, mobile et ordinateur', 'Migration et assistance'],
            ],
            'cloud-microsoft-365' => [
                'title' => 'Cloud et Microsoft 365',
                'summary' => 'Des outils cloud bien configurés pour centraliser vos documents, fluidifier la collaboration et sécuriser le travail de vos équipes.',
                'project_type' => 'cloud-microsoft-365',
                'budget' => 'a-definir',
                'items' => ['Microsoft 365 et gestion des comptes', 'SharePoint et intranet collaboratif', 'Teams et espaces de travail', 'OneDrive et partage documentaire', 'Migration, sécurité et accompagnement'],
            ],
            'cameras-surveillance' => [
                'title' => 'Caméras de surveillance',
                'summary' => 'Installation CCTV et IP avec accès distant, vision nocturne et configuration adaptée à vos locaux.',
                'project_type' => 'camera-surveillance',
                'budget' => 'a-definir',
                'items' => ['Audit du site', 'Choix des caméras', 'Installation et câblage', 'Accès mobile', 'Maintenance préventive'],
            ],
            'maintenance' => [
                'title' => 'Maintenance et support',
                'summary' => 'Suivi technique, mises à jour, corrections, sauvegardes et surveillance pour garder vos outils fiables.',
                'project_type' => 'maintenance',
                'budget' => 'a-definir',
                'items' => ['Mises à jour', 'Sauvegardes', 'Surveillance', 'Corrections rapides', 'Rapports mensuels'],
            ],
        ];
    }

    public function render()
    {
        // Seules les pages dont le portfolio contient de vrais exemples en affichent.
        $category = ['site-web' => 'web', 'logiciel-metier' => 'logiciel'][$this->slug] ?? null;

        return view('frontend.service', [
            'service' => self::services()[$this->slug],
            'projects' => $category ? array_slice(Projects::filter($category), 0, 3) : [],
            'otherServices' => array_diff_key(self::services(), [$this->slug => true]),
        ])->title(__(self::services()[$this->slug]['title']).' — Fintch Web');
    }
}
