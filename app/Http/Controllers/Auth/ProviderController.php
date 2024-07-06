<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class ProviderController extends Controller
{
    public function redirect($provider){
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider){



        try {
            $SocialUser = Socialite::driver($provider)->user();


            // check if the user is even in the domain
            $domain = env('LIOX_AUTH_DOMAIN', 'stichtingliox.nl');
            if($SocialUser->user['hd'] !== $domain){
                return redirect('/login');
            }

            $user = User::where([
                'provider' => $provider,
                'provider_id' => $SocialUser->id
            ])->first();


            if (!$user){ // if user does not exist, create one
                $user = User::create([

                    'name' => $SocialUser->getName(),
                    'email' => $SocialUser->getEmail(),
                    'provider_id' => $SocialUser->getId(),
                    'provider' => $provider,
                    'provider_token' => $SocialUser->token,
                    'provider_refresh_token' => $SocialUser->refreshToken,
                    'email_verified_at' => now(),
                    'avatar' => $SocialUser->getAvatar(),
                ]);

                // hardcode admin rol voor sam scholtens
                if($SocialUser->getEmail() == "sam.scholtens@stichtingliox.nl"){
                    $user->assignRole('admin');
                }
                $user->assignRole('user');
            } else { // if user exists, then see if there are changes on the profile then update them
                $userData = [
                    'name' => $SocialUser->getName(),
                    'email' => $SocialUser->getEmail(),

                ];

                $changedUserData = array_diff_assoc($userData, $user->toArray());

                if (!empty($changedUserData)) {
                    $user->update($userData);
                }

                if ($SocialUser->getAvatar() && $user->avatar !== $SocialUser->getAvatar()) {
                    $user->avatar = $SocialUser->getAvatar();
                    $user->save();
                }

            }



            Auth::login($user);
            return redirect('/dashboard');


        } catch (\Exception $e) {

            $exceptionMessage = $e->getMessage();
            $faultcode = $this->generateFaultCode();
            Log::error('FAULTCODE: '.$faultcode.' || Login error: ' . $exceptionMessage);
            return redirect('/login')->withErrors(['error' => 'Er is een onbekende fout opgetreden. Probeer het later opnieuw. Meldcode: '. $faultcode]);
        }


    }

    private function generateFaultCode() {
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';

        $code = '';

        // Generate 2 random letters
        for ($i = 0; $i < 2; $i++) {
            $code .= $letters[rand(0, strlen($letters) - 1)];
        }

        // Generate 4 random numbers
        for ($i = 0; $i < 4; $i++) {
            $code .= $numbers[rand(0, strlen($numbers) - 1)];
        }

        return $code;
    }


}
