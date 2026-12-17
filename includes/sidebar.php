<aside class="sidebar">

    <div class="sidebar-heading">
        MAIN MENU
    </div>

    <nav>
        <a href="<?= e(($basePath ?? '') . 'index.php') ?>"
        class="<?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">
            <span>▦</span> Dashboard
        </a>

        <a href="<?= e(($basePath ?? '') . 'students/index.php') ?>"
        class="<?= ($currentPage ?? '') === 'students' ? 'active' : '' ?>">
            <span>♙</span> Students
        </a>
    </nav>

    <div class="sidebar-footer">
        StudentHub v1.0
    </div>

</aside>