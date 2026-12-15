SK CAROLINA - MEMBER LOGIN AND REGISTRATION

This project contains separate administrator and member interfaces in one project folder.

MEMBER PAGES
- member_login.php: existing member sign in
- register.php: public member registration (creates a member record and password)
- member_dashboard.php: signed-in member's profile page
- member_logout.php: signs out a member without ending an administrator session

ADMIN PAGES
- admin.php: administrator sign in; the "Register as a member" link below Sign In opens the member registration page
- admin_portal.php: administrator landing page
- accounts.php: administrator account management
- dashboard.php: existing system dashboard remains available from the admin sidebar

DATABASE UPDATE
If this is an existing database, open phpMyAdmin, select the sk_carolina database, choose Import, and run member_auth_migration.sql ONCE. This adds the password_hash column needed for member credentials. If creating a fresh database, import the updated database.sql instead; it already includes that column.

IMPORTANT NOTES
- Member self-registration creates a member account with a hashed password.
- The email address must be unique.
- Passwords must be at least 8 characters.
- Existing member records created by an administrator have no password hash and therefore cannot sign in until a member creates credentials through registration using an available email address. The system does not automatically let someone claim an existing record by email alone.
- Administrator authentication remains separate from member authentication.
- The Administrator Portal no longer displays the Administrator Accounts metric or System Dashboard shortcut card. The Dashboard link remains in the administrator sidebar as previously requested.

LOCAL URLS (when the folder is named sk-carolina under XAMPP htdocs)
- Member landing page: http://localhost/sk-carolina/
- Member sign in: http://localhost/sk-carolina/member_login.php
- Member registration: http://localhost/sk-carolina/register.php
- Administrator sign in: http://localhost/sk-carolina/admin.php

Keep your existing database backup before applying the migration.
