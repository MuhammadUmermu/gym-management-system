<?php
include_once(__DIR__ . '/includes/header.php');
if (isset($_SESSION['user_id'])) {
    header("Location: /gym_management/index.php");
    exit();
}

$system_message = "";
$message_class = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);
    $phone    = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $gender   = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');

    if (empty($fullname) || empty($email) || empty($password) || empty($phone) || empty($gender)) {
        $system_message = "All operational registration data fields are completely mandatory.";
        $message_class = "danger";
    } else {
        $check_query = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($check_query) > 0) {
            $system_message = "This email identity identifier is already mapped to an active credentials entry.";
            $message_class = "danger";
        } else {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $admin_check = mysqli_query($conn, "SELECT id FROM users WHERE role = 'Admin'");
            $assigned_role = (mysqli_num_rows($admin_check) === 0) ? 'Admin' : 'Member';
            $insert_user = mysqli_query($conn, "INSERT INTO users (name, email, password, role, status, created_at) VALUES ('$fullname', '$email', '$hashed_password', '$assigned_role', 'Pending', NOW())");
            
            if ($insert_user) {
                $user_id = mysqli_insert_id($conn);
                mysqli_query($conn, "INSERT INTO member_profiles (user_id, phone, gender, created_at) VALUES ('$user_id', '$phone', '$gender', NOW())");
                
                $system_message = "Registration pipeline completed successfully! Your authentication application is currently: <strong>Pending Administrator Activation Approval</strong>.";
                $message_class = "success";
            } else {
                $system_message = "Fatal database layer exception: Unable to serialize system account records.";
                $message_class = "danger";
            }
        }
    }
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-9">
            <div class="card-custom p-4 p-sm-5 shadow">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-white tracking-wider">CREATE ACCOUNT</h2>
                    <p class="text-muted small">Register details to line up your onboarding infrastructure processing access requests</p>
                </div>

                <?php if (!empty($system_message)): ?>
                    <div class="alert alert-<?php echo $message_class; ?> bg-dark border-<?php echo $message_class; ?> text-light small" role="alert">
                        <?php echo $system_message; ?>
                    </div>
                <?php endif; ?>

                <form action="register.php" method="POST" id="registrationForm" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold uppercase">Full Name</label>
                        <input type="text" name="fullname" id="reg_fullname" class="form-control" placeholder="e.g. Your name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold uppercase">Email Address</label>
                        <input type="email" name="email" id="reg_email" class="form-control" placeholder="name@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold uppercase">Contact Telephone Number</label>
                        <input type="tel" name="phone" id="reg_phone" class="form-control" placeholder="03XXXXXXXXX" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold uppercase">Biostatistical Gender</label>
                        <select name="gender" id="reg_gender" class="form-select" required>
                            <option value="" selected disabled>Select Gender Classification</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold uppercase">Account Access Password</label>
                        <input type="password" name="password" id="reg_password" class="form-control" placeholder="••••••••" required>
                        <div class="form-text text-muted" style="font-size: 0.72rem;">Password validation metrics require a minimum length metric of 8 indices.</div>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-3 fw-bold text-dark tracking-wider mb-3">
                        SUBMIT ENTRY REQUEST
                    </button>
                    
                    <div class="text-center">
                        <span class="text-muted small">Already Have an Account?</span> 
                        <a href="/gym_management/login.php" class="text-warning small fw-bold text-decoration-none">Sign In Here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__ . '/includes/footer.php'); ?>