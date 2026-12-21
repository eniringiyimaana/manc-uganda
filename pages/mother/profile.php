<?php
require_once '../../includes/auth-guard.php';
require_role('mother');
include '../../includes/header.php';
include '../../includes/navbar.php';
?>
<div class="container py-4">
  <h4>My ANC Profile</h4>
  <form id="profileForm" class="row g-3">
      <div class="col-md-6">
          <label class="form-label">Husband Name</label>
          <input type="text" name="husband_name" class="form-control">
      </div>
      <div class="col-md-6">
          <label class="form-label">Last Menstrual Period</label>
          <input type="date" name="lmp" class="form-control" required>
      </div>
      <div class="col-md-6">
          <label class="form-label">Gravida</label>
          <input type="number" min="1" max="20" name="gravida" class="form-control">
      </div>
      <div class="col-md-6">
          <label class="form-label">Para</label>
          <input type="number" min="0" max="20" name="para" class="form-control">
      </div>
      <div class="col-12">
          <button class="btn btn-primary">Save</button>
      </div>
  </form>
</div>
<script>
document.getElementById('profileForm').addEventListener('submit',async (e)=>{
   e.preventDefault();
   const res = await fetch('/api/profile.php?action=save',{
       method:'POST',
       headers:{'Content-Type':'application/json'},
       body: JSON.stringify(Object.fromEntries(new FormData(e.target)))
   });
   const data = await res.json();
   alert(data.success?'Saved':'Error');
});
</script>
<?php include '../../includes/footer.php'; ?>