PPDB Online - Ready package
---------------------------

Instructions:
1. Extract the zip to your web server folder (eg. C:/xampp/htdocs/ppdb or /var/www/ppdb).
2. Import the SQL file `sql/ppdb_schema.sql` into MySQL (eg. using phpMyAdmin or mysql CLI).
3. Edit `config/db.php` if your DB credentials are different.
4. Run `public/create_admin.php` once (open in browser) to create an admin account with username 'admin' and password you choose.
   After running, delete `create_admin.php` for security.
5. Visit `public/index.php` to start. Register a new participant, login, upload required files, then print proof.

Security notes:
- This is a simple demo. For production, enable HTTPS, stricter file validation, CSRF tokens, and stronger session handling.
