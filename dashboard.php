<?php 
require_once 'header.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <div class="glass-card mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">Dashboard</h2>
                        <p class="text-muted mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
                    </div>
                    <div class="text-end">
                        <p class="text-muted mb-0"><?php echo date('l, F j, Y'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="glass-card h-100">
                <h4 class="mb-3">Profile Status</h4>
                <div class="progress mb-3" style="height: 10px; background: rgba(255,255,255,0.1);">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 75%"></div>
                </div>
                <p class="text-muted small">Your profile is 75% complete. Add a profile picture to reach 100%.</p>
                <button class="btn btn-outline-light btn-sm mt-2">Update Profile</button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card h-100">
                <h4 class="mb-3">Recent Activity</h4>
                <ul class="list-unstyled text-muted">
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Logged in successfully</li>
                    <li class="mb-2"><i class="fas fa-user-edit text-primary me-2"></i> Updated settings</li>
                    <li class="mb-2"><i class="fas fa-envelope text-warning me-2"></i> Email verified</li>
                </ul>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card h-100">
                <h4 class="mb-3">Quick Actions</h4>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary"><i class="fas fa-plus me-2"></i> New Project</button>
                    <button class="btn btn-outline-light"><i class="fas fa-cog me-2"></i> Settings</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
