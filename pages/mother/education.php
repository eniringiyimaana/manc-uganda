<?php
require_once '../../includes/auth-guard.php'; require_role('mother');
include '../../includes/header.php'; include '../../includes/navbar.php';
?>
<div class="container py-4">
    <h4>Health Education</h4>
    <div id="articleList" class="row g-3"></div>
</div>
<script>
fetch('../../api/article.php?action=list')
  .then(r=>r.json())
  .then(data=>{
     document.getElementById('articleList').innerHTML = data.map(a=>`
       <div class="col-md-6">
         <div class="card h-100">
           <img src="${a.cover_img||'assets/img/article.jpg'}" class="card-img-top" alt="">
           <div class="card-body">
             <h6>${a.title}</h6>
             <p class="small">${a.body.substring(0,100)}…</p>
             <a href="article.php?id=${a.id}" class="btn btn-sm btn-outline-primary">Read more</a>
           </div>
         </div>
       </div>`).join('');
  });
</script>
<?php include '../../includes/footer.php'; ?>