<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('bio:info', function () {
    $this->comment('Bio Store is running on Laravel 13.');
})->purpose('Display Bio Store project information');
