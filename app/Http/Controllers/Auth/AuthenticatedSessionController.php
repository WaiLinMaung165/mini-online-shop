<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user && method_exists($user, 'hasPermissionTo') && $user->hasPermissionTo('access-admin')) {
            return redirect()->intended(route('admin.dashboard'));
        }

        $cart = session('cart', []);
        if (count($cart) > 0) {

            return redirect()->intended(route('checkout.index'));
        }

        return redirect()->intended(route('shop.index'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $locale = session('locale',config('app.locale'));

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        session(['locale' => $locale]);
        return redirect('/');
    }
}
