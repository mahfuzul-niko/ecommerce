<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to login when accessing admin dashboard', function () {
    $response = $this->get('/admin/dashboard');

    $response->assertRedirect('/login');
});

test('guests are redirected to login when accessing agent test route', function () {
    $response = $this->get('/admin/agent-test');

    $response->assertRedirect('/login');
});

test('regular users cannot access admin dashboard', function () {
    $user = User::factory()->create(['role' => 'user']);

    $response = $this->actingAs($user)->get('/admin/dashboard');

    $response->assertForbidden();
});

test('regular users cannot access agent test route', function () {
    $user = User::factory()->create(['role' => 'user']);

    $response = $this->actingAs($user)->get('/admin/agent-test');

    $response->assertForbidden();
});

test('agents cannot access admin dashboard', function () {
    $agent = User::factory()->agent()->create();

    $response = $this->actingAs($agent)->get('/admin/dashboard');

    $response->assertForbidden();
});

test('agents can access agent test route', function () {
    $agent = User::factory()->agent()->create();

    $response = $this->actingAs($agent)->get('/admin/agent-test');

    $response->assertOk()
        ->assertSee('agent working');
});

test('admins can access admin dashboard', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get('/admin/dashboard');

    $response->assertOk()
        ->assertSee('admin is working ');
});

test('admins can also access agent test route', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get('/admin/agent-test');

    $response->assertOk()
        ->assertSee('agent working');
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

test('agent is redirected to agent test route after login', function () {
    $agent = User::factory()->agent()->create([
        'password' => bcrypt('password123'),
    ]);

    $response = $this->post('/login', [
        'email' => $agent->email,
        'password' => 'password123',
    ]);

    $response->assertRedirect('/admin/agent-test');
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
    $agent = User::factory()->agent()->create([
        'phone' => '01799998888',
        'password' => bcrypt('secret123'),
    ]);

    $response = $this->post('/login', [
        'email' => '01799998888',
        'password' => 'secret123',
    ]);

    $response->assertRedirect('/admin/agent-test');
    $this->assertAuthenticatedAs($agent);
});
