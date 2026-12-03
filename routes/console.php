<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('queue-demo:about', function () {
    $this->info('Queue Demo: submit a message, then run php artisan queue:work -v in another terminal.');
})->purpose('Show a reminder for the queue learning project');
