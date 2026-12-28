# Changelog

## [2026-12-28] - Passwords are stored as salted hashes

Both sign-in systems use password_hash and password_verify. Old passwords keep working and are converted at the next sign-in. The main login form now posts to the login page and uses prepared statements.
