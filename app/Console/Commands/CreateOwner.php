<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateOwner extends Command
{
    protected $signature = 'owner:create';

    protected $description = 'Provision the only portfolio owner with an interactive password';

    public function handle(): int
    {
        if (User::where('is_owner', true)->exists()) {
            $this->error('An owner already exists.');

            return self::FAILURE;
        }
        $data = [
            'email' => strtolower(trim((string) $this->ask('Owner email'))),
            'password' => $this->secret('Password (12–72 characters, mixed case, number and symbol)'),
            'password_confirmation' => $this->secret('Confirm password'),
        ];
        $validator = Validator::make($data, [
            'email' => ['required', 'email', 'max:254', 'unique:users'],
            'password' => ['required', 'confirmed', 'max:72', Password::min(12)->mixedCase()->numbers()->symbols()],
        ]);
        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }
        $user = new User(['name' => 'Rammel Haya', 'email' => $data['email'], 'password' => $data['password']]);
        $user->is_owner = true;
        $user->email_verified_at = Carbon::now();
        $user->save();
        $this->info('Owner created. Sign in at /login.');

        return self::SUCCESS;
    }
}
