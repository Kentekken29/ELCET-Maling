<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class AppearanceController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        return redirect()->to(route('profile.edit').'#appearance');
    }
}
