<?php
/**
 * Admin Sidebar — Included in all admin pages
 * Uses $admin_page variable for active state highlighting
 */
?>
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <a href="../index.php" class="sidebar-logo">
            <img src="<?php echo IMAGES_URL; ?>/logo-placeholder.svg" alt="" class="sidebar-logo-img">
            <div class="sidebar-logo-text">
                <span class="sidebar-logo-name"><?php echo SITE_NAME; ?></span>
                <span class="sidebar-logo-role">አስተዳደር</span>
            </div>
        </a>
        <button class="sidebar-close" id="sidebarClose"><i data-lucide="x"></i></button>
    </div>

    <nav class="sidebar-nav">
        <!-- Dashboard -->
        <a href="index.php" class="sidebar-link <?php echo ($admin_page ?? '') === 'dashboard' ? 'active' : ''; ?>">
            <i data-lucide="layout-dashboard"></i> <span>ዳሽቦርድ</span>
        </a>

        <!-- Courses Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">ኮርሶች</div>
            <a href="courses.php" class="sidebar-link <?php echo ($admin_page ?? '') === 'courses' ? 'active' : ''; ?>">
                <i data-lucide="book-open"></i> <span>ሁሉም ኮርሶች</span>
            </a>
            <a href="course-form.php" class="sidebar-link <?php echo ($admin_page ?? '') === 'course-form' ? 'active' : ''; ?>">
                <i data-lucide="plus-circle"></i> <span>አዲስ ኮርስ ጨምር</span>
            </a>
        </div>

        <!-- News Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">ዜና</div>
            <a href="news.php" class="sidebar-link <?php echo ($admin_page ?? '') === 'news' ? 'active' : ''; ?>">
                <i data-lucide="newspaper"></i> <span>ሁሉም ዜናዎች</span>
            </a>
            <a href="news-form.php" class="sidebar-link <?php echo ($admin_page ?? '') === 'news-form' ? 'active' : ''; ?>">
                <i data-lucide="plus-circle"></i> <span>አዲስ ዜና ጨምር</span>
            </a>
        </div>

        <!-- Families Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">ቤተሰቦች</div>
            <a href="families.php" class="sidebar-link <?php echo ($admin_page ?? '') === 'families' ? 'active' : ''; ?>">
                <i data-lucide="git-branch"></i> <span>አያቶችና ቤተሰቦች</span>
            </a>
        </div>

        <!-- Users Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">ተጠቃሚዎች</div>
            <a href="students.php" class="sidebar-link <?php echo ($admin_page ?? '') === 'students' ? 'active' : ''; ?>">
                <i data-lucide="users"></i> <span>ተማሪዎች</span>
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="avatar avatar-sm"><?php echo mb_substr(getCurrentUser()['name'] ?? 'A', 0, 1); ?></div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name"><?php echo getCurrentUser()['name'] ?? 'አስተዳዳሪ'; ?></div>
                <div class="sidebar-user-role">አስተዳዳሪ</div>
            </div>
        </div>
        <a href="../pages/login.php?logout=1" class="sidebar-link sidebar-logout">
            <i data-lucide="log-out"></i> <span>ውጣ</span>
        </a>
    </div>
</aside>
