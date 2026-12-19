LovPet | Local setup

Place final in your PHP web root (for example xampp/htdocs/final).
Use PHP 8 with mysqli and MySQL or MariaDB. For a fresh installation
import db.sql. The original local database settings are unchanged.
Home    http://localhost/final/
Admin   http://localhost/final/admin
The existing demo admin email and password still work.

Existing installation
Do not reimport db.sql over your existing data. Back up the database.
Run SHOW COLUMNS FROM lovpet_db.pets;
Only if the images column is missing, run
ALTER TABLE lovpet_db.pets ADD COLUMN images TEXT NULL;
Only if seller_id is missing, run
ALTER TABLE lovpet_db.pets ADD COLUMN seller_id INT NULL;
Keep your original uploads folder. The included SQL defines tables only.
Missing user photos need the original upload or a replacement.

Before public deployment
Override the demo administrator using LOVPET_ADMIN_EMAIL and
LOVPET_ADMIN_HASH in the server environment. Use a password_hash()
value for the latter. The demo defaults are for local testing only.
Review the existing database credentials, file upload handling and
permissions before exposing the application to the internet.
See Credits.txt and the bundled font and icon licenses.
