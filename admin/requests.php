<?php
/**
 * Iron Temple Gym - Inbound Registrations Request Approval Automation Control
 * File Location: admin/requests.php
 */
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    header("Location: /gym_management/login.php");
    exit();
}

// Process quick queue orchestration modulation triggers directly safely
if (isset($_GET['action']) && isset($_GET['id'])) {
    $req_id = (int)$_GET['id'];
    $req_action = mysqli_real_escape_string($conn, $_GET['action']);
    
    if ($req_action === 'approve') {
        mysqli_query($conn, "UPDATE users SET status = 'Active' WHERE id = $req_id AND role = 'Member'");
    } elseif ($req_action === 'reject') {
        mysqli_query($conn, "DELETE FROM users WHERE id = $req_id AND status = 'Pending'");
    }
    header("Location: requests.php");
    exit();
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
                    <h2 class="fw-bold text-white m-0">INBOUND REGISTRATION PIPELINE</h2>
                    <small class="text-info tracking-wider fw-bold">PENDING REGISTRATION QUEUE ISOLATION STORAGE CONTAINER</small>
                </div>
            </div>

            <div class="card-custom p-4">
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Prospective Name Signature</th>
                                <th>Email Routing Identifier</th>
                                <th>Inbound Queue Insertion Stamp</th>
                                <th class="text-end">Deployment Interlocks Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $pending_stream = mysqli_query($conn, "SELECT * FROM users WHERE status = 'Pending' AND role = 'Member' ORDER BY id ASC");
                            if (mysqli_num_rows($pending_stream) > 0):
                                while ($req = mysqli_fetch_assoc($pending_stream)):
                            ?>
                                <tr>
                                    <td class="fw-bold text-white"><?php echo htmlspecialchars($req['name']); ?></td>
                                    <td class="font-monospace text-muted small"><?php echo htmlspecialchars($req['email']); ?></td>
                                    <td class="small font-monospace text-warning"><?php echo $req['created_at']; ?></td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="requests.php?action=approve&id=<?php echo $req['id']; ?>" class="btn btn-success fw-bold text-dark">GRANT ACCESS</a>
                                            <a href="requests.php?action=reject&id=<?php echo $req['id']; ?>" class="btn btn-outline-danger">PURGE NODE</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Inbound clearance access configuration line buffers are currently empty. No actions required.</td>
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