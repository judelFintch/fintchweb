<?php

namespace Tests\Feature;

use App\Http\Livewire\AdminLoginPage;
use App\Http\Livewire\AdminQuoteRequestShowPage;
use App\Http\Livewire\QuoteRequestPage;
use App\Mail\NewQuoteRequestMail;
use App\Mail\QuoteRequestReceivedMail;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class QuoteBackOfficeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_the_admin_login(): void
    {
        $this->get('/admin/devis')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk();
    }

    public function test_admin_can_log_in(): void
    {
        $user = User::factory()->create(['password' => bcrypt('secret-test')]);

        Livewire::test(AdminLoginPage::class)
            ->set('email', $user->email)
            ->set('password', 'secret-test')
            ->call('login')
            ->assertRedirect(route('admin.quotes.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_quote_goes_from_public_form_to_back_office(): void
    {
        Mail::fake();

        Livewire::test(QuoteRequestPage::class)
            ->set('name', 'Client Test')
            ->set('email', 'client@example.com')
            ->set('project_type', 'site-vitrine')
            ->set('needs', 'Un site vitrine de cinq pages pour mon entreprise.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);

        Mail::assertSent(NewQuoteRequestMail::class);
        Mail::assertSent(QuoteRequestReceivedMail::class);

        $quote = QuoteRequest::sole();
        $this->actingAs(User::factory()->create());

        $this->get('/admin/devis')->assertOk()->assertSee('Client Test');
        $this->get(route('admin.quotes.show', $quote))->assertOk();
        $this->assertStringContainsString('Client Test', $this->get('/admin/devis/export/csv')->assertOk()->streamedContent());

        Livewire::test(AdminQuoteRequestShowPage::class, ['quoteRequest' => $quote])
            ->set('status', 'contacted')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('contacted', $quote->fresh()->status);
    }
}
