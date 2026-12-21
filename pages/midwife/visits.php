<?php
require_once '../../includes/auth-guard.php'; require_role('midwife');
include '../../includes/header.php'; include '../../includes/navbar.php';
$mid = (int)($_GET['mid'] ?? 0);
?>
<div class="container py-4">
    <h4>ANC Visits</h4>
    <button class="btn btn-sm btn-success mb-3" data-bs-toggle="modal" data-bs-target="#visitModal">Record New Visit</button>
    <table class="table table-sm">
        <thead><tr><th>Date</th><th>BP</th><th>Weight</th><th>FH</th><th>FHR</th><th>Notes</th></tr></thead>
        <tbody id="visitTable"></tbody>
    </table>
</div>

<!-- Record visit modal -->
<div class="modal fade" id="visitModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="visitForm" class="modal-content">
      <div class="modal-header"><h5>Record Visit</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body row g-2">
          <input type="hidden" name="mother_id" value="<?= $mid ?>">
          <div class="col-4"><label>BP Systolic</label><input type="number" name="bp_systolic" class="form-control"></div>
          <div class="col-4"><label>BP Diastolic</label><input type="number" name="bp_diastolic" class="form-control"></div>
          <div class="col-4"><label>Weight (kg)</label><input type="number" step="0.1" name="weight" class="form-control"></div>
          <div class="col-4"><label>Fundal Height</label><input type="number" step="0.1" name="fh" class="form-control"></div>
          <div class="col-4"><label>Foetal HR</label><input type="number" name="fhr" class="form-control"></div>
          <div class="col-12"><label>Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
      </div>
      <div class="modal-footer"><button class="btn btn-primary">Save</button></div>
    </form>
  </div>
</div>

<script>
async function load(){
    const res = await fetch('../../api/visit.php?action=list&mid=<?= $mid ?>');
    const rows = await res.json();
    document.getElementById('visitTable').innerHTML = rows.map(v=>`
      <tr>
        <td>${new Date(v.visit_date).toLocaleDateString()}</td>
        <td>${v.bp_systolic||'—'} / ${v.bp_diastolic||'—'}</td>
        <td>${v.weight||'—'}</td>
        <td>${v.fh||'—'}</td>
        <td>${v.fhr||'—'}</td>
        <td>${v.notes||''}</td>
      </tr>`).join('');
}
load();

document.getElementById('visitForm').addEventListener('submit',async e=>{
    e.preventDefault();
    await fetch('../../api/visit.php?action=save',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify(Object.fromEntries(new FormData(e.target)))
    });
    bootstrap.Modal.getInstance(document.getElementById('visitModal')).hide();
    load();
});
</script>
<?php include '../../includes/footer.php'; ?>