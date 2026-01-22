<?php

function validateUsername($username) {
    if (empty($username)) return false;
    if (strlen($username) < 3) return false;
    return true;
}


function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePassword($password) {
    return preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{6,}$/', $password);
}
