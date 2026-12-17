<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle ?? 'StudentHub') ?></title>

    <link rel="stylesheet"
        href="<?= e(($basePath ?? '') . 'assets/css/style.css') ?>">
</head>
<body>

<div class="app-container">

    <header class="topbar">
        <div class="brand">
            <span class="brand-icon">S</span>
            <span>StudentHub</span>
        </div>

        <div class="topbar-info">
            <span>Student Management System</span>
        </div>
    </header>

