<?php

use App\Models\User;

test('register a user', function () {
    // When I visit the registration page I fill out and submit the form
    visit('/register')
        ->fill('name', 'Jane Doe')
        ->fill('email', 'jane@example.com')
        ->fill('password', 'password123')
        ->fill('password_confirmation', 'password123')
        // ->press('[data-test=register-button]')
        ->press('@register-button')
        ->assertPathIs('/ideas');
    // Then I should have an account
    // expect(User::count())->toBe(1);
    expect(User::where('email', 'jane@example.com')->exists())->toBe(true);
    // And I should be signed in.
    $this->assertAuthenticated();
    // And I should be on the /ideas page.
});
