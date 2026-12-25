<?php

namespace App\Validation;

final class AuthRequest
{
    public static function login(): array
    {
        return [
            'username' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Username Kosong'
                ]
            ],
            'password' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password Kosong'
                ]
            ]
        ];
    }
}
