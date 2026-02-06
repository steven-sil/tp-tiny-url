<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('An authenticated user can access the URL creation page', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/url/create');

    $response->assertOk();
});

test('An authenticated user can create a tiny URL with a valid URL', function () {
    $user = User::factory()->create();
    $url = fake()->url();

    $response = $this
        ->actingAs($user)
        ->post('/url', [
            'url' => $url,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/dashboard');

    $this->assertDatabaseHas('urls', [
        'url' => $url,
        'user_id' => $user->id,
    ]);
});

test('A tiny URL cannot be created with an invalid URL', function () {
    $user = User::factory()->create();
    $url = 'not-a-valid-url';

    $response = $this
        ->actingAs($user)
        ->from('/url/create')
        ->post('/url', [
            'url' => $url,
        ]);

    $response
        ->assertSessionHasErrors('url')
        ->assertRedirect('/url/create');

    $this->assertDatabaseMissing('urls', [
        'url' => $url,
    ]);
});

test('A tiny URL cannot be created without providing a URL', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/url/create')
        ->post('/url');

    $response
        ->assertSessionHasErrors('url')
        ->assertRedirect('/url/create');
});

test('A guest cannot access the URL creation page', function () {
    $response = $this->get('/url/create');

    $response->assertRedirect('/login');
});

test('A guest cannot create a tiny URL', function () {
    $response = $this->post('/url', [
        'url' => fake()->url(),
    ]);

    $response->assertRedirect('/login');
});
