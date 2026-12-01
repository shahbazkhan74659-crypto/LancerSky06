<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\PendingCommand;
use Tests\TestCase;

class SetUserPasswordTest extends TestCase
{
    use RefreshDatabase;

    private const NEW_PASSWORD = 'a-brand-new-password';

    private function command(string $email = 'a@example.com'): PendingCommand
    {
        return $this->artisan('user:password', ['email' => $email]);
    }

    public function test_it_sets_the_password_of_an_existing_account(): void
    {
        $user = User::factory()->create(['email' => 'a@example.com', 'password' => null]);

        $this->command(' A@Example.com ')
            ->expectsQuestion('New password', self::NEW_PASSWORD)
            ->expectsQuestion('Type it again', self::NEW_PASSWORD)
            ->assertSuccessful();

        $this->assertTrue(Hash::check(self::NEW_PASSWORD, $user->fresh()->password));
        $this->assertSame(1, User::count());
    }

    public function test_it_creates_a_missing_account_only_after_a_yes(): void
    {
        $this->command()
            ->expectsConfirmation('No account uses a@example.com. Create it?', 'no')
            ->assertFailed();

        $this->assertSame(0, User::count());

        $this->command()
            ->expectsConfirmation('No account uses a@example.com. Create it?', 'yes')
            ->expectsQuestion('New password', self::NEW_PASSWORD)
            ->expectsQuestion('Type it again', self::NEW_PASSWORD)
            ->assertSuccessful();

        $this->assertTrue(Hash::check(self::NEW_PASSWORD, User::sole()->password));
    }

    public function test_a_short_or_mistyped_password_changes_nothing(): void
    {
        $user = User::factory()->create(['email' => 'a@example.com']);

        foreach ([['short', 'short'], [self::NEW_PASSWORD, 'something-different']] as [$first, $second]) {
            $this->command()
                ->expectsQuestion('New password', $first)
                ->expectsQuestion('Type it again', $second)
                ->assertFailed();
        }

        $this->assertTrue(Hash::check(UserFactory::PASSWORD, $user->fresh()->password));
    }

    public function test_it_rejects_a_bad_email(): void
    {
        $this->command('not-an-email')->assertFailed();

        $this->assertSame(0, User::count());
    }
}
