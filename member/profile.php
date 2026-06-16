<?php
/**
 * Iron Temple Gym - Member Core Account Security Profile Updates Interface
 * File Location: member/profile.php
 */
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Member') {
    header("Location: /gym_management/login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$system_message = ""; $message_class = "";

// Capture configuration mutations entries payload safely
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $new_name  = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $new_phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    
    if (!empty($new_name) && !empty($new_phone)) {
        // Run structured relational synchronization edits across rows indices
        $update_user = mysqli_query($conn, "UPDATE users SET name = '$new_name' WHERE id = $user_id");
        $update_profile = mysqli_query($conn, "UPDATE member_profiles SET phone = '$new_phone' WHERE user_id = $user_id");
        
        if ($update_user && $update_profile) {
            $_SESSION['user_name'] = $new_name; // Refresh structural session pointers safely
            $system_message = "Account registration tracking metrics serialized successfully.";
            $message_class = "success";
        } else {
            $system_message = "Database Exception: Internal error while flushing configuration state properties.";
            $message_class = "danger";
        }
    } else {
        $system_message = "Validation Error: Mandated input coordinates fields are incomplete.";
        $message_class = "danger";
    }
}

// Pull active metadata configuration sets live maps fields strings
$profile_stream = mysqli_query($conn, "SELECT users.name, users.email, member_profiles.phone, member_profiles.gender FROM users LEFT JOIN member_profiles ON users.id = member_profiles.user_id WHERE users.id = $user_id");
$profile_data = mysqli_fetch_assoc($profile_stream);
?>

<div class="container-fluid my-4 px-4">
    <div class="row g-4">
        <div class="col-lg-3 col-md-4">
            <?php include_once(__DIR__ . '/../includes/member_sidebar.php'); ?>
        </div>
        
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary">
                <div>
                    <h2 class="fw-bold text-white m-0">SECURITY PROFILE</h2>
                    <small class="text-warning tracking-wider fw-bold">MANAGE IDENTITY AND CONTACT METADATA</small>
                </div>
            </div>

            <?php if (!empty($system_message)): ?>
                <div class="alert alert-<?php echo $message_class; ?> bg-dark border-<?php echo $message_class; ?> text-light small shadow-sm mb-4"><?php echo $system_message; ?></div>
            <?php endif; ?>

            <div class="card-custom p-4 p-sm-5" style="max-width: 650px;">
                <form action="profile.php" method="POST" id="profileForm" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold uppercase">System Operator Email Route (Immutable)</label>
                        <input type="email" class="form-control text-muted" value="<?php echo htmlspecialchars($profile_data['email']); ?>" style="background-color: #1a1d20 !important; cursor: not-allowed;" readonly disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold uppercase">Full Operational Identity Label</label>
                        <input type="text" name="fullname" class="form-control text-white" value="<?php echo htmlspecialchars($profile_data['name']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold uppercase">Secure Voice Line Contact Phone</label>
                        <input type="tel" name="phone" class="form-control text-white" value="<?php echo htmlspecialchars($profile_data['phone'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold uppercase">Biological Gender Specification</label>
                        <input type="text" class="form-control text-muted" value="<?php echo htmlspecialchars($profile_data['gender'] ?? 'Not Configured'); ?>" style="background-color: #1a1d20 !important; cursor: not-allowed;" readonly disabled>
                    </div>

                    <button type="submit" name="update_profile" class="btn btn-warning px-4 fw-bold text-dark tracking-wider">
                        COMMIT CHANGE LOG ENTRIES
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__ . '/../includes/footer.php'); ?>