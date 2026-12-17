<!--تصميم قاعدة البيانات و الجداول و القيود-->

<!--
Purpose:
This document describes the database architecture of StudentHub.
It includes database structure, tables, columns, data types,
primary keys, unique constraints, and database implementation.
-->

# StudentHub
## Database Design Documentation

### Database Information

| Item | Description |
|---|---|
| Database Name | studenthub_db |
| Database Management System | MySQL |
| Main Table | students |
| Database Connectivity | PHP PDO |
| Character Set | To be verified from the actual database configuration |
| Storage Engine | To be verified from the actual database configuration |

---

# 1. Introduction

The StudentHub database is designed to store and organize student information.

MySQL is used as the relational database management system, while PHP Data Objects (PDO) provides communication between the application and the database.

The current database contains one main table named students.

The database structure supports student registration, information retrieval, record updates, deletion, and searching.

# 2. Database Objectives

The database design aims to:

1. Store student information in a structured format.
2. Assign a unique identifier to each student.
3. Prevent duplicate student codes.
4. Prevent duplicate email addresses.
5. Store academic and contact information.
6. Track record creation and modification timestamps.
7. Support efficient database operations through SQL queries.

# 3. Database Structure

## 3.1 Database Name

The database is named:

studenthub_db

## 3.2 Main Table

The main table is:

students

This table stores the information associated with each registered student.

# 4. Students Table Structure

The table contains the following columns:

| Column | Data Type | Constraints | Description |
|---|---|---|---|
| id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique internal student ID |
| student_code | VARCHAR(20) | NOT NULL, UNIQUE | Student identification code |
| full_name | VARCHAR(100) | NOT NULL | Full student name |
| email | VARCHAR(100) | UNIQUE | Student email address |
| phone | VARCHAR(20) | NULL allowed | Student phone number |
| major | VARCHAR(100) | NOT NULL | Academic specialization |
| academic_year | TINYINT | NOT NULL | Student academic year |
| status | ENUM('Active','Inactive') | DEFAULT 'Active' | Student status |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Record creation date |
| updated_at | TIMESTAMP | Automatic update | Last modification date |

# 5. Database Constraints

Database constraints are used to maintain data consistency and prevent invalid or duplicate records.

## 5.1 Primary Key

The id column is the primary key.

It uniquely identifies each student record.

The column uses AUTO_INCREMENT so that MySQL automatically generates a new ID when a record is inserted.

## 5.2 Unique Constraints

Two columns have unique constraints:

- student_code
- email

These constraints prevent multiple student records from sharing the same student code or non-NULL email address.

## 5.3 NOT NULL Constraints

The following fields are required:

- student_code
- full_name
- major
- academic_year

This ensures that essential student information is provided.

## 5.4 Default Status

The status column uses an ENUM type with two permitted values:

- Active
- Inactive

Its default value is Active.

## 5.5 Timestamp Management

Two timestamp columns are used:

created_at

Automatically records the date and time when the student record is created.

updated_at

Automatically records the date and time of the latest modification.

# 6. SQL Database Implementation

The following SQL statement defines the current students table structure:

`sql
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    major VARCHAR(100) NOT NULL,
    academic_year TINYINT NOT NULL,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
);
`

# 7. Database Design Decisions

## 7.1 Why MySQL?

MySQL was selected because it is a relational database management system suitable for structured application data.

It supports SQL queries, constraints, indexing, and reliable data storage.

## 7.2 Why PDO?

PDO provides a consistent interface for database communication in PHP.

It supports prepared statements, which help protect database operations involving user input.

## 7.3 Why AUTO_INCREMENT?

AUTO_INCREMENT automatically generates unique numeric identifiers for student records.

This avoids the need to manually assign internal database IDs.

## 7.4 Why VARCHAR for Phone Numbers?

Phone numbers are stored using VARCHAR rather than an integer type because:

- Phone numbers are identifiers, not quantities.
- They may contain leading zeros.
- They may include a country code or symbols such as `+`.

## 7.5 Why ENUM for Student Status?

ENUM restricts the status value to the predefined options `Active` and `Inactive`.

This helps maintain consistency in student status values.

# 8. Database Operations

The database supports the following main operations:

| Operation | SQL Command | Purpose |
|---|---|---|
| Create | INSERT | Add a new student |
| Read | SELECT | Retrieve student records |
| Update | UPDATE | Modify student information |
| Delete | DELETE | Remove a student record |
| Search | SELECT with WHERE | Find students by name or code |

# 9. Database Security and Data Integrity

The application uses several practices to improve database security and consistency:

1. PDO prepared statements for parameterized database operations.
2. Unique constraints to prevent duplicate student codes and email addresses.
3. NOT NULL constraints for required student information.
4. Output escaping when displaying database values.
5. Local database credentials excluded from Git tracking.

Database constraints complement application-level validation; both should be maintained.

# 10. Current Database Limitations and Future Improvements

The current database structure is intentionally simple and contains one main table.

Possible future improvements include:

1. Adding a separate majors table.
2. Adding user accounts and authentication.
3. Adding role-based access control.
4. Adding student attendance records.
5. Adding academic course management.
6. Adding indexes if database size and query performance require them.

These improvements are proposals and are not part of the current implementation.

# 11. Conclusion

The StudentHub database provides the essential structure required for managing student records.

The `students` table stores student identification, contact details, academic information, status, and timestamps.

The use of primary keys, unique constraints, and PDO prepared statements contributes to data consistency and safer database interaction.

---

Document: Database Design Documentation  
Version: 1.0  
Status: Completed – Based on the current database schema

