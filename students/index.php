<?php

require_once "../config/database.php";
require_once "../includes/functions.php";

$pageTitle = "Students";
$currentPage = "students";
$basePath = "../";

// Search
$search = trim($_GET['search'] ?? '');

// Success messages
$successMessages = [
    'created' => 'Student added successfully!',
    'updated' => 'Student updated successfully!',
    'deleted' => 'Student deleted successfully!'
];

$success = $_GET['success'] ?? '';
$successMessage = $successMessages[$success] ?? null;

// Search query
if ($search !== '') {

    $stmt = $pdo->prepare("
        SELECT *
        FROM students
        WHERE full_name LIKE ?
           OR student_code LIKE ?
        ORDER BY created_at DESC
    ");

    $keyword = "%{$search}%";
    $stmt->execute([$keyword, $keyword]);

} else {

    $stmt = $pdo->query("
        SELECT *
        FROM students
        ORDER BY created_at DESC
    ");
}

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once "../includes/header.php";
require_once "../includes/sidebar.php";

?>

<main class="main-content">

    <div class="page-header">
        <h1>Students</h1>
        <p>Manage all registered students.</p>
    </div>

    <?php if ($successMessage): ?>
        <div class="success-message">
            <?= e($successMessage) ?>
        </div>
    <?php endif; ?>

    <!-- Search and Add Student -->
    <div class="table-actions">

        <form method="GET" action="index.php">

            <input
                type="text"
                name="search"
                placeholder="Search by name or student code..."
                value="<?= e($search) ?>"
            >

            <button type="submit">Search</button>

        </form>

        <a href="create.php" class="btn-primary">
            + Add Student
        </a>

    </div>

    <!-- Students Table -->
    <div class="table-container">

        <table>

            <thead>
                <tr>
                    <th>Student Code</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Major</th>
                    <th>Academic Year</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($students) > 0): ?>

                    <?php foreach ($students as $student): ?>

                        <tr>

                            <td>
                                <?= e($student['student_code']) ?>
                            </td>

                            <td>
                                <?= e($student['full_name']) ?>
                            </td>

                            <td>
                                <?= e($student['email']) ?>
                            </td>

                            <td>
                                <?= e($student['phone']) ?>
                            </td>

                            <td>
                                <?= e($student['major']) ?>
                            </td>

                            <td>
                                <?= e($student['academic_year']) ?>
                            </td>

                            <td>
                                <?= e($student['status']) ?>
                            </td>

                            <!-- Edit and Delete -->
                            <td class="actions-cell">

                                <a
                                    class="edit-btn"
                                    href="edit.php?id=<?= (int)$student['id'] ?>"
                                >
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="delete.php"
                                    onsubmit="return confirm('Are you sure you want to delete this student?');"
                                >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$student['id'] ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e(csrf_token()) ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="delete-btn"
                                    >
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" style="text-align: center;">
                            No students found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

<?php require_once "../includes/footer.php"; ?>

