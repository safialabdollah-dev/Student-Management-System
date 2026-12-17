<!--سجل مراحل تطوير المشروع -->

<!--
Purpose:
This document records the complete development history of StudentHub.
It tracks development stages, implementation decisions, modified files,
completed tasks, challenges, and project progress.
-->

# StudentHub
## Development Report

### Project Information

| Item | Description |
|---|---|
| Project Name | StudentHub |
| Project Type | Student Management System |
| Backend Language | PHP |
| Database | MySQL |
| Database Connectivity | PDO |
| Frontend | HTML, CSS, JavaScript |
| Development Environment | Visual Studio Code |
| Local Server | XAMPP |
| Version | 1.0 |
| Development Status | In Progress |

---

# 1. Introduction

StudentHub is a web-based Student Management System developed to simplify the organization and management of student information.

The system provides a centralized interface that allows users to manage student records through essential operations such as adding, displaying, editing, deleting, and searching for students.

The project is being developed using PHP and MySQL, with PDO used for database connectivity.

# 2. Project Objectives

The main objectives of StudentHub are:

1. Develop a simple and organized student management system.
2. Store student information in a relational database.
3. Implement the four main CRUD operations.
4. Provide search functionality for student records.
5. Create a consistent and user-friendly interface.
6. Apply basic security practices to database operations and user input.
7. Maintain a modular and understandable project structure.

# 3. Development Environment

The following tools and technologies are used:

| Technology | Role |
|---|---|
| PHP | Server-side programming |
| MySQL | Database management |
| PDO | Secure database interaction |
| HTML | Web page structure |
| CSS | Interface styling |
| JavaScript | Client-side interactions |
| XAMPP | Local development server |
| Visual Studio Code | Development environment |
| Git | Version control |
| GitHub | Remote repository hosting |

# 4. Project Development Stages

## Stage 01: Project Initialization

Objective:

Establish the initial project environment and organize the application structure.

Implementation:

- Created the StudentHub project directory.
- Prepared the local development environment.
- Organized the project into configuration, shared components, student management pages, and assets.
- Prepared the project for Git version control.

Status: Completed.

## Stage 02: Database Creation

Objective:

Create the database structure required to store student records.

Implementation:

- Created the MySQL database named studenthub_db.
- Created the main table named students.
- Defined the required columns and data types.
- Added primary key and uniqueness constraints.
- Configured automatic timestamps.

Main Database Table: students

Status: Completed.

## Stage 03: Database Connection

Objective:

Establish communication between the PHP application and MySQL.

Implementation:

- Created config/database.php.
- Configured the connection using PHP Data Objects (PDO).
- Configured the database connection settings.
- Excluded local database credentials from Git tracking.

Testing:

A temporary test page was used to verify the connection.

The following confirmation message was displayed:

Database Connected Successfully!

Result: Database connectivity was successfully verified.

Files:
- config/database.php
- Temporary test.php

Status: Completed and tested.

## Stage 04: Shared Application Components

Objective:

Create reusable components to maintain consistency across application pages.

Implementation:

Created the following shared files:

- includes/header.php
- includes/sidebar.php
- includes/footer.php
- includes/functions.php

A shared CSS stylesheet was also created.

The interface follows a Navy Blue and White visual direction.

A configurable base path was introduced to ensure that stylesheet links work correctly from both the project root and nested student pages.

Status: Implemented.
Dashboard Development

Objective:

Provide an overview of student information through a dashboard.

Implementation:

The dashboard was developed in the root index.php file.

It includes:

- Total number of students.
- Number of active students.
- Number of inactive students.
- A table displaying the five latest student records.

The dashboard retrieves its information from the MySQL database.

Files:
- index.php
- Shared files in includes/

Status: Implemented and reported working.

## Stage 06: Student Listing

Objective:

Display all registered students in an organized table.

Implementation:

- Created students/index.php.
- Retrieved student records from the database.
- Displayed student information in a structured table.
- Used the shared e() helper to escape displayed values.

Status: Implemented and tested.

## Stage 07: Student Search

Objective:

Allow users to locate student records efficiently.

Implementation:

Search functionality was added to the student listing page.

Users can search using:

- Student full name.
- Student code.

