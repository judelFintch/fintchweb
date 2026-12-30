<?php

namespace App\Http\Livewire;

use App\Support\PrivacyPolicy;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Politique de confidentialité — Fintch Web')]
class PrivacyPage extends Component
{
    public function render()
    {
        return view('frontend.privacy', [
            'sections' => PrivacyPolicy::sections(app()->getLocale()),
        ]);
    }
}
