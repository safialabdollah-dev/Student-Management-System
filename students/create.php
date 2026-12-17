<?php

require_once "../config/database.php";
require_once "../includes/functions.php";

$pageTitle = "Students | StudentHub";
$currentPage = "students";
$basePath = "../";

// Get all students
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT * FROM students
        WHERE full_name LIKE :name
        OR student_code LIKE :code
        ORDER BY created_at DESC
    ");

    $stmt->execute([
        'name' => "%$search%",
        'code' => "%$search%"
    ]);
} else {
    $stmt = $pdo->query("
        SELECT * FROM students
        ORDER BY created_at DESC
    ");
}

$students = $stmt->fetchAll();

require_once "../includes/header.php";
?>

<div class="main-layout">

    <?php require_once "../includes/sidebar.php"; ?>

    <main class="content">

        <div class="page-heading">
            <h1>Students Management</h1>
            <p>Manage all registered students.</p>
        </div>

        <section class="table-section">

            <div class="section-heading">
                <div>
                    <h2>All Students</h2>
                    <p>Total records: <?= count($students) ?></p>
                </div>

                <a href="create.php" class="primary-btn">
                    + Add Student
                </a>
            </div>

            <form method="GET" class="search-form">
                <input
                    type="text"
                    name="search"
                    placeholder="Search by name or student code..."
                    value="<?= e($search) ?>"
                >

                <button type="submit" class="primary-btn">
                    Search
                </button>

                <?php if ($search !== ''): ?>
                    <a href="index.php" class="reset-link">Reset</a>
                <?php endif; ?>
            </form>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Student Code</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Major</th>
                            <th>Year</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($students)): ?>

                        <tr>
                            <td colspan="6" class="empty-message">
                                No students found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?= e($student['student_code']) ?></td>
                                <td><?= e($student['full_name']) ?></td>
                                <td><?= e($student['email'] ?? '-') ?></td>
                                <td><?= e($student['major']) ?></td>
                                <td><?= e($student['academic_year']) ?></td>
                                <td>
                                    <span class="status <?= strtolower(e($student['status'])) ?>">
                                        <?= e($student['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </section>

    </main>

</div>

<?php require_once "../includes/footer.php"; ?>


<?php

require_once "../config/database.php";
require_once "../includes/functions.php";

$pageTitle = "Add Student | StudentHub";
$currentPage = "students";
$basePath = "../";

$errors = [];

$student_code = '';
$full_name = '';
$email = '';
$phone = '';
$major = '';
$academic_year = '';
$status = 'Active';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_code = trim($_POST['student_code'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $major = trim($_POST['major'] ?? '');
    $academic_year = trim($_POST['academic_year'] ?? '');
    $status = $_POST['status'] ?? 'Active';

    if ($student_code === '') {
        $errors[] = "Student code is required.";
    }

    if ($full_name === '') {
        $errors[] = "Full name is required.";
    }

    if ($major === '') {
        $errors[] = "Major is required.";
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (
        !ctype_digit($academic_year) ||
        (int)$academic_year < 1 ||
        (int)$academic_year > 8
    ) {
        $errors[] = "Academic year must be between 1 and 8.";
    }

    if (!in_array($status, ['Active', 'Inactive'], true)) {
        $errors[] = "Invalid student status.";
    }

    if (empty($errors)) {

        try {
            $stmt = $pdo->prepare("
                INSERT INTO students
                (student_code, full_name, email, phone, major, academic_year, status)
                VALUES
                (:student_code, :full_name, :email, :phone, :major, :academic_year, :status)
            ");

            $stmt->execute([
                'student_code' => $student_code,
                'full_name' => $full_name,
                'email' => $email !== '' ? $email : null,
                'phone' => $phone !== '' ? $phone : null,
                'major' => $major,
                'academic_year' => (int)$academic_year,
                'status' => $status
            ]);

            header("Location: index.php?success=created");
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $errors[] = "Student code or email already exists.";
            } else {
                $errors[] = "Unable to save student. Please try again.";
            }
        }
    }
}

require_once "../includes/header.php";
?>

<div class="main-layout">

    <?php require_once "../includes/sidebar.php"; ?>

    <main class="content">

        <div class="page-heading">
            <h1>Add New Student</h1>
            <p>Enter the student's information below.</p>
        </div>

        <section class="table-section">

            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="student-form">

                <div class="form-group">
                    <label>Student Code *</label>
                    <input type="text" name="student_code"
                           value="<?= e($student_code) ?>" required>
                </div>

                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name"
                           value="<?= e($full_name) ?>" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                           value="<?= e($email) ?>">
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone"
                           value="<?= e($phone) ?>">
                </div>
                <div class="form-group">
                    <label>Major *</label>
                    <input type="text" name="major"
                           value="<?= e($major) ?>" required>
                </div>

                <div class="form-group">
                    <label>Academic Year *</label>
                    <select name="academic_year" required>
                        <option value="">Select Year</option>

                        <?php for ($i = 1; $i <= 8; $i++): ?>
                            <option value="<?= $i ?>"
                                <?= (string)$academic_year === (string)$i ? 'selected' : '' ?>>
                                Year <?= $i ?>
                            </option>
                        <?php endfor; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="Active"
                            <?= $status === 'Active' ? 'selected' : '' ?>>
                            Active
                        </option>

                        <option value="Inactive"
                            <?= $status === 'Inactive' ? 'selected' : '' ?>>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="primary-btn">
                        Save Student
                    </button>

                    <a href="index.php" class="cancel-btn">
                        Cancel
                    </a>
                </div>

            </form>

        </section>

    </main>

</div>

<?php require_once "../includes/footer.php"; ?>

