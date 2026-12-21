<?php
require_once 'config/session.php';
if (isset($_SESSION['user'])) header('Location: dashboard.php');
include 'includes/header.php';
include 'includes/navbar.php';
?>
<div class="container py-5" style="max-width:420px">
    <h4 class="mb-3">Login</h4>
    <form id="loginForm" class="needs-validation" novalidate>
        <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="tel" name="phone" class="form-control" required pattern="[0-9]{10,}">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required minlength="6">
        </div>
        <button class="btn btn-primary w-100">Login</button>
        <div class="text-center mt-3">New here? <a href="register.php">Register</a></div>
    </form>
</div>
<script>
document.getElementById('loginForm').addEventListener('submit', async e=>{
    e.preventDefault();
    const res = await fetch('api/auth.php?action=login',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body: JSON.stringify(Object.fromEntries(new FormData(e.target)))
    });
    const data = await res.json();
    if(data.success) location.href='dashboard.php';
    else alert(data.error);
});
</script>
<?php include 'includes/footer.php'; ?>