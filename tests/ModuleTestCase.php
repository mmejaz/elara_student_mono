<?php

namespace Tests;

use App\Models\Portal;
use App\Models\Role;
use App\Models\User;
use App\Services\ModuleService;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * For the tests of the modules: starts with this app's portal, its modules and
 * the first roles, and makes the users to test with.
 */
abstract class ModuleTestCase extends TestCase
{
    use RefreshDatabase;

    /** The portal this app runs as. */
    protected Portal $home;

    protected function setUp(): void
    {
        parent::setUp();

        // This project has no seeders: the main project's make the same.
        $this->home = Portal::create(['slug' => config('app.portal_slug'), 'name' => 'Student']);
        app(ModuleService::class)->sync($this->home);
        Role::create(['name' => Role::SUPER_ADMIN, 'portal_id' => null]);
        Role::findOrMakeDefault('Student', $this->home)->syncPermissions(['dashboard.view']);
    }

    protected function superAdmin(array $attributes = []): User
    {
        return $this->userWith([Role::findByName(Role::SUPER_ADMIN)], $attributes);
    }

    /** @param  array<int, Role>  $roles */
    protected function userWith(array $roles, array $attributes = []): User
    {
        $user = User::factory()->create($attributes);

        foreach ($roles as $role) {
            $user->portalRoles()->attach($role, ['portal_id' => $role->portal_id ?? $this->home->id]);
        }

        return $user->fresh();
    }

    /** Someone with the least there is to sign in with. */
    protected function member(array $attributes = []): User
    {
        return $this->userWith([$this->role(['dashboard.view'])], $attributes);
    }

    protected function userWhoCan(string ...$permissions): User
    {
        return $this->userWith([$this->role($permissions)]);
    }

    /** @param  array<int, string>  $permissions */
    protected function role(array $permissions, ?Portal $portal = null, ?string $name = null): Role
    {
        $role = Role::create([
            'name' => $name ?? 'Role '.uniqid(),
            'portal_id' => ($portal ?? $this->home)->id,
        ]);

        return $role->syncPermissions($permissions);
    }

    /** Continues as if this were the app of another portal. */
    protected function runAs(Portal $portal): void
    {
        config(['app.portal_slug' => $portal->slug]);
        setPermissionsTeamId(null);
    }

    /** @return array<string, string> the two password fields of a form */
    protected function password(string $password = 'Long-pass-word-1'): array
    {
        return ['password' => $password, 'password_confirmation' => $password];
    }
}
