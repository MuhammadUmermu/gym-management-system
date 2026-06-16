<?php
include_once(__DIR__ . '/includes/header.php');

$plans_count = 0;
$plans_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM membership_plans WHERE status = 'Active'");
if ($plans_query) {
    $plans_data = mysqli_fetch_assoc($plans_query);
    $plans_count = $plans_data['total'] ?? 0;
}
?>

<div class="container my-5 py-5">
    <div class="row align-items-center justify-content-center text-center py-4">
        <div class="col-lg-10 col-xl-8">
            <span class="badge bg-dark border border-warning text-warning px-3 py-2 uppercase mb-4 tracking-wider fw-bold">
                EVOLVE YOUR PHYSICAL CAPABILITIES
            </span>
            <h1 class="display-3 fw-black text-white mb-4 tracking-wider">
                WELCOME TO THE <br><span class="text-warning">IRON MAN GYM</span>
            </h1>
            <p class="lead text-muted mb-5 mx-auto max-w-md" style="max-width: 650px;">
                A state-of-the-art administrative management infrastructure engineered for tracking personal performance goals, premium member status data, and tier subscriptions.
            </p>
            
            <div class="d-sm-flex justify-content-center gap-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_role'] === 'Admin'): ?>
                        <a href="/gym_management/admin/dashboard.php" class="btn btn-info btn-lg px-5 py-3 fw-bold tracking-wider text-dark mb-3 mb-sm-0">
                            ENTER CONTROL PANEL
                        </a>
                    <?php else: ?>
                        <a href="/gym_management/member/dashboard.php" class="btn btn-warning btn-lg px-5 py-3 fw-bold tracking-wider text-dark mb-3 mb-sm-0">
                            GO TO WORKSPACE HUB
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="/gym_management/register.php" class="btn btn-warning btn-lg px-5 py-3 fw-bold tracking-wider text-dark mb-3 mb-sm-0">
                        GET STARTED NOW
                    </a>
                    <a href="/gym_management/plans.php" class="btn btn-outline-light btn-lg px-5 py-3 tracking-wider mb-3 mb-sm-0">
                        VIEW ACTIVE PLANS (<?php echo $plans_count > 0 ? $plans_count : '3'; ?>)
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-5 pt-4">
        <div class="col-md-4">
            <div class="card-custom p-4 h-100">
                <div class="fs-1 text-warning mb-3">⚡</div>
                <h4 class="text-white fw-bold mb-2">High Performance</h4>
                <p class="text-muted m-0 small">Access advanced biomechanical workout machinery and elite coaching methodologies engineered for dynamic hypertrophic responses.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-custom p-4 h-100">
                <div class="fs-1 text-info mb-3">📊</div>
                <h4 class="text-white fw-bold mb-2">Metric Analytics</h4>
                <p class="text-muted m-0 small">Track attendance logs and subscription renewal schedules seamlessly through your personal dashboard system.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-custom p-4 h-100">
                <div class="fs-1 text-danger mb-3">🛡️</div>
                <h4 class="text-white fw-bold mb-2">Secure Workspace</h4>
                <p class="text-muted m-0 small">Cryptographically isolated validation sessions to keep personal medical indicators and dynamic financial records encrypted.</p>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__ . '/includes/footer.php'); ?>