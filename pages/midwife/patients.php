<?php
require_once '../../includes/auth-guard.php'; require_role('midwife');
include '../../includes/header.php'; include '../../includes/navbar.php';
?>
<div class="container py-4">
    <h4>My Patients</h4>
    <input id="search" class="form-control mb-3" placeholder="Search by name or phone">
    <table class="table table-hover">
        <thead><tr><th>Name</th><th>Phone</th><th>EDD</th><th>Gravida</th><th>Actions</th></tr></thead>
        <tbody id="ptTable"></tbody>
    </table>
</div>
<script>
async function load(){
    const res = await fetch('../../api/profile.php?action=list');
    const rows = await res.json();
    window.patients = rows;
    render(rows);
}
function render(data){
    document.getElementById('ptTable').innerHTML = data.map(r=>`
      <tr>
        <td>${r.firstname} ${r.lastname}</td>
        <td>${r.phone}</td>
        <td>${r.edd||'—'}</td>
        <td>${r.gravida||'—'}</td>
        <td><a class="btn btn-sm btn-primary" href="visits.php?mid=${r.user_id}">Visits</a></td>
      </tr>`).join('');
}
load();
document.getElementById('search').addEventListener('input',e=>{
   const q=e.target.value.toLowerCase();
   render(window.patients.filter(p=>
        p.firstname.toLowerCase().includes(q) ||
        p.lastname.toLowerCase().includes(q) ||
        p.phone.includes(q)
   ));
});
</script>
<?php include '../../includes/footer.php'; ?>