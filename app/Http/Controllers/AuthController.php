<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // Regular login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return response()->json(['redirect' => '/dashboard']);
        }

        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    // Register
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        return response()->json(['redirect' => '/dashboard']);
    }

    // Forgot password - send reset link
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? response()->json(['message' => 'Reset link sent to your email.'])
            : response()->json(['message' => 'Email not found.'], 404);
    }

    // Redirect to Shopify OAuth
    public function redirectToShopify()
    {
        return Socialite::driver('shopify')->redirect();
    }

    // Handle Shopify OAuth callback
    public function handleShopifyCallback()
    {
        try {
            $shopifyUser = Socialite::driver('shopify')->user();

            $user = User::updateOrCreate(
                ['shopify_id' => $shopifyUser->getId()],
                [
                    'name'          => $shopifyUser->getName(),
                    'email'         => $shopifyUser->getEmail(),
                    'shopify_token' => $shopifyUser->token,
                    'password'      => Hash::make(str()->random(24)),
                ]
            );

            Auth::login($user);
            return redirect('/dashboard');

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Shopify login failed.');
        }
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['redirect' => '/']);
    }
}