<?php
/**
 * Iron Temple Gym - Administrative System Control Navigation Sidebar
 */
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="list-group shadow-sm border-0 small admin-sidebar-nav-container">
    <div class="p-3 bg-dark text-uppercase fw-bold tracking-wider text-info border-bottom border-secondary" style="font-size: 0.72rem; background-color: #0b0c0e !important;">
        ⚡ Admin Dashboard
    </div>
    
    <a href="/gym_management/admin/dashboard.php" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 px-3 <?php echo ($current_page == 'dashboard.php') ? 'active-neon-panel' : ''; ?>">
        System Metrics Overview
    </a>
    <a href="/gym_management/admin/members.php" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 px-3 <?php echo ($current_page == 'members.php') ? 'active-neon-panel' : ''; ?>">
        Members Directory Index
    </a>
    <a href="/gym_management/admin/plans.php" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 px-3 <?php echo ($current_page == 'plans.php') ? 'active-neon-panel' : ''; ?>">
        Manage Membership Tiers
    </a>
    <a href="/gym_management/admin/requests.php" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 px-3 <?php echo ($current_page == 'requests.php') ? 'active-neon-panel' : ''; ?>">
        Inbound Registration Pipeline
    </a>
    <a href="/gym_management/admin/payments.php" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 px-3 <?php echo ($current_page == 'payments.php') ? 'active-neon-panel' : ''; ?>">
        Audit Billings & Revenue
    </a>
    <a href="/gym_management/admin/attendance.php" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 px-3 <?php echo ($current_page == 'attendance.php') ? 'active-neon-panel' : ''; ?>">
        Global Access Attendance
    </a>
    <a href="/gym_management/admin/messages.php" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 px-3 <?php echo ($current_page == 'messages.php') ? 'active-neon-panel' : ''; ?>">
        Contact Form Inquiries
    </a>
    <a href="/gym_management/admin/settings.php" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 px-3 <?php echo ($current_page == 'settings.php') ? 'active-neon-panel' : ''; ?>">
        Global Settings Config
    </a>
</div>