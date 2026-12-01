<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/**
 * Sets a password from the server's terminal. The app has no sign-up, so this is
 * also how the first account is made on a fresh server.
 */
class SetUserPassword extends Command
{
    protected $signature = 'user:password {email : The email address of the account}';

    protected $description = 'Set the password of an account, creating the account after a confirmation';

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));

        if (Validator::make(['email' => $email], ['email' => ['required', 'email', 'max:254']])->fails()) {
            $this->error('That is not a valid email address.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user === null && ! $this->confirm("No account uses {$email}. Create it?")) {
            $this->info('Nothing was changed.');

            return self::FAILURE;
        }

        // secret() hides what is typed, and the password never lands in the shell history.
        $password = (string) $this->secret('New password');
        $confirmation = (string) $this->secret('Type it again');

        $validator = Validator::make(
            ['password' => $password, 'password_confirmation' => $confirmation],
            ['password' => [...User::PASSWORD_RULES, 'confirmed']],
        );

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        $user ??= new User(['email' => $email]);
        $user->forceFill(['password' => $password])->save();

        $this->info("The password for {$email} has been set.");

        return self::SUCCESS;
    }
}
