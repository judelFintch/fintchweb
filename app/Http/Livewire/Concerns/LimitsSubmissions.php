<?php

namespace App\Http\Livewire\Concerns;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Limite les envois de formulaires publics, par adresse IP et par email saisi.
 */
trait LimitsSubmissions
{
    protected function tooManySubmissions(string $form): bool
    {
        $limits = [
            $form.':ip:'.request()->ip() => 10,
            $form.':email:'.sha1(Str::lower(trim($this->email))) => 3,
        ];

        foreach ($limits as $key => $max) {
            if (RateLimiter::tooManyAttempts($key, $max)) {
                $this->addError('send', 'Trop de demandes envoyées. Réessayez plus tard ou contactez-nous par WhatsApp.');

                return true;
            }
        }

        foreach (array_keys($limits) as $key) {
            RateLimiter::hit($key, 3600);
        }

        return false;
    }
}
