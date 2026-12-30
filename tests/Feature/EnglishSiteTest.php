<?php

namespace Tests\Feature;

use App\Http\Livewire\ContactPage;
use App\Http\Livewire\ServicePage;
use App\Models\QuoteRequest;
use App\Support\Projects;
use Livewire\Livewire;
use Tests\TestCase;

class EnglishSiteTest extends TestCase
{
    public function test_projects_and_services_are_translated(): void
    {
        $texts = [];

        foreach (Projects::all() as $project) {
            array_push($texts, $project['desc'], $project['result']);
        }

        foreach (ServicePage::services() as $service) {
            array_push($texts, $service['title'], $service['summary'], ...$service['items']);
        }

        foreach (QuoteRequest::packDefaults() as $pack) {
            $texts[] = $pack['needs'];
        }

        $translations = json_decode(file_get_contents(lang_path('en.json')), true);

        foreach ($texts as $text) {
            $this->assertArrayHasKey($text, $translations);
        }
    }

    public function test_pages_follow_the_language_of_the_url(): void
    {
        $this->get('/en')->assertOk()->assertSee('<html lang="en">', false)->assertSee('Our work')->assertDontSee('Réalisations');
        $this->get('/')->assertOk()->assertSee('<html lang="fr">', false)->assertSee('Réalisations')->assertDontSee('Our work');
    }

    public function test_form_errors_are_in_english_on_the_english_site(): void
    {
        app()->setLocale('en');

        Livewire::test(ContactPage::class)->call('send')->assertSee('Your name is required.');
    }

    public function test_privacy_policy_is_linked_and_available_in_both_languages(): void
    {
        $this->get('/contact')->assertSee(route('pages.privacy'), false)->assertDontSee('href="#"', false);
        $this->get('/confidentialite')->assertOk()->assertSee('Vos droits');
        $this->get('/en/privacy')->assertOk()->assertSee('Your rights');
    }
}
