<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login when accessing admin dashboard', function () {
    $response = $this->get('/admin/dashboard');

    $response->assertRedirect('/login');
});

test('regular users cannot access admin dashboard', function () {
    $user = User::factory()->create(['role' => 'user']);

    $response = $this->actingAs($user)->get('/admin/dashboard');

    $response->assertForbidden();
});

test('admins can access admin dashboard', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get('/admin/dashboard');

    $response->assertOk()
        ->assertSee('admin is working ');
});

test('admin is redirected to admin dashboard after login', function () {
    $admin = User::factory()->admin()->create([
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password123',
    ]);

    $response->assertRedirect('/admin/dashboard');
});

test('regular user is redirected to home after login', function () {
    $user = User::factory()->create([
        'role' => 'user',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    $response->assertRedirect('/home');
});

test('users can log in using their username', function () {
    $user = User::factory()->admin()->create([
        'username' => 'test_admin_user',
        'password' => bcrypt('secret123'),
    ]);

    $response = $this->post('/login', [
        'email' => 'test_admin_user',
        'password' => 'secret123',
    ]);

    $response->assertRedirect('/admin/dashboard');
    $this->assertAuthenticatedAs($user);
});

test('users can log in using their phone number', function () {
    $user = User::factory()->create([
        'role' => 'user',
        'phone' => '01799998888',
        'password' => bcrypt('secret123'),
    ]);

    $response = $this->post('/login', [
        'email' => '01799998888',
        'password' => 'secret123',
    ]);

    $response->assertRedirect('/home');
    $this->assertAuthenticatedAs($user);
});
