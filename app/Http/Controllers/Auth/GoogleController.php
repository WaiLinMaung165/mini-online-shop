<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                $user->update([
                    'google_id' => $googleUser->getId(),
                ]);

                if (!$user->hasAnyRole(['customer', 'admin'])) {
                    $user->assignRole('customer'); // သင့်ပရောဂျက်သုံးသော Role နာမည်ဖြင့် ထည့်ပါ
                }
            } else {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => Hash::make(uniqid()),
                ]);

                $user->assignRole('customer'); // Spatie Permission role name
            }

            Auth::login($user);

            $cart = session()->get('cart', []);
            if (count($cart) > 0) {
                return redirect()->route('checkout.index')->with('success', 'Logged in successfully!');
            }

            return redirect()->route('shop.index')->with('success', 'Logged in with Google successfully!');
        } catch (\Exception $e) {
            return redirect()->route('shop.index')->with('error', 'Google Login failed: ' . $e->getMessage());
        }
    }
}
