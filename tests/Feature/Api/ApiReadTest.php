<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;

it('filters published posts by category and tag slugs', function () {
    $category = Category::factory()->create(['slug' => 'api-category']);
    $tag = Tag::factory()->create(['slug' => 'api-tag']);
    $matchingPost = Post::factory()->published()->create(['category_id' => $category->id]);
    $matchingPost->tags()->attach($tag);
    Post::factory()->published()->create();
    Post::factory()->create(['category_id' => $category->id, 'is_published' => false]);

    $this->getJson(route('api.posts.index', [
        'category' => $category->slug,
        'tag' => $tag->slug,
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $matchingPost->id);
});

it('validates category and tag filter slugs', function () {
    $this->getJson(route('api.posts.index', ['category' => 'unknown-category']))
        ->assertUnprocessable()
        ->assertJsonPath('errors.category.0', 'La valeur sélectionnée pour le champ catégorie est invalide.');

    $this->getJson(route('api.posts.index', ['tag' => 'unknown-tag']))
        ->assertUnprocessable()
        ->assertJsonPath('errors.tag.0', 'La valeur sélectionnée pour le champ tag est invalide.');
});

it('returns categories with counts of published posts only', function () {
    $category = Category::factory()->create();
    Post::factory(2)->published()->create(['category_id' => $category->id]);
    Post::factory()->create(['category_id' => $category->id, 'is_published' => false]);

    $this->getJson(route('api.categories.index'))
        ->assertOk()
        ->assertJsonFragment([
            'id' => $category->id,
            'posts_count' => 2,
        ]);

    $this->getJson(route('api.categories.show', $category))
        ->assertOk()
        ->assertJsonPath('data.posts_count', 2);
});

it('returns not found for an unknown category', function () {
    $this->getJson('/api/categories/999999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});
