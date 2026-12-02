<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AppearanceController extends Controller
{
    public function __invoke(): View
    {
        return view('appearance.edit');
    }
}
