<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticatedSessionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_is_available_to_guests(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertDontSee('Register');
    }

    public function test_guests_are_redirected_to_login_from_documents(): void
    {
        $response = $this->get(route('documents.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_guests_are_redirected_to_login_from_chat(): void
    {
        $response = $this->get(route('chat.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_valid_credentials_authenticate_and_redirect_to_documents(): void
    {
        $user = User::factory()->create([
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('documents.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_valid_credentials_redirect_to_the_originally_requested_page(): void
    {
        $user = User::factory()->create([
            'email' => 'jane@example.com',
            'password' => 'password123',
        ]);

        $this->get(route('chat.index'))->assertRedirect(route('login'));

        $response = $this->post(route('login.store'), [
            'email' => 'jane@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('chat.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_return_an_authentication_error(): void
    {
        User::factory()->create([
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'john@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['email' => trans('auth.failed')]);
        $this->assertGuest();
    }

    public function test_missing_credentials_show_validation_errors(): void
    {
        $response = $this->from(route('login'))->post(route('login.store'), []);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_malformed_email_is_rejected_by_login_validation(): void
    {
        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'not-an-email',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['email']);
    }

    public function test_authenticated_users_are_redirected_from_login_to_documents(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get(route('login'));

        $response->assertRedirect(route('documents.index'));
    }

    public function test_logout_clears_authentication_and_redirects_to_login(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();

        $this->get(route('documents.index'))->assertRedirect(route('login'));
    }

    public function test_root_route_redirects_to_documents(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('documents.index'));
    }
}
