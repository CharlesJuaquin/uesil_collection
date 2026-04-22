# 👟 SOLE VAULT — Shoe Collection Management System

A clean, professional shoe collection manager built with PHP, MySQL, and Bootstrap 5.

---

## 📁 File Structure

```
shoe_system/
├── db.php          — Database connection (PDO)
├── index.php       — Main page (grid, categories, search, modal)
├── add.php         — Add new shoe form
├── edit.php        — Edit existing shoe form
├── delete.php      — Delete handler
├── get_shoe.php    — AJAX endpoint for modal details
├── setup.sql       — Database setup script
└── uploads/        — Uploaded shoe images (auto-created)
```

---

## 🚀 Setup Instructions (XAMPP)

### 1. Start XAMPP
Open XAMPP Control Panel → Start **Apache** and **MySQL**.

### 2. Create the Database
- Open your browser → go to `http://localhost/phpmyadmin`
- Click **"New"** → create a database named `shoe_collection`
- Or: select the `shoe_collection` database → click **Import** → choose `setup.sql`

  **Alternatively**, run this SQL directly in the phpMyAdmin SQL tab:
  ```sql
  CREATE DATABASE IF NOT EXISTS shoe_collection;
  USE shoe_collection;
  -- (paste contents of setup.sql here)
  ```

### 3. Place Project Files
Copy the entire `shoe_system/` folder into:
```
C:\xampp\htdocs\shoe_system\
```

### 4. Configure DB Credentials (if needed)
Edit `db.php` if your MySQL credentials differ from defaults:
```php
$host     = 'localhost';
$dbname   = 'shoe_collection';
$username = 'root';
$password = '';       // Default XAMPP has no password
```

### 5. Open in Browser
Navigate to:
```
http://localhost/shoe_system/
```

---

## ✅ Features

| Feature | Description |
|---|---|
| **View All Shoes** | Responsive card grid (2–4 columns) |
| **Add Shoe** | Form with image upload, validation |
| **Edit Shoe** | Pre-populated form, replace image |
| **Delete Shoe** | Confirmation prompt, deletes image file |
| **Modal Popup** | Click any card → AJAX detail modal (no page redirect) |
| **Category Filter** | Sidebar-style category buttons with counts |
| **Search** | Live search by name or brand |
| **Image Upload** | JPG/PNG only, unique filenames, stored in `/uploads` |
| **Hover Effects** | Card lift, image zoom, button transitions |

---

## 🎨 Design Choices

- **Font**: Bebas Neue (headings) + DM Sans (body)
- **Color**: Dark ink background header, warm chalk page background, accent red `#e8390e`
- **Cards**: Clean white with subtle border, hover lift + shadow
- **Modal**: XL two-column layout (image left, details right)
- **Category Badges**: Color-coded per category type

---

## 📌 Notes

- The `uploads/` folder is created automatically on first image upload.
- Sample shoe data (no images) is included in `setup.sql` for testing.
- All SQL uses PDO prepared statements (safe from SQL injection).
- Works on XAMPP with PHP 7.4+ and MySQL 5.7+.
