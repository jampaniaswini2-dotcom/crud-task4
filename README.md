# PHP CRUD Blog Application

This project is a complete web application developed using PHP & MySQL as part of my Web Development Internship.

## 🚀 Project Overview
A dynamic blog application that allows users to perform CRUD operations with advanced features and security enhancements.

---

## ✅ Features

### 🔹 Task-2: CRUD Operations
- Create new posts
- Read/View all posts
- Update existing posts
- Delete posts

### 🔹 Task-3: Advanced Features
- 🔍 Search functionality (search posts by title)
- 📄 Pagination (limit posts per page)
- 🎨 Improved UI using Bootstrap

### 🔹 Task-4: Security Enhancements
- 🔐 Prepared Statements (prevents SQL Injection)
- ✅ Form Validation (required fields check)
- 🛡️ XSS Protection using `htmlspecialchars()`

---

## 🛠️ Technologies Used
- PHP
- MySQL
- HTML
- Bootstrap

---

## ▶️ How to Run the Project

1. Install XAMPP  
2. Start Apache & MySQL  
3. Copy project folder to:
   C:\xampp\htdocs\  
4. Open phpMyAdmin and create database:
   `blog`  
5. Create table `posts` using SQL:
   ```sql
   CREATE TABLE posts (
     id INT AUTO_INCREMENT PRIMARY KEY,
     title VARCHAR(255),
     content TEXT,
     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );