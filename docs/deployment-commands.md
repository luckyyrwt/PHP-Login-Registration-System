# PHP Login and Registration System – Deployment Documentation

This document contains the Linux, Apache, PHP and MySQL commands used to deploy the PHP Login and Registration application on an AWS EC2 Ubuntu instance.

## 1. Update Ubuntu System

```bash
sudo apt update
sudo apt upgrade -y
```

**Explanation:**
- `apt update` – Updates the package information from Ubuntu repositories.
- `apt upgrade -y` – Installs available package updates.
- `-y` – Automatically confirms the installation prompts.

## 2. Install Apache Web Server

```bash
sudo apt install apache2 -y
```

**Explanation:**
- `apt install` – Installs a software package.
- `apache2` – Apache web server package.
- `-y` – Automatically confirms installation.

Start Apache:

```bash
sudo systemctl start apache2
sudo systemctl enable apache2
sudo systemctl status apache2
```

**Explanation:**
- `start` – Starts the Apache service.
- `enable` – Configures Apache to start automatically when the system boots.
- `status` – Checks the current service status.

Apache serves the PHP application through the web browser.

## 3. Install PHP and Required Extensions

```bash
sudo apt install php libapache2-mod-php php-mysql php-cli php-curl php-xml php-mbstring php-zip php-gd -y
```

**Explanation:**
- `php` – Installs PHP.
- `libapache2-mod-php` – Allows Apache to process PHP files.
- `php-mysql` – Provides PHP connectivity to MySQL.
- `php-cli` – Allows PHP scripts to run from the terminal.
- `php-curl` – Provides HTTP request functionality.
- `php-xml` – Provides XML processing support.
- `php-mbstring` – Supports multibyte string operations.
- `php-zip` – Provides ZIP archive support.
- `php-gd` – Provides image processing functionality.

Check PHP installation:

```bash
php --version
```

This displays the installed PHP version.

## 4. Install MySQL Server

```bash
sudo apt install mysql-server -y
```

**Explanation:**
- `mysql-server` – Installs the MySQL database server.
- `-y` – Automatically confirms installation.

Start and enable MySQL:

```bash
sudo systemctl start mysql
sudo systemctl enable mysql
sudo systemctl status mysql
```

These commands start MySQL, enable automatic startup and check its status.

## 5. Secure MySQL Installation

```bash
sudo mysql_secure_installation
```

**Explanation:**

This utility helps improve MySQL server security through configuration options such as:
- Password validation settings.
- Removing anonymous users.
- Disabling remote root login.
- Removing the test database.
- Reloading privilege tables.

The exact prompts depend on the MySQL version and existing configuration.

## 6. Create Application Database and Table

Open MySQL as an administrative user:

```bash
sudo mysql
```

Create the application database:

```sql
CREATE DATABASE php_auth
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Select the database:

```sql
USE php_auth;
```

Create the users table:

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
```

**Explanation:**
- `CREATE DATABASE` – Creates the application database.
- `USE` – Selects the database.
- `CREATE TABLE` – Creates a table to store registered users.
- `AUTO_INCREMENT` – Automatically generates a new ID.
- `PRIMARY KEY` – Uniquely identifies each user.
- `UNIQUE` – Prevents duplicate email addresses.
- `NOT NULL` – Requires a value in the specified column.
- `DEFAULT CURRENT_TIMESTAMP` – Automatically stores the registration time.

Exit MySQL:

```sql
EXIT;
```

## 7. Create MySQL Application User

Log in to MySQL:

```bash
sudo mysql
```

Create a separate MySQL user for the PHP application:

```sql
CREATE USER 'phpuser'@'localhost' IDENTIFIED BY 'YOUR_STRONG_PASSWORD';
```

Replace `YOUR_STRONG_PASSWORD` with your own strong password.

Grant database permissions:

```sql
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX
ON php_auth.* TO 'phpuser'@'localhost';
```

Apply privilege changes:

```sql
FLUSH PRIVILEGES;
```

**Explanation:**
- `CREATE USER` – Creates a separate MySQL account.
- `IDENTIFIED BY` – Sets the account password.
- `GRANT` – Assigns database permissions.
- `SELECT` – Reads database records.
- `INSERT` – Adds new records.
- `UPDATE` – Modifies existing records.
- `DELETE` – Deletes records.
- `CREATE` – Creates database tables.
- `ALTER` – Modifies table structure.
- `INDEX` – Creates and manages indexes.
- `FLUSH PRIVILEGES` – Reloads privilege information.

The application uses this account instead of connecting as the MySQL root user.

### Login using the application user

```bash
mysql -u phpuser -p
```

**Explanation:**
- `mysql` – Opens the MySQL command-line client.
- `-u phpuser` – Specifies the MySQL username.
- `-p` – Prompts for the user's password.

Enter the password when prompted.

Select the application database:

```sql
USE php_auth;
```

## 8. Create the PHP Project Directory

The application is stored inside Apache's web root directory.

```bash
sudo mkdir -p /var/www/html/php-login-registration
```

**Explanation:**
- `mkdir` – Creates a directory.
- `-p` – Creates parent directories if required.
- `/var/www/html` – Default Apache web root on Ubuntu.
- `php-login-registration` – Application project directory.

The project files are stored in this directory.

## 9. Configure Database Connection

The application uses `config.php` to connect PHP with MySQL through PDO.

The project also contains `config.example.php`, which provides a template for the database configuration.

Create the actual configuration file:

```bash
cp config.example.php config.php
```

**Explanation:**
- `cp` – Copies a file.
- `config.example.php` – Example configuration file.
- `config.php` – Actual application configuration file.

Update `config.php` with the correct database credentials.

The connection configuration uses:

- Host: `localhost`
- Database: `php_auth`
- Username: `phpuser`
- Password: Your configured MySQL password.

**Security:** The actual `config.php` file is excluded from GitHub using `.gitignore`. Never upload real database credentials to a public repository.

## 10. Set Directory Ownership

```bash
sudo chown -R www-data:www-data /var/www/html/php-login-registration
```

**Explanation:**
- `sudo` – Runs the command with administrative privileges.
- `chown` – Changes file and directory ownership.
- `-R` – Applies changes recursively to files and subdirectories.
- `www-data:www-data` – Sets Apache's user and group as the owner.
- `/var/www/html/php-login-registration` – Application directory.

On Ubuntu, Apache commonly runs under the `www-data` account. This command assigns ownership of the project files to that account.

## 11. Test the Application

Open a web browser and visit:

```text
http://EC2-PUBLIC-IP/php-login-registration/
```

Replace `EC2-PUBLIC-IP` with the public IPv4 address of the EC2 instance.

Test the following functionality:

- Registration with name, email and password.
- Login using registered credentials.
- Dashboard access after successful login.
- Logout functionality.

## 12. Verify Database Records

Log in to MySQL:

```bash
mysql -u phpuser -p
```

Select the application database:

```sql
USE php_auth;
```

Display available tables:

```sql
SHOW TABLES;
```

View registered user records:

```sql
SELECT id, name, email, created_at FROM users;
```

This verifies that registration details are successfully stored in MySQL.

The password column is intentionally excluded from this verification query.

## Project Summary

**Technologies Used:**
- AWS EC2
- Ubuntu Linux
- Apache Web Server
- PHP
- MySQL
- PDO

**Application Features:**
- User registration and login.
- Password hashing using `password_hash()`.
- Password verification using `password_verify()`.
- Prepared SQL statements.
- Session-based authentication.
- CSRF token validation.
- Protected dashboard.

**Project Directory:**

```text
/var/www/html/php-login-registration
```

**Database:** `php_auth`

**Table:** `users`
