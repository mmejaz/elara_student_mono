<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\ModuleTestCase;

/** Nobody who gets hold of the database can read the emails in it. */
class EncryptedEmailTest extends ModuleTestCase
{
    private User $me;

    protected function setUp(): void
    {
        parent::setUp();

        $this->me = $this->member(['name' => 'Me', 'email' => 'me@x.test']);
    }

    private function assertNoEmailIn(string ...$tables): void
    {
        foreach ($tables as $table) {
            $rows = DB::table($table)->get();
            $this->assertNotEmpty($rows, $table);
            $this->assertStringNotContainsString('x.test', $rows->toJson(), $table);
        }
    }

    public function test_the_database_has_no_readable_email(): void
    {
        $this->actingAs($this->me)
            ->putJson('/user/password', ['current_password' => 'password'] + $this->password())->assertOk();
        $this->postJson('/logout');
        $this->postJson('/forgot-password', ['email' => 'me@x.test'])->assertOk();

        $this->assertNoEmailIn('users', 'activity_log', 'password_reset_tokens');
    }

    public function test_signing_in_in_any_case(): void
    {
        $this->postJson('/login', ['email' => 'nobody@x.test', 'password' => 'password'])->assertStatus(422);
        $this->postJson('/login', ['email' => 'ME@x.test', 'password' => 'password'])->assertOk();
        $this->getJson('/api/user')->assertJsonPath('email', 'me@x.test');
    }

    public function test_the_reset_link_works(): void
    {
        Notification::fake();
        $this->postJson('/forgot-password', ['email' => 'me@x.test'])->assertOk();

        Notification::assertSentTo($this->me, ResetPassword::class, function (ResetPassword $mail) {
            $url = $mail->toMail($this->me)->actionUrl;
            $this->assertStringContainsString("/reset-password/{$mail->token}?email=me%40x.test", $url);

            $form = ['email' => 'me@x.test'] + $this->password();
            $this->postJson('/reset-password', ['token' => 'wrong'] + $form)->assertStatus(422);
            $this->postJson('/reset-password', ['token' => $mail->token] + $form)->assertOk();

            return true;
        });
    }

    public function test_saving_the_same_email_is_not_a_change(): void
    {
        $before = DB::table('users')->value('email');

        $this->me->fill(['email' => 'me@x.test']);
        $this->assertFalse($this->me->isDirty());
        $this->me->save();

        $this->assertSame($before, DB::table('users')->value('email'));
    }
}
