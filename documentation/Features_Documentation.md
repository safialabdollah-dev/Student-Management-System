<!--شرح وظائف النظام و طريقة عملها-->

<!--
Purpose:
This document explains all StudentHub application features.
It describes how each feature works, its implementation,
the related PHP files, and the user interactions.
-->

# StudentHub – Features Documentation

## 1. Introduction

This document describes the main features implemented in the StudentHub Student Management System.

It explains the purpose of each feature, how users interact with it, the PHP files responsible for its implementation, and the backend operations involved.

## 2. Dashboard

### Purpose
The Dashboard provides an overview of the student management system.

### Main Features
- Display the total number of students.
- Display the number of active students.
- Display the number of inactive students.
- Display the five most recently added students.

### Implementation
- index.php
- config/database.php
- includes/functions.php

### Backend Process
The dashboard executes SQL queries to retrieve student statistics and recent student records from the database.

### Current Status
Implemented and reported working.

---

## 3. Student Listing

### Purpose
Allows users to view all registered students.

### Main Features
- Display student information in a table.
- Show student ID and student code.
- Display name, email, phone, major, academic year, and status.
- Provide Edit and Delete actions.

### Implementation
- students/index.php

### Backend Process
The page retrieves student records from the MySQL database and displays them in an organized table.

### Current Status
Implemented and reported working.

---

## 4. Student Search

### Purpose
Allows users to find students quickly.

### Search Fields
- Student full name.
- Student code.

### Implementation
- students/index.php

### Backend Process
The application processes the search input and retrieves matching records from the database.

### Current Status
Implemented.

---

## 5. Add Student

### Purpose
Allows users to register new students.

### Student Information
- Student Code
- Full Name
- Email
- Phone
- Major
- Academic Year
- Status

### Implementation
- students/create.php
- config/database.php

### Backend Process
1. The user opens the Add Student page.
2. The user enters the required student information.
3. The application validates the submitted data.
4. The application checks database constraints.
5. A prepared SQL INSERT statement stores the new student.
6. The application displays the operation result.

### Validation and Security
- Required field validation.
- Unique student code validation.
- Unique email validation when an email is provided.
- PDO prepared statements.

### Current Status
Implemented and successfully tested by adding a sample student.

---

## 6. Edit Student

### Purpose
Allows users to update existing student information.

### Main Features
- Retrieve a student using their database ID.
- Display the current student information.
- Allow editing student fields.
- Validate updated information.
- Save changes to the database.

### Implementation
- students/edit.php
- students/index.php

### Backend Process
1. The user selects Edit from the student list.
2. The application retrieves the student using the supplied ID.
3. The edit form displays the existing information.
4. The user modifies the required fields.
5. The application validates the submitted data.
6. A prepared SQL UPDATE statement saves the changes.

### Validation and Security
- Student ID validation.
- Required field validation.
- Duplicate student code handling.
- Duplicate email handling.
- PDO prepared statements.
- Output escaping.

### Current Status
Implemented. The feature was included in the previously confirmed working application updates.

---

## 7. Delete Student

### Purpose
Allows users to remove student records from the database.

### Main Features
- Delete a selected student.
- Require confirmation before deletion.
- Process deletion through an HTTP POST request.

### Implementation
- students/delete.php
- students/index.php
- includes/functions.php

### Backend Process
1. The user clicks Delete.
2. A confirmation dialog asks the user to confirm the operation.
3. The form submits the student ID using POST.
4. The application validates the submitted ID.
5. The application verifies the CSRF token.
6. A prepared SQL DELETE statement removes the record.

### Security Measures
- POST method for deletion.
- CSRF token verification.
- PDO prepared statements.
- Student ID validation.

### Current Status
Implemented.

---

## 8. Shared Application Layout

### Purpose
Provides a consistent interface across the application.

### Components
- Header
- Sidebar
- Footer

### Implementation
- includes/header.php
- includes/sidebar.php
- includes/footer.php
- assets/css/style.css

### Design
The application uses a Navy Blue and White color scheme with a simple and professional layout.

The stylesheet also includes responsive design rules.

### Current Status
Implemented.

---

## 9. Shared Helper Functions

### Purpose
Provides reusable functions for common application tasks.

### Implementation
- includes/functions.php

### Available Functions

#### 9.1 Output Escaping

Function:
e($value)

Uses htmlspecialchars() to safely escape output before displaying it in HTML.

#### 9.2 CSRF Token Generation

Function:
csrf_token()

Generates and stores a CSRF token in the user session when one does not already exist.

#### 9.3 CSRF Token Verification

Function:
verify_csrf_token($token)

Checks whether the submitted token matches the token stored in the session.

### Current Status
Implemented.

---

## 10. Database Connection

### Purpose
Establishes communication between the PHP application and the MySQL database.

### Implementation
- config/database.php

### Technology
PHP Data Objects (PDO).

### Main Responsibilities
- Connect to studenthub_db.
- Provide database access to application pages.
- Handle database connection errors.

### Current Status
Implemented and successfully tested.

---

## 11. Planned Features

The following features are not yet implemented and may be considered for future development:

- View detailed student profile.
- Pagination for large student lists.
- Advanced filtering options.
- User authentication and login.
- User roles and permissions.
- Export student records.
- Improved notification and feedback messages.

---

## 12. Conclusion

StudentHub currently provides the core functionality required for basic student management.

The implemented features cover student registration, listing, searching, editing, and deletion, together with a dashboard and reusable application components.

Further development can extend the system with authentication, advanced filtering, and additional student management capabilities.

Document Status: Updated based on the currently implemented project features.

