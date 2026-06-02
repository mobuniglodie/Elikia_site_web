/* PAGE SCRIPTS - ANIMATIONS ET COMPTEURS*/
document.addEventListener('DOMContentLoaded', () => {
  // Scroll Reveal setup
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
  }, { threshold: 0.12 });
  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

  // Navbar background adapt on scroll
  const navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', () => {
    if(navbar) navbar.classList.toggle('scrolled', window.scrollY > 60);
  });

  // Animated numbers incrementation
  function animateCounter(el) {
    const target = parseInt(el.dataset.counter);
    const suffix = el.dataset.suffix || '';
    const duration = 1800;
    const step = target / (duration / 16);
    let val = 0;
    const t = setInterval(() => {
      val += step;
      if (val >= target) { el.textContent = target + suffix; clearInterval(t); }
      else el.textContent = Math.floor(val) + suffix;
    }, 16);
  }

  const counterObs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting && !e.target.dataset.counted) {
        e.target.dataset.counted = '1';
        animateCounter(e.target);
      }
    });
  }, { threshold: 0.5 });
  document.querySelectorAll('[data-counter]').forEach(el => counterObs.observe(el));
});