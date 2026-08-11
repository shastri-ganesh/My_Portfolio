/**
 * Modern Cinematic Developer Portfolio JS
 * Features: Three.js Particle System, GSAP Animations, Media Controls, Navigation & Form Handling
 */

document.addEventListener('DOMContentLoaded', () => {
  // Initialize all modules
  initThemeToggle();
  initNavigation();
  initMediaControls();
  initGsapAnimations();
  initContactForm();
});

/* =========================================================================
   1. NAVIGATION MODULE
   ========================================================================= */
function initNavigation() {
  const headerNav = document.querySelector('.header-nav');
  const toggleBtn = document.querySelector('.mobile-menu-toggle');
  const navLinksList = document.querySelector('.nav-links');
  const navLinks = document.querySelectorAll('.nav-links a');
  const sections = document.querySelectorAll('section, .hero-wrapper');
  
  // Mobile Hamburger Menu
  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      toggleBtn.classList.toggle('active');
      navLinksList.classList.toggle('show');
    });
  }
  
  // Close menu when clicking a link
  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      toggleBtn.classList.remove('active');
      navLinksList.classList.remove('show');
    });
  });

  // Smooth scroll click handler
  const scrollIndicator = document.querySelector('.scroll-indicator');
  if (scrollIndicator) {
    scrollIndicator.addEventListener('click', () => {
      const aboutSection = document.getElementById('about');
      if (aboutSection) {
        aboutSection.scrollIntoView({ behavior: 'smooth' });
      }
    });
  }

  // Active section highlighting on scroll
  window.addEventListener('scroll', () => {
    let current = '';
    
    sections.forEach(section => {
      const sectionTop = section.offsetTop;
      const sectionHeight = section.clientHeight;
      // Use 150px offset for better trigger point
      if (window.scrollY >= (sectionTop - 150)) {
        current = section.getAttribute('id') || 'home';
      }
    });

    navLinks.forEach(link => {
      link.classList.remove('active');
      const href = link.getAttribute('href').replace('#', '');
      if (href === current) {
        link.classList.add('active');
      }
    });

    // Make navigation bar slightly more compact on scroll
    if (window.scrollY > 50) {
      headerNav.style.padding = '0 1rem';
      headerNav.style.top = '1rem';
      headerNav.style.background = 'rgba(13, 13, 13, 0.85)';
    } else {
      headerNav.style.padding = '0 1.5rem';
      headerNav.style.top = '1.5rem';
      headerNav.style.background = 'rgba(13, 13, 13, 0.65)';
    }
  });
}

/* =========================================================================
   2. MEDIA CONTROLS MODULE
   ========================================================================= */
function initMediaControls() {
  const bgVideo = document.getElementById('bgVideo');
  const fgVideo = document.getElementById('fgVideo');
  const playPauseBtn = document.getElementById('playPauseBtn');
  const muteBtn = document.getElementById('muteBtn');
  const tapSoundHint = document.getElementById('tapSoundHint');

  if (!bgVideo || !fgVideo) return;

  // Sync playback
  function syncPlayback(isPlaying) {
    if (isPlaying) {
      bgVideo.play().catch(e => console.log('Autoplay blocked: ', e));
      fgVideo.play().catch(e => console.log('Autoplay blocked: ', e));
      if (playPauseBtn) playPauseBtn.innerHTML = `
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="6" y="4" width="4" height="16" rx="1" fill="currentColor"/><rect x="14" y="4" width="4" height="16" rx="1" fill="currentColor"/></svg>
      `;
    } else {
      bgVideo.pause();
      fgVideo.pause();
      if (playPauseBtn) playPauseBtn.innerHTML = `
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="5 3 19 12 5 21 5 3" fill="currentColor"/></svg>
      `;
    }
  }

  // Play/Pause Button handler
  if (playPauseBtn) {
    playPauseBtn.addEventListener('click', () => {
      const isPlaying = !fgVideo.paused;
      syncPlayback(!isPlaying);
    });
  }

  // Mute/Unmute Functionality
  function setMuted(mutedState) {
    fgVideo.muted = mutedState;
    bgVideo.muted = true; // Background is always silent

    if (mutedState) {
      if (muteBtn) muteBtn.innerHTML = `
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 5L6 9H2v6h4l5 4V5z"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg>
      `;
    } else {
      if (muteBtn) muteBtn.innerHTML = `
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 5L6 9H2v6h4l5 4V5z"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
      `;
      // Hide the tap hint immediately if unmuted
      if (tapSoundHint) {
        tapSoundHint.style.opacity = '0';
        setTimeout(() => tapSoundHint.style.display = 'none', 500);
      }
    }
  }

  if (muteBtn) {
    muteBtn.addEventListener('click', () => {
      setMuted(!fgVideo.muted);
    });
  }

  // "Tap for Sound" hint handler
  if (tapSoundHint) {
    tapSoundHint.addEventListener('click', () => {
      setMuted(false);
      syncPlayback(true);
    });

    // Auto-hide hint after 6 seconds
    setTimeout(() => {
      if (tapSoundHint && tapSoundHint.style.opacity !== '0') {
        tapSoundHint.style.opacity = '0';
        setTimeout(() => tapSoundHint.style.display = 'none', 500);
      }
    }, 6000);
  }

  // Trigger autoplay attempt
  document.addEventListener('click', () => {
    // Attempt autoplay if blocked initially
    if (fgVideo.paused) {
      syncPlayback(true);
    }
  }, { once: true });
}

