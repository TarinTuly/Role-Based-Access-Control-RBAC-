<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function signIn($provider=null)
    {
        if(isNull($provider)) 
        {
            return apiResponse($result=false,$message="Provider is required",$data=null,$code=400);
        }

        return Socialite::driver($provider)->redirect();
    }

    public function handleProviderCallback(Request $request, $provider)
    {
        try 
        {
            if ($provider == 'twitter') 
            {
                $user = Socialite::driver('twitter')->user();
            } 
            else 
            {
                $user = Socialite::driver($provider)->stateless()->user();
            }
        } 
        catch (\Exception $e) 
        {
            flash("Something Went wrong. Please try again.")->error();
            return redirect(env('FRONTEND_URL', 'http://127.0.0.1:3000') . '/callback?result=false');
        }

        //check if provider_id exist
        // return $user->id;
        $existing_user_by_provider_id = User::where('provider_id', $user->id)->first();
        // return $existingUserByProviderId;

        if ($existing_user_by_provider_id) {
            //proceed to login
            if(Auth::loginUsingId($existing_user_by_provider_id->id)) 
            {
                $token = $existing_user_by_provider_id->createToken('authToken')->plainTextToken;
                return AuthResponse($token,$existing_user_by_provider_id,"Logged In Successfully");
            } 
            else 
            {
                return apiResponse($result=false,$message="Something went wrong. Try again",$data=null,$code=201);
            }
            
        } 
        else 
        {
            //check if email exist
            $existing_user = User::where('email', $user->email)->first();

            if ($existing_user) {
                //update provider_id
                $existing_user = $existingUser;
                $existing_user->provider_id = $user->id;
                $existing_user->save();

                //proceed to login
                if(Auth::loginUsingId($existing_user->id)) 
                {
                    $token = $existing_user->createToken('authToken')->plainTextToken;
                    return AuthResponse($token,$existing_user,"Logged In Successfully");
                } 
                else 
                {
                    return apiResponse($result=false,$message="Something went wrong. Try again",$data=null,$code=201);
                }
            } 
            else 
            {
                //create a new user
                $newUser = new User;
                $newUser->name = $user->name;
                $newUser->email = $user->email;
                $newUser->email_verified_at = date('Y-m-d Hms');
                $newUser->provider_id = $user->id;
                $newUser->save();


                //proceed to login
                auth()->signIn($newUser, true);
            }
        }

    }


}
