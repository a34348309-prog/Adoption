<?php
require_once 'includes/db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pet_id'])) {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    
    if (!isset($_SESSION['user_id'])) {
        $message = '<p style="color:red;">You must be logged in to apply for adoption. <a href="login.php">Login here</a></p>';
    } else {
        $pet_id = (int)$_POST['pet_id'];
        $user_id = $_SESSION['user_id'];
        
        // Check if already applied
        $check = $pdo->prepare("SELECT id FROM adoption_requests WHERE user_id = ? AND pet_id = ?");
        $check->execute([$user_id, $pet_id]);
        if ($check->fetch()) {
            $message = '<p style="color:red;">You have already applied to adopt this pet.</p>';
        } else {
            $stmt = $pdo->prepare("INSERT INTO adoption_requests (user_id, pet_id, message) VALUES (?, ?, 'I would love to adopt this pet.')");
            if ($stmt->execute([$user_id, $pet_id])) {
                $message = '<p style="color:green;">Adoption request sent successfully! You can track it in your dashboard.</p>';
            }
        }
    }
}

// Fetch available pets
$stmt = $pdo->query("SELECT * FROM pets WHERE status = 'available' ORDER BY created_at DESC");
$pets = $stmt->fetchAll();
?>
<?php include 'includes/header.php'; ?>

  <!-- ════════ PAGE HEADER ════════ -->
  <div class="page-header">
    <h1>Adopt a <span>Pet</span> 🐾</h1>
    <p>Browse our wonderful animals and give one of them their forever home. Every pet here is rescue-ready and waiting for you.</p>
  </div>

  <?php if ($message): ?>
    <div style="text-align: center; margin-top: 20px; font-weight: bold; font-size: 1.1rem;">
        <?php echo $message; ?>
    </div>
  <?php endif; ?>

  <!-- ════════ ALL PETS ════════ -->
  <section class="section" style="padding-top:60px;">
    <div class="pets-grid">
      <?php if (count($pets) > 0): ?>
          <?php foreach ($pets as $pet): ?>
              <div class="pet-card">
                  <!-- Generating a random placeholder image per species -->
                  <?php 
                    $img_src = 'https://images.unsplash.com/photo-1543852786-1cf6624b9987?w=600&q=80'; // Default cat
                    if(strtolower($pet['species']) === 'dog') {
                        $img_src = 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=600&q=80';
                    }
                  ?>
                  <div class="pet-img" style="background-image:url('<?php echo $img_src; ?>')">
                      <span class="pet-tag tag-available">Available</span>
                  </div>
                  <div class="pet-info">
                      <h3><?php echo htmlspecialchars($pet['name']); ?></h3>
                      <div class="pet-meta">
                          <span><?php echo (strtolower($pet['species'])=='dog'?'🐕':'🐈'); ?> <?php echo htmlspecialchars($pet['breed']); ?></span>
                          <span>📅 <?php echo (int)$pet['age']; ?> yrs</span>
                      </div>
                      <p style="font-size: 0.9rem; color: var(--slate); margin-bottom: 15px; line-height: 1.4;"><?php echo htmlspecialchars($pet['description']); ?></p>
                      
                      <form action="adopt.php" method="POST">
                          <input type="hidden" name="pet_id" value="<?php echo $pet['id']; ?>">
                          <button type="submit" class="btn-adopt">Adopt <?php echo htmlspecialchars($pet['name']); ?> →</button>
                      </form>
                  </div>
              </div>
          <?php endforeach; ?>
      <?php else: ?>
          <p style="text-align:center; width: 100%; color: var(--muted); font-size: 1.2rem;">No pets available for adoption right now. Check back later!</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- ════════ CTA ════════ -->
  <section class="cta" style="background: var(--terracotta); color: var(--white); text-align: center; padding: 80px 20px; margin-top: 60px;">
    <h2 style="font-family: var(--font-display); font-size: 2.5rem; margin-bottom: 20px;">Can't Find the Right Match?</h2>
    <p style="font-size: 1.1rem; opacity: 0.9; margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">Contact us and we'll help you find the perfect pet for your family and lifestyle.</p>
    <a href="index.php" class="btn-primary" style="background: var(--white); color: var(--terracotta);">Contact Us</a>
  </section>

<?php include 'includes/footer.php'; ?>