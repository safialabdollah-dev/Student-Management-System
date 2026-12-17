<?php

require_once "../config/database.php";
require_once "../includes/functions.php";

$pageTitle = "Edit Student | StudentHub";
$currentPage = "students";
$basePath = "../";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: index.php");
    exit;
}

$errors = [];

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
        $errors[] = "Invalid email address.";
    }

    if (
        !ctype_digit($academic_year) ||
        (int)$academic_year < 1 ||
        (int)$academic_year > 8
    ) {
        $errors[] = "Academic year must be between 1 and 8.";
    }

    if (!in_array($status, ['Active', 'Inactive'], true)) {
        $errors[] = "Invalid status.";
    }

    if (empty($errors)) {

        try {
            $stmt = $pdo->prepare("
                UPDATE students SET
                    student_code = :student_code,
                    full_name = :full_name,
                    email = :email,
                    phone = :phone,
                    major = :major,
                    academic_year = :academic_year,
                    status = :status
                WHERE id = :id
            ");

            $stmt->execute([
                'student_code' => $student_code,
                'full_name' => $full_name,
                'email' => $email !== '' ? $email : null,
                'phone' => $phone !== '' ? $phone : null,
                'major' => $major,
                'academic_year' => (int)$academic_year,
                'status' => $status,
                'id' => $id
            ]);

            header("Location: index.php?success=updated");
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $errors[] = "Student code or email already exists.";
            } else {
                $errors[] = "Unable to update student.";
            }
        }
    }

    // Keep entered values when validation fails
    $student = array_merge($student, [
        'student_code' => $student_code,
        'full_name' => $full_name,
        'email' => $email,
        'phone' => $phone,
        'major' => $major,
        'academic_year' => $academic_year,
        'status' => $status
    ]);
}

require_once "../includes/header.php";
?>

<div class="main-layout">

    <?php require_once "../includes/sidebar.php"; ?>

    <main class="content">

        <div class="page-heading">
            <h1>Edit Student</h1>
            <p>Update student information.</p>
        </div>

        <section class="table-section">

            <?php if ($errors): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="student-form">

                <div class="form-group">
                    <label>Student Code *</label>
                    <input
                        name="student_code"
                        required
                        value="<?= e($student['student_code']) ?>">
                </div>

                <div class="form-group">
                    <label>Full Name *</label>
                    <input
                        name="full_name"
                        required
                        value="<?= e($student['full_name']) ?>">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        value="<?= e($student['email'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input
                        name="phone"
                        value="<?= e($student['phone'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Major *</label>
                    <input
                        name="major"
                        required
                        value="<?= e($student['major']) ?>">
                </div>

                <div class="form-group">
                    <label>Academic Year *</label>
                    <select name="academic_year" required>
                        <?php for ($i = 1; $i <= 8; $i++): ?>
                            <option
                                value="<?= $i ?>"
                                <?= (string)$student['academic_year'] === (string)$i ? 'selected' : '' ?>>
                                Year <?= $i ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="Active" <?= $student['status'] === 'Active' ? 'selected' : '' ?>>
                            Active
                        </option>

                        <option value="Inactive" <?= $student['status'] === 'Inactive' ? 'selected' : '' ?>>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="primary-btn">
                        Update Student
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

