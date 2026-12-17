<?php

require_once "config/database.php";
require_once "includes/functions.php";

$pageTitle = "Dashboard | StudentHub";
$currentPage = "dashboard";

// Total students
$totalStudents = $pdo->query(
    "SELECT COUNT(*) FROM students"
)->fetchColumn();

// Active students
$activeStudents = $pdo->query(
    "SELECT COUNT(*) FROM students WHERE status = 'Active'"
)->fetchColumn();

// Inactive students
$inactiveStudents = $pdo->query(
    "SELECT COUNT(*) FROM students WHERE status = 'Inactive'"
)->fetchColumn();

// Latest students
$latestStudents = $pdo->query(
    "SELECT * FROM students ORDER BY created_at DESC LIMIT 5"
)->fetchAll();

require_once "includes/header.php";
?>

<div class="main-layout">

    <?php require_once "includes/sidebar.php"; ?>

    <main class="content">

        <div class="page-heading">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome to StudentHub Management System.</p>
            </div>
        </div>

        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon blue">♙</div>
                <p>Total Students</p>
                <h2><?= e($totalStudents) ?></h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">✓</div>
                <p>Active Students</p>
                <h2><?= e($activeStudents) ?></h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">◷</div>
                <p>Inactive Students</p>
                <h2><?= e($inactiveStudents) ?></h2>
            </div>

        </section>

        <section class="table-section">

            <div class="section-heading">
                <div>
                    <h2>Recent Students</h2>
                    <p>Latest students registered in the system.</p>
                </div>

                <a href="students/index.php" class="view-all">
                    View All
                </a>
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>Student Code</th>
                            <th>Full Name</th>
                            <th>Major</th>
                            <th>Academic Year</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($latestStudents)): ?>

                        <tr>
                            <td colspan="5" class="empty-message">
                                No students found. Add your first student!
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($latestStudents as $student): ?>

                            <tr>
                                <td><?= e($student['student_code']) ?></td>
                                <td><?= e($student['full_name']) ?></td>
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

<?php require_once "includes/footer.php"; ?>