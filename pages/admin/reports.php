require_once '../../includes/auth-guard.php'; require_role('admin');
include '../../includes/header.php'; include '../../includes/navbar.php';
$stats = $pdo->query("SELECT
    MONTH(created_at) as m, COUNT(*) as regs
    FROM users WHERE role='mother' AND YEAR(created_at)=YEAR(CURDATE())
    GROUP BY m ORDER BY m")->fetchAll();
?>
<div class="container py-4">
    <h4>Reports</h4>
    <canvas id="regChart" height="100"></canvas>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('regChart').getContext('2d');
new Chart(ctx,{
  type:'bar',
  data:{
    labels: <?= json_encode(array_column($stats,'m')) ?>.map(m=>'Month '+m),
    datasets:[{
      label:'New Mothers',
      data: <?= json_encode(array_column($stats,'regs')) ?>,
      backgroundColor:'#0d6efd'
    }]
  }
});
</script>
<?php include '../../includes/footer.php'; ?>