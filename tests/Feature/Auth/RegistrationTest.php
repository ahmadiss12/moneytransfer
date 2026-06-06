<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Services\WhatsAppOtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_are_created_and_sent_to_whatsapp_verification(): void
    {
        $this->mock(WhatsAppOtpService::class, function ($mock): void {
            $mock->shouldReceive('send')->once();
        });

        $response = $this->post('/register', [
            'email' => 'test@example.com',
            'phone_number' => '03123456',
            'account_type' => 'user',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('verify.whatsapp', absolute: false));
        $response->assertSessionHas('whatsapp_verification_user_id');

        $user = User::where('email', 'test@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('+9613123456', $user->phone);
        $this->assertFalse($user->whatsapp_verified);
    }
}
