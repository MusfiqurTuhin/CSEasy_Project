<?php
// Password storage for the blog. Accounts created before this file existed hold an
// MD5 digest; they still work and are moved to a salted hash at the next sign-in.

function verify_password($plain, $stored)
{
    if (password_get_info($stored)['algo']) {
        return password_verify($plain, $stored);
    }
    return hash_equals(strtolower($stored), md5($plain));
}

// $table is always a literal from our own code ('users' or 'admin'), never user input.
function store_password(PDO $dbh, $table, $email, $plain)
{
    $query = $dbh->prepare("UPDATE `$table` SET `password`=:password WHERE `email`=:email");
    $query->execute([':password' => password_hash($plain, PASSWORD_DEFAULT), ':email' => $email]);
}

// Returns true when the credentials are right. $onlyActive also requires status 1.
function check_credentials(PDO $dbh, $table, $email, $plain, $onlyActive = false)
{
    $sql = "SELECT `password` FROM `$table` WHERE `email`=:email" . ($onlyActive ? " AND `status`=1" : "");
    $query = $dbh->prepare($sql);
    $query->execute([':email' => $email]);
    $stored = $query->fetchColumn();
    if ($stored === false || !verify_password($plain, $stored)) {
        return false;
    }
    if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
        store_password($dbh, $table, $email, $plain);
    }
    return true;
}
?>
