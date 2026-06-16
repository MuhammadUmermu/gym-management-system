<?php
/**
 * Iron Temple Gym - Global Physical Access Attendance Tracker Engine
 * File Location: admin/attendance.php
 */
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    header("Location: /gym_management/login.php");
    exit();
}

$system_message = ""; $message_class = "danger";

// Process live attendance entry generation log event updates manual overrides
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['log_attendance'])) {
    $member_email = mysqli_real_escape_string($conn, trim($_POST['member_email']));
    
    $check_user = mysqli_query($conn, "SELECT id, status FROM users WHERE email = '$member_email' AND role = 'Member'");
    if (mysqli_num_rows($check_user) === 1) {
        $user_data = mysqli_fetch_assoc($check_user);
        if ($user_data['status'] === 'Active') {
            $user_id = $user_data['id'];
            
            // Avoid scanning duplicate entries within same day constraints tracking parameters
            $check_duplicate = mysqli_query($conn, "SELECT id FROM attendance WHERE user_id = $user_id AND DATE(check_in_time) = CURDATE()");
            if (mysqli_num_rows($check_duplicate) == 0) {
                $insert = mysqli_query($conn, "INSERT INTO attendance (user_id, check_in_time) VALUES ($user_id, NOW())");
                if ($insert) {
                    $system_message = "Access clearance recorded successfully for target member identification token.";
                    $message_class = "success";
                }
            } else {
                $system_message = "Validation Alert: Operational access token footprint already recorded inside current calendar date sequence.";
                $message_class = "warning";
            }
        } else {
            $system_message = "Access Violation Exception: Target user node status parameters are currently restricted from entry.";
        }
    } else {
        $system_message = "Identity Exception: Provided signature email route matches no documented directory record indices.";
    }
}
?>

<div class="container-fluid my-4 px-4">
    <div class="row g-4">
        <div class="col-lg-3 col-md-4">
            <?php include_once(__DIR__ . '/../includes/admin_sidebar.php'); ?>
        </div>
        
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary">
                <div>
                    <h2 class="fw-bold text-white m-0">GLOBAL ACCESS ATTENDANCE</h2>
                    <small class="text-info tracking-wider fw-bold">FACILITY SCAN REAL-TIME INTERFACE MATRIX</small>
                </div>
            </div>

            <?php if (!empty($system_message)): ?>
                <div class="alert alert-<?php echo $message_class; ?> bg-dark border-<?php echo $message_class; ?> text-light small shadow-sm mb-4"><?php echo $system_message; ?></div>
            <?php endif; ?>

            <div class="row g-4 mb-4">
                <div class="col-xl-5">
                    <div class="card-custom p-4">
                        <h5 class="text-white fw-bold mb-3">⚡ MANUAL KEYPAD OVERRIDE ENTRY</h5>
                        <form action="attendance.php" method="POST" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold uppercase">Member Email Key Signature</label>
                                <input type="email" name="member_email" class="form-control" placeholder="name@domain.com" required>
                            </div>
                            <button type="submit" name="log_attendance" class="btn btn-info w-100 fw-bold text-dark">EXECUTE CHECK-IN EVENT</button>
                        </form>
                    </div>
                </div>
                
                <div class="col-xl-7">
                    <div class="card-custom p-4">
                        <h5 class="text-white fw-bold mb-3">📅 RECENT CALENDAR ACCESS FOOTPRINTS</h5>
                        <div class="table-responsive">
                            <table class="table table-custom table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Name Identifier</th>
                                        <th>Verification Scan Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $logs = mysqli_query($conn, "SELECT attendance.*, users.name FROM attendance JOIN users ON attendance.user_id = users.id ORDER BY attendance.id DESC LIMIT 5");
                                    if (mysqli_num_rows($logs) > 0):
                                        while ($log = mysqli_fetch_assoc($logs)):
                                    ?>
                                        <tr>
                                            <td class="fw-bold text-white"><?php echo htmlspecialchars($log['name']); ?></td>
                                            <td class="font-monospace small text-info"><?php echo $log['check_in_time']; ?></td>
                                        </tr>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-4">No validation track events mapped inside active runtime ledger frames.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__ . '/../includes/footer.php'); ?>