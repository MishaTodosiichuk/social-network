<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('posts:prune-expired --days=30')
    ->daily()
    ->withoutOverlapping();

Schedule::command('comments:prune-expired --days=30')
    ->daily()
    ->withoutOverlapping();
