<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\ValidationException;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\FileTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    use FileTrait;
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }


        public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $user = User::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName(),
                    'google_id' => $googleUser->getId(),
                    'image' => $googleUser->getAvatar()
                ]
            );
            if (!$user->open){
                throw new ValidationException('you account blocked by admin');
            }
            $user->tokens()->where('scopes','["user"]')->delete();
            $token = $user->createToken('authToken',['User'])->accessToken;

            return redirect()->away("https://frontend.comma-test.com/callback.html?token={$token}&user_name={$user->name}&user_email={$user->email}&user_image={$user->image}");

        } catch (\Exception $e) {
            return redirect()->away("https://frontend.comma-test.com/callback.html?error=1");
        }
    }


    public function Logout(){
        $user = \auth('User')->user();
        $user->tokens()->where('scopes','["user"]')->delete();
        return $this->sendResponse(__('custom.Success'));
    }



}


