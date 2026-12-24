# Deployment Commands – PHP Login and Registration Project

## 1. Update Ubuntu

```bash
sudo apt update && sudo apt upgrade -y
```

## 2. Install Apache

```bash
sudo apt install apache2 -y

sudo systemctl enable apache2
sudo systemctl start apache2
sudo systemctl status apache2
```

## 3. Install PHP and Extensions

```bash
sudo apt install php libapache2-mod-php php-mysql php-cli php-curl php-xml php-mbstring php-zip php-gd -y
```

Check PHP version:

```bash
php -v
```

## 4. Install MySQL

```bash
sudo apt install mysql-server -y

sudo systemctl enable mysql
sudo systemctl start mysql
sudo systemctl status mysql
```

Secure MySQL:

```bash
sudo mysql_secure_installation
```

## 5. Create Database and MySQL User

Login to MySQL:

```bash
sudo mysql
```

Create database:

```sql
CREATE DATABASE php_auth;
```

Create MySQL user:

```sql
CREATE USER 'phpuser'@'localhost' IDENTIFIED BY 'YOUR_PASSWORD';
```

Grant permissions:

```sql
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX
ON php_auth.*
TO 'phpuser'@'localhost';

FLUSH PRIVILEGES;
```

## 6. Create Project Directory

```bash
sudo mkdir -p /var/www/html/php-login-registration
```

Place project files inside this directory.

## 7. Configure Database Connection

Create `config.php` using `config.example.php` and update the MySQL credentials.

```bash
cp config.example.php config.php
```

## 8. Set Directory Ownership

```bash
sudo chown -R www-data:www-data /var/www/html/php-login-registration
```

## 9. Access Application

Open the EC2 public IP in the browser:

```text
http://YOUR_EC2_PUBLIC_IP/php-login-registration/
```

Ensure HTTP port 80 is allowed in the EC2 Security Group.

## 10. Verify Registered Users

Login to MySQL:

```bash
mysql -u phpuser -p
```

Execute:

```sql
USE php_auth;

SELECT id, name, email, created_at FROM users;
```

This verifies that registration data is stored successfully in MySQL.
