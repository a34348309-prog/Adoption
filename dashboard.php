<?php
require_once 'includes/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch Adoption Requests
$stmt_adoptions = $pdo->prepare("
    SELECT a.status, a.created_at, p.name as pet_name 
    FROM adoption_requests a 
    JOIN pets p ON a.pet_id = p.id 
    WHERE a.user_id = ?
    ORDER BY a.created_at DESC
");
$stmt_adoptions->execute([$user_id]);
$adoptions = $stmt_adoptions->fetchAll();

// Fetch Sitter Bookings (As an Owner)
$stmt_bookings = $pdo->prepare("
    SELECT b.status, b.start_date, b.end_date, u.name as sitter_name
    FROM sitter_bookings b
    JOIN sitters s ON b.sitter_id = s.id
    JOIN users u ON s.user_id = u.id
    WHERE b.owner_id = ?
    ORDER BY b.created_at DESC
");
$stmt_bookings->execute([$user_id]);
$bookings = $stmt_bookings->fetchAll();

// If user is a Sitter, fetch requests sent TO them
$sitter_requests = [];
if ($role === 'sitter') {
    $stmt_sitter = $pdo->prepare("SELECT id FROM sitters WHERE user_id = ?");
    $stmt_sitter->execute([$user_id]);
    $sitter_profile = $stmt_sitter->fetch();
    
    if ($sitter_profile) {
        $stmt_requests = $pdo->prepare("
            SELECT b.status, b.start_date, b.end_date, u.name as owner_name
            FROM sitter_bookings b
            JOIN users u ON b.owner_id = u.id
            WHERE b.sitter_id = ?
            ORDER BY b.created_at DESC
        ");
        $stmt_requests->execute([$sitter_profile['id']]);
        $sitter_requests = $stmt_requests->fetchAll();
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="page-header" style="background: var(--cream-deep); padding: 60px 20px; text-align: center; border-bottom: 1px solid rgba(0,0,0,0.05);">
    <h2 style="font-family: var(--font-display); font-size: 2.5rem; color: var(--forest-deep); margin-bottom: 10px;">Welcome Back, <?php echo htmlspecialchars($_SESSION['name']); ?> ✨</h2>
    <p style="color: var(--slate); font-size: 1.1rem;">Manage your adoption requests and sitter bookings in one place.</p>
</div>

<section class="section" style="max-width: 1000px; margin: 0 auto; padding-top: 40px;">

    <!-- Adoptions Section -->
    <div style="background: var(--white); border-radius: var(--radius); padding: 30px; box-shadow: var(--shadow-card); margin-bottom: 40px;">
        <h3 style="font-family: var(--font-display); font-size: 1.8rem; color: var(--charcoal); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">🐾 Your Adoption Applications</h3>
        <?php if (count($adoptions) > 0): ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: separate; border-spacing: 0; min-width: 600px;">
                    <thead>
                        <tr style="background: var(--cream); text-align: left;">
                            <th style="padding: 16px; color: var(--charcoal); font-weight: 600; border-radius: 8px 0 0 8px;">Pet Name</th>
                            <th style="padding: 16px; color: var(--charcoal); font-weight: 600;">Date Applied</th>
                            <th style="padding: 16px; color: var(--charcoal); font-weight: 600; border-radius: 0 8px 8px 0;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($adoptions as $req): ?>
                        <tr style="border-bottom: 1px solid rgba(0,0,0,0.05); transition: background 0.2s;" onmouseover="this.style.background='var(--cream)'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 16px; border-bottom: 1px solid rgba(0,0,0,0.05); font-weight: 500;"><?php echo htmlspecialchars($req['pet_name']); ?></td>
                            <td style="padding: 16px; border-bottom: 1px solid rgba(0,0,0,0.05); color: var(--slate);"><?php echo date('M d, Y', strtotime($req['created_at'])); ?></td>
                            <td style="padding: 16px; border-bottom: 1px solid rgba(0,0,0,0.05);">
                                <span style="display: inline-block; padding: 6px 12px; border-radius: 100px; font-size: 0.85rem; font-weight: 600; text-transform: capitalize; 
                                <?php echo strtolower($req['status']) === 'approved' ? 'background: #e1efe8; color: var(--forest);' : (strtolower($req['status']) === 'rejected' ? 'background: rgba(200, 96, 60, 0.1); color: var(--terracotta-dark);' : 'background: rgba(0,0,0,0.05); color: var(--charcoal);'); ?>">
                                    <?php echo $req['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 40px 20px; background: var(--cream); border-radius: 12px;">
                <p style="color: var(--muted); font-size: 1.1rem; margin-bottom: 15px;">You haven't applied to adopt any pets yet.</p>
                <a href="adopt.php" class="btn-primary" style="display: inline-block; background: var(--terracotta); color: var(--white); padding: 10px 20px; border-radius: 100px; font-weight: 600;">Browse Pets</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sitter Bookings Section -->
    <div style="background: var(--white); border-radius: var(--radius); padding: 30px; box-shadow: var(--shadow-card); margin-bottom: 40px;">
        <h3 style="font-family: var(--font-display); font-size: 1.8rem; color: var(--charcoal); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">📅 Your Sitter Bookings</h3>
        <?php if (count($bookings) > 0): ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: separate; border-spacing: 0; min-width: 600px;">
                    <thead>
                        <tr style="background: var(--indigo-soft); text-align: left;">
                            <th style="padding: 16px; color: var(--indigo-deep); font-weight: 600; border-radius: 8px 0 0 8px;">Sitter Name</th>
                            <th style="padding: 16px; color: var(--indigo-deep); font-weight: 600;">Dates</th>
                            <th style="padding: 16px; color: var(--indigo-deep); font-weight: 600; border-radius: 0 8px 8px 0;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($bookings as $book): ?>
                        <tr style="transition: background 0.2s;" onmouseover="this.style.background='var(--cream)'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 16px; border-bottom: 1px solid rgba(0,0,0,0.05); font-weight: 500;"><?php echo htmlspecialchars($book['sitter_name']); ?></td>
                            <td style="padding: 16px; border-bottom: 1px solid rgba(0,0,0,0.05); color: var(--slate);"><?php echo date('M d', strtotime($book['start_date'])) . ' - ' . date('M d, Y', strtotime($book['end_date'])); ?></td>
                            <td style="padding: 16px; border-bottom: 1px solid rgba(0,0,0,0.05);">
                                <span style="display: inline-block; padding: 6px 12px; border-radius: 100px; font-size: 0.85rem; font-weight: 600; text-transform: capitalize; background: rgba(0,0,0,0.05); color: var(--charcoal);">
                                    <?php echo $book['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 40px 20px; background: var(--cream); border-radius: 12px;">
                <p style="color: var(--muted); font-size: 1.1rem; margin-bottom: 15px;">You haven't booked any sitters yet.</p>
                <a href="sitters.php" class="btn-primary" style="display: inline-block; background: var(--indigo-deep); color: var(--white); padding: 10px 20px; border-radius: 100px; font-weight: 600;">Find a Sitter</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sitter Requests Section -->
    <?php if ($role === 'sitter'): ?>
    <div style="background: var(--white); border-radius: var(--radius); padding: 30px; box-shadow: var(--shadow-card); margin-bottom: 40px; border: 2px solid var(--forest);">
        <h3 style="font-family: var(--font-display); font-size: 1.8rem; color: var(--forest); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">🔔 Requests from Pet Owners</h3>
        <?php if (count($sitter_requests) > 0): ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: separate; border-spacing: 0; min-width: 600px;">
                    <thead>
                        <tr style="background: #e1efe8; text-align: left;">
                            <th style="padding: 16px; color: var(--forest-deep); font-weight: 600; border-radius: 8px 0 0 8px;">Owner Name</th>
                            <th style="padding: 16px; color: var(--forest-deep); font-weight: 600;">Dates Required</th>
                            <th style="padding: 16px; color: var(--forest-deep); font-weight: 600; border-radius: 0 8px 8px 0;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($sitter_requests as $req): ?>
                        <tr style="transition: background 0.2s;" onmouseover="this.style.background='var(--cream)'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 16px; border-bottom: 1px solid rgba(0,0,0,0.05); font-weight: 500;"><?php echo htmlspecialchars($req['owner_name']); ?></td>
                            <td style="padding: 16px; border-bottom: 1px solid rgba(0,0,0,0.05); color: var(--slate);"><?php echo date('M d', strtotime($req['start_date'])) . ' - ' . date('M d, Y', strtotime($req['end_date'])); ?></td>
                            <td style="padding: 16px; border-bottom: 1px solid rgba(0,0,0,0.05);">
                                <span style="display: inline-block; padding: 6px 12px; border-radius: 100px; font-size: 0.85rem; font-weight: 600; text-transform: capitalize; background: rgba(0,0,0,0.05); color: var(--charcoal);">
                                    <?php echo $req['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 40px 20px; background: var(--cream); border-radius: 12px;">
                <p style="color: var(--muted); font-size: 1.1rem;">You don't have any booking requests yet.</p>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</section>

<?php include 'includes/footer.php'; ?>