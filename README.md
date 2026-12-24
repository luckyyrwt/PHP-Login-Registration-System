# PHP Login and Registration Project

This is a beginner-level PHP and MySQL project created to understand how user registration and login systems work.

I developed this project and deployed it on an **AWS EC2 Ubuntu instance** using Apache and MySQL.

## What I Used

- AWS EC2 – To host the application.
- Ubuntu Linux – Operating system on EC2.
- Apache – Web server to run the PHP application.
- PHP – Backend programming.
- MySQL – To store user registration details.
- PDO – To connect PHP with MySQL.

## What I Implemented

- User registration with name, email and password.
- Password hashing using `password_hash()`.
- Password verification using `password_verify()`.
- MySQL database connectivity using PDO.
- Prepared SQL statements.
- Session-based login and logout.
- CSRF token validation.
- Protected dashboard.

## Application Screenshot

### Registration Page
![Registration Page](screenshots/register.png.png)

### Login Page
![Login Page](screenshots/login.png)

### Dashboard
![Dashboard](screenshots/dashboard.png)

### MySQL Database Verification
![Database](screenshots/database.png)


## Project Deployment

The application is hosted on an AWS EC2 Ubuntu instance.

Apache and MySQL were installed and configured on EC2, and the PHP application was deployed inside the Apache web root.

**Application URL:**

`http://YOUR_EC2_PUBLIC_IP/php-login-registration/`

## Database

- Database Name: `php_auth`
- Table Name: `users`

The database stores user ID, name, email, hashed password and registration timestamp.

## Deployment Commands

Linux, Apache, PHP and MySQL installation and configuration commands are documented separately in:

[Deployment Commands](docs/deployment-commands.md)

## Author

**Lucky Rawat**
