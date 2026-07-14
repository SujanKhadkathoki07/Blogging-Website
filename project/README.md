# 🚀 Getting Started

Follow the steps below to run the project on your local machine.

## Prerequisites

Make sure you have the following installed:

- XAMPP (Apache & MySQL)
- PHP 8.x or later
- MySQL
- A modern web browser (Chrome, Edge, Firefox, etc.)

---

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/your-username/your-repository.git
```

Or download the ZIP file and extract it.

---

### 2. Move the Project

Copy the project folder into the XAMPP `htdocs` directory.

Example:

```
C:\xampp\htdocs\project
```

---

### 3. Start Apache and MySQL

Open **XAMPP Control Panel** and start:

- Apache
- MySQL

---

### 4. Create the Database

Open phpMyAdmin:

```
http://localhost/phpmyadmin
```

Create a new database named:

```
blog_db
```

---

### 5. Import the Database

1. Select the **blog_db** database.
2. Click **Import**.
3. Choose the provided **blog_db.sql** file.
4. Click **Go**.

---

### 6. Configure the Database Connection

Open:

```
project/components/connect.php
```

Verify the database credentials:

```php
$db_name = 'mysql:host=localhost;dbname=blog_db';
$db_user = 'root';
$db_pass = '';
```

Update these values if your MySQL configuration is different.

---

### 7. Run the Application

Open your browser and visit:

**User Panel**

```
http://localhost/project/
```

or

```
http://localhost/project/home.php
```

**Admin Panel**

```
http://localhost/project/admin/admin_login.php
```

---

## Default Environment

| Setting | Value |
|---------|-------|
| Server | Apache (XAMPP) |
| PHP | 8.x |
| Database | MySQL |
| Database Name | `blog_db` |
| Username | `root` |
| Password | *(leave empty by default)* |

---

## Troubleshooting

### 404 Not Found

- Make sure the project is located inside:

```
C:\xampp\htdocs\
```

- Verify Apache is running.

### Database Connection Error

- Confirm MySQL is running.
- Ensure the database is named **blog_db**.
- Verify the credentials in `components/connect.php`.

### CSS or Images Not Loading

Clear your browser cache and make sure all project files remain in their original folder structure.

---

## Project Structure

```
project/
│
├── admin/
├── components/
├── css/
├── js/
├── uploaded_images/
├── home.php
├── login.php
├── register.php
├── posts.php
├── search.php
└── blog_db.sql
```