<?php

function userLogin()
{
    $db = \Config\Database::connect();
    return $db->table('users')->getWhere(['id_user' => session('id_user')])->getRow();
}
