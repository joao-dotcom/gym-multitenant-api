<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function checkEmail($request)
    {
        try {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return false;
            }

            return true;
        } catch (Exception $e) {
            return "Erro: ".$e->getMessage();
        }
    }

    public function checkPassword($request)
    {
        try {
            $user = User::where('email', $request->email)->first();

            if (!Hash::check($request->password, $user->password)) {
                return false;
            }

            return true;
        } catch (Exception $e) {
            return "Erro: ".$e->getMessage();
        }
    }

    public function getUser($request)
    {
        try {
            $user = User::where('email', $request->email)->first();

            return $user;
        } catch (Exception $e) {
            return "Erro: ".$e->getMessage();
        }
    }
}
