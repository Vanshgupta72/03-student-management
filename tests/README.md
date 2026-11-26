# Verification notes

The project is linted with PHP CLI. Full CRUD integration tests require a running MySQL/MariaDB service with the schema imported and a configured test database.

Recommended manual smoke test after local setup:
1. Open login page while logged out; confirm dashboard and student pages redirect to login.
2. Log in with the admin account created from a password hash.
3. Add a student; confirm it appears in the list and dashboard counts update.
4. Edit the student and verify the updated values.
5. Search by name, email and course.
6. Delete the student and verify it disappears.
7. Try duplicate email, invalid email, missing name and invalid CSRF token.
8. Log out and confirm protected pages redirect to login.
