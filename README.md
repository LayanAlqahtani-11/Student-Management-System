# Student Management System

## Project Description
This project is a Student Management System developed as part of a practical web development assignment using HTML, CSS, JavaScript, PHP, and MySQL.
The purpose of this project is to create a simple web application that allows users to manage student records and store their information in a database.

## Project Requirements and Implemented Features
1. **Add Students:** Enter a student's name and age and save the information in the MySQL database.
2. **Display Students:** Retrieve and display all student records from the database.
3. **Update Students:** Edit existing student information.
4. **Delete Students:** Remove student records from the database.
5. **Toggle Status:** Change the student status between 0 and 1.
6. **Database Connection:** Connect the PHP application to a MySQL database using `db.php`.

## Technologies Used
- HTML
- CSS
- JavaScript
- PHP
- MySQL

## Database Structure
**Database:** `student_db`
**Table:** `students`

| Column | Description |
| id | Student ID (Primary Key, Auto Increment) |
| name | Student Name |
| age | Student Age |
| status | Student Status (Default: 0) |

## Project Files
- `index.php` – Main page for displaying and managing student records.
- `db.php` – Database connection.
- `add.php` – Adding new students.
- `toggle.php` – Updating student status.
- `style.css` – Page styling.

## Hosting
The application is hosted on InfinityFree and connected to a MySQL database through phpMyAdmin.

## Conclusion
This project demonstrates the practical use of PHP and MySQL to build a basic database-driven web application and perform CRUD operations (Create, Read, Update, Delete).
