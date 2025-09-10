// script.js
document.addEventListener('DOMContentLoaded', function(){
  const forms = document.querySelectorAll('form.needs-validation');
  Array.prototype.slice.call(forms).forEach(function(form){
    form.addEventListener('submit', function(event){
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });

  const fileInputs = document.querySelectorAll('input[type=file].img-input');
  fileInputs.forEach(function(input){
    input.addEventListener('change', function(){
      const preview = document.getElementById(this.dataset.preview);
      const file = this.files[0];
      if (!file) { preview.style.display='none'; return; }
      if (file.size > 5 * 1024 * 1024) {
        alert('the size bigger than 5mbs');
        this.value = '';
        preview.style.display='none';
        return;
      }
      const reader = new FileReader();
      reader.onload = function(e){ preview.src = e.target.result; preview.style.display='block'; }
      reader.readAsDataURL(file);
    });
  });
});