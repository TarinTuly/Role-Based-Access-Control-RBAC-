<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;


class OtpAuthController extends Controller
{
    public function signUp(Request $request)
    {

        if (isNull($request->otp)) {
            return apiResponse($result=false,$message="Otp is required",$data=null,$code=400);
        }

        if (isNull($request->email)) {
            return apiResponse($result=false,$message="Phone is required",$data=null,$code=400);
        }

        if (User::where('email', $request->email)->first() != null) {
            return apiResponse($result=false,$message="User is already Exist",$data=null);
        }

        $check_otp_query = DB::table('password_resets')->where(['email' => $request->email, 'token' => $request->otp, 'type' => 'signup']);
        $check_otp =$check_otp_query->first();
        
        if ($check_otp!='') 
        {
            $check_otp_query->delete();
        }
        else
        {
            return apiResponse($result=false,$message="Invalid OTP",$data=null,$code=201);
        }

        $user = new User([
            'name' => '',
            'email' => $request->email,
            'password' => Hash::make(rand(100001, 999999))
        ]);

        $user->save();
  
        if(Auth::loginUsingId($user->id)) 
        {
            $token = $user->createToken('authToken')->plainTextToken;
            return AuthResponse($token,$user,"Registration Successful");
        } 
        else 
        {
            return apiResponse($result=false,$message="Something went wrong. Try again",$data=null,$code=201);
        }
    }


    public function signIn(Request $request)
    {
        if (isNull($request->otp)) {
            return apiResponse($result=false,$message="Otp is required",$data=null,$code=400);
        }

        if (isNull($request->email)) {
            return apiResponse($result=false,$message="Phone is required",$data=null,$code=400);
        }


        $check_otp_query = DB::table('password_resets')->where(['email' => $request->email, 'token' => $request->otp, 'type' => 'login']);
        $check_otp =$check_otp_query->first();
        
        if ($check_otp!='') 
        {
            $check_otp_query->delete();
        }
        else
        {
            return apiResponse($result=false,$message="Invalid OTP",$data=null,$code=201);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('authToken')->plainTextToken;

        return AuthResponse($token,$user,"Logged In Successfully");
    }
}
