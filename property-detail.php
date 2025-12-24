<?php
// property-detail.php
require_once 'config/db.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM property WHERE pid = ?");
    $stmt->execute([$id]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$p) {
        die("<section class='section' style='padding-top: 150px;'><div class='container'><h2>Property not found.</h2><a href='properties.php' class='btn btn-primary'>Back to Gallery</a></div></section>");
    }

    // Update view count
    $pdo->prepare("UPDATE property SET view_count = view_count + 1 WHERE pid = ?")->execute([$id]);

} catch (PDOException $e) {
    die("Error fetching property: " . $e->getMessage());
}
?>

<section class="section" style="padding-top: 120px;">
    <div class="container">
        <!-- Hero Gallery -->
        <div class="glass" style="height: 600px; overflow: hidden; margin-bottom: 50px; position: relative;">
            <div style="height: 100%; background: url('uploads/<?php echo !empty($p['pimage']) ? $p['pimage'] : 'https://images.unsplash.com/photo-1600585154340-be6191da95b8?auto=format&fit=crop&w=1920&q=80'; ?>'); background-size: cover; background-position: center;"></div>
            <div style="position: absolute; bottom: 40px; left: 40px;">
                <span class="property-badge" style="position: static;"><?php echo $p['stype']; ?></span>
                <h1 style="font-size: 3.5rem; margin-top: 15px;"><?php echo htmlspecialchars($p['title']); ?></h1>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 50px;">
            <div class="detail-main">
                <div class="glass" style="padding: 40px; margin-bottom: 40px;">
                    <h2 style="margin-bottom: 30px; font-size: 2rem; color: var(--primary-color);">Overview</h2>
                    <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 40px;"><?php echo nl2br(htmlspecialchars($p['pcontent'])); ?></p>
                    
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; border-top: 1px solid var(--glass-border); padding-top: 40px;">
                        <div>
                            <p style="text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; color: var(--text-muted);">Structure</p>
                            <p style="font-weight: 700; font-size: 1.1rem;"><?php echo $p['type']; ?></p>
                        </div>
                        <div>
                            <p style="text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; color: var(--text-muted);">Price</p>
                            <p style="font-weight: 700; font-size: 1.1rem; color: var(--primary-color);">$<?php echo number_format($p['price'], 0); ?></p>
                        </div>
                        <div>
                            <p style="text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; color: var(--text-muted);">Location</p>
                            <p style="font-weight: 700; font-size: 1.1rem;"><?php echo htmlspecialchars($p['city'] . ', ' . $p['state']); ?></p>
                        </div>
                    </div>
                </div>

                <div class="glass" style="padding: 40px;">
                    <h2 style="margin-bottom: 30px; font-size: 2rem; color: var(--primary-color);">Amenities</h2>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                        <?php 
                        $amenities = explode(',', $p['amenities'] ?? 'Pool, Gym, Spa, Security, Garden, Automation');
                        foreach ($amenities as $item): ?>
                        <div style="display: flex; align-items: center; gap: 15px; color: var(--text-muted);">
                            <i class="fas fa-check-circle" style="color: var(--primary-color)"></i>
                            <span><?php echo trim($item); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="detail-sidebar">
                <div class="glass" style="padding: 30px; position: sticky; top: 120px;">
                    <h3 style="margin-bottom: 25px; font-size: 1.5rem;">Inquire About This Estate</h3>
                    <form action="contact.php" method="POST">
                        <input type="hidden" name="property_id" value="<?php echo $p['pid']; ?>">
                        <div class="form-group">
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                        </div>
                        <div class="form-group">
                            <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
                        </div>
                        <div class="form-group">
                            <textarea name="message" class="form-control" rows="4" placeholder="I am interested in this property..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Schedule Private Viewing</button>
                    </form>
                    
                    <div style="margin-top: 30px; padding-top: 30px; border-top: 1px solid var(--glass-border); text-align: center;">
                        <p style="color: var(--text-muted);">Contact Agent Directly</p>
                        <h4 style="margin: 10px 0;">+1 (234) 567-890</h4>
                        <a href="#" style="color: var(--primary-color); font-weight: 600;">agent@elysian.com</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
