<?php
/**
 * Iron Temple Gym - Comprehensive Profile Audit Window View
 * File Location: admin/member_view.php
 */
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    header("Location: /gym_management/login.php");
    exit();
}

$profile_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = mysqli_query($conn, "SELECT users.*, member_profiles.phone, member_profiles.gender FROM users LEFT JOIN member_profiles ON users.id = member_profiles.user_id WHERE users.id = $profile_id AND users.role = 'Member'");

if (mysqli_num_rows($query) === 0) {
    header("Location: members.php");
    exit();
}

$user_profile = mysqli_fetch_assoc($query);
?>

<div class="container-fluid my-4 px-4">
    <div class="row g-4">
        <div class="col-lg-3 col-md-4">
            <?php include_once(__DIR__ . '/../includes/admin_sidebar.php'); ?>
        </div>
        
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary">
                <div>
                    <h2 class="fw-bold text-white m-0">AUDITING: <?php echo strtoupper(htmlspecialchars($user_profile['name'])); ?></h2>
                    <small class="text-info tracking-wider fw-bold">GRANULAR METRIC VALIDATION LEDGER VIEW</small>
                </div>
                <a href="members.php" class="btn btn-sm btn-outline-light font-monospace">RETURN INDEX</a>
            </div>

            <div class="row g-4">
                <div class="col-md-5">
                    <div class="card-custom p-4 mb-4">
                        <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">🔒 Core Credentials</h5>
                        <div class="mb-3">
                            <small class="text-muted d-block font-monospace">SYSTEM MATRIX UNIQUE ID</small>
                            <span class="text-white font-monospace">#ITG-<?php echo $user_profile['id']; ?></span>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block font-monospace">EMAIL INTERFACE ROUTE</small>
                            <span class="text-white"><?php echo htmlspecialchars($user_profile['email']); ?></span>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block font-monospace">REGISTRATION TIME STAMP</small>
                            <span class="text-white small font-monospace"><?php echo $user_profile['created_at']; ?></span>
                        </div>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="card-custom p-4">
                        <h5 class="text-white fw-bold mb-3 border-bottom border-secondary pb-2">📋 Biostatistical & Metadata Ledger</h5>
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <small class="text-muted d-block font-monospace">SECURE VOICE LINE PHONE</small>
                                <span class="text-white"><?php echo htmlspecialchars($user_profile['phone'] ?? 'NOT DECLARED'); ?></span>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <small class="text-muted d-block font-monospace">GENDER VECTOR CLASSIFICATION</small>
                                <span class="text-white"><?php echo htmlspecialchars($user_profile['gender'] ?? 'NOT DECLARED'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__ . '/../includes/footer.php'); ?>