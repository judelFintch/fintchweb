<?php

namespace App\Http\Livewire;

use App\Support\Clients;
use App\Support\Projects;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Fintch Web — Logiciels métier et sites web en RDC')]
class HomePage extends Component
{
    public function render()
    {
        $projects = Projects::of2026();

        return view('frontend.index', [
            'clients' => Clients::all(),
            'projectCount' => count($projects),
            'featured' => array_slice($projects, 0, 6),
            'others' => array_slice($projects, 6),
        ]);
    }
}