PDO prepared statements are used to execute the search query.

Files:
- students/index.php

Status: Implemented and tested.

## Stage 08: Add Student

Objective:

Allow users to register new students.

Implementation:

Created students/create.php.

The page includes:

- A student registration form.
- Input validation.
- Database insertion using PDO prepared statements.
- Handling of duplicate student codes and email addresses.

Testing:

A test student was successfully added and appeared in the student listing.

Status: Completed and tested.

## Stage 09: Edit Student

Objective:

Allow users to update existing student information.

Implementation:

Created students/edit.php.

The page:

- Retrieves the student ID from the request.
- Fetches the corresponding student record.
- Displays the existing information in an editable form.
- Validates submitted data.
- Updates the database using a prepared UPDATE statement.
- Handles duplicate student codes and email addresses.

Status: Implemented. The changes were confirmed working during the previous development session.

## Stage 10: Delete Student

Objective:

Allow users to remove student records.

Implementation:

Created students/delete.php.

The deletion process includes:

- Accepting POST requests.
- Validating the submitted student ID.
- Verifying the CSRF token.
- Executing a prepared DELETE statement.
- Redirecting the user after the operation.

A confirmation dialog was also added before submitting the deletion form.

Status: Implemented. The changes were confirmed working during the previous development session.

## Stage 11: Student Actions

Objective:

Provide direct access to student editing and deletion from the student listing page.

Implementation:

The student table was updated to include an Actions column.

Two operations are available:

- Edit: Opens the selected student's edit page.
- Delete: Submits a POST request to the deletion endpoint.

The deletion form includes the student ID and CSRF token.

The table's empty-state column span was updated to match its eight columns.

Files:
- students/index.php
- assets/css/style.css

Status: Implemented and reported working.

# 5. Security Implementation

Several basic security practices have been introduced.

## 5.1 PDO Prepared Statements

Prepared statements are used for database operations involving user-supplied values.

## 5.2 Output Escaping

The shared e() function uses htmlspecialchars() to safely display values in HTML.

## 5.3 CSRF Protection

The shared functions file includes:

- csrf_token()
- verify_csrf_token()

The implementation uses PHP sessions and hash_equals() to validate submitted tokens.

CSRF validation is currently applied to the student deletion operation.

## 5.4 Configuration Protection

The local database configuration file is excluded from Git tracking through .gitignore.

# 6. GitHub Integration
[08/07/48 12:05 م] 𝙴𝚗𝚐. 𝙼𝚘𝚜𝚝𝚊𝚏𝚊: The project is maintained using Git and GitHub.

Repository:

https://github.com/safialabdollah-dev/Student-Management-System

Main Branch: main

The initial project upload was completed successfully.

The .gitignore file excludes sensitive local configuration and temporary development files.

# 7. Current Project Status

The following features have been implemented:

| Feature | Status |
|---|---|
| Database Creation | Completed |
| PDO Connection | Tested |
| Shared Layout | Implemented |
| Dashboard | Implemented |
| Student Listing | Tested |
| Student Search | Tested |
| Add Student | Tested |
| Edit Student | Confirmed Working |
| Delete Student | Confirmed Working |
| Student Actions | Implemented |

# 8. Pending Development Tasks

The following improvements are planned for future development:

1. Add success and error notification messages.
2. Create a dedicated student details page.
3. Improve dashboard functionality.
4. Add advanced search and filtering.
5. Review input validation and application security.
6. Perform additional testing and edge-case verification.
7. Review responsive behavior.
8. Complete the project README.
9. Prepare final technical documentation.

# 9. Development Workflow

The project follows an incremental development approach.

Each development stage should follow these steps:

1. Define the objective.
2. Identify the required files.
3. Implement the functionality.
4. Test the implementation.
5. Resolve any discovered issues.
6. Update the documentation.
7. Commit the completed changes to Git.

# 10. Conclusion

StudentHub has progressed from an initial project structure into a functional student management application.

The database connection, dashboard, student listing, search, and core CRUD operations have been implemented.

Further improvements and additional testing are planned to enhance the application's functionality, usability, and security.

---

Document: StudentHub Development Report  
Version: 1.0  
Status: In Progress