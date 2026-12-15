SK CAROLINA - ACCOUNT MANAGEMENT SETUP

This update adds a separate Administrator Portal, administrator-only member registration,
and a searchable registered-member list. Member fields: Full Name, Position, Contact
Number(s), Email Address, and Term. The admin password is stored as a secure hash.

1. Extract the sk-carolina folder into C:\xampp\htdocs\. Make sure the path is
   C:\xampp\htdocs\sk-carolina\index.php (not an extra nested folder).
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin, choose Import, select database.sql from this folder,
   then click Import/Go. This creates the sk_carolina database and required tables.
4. Open http://localhost/sk-carolina/admin_setup.php. Create an administrator username
   and a password with at least 10 characters.
5. After successful setup, DELETE admin_setup.php from the project folder.
6. Open http://localhost/sk-carolina/admin.php and sign in.
7. Use Account Management in the sidebar to register members and view the member list.

The administrator account is separate from member records. Member registration does not
create login credentials for each member. Test with sample information first. This is a
local development project; public deployment requires HTTPS, backups, and a security review.


ADMINISTRATOR PORTAL
- After a successful administrator login, the system opens admin_portal.php.
- The Administrator Portal sidebar link and SK Carolina header brand both open this authenticated landing page.
- The portal shows live member/admin account counts and the five most recently registered members.
- Account Management, Dashboard, Settings, and Sign Out remain available from the sidebar.
