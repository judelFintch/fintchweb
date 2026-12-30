<?php

namespace Tests\Feature;

use App\Http\Livewire\AdminLoginPage;
use App\Http\Livewire\ContactPage;
use App\Http\Livewire\QuoteRequestPage;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_is_blocked_after_five_failures(): void
    {
        $user = User::factory()->create(['password' => bcrypt('secret-test')]);
        $login = fn (string $password) => Livewire::test(AdminLoginPage::class)
            ->set('email', $user->email)->set('password', $password)->call('login');

        for ($i = 0; $i < 5; $i++) {
            $login('mauvais')->assertHasErrors('email');
        }

        $login('secret-test')->assertHasErrors('email')->assertNoRedirect();
        $this->assertGuest();
    }

    public function test_quote_form_cannot_flood_an_email_address(): void
    {
        Mail::fake();
        $submit = fn () => Livewire::test(QuoteRequestPage::class)
            ->set('name', 'Client Test')->set('email', 'client@example.com')
            ->set('project_type', 'site-vitrine')
            ->set('needs', 'Un site vitrine de cinq pages pour mon entreprise.')
            ->call('submit');

        for ($i = 0; $i < 3; $i++) {
            $submit()->assertHasNoErrors();
        }

        $submit()->assertHasErrors('send')->assertSet('sent', false);
        $this->assertSame(3, QuoteRequest::count());
    }

    public function test_contact_form_is_limited_per_visitor(): void
    {
        Mail::fake();
        $send = fn (int $i) => Livewire::test(ContactPage::class)
            ->set('name', 'Client Test')->set('email', "client{$i}@example.com")
            ->set('subject', 'Site vitrine')->set('message', 'Bonjour, je souhaite un site.')
            ->call('send');

        for ($i = 0; $i < 10; $i++) {
            $send($i)->assertHasNoErrors();
        }

        $send(11)->assertHasErrors('send');
    }

    public function test_csv_export_neutralises_formulas(): void
    {
        QuoteRequest::create([
            'name' => '=HYPERLINK("https://example.com")', 'email' => 'client@example.com',
            'project_type' => 'site-vitrine', 'needs' => 'Un site vitrine de cinq pages.',
        ]);

        $csv = $this->actingAs(User::factory()->create())->get('/admin/devis/export/csv')->streamedContent();

        $this->assertStringContainsString("'=HYPERLINK", $csv);
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_admin_pages_and_export_require_login(): void
    {
        foreach (['/admin/devis', '/admin/devis/export/csv'] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
    }
}
