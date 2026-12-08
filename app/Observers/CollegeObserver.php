<?php

namespace App\Observers;

use App\Models\College;
use Illuminate\Support\Facades\Cache;

class CollegeObserver
{
    public function created(College $college): void
    {
        Cache::forget('colleges.list');
    }

    public function updated(College $college): void
    {
        Cache::forget('colleges.list');
    }

    public function deleted(College $college): void
    {
        Cache::forget('colleges.list');
    }
}
