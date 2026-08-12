# 🎓 Course Enrollment System

## 📌 Introduction

The **Course Enrollment System** is a web-based application developed to simplify the process of viewing and enrolling in courses.

The application runs on a **local server (localhost)** and uses **PHP and MySQL** for backend operations and database management. Students can view available courses, enter their details, and enroll in courses through a simple and user-friendly interface.

This project demonstrates how a frontend web application can be connected to a **MySQL database using PHP**.

---

## 🎨 Theme

### **"Simple and Organized Course Enrollment"**

The main focus of the project is to provide students with an easy way to:

* View available courses
* Select a course
* Submit enrollment details
* Store enrollment information securely in a database
* Manage course and student data

---

## ✨ Features

* 📚 View available courses
* 📝 Course enrollment
* 👤 Student information management
* 💾 Store data in MySQL database
* 🔗 PHP frontend-backend connection
* 🗄️ Database management using phpMyAdmin
* 🖥️ Runs on localhost
* 📋 View and manage enrollment records

---

## 🛠️ Technologies Used

### Frontend

* HTML
* CSS
* JavaScript

### Backend

* PHP

### Database

* MySQL
* phpMyAdmin

### Development Environment

* Visual Studio Code
* XAMPP / PHP Local Server
* Web Browser

---

## 🏗️ How the System Works

```text
        Student
           ↓
    Web Application
           ↓
    HTML / CSS / JS
           ↓
          PHP
           ↓
     MySQL Database
           ↓
       phpMyAdmin
```

PHP acts as the connection between the frontend and the MySQL database.

When a student submits an enrollment form, PHP processes the information and stores it in the MySQL database.

---

## 🚀 How to Run the Project

### 1. Install XAMPP

Install **XAMPP** and start:

```text
Apache
MySQL
```

### 2. Add the Project

Place the project folder inside:

```text
xampp/htdocs/
```

For example:

```text
xampp/htdocs/course-enrollment/
```

### 3. Create the Database

Open:

```text
http://localhost/phpmyadmin
```

Create a new database for the project.

Then create the required tables for:

* Students
* Courses
* Enrollments

Import the provided `.sql` file if your project contains one.

### 4. Configure PHP Database Connection

Update the PHP database connection file with your MySQL details.

Example:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "course_enrollment";
```

Make sure the database name matches the database created in phpMyAdmin.

### 5. Run the Application

Open your browser and visit:

```text
http://localhost/course-enrollment/
```

The application will now run on your local server.

---

## 👨‍🎓 How to Use

### Step 1 — Open the Website

Open the application through localhost.

### Step 2 — Browse Courses

View the available courses displayed on the website.

### Step 3 — Select a Course

Choose the course you want to enroll in and view its details.

### Step 4 — Enter Details

Fill in the required student information.

### Step 5 — Enroll

Submit the enrollment form.

### Step 6 — Database Storage

PHP processes the submitted information and stores the enrollment data in the MySQL database.

The stored information can be viewed and managed through **phpMyAdmin**.

---

## 🔄 Application Flow

```text
Open Website
     ↓
View Courses
     ↓
Select Course
     ↓
Enter Student Details
     ↓
Submit Enrollment
     ↓
PHP Processes Data
     ↓
MySQL Database
     ↓
Enrollment Saved
```
---

## 🎯 Project Goal

The main goal of this project is to build a **functional course enrollment web application** and understand how a frontend can communicate with a backend and database using **PHP and MySQL**.

This project helped demonstrate practical concepts such as:

* Frontend development
* PHP programming
* MySQL database management
* CRUD operations
* Form handling
* Database connectivity
* Local server development

---

## 🔮 Future Enhancements

* 👤 Student login and registration
* 🔐 Admin login
* 📊 Admin dashboard
* 📚 Course management
* ❌ Course cancellation
* 📧 Email notifications
* 📱 Improved mobile responsiveness
* 📈 Enrollment statistics

---

## 👩‍💻 Author

**Bhargavi Mandalapu**

---

## ⭐ Project

**Course Enrollment System**

*A simple web application built using HTML, CSS, JavaScript, PHP, and MySQL to make course enrollment easier and more organized.*

⭐ If you find this project useful, consider giving it a star!
