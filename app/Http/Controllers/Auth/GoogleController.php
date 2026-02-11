<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            
            $findUser = User::where('google_id', $user->id)
                ->orWhere('email', $user->email)
                ->first();

            if ($findUser) {
                // If user exists but doesn't have google_id, update it
                if (!$findUser->google_id) {
                    $findUser->update(['google_id' => $user->id]);
                }
                
                Auth::login($findUser);
                
                // Ensure pelanggan record exists if role is pelanggan
                if ($findUser->role === 'pelanggan' && !$findUser->pelanggan) {
                    Pelanggan::create(['user_id' => $findUser->id]);
                }
                
                return redirect()->intended('/');
            } else {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'google_id' => $user->id,
                    'password' => Hash::make('password'), // Dummy password
                    'role' => 'pelanggan'
                ]);

                Pelanggan::create([
                    'user_id' => $newUser->id
                ]);

                Auth::login($newUser);

                return redirect()->intended('/');
            }
        } catch (\Exception $e) {
            return redirect('/login')->withErrors(['msg' => 'Gagal login dengan Google: ' . $e->getMessage()]);
        }
    }
}
