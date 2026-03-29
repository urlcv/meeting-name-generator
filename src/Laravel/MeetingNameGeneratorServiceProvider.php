<?php

declare(strict_types=1);

namespace URLCV\MeetingNameGenerator\Laravel;

use Illuminate\Support\ServiceProvider;

class MeetingNameGeneratorServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'meeting-name-generator');
    }
}