/* =========================================================================
   4. GSAP ENTRANCE & SCROLL TRIGGERS
   ========================================================================= */
function initGsapAnimations() {
  // Register GSAP ScrollTrigger plugin
  gsap.registerPlugin(ScrollTrigger);

  // 1. Initial Page Load Animation Timeline
  const loadTl = gsap.timeline();

  loadTl.fromTo('.status-badge', {
    opacity: 0,
    y: -15
  }, {
    opacity: 1,
    y: 0,
    duration: 1.2,
    ease: 'power3.out'
  });

  loadTl.to('.hero-tagline', {
    opacity: 1,
    y: 0,
    duration: 1.2,
    ease: 'power3.out'
  }, '-=0.9');

  loadTl.to('.hero-title', {
    opacity: 1,
    y: 0,
    duration: 1.5,
    ease: 'power4.out'
  }, '-=0.8');

  loadTl.to('.hero-subtitle', {
    opacity: 1,
    y: 0,
    duration: 1.2,
    ease: 'power3.out'
  }, '-=1.0');

  loadTl.to('.hero-intro', {
    opacity: 1,
    y: 0,
    duration: 1.2,
    ease: 'power3.out'
  }, '-=0.9');

  loadTl.fromTo('.hero-tech-pills span', {
    opacity: 0,
    y: 10
  }, {
    opacity: 1,
    y: 0,
    duration: 0.8,
    stagger: 0.05,
    ease: 'power2.out'
  }, '-=0.8');

  loadTl.fromTo('.hero-actions', {
    opacity: 0,
    y: 15
  }, {
    opacity: 1,
    y: 0,
    duration: 1.0,
    ease: 'power3.out'
  }, '-=0.7');

  loadTl.fromTo('.hero-video-right', {
    opacity: 0,
    scale: 0.94
  }, {
    opacity: 1,
    scale: 1,
    duration: 1.6,
    ease: 'power4.out'
  }, '-=1.5');

  loadTl.fromTo('.header-nav', {
    opacity: 0,
    y: -30
  }, {
    opacity: 1,
    y: 0,
    duration: 1.2,
    ease: 'power3.out'
  }, '-=1.4');

  loadTl.fromTo(['.hero-control-panel', '.tap-sound-hint', '.scroll-indicator'], {
    opacity: 0
  }, {
    opacity: 1,
    duration: 1.2,
    stagger: 0.1
  }, '-=0.8');

  // 2. Scroll Trigger animations for all sections
  const sections = document.querySelectorAll('section');

  sections.forEach(section => {
    const sectionHeader = section.querySelector('.section-header');
    
    // Header Reveal
    if (sectionHeader) {
      gsap.from(sectionHeader, {
        scrollTrigger: {
          trigger: section,
          start: 'top 85%',
          toggleActions: 'play none none none'
        },
        opacity: 0,
        y: 30,
        duration: 1.0,
        ease: 'power2.out'
      });
    }

    // Individual content reveals by card/item
    const cards = section.querySelectorAll('.glow-card, .timeline-item');
    cards.forEach(card => {
      gsap.from(card, {
        scrollTrigger: {
          trigger: card,
          start: 'top 85%',
          toggleActions: 'play none none none'
        },
        opacity: 0,
        y: 40,
        duration: 1.0,
        ease: 'power2.out'
      });
    });
  });

  // Unique parallax effect for hero video column on scroll
  gsap.to('.hero-video-right', {
    scrollTrigger: {
      trigger: '.hero-wrapper',
      start: 'top top',
      end: 'bottom top',
      scrub: true
    },
    y: 80,
    ease: 'none'
  });
}

