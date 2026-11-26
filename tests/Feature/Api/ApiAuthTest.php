<?php

use App\Models\User;

it('issues a personal access token for valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'api-login@example.com',
        'password' => 'correct-password',
    ]);

    $response = $this->postJson(route('api.login'), [
        'email' => $user->email,
        'password' => 'correct-password',
    ])->assertCreated()
        ->assertJsonStructure(['token']);

    $plainTextToken = $response->json('token');
    [$tokenId, $plainTextSecret] = explode('|', $plainTextToken, 2);

    expect($plainTextSecret)->not->toBeEmpty()
        ->and($user->tokens()->find($tokenId)->token)->not->toBe($plainTextSecret);
});

it('rejects invalid API login credentials', function () {
    $this->postJson(route('api.login'), [
        'email' => 'unknown@example.com',
        'password' => 'wrong-password',
    ])
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Ces identifiants ne correspondent à aucun compte.');
});

it('authenticates API requests with the issued token and revokes it on logout', function () {
    $user = User::factory()->create(['password' => 'correct-password']);
    $user->createToken('keep');
    $token = $this->postJson(route('api.login'), [
        'email' => $user->email,
        'password' => 'correct-password',
    ])->assertCreated()->json('token');

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertOk()
        ->assertJsonPath('id', $user->id);

    $this->withToken($token)
        ->postJson(route('api.logout'))
        ->assertNoContent();

    expect($user->tokens()->count())->toBe(1);

    $this->app['auth']->forgetGuards();

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertUnauthorized();
});
