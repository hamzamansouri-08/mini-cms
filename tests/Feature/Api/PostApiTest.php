<?php

use App\Models\Category;
use App\Models\Post;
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
                'url',
            ]],
            'links' => ['first', 'last', 'prev', 'next'],
            'meta' => ['current_page', 'per_page', 'total'],
        ])
        ->assertJsonPath('data.0.title', 'Published API Post')
        ->assertJsonPath('data.0.author', 'API Author')
        ->assertJsonPath('data.0.category.id', $category->id)
        ->assertJsonPath('data.0.url', route('posts.show', $published))
        ->assertJsonMissingPath('data.0.body')
        ->assertJsonMissingPath('data.0.user_id')
        ->assertJsonMissingPath('data.0.author.email')
        ->assertJsonMissingPath('data.0.author.role');

    expect($response->json('data.0.published_at'))->toEndWith('+00:00');
});
