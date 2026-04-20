<?php
require_once 'includes/db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sitter_id'])) {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
    
    if (!isset($_SESSION['user_id'])) {
        $message = '<p style="color:red;">You must be logged in to book a sitter. <a href="login.php">Login here</a></p>';
    } else {
        $sitter_id = (int)$_POST['sitter_id'];
        $owner_id = $_SESSION['user_id'];
        
        // Simple default booking for tomorrow
        $start_date = date('Y-m-d', strtotime('+1 day'));
        $end_date = date('Y-m-d', strtotime('+3 days'));
        
        $stmt = $pdo->prepare("INSERT INTO sitter_bookings (owner_id, sitter_id, start_date, end_date) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$owner_id, $sitter_id, $start_date, $end_date])) {
            $message = '<p style="color:green;">Booking request sent successfully! You can track it in your dashboard.</p>';
        }
    }
}

// Fetch Sitters
$query = "SELECT s.id as sitter_id, u.name, u.email, s.experience_years, s.hourly_rate, s.bio 
          FROM sitters s 
          JOIN users u ON s.user_id = u.id";
$stmt = $pdo->query($query);
$sitters = $stmt->fetchAll();
?>
<?php include 'includes/header.php'; ?>

  <!-- ════════ PAGE HEADER ════════ -->
  <div class="page-header" style="background: var(--indigo-soft); padding: 80px 20px; text-align: center;">
    <h1 style="font-family: var(--font-display); font-size: 3rem; color: var(--indigo-deep); margin-bottom: 16px;">Find a <span>Pet Sitter</span> 🏡</h1>
    <p style="color: var(--slate); font-size: 1.1rem; max-width: 600px; margin: 0 auto;">Connect with experienced and loving pet sitters in your area.</p>
  </div>

  <?php if ($message): ?>
    <div style="text-align: center; margin-top: 20px; font-weight: bold; font-size: 1.1rem;">
        <?php echo $message; ?>
    </div>
  <?php endif; ?>

  <section class="section" style="padding-top:60px;">
    <div class="sitters-grid">
      <?php if (count($sitters) > 0): ?>
          <?php foreach ($sitters as $index => $sitter): ?>
              <div class="sitter-card">
                  <?php 
                    $avatars = [
                        'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=600&q=80',
                        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80',
                        'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=600&q=80',
                        'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=600&q=80'
                    ];
                    $avatar = $avatars[$index % count($avatars)];
                  ?>
                  <div class="sitter-avatar" style="background-image:url('<?php echo $avatar; ?>')">
                      <span class="sitter-badge">✅ Verified</span>
                  </div>
                  <div class="sitter-details">
                      <h3><?php echo htmlspecialchars($sitter['name']); ?></h3>
                      <div class="sitter-location">📍 <?php echo (int)$sitter['experience_years']; ?> yrs experience</div>
                      <p style="font-size: 0.9rem; color: var(--slate); margin-bottom: 15px; line-height: 1.4; height: 40px; overflow: hidden;"><?php echo htmlspecialchars($sitter['bio'] ?? 'No bio provided yet.'); ?></p>
                      
                      <div class="sitter-bottom">
                          <div class="sitter-price">$<?php echo number_format($sitter['hourly_rate'], 2); ?> <small>/hr</small></div>
                          <form action="sitters.php" method="POST" style="margin:0;">
                              <input type="hidden" name="sitter_id" value="<?php echo $sitter['sitter_id']; ?>">
                              <button type="submit" class="btn-book" style="border: none; cursor: pointer;">Book Now →</button>
                          </form>
                      </div>
                  </div>
              </div>
          <?php endforeach; ?>
      <?php else: ?>
          <p style="text-align:center; width: 100%; color: var(--muted); font-size: 1.2rem;">No pet sitters available right now. Check back later!</p>
      <?php endif; ?>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>