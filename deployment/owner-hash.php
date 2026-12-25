<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Console\Helper\QuestionHelper;
use Symfony\Component\Console\Input\ArgvInput;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Question\Question;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (PHP_SAPI !== 'cli' || ! $app->environment('local')) {
    exit(1);
}

function askSecret(string $label): string
{
    $question = (new Question($label))->setHidden(true)->setHiddenFallback(false)->setTrimmable(false);

    return (string) (new QuestionHelper)->ask(new ArgvInput, new ConsoleOutput, $question);
}

$secret = askSecret('New hosted password (16–72 bytes) ');
if (strlen($secret) < 16 || strlen($secret) > 72 || $secret !== askSecret('Confirm hosted password ')) {
    exit("Invalid length or mismatch. Try again.\n");
}

echo Hash::make($secret).PHP_EOL;
