<?php require_once 'header.php'; ?>

<div class="container">
    <div class="hero-section">
        <h1 class="hero-title">Secure Authentication<br>Reimagined.</h1>
        <p class="hero-subtitle">
            Experience the next generation of user management. 
            Secure, fast, and beautifully designed for the modern web.
        </p>
        <div class="d-flex justify-content-center gap-3">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn btn-primary btn-lg">Go to Dashboard <i class="fas fa-arrow-right ms-2"></i></a>
            <?php else: ?>
                <a href="register.php" class="btn btn-primary btn-lg">Start Free Trial <i class="fas fa-rocket ms-2"></i></a>
                <a href="login.php" class="btn btn-outline-light btn-lg">Sign In</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4 py-5">
        <div class="col-md-4">
            <div class="glass-card h-100">
                <div class="text-primary mb-3"><i class="fas fa-shield-alt fa-2x"></i></div>
                <h3>Bank-Grade Security</h3>
                <p class="text-muted">Your data is protected with industry-standard encryption and security practices.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card h-100">
                <div class="text-primary mb-3"><i class="fas fa-bolt fa-2x"></i></div>
                <h3>Lightning Fast</h3>
                <p class="text-muted">Optimized for speed and performance, ensuring a smooth user experience.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card h-100">
                <div class="text-primary mb-3"><i class="fas fa-paint-brush fa-2x"></i></div>
                <h3>Modern Design</h3>
                <p class="text-muted">Built with a focus on aesthetics and usability, providing a premium feel.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
