<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;

it('returns only published posts in a safe paginated resource shape', function () {
    $author = User::factory()->create([
        'name' => 'API Author',
        'email' => 'private-api-author@example.com',
    ]);
    $category = Category::factory()->create();
    $published = Post::factory()->published()->create([
        'title' => 'Published API Post',
        'user_id' => $author->id,
        'category_id' => $category->id,
    ]);
    $tags = Tag::factory(2)->create();
    $published->tags()->attach($tags);
    Post::factory()->create([
        'title' => 'Private Draft',
        'is_published' => false,
    ]);

    $response = $this->getJson(route('api.posts.index'))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonStructure([
            'data' => [[
                'id',
                'title',
                'slug',
                'excerpt',
                'published_at',
                'author',
                'category' => ['id', 'name', 'slug'],
                'tags',
                'url',
            ]],
            'links' => ['first', 'last', 'prev', 'next'],
            'meta' => ['current_page', 'per_page', 'total'],
        ])
        ->assertJsonPath('data.0.title', 'Published API Post')
        ->assertJsonPath('data.0.author', 'API Author')
        ->assertJsonPath('data.0.category.id', $category->id)
        ->assertJsonPath('data.0.tags', $tags->pluck('name')->values()->all())
        ->assertJsonPath('data.0.url', route('posts.show', $published))
        ->assertJsonMissingPath('data.0.body')
        ->assertJsonMissingPath('data.0.user_id')
        ->assertJsonMissingPath('data.0.author.email')
        ->assertJsonMissingPath('data.0.author.role');

    expect($response->json('data.0.published_at'))->toEndWith('+00:00');
});

it('returns a published post and hides drafts from the public API', function () {
    $published = Post::factory()->published()->create([
        'title' => 'Public API detail',
        'body' => 'This is the content of a published API post.',
    ]);
    $published->tags()->attach(Tag::factory(2)->create());
    $draft = Post::factory()->create(['is_published' => false]);

    $this->getJson(route('api.posts.show', $published))
        ->assertOk()
        ->assertJsonPath('data.id', $published->id)
        ->assertJsonPath('data.title', 'Public API detail')
        ->assertJsonPath('data.body', 'This is the content of a published API post.')
        ->assertJsonCount(2, 'data.tags');

    $this->getJson(route('api.posts.index'))
        ->assertOk()
        ->assertJsonMissingPath('data.0.body')
        ->assertJsonCount(2, 'data.0.tags');

    $this->getJson(route('api.posts.show', $draft))
        ->assertForbidden()
        ->assertJsonPath('message', 'This action is unauthorized.');

    $this->getJson('/api/posts/999999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});

it('validates pagination size and keeps it in pagination links', function () {
    Post::factory(3)->published()->create();

    $response = $this->getJson(route('api.posts.index', ['per_page' => 2]))
        ->assertOk()
        ->assertJsonPath('meta.per_page', 2)
        ->assertJsonPath('meta.total', 3);

    expect($response->json('links.next'))->toContain('per_page=2');

    $this->getJson(route('api.posts.index', ['per_page' => 500]))
        ->assertUnprocessable()
        ->assertJsonPath('errors.per_page.0', 'Le champ nombre par page ne doit pas dépasser 50.');

    $this->getJson(route('api.posts.index', ['per_page' => 'abc']))
        ->assertUnprocessable()
        ->assertJsonPath('errors.per_page.0', 'Le champ nombre par page doit être un nombre entier.');
});
