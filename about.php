<?php
// about.php
require_once 'config/db.php';
include 'includes/header.php';

// Fetch about content
try {
    $stmt = $pdo->query("SELECT * FROM about LIMIT 1");
    $about = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $about = null;
}
?>

<section class="section" style="padding-top: 150px;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: start;">
            <div class="about-images" style="position: relative; height: 600px;">
                <div class="glass" style="width: 80%; height: 80%; background: url('https://images.unsplash.com/photo-1577412647305-991150c7d163?auto=format&fit=crop&w=800&q=80'); background-size: cover; background-position: center; position: absolute; top: 0; left: 0; z-index: 1;"></div>
                <div class="glass" style="width: 80%; height: 60%; background: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80'); background-size: cover; background-position: center; position: absolute; bottom: 0; right: 0; z-index: 2; border: 5px solid var(--bg-dark);"></div>
            </div>
            
            <div class="about-content">
                <span style="color: var(--primary-color); font-weight: 700; letter-spacing: 2px;">ABOUT ELYSIAN</span>
                <h2 style="font-size: 3.5rem; margin: 20px 0;"><?php echo $about ? $about['title'] : 'Our Legacy of Excellence'; ?></h2>
                <div class="rich-text" style="color: var(--text-muted); font-size: 1.1rem;">
                    <?php 
                    if ($about) {
                        echo $about['content']; 
                    } else {
                        echo "<p>Elysian Estates has been the vanguard of luxury real estate for nearly three decades. We don't just sell properties; we facilitate the acquisition of architectural masterpieces and historic legacies.</p>";
                    }
                    ?>
                </div>
                
                <div class="about-stats" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 50px;">
                    <div>
                        <h3 style="color: var(--primary-color); font-size: 2.5rem;">$12B+</h3>
                        <p style="color: var(--text-muted); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Assets Sold</p>
                    </div>
                    <div>
                        <h3 style="color: var(--primary-color); font-size: 2.5rem;">500+</h3>
                        <p style="color: var(--text-muted); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Exclusive Listings</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
