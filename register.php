<?php
require_once 'includes/db.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email is already registered.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            
            if ($stmt->execute([$name, $email, $hashed_password, $role])) {
                $user_id = $pdo->lastInsertId();
                
                // If sitter, create sitter profile
                if ($role === 'sitter') {
                    $stmt_sitter = $pdo->prepare("INSERT INTO sitters (user_id, hourly_rate) VALUES (?, 15.00)");
                    $stmt_sitter->execute([$user_id]);
                }
                
                $success = 'Registration successful! You can now <a href="login.php">Login</a>.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<section class="section" style="display:flex; justify-content:center; align-items:center; min-height:70vh; padding-top:60px;">
    <div style="background: var(--white); padding: 40px; border-radius: var(--radius); box-shadow: var(--shadow-card); max-width: 500px; width: 100%;">
        <div style="text-align:center; margin-bottom: 30px;">
            <h2 style="font-family: var(--font-display); font-size: 2.2rem; color: var(--charcoal); margin-bottom: 10px;">Join PawsHome 🐾</h2>
            <p style="color: var(--slate); font-size: 0.95rem;">Create an account to adopt your new best friend or offer your services as a trusted pet sitter.</p>
        </div>

        <?php if ($error): ?>
            <div style="background: rgba(200, 96, 60, 0.1); color: var(--terracotta-dark); padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; text-align: center;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div style="background: rgba(45, 74, 62, 0.1); color: var(--forest); padding: 16px; border-radius: 8px; margin-bottom: 20px; font-size: 1rem; text-align: center; border: 1px solid rgba(45, 74, 62, 0.2);">
                <?php echo $success; ?>
            </div>
        <?php else: ?>
            <form action="register.php" method="POST">
                <div style="margin-bottom: 20px;">
                    <label for="name" style="display:block; margin-bottom: 8px; font-weight: 500; color: var(--charcoal); font-size: 0.9rem;">Full Name</label>
                    <input type="text" id="name" name="name" required style="width: 100%; padding: 12px 16px; border: 1px solid rgba(0,0,0,0.1); border-radius: 12px; font-family: var(--font-body); font-size: 1rem; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--terracotta)'" onblur="this.style.borderColor='rgba(0,0,0,0.1)'">
                </div>
                <div style="margin-bottom: 20px;">
                    <label for="email" style="display:block; margin-bottom: 8px; font-weight: 500; color: var(--charcoal); font-size: 0.9rem;">Email Address</label>
                    <input type="email" id="email" name="email" required style="width: 100%; padding: 12px 16px; border: 1px solid rgba(0,0,0,0.1); border-radius: 12px; font-family: var(--font-body); font-size: 1rem; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--terracotta)'" onblur="this.style.borderColor='rgba(0,0,0,0.1)'">
                </div>
                <div style="margin-bottom: 20px;">
                    <label for="password" style="display:block; margin-bottom: 8px; font-weight: 500; color: var(--charcoal); font-size: 0.9rem;">Password</label>
                    <input type="password" id="password" name="password" required style="width: 100%; padding: 12px 16px; border: 1px solid rgba(0,0,0,0.1); border-radius: 12px; font-family: var(--font-body); font-size: 1rem; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--terracotta)'" onblur="this.style.borderColor='rgba(0,0,0,0.1)'">
                </div>
                <div style="margin-bottom: 24px;">
                    <label for="role" style="display:block; margin-bottom: 8px; font-weight: 500; color: var(--charcoal); font-size: 0.9rem;">I want to...</label>
                    <select id="role" name="role" style="width: 100%; padding: 12px 16px; border: 1px solid rgba(0,0,0,0.1); border-radius: 12px; font-family: var(--font-body); font-size: 1rem; outline: none; transition: border 0.3s; background: white; appearance: none; cursor: pointer;" onfocus="this.style.borderColor='var(--terracotta)'" onblur="this.style.borderColor='rgba(0,0,0,0.1)'">
                        <option value="user">Adopt a Pet / Find a Sitter</option>
                        <option value="sitter">Become a Pet Sitter</option>
                    </select>
                </div>
                <button type="submit" style="width: 100%; padding: 14px; background: var(--terracotta); color: var(--white); border: none; border-radius: 100px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: transform 0.3s, box-shadow 0.3s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-hover)'" onmouseout="this.style.transform='none'; this.style.boxShadow='none'">Create Account</button>
            </form>
            <p style="margin-top:24px; text-align: center; color: var(--slate); font-size: 0.95rem;">Already have an account? <a href="login.php" style="color: var(--terracotta); font-weight: 600;">Login here</a></p>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>