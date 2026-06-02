/*  C.S ELIKYA - Accueil JS */

document.addEventListener('DOMContentLoaded', () => {

  /* ---- Scroll Reveal ---- */
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
  }, { threshold: 0.12 });
  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));


  /* ---- Navbar shrink on scroll ---- */
  const navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
  });


  /* ---- Animated counters ---- */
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


  /* ---- Hero carousel dots ---- */
  const slides = [
    {
      title: 'Complexe Scolaire ELIKYA',
      sub: 'École privée diocésaine catholique de l\'Archidiocèse de Kinshasa. De la maternelle au secondaire, nous formons les élites de demain avec excellence et valeurs.',
      bg: 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=1400&q=80'
    },
    {
      title: 'Excellence Éducative',
      sub: 'Des programmes rigoureux, des enseignants qualifiés et des infrastructures modernes pour réussir.',
      bg: 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=1400&q=80'
    },
    {
      title: 'Valeurs Catholiques',
      sub: 'Une formation complète intégrant la spiritualité, la discipline et l\'excellence académique depuis 1987.',
      bg: 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=1400&q=80'
    }
  ];

  let currentSlide = 0;
  const heroSection = document.querySelector('.hero-section');
  const heroTitle = document.querySelector('.hero-title');
  const heroSub = document.querySelector('.hero-subtitle');
  const dots = document.querySelectorAll('.hero-dot');

  function goToSlide(i) {
    currentSlide = i;
    heroSection.style.backgroundImage = `url('${slides[i].bg}')`;
    heroTitle.textContent = slides[i].title;
    heroSub.textContent = slides[i].sub;
    dots.forEach((d, idx) => d.classList.toggle('active', idx === i));
  }

  dots.forEach((dot, i) => dot.addEventListener('click', () => goToSlide(i)));

  // Auto-advance
  setInterval(() => goToSlide((currentSlide + 1) % slides.length), 5000);


  /* ---- Active nav link ---- */
  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function () {
      document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
      this.classList.add('active');
    });
  });


  /* ---- Smooth scroll ---- */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function (e) {
      const t = document.querySelector(this.getAttribute('href'));
      if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth' }); }
    });
  });


  /* ---- Tooltip init (Bootstrap) ---- */
  document.querySelectorAll('[data-bs-toggle="tooltip"]')
    .forEach(el => new bootstrap.Tooltip(el));

});
