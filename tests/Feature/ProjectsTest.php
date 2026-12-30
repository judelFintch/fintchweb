<?php

namespace Tests\Feature;

use App\Http\Livewire\PortfolioPage;
use App\Support\Clients;
use App\Support\Projects;
use Livewire\Livewire;
use Tests\TestCase;

class ProjectsTest extends TestCase
{
    public function test_home_page_lists_every_2026_project(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (Projects::of2026() as $project) {
            $response->assertSee($project['title']);
        }
    }

    public function test_mobile_menu_overlay_is_on_every_page(): void
    {
        foreach (['/', '/portfolio', '/contact', '/blog', '/devis', '/services/site-web'] as $url) {
            $this->get($url)->assertOk()->assertSee('data-overlay', false);
        }
    }

    public function test_client_sites_are_linked(): void
    {
        $home = $this->get('/')->assertOk();
        $portfolio = $this->get('/portfolio')->assertOk();

        foreach (['mutaconnect.fintchweb.com', 'clinicsoft.tech', 'demo.clinicsoft.tech', 'demo.kelasi.tech', 'konta360.fintchweb.com', 'nzela.oriongroupesarl.com', 'afyanibaraka.com', 'kelasi.tech', 'oriongroupesarl.com'] as $domain) {
            $home->assertSee('href="https://'.$domain.'/"', false);
            $portfolio->assertSee('href="https://'.$domain.'/"', false);
        }

        foreach (['drccaremedical.com', 'orioncentredart.com'] as $domain) {
            $portfolio->assertSee('href="https://'.$domain.'/"', false);
        }
    }

    public function test_mutaconnect_leads_and_links_its_client(): void
    {
        $this->assertSame('MutaConnect', Projects::all()[0]['title']);

        foreach (['/', '/portfolio'] as $url) {
            $this->get($url)->assertOk()->assertSee('href="https://www.mutandamining.com/fr"', false);
        }
    }

    public function test_portfolio_can_be_filtered(): void
    {
        Livewire::test(PortfolioPage::class)
            ->assertSee('NadhiyaStore')
            ->call('setCategory', '2026')
            ->assertSee('Konta360')
            ->assertDontSee('NadhiyaStore')
            ->call('setCategory', 'inconnue')
            ->assertSet('activeCategory', '2026');
    }

    public function test_project_images_exist(): void
    {
        foreach (Projects::all() as $project) {
            foreach (array_filter([$project['image'], $project['logo'] ?? null]) as $file) {
                $this->assertFileExists(public_path('assets/portfolio/'.$file));
            }
        }
    }

    public function test_home_page_shows_only_clients_with_a_logo(): void
    {
        $home = $this->get('/')->assertOk()->assertSee('assets/clients/mutanda-mining.svg', false);

        foreach (Clients::all() as $client) {
            $this->assertFileExists(public_path($client['logo']));
            $home->assertSee('alt="'.$client['name'].'"', false);
        }
    }
}
