<?php
// index.php
require_once 'config/db.php';
include 'includes/header.php';

// Fetch featured properties
try {
    $stmt = $pdo->query("SELECT * FROM property WHERE isFeatured = 'Yes' OR 1=1 LIMIT 6"); // Fallback to any if no featured
    $featured = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $featured = [];
}
?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Discover Your <span style="color: var(--primary-color)">Masterpiece</span></h1>
            <p>Exclusive luxury properties in the most prestigious locations. Curated for the few who demand the extraordinary.</p>
            <div class="hero-btns" style="display: flex; gap: 20px;">
                <a href="properties.php" class="btn btn-primary">View Collection</a>
                <a href="about.php" class="btn btn-outline">Our Story</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Our Featured Estates</h2>
            <div class="divider"></div>
        </div>

        <div class="property-grid">
            <?php if (empty($featured)): ?>
                <p style="text-align: center; grid-column: 1/-1;">No properties found. Please run <a href="setup_db.php" style="color: var(--primary-color)">setup_db.php</a> to import data.</p>
            <?php else: ?>
                <?php foreach ($featured as $p): ?>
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
                        <h3><?php echo htmlspecialchars($p['title']); ?></h3>
                        <div class="property-price">$<?php echo number_format($p['price'], 0); ?></div>
                        <p style="color: var(--text-muted); margin-bottom: 20px; font-size: 0.9rem;">
                            <i class="fas fa-map-marker-alt" style="color: var(--primary-color)"></i> <?php echo htmlspecialchars($p['city'] . ', ' . $p['state']); ?>
                        </p>
                        <div class="property-meta">
                            <span><i class="fas fa-bed"></i> <?php echo $p['bedroom']; ?> Beds</span>
                            <span><i class="fas fa-bath"></i> <?php echo $p['bathroom']; ?> Baths</span>
                            <span><i class="fas fa-vector-square"></i> <?php echo $p['size']; ?> sqft</span>
                        </div>
                        <a href="property-detail.php?id=<?php echo $p['pid']; ?>" class="btn btn-outline" style="width: 100%; text-align: center;">View Details</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section" style="background-color: #0c0c0c;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; align-items: center; gap: 60px;">
            <div class="experience-img glass" style="height: 500px; background: url('https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?auto=format&fit=crop&w=800&q=80'); background-size: cover; background-position: center;"></div>
            <div class="experience-content">
                <span style="color: var(--primary-color); text-transform: uppercase; letter-spacing: 2px; font-weight: 700;">Since 1995</span>
                <h2 style="font-size: 3rem; margin: 20px 0;">The Gold Standard of <span style="color: var(--primary-color)">Luxury</span></h2>
                <p style="color: var(--text-muted); margin-bottom: 30px;">With over two decades of experience, we specialize in identifying properties that aren't just homes, but legacies. Our team ensures every transaction is as flawless as the estates we represent.</p>
                <ul style="margin-bottom: 40px;">
                    <li style="margin-bottom: 15px;"><i class="fas fa-check-circle" style="color: var(--primary-color); margin-right: 15px;"></i> Off-market exclusive listings</li>
                    <li style="margin-bottom: 15px;"><i class="fas fa-check-circle" style="color: var(--primary-color); margin-right: 15px;"></i> Private property management</li>
                    <li><i class="fas fa-check-circle" style="color: var(--primary-color); margin-right: 15px;"></i> Global investment consultation</li>
                </ul>
                <a href="about.php" class="btn btn-primary">Learn More</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
