<?php
/**
 * Iron Temple Gym - Member Personal Attendance Check-In History Ledger
 * File Location: member/attendance.php
 */
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Member') {
    header("Location: /gym_management/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
?>

<div class="container-fluid my-4 px-4">
    <div class="row g-4">
        <div class="col-lg-3 col-md-4">
            <?php include_once(__DIR__ . '/../includes/member_sidebar.php'); ?>
        </div>
        
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary">
                <div>
                    <h2 class="fw-bold text-white m-0">MY CHECK-IN HISTORY</h2>
                    <small class="text-warning tracking-wider fw-bold">PERSONAL FACILITY SCAN TIMELINE LOGS</small>
                </div>
            </div>

            <div class="card-custom p-4">
                <h5 class="text-white fw-bold mb-3">📅 MY LOGGED ENTRY TIMESTAMPS</h5>
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Scan Sequence Event Index</th>
                                <th>Verification Timestamp Mark</th>
                                <th class="text-end">Verification Access Mode</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $personal_logs = mysqli_query($conn, "SELECT * FROM attendance WHERE user_id = $user_id ORDER BY id DESC");
                            if (mysqli_num_rows($personal_logs) > 0):
                                $index = mysqli_num_rows($personal_logs);
                                while ($log = mysqli_fetch_assoc($personal_logs)):
                            ?>
                                <tr>
                                    <td class="font-monospace text-muted small">#LOG-SCAN-<?php echo $index--; ?></td>
                                    <td class="font-monospace text-warning fw-bold"><?php echo $log['check_in_time']; ?></td>
                                    <td class="text-end">
                                        <span class="badge bg-dark border border-success text-success font-monospace" style="font-size:0.65rem; letter-spacing:1px;">
                                            GRANTED ACCESS
                                        </span>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">No validation footprint logs detected within active timeline arrays.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__ . '/../includes/footer.php'); ?>