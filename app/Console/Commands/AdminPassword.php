<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminPassword extends Command
{
    protected $signature = 'admin:password {email : Email of the admin account}';

    protected $description = 'Set a new temporary password for an admin account (no email required)';

    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No user with that email.');

            return self::FAILURE;
        }

        $password = Str::password(16, symbols: true);
        $user->forceFill([
            'password' => Hash::make($password),
            'must_change_password' => true,
            'is_active' => true,
        ])->save();

        $this->info('New temporary password for '.$user->email.':');
        $this->line($password);
        $this->warn('The user must change it on first login.');

        return self::SUCCESS;
    }
}
