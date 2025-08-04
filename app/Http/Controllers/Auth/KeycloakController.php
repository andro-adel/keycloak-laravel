<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;

class KeycloakController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('keycloak')->redirect();
    }

    public function callback()
    {
        $kcUser = Socialite::driver('keycloak')->stateless()->user();

        // إذا لم يُرجع الـemail مثلاً
        if (! isset($kcUser->email)) {
            return redirect('/')->withErrors('لم يتم إرجاع بيانات المستخدم من Keycloak');
        }

        $user = User::updateOrCreate(
            ['keycloak_id' => $kcUser->id],
            [
                'name'       => $kcUser->name ?? $kcUser->email,
                'email'      => $kcUser->email,
                'token'      => $kcUser->token,
                'refresh_token' => $kcUser->refreshToken ?? null,
            ]
        );

        Auth::login($user);

        return redirect()->intended('/dashboard');
    }

    public function logout()
    {
        Auth::logout();

        return redirect(
            Socialite::driver('keycloak')->getLogoutUrl(config('app.url'), config('services.keycloak.client_id'))
        );
    }
}
