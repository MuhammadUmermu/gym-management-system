<?php
/**
 * Iron Temple Gym - Subscription Contracts Ledger Core Database Stream
 * File Location: admin/memberships.php
 */
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    header("Location: /gym_management/login.php");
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
                    <h2 class="fw-bold text-white m-0">SUBSCRIPTION CONTRACTS LEDGER</h2>
                    <small class="text-info tracking-wider fw-bold">ACTIVE VALUE SUBSCRIPTION TERMS MONITOR FRAMEWORK</small>
                </div>
            </div>

            <div class="card-custom p-4">
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Operative Node</th>
                                <th>Selected Plan Tier</th>
                                <th>Activation Date</th>
                                <th>Expiration Date</th>
                                <th class="text-end">Status Token</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $contracts = mysqli_query($conn, "SELECT memberships.*, users.name as user_name, membership_plans.name as plan_name FROM memberships JOIN users ON memberships.user_id = users.id JOIN membership_plans ON memberships.plan_id = membership_plans.id ORDER BY memberships.id DESC");
                            if (mysqli_num_rows($contracts) > 0):
                                while ($c = mysqli_fetch_assoc($contracts)):
                                    $is_expired = (strtotime($c['end_date']) < time());
                            ?>
                                <tr>
                                    <td class="fw-bold text-white"><?php echo htmlspecialchars($c['user_name']); ?></td>
                                    <td><span class="badge bg-secondary text-light"><?php echo htmlspecialchars($c['plan_name']); ?></span></td>
                                    <td class="small font-monospace"><?php echo $c['start_date']; ?></td>
                                    <td class="small font-monospace <?php echo $is_expired ? 'text-danger' : 'text-success'; ?>"><?php echo $c['end_date']; ?></td>
                                    <td class="text-end">
                                        <span class="badge bg-dark border <?php echo $is_expired ? 'border-danger text-danger' : 'border-success text-success'; ?> font-monospace">
                                            <?php echo $is_expired ? 'EXPIRED' : 'ACTIVE'; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No documented contract tracks serialization detected within standard matrix maps.</td>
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