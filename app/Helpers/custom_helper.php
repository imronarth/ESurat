<?php

function userLogin()
{
    static $request, $user;
    $id = session('id_user');
    if (!$id) {
        return null;
    }
    $current = \Config\Services::request();
    if ($current !== $request || !$user || $user->id_user != $id) {
        $request = $current;
        $user = \Config\Database::connect()->table('users')->getWhere(['id_user' => $id])->getRow();
    }
    return $user;
}
