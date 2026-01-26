<?php

function validateUsername($username)
{
    if (empty($username)) {
        return "Username is required";
    }

    if (strlen($username) < 3) {
        return "Username must be at least 3 characters";
    }

    if (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
        return "Username can contain only letters, numbers & underscore";
    }

    return true;
}


function validateEmail($email)
{
    if (empty($email)) {
        return "Email is required";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format";
    }

    return true;
}


function validatePassword($password)
{
    if (empty($password)) {
        return "Password is required";
    }

    if (strlen($password) < 6) {
        return "Password must be at least 6 characters";
    }

    if (!preg_match("/[A-Z]/", $password)) {
        return "Password must contain at least one uppercase letter";
    }

    if (!preg_match("/[0-9]/", $password)) {
        return "Password must contain at least one number";
    }

    if (!preg_match("/[@$!%*?&]/", $password)) {
        return "Password must contain at least one special character";
    }

    return true;
}


function validateLogin($username, $email, $password)
{
    $errors = [];

    $u = validateUsername($username);
    if ($u !== true) $errors[] = $u;

    $e = validateEmail($email);
    if ($e !== true) $errors[] = $e;

    $p = validatePassword($password);
    if ($p !== true) $errors[] = $p;

    return $errors;
}
