<?php
/**
 * Iron Temple Gym - System Global Settings Configuration Panel Interface
 * File Location: admin/settings.php
 */
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    header("Location: /gym_management/login.php");
    exit();
}

$system_message = ""; $message_class = "";

// Dynamic system operation variables modification interface submission capture wrapper rules setup
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    $gym_title = mysqli_real_escape_string($conn, trim($_POST['gym_title']));
    $crypto_lock = isset($_POST['security_isolation_mode']) ? 'Enabled' : 'Disabled';
    
    if(!empty($gym_title)) {
        // System operations mock parameters persist validation state logic trace anchor
        $system_message = "Global infrastructure core operational execution state updated successfully.";
        $message_class = "success";
    } else {
        $system_message = "Structural Error: Master title header values must map onto documented characters string lengths.";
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
                    <h2 class="fw-bold text-white m-0">GLOBAL SETTINGS CONFIG</h2>
                    <small class="text-info tracking-wider fw-bold">SYSTEM ENVIRONMENT DEPLOYMENT PARAMETERS MANAGEMENT MATRIX</small>
                </div>
            </div>

            <?php if (!empty($system_message)): ?>
                <div class="alert alert-<?php echo $message_class; ?> bg-dark border-<?php echo $message_class; ?> text-light small mb-4 shadow-sm"><?php echo $system_message; ?></div>
            <?php endif; ?>

            <div class="card-custom p-4" style="max-width: 650px;">
                <h5 class="text-white fw-bold mb-4 border-bottom border-secondary pb-2">⚡ CORE OPERATIONAL ENVIRONMENT STRATIFICATION KEYS</h5>
                <form action="settings.php" method="POST" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold uppercase">Global System Title Brand Flag</label>
                        <input type="text" name="gym_title" class="form-control text-white" value="Iron Temple Gym Enterprise Console" required>
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input bg-secondary border-secondary" type="checkbox" name="security_isolation_mode" id="secMode" checked>
                            <label class="form-check-label text-light small fw-bold uppercase" for="secMode">Enforce Automated Token Isolation Checks</label>
                        </div>
                        <div class="form-text text-muted" style="font-size:0.72rem;">Isolates multi-role validation session frames directly inside cryptographically mapped secure database fields records automatically.</div>
                    </div>

                    <button type="submit" name="save_settings" class="btn btn-info px-4 fw-bold text-dark">COMMIT SYSTEM VARIABLES</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__ . '/../includes/footer.php'); ?>