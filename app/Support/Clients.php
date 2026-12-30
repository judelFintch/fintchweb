<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Clients affichés sur l'accueil.
 *
 * Pour ajouter un logo, déposer le fichier dans public/assets/clients/ sous le nom
 * du client : mutanda-mining.svg, quin-brandy.png… Sans fichier, le client n'apparaît pas.
 */
class Clients
{
    public const NAMES = [
        'Mutanda Mining',
        'Centre Médical Afya ni Baraka',
        'New Customs Agency',
        'Orion Group SARL',
        'Orion Centre d’Art',
        'DRC Care Medical',
        'Quin Brandy',
        'Nadia Store',
        'Jenocar SARL',
        'Renaissance Medical Center',
        'Collège Saint Paul',
        'École Bonne Bergère',
        'La Manne des Braves',
        'Prifaco SARL',
    ];

    /** Logos dessinés pour un fond noir. */
    private const ON_BLACK = ['Orion Group SARL', 'DRC Care Medical'];

    public static function all(): array
    {
        $clients = array_map(fn (string $name) => [
            'name' => $name,
            'logo' => self::logo($name),
            'onBlack' => in_array($name, self::ON_BLACK, true),
        ], self::NAMES);

        return array_values(array_filter($clients, fn (array $client) => $client['logo'] !== null));
    }

    private static function logo(string $name): ?string
    {
        foreach (['svg', 'webp', 'png', 'jpg', 'jpeg'] as $extension) {
            $path = 'assets/clients/'.Str::slug($name).'.'.$extension;

            if (is_file(public_path($path))) {
                return $path;
            }
        }

        return null;
    }
}
