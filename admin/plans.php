<?php
/**
 * Iron Temple Gym - Commercial Membership Access Tiers Management Engine
 * File Location: admin/plans.php
 */
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    header("Location: /gym_management/login.php");
    exit();
}

$system_message = ""; $message_class = "";

// Inject structural subscription variations maps elements seamlessly
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_plan'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['plan_name']));
    $price = (float)$_POST['plan_price'];
    $duration = (int)$_POST['plan_duration'];
    $desc = mysqli_real_escape_string($conn, trim($_POST['plan_desc']));
    
    if(!empty($name) && $price >= 0 && $duration > 0) {
        $insert = mysqli_query($conn, "INSERT INTO membership_plans (name, price, duration_days, description, status, created_at) VALUES ('$name', '$price', '$duration', '$desc', 'Active', NOW())");
        if ($insert) {
            $system_message = "New commercial access tier added cleanly into inventory records structures.";
            $message_class = "success";
        }
    } else {
        $system_message = "Validation Failure: Please ensure input measurements do not conflict with logical system ranges.";
        $message_class = "danger";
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
                    <h2 class="fw-bold text-white m-0">MANAGE MEMBERSHIP TIERS</h2>
                    <small class="text-info tracking-wider fw-bold">COMMERCIAL PLAN CONFIGURATION SYSTEM TOOL</small>
                </div>
            </div>

            <?php if (!empty($system_message)): ?>
                <div class="alert alert-<?php echo $message_class; ?> bg-dark border-<?php echo $message_class; ?> text-light small mb-4 shadow-sm"><?php echo $system_message; ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-xl-4">
                    <div class="card-custom p-4">
                        <h5 class="text-white fw-bold mb-3">⚡ DEPLOY NEW CONFIGURATION PLAN</h5>
                        <form action="plans.php" method="POST" class="needs-validation" novalidate>
                            <div class="mb-2">
                                <label class="form-label text-muted small fw-bold uppercase">Plan Title</label>
                                <input type="text" name="plan_name" class="form-control" placeholder="e.g. Platinum Titan" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label text-muted small fw-bold uppercase">Price Point Index (PKR)</label>
                                <input type="number" name="plan_price" class="form-control" placeholder="e.g. 15000" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label text-muted small fw-bold uppercase">Duration Term Span (Days)</label>
                                <input type="number" name="plan_duration" class="form-control" placeholder="e.g. 90" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold uppercase">Strategic Privileges Specifications Description</label>
                                <textarea name="plan_desc" class="form-control" rows="3" placeholder="Input specifications descriptors lines..."></textarea>
                            </div>
                            <button type="submit" name="create_plan" class="btn btn-info w-100 fw-bold text-dark">INITIALIZE PLAN RECORD</button>
                        </form>
                    </div>
                </div>

                <div class="col-xl-8">
                    <div class="card-custom p-4">
                        <h5 class="text-white fw-bold mb-3">📋 ACTIVE DOCUMENTED SYSTEMS SCHEME ASSETS</h5>
                        <div class="table-responsive">
                            <table class="table table-custom table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Tier Label</th>
                                        <th>Price Mapping</th>
                                        <th>Validity Scope</th>
                                        <th>Operational State</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $all_plans = mysqli_query($conn, "SELECT * FROM membership_plans ORDER BY id DESC");
                                    if (mysqli_num_rows($all_plans) > 0):
                                        while ($p = mysqli_fetch_assoc($all_plans)):
                                    ?>
                                        <tr>
                                            <td class="fw-bold text-white"><?php echo htmlspecialchars($p['name']); ?></td>
                                            <td class="font-monospace text-success fw-bold">Rs. <?php echo number_format($p['price']); ?></td>
                                            <td class="small text-muted fw-bold"><?php echo $p['duration_days']; ?> Operational Days</td>
                                            <td><span class="badge bg-dark border border-success text-success font-monospace"><?php echo strtoupper($p['status']); ?></span></td>
                                        </tr>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">No system plans configurations mapped into live runtime rows layers.</td>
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