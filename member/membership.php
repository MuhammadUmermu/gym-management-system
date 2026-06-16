<?php
/**
 * Iron Temple Gym - Member Subscription Ledger Management Console
 * File Location: member/membership.php
 */
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Member') {
    header("Location: /gym_management/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$system_message = ""; $message_class = "danger";

// Process inbound subscription generation request streams securely
if (isset($_GET['action']) && $_GET['action'] === 'request' && isset($_GET['plan_id'])) {
    $plan_id = (int)$_GET['plan_id'];
    
    // Verify target plan integrity array specs exists inside gym_db records
    $plan_check = mysqli_query($conn, "SELECT * FROM membership_plans WHERE id = $plan_id AND status = 'Active'");
    if (mysqli_num_rows($plan_check) === 1) {
        $plan_meta = mysqli_fetch_assoc($plan_check);
        $duration = (int)$plan_meta['duration_days'];
        $price = (float)$plan_meta['price'];
        
        // Wipe redundant tracking references to clean database allocations space
        mysqli_query($conn, "DELETE FROM memberships WHERE user_id = $user_id");
        mysqli_query($conn, "DELETE FROM payments WHERE user_id = $user_id");
        
        // Inject modern live transaction sets sequentially
        $start_date = date('Y-m-d H:i:s');
        $end_date = date('Y-m-d H:i:s', strtotime("+$duration days"));
        
        $insert_sub = mysqli_query($conn, "INSERT INTO memberships (user_id, plan_id, start_date, end_date, created_at) VALUES ($user_id, $plan_id, '$start_date', '$end_date', NOW())");
        if ($insert_sub) {
            mysqli_query($conn, "INSERT INTO payments (user_id, amount, payment_method, payment_date) VALUES ($user_id, $price, 'Digital Wallet Interface', NOW())");
            $system_message = "Subscription allocation protocol initialized successfully! Your access tier metrics are now live.";
            $message_class = "success";
        } else {
            $system_message = "Critical Error: Subscription instantiation layer rejected serialization requests.";
        }
    } else {
        $system_message = "Selection Failure: The requested tier plan template signature matches no active metrics records.";
    }
}

// Extract active contract metadata structure parameters from data tables matrix
$contract_query = mysqli_query($conn, "SELECT memberships.*, membership_plans.name as plan_title, membership_plans.price as plan_cost FROM memberships JOIN membership_plans ON memberships.plan_id = membership_plans.id WHERE memberships.user_id = $user_id ORDER BY memberships.id DESC LIMIT 1");
$has_contract = (mysqli_num_rows($contract_query) === 1);
$contract_details = $has_contract ? mysqli_fetch_assoc($contract_query) : null;
?>

<div class="container-fluid my-4 px-4">
    <div class="row g-4">
        <div class="col-lg-3 col-md-4">
            <?php include_once(__DIR__ . '/../includes/member_sidebar.php'); ?>
        </div>
        
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary">
                <div>
                    <h2 class="fw-bold text-white m-0">SUBSCRIPTION MANAGEMENT</h2>
                    <small class="text-warning tracking-wider fw-bold">ACTIVE VALUE ENTRY TERMS METRICS CONTROL</small>
                </div>
            </div>

            <?php if (!empty($system_message)): ?>
                <div class="alert alert-<?php echo $message_class; ?> bg-dark border-<?php echo $message_class; ?> text-light small shadow-sm mb-4"><?php echo $system_message; ?></div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-xl-6">
                    <div class="card-custom p-4 h-100">
                        <h5 class="text-white fw-bold mb-4 border-bottom border-secondary pb-2">📋 ACTIVE OPERATIONAL LEDGER TERMS</h5>
                        <?php if ($has_contract): ?>
                            <div class="mb-3">
                                <small class="text-muted d-block font-monospace">TIER LABEL SCHEMA</small>
                                <span class="text-warning fw-bold fs-5"><?php echo htmlspecialchars($contract_details['plan_title']); ?></span>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <small class="text-muted d-block font-monospace">ACTIVATION POINT</small>
                                    <span class="text-white small font-monospace"><?php echo $contract_details['start_date']; ?></span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block font-monospace">EXPIRATION POINT</small>
                                    <span class="text-white small font-monospace"><?php echo $contract_details['end_date']; ?></span>
                                </div>
                            </div>
                            <div class="mb-0">
                                <small class="text-muted d-block font-monospace">SETTLEMENT COST</small>
                                <span class="text-success fw-bold font-monospace">Rs. <?php echo number_format($contract_details['plan_cost']); ?></span>
                            </div>
                        <?php else: ?>
                            <p class="text-muted small m-0 py-4 text-center">No active value subscription ledger footprints returned. Select a provisioning tier from the options directory matrix below.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="card-custom p-4 h-100">
                        <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">⚡ SYSTEM ACCESS TIRES INVENTORY</h5>
                        <div class="list-group list-group-flush bg-transparent">
                            <?php
                            $available_plans = mysqli_query($conn, "SELECT * FROM membership_plans WHERE status = 'Active' ORDER BY price ASC");
                            if (mysqli_num_rows($available_plans) > 0):
                                while ($p = mysqli_fetch_assoc($available_plans)):
                            ?>
                                <div class="list-group-item bg-transparent text-light px-0 py-3 border-secondary d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="m-0 fw-bold text-white"><?php echo htmlspecialchars($p['name']); ?></h6>
                                        <small class="text-success font-monospace fw-bold">Rs. <?php echo number_format($p['price']); ?></small>
                                        <span class="text-muted small"> / <?php echo $p['duration_days']; ?> Days</span>
                                    </div>
                                    <a href="membership.php?action=request&plan_id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-warning font-monospace px-3 fw-bold">INITIALIZE</a>
                                </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <p class="text-muted small m-0 py-3 text-center">No commercial inventory configurations currently published.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__ . '/../includes/footer.php'); ?>