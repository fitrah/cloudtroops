<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();
        $products = $user->products()->latest()->limit(3)->get();

        return view('onboarding.show', [
            'products' => $products,
            'hasProduct' => $products->isNotEmpty(),
            'hasCompletedProfile' => filled($user->name) && filled($user->email),
        ]);
    }
}
