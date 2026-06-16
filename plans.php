<?php
/**
 * Iron Temple Gym - Dynamic Subscription Tier Plans Index Showcase
 * File Location: plans.php
 */
include_once(__DIR__ . '/includes/header.php');

// Pull active commercial membership tiers directly from configuration records
$plans_dataset = mysqli_query($conn, "SELECT * FROM membership_plans WHERE status = 'Active' ORDER BY price ASC");
?>

<div class="container my-5">
    <div class="row mb-5 text-center">
        <div class="col-12">
            <h1 class="display-4 fw-bold text-white tracking-wider">MEMBERSHIP ACCESS TIERS</h1>
            <p class="lead text-muted mx-auto" style="max-width: 600px;">
                Select a structured resource asset configuration level matching your physical trajectory.
            </p>
            <hr class="border-secondary my-4 mx-auto" style="width: 100px;">
        </div>
    </div>

    <div class="row g-4 justify-content-center">
        <?php if (mysqli_num_rows($plans_dataset) > 0): ?>
            <?php while ($plan = mysqli_fetch_assoc($plans_dataset)): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card-custom h-100 d-flex flex-column p-4 position-relative border-secondary">
                        <div class="mb-4">
                            <h4 class="text-white fw-bold m-0"><?php echo htmlspecialchars($plan['name']); ?></h4>
                            <div class="mt-2">
                                <span class="display-5 fw-black text-warning font-monospace">Rs. <?php echo number_format($plan['price']); ?></span>
                                <span class="text-muted small">/ <?php echo htmlspecialchars($plan['duration_days']); ?> Days</span>
                            </div>
                        </div>

                        <div class="text-muted small flex-grow-1 mb-4">
                            <p class="border-top border-secondary pt-3"><?php echo nl2br(htmlspecialchars($plan['description'])); ?></p>
                        </div>

                        <div class="mt-auto">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <?php if ($_SESSION['user_role'] === 'Member'): ?>
                                    <a href="/gym_management/member/membership.php?action=request&plan_id=<?php echo $plan['id']; ?>" class="btn btn-warning w-100 fw-bold text-dark py-2">
                                        INITIALIZE SELECTION
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary w-100 py-2 small text-dark fw-bold" disabled>ADMIN TOKEN ACTIVE</button>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="/gym_management/register.php" class="btn btn-outline-light w-100 py-2">
                                    REGISTER TO REQUEST PLAN
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <!-- Fallback Static Component Packages when structural tables are completely empty -->
            <div class="col-md-6 col-lg-4">
                <div class="card-custom p-4 border-secondary">
                    <h4 class="text-white fw-bold">BRONZE RECRUIT</h4>
                    <div class="mt-2 mb-3"><span class="display-6 fw-black text-warning">Rs. 3,000</span> <span class="text-muted small">/ 30 Days</span></div>
                    <p class="text-muted small border-top border-secondary pt-3">Standard cardio access floor privileges along with general lockbox locker tracking allocations.</p>
                    <a href="/gym_management/register.php" class="btn btn-outline-light w-100 mt-2">INITIALIZE PIPELINE</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-custom p-4 border-warning shadow">
                    <div class="position-absolute top-0 end-0 bg-warning text-dark px-2 py-0.5 small fw-bold uppercase rounded-bottom-start" style="font-size:0.6rem; letter-spacing:1px;">RECOMMENDED</div>
                    <h4 class="text-white fw-bold">SILVER VANGUARD</h4>
                    <div class="mt-2 mb-3"><span class="display-6 fw-black text-warning">Rs. 7,500</span> <span class="text-muted small">/ 90 Days</span></div>
                    <p class="text-muted small border-top border-secondary pt-3">Full free-weight machinery level access options plus personalized metabolic recovery review guides.</p>
                    <a href="/gym_management/register.php" class="btn btn-warning w-100 text-dark fw-bold mt-2">INITIALIZE PIPELINE</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-custom p-4 border-secondary">
                    <h4 class="text-white fw-bold">GOLDEN TITAN</h4>
                    <div class="mt-2 mb-3"><span class="display-6 fw-black text-warning">Rs. 25,000</span> <span class="text-muted small">/ 365 Days</span></div>
                    <p class="text-muted small border-top border-secondary pt-3">Full 24/7 prioritized operational floor entry metrics, dedicated dry sauna usage, and trainer tracking support.</p>
                    <a href="/gym_management/register.php" class="btn btn-outline-light w-100 mt-2">INITIALIZE PIPELINE</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include_once(__DIR__ . '/includes/footer.php'); ?>