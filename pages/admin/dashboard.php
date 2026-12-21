require_once '../../includes/auth-guard.php';
require_role('admin');
include '../../includes/header.php';
include '../../includes/navbar.php';

$stats = $pdo->query("SELECT
    (SELECT COUNT(*) FROM users WHERE role='mother') as mothers,
    (SELECT COUNT(*) FROM appointments WHERE status='scheduled') as upcoming,
    (SELECT COUNT(*) FROM visits WHERE DATE(visit_date)=CURDATE()) as today_visits
")->fetch();
?>
<div class="container py-4">
  <h4>Admin Dashboard</h4>
  <div class="row g-3">
      <div class="col-md-4">
          <div class="card text-bg-primary">
              <div class="card-body">
                  <h5><?= $stats['mothers'] ?></h5>
                  <p>Registered Mothers</p>
              </div>
          </div>
      </div>
      <div class="col-md-4">
          <div class="card text-bg-info">
              <div class="card-body">
                  <h5><?= $stats['upcoming'] ?></h5>
                  <p>Upcoming Appointments</p>
              </div>
          </div>
      </div>
      <div class="col-md-4">
          <div class="card text-bg-success">
              <div class="card-body">
                  <h5><?= $stats['today_visits'] ?></h5>
                  <p>Visits Today</p>
              </div>
          </div>
      </div>
  </div>
</div>
<?php include '../../includes/footer.php'; ?>