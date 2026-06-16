<?php
/**
 * Iron Temple Gym - Public Message System Dispatch Pipeline
 * File Location: contact.php
 */
include_once(__DIR__ . '/includes/header.php');

$system_message = "";
$message_class = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_name    = mysqli_real_escape_string($conn, trim($_POST['name']));
    $sender_email   = mysqli_real_escape_string($conn, trim($_POST['email']));
    $sender_subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $sender_message = mysqli_real_escape_string($conn, trim($_POST['message']));

    if (empty($sender_name) || empty($sender_email) || empty($sender_subject) || empty($sender_message)) {
        $system_message = "All operational feedback text regions must be completely populated.";
        $message_class = "danger";
    } else {
        // Log inbound text transmissions cleanly inside the messages table dataset
        $dispatch_query = mysqli_query($conn, "INSERT INTO contact_messages (name, email, subject, message, status, received_at) VALUES ('$sender_name', '$sender_email', '$sender_subject', '$sender_message', 'Unread', NOW())");
        
        if ($dispatch_query) {
            $system_message = "Your tracking feedback inquiry has been transmitted directly into the queue logs successfully!";
            $message_class = "success";
        } else {
            $system_message = "Transmission processing error: Database level submission stream interrupted.";
            $message_class = "danger";
        }
    }
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-custom p-4 p-sm-5 shadow">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-white tracking-wider">DISPATCH OPERATIONAL COMMUNICATIONS</h2>
                    <p class="text-muted small">Transmit comments, bugs, or account clearance inquiries directly to administrative operators</p>
                </div>

                <?php if (!empty($system_message)): ?>
                    <div class="alert alert-<?php echo $message_class; ?> bg-dark border-<?php echo $message_class; ?> text-light small" role="alert">
                        <?php echo $system_message; ?>
                    </div>
                <?php endif; ?>

                <form action="contact.php" method="POST" id="contactForm" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold uppercase">Sender Name</label>
                            <input type="text" name="name" id="msg_name" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold uppercase">Return Email Address</label>
                            <input type="email" name="email" id="msg_email" class="form-control" placeholder="name@domain.com" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold uppercase">Subject Classification Header</label>
                        <input type="text" name="subject" id="msg_subject" class="form-control" placeholder="Inquiry category" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold uppercase">Message Text Region</label>
                        <textarea name="message" id="msg_body" class="form-control" rows="5" placeholder="Input specific descriptions here..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-outline-warning w-100 py-3 fw-bold tracking-wider">
                        DISPATCH SYSTEM TRANSMISSION
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once(__DIR__ . '/includes/footer.php'); ?>