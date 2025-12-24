<?php
// promoters.php
require_once 'config/db.php';
include 'includes/header.php';

// Fetch promoters
try {
    $stmt = $pdo->query("SELECT * FROM promoters WHERE pstatus = 1");
    $promoters = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $promoters = [];
}
?>

<section class="section" style="padding-top: 150px;">
    <div class="container">
        <div class="section-title">
            <h2>Our Elite Promoters</h2>
            <p style="color: var(--text-muted)">The driving force behind the world's most exclusive estates.</p>
            <div class="divider"></div>
        </div>

        <div class="property-grid">
            <?php if (empty($promoters)): ?>
                <p style="text-align: center; grid-column: 1/-1;">No promoters found in our network at this time.</p>
            <?php else: ?>
                <?php foreach ($promoters as $p): ?>
                <div class="property-card glass" style="padding: 40px; text-align: center;">
                    <div style="width: 120px; height: 120px; border-radius: 50%; background: var(--primary-color); margin: 0 auto 25px; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #000; font-family: 'Playfair Display', serif;">
                        <?php echo substr($p['pname'], 0, 1); ?>
                    </div>
                    <h3 style="margin-bottom: 5px;"><?php echo htmlspecialchars($p['pname']); ?></h3>
                    <p style="color: var(--primary-color); font-weight: 600; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; margin-bottom: 20px;">Platinum Partner</p>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 25px;">
                        <i class="fas fa-map-marker-alt" style="margin-right: 8px;"></i> <?php echo htmlspecialchars($p['paddress']); ?>
                    </p>
                    <div style="display: flex; justify-content: center; gap: 20px; border-top: 1px solid var(--glass-border); padding-top: 25px;">
                        <a href="mailto:<?php echo $p['pemail']; ?>" title="Email"><i class="fas fa-envelope fa-lg"></i></a>
                        <a href="tel:<?php echo $p['pphone']; ?>" title="Call"><i class="fas fa-phone fa-lg"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section" style="background-color: #0c0c0c;">
    <div class="container">
        <div class="glass" style="padding: 60px; text-align: center; max-width: 900px; margin: 0 auto; border-color: var(--primary-color);">
            <h2 style="font-size: 2.5rem; margin-bottom: 20px;">Become a Promoter</h2>
            <p style="color: var(--text-muted); margin-bottom: 40px; font-size: 1.1rem;">Join our exclusive network and showcase your premium listings to a global audience of high-net-worth investors.</p>
            <a href="register_promoter.php" class="btn btn-primary">Become a Promoter</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
