<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;

function apiPostPayload(array $overrides = []): array
{
    return array_merge([
        'title' => 'A valid API post',
        'slug' => 'valid-api-post',
        'excerpt' => 'A short excerpt.',
        'body' => 'This is a sufficiently long body for API validation.',
        'is_published' => false,
        'category_id' => null,
        'tags' => [],
    ], $overrides);
}

it('requires a bearer token for post mutations', function () {
    $this->postJson(route('api.posts.store'), apiPostPayload())
        ->assertUnauthorized();
});

it('creates a post for the authenticated author and attaches tags', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $tag = Tag::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->postJson(route('api.posts.store'), apiPostPayload([
            'category_id' => $category->id,
            'tags' => [$tag->id],
        ]))
        ->assertCreated()
        ->assertJsonPath('data.title', 'A valid API post')
        ->assertJsonPath('data.author', $user->name);

    $post = Post::where('slug', 'valid-api-post')->firstOrFail();
    expect($post->user_id)->toBe($user->id)
        ->and($post->category_id)->toBe($category->id)
        ->and($post->tags)->toHaveCount(1)
        ->and($post->tags->first()->id)->toBe($tag->id);
});

it('validates API post payloads using the shared store request', function () {
    $user = User::factory()->create();

    $this->withToken($user->createToken('test')->plainTextToken)
        ->postJson(route('api.posts.store'), apiPostPayload(['title' => '']))
        ->assertUnprocessable()
        ->assertJsonStructure(['errors' => ['title']]);
});

it('allows an author to update their post and forbids another author', function () {
    $author = User::factory()->create();
    $otherAuthor = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $author->id]);
    $payload = apiPostPayload([
        'title' => 'Updated by author',
        'slug' => 'updated-by-author',
    ]);

    $this->withToken($author->createToken('test')->plainTextToken)
        ->putJson(route('api.posts.update', $post), $payload)
        ->assertOk()
        ->assertJsonPath('data.title', 'Updated by author');

    $this->app['auth']->forgetGuards();

    $this->withToken($otherAuthor->createToken('test')->plainTextToken)
        ->putJson(route('api.posts.update', $post), $payload)
        ->assertForbidden();
});

it('allows an author to delete their post and forbids another author', function () {
    $author = User::factory()->create();
    $otherAuthor = User::factory()->create();
    $ownedPost = Post::factory()->create(['user_id' => $author->id]);
    $otherPost = Post::factory()->create(['user_id' => $otherAuthor->id]);

    $this->withToken($author->createToken('test')->plainTextToken)
        ->deleteJson(route('api.posts.destroy', $ownedPost))
        ->assertNoContent();

    $this->assertDatabaseMissing('posts', ['id' => $ownedPost->id]);

    $this->app['auth']->forgetGuards();

    $this->withToken($author->createToken('test')->plainTextToken)
        ->deleteJson(route('api.posts.destroy', $otherPost))
        ->assertForbidden();
});
