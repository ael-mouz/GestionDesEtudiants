<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Create an account and return an access token.
     *
     * Sign-up is closed unless the server sets ALLOW_REGISTRATION=true;
     * it then answers 403.
     *
     * @unauthenticated
     */
    public function register(Request $request)
    {
        if (! config('app.allow_registration')) {
            return response()->json(['error' => 'Registration is closed. Ask an administrator for an account.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:users,name',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'c_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = (string) $user->createToken('AppName')->accessToken;

        return response()->json(['success' => ['token' => $token]], 201);
    }

    /**
     * Log in and get an access token. Send it as "Authorization: Bearer <token>".
     *
     * @unauthenticated
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        if (! Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['error' => 'Wrong credentials'], 401);
        }

        $token = (string) Auth::user()->createToken('AppName')->accessToken;

        return response()->json(['success' => ['token' => $token]], 200);
    }

    /** The authenticated user. */
    public function getUser(Request $request)
    {
        return response()->json(['profile' => new UserResource($request->user())], 200);
    }

    /** Revoke the current token. */
    public function logout(Request $request)
    {
        $request->user()->token()->revoke();

        return response()->json(['msg' => 'Logged out'], 200);
    }
}
