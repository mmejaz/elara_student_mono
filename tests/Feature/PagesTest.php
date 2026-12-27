<?php

namespace Tests\Feature;

use App\Models\Module;
use App\Models\Portal;
use App\Models\Role;
use Tests\ModuleTestCase;

class PagesTest extends ModuleTestCase
{
    public function test_react_shows_every_page(): void
    {
        foreach (['/', '/login', '/users', '/apiary', '/a/b/api/c'] as $url) {
            $this->get($url)->assertOk()->assertSee('id="app"', false);
        }
    }

    public function test_an_unknown_api_address_is_not_a_page(): void
    {
        $this->get('/api')->assertNotFound();
        $this->getJson('/api/nope')->assertNotFound();
    }

    public function test_users_and_roles_are_managed_only_in_the_main_project(): void
    {
        $this->actingAs($this->member());

        foreach (['users', 'roles', 'permissions', 'portals', 'activity-logs', 'modules', 'branches', 'users/1/activities'] as $url) {
            $this->getJson("/api/{$url}")->assertNotFound();
        }
        $this->assertSame(['dashboard'], Module::where('portal_id', $this->home->id)->pluck('key')->all());
    }

    public function test_a_super_admin_works_in_the_main_project_only(): void
    {
        $this->assertFalse(config('app.super_admin_enters'));
    }

    public function test_the_dashboard_needs_a_role_in_this_portal(): void
    {
        $main = Portal::create(['name' => 'Main', 'slug' => 'MAIN']);

        $this->actingAs($this->userWith([$this->role(['dashboard.view'], $main)]))
            ->getJson('/api/user')->assertUnauthorized();
        $this->actingAs($this->userWith([Role::findByName('Student')]))
            ->getJson('/api/user')->assertOk()->assertJsonPath('permissions', ['dashboard.view']);
    }

    public function test_the_main_project_can_hide_a_module_here(): void
    {
        $this->actingAs($this->member());
        $this->getJson('/api/user')->assertOk()->assertJsonPath('hidden_modules', []);

        Module::where('portal_id', $this->home->id)->update(['is_hidden' => true]);

        $this->getJson('/api/user')->assertOk()->assertJsonPath('hidden_modules', ['dashboard']);
    }
}
