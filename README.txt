GRANDVISTA EVENTS WEBSITE (PHP + MySQL)

WHAT IS INCLUDED
- Responsive home page
- Services page, wedding packages, gallery and about page
- Contact/enquiry form that stores customer data in MySQL
- Admin login and dashboard
- Admin can add/delete services, wedding packages and gallery items
- Admin can view enquiries and update their status
- Database tables based on your supplied data dictionary:
  admin, services, wedding_planner, gallery, about_us, contact_enquiry
- site_settings is an extra helper table for contact details

REQUIREMENTS
- XAMPP (Apache + MySQL + PHP) or another PHP/MySQL server
- Browser

SETUP IN XAMPP
1. Extract the grandvista_site.zip folder.
2. Copy the grandvista_site folder into C:\xampp\htdocs\
3. Start Apache and MySQL from XAMPP Control Panel.
4. Open http://localhost/phpmyadmin
5. Click Import, select grandvista_site/database.sql, and click Import/Go.
   The SQL creates grandvista_events and adds starter demo data.
6. Check config.php. Default XAMPP MySQL settings are host localhost, user root,
   blank password. If yours differs, update $user and $pass.
7. Open http://localhost/grandvista_site/

ADMIN
- URL: http://localhost/grandvista_site/admin/login.php
- Username: admin
- Password: password

IMPORTANT
- This is a local academic/demo starter. Change the admin password before publishing.
- Starter images use remote Unsplash image URLs, so internet is needed for those photos.
- Contact details are demo placeholders. Update site_settings in phpMyAdmin before use.
- For a public production website, add CSRF protection, password-change screen, rate limiting,
  HTTPS, backups, and stricter admin permissions.

DATABASE STRUCTURE
The six main tables follow the uploaded Database Tables & Data Dictionary PDF.
The additional site_settings table stores editable contact details used by the footer.
