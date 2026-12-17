<?php

use Illuminate\Support\Facades\Artisan;
use App\Models\Product;
use App\Models\User;

Artisan::command('bio:info', function () {
    $this->comment('Bio Store is running on Laravel 13.');
})->purpose('Display Bio Store project information');

// Local maintenance command: explicitly assign legacy/demo products to an account.
Artisan::command('bio:assign-products {email}', function () {
    $user = User::where('email', $this->argument('email'))->first();
    if (!$user) {
        $this->error('Register the account first.');
        return 1;
    }
    $count = Product::whereNull('user_id')->count();
    if (!$count) {
        $this->info('No unassigned products.');
        return 0;
    }
    if (!$this->confirm("Assign {$count} unassigned product(s) to {$user->email}?")) {
        return 0;
    }
    $updated = Product::whereNull('user_id')->update(['user_id' => $user->id]);
    $this->info("Assigned {$updated} product(s).");
    return 0;
})->purpose('Assign only unowned legacy/demo products to an existing user');
