<?php
// properties.php
require_once 'config/db.php';
include 'includes/header.php';

// Fetch all properties
try {
    $stmt = $pdo->query("SELECT * FROM property ORDER BY date DESC");
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $properties = [];
}
?>

<section class="section" style="padding-top: 150px; background-color: #080808;">
    <div class="container">
        <div class="section-title">
            <h2>The Collection</h2>
            <div class="divider"></div>
        </div>

        <!-- Basic Filter Sidebar / Top Bar could go here -->

        <div class="property-grid">
            <?php if (empty($properties)): ?>
                <p style="text-align: center; grid-column: 1/-1;">No properties found. Please run <a href="setup_db.php" style="color: var(--primary-color)">setup_db.php</a>.</p>
            <?php else: ?>
                <?php foreach ($properties as $p): ?>
                <div class="property-card">
                    <div class="property-img" style="background-image: url('<?php 
                        if (empty($p['pimage'])) {
                            echo "https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=800&q=80";
                        } elseif (strpos($p['pimage'], 'http') === 0) {
                            echo $p['pimage'];
                        } else {
                            echo 'uploads/' . $p['pimage'];
                        }
                    ?>')">
                        <div class="property-badge"><?php echo $p['stype']; ?></div>
                    </div>
                    <div class="property-info">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <h3 style="font-size: 1.2rem;"><?php echo htmlspecialchars($p['title']); ?></h3>
                            <span style="color: var(--primary-color); font-weight: 700;">$<?php echo number_format($p['price'], 0); ?></span>
                        </div>
                        <p style="color: var(--text-muted); margin: 10px 0 20px; font-size: 0.85rem;">
                            <i class="fas fa-map-marker-alt" style="color: var(--primary-color)"></i> <?php echo htmlspecialchars($p['city'] . ', ' . $p['state']); ?>
                        </p>
                        <div class="property-meta" style="font-size: 0.8rem; gap: 10px;">
                            <span><i class="fas fa-bed"></i> <?php echo $p['bedroom']; ?></span>
                            <span><i class="fas fa-bath"></i> <?php echo $p['bathroom']; ?></span>
                            <span><i class="fas fa-vector-square"></i> <?php echo $p['size']; ?> sqft</span>
                            <span><i class="fas fa-compass"></i> <?php echo $p['facing']; ?></span>
                        </div>
                        <a href="property-detail.php?id=<?php echo $p['pid']; ?>" class="btn btn-primary" style="width: 100%; text-align: center; margin-top: 10px;">View Property</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
