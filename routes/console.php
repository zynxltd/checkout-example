<?php

use App\Commerce\Ledger;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('commerce:owner {email}', function () {
    $email = strtolower($this->argument('email'));
    $password = $this->secret('Choose a password of at least 12 characters');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 12) {
        $this->error('Invalid email or password length');

        return 1;
    }
    DB::table('shop_staff')->insert([
        'email' => $email, 'name' => explode('@', $email)[0], 'role' => 'Owner',
        'password' => Hash::make($password),
    ]);
    $this->info('Store owner created.');
});
Artisan::command('commerce:examples', function () {
    if (app()->environment('local', 'testing')) {
        Ledger::examples();
    }
});
