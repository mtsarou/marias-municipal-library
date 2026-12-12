
# Maria's Municipal Library

A web application developed for the CN5006
Web & Mobile Applications Development module (CW1).

## Technologies

- HTML5
- CSS3
- JavaScript
- PHP
- MariaDB
- Leaflet.js
- OpenStreetMap

## Implemented Features

- Public homepage with library information and an interactive map.
- User registration with role-specific registration codes.
- Client-side and server-side form validation.
- Secure password hashing and verification.
- User authentication and PHP session management.
- Common dashboard with role-based access control (RBAC).
- Protected placeholder pages for members and librarians.
- Responsive design for desktop, tablet and mobile devices.

## Setup Instructions

1. Place the prototype folder inside the XAMPP htdocs folder.
2. Start Apache and MySQL in XAMPP.
3. Create an empty database named municipal_library in phpMyAdmin.
4. Import the database/municipal_library.sql file.
5. Check the database connection settings in config/db.php.
6. Open http://localhost/prototype/ in your browser.

An internet connection is required to load the Leaflet library
and OpenStreetMap tiles.

## User Roles and Registration Codes

- Member: MEMB2026
- Librarian: LIBR2026

## Testing the Application

The SQL file contains the database structure and the two
predefined user roles. It does not contain registered users.

To test the application:

1. Register a member account using the member registration code.
2. Register a librarian account using the librarian registration code.
3. Log in using the registered email address and password.
4. Explore the dashboard and the available role-specific pages.
5. Log out and verify that protected pages require authentication.

## Project Information

This website is an educational prototype.
Library services and contact details are fictional.

The dashboard features are represented by protected placeholder
pages in CW1. Their full functionality will be developed in CW2.

## Credits

Image and external resource credits are provided in CREDITS.md.
