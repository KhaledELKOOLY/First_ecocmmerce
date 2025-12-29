<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;



class AuthController extends Controller
{
    public function login(Request $request)
    {

       
        $request->validate([
            'email' => ['required','email','max:255'],
            'password' => ['required']
        ]);

        if(!Auth::attempt($request->only('email','password')))
        {
            return response()->json([
                'status' => false,
                'message' => 'Not Found'
            ]);
        }
            $user = Auth::user();

            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'status'=> true,
                'message'=> 'successfully.',
                'data' => $user,
                'token'=> $token
            ]);
        
    }


    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:users,email'],
            'password' => ['required', 'string','min:8','confirmed'],
            'avater' =>['nullable','image','mimes:png,jpg,jpe,wbed', 'max:2024']
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if($request->avater)
        {
            $user->addmediaFromRequest('avatar')->toMediaCollection('avatar');
        }


        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'=> true,
            'message' =>'successfully',
            'user' => $user,
            'token'=> $token,
            'avater' =>$user->getAvaterUrl('avater')
        ]);
    }


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Loged out successfully.',
        ]);
    }


    public function deleteAccount(Request $request)
    {
        $user = $request->user();
        $user->delete();

        return response()->json([
            'status' => true,
            'message' => 'Account deleted successfully.'
        ]);
    }
}
