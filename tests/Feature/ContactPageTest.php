<?php

namespace Tests\Feature;

use App\Http\Livewire\ContactPage;
use App\Mail\ContactMessageMail;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    private function filledForm()
    {
        return Livewire::test(ContactPage::class)
            ->set('name', 'Client Test')
            ->set('email', 'client@example.com')
            ->set('subject', 'Site vitrine')
            ->set('message', 'Bonjour, je souhaite un site.');
    }

    public function test_message_is_sent_to_the_admin(): void
    {
        Mail::fake();

        $this->filledForm()->call('send')->assertHasNoErrors()->assertSet('sent', true);

        Mail::assertSent(ContactMessageMail::class, function ($mail) {
            $mail->assertSeeInHtml('Bonjour, je souhaite un site.');

            return $mail->hasTo(config('mail.admin_address')) && $mail->hasReplyTo('client@example.com');
        });
    }

    public function test_failed_delivery_keeps_the_message_and_shows_an_error(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP down'));

        $this->filledForm()->call('send')
            ->assertHasErrors('send')
            ->assertSet('sent', false)
            ->assertSet('message', 'Bonjour, je souhaite un site.');
    }

    public function test_invalid_message_is_not_sent(): void
    {
        Mail::fake();

        Livewire::test(ContactPage::class)->call('send')->assertHasErrors(['name', 'email', 'subject', 'message']);

        Mail::assertNothingSent();
    }
}
