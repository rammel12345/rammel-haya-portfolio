<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class InitializeHostedPortfolio extends Command
{
    protected $signature = 'portfolio:initialize';

    protected $description = 'Initialize an empty hosted portfolio once';

    public function handle(): int
    {
        if (User::where('is_owner', true)->exists()) {
            return self::SUCCESS;
        }

        $email = config('hosting.email');
        $hash = config('hosting.hash');
        if (! is_string($email) || Validator::make(['email' => $email], ['email' => 'required|string|email|max:254'])->fails()
            || ! is_string($hash) || password_get_info($hash)['algoName'] !== 'bcrypt'
            || User::exists() || Project::exists()) {
            $this->error('Expected an empty database and initial owner email and bcrypt hash.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($email, $hash) {
            $owner = new User(['name' => 'Rammel Haya', 'email' => strtolower($email), 'password' => $hash]);
            $owner->is_owner = true;
            $owner->markEmailAsVerified();
            Project::unguarded(fn () => (new DatabaseSeeder)->run());
        });

        return self::SUCCESS;
    }
}
