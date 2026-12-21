<?php
require_once 'config/session.php';
if (isset($_SESSION['user'])) header('Location: dashboard.php');
include 'includes/header.php';
include 'includes/navbar.php';
?>
<div class="container py-5" style="max-width:480px">
    <h4 class="mb-3">Create Account</h4>
    <form id="regForm" class="needs-validation" novalidate>
        <div class="row g-2">
            <div class="col-md-6"><label class="form-label">First Name</label><input name="firstname" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Last Name</label><input name="lastname" class="form-control" required></div>
        </div>
        <div class="mb-3"><label>Phone</label><input type="tel" name="phone" class="form-control" required pattern="[0-9]{10,}"></div>
        <div class="mb-3"><label>Email (optional)</label><input type="email" name="email" class="form-control"></div>
        <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required minlength="6"></div>
        <button class="btn btn-primary w-100">Register</button>
    </form>
</div>
<script>
document.getElementById('regForm').addEventListener('submit', async e=>{
    e.preventDefault();
    const res = await fetch('api/auth.php?action=register',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify(Object.fromEntries(new FormData(e.target)))
    });
    const data = await res.json();
    if(data.success){ alert('Registered! Redirecting…'); location.href='login.php'; }
    else alert(data.error);
});
</script>
<?php include 'includes/footer.php'; ?>