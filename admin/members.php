<?php
/**
 * Iron Temple Gym - Members Directory Index Master Ledger
 * File Location: admin/members.php
 */
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    header("Location: /gym_management/login.php");
    exit();
}

// Process direct status modulation logic updates instantly
if (isset($_GET['action']) && isset($_GET['id'])) {
    $target_id = (int)$_GET['id'];
    $target_action = mysqli_real_escape_string($conn, $_GET['action']);
    
    if ($target_action === 'activate') {
        mysqli_query($conn, "UPDATE users SET status = 'Active' WHERE id = $target_id AND role = 'Member'");
    } elseif ($target_action === 'suspend') {
        mysqli_query($conn, "UPDATE users SET status = 'Suspended' WHERE id = $target_id AND role = 'Member'");
    }
    header("Location: members.php");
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
                    <h2 class="fw-bold text-white m-0">MEMBERS DIRECTORY INDEX</h2>
                    <small class="text-info tracking-wider fw-bold">GLOBAL ACCESS ROSTER CONTROL LEDGER</small>
                </div>
            </div>

            <div class="card-custom p-4">
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Name Identifier</th>
                                <th>Contact Email</th>
                                <th>Registration Status</th>
                                <th class="text-end">Command Controls</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $members_list = mysqli_query($conn, "SELECT * FROM users WHERE role = 'Member' ORDER BY name ASC");
                            if (mysqli_num_rows($members_list) > 0):
                                while ($member = mysqli_fetch_assoc($members_list)):
                            ?>
                                <tr>
                                    <td class="fw-bold text-white"><?php echo htmlspecialchars($member['name']); ?></td>
                                    <td class="font-monospace text-muted small"><?php echo htmlspecialchars($member['email']); ?></td>
                                    <td>
                                        <span class="badge bg-dark border <?php 
                                            echo ($member['status'] === 'Active') ? 'border-success text-success' : (($member['status'] === 'Pending') ? 'border-warning text-warning' : 'border-danger text-danger'); 
                                        ?> font-monospace">
                                            <?php echo $member['status']; ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="member_view.php?id=<?php echo $member['id']; ?>" class="btn btn-outline-info">View Log</a>
                                            <?php if ($member['status'] !== 'Active'): ?>
                                                <a href="members.php?action=activate&id=<?php echo $member['id']; ?>" class="btn btn-outline-success">Approve</a>
                                            <?php endif; ?>
                                            <?php if ($member['status'] === 'Active'): ?>
                                                <a href="members.php?action=suspend&id=<?php echo $member['id']; ?>" class="btn btn-outline-danger">Suspend</a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No active or pending gym directory members detected.</td>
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