<?php
// Checks registration, sign-in and the upgrade of old passwords against an in-memory database.
require __DIR__ . '/../members.php';
require __DIR__ . '/../BanglaContent_QA/includes/passwords.php';

$failed = 0;
function check($name, $ok)
{
    global $failed;
    echo ($ok ? "ok   " : "FAIL ") . $name . "\n";
    $failed += $ok ? 0 : 1;
}

$db = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$db->exec("CREATE TABLE registered_member (Fullname TEXT, Email TEXT, Password TEXT)");
$db->exec("CREATE TABLE users (email TEXT, password TEXT, status INT)");
$db->exec("CREATE TABLE admin (email TEXT, password TEXT)");
$stored = fn($sql) => $db->query($sql)->fetchColumn();

check('a new member can register', register_member($db, "Ana O'Neil", 'ana@example.com', 'first-pass'));
check('the same email is refused', !register_member($db, 'Other', 'ana@example.com', 'x'));
check('the password is not stored as text', password_verify('first-pass', $stored("SELECT Password FROM registered_member")));
check('the member can sign in', sign_in_member($db, 'ana@example.com', 'first-pass') === "Ana O'Neil");
check('a wrong password is refused', sign_in_member($db, 'ana@example.com', 'wrong') === null);
check('SQL in the email does not sign in', sign_in_member($db, "' OR '1'='1", "' OR '1'='1") === null);

$db->exec("INSERT INTO registered_member VALUES ('Old', 'old@example.com', 'plain-text')");
check('an old plain-text member can sign in', sign_in_member($db, 'old@example.com', 'plain-text') === 'Old');
$hash = $stored("SELECT Password FROM registered_member WHERE Email='old@example.com'");
check('and is moved to a hash', $hash !== 'plain-text' && password_verify('plain-text', $hash));
check('and the stored hash itself is not a password', sign_in_member($db, 'old@example.com', $hash) === null);

$db->exec("INSERT INTO users VALUES ('u@example.com', '" . md5('blog-pass') . "', 1), ('new@example.com', '" . md5('p') . "', 0)");
$db->exec("INSERT INTO admin VALUES ('a@example.com', '" . md5('admin-pass') . "')");
check('a wrong blog password is refused', !check_credentials($db, 'users', 'u@example.com', 'nope', true));
check('an old MD5 blog user can sign in', check_credentials($db, 'users', 'u@example.com', 'blog-pass', true));
check('and is moved to a hash', password_verify('blog-pass', $stored("SELECT password FROM users WHERE email='u@example.com'")));
check('and can sign in again', check_credentials($db, 'users', 'u@example.com', 'blog-pass', true));
check('an unapproved user is refused', !check_credentials($db, 'users', 'new@example.com', 'p', true));
check('an old MD5 admin can sign in', check_credentials($db, 'admin', 'a@example.com', 'admin-pass'));
store_password($db, 'admin', 'a@example.com', 'changed');
check('a changed password works', check_credentials($db, 'admin', 'a@example.com', 'changed') && !check_credentials($db, 'admin', 'a@example.com', 'admin-pass'));

exit($failed ? 1 : 0);
