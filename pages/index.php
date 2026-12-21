<?php
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>
<div class="container-fluid hero d-flex align-items-center justify-content-center text-center text-white"
     style="background:url('assets/img/hero.jpg') center/cover; min-height:70vh;">
    <div>
        <h1 class="display-4">mANC Uganda</h1>
        <p class="lead">Better Antenatal Care in your pocket</p>
        <a href="pages/register.php" class="btn btn-primary btn-lg me-2">Get Started</a>
        <a href="pages/login.php" class="btn btn-outline-light btn-lg">Login</a>
    </div>
</div>
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <i class="bi bi-calendar-check fs-1 text-primary"></i>
                <h5>Book Appointments</h5>
                <p>Schedule your next ANC visit in seconds.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="bi bi-heart-pulse fs-1 text-primary"></i>
                <h5>Danger-sign Alerts</h5>
                <p>Instantly report danger signs to your midwife.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="bi bi-book fs-1 text-primary"></i>
                <h5>Health Education</h5>
                <p>Articles & videos to keep you informed.</p>
            </div>
        </div>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>