# Login/Registration Setup Instructions

## 🎉 NEW: Automatic Localhost Redirect
All HTML pages now automatically redirect to localhost if you accidentally open them directly!
- Just double-click any HTML file from Finder
- It will automatically redirect to `http://localhost/IntegratedWebSystem-main/...`
- No more "file://" issues or seeing raw PHP code!

## Step 1: Ensure XAMPP is Running
1. Open XAMPP Control Panel
2. Start **Apache** server
3. Start **MySQL** database

## Step 2: Set Up the Database

### Option A: Using phpMyAdmin (Recommended)
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click on "SQL" tab
3. Copy and paste the following SQL:

```sql
CREATE DATABASE IF NOT EXISTS registeredUsers;
USE registeredUsers;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
);
```

4. Click "Go" to execute

### Option B: Using Command Line
1. Open Terminal
2. Navigate to XAMPP MySQL bin directory
3. Run:
```bash
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p
```
4. When prompted for password, just press Enter (default is blank)
5. Copy and paste the SQL from `registeringUser.sql`

## Step 3: Test the System

1. **Test Registration:**
   - Go to: `http://localhost/IntegratedWebSystem-main/homepage.html`
   - Click on "Register" link
   - Create a new account with username and password
   - Should redirect to homepage after successful registration

2. **Test Login:**
   - Go to: `http://localhost/IntegratedWebSystem-main/homepage.html`
   - Enter the username and password you just created
   - Click "Login"
   - Should redirect to `dashboard.php` on success

## Troubleshooting

### If you see "Database Connection failed"
- Ensure MySQL is running in XAMPP
- Check that the database 'registeredUsers' exists in phpMyAdmin
- Verify the credentials in `configure2.php` (default: username='root', password='')

### If you see "Username not found"
- The user might not exist in the database
- Try registering first before logging in

### If you see "Incorrect password"
- Double-check the password you're entering
- Passwords are case-sensitive

### If nothing happens or blank page
- Check XAMPP Apache error logs at: `/Applications/XAMPP/xamppfiles/logs/error_log`
- PHP errors should now display on screen due to error reporting enabled

## Files Modified
- `hplogin.php` - Added error reporting and better error messages
- `hpregister.php` - Added error reporting and better error messages

## Database Configuration
The system connects to MySQL using settings from `configure2.php`:
- Server: localhost
- Username: root
- Password: (blank)
- Database: registeredUsers
