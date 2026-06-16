<?php
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Member') {
    header("Location: /gym_management/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$status_query = mysqli_query($conn, "SELECT status FROM users WHERE id = $user_id");
$user_status = mysqli_fetch_assoc($status_query)['status'] ?? 'Pending';

$attendance_count = 0;
$att_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance WHERE user_id = $user_id");
if ($att_query) {
    $attendance_count = mysqli_fetch_assoc($att_query)['total'] ?? 0;
}

$days_left = 0;
$sub_query = mysqli_query($conn, "SELECT end_date FROM memberships WHERE user_id = $user_id ORDER BY id DESC LIMIT 1");
if ($sub_query && mysqli_num_rows($sub_query) > 0) {
    $end_date_str = mysqli_fetch_assoc($sub_query)['end_date'];
    $end_timestamp = strtotime($end_date_str);
    $current_timestamp = time();
    if ($end_timestamp > $current_timestamp) {
        $days_left = ceil(($end_timestamp - $current_timestamp) / (60 * 60 * 24));
    }
}
?>

<div class="container-fluid my-4 px-4">
    <div class="row g-4">
        <div class="col-lg-3 col-md-4">
            <?php include_once(__DIR__ . '/../includes/member_sidebar.php'); ?>
        </div>
        
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary">
                <div>
                    <h2 class="fw-bold text-white m-0">WORKSPACE OVERVIEW</h2>
                    <small class="text-warning tracking-wider fw-bold">OPERATIVE PERSONAL METRICS MODULE</small>
                </div>
                <span class="badge bg-dark border <?php echo ($user_status === 'Active') ? 'border-success text-success' : 'border-warning text-warning'; ?> px-3 py-2 font-monospace">
                    ACCOUNT CLEARANCE: <?php echo strtoupper($user_status); ?>
                </span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 text-start">
                    <div class="card-custom p-4 border-start border-4 border-warning h-100">
                        <small class="text-muted d-block fw-bold uppercase tracking-wider" style="font-size:0.68rem;">CONTRACT TERM METRICS</small>
                        <h2 class="fw-black text-white m-0 font-monospace mt-1"><?php echo $days_left; ?> <span class="fs-5 fw-normal text-muted">Days Active</span></h2>
                    </div>
                </div>
                <div class="col-sm-6 text-start">
                    <div class="card-custom p-4 border-start border-4 border-light h-100">
                        <small class="text-muted d-block fw-bold uppercase tracking-wider" style="font-size:0.68rem;">LOGGED ACCESS CHECK-INS</small>
                        <h2 class="fw-black text-white m-0 font-monospace mt-1"><?php echo $attendance_count; ?> <span class="fs-5 fw-normal text-muted">Scans Total</span></h2>
                    </div>
                </div>
            </div>

            <div class="card-custom p-4">
                <h5 class="text-white fw-bold mb-3">⚡ REAL-TIME DISPATCH NOTIFICATIONS</h5>
                <?php if ($user_status === 'Active' && $days_left === 0): ?>
                    <div class="alert alert-warning bg-dark border-warning text-light m-0 small" role="alert">
                        <strong>Contract Notification:</strong> Your cryptographic subscription metrics display zero active cycles remaining. Please browse active infrastructure access configurations to request a renewal.
                    </div>
                <?php elseif ($user_status === 'Pending'): ?>
                    <div class="alert alert-info bg-dark border-info text-light m-0 small" role="alert">
                        <strong>Security Provisioning:</strong> Your authorization parameters are currently idling inside the verification queue awaiting administrative network clearance.
                    </div>
                <?php else: ?>
                    <div class="alert alert-success bg-dark border-success text-light m-0 small" role="alert">
                        <strong>System Normal:</strong> Authenticated token stream stable. Your access key footprint matches valid entry criteria for all biomechanical workspace floors.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__ . '/../includes/footer.php'); ?>