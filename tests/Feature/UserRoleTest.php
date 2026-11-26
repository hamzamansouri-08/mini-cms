<?php

use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

it('allows an admin to promote an author', function () {
    $admin = User::factory()->admin()->create();
    $author = User::factory()->create(['name' => 'Auteur à promouvoir']);

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertSee($author->name)
        ->assertSee($author->email);

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $author), ['role' => 'admin'])
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('success', 'Rôle mis à jour.');

    expect($author->fresh()->role)->toBe('admin');

    $this->actingAs($author->fresh())
        ->get(route('home'))
        ->assertSee(route('admin.categories.index'))
        ->assertSee(route('admin.tags.index'))
        ->assertSee(route('admin.users.index'));
});

it('forbids an admin from changing their own role', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $admin), ['role' => 'author'])
        ->assertForbidden();

    expect($admin->fresh()->role)->toBe('admin');
});
