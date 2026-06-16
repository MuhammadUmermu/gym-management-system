<?php
include_once(__DIR__ . '/../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Admin') {
    header("Location: /gym_management/login.php");
    exit();
}

if (isset($_GET['read_id'])) {
    $read_id = (int)$_GET['read_id'];
    mysqli_query($conn, "UPDATE contact_messages SET status = 'Read' WHERE id = $read_id");
    header("Location: messages.php");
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
                    <h2 class="fw-bold text-white m-0">CONTACT</h2>
                    <small class="text-info tracking-wider fw-bold">PUBLIC COMMUNICATIONS DISPATCH LEDGER</small>
                </div>
            </div>

            <div class="card-custom p-4">
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Sender Name</th>
                                <th>Subject Header</th>
                                <th>Message Context Content Body</th>
                                <th>Timestamp</th>
                                <th class="text-end">State Control</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $msgs = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");
                            if (mysqli_num_rows($msgs) > 0):
                                while ($m = mysqli_fetch_assoc($msgs)):
                            ?>
                                <tr style="<?php echo ($m['status'] === 'Unread') ? 'background-color: #1e2227 !important;' : ''; ?>">
                                    <td class="fw-bold text-white">
                                        <?php echo htmlspecialchars($m['name']); ?>
                                        <small class="d-block text-muted" style="font-size:0.7rem;"><?php echo htmlspecialchars($m['email']); ?></small>
                                    </td>
                                    <td class="text-warning small fw-bold"><?php echo htmlspecialchars($m['subject']); ?></td>
                                    <td class="small text-light" style="max-width: 250px; white-space: normal;"><?php echo nl2br(htmlspecialchars($m['message'])); ?></td>
                                    <td class="small font-monospace text-muted"><?php echo $m['received_at']; ?></td>
                                    <td class="text-end">
                                        <?php if ($m['status'] === 'Unread'): ?>
                                            <a href="messages.php?read_id=<?php echo $m['id']; ?>" class="btn btn-sm btn-outline-success font-monospace px-2 py-0" style="font-size: 0.72rem;">DISMISS</a>
                                        <?php else: ?>
                                            <span class="text-muted small font-monospace">ARCHIVED</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No communication transmissions logged inside standard input endpoints queues.</td>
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