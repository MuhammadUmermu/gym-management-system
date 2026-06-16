<?php
/**
 * Iron Temple Gym - Personal Member Self-Service Dashboard Navigation Sidebar
 */
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="list-group shadow-sm border-0 small member-sidebar-nav-container">
    <div class="p-3 bg-dark text-uppercase fw-bold tracking-wider text-warning border-bottom border-secondary" style="font-size: 0.72rem; background-color: #0b0c0e !important;">
        🛡️ Welcome Back!
    </div>
    
    <a href="/gym_management/member/dashboard.php" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 px-3 <?php echo ($current_page == 'dashboard.php') ? 'active-gold-panel' : ''; ?>">
        Overview Statistics
    </a>
    <a href="/gym_management/member/membership.php" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 px-3 <?php echo ($current_page == 'membership.php') ? 'active-gold-panel' : ''; ?>">
        My Active Subscription Contract
    </a>
    <a href="/gym_management/member/attendance.php" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 px-3 <?php echo ($current_page == 'attendance.php') ? 'active-gold-panel' : ''; ?>">
        My Check-In History
    </a>
    <a href="/gym_management/member/profile.php" class="list-group-item list-group-item-action bg-dark text-light border-secondary py-3 px-3 <?php echo ($current_page == 'profile.php') ? 'active-gold-panel' : ''; ?>">
        Manage Security Profile
    </a>
</div>