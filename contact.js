//  Fade-up on scroll 
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) e.target.classList.add('visible');
  });
}, { threshold: 0.1 });
document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

//  Navbar scroll shadow 
window.addEventListener('scroll', () => {
  document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 50);
});

//  Envoi formulaire 
function envoyerMessage() {
  const nom     = document.getElementById('nom').value.trim();
  const email   = document.getElementById('email').value.trim();
  const sujet   = document.getElementById('sujet').value.trim();
  const message = document.getElementById('message').value.trim();

  if (!nom || !email || !sujet || !message) {
    alert('Veuillez remplir tous les champs obligatoires.');
    return;
  }

  const toast = document.getElementById('toast');
  toast.style.display = 'block';

  // Reset form
  document.getElementById('nom').value     = '';
  document.getElementById('email').value   = '';
  document.getElementById('sujet').value   = '';
  document.getElementById('message').value = '';

  setTimeout(() => { toast.style.display = 'none'; }, 5000);
}
