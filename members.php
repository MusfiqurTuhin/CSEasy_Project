<?php
// Member accounts. Passwords are stored as salted hashes. Rows written by the first
// version of the site hold plain text; they still work and are hashed at the next sign-in.

function register_member(PDO $dbh, $fullname, $email, $password)
{
    $query = $dbh->prepare("SELECT 1 FROM registered_member WHERE Email=:email");
    $query->execute([':email' => $email]);
    if ($query->fetchColumn() !== false) {
        return false;
    }
    $query = $dbh->prepare("INSERT INTO registered_member (Fullname, Email, Password) VALUES (:fullname, :email, :password)");
    $query->execute([':fullname' => $fullname, ':email' => $email, ':password' => password_hash($password, PASSWORD_DEFAULT)]);
    return true;
}

// Returns the member's full name, or null when the email or password is wrong.
function sign_in_member(PDO $dbh, $email, $password)
{
    $query = $dbh->prepare("SELECT Fullname, Password FROM registered_member WHERE Email=:email");
    $query->execute([':email' => $email]);
    $member = $query->fetch(PDO::FETCH_ASSOC);
    if (!$member) {
        return null;
    }
    $stored = $member['Password'];
    $isHash = (bool) password_get_info($stored)['algo'];
    if (!($isHash ? password_verify($password, $stored) : hash_equals($stored, $password))) {
        return null;
    }
    if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
        $update = $dbh->prepare("UPDATE registered_member SET Password=:password WHERE Email=:email");
        $update->execute([':password' => password_hash($password, PASSWORD_DEFAULT), ':email' => $email]);
    }
    return $member['Fullname'];
}
?>
