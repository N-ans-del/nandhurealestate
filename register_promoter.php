<?php
// register_promoter.php
require_once 'config/db.php';
include 'includes/header.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $pname = trim($_POST['pname']);
    $pemail = trim($_POST['pemail']);
    $pphone = trim($_POST['pphone']);
    $ppass = $_POST['ppass'];
    $paddress = trim($_POST['paddress']);

    if (empty($pname) || empty($pemail) || empty($pphone) || empty($ppass) || empty($paddress)) {
        $error = "All fields are required.";
    } elseif (!filter_var($pemail, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT pid FROM promoters WHERE pemail = ?");
            $stmt->execute([$pemail]);
            if ($stmt->rowCount() > 0) {
                $error = "Email already registered. Please use another email.";
            } else {
                // Insert new promoter
                $hashed_pass = sha1($ppass); // Using SHA1 as per project pattern seen in admin table
                $stmt = $pdo->prepare("INSERT INTO promoters (pname, pemail, pphone, ppass, paddress, pstatus) VALUES (?, ?, ?, ?, ?, 1)");
                if ($stmt->execute([$pname, $pemail, $pphone, $hashed_pass, $paddress])) {
                    $success = "Registration successful! You are now part of our elite promoter network.";
                } else {
                    $error = "Something went wrong. Please try again later.";
                }
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<section class="section" style="padding-top: 150px; min-height: 100vh;">
    <div class="container" style="max-width: 600px;">
        <div class="section-title">
            <h2>Join Our Network</h2>
            <p style="color: var(--text-muted)">Register as an Elite Promoter</p>
            <div class="divider"></div>
        </div>

        <?php if ($error): ?>
            <div class="glass" style="padding: 15px; margin-bottom: 25px; border-color: #ff4d4d; color: #ff4d4d;">
                <i class="fas fa-exclamation-circle" style="margin-right: 10px;"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="glass" style="padding: 15px; margin-bottom: 25px; border-color: var(--primary-color); color: var(--primary-color);">
                <i class="fas fa-check-circle" style="margin-right: 10px;"></i> <?php echo $success; ?>
                <div style="margin-top: 15px;">
                    <a href="promoters.php" class="btn btn-outline" style="padding: 0.5rem 1.5rem; font-size: 0.75rem;">View Promoters</a>
                </div>
            </div>
        <?php else: ?>
            <form action="register_promoter.php" method="POST" class="glass" style="padding: 40px; border-color: rgba(212, 175, 55, 0.2);">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; color: var(--primary-color);">Full Name</label>
                    <input type="text" name="pname" class="form-control" placeholder="Enter your full name" required value="<?php echo isset($_POST['pname']) ? htmlspecialchars($_POST['pname']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; color: var(--primary-color);">Email Address</label>
                    <input type="email" name="pemail" class="form-control" placeholder="Enter your email" required value="<?php echo isset($_POST['pemail']) ? htmlspecialchars($_POST['pemail']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; color: var(--primary-color);">Phone Number</label>
                    <input type="tel" name="pphone" class="form-control" placeholder="Enter your phone number" required value="<?php echo isset($_POST['pphone']) ? htmlspecialchars($_POST['pphone']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; color: var(--primary-color);">Password</label>
                    <input type="password" name="ppass" class="form-control" placeholder="Create a secure password" required>
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 8px; font-size: 0.9rem; color: var(--primary-color);">Office Address</label>
                    <textarea name="paddress" class="form-control" rows="3" placeholder="Enter your office address" required><?php echo isset($_POST['paddress']) ? htmlspecialchars($_POST['paddress']) : ''; ?></textarea>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" name="register" class="btn btn-primary" style="width: 100%;">Create Account</button>
                </div>

                <div style="text-align: center; margin-top: 25px; color: var(--text-muted); font-size: 0.85rem;">
                    Already have an account? <a href="contact.php" style="color: var(--primary-color);">Contact support</a> for access.
                </div>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
