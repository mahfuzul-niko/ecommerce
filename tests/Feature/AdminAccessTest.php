<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login when accessing admin dashboard', function () {
    $response = $this->get('/admin/dashboard');

    $response->assertRedirect('/login');
});

test('regular users cannot access admin dashboard', function () {
    $user = User::factory()->create(['type' => 'user']);

    $response = $this->actingAs($user)->get('/admin/dashboard');

    $response->assertForbidden();
});

test('admins can access admin dashboard', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get('/admin/dashboard');

    $response->assertOk()
        ->assertSee('admin is working ');
});

test('admin is redirected to admin dashboard after login with email', function () {
    $admin = User::factory()->admin()->create([
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password123',
    ]);

    $response->assertRedirect('/admin/dashboard');
    $this->assertAuthenticatedAs($admin);
});

test('admin is redirected to admin dashboard after login with username', function () {
    $admin = User::factory()->admin()->create([
        'username' => 'superadmin',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post('/login', [
        'email' => 'superadmin',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/admin/dashboard');
    $this->assertAuthenticatedAs($admin);
});

test('admin is redirected to admin dashboard after login with phone number', function () {
    $admin = User::factory()->admin()->create([
        'phone' => '01711223344',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post('/login', [
        'email' => '01711223344',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/admin/dashboard');
    $this->assertAuthenticatedAs($admin);
});

test('regular user is redirected to home after login with email', function () {
    $user = User::factory()->create([
        'type' => 'user',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    $response->assertRedirect('/home');
    $this->assertAuthenticatedAs($user);
});

test('regular user is redirected to home after login with username', function () {
    $user = User::factory()->create([
        'type' => 'user',
        'username' => 'regular_shopper',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post('/login', [
        'email' => 'regular_shopper',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/home');
    $this->assertAuthenticatedAs($user);
});

test('regular user is redirected to home after login with phone number', function () {
    $user = User::factory()->create([
        'type' => 'user',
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
