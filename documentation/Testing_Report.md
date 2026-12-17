<!--حالات الاختبار و النتائج و المشاكل-->

<!--
Purpose:
This document records the testing process of StudentHub.
It includes test cases, input data, expected results,
actual results, pass/fail status, discovered issues, and fixes.
-->

# StudentHub – Testing Report

## 1. Introduction

This document describes the testing activities performed during the development of the StudentHub Student Management System.

The purpose of testing is to verify that the implemented features work correctly, identify potential problems, and ensure that the application interacts properly with the MySQL database.

Only tests that were actually performed and confirmed are marked as passed.

## 2. Testing Environment

| Component | Technology |
|---|---|
| Operating System | Windows |
| Code Editor | Visual Studio Code |
| Local Server | XAMPP |
| Backend Language | PHP |
| Database | MySQL |
| Database Access | PDO |
| Browser | Web Browser |

## 3. Testing Methodology

The project was tested manually during development.

The testing process included:

- Database connection verification.
- Dashboard functionality checks.
- Student listing verification.
- Student registration testing.
- CRUD operation checks.
- Basic input validation checks.

## 4. Test Cases

### TC-01: Database Connection

Objective: Verify that PHP can connect to the MySQL database.

Procedure:
1. Configure the PDO connection.
2. Open the database connection test page.
3. Check the displayed result.

Expected Result: A successful database connection message.

Actual Result: Database Connected Successfully!

Status: PASS

---

### TC-02: Dashboard Display

Objective: Verify that the dashboard displays student statistics and recent records.

Procedure:
1. Open the dashboard.
2. Check the student statistics.
3. Check the recent students section.

Expected Result: The dashboard displays the available student information.

Actual Result: The dashboard was implemented and reported working during development.

Status: PASS – Reported Working

---

### TC-03: Student Listing

Objective: Verify that registered students appear in the student table.

Procedure:
1. Open the Students page.
2. Review the displayed student records.

Expected Result: Student records are retrieved from the database and displayed correctly.

Actual Result: The listing page was implemented and reported working.

Status: PASS – Reported Working

---

### TC-04: Add Student

Objective: Verify that a new student can be registered.

Procedure:
1. Open the Add Student page.
2. Enter the required student information.
3. Submit the form.
4. Check the result in the application.

Expected Result: The student is inserted into the database and the application displays a success result.

Actual Result: A sample student was successfully added and the success result was displayed.

Status: PASS

---

### TC-05: Edit Student

Objective: Verify that existing student information can be updated.

Procedure:
1. Open the Students page.
2. Select Edit for a student.
3. Modify the information.
4. Submit the changes.

Expected Result: The selected student's information is updated in the database.

Actual Result: The edit functionality was implemented and included in the previously confirmed working application updates.

Status: PASS – Reported Working

---

### TC-06: Delete Student

Objective: Verify that a student record can be deleted.

Procedure:
1. Open the Students page.
2. Select Delete for a student.
3. Review the confirmation dialog.
4. Confirm the deletion.

Expected Result: The selected student is removed from the database.

Actual Result: The deletion functionality was implemented using POST requests and CSRF token verification. A separate successful deletion test has not yet been documented.

Status: IMPLEMENTED – TEST PENDING

---

### TC-07: Student Search

Objective: Verify that users can search for students.

Procedure:
1. Open the Students page.
2. Enter a student's full name or student code.
3. Submit the search.

Expected Result: Matching student records are displayed.

Actual Result: The search functionality was implemented. A separate test result has not yet been documented.

Status: IMPLEMENTED – TEST PENDING

---

## 5. Security Testing Checklist

| Test | Expected Behavior | Status |
|---|---|---|
| PDO Prepared Statements | Protect database queries from SQL injection | Implemented |
| Output Escaping | Escape HTML output | Implemented |
| CSRF Token Generation | Generate a session token | Implemented |
| CSRF Token Verification | Reject invalid or missing tokens | Implemented – Verification Test Pending |
| Unique Student Code | Prevent duplicate student codes | Implemented |
| Unique Email | Prevent duplicate email addresses | Implemented |
| POST Deletion | Prevent deletion through a GET request | Implemented |

Note: Implementation of a security mechanism does not automatically mean that every security test has been performed.

## 6. Known Testing Limitations

The following tests should be performed before considering the application fully tested:

- Attempt to register a student with an existing student code.
- Attempt to register a student with an existing email address.
- Submit forms with missing required fields.
- Search using existing and non-existing student information.
- Edit a student using an invalid ID.
- Delete a student and verify that the record is removed.
- Submit an invalid CSRF token.
- Test the application on different screen sizes.

## 7. Future Testing Improvements

Future testing activities may include:

- Automated PHP tests.
- Database integration tests.
- Security testing.
- Browser compatibility testing.
- Responsive layout testing.
- Performance testing with larger datasets.

## 8. Conclusion

The testing activities confirmed that the database connection works and that student registration was successfully tested.

The main application features have been implemented, while some individual functional and security test cases still require additional verification.

Testing will continue as new features are added and existing functionality is improved.

Document Status: Initial testing report – In Progress.

