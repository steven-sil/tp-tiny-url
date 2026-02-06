<?php

use App\Models\Url;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('An authenticated user can access the URL edit page', function () {
    $user = User::factory()->create();
    $url = Url::factory()->create(['user_id' => $user->id]);

    $response = $this
        ->actingAs($user)
        ->get("/url/{$url->id}/edit");

    $response->assertOk();
});

test('An authenticated user can update their own tiny URL with a valid URL', function () {
    $user = User::factory()->create();
    $url = Url::factory()->create(['user_id' => $user->id]);
    $newUrl = fake()->url();

    $response = $this
        ->actingAs($user)
        ->patch("/url/{$url->id}", [
            'url' => $newUrl,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/dashboard');

    $this->assertDatabaseHas('urls', [
        'id' => $url->id,
        'url' => $newUrl,
        'user_id' => $user->id,
    ]);
});

test('A tiny URL cannot be updated with an invalid URL', function () {
    $user = User::factory()->create();
    $url = Url::factory()->create(['user_id' => $user->id, 'url' => 'https://example.com']);
    $invalidUrl = 'not-a-valid-url';

    $response = $this
        ->actingAs($user)
        ->from("/url/{$url->id}/edit")
        ->patch("/url/{$url->id}", [
            'url' => $invalidUrl,
        ]);

    $response
        ->assertSessionHasErrors('url')
        ->assertRedirect("/url/{$url->id}/edit");

    $this->assertDatabaseHas('urls', [
        'id' => $url->id,
        'url' => 'https://example.com',
    ]);
});

test('A tiny URL cannot be updated without providing a URL', function () {
    $user = User::factory()->create();
    $url = Url::factory()->create(['user_id' => $user->id, 'url' => 'https://example.com']);

    $response = $this
        ->actingAs($user)
        ->from("/url/{$url->id}/edit")
        ->patch("/url/{$url->id}");

    $response
        ->assertSessionHasErrors('url')
        ->assertRedirect("/url/{$url->id}/edit");

    $this->assertDatabaseHas('urls', [
        'id' => $url->id,
        'url' => 'https://example.com',
    ]);
});

test('A user cannot update a tiny URL they do not own', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $url = Url::factory()->create(['user_id' => $otherUser->id, 'url' => 'https://example.com']);

    $response = $this
        ->actingAs($user)
        ->patch("/url/{$url->id}", [
            'url' => fake()->url(),
        ]);

    $response->assertForbidden();

    $this->assertDatabaseHas('urls', [
        'id' => $url->id,
        'url' => 'https://example.com',
    ]);
});

test('A guest cannot access the URL edit page', function () {
    $user = User::factory()->create();
    $url = Url::factory()->create(['user_id' => $user->id]);

    $response = $this->get("/url/{$url->id}/edit");

    $response->assertRedirect('/login');
});

test('A guest cannot update a tiny URL', function () {
    $user = User::factory()->create();
    $url = Url::factory()->create(['user_id' => $user->id]);

    $response = $this->patch("/url/{$url->id}", [
        'url' => fake()->url(),
    ]);

    $response->assertRedirect('/login');
});
