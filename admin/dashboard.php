<?php
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    header("Location: /gym_management/login.php");
    exit();
}

$total_members = 0; $pending_requests = 0; $active_plans = 0; $total_revenue = 0;

$m_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'Member' AND status = 'Active'");
if ($m_query) { $total_members = mysqli_fetch_assoc($m_query)['total'] ?? 0; }

$r_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE status = 'Pending'");
if ($r_query) { $pending_requests = mysqli_fetch_assoc($r_query)['total'] ?? 0; }

$p_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM membership_plans WHERE status = 'Active'");
if ($p_query) { $active_plans = mysqli_fetch_assoc($p_query)['total'] ?? 0; }

$rev_query = mysqli_query($conn, "SELECT SUM(amount) as total FROM payments");
if ($rev_query) { $total_revenue = mysqli_fetch_assoc($rev_query)['total'] ?? 0; }
?>

<div class="container-fluid my-4 px-4">
    <div class="row g-4">
        <div class="col-lg-3 col-md-4">
            <?php include_once(__DIR__ . '/../includes/admin_sidebar.php'); ?>
        </div>
        
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary">
                <div>
                    <h2 class="fw-bold text-white m-0">SYSTEM METRICS OVERVIEW</h2>
                    <small class="text-info tracking-wider fw-bold">ADMIN CORE INFRASTRUCTURE MATRIX</small>
                </div>
                <span class="badge bg-dark border border-info text-info px-3 py-2 font-monospace">
                    SECURE ENGINE ACTIVE
                </span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="card-custom p-3 border-start border-4 border-info">
                        <small class="text-muted d-block fw-bold uppercase" style="font-size:0.65rem;">ACTIVE SUBSCRIPTIONS</small>
                        <h2 class="fw-black text-white m-0 font-monospace mt-1"><?php echo $total_members; ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card-custom p-3 border-start border-4 border-warning">
                        <small class="text-muted d-block fw-bold uppercase" style="font-size:0.65rem;">PENDING REQUESTS</small>
                        <h2 class="fw-black text-warning m-0 font-monospace mt-1"><?php echo $pending_requests; ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card-custom p-3 border-start border-4 border-primary">
                        <small class="text-muted d-block fw-bold uppercase" style="font-size:0.65rem;">CONFIGURED PLANS</small>
                        <h2 class="fw-black text-white m-0 font-monospace mt-1"><?php echo $active_plans; ?></h2>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card-custom p-3 border-start border-4 border-success">
                        <small class="text-muted d-block fw-bold uppercase" style="font-size:0.65rem;">TOTAL REVENUE RECORDED</small>
                        <h2 class="fw-black text-success m-0 font-monospace mt-1">Rs. <?php echo number_format($total_revenue); ?></h2>
                    </div>
                </div>
            </div>

            <div class="card-custom p-4">
                <h5 class="text-white fw-bold mb-3">⚡ REAL-TIME SYSTEM ACTIVITY PROFILE</h5>
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Members</th>
                                <th>Email</th>
                                <th>Onboarding Date</th>
                                <th>Account Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent_users = mysqli_query($conn, "SELECT * FROM users WHERE role = 'Member' ORDER BY id DESC LIMIT 5");
                            if (mysqli_num_rows($recent_users) > 0):
                                while ($row = mysqli_fetch_assoc($recent_users)):
                            ?>
                                <tr>
                                    <td class="fw-bold text-white"><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td class="small font-monospace"><?php echo $row['created_at']; ?></td>
                                    <td>
                                        <span class="badge bg-dark border font-monospace px-2 py-1 <?php 
                                            echo ($row['status'] === 'Active') ? 'border-success text-success' : (($row['status'] === 'Pending') ? 'border-warning text-warning' : 'border-danger text-danger'); 
                                        ?>">
                                            <?php echo strtoupper($row['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="member_view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info font-monospace py-0 px-2" style="font-size:0.75rem;">AUDIT</a>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No operative records returned within current sequence tracking.</td>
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