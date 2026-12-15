SK CAROLINA - SEPARATE ADMINISTRATOR AND MEMBER INTERFACES

INSTALLATION
1. Back up your current project folder and database.
2. Extract this ZIP into htdocs/sk-carolina (or your chosen project folder).
3. Keep your existing sk_carolina database.
4. If member password login is not yet enabled, import member_auth_migration.sql once.

ACCESS
- Main entry: index.php
- Member registration: register.php
- Member sign-in: member_login.php
- Administrator sign-in: admin.php

MEMBER EXPERIENCE
After member sign-in, users are sent to dashboard.php, which uses the original
SK Carolina member navigation and page layout. Member pages are protected by
member authentication and use includes/member_header.php and
includes/member_sidebar.php.

ADMINISTRATOR EXPERIENCE
Administrator sign-in continues to use admin.php and opens admin_portal.php.
Administrator pages use includes/header.php and includes/sidebar.php.
The administrator Dashboard menu opens admin_dashboard.php.

The two roles use separate session identity keys and separate navigation.
Both continue to use the same MySQL database.

IMPORTANT
Some module pages in this project are still interface placeholders or sample
data, as in the supplied source project. This update separates the member and
administrator layouts and protects member modules; it does not implement
unfinished module workflows.
