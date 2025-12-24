<?php
// contact.php
require_once 'config/db.php';

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';
    $property_id = $_POST['property_id'] ?? null;

    try {
        $stmt = $pdo->prepare("INSERT INTO user_engagement (user_name, user_email, user_phone, notes, property_id, city_id, action) VALUES (?, ?, ?, ?, ?, 1, 'contact')");
        $stmt->execute([$name, $email, $phone, $message, $property_id]);
        $success = true;
    } catch (PDOException $e) {
        $error = "Submission failed: " . $e->getMessage();
    }
}

include 'includes/header.php';
?>

<section class="section" style="padding-top: 150px; min-height: 80vh;">
    <div class="container">
        <div style="max-width: 1000px; margin: 0 auto;">
            <div class="section-title">
                <h2>Begin Your Journey</h2>
                <p style="color: var(--text-muted)">Contact us to schedule a private consultation or property viewing.</p>
                <div class="divider"></div>
            </div>

            <?php if ($success): ?>
                <div class="glass" style="padding: 40px; text-align: center; border-color: var(--primary-color); margin-bottom: 50px;">
                    <i class="fas fa-check-circle fa-4x" style="color: var(--primary-color); margin-bottom: 20px;"></i>
                    <h2 style="margin-bottom: 10px;">Inquiry Received</h2>
                    <p style="color: var(--text-muted)">One of our luxury consultants will contact you within 24 hours.</p>
                    <a href="index.php" class="btn btn-primary" style="margin-top: 30px;">Back to Home</a>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px;">
                    <div class="contact-info">
                        <div class="glass" style="padding: 30px; margin-bottom: 30px;">
                            <h3 style="color: var(--primary-color); margin-bottom: 20px;">Global Headquarters</h3>
                            <p style="color: var(--text-muted); margin-bottom: 20px;">123 Luxury Way, Beverly Hills, CA 90210, United States</p>
                            <p style="color: var(--text-muted);"><i class="fas fa-phone" style="color: var(--primary-color); margin-right: 15px;"></i> +1 (234) 567-890</p>
                            <p style="color: var(--text-muted);"><i class="fas fa-envelope" style="color: var(--primary-color); margin-right: 15px;"></i> concierge@elysian.com</p>
                        </div>
                        
                        <div class="glass" style="padding: 30px;">
                            <h3 style="color: var(--primary-color); margin-bottom: 20px;">Office Hours</h3>
                            <div style="color: var(--text-muted); display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                                <span>Mon - Fri:</span> <span>9:00 AM - 8:00 PM</span>
                                <span>Saturday:</span> <span>10:00 AM - 4:00 PM</span>
                                <span>Sunday:</span> <span>By Appointment Only</span>
                            </div>
                        </div>
                    </div>

                    <div class="contact-form">
                        <form action="contact.php" method="POST" class="glass" style="padding: 40px;">
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 10px; font-size: 0.8rem; text-transform: uppercase;">Full Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div>
                                    <label style="display: block; margin-bottom: 10px; font-size: 0.8rem; text-transform: uppercase;">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div>
                                    <label style="display: block; margin-bottom: 10px; font-size: 0.8rem; text-transform: uppercase;">Phone</label>
                                    <input type="tel" name="phone" class="form-control" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 10px; font-size: 0.8rem; text-transform: uppercase;">Your Message</label>
                                <textarea name="message" class="form-control" rows="6" placeholder="How can we assist you?"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%;">Send Inquiry</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
