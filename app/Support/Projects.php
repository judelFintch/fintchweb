<?php

namespace App\Support;

/**
 * Source unique des réalisations, utilisée par l'accueil et le portfolio.
 *
 * status : « En service », « En développement » ou null (rien d'affiché).
 */
class Projects
{
    public static function all(): array
    {
        // Les trois premiers projets sont mis en valeur sur l'accueil.
        return [
            [
                'title' => 'MutaConnect', 'sector' => 'Mines', 'category' => 'logiciel', 'y2026' => true, 'status' => null,
                'desc' => 'Le portail intranet de Mutanda Mining, producteur de cuivre et de cobalt au Lualaba : actualités, documents validés, alertes de sécurité, espaces de travail et recrutement, en français et en anglais.',
                'result' => 'Conçu pour que les employés se connectent avec leur compte d’entreprise habituel.',
                'tags' => ['Laravel', 'Active Directory', 'SQL Server'], 'image' => 'mutaconnect.webp', 'url' => 'https://mutaconnect.fintchweb.com/',
                'client' => ['name' => 'Mutanda Mining', 'url' => 'https://www.mutandamining.com/fr'],
            ],
            [
                'title' => 'NZELA', 'sector' => 'Médias', 'category' => 'logiciel', 'y2026' => true, 'status' => 'En développement',
                'desc' => 'La plateforme de streaming d’Orion Group : films, séries et émissions africaines à la demande, avec un mode économe pour les connexions limitées.',
                'result' => 'Le lecteur annonce la consommation de données et reprend la lecture là où elle s’est arrêtée.',
                'tags' => ['Laravel', 'Vidéo HLS', 'Éco data'], 'image' => 'nzela.webp', 'url' => 'https://nzela.oriongroupesarl.com/',
            ],
            [
                'title' => 'ClinicSoft', 'sector' => 'Santé', 'category' => 'logiciel', 'y2026' => true, 'status' => 'En service',
                'desc' => 'Toute la clinique dans un seul logiciel : réception, consultations, laboratoire, imagerie, maternité, pharmacie, caisse et comptabilité.',
                'result' => 'En 2026 : visionneuse d’imagerie médicale, comptes rendus validés et suivi quotidien des dossiers.',
                'tags' => ['Laravel', 'Livewire', '74 accès métier'], 'image' => 'clinicsoft.webp', 'url' => 'https://clinicsoft.tech/', 'demo' => 'https://demo.clinicsoft.tech/',
            ],
            [
                'title' => 'Centre Médical Afya ni Baraka', 'sector' => 'Santé', 'category' => 'web', 'y2026' => true, 'status' => 'En service',
                'desc' => 'Le site d’un centre médical de Lubumbashi : services, équipe, itinéraire et réservation en ligne.',
                'result' => 'Le patient demande son rendez-vous et trouve son chemin depuis son téléphone.',
                'tags' => ['Laravel', 'Rendez-vous en ligne', 'Carte'], 'image' => 'afya-ni-baraka.webp', 'url' => 'https://afyanibaraka.com/',
            ],
            [
                'title' => 'Kelasi', 'sector' => 'Éducation', 'category' => 'logiciel', 'y2026' => true, 'status' => 'En service',
                'desc' => 'La gestion quotidienne de l’école : inscriptions, classes, paiements, dépenses, stocks et rapports.',
                'result' => 'Adopté par le Collège Saint Paul et l’École Bonne Bergère.',
                'tags' => ['PHP', 'MySQL', 'USD et CDF'], 'image' => 'kelasi.webp', 'url' => 'https://kelasi.tech/', 'demo' => 'https://demo.kelasi.tech/',
            ],
            [
                'title' => 'Konta360', 'sector' => 'Comptabilité', 'category' => 'logiciel', 'y2026' => true, 'status' => 'En service',
                'desc' => 'De la facture au bilan : devis, factures, trésorerie et états financiers pour les entreprises de l’espace OHADA.',
                'result' => 'Les écritures comptables se créent à partir des factures et des paiements.',
                'tags' => ['Laravel', 'SYSCOHADA', 'Multi-sociétés'], 'image' => 'konta360.webp', 'url' => 'https://konta360.fintchweb.com/',
            ],
            [
                'title' => 'Orion Group SARL', 'sector' => 'Entreprise', 'category' => 'web', 'y2026' => true, 'status' => 'En service',
                'desc' => 'Le site institutionnel d’un groupe multisectoriel de Lubumbashi, avec ses activités, ses réalisations et ses partenaires.',
                'result' => 'L’équipe modifie elle-même les contenus depuis son espace d’administration.',
                'tags' => ['Laravel', 'Filament', 'Contenu modifiable'], 'image' => 'orion-group.webp', 'url' => 'https://oriongroupesarl.com/',
            ],
            [
                'title' => 'Batela', 'sector' => 'Logistique', 'category' => 'logiciel', 'y2026' => true, 'status' => 'En développement',
                'desc' => 'La gestion d’un entrepôt sous douane : camions, marchandises, factures et bons de sortie, de la guérite à la livraison.',
                'result' => 'La saisie se fait sur téléphone, directement sur le terrain.',
                'tags' => ['Laravel', 'Filament', 'QR codes'], 'image' => null, 'logo' => 'batela-logo.svg', 'url' => null,
            ],
            [
                'title' => 'New Customs Agency', 'sector' => 'Douane', 'category' => 'logiciel', 'y2026' => true, 'status' => 'En service',
                'desc' => 'Le suivi des dossiers en douane, des caisses en dollars et en francs, et des opérations de l’agence.',
                'result' => 'Chaque opération affiche son auteur, et les modifications sont tracées.',
                'tags' => ['Laravel', 'Livewire', 'Caisse'], 'image' => null, 'url' => null,
            ],
            [
                'title' => 'Smart Hardware ERP', 'sector' => 'Commerce', 'category' => 'logiciel', 'y2026' => true, 'status' => null,
                'desc' => 'La quincaillerie pilotée d’un seul endroit : caisse, magasins, dépôts, achats, transferts et inventaires.',
                'result' => 'Une vue consolidée du stock dans tous les magasins et dépôts.',
                'tags' => ['Laravel', 'Livewire', 'Multi-dépôts'], 'image' => 'smarthardware.webp', 'url' => null,
            ],
            [
                'title' => 'AsyDec', 'sector' => 'Douane', 'category' => 'logiciel', 'y2026' => true, 'status' => null,
                'desc' => 'Un outil libre qui prépare et recalcule les déclarations douanières ASYCUDA.',
                'result' => 'Fret, assurance, taxes et totaux sont recalculés ensemble à partir des articles.',
                'tags' => ['Python', 'XML ASYCUDA', 'Open source'], 'image' => null, 'url' => 'https://github.com/judelFintch/asydec',
            ],
            [
                'title' => 'DRC Care Medical', 'sector' => 'Santé', 'category' => 'web', 'y2026' => false, 'status' => 'En service',
                'desc' => 'Le site d’un fournisseur de matériel médical et hospitalier présent à Lubumbashi, Kinshasa, Kasumbalesa et Kolwezi.',
                'result' => 'Le catalogue et la demande de devis sont accessibles en ligne, en français et en anglais.',
                'tags' => ['Site web', 'Catalogue', 'Bilingue'], 'image' => null, 'url' => 'https://drccaremedical.com/',
            ],
            [
                'title' => 'NadhiyaStore', 'sector' => 'Commerce', 'category' => 'logiciel', 'y2026' => false, 'status' => null,
                'desc' => 'La caisse et le stock du magasin : lecture de codes-barres, catalogue, alertes, fournisseurs et rapports de ventes.',
                'result' => 'Les rapports de vente se consultent à tout moment.',
                'tags' => ['Laravel', 'Livewire', 'Caisse'], 'image' => 'nadhiyastore.webp', 'url' => null,
            ],
            [
                'title' => 'Orion Centre d’Art', 'sector' => 'Culture', 'category' => 'web', 'y2026' => false, 'status' => 'En service',
                'desc' => 'Le site d’un centre d’art multidisciplinaire : galerie, formations, événements, podcasts et blog.',
                'result' => '« Un site qui nous ressemble vraiment — moderne, vivant, et facile à faire évoluer. »',
                'tags' => ['Site web', 'Événements', 'Blog'], 'image' => 'orion.webp', 'url' => 'https://orioncentredart.com/',
            ],
            [
                'title' => 'ConsForest Maniema', 'sector' => 'Environnement', 'category' => 'web', 'y2026' => false, 'status' => 'En service',
                'desc' => 'Le site d’un programme de conservation forestière : crédits carbone REDD+, impact social et galerie de terrain.',
                'result' => 'Une vitrine pour dialoguer avec les partenaires internationaux.',
                'tags' => ['Site web', 'ONG', 'Actualités'], 'image' => 'consforest.webp', 'url' => 'https://consforestmaniema.com/',
            ],
            [
                'title' => 'La Manne des Braves', 'sector' => 'Douane', 'category' => 'web', 'y2026' => false, 'status' => 'En service',
                'desc' => 'Le site institutionnel d’un transitaire officiel en RDC, actif aussi dans la construction et la sous-traitance.',
                'result' => 'Les services, les valeurs et les implantations de l’entreprise, présentés clairement.',
                'tags' => ['Site web', 'Transit', 'Entreprise'], 'image' => null, 'url' => 'https://mannedesbraves.com/',
            ],
        ];
    }

    public static function of2026(): array
    {
        return array_values(array_filter(self::all(), fn (array $project) => $project['y2026']));
    }

    public static function filter(string $category): array
    {
        return match ($category) {
            'all' => self::all(),
            '2026' => self::of2026(),
            default => array_values(array_filter(self::all(), fn (array $project) => $project['category'] === $category)),
        };
    }
}
