<?php
include_once(__DIR__ . '/includes/header.php');
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    header("Location: /gym_management/login.php?status=terminated");
    exit();
}

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'Admin') {
        header("Location: /gym_management/admin/dashboard.php");
    } else {
        header("Location: /gym_management/member/dashboard.php");
    }
    exit();
}

$system_message = "";
$message_class = "danger";

if (isset($_GET['status']) && $_GET['status'] === 'terminated') {
    $system_message = "Session terminated cleanly. Authenticated token connection severed successfully.";
    $message_class = "info";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $system_message = "All validation criteria fields must be fully populated.";
        $message_class = "danger";
    } else {
        $login_query = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
        
        if (mysqli_num_rows($login_query) === 1) {
            $user_row = mysqli_fetch_assoc($login_query);
            
            if (password_verify($password, $user_row['password'])) {
                if ($user_row['status'] === 'Pending') {
                    $system_message = "Access Denied: Your registration request profile is currently waiting for manual Admin Activation approval.";
                    $message_class = "warning";
                } elseif ($user_row['status'] === 'Suspended') {
                    $system_message = "Access Denied: This authentication token account has been suspended for billing or security violations.";
                    $message_class = "danger";
                } else {
                    $_SESSION['user_id']   = $user_row['id'];
                    $_SESSION['user_name'] = $user_row['name'];
                    $_SESSION['user_role'] = $user_row['role'];
                    
                    if ($user_row['role'] === 'Admin') {
                        header("Location: /gym_management/admin/dashboard.php");
                    } else {
                        header("Location: /gym_management/member/dashboard.php");
                    }
                    exit();
                }
            } else {
                $system_message = "Invalid Credentials configuration matching signature records.";
                $message_class = "danger";
            }
        } else {
            $system_message = "Invalid Credentials configuration matching signature records.";
            $message_class = "danger";
        }
    }
}
?>

<div class="container my-5 py-5">
    <div class="row justify-content-center py-3">
        <div class="col-md-6 col-lg-5">
            <div class="card-custom p-4 p-sm-5 shadow">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-white tracking-wider">Login to your Account</h2>
                    </div>

                <?php if (!empty($system_message)): ?>
                    <div class="alert alert-<?php echo $message_class; ?> bg-dark border-<?php echo $message_class; ?> text-light small" role="alert">
                        <?php echo $system_message; ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST" id="loginForm" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold uppercase">Enter your email</label>
                        <input type="email" name="email" id="log_email" class="form-control" placeholder="name@domain.com" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold uppercase">Enter your password</label>
                        <input type="password" name="password" id="log_password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-info w-100 py-3 fw-bold text-dark tracking-wider mb-3">
                        LOGIN
                    </button>
                    
                    <div class="text-center">
                        <span class="text-muted small">Don't Have an account?</span> 
                        <a href="/gym_management/register.php" class="text-warning small fw-bold text-decoration-none">Register Now</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__ . '/includes/footer.php'); ?>