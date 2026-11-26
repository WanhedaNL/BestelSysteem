<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('shows the success message once after registration', function () {
    $this->get('/register')->assertOk()
        ->assertSee('action="'.route('register.store').'" method="post"', false)
        ->assertSee('name="password_confirmation"', false);

    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'register@example.com',
        'password' => 'example-password',
        'password_confirmation' => 'example-password',
    ]);

    $response->assertRedirect('/home');
    $user = User::where('email', 'register@example.com')->firstOrFail();
    $this->assertAuthenticatedAs($user);
    $this->get('/home')->assertOk()->assertSeeText('Kayıt başarılı.');
    $this->get('/home')->assertOk()->assertDontSeeText('Kayıt başarılı.');
});

test('shows a validation error when the password confirmation does not match', function () {
    $response = $this->followingRedirects()->from('/register')->post('/register', [
        'name' => 'Test User',
        'email' => 'register@example.com',
        'password' => 'example-password',
        'password_confirmation' => 'different-password',
    ]);

    $response->assertOk()
        ->assertSeeText(__('validation.confirmed', ['attribute' => 'password']))
        ->assertDontSeeText('Kayıt başarılı.');
    $this->assertDatabaseMissing('users', ['email' => 'register@example.com']);
    $this->assertGuest();
});
