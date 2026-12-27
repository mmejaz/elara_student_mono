<?php

namespace Tests\Feature;

use App\Models\Portal;
use App\Models\User;
use Tests\ModuleTestCase;

class MaintenanceTest extends ModuleTestCase
{
    private const COOKIE = 'maintenance_pass_library';

    private Portal $students;

    private User $boss;

    protected function setUp(): void
    {
        parent::setUp();

        $this->boss = $this->superAdmin();
        $this->students = Portal::create([
            'name' => 'Library Portal',
            'slug' => 'LIBRARY',
            'portal_link' => 'http://localhost/login',
            'maintenance_message' => 'Back <b>soon</b>',
        ]);
    }

    /** Continues as the Library Portal's app, closed. */
    private function closeStudents(): void
    {
        $this->students->update(['is_down' => true]);
        $this->runAs($this->students);
    }

    public function test_another_portals_maintenance_does_not_close_this_app(): void
    {
        $this->students->update(['is_down' => true]);

        $this->get('/login')->assertOk();
    }

    public function test_a_closed_portal_shows_its_message(): void
    {
        $this->closeStudents();

        $this->get('/')
            ->assertStatus(503)
            ->assertSee('Library Portal')
            ->assertSee('Back &lt;b&gt;soon', false)
            ->assertHeader('Retry-After', 300);
        $this->getJson('/api/user')->assertStatus(503)->assertJson(['maintenance' => true]);
        $this->postJson('/login', ['email' => $this->boss->email, 'password' => 'password'])->assertStatus(503);
    }

    public function test_a_paused_portal_is_closed_even_with_the_key(): void
    {
        $user = $this->userWith([$this->role(['dashboard.view'], $this->students)]);
        $this->runAs($this->students);
        $this->actingAs($user)->getJson('/api/user')->assertOk();

        // Also when it was in maintenance before.
        $this->students->update(['status' => Portal::INACTIVE, 'is_down' => true]);

        $this->get('/')->assertStatus(503)->assertSee('This portal is closed')->assertDontSee('Under maintenance');
        $this->get($this->students->bypassLink())->assertStatus(503)->assertCookieMissing(self::COOKIE);
        $this->getJson('/api/user')->assertStatus(503)->assertJson(['maintenance' => true]);
        $this->postJson('/login', ['email' => $user->email, 'password' => 'password'])->assertStatus(503);

        $this->students->update(['status' => Portal::ACTIVE, 'is_down' => false]);
        $this->getJson('/api/user')->assertOk();
    }

    public function test_a_wrong_key_does_not_open_it(): void
    {
        $this->closeStudents();

        foreach (['maintenance_key=wrong', 'maintenance_key[]=x', 'maintenance_key='] as $query) {
            $this->get("/?{$query}")->assertStatus(503);
        }
        $this->withCookie(self::COOKIE, 'fake')->get('/')->assertStatus(503);
    }

    public function test_the_key_link_opens_it_until_the_key_changes(): void
    {
        $this->closeStudents();

        // The key leaves the address, and is not what the cookie holds.
        $pass = $this->get($this->students->bypassLink().'&a=1')
            ->assertRedirect('http://localhost/login?a=1')
            ->getCookie(self::COOKIE)
            ->getValue();
        $this->assertStringNotContainsString($this->students->maintenance_secret_key, $pass);

        $this->withCredentials()->withCookie(self::COOKIE, $pass);
        $this->get('/login')->assertOk();
        $this->getJson('/api/user')->assertUnauthorized();

        $this->students->renewSecretKey()->save();
        $this->get('/login')->assertStatus(503);

        $this->students->update(['is_down' => false]);
        $this->get('/login')->assertOk();
    }
}