/* =========================================================================
   5. CONTACT FORM AJAX HANDLER
   ========================================================================= */
function initContactForm() {
  const form = document.getElementById('contactForm');
  if (!form) return;

  const inputs = form.querySelectorAll('.form-input:not([name="website"])');
  const alertBox = document.getElementById('formAlert');
  const submitBtn = form.querySelector('.btn-submit');
  const submitText = document.getElementById('submitText');
  const submitSpinner = document.getElementById('submitSpinner');

  // Clear errors on input focus/type
  inputs.forEach(input => {
    input.addEventListener('input', () => {
      input.classList.remove('is-invalid');
      const errorDiv = document.getElementById(`error-${input.id}`);
      if (errorDiv) {
        errorDiv.textContent = '';
        errorDiv.style.display = 'none';
      }
    });
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();

    // 1. Client-side validation
    let hasError = false;
    
    inputs.forEach(input => {
      const value = input.value.trim();
      const errorDiv = document.getElementById(`error-${input.id}`);
      let errorMessage = '';

      // Reset
      input.classList.remove('is-invalid');
      if (errorDiv) {
        errorDiv.textContent = '';
        errorDiv.style.display = 'none';
      }

      if (input.required && !value) {
        errorMessage = 'This field is required.';
      } else if (input.type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
          errorMessage = 'Please enter a valid email address.';
        }
      } else if (input.id === 'phone' && value) {
        const phoneRegex = /^[0-9\-\+\s\(\)]+$/;
        if (!phoneRegex.test(value)) {
          errorMessage = 'Please enter a valid phone number.';
        }
      }

      if (errorMessage) {
        hasError = true;
        input.classList.add('is-invalid');
        if (errorDiv) {
          errorDiv.textContent = errorMessage;
          errorDiv.style.display = 'block';
        }
      }
    });

    if (hasError) return;

    // 2. Submit Data via AJAX
    submitBtn.disabled = true;
    if (submitText) submitText.textContent = 'Sending...';
    if (submitSpinner) submitSpinner.style.display = 'block';
    
    if (alertBox) {
      alertBox.textContent = '';
      alertBox.className = 'form-alert';
    }

    const formData = new FormData(form);

    fetch('contact.php', {
      method: 'POST',
      body: formData
    })
    .then(async response => {
      const data = await response.json();
      
      if (!response.ok) {
        // Handle validation errors from server
        if (response.status === 422 && data.errors) {
          Object.keys(data.errors).forEach(key => {
            const input = document.getElementById(key);
            const errorDiv = document.getElementById(`error-${key}`);
            if (input) {
              input.classList.add('is-invalid');
            }
            if (errorDiv) {
              errorDiv.textContent = data.errors[key];
              errorDiv.style.display = 'block';
            }
          });
          throw new Error('Please correct the validation errors below.');
        }
        throw new Error(data.message || 'An error occurred while sending message.');
      }
      
      return data;
    })
    .then(data => {
      // Success
      if (alertBox) {
        alertBox.textContent = data.message;
        alertBox.className = 'form-alert success';
        alertBox.style.display = 'block';
      }
      form.reset();
    })
    .catch(error => {
      // Failure
      if (alertBox) {
        alertBox.textContent = error.message;
        alertBox.className = 'form-alert error';
        alertBox.style.display = 'block';
      }
    })
    .finally(() => {
      submitBtn.disabled = false;
      if (submitText) submitText.textContent = 'Send Message';
      if (submitSpinner) submitSpinner.style.display = 'none';
    });
  });
}

/* =========================================================================
   6. THEME TOGGLE MODULE (Light/Dark Mode)
   ========================================================================= */
function initThemeToggle() {
  const themeToggle = document.getElementById('theme-toggle');
  if (!themeToggle) return;

  const sunIcon = themeToggle.querySelector('.sun-icon');
  const moonIcon = themeToggle.querySelector('.moon-icon');

  // Check stored preference
  const savedTheme = localStorage.getItem('portfolio-theme');
  const initialTheme = savedTheme || 'dark';
  
  setTheme(initialTheme);

  themeToggle.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    setTheme(newTheme);
  });

  function setTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('portfolio-theme', theme);
    
    // Toggle icons
    if (theme === 'light') {
      sunIcon.style.display = 'none';
      moonIcon.style.display = 'block';
    } else {
      sunIcon.style.display = 'block';
      moonIcon.style.display = 'none';
    }
  }
}
