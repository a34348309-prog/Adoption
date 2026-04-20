<?php
require_once 'includes/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if (session_status() === PHP_SESSION_NONE) { session_start(); }
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<section class="section" style="display:flex; justify-content:center; align-items:center; min-height:70vh; padding-top:60px;">
    <div style="background: var(--white); padding: 40px; border-radius: var(--radius); box-shadow: var(--shadow-card); max-width: 450px; width: 100%;">
        <div style="text-align:center; margin-bottom: 30px;">
            <h2 style="font-family: var(--font-display); font-size: 2.2rem; color: var(--charcoal); margin-bottom: 10px;">Welcome Back ✨</h2>
            <p style="color: var(--slate); font-size: 0.95rem;">Login to continue your pet adoption journey or manage your pet sitting appointments.</p>
        </div>

        <?php if ($error): ?>
            <div style="background: rgba(200, 96, 60, 0.1); color: var(--terracotta-dark); padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; text-align: center;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div style="margin-bottom: 20px;">
                <label for="email" style="display:block; margin-bottom: 8px; font-weight: 500; color: var(--charcoal); font-size: 0.9rem;">Email Address</label>
                <input type="email" id="email" name="email" required style="width: 100%; padding: 12px 16px; border: 1px solid rgba(0,0,0,0.1); border-radius: 12px; font-family: var(--font-body); font-size: 1rem; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--terracotta)'" onblur="this.style.borderColor='rgba(0,0,0,0.1)'">
            </div>
            <div style="margin-bottom: 24px;">
                <label for="password" style="display:block; margin-bottom: 8px; font-weight: 500; color: var(--charcoal); font-size: 0.9rem;">Password</label>
                <input type="password" id="password" name="password" required style="width: 100%; padding: 12px 16px; border: 1px solid rgba(0,0,0,0.1); border-radius: 12px; font-family: var(--font-body); font-size: 1rem; outline: none; transition: border 0.3s;" onfocus="this.style.borderColor='var(--terracotta)'" onblur="this.style.borderColor='rgba(0,0,0,0.1)'">
            </div>
            <button type="submit" style="width: 100%; padding: 14px; background: var(--terracotta); color: var(--white); border: none; border-radius: 100px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: transform 0.3s, box-shadow 0.3s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='var(--shadow-hover)'" onmouseout="this.style.transform='none'; this.style.boxShadow='none'">Login</button>
        </form>
        <p style="margin-top:24px; text-align: center; color: var(--slate); font-size: 0.95rem;">Don't have an account? <a href="register.php" style="color: var(--terracotta); font-weight: 600;">Register here</a></p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>