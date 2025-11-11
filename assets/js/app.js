// Simple toast auto-hide + validation
document.addEventListener('DOMContentLoaded', function(){
  const toasts = document.querySelectorAll('.toast');
  toasts.forEach(t => setTimeout(()=> t.remove(), 4500));

  // Booking form client-side validation & toast helper
  const form = document.querySelector('.booking-form');
  if(form){
    form.addEventListener('submit', function(e){
      const name = form.querySelector('[name="name"]').value.trim();
      const email = form.querySelector('[name="email"]').value.trim();
      const phone = form.querySelector('[name="phone"]').value.trim();
      if(!name || !email || !phone){
        e.preventDefault();
        showToast('Please fill name, email and phone.', 'error');
        return false;
      }
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if(!emailPattern.test(email)){
        e.preventDefault();
        showToast('Please enter a valid email address.', 'error');
        return false;
      }
    });
  }

  function showToast(text, type){
    const t = document.createElement('div');
    t.className = 'toast ' + (type==='error' ? 'error' : 'success');
    t.textContent = text;
    document.body.appendChild(t);
    setTimeout(()=> t.remove(), 4500);
  }
});
