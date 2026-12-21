require_once '../../includes/auth-guard.php'; require_role('admin');
include '../../includes/header.php'; include '../../includes/navbar.php';
?>
<div class="container py-4">
    <h4>System Users</h4>
    <table class="table table-striped">
        <thead><tr><th>Name</th><th>Role</th><th>Phone</th><th>Created</th></tr></thead>
        <tbody id="userTable"></tbody>
    </table>
</div>
<script>
fetch('../../api/user.php?action=list')
  .then(r=>r.json())
  .then(data=>{
     document.getElementById('userTable').innerHTML = data.map(u=>`
       <tr>
         <td>${u.firstname} ${u.lastname}</td>
         <td><span class="badge bg-secondary">${u.role}</span></td>
         <td>${u.phone}</td>
         <td>${new Date(u.created_at).toLocaleDateString()}</td>
       </tr>`).join('');
  });
</script>
<?php include '../../includes/footer.php'; ?>