<?php

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
if (PHP_SAPI !== 'cli' || ! $app->environment('browser') || ! getenv('QA_PASSWORD') || ! str_ends_with(config('database.connections.sqlite.database'), 'browser.sqlite')) {
    exit(1);
}
foreach (['owner', 'member'] as $role) {
    User::factory()->create(['name' => $role === 'owner' ? 'Rammel Haya' : 'Demo Member', 'email' => $role.'@example.test', 'password' => getenv('QA_PASSWORD'), 'is_owner' => $role === 'owner' ? true : null]);
}
