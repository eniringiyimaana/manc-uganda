// generic bootstrap validation
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})();

// dark mode toggle
const html = document.documentElement;
const toggle = document.createElement('button');
toggle.className='btn btn-sm btn-secondary position-fixed bottom-0 end-0 m-3';
toggle.innerText='🌓';
toggle.onclick=()=>html.setAttribute('data-bs-theme', html.getAttribute('data-bs-theme')=='dark'?'light':'dark');
document.body.appendChild(toggle);