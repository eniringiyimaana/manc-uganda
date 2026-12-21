<?php
require_once '../../includes/auth-guard.php'; require_role('mother');
include '../../includes/header.php'; include '../../includes/navbar.php';
?>
<div class="container py-4">
    <h4>My Appointments</h4>
    <button class="btn btn-sm btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#bookModal">Book New</button>
    <table class="table table-striped">
        <thead><tr><th>Date</th><th>Purpose</th><th>Status</th></tr></thead>
        <tbody id="aptTable"></tbody>
    </table>
</div>

<!-- Book modal -->
<div class="modal fade" id="bookModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="bookForm" class="modal-content">
      <div class="modal-header"><h5>Book Appointment</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
          <label>Date & Time</label><input type="datetime-local" name="date" class="form-control" required>
          <label>Purpose</label><input name="purpose" class="form-control" required>
      </div>
      <div class="modal-footer"><button class="btn btn-primary">Save</button></div>
    </form>
  </div>
</div>

<script>
async function load(){
    const res = await fetch('../../api/appointment.php?action=list');
    const rows = await res.json();
    document.getElementById('aptTable').innerHTML = rows.map(r=>`
      <tr>
        <td>${new Date(r.appointment_date).toLocaleString()}</td>
        <td>${r.purpose}</td>
        <td><span class="badge bg-info">${r.status}</span></td>
      </tr>`).join('');
}
load();

document.getElementById('bookForm').addEventListener('submit',async e=>{
    e.preventDefault();
    await fetch('../../api/appointment.php?action=book',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify(Object.fromEntries(new FormData(e.target)))
    });
    bootstrap.Modal.getInstance(document.getElementById('bookModal')).hide();
    load();
});
</script>
<?php include '../../includes/footer.php'; ?>