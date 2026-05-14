# E-Voting System Setup Guide

## Step 1: Import Database in phpMyAdmin

1. Open your browser and go to: **http://localhost/phpmyadmin**
2. Click on **"Import"** tab
3. Click **"Choose File"** and select **`database.sql`** from this project folder
4. Click **"Go"** to import the database
5. You should see the **`evoting`** database created with tables: voters, candidates, votes

## Step 2: Test Database Connection

The project uses **PDO MySQL** connection configured in `config.php`:
- Host: `localhost`
- Database: `evoting`
- Username: `root`
- Password: (empty)

If these settings don't match your setup, edit **`config.php`** accordingly.

## Step 3: Start Your Web Server

### Option A: Using Apache (XAMPP/WAMP/LAMP)
- Place your project folder in: `htdocs` (XAMPP) or `www` (WAMP)
- Access at: **http://localhost/0211** (adjust folder name)

### Option B: Using PHP Built-in Server
```bash
cd D:\New folder\htdocs\0211
php -S localhost:8000
```
Then access: **http://localhost:8000**

### Option C: Using Flask (Python)
```bash
python app.py
```
Access: **http://localhost:5000**

## Test Credentials

Use these to login:

| Username | Password | Role      |
|----------|----------|-----------|
| voter1   | voter1   | Voter     |
| voter2   | voter2   | Voter     |
| admin    | admin123 | Admin     |

## Project Structure

- `index.php` - Home page
- `login.php` - Login page (secure with password hashing)
- `register.php` - Registration page (creates new voters)
- `vote.php` - Voting page (select and cast vote)
- `dashboard.php` - Admin dashboard (view results)
- `config.php` - Database configuration
- `database.sql` - Database schema and sample data

## Troubleshooting

### "Connection Failed" Error
- Check if MySQL is running
- Verify database name in `config.php` matches `evoting`
- Ensure database.sql has been imported

### "Table doesn't exist" Error
- Run the `database.sql` import again in phpMyAdmin

### "Invalid login credentials"
- Make sure database.sql was imported successfully
- Use the test credentials listed above

---
**Project is now ready to use!**
