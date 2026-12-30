<?php

namespace App\Http\Livewire;

use App\Support\Projects;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Réalisations — Fintch Web')]
class PortfolioPage extends Component
{
    public const CATEGORIES = [
        'all' => 'Tous les projets',
        '2026' => 'Projets 2026',
        'logiciel' => 'Logiciels',
        'web' => 'Sites web',
    ];

    public string $activeCategory = 'all';

    public function setCategory(string $category): void
    {
        if (array_key_exists($category, self::CATEGORIES)) {
            $this->activeCategory = $category;
        }
    }

    public function render()
    {
        return view('frontend.portfolio', [
            'categories' => self::CATEGORIES,
            'projects' => Projects::filter($this->activeCategory),
        ]);
    }
}
