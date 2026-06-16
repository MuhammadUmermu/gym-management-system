<?php
/**
 * Iron Temple Gym - Audit Billings & Commercial Revenue Framework Ledger
 * File Location: admin/payments.php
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
                    <h2 class="fw-bold text-white m-0">AUDIT BILLINGS & REVENUE</h2>
                    <small class="text-info tracking-wider fw-bold">COMMERCIAL TRANSACTION INVOICE LEDGER MARKS</small>
                </div>
            </div>

            <div class="card-custom p-4">
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Transaction Invoice Id Reference</th>
                                <th>Member Identity</th>
                                <th>Amount Processed</th>
                                <th>Payment Method</th>
                                <th class="text-end">Serialization Stamp</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $payments = mysqli_query($conn, "SELECT payments.*, users.name as user_name FROM payments JOIN users ON payments.user_id = users.id ORDER BY payments.id DESC");
                            if (mysqli_num_rows($payments) > 0):
                                while ($p = mysqli_fetch_assoc($payments)):
                            ?>
                                <tr>
                                    <td class="font-monospace text-info small">#TXN-INV-<?php echo $p['id']; ?></td>
                                    <td class="fw-bold text-white"><?php echo htmlspecialchars($p['user_name']); ?></td>
                                    <td class="fw-bold text-success font-monospace">Rs. <?php echo number_format($p['amount']); ?></td>
                                    <td><span class="badge bg-dark border border-secondary text-muted"><?php echo htmlspecialchars($p['payment_method']); ?></span></td>
                                    <td class="text-end small font-monospace text-muted"><?php echo $p['payment_date']; ?></td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No verified financial settlement transactions stored inside active core logs database structure.</td>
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