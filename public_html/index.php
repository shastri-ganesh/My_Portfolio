<?php
/**
 * Cinematic Developer Portfolio
 * Developer: Ganesh Bijapurkar
 * Tech Stack: PHP, HTML, CSS, JavaScript, GSAP
 */
require_once __DIR__ . '/includes/csrf.php';

// Record the time the page loaded to prevent instant bot form submissions
$_SESSION['form_load_time'] = time();
$csrfToken = get_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ganesh Bijapurkar | Cinematic Developer Portfolio</title>
  <meta name="description" content="Cinematic portfolio of Ganesh Bijapurkar - Creative Full Stack Developer, AI Enthusiast, and Problem Solver. Interactive 3D design and premium motion graphics.">
  
  <!-- CSS Stylesheet -->
  <link rel="stylesheet" href="assets/css/styles.css?v=<?php echo filemtime(__DIR__ . '/assets/css/styles.css'); ?>">
</head>
<body>

  <!-- Floating Navigation Bar -->
  <nav class="header-nav">
    <div class="nav-logo">
      GANESH<span>.</span>
    </div>
    <ul class="nav-links">
      <li><a href="#home" class="active">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#skills">Skills</a></li>
      <li><a href="#projects">Projects</a></li>
      <li><a href="#certifications">Certificates</a></li>
      <li><a href="#experience">Timeline</a></li>
      <li><a href="#contact">Contact</a></li>
      <li><a href="assets/Ganesh_Resume.pdf" target="_blank" style="color: var(--accent-primary); border: 1px solid rgba(255, 138, 61, 0.3); border-radius: 12px; padding: 0.3rem 0.6rem;">Resume</a></li>
    </ul>
    <div class="nav-actions" style="display: flex; align-items: center; gap: 0.5rem;">
      <button id="theme-toggle" class="theme-toggle-btn" aria-label="Toggle Theme" style="background: none; border: none; color: var(--text-primary); cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0.5rem; border-radius: 50%; width: 36px; height: 36px; transition: var(--transition-fast);">
        <!-- Sun icon -->
        <svg class="sun-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        <!-- Moon icon -->
        <svg class="moon-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
      </button>
      <button class="mobile-menu-toggle" aria-label="Toggle Navigation Menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </nav>

  <!-- Fullscreen Sticky Hero Section -->
  <header id="home" class="hero-wrapper">

    <div class="hero-container">
      <!-- Left Column: Landing Content -->
      <div class="hero-content-left">
        <div class="status-badge"><span class="badge-dot"></span> Open to Work</div>
        <p class="hero-tagline">Creative Developer</p>
        <h1 class="hero-title">
          <span class="first-name">GANESH</span>
          <span class="last-name">BIJAPURKAR</span>
        </h1>
        <p class="hero-subtitle">Full Stack Developer • AI Enthusiast • Problem Solver</p>
        <p class="hero-intro">
          Key focus areas include requirement analysis, process improvement, data handling, and designing efficient real-time applications using strong programming and database fundamentals.
        </p>

        <!-- Tech tags pills -->
        <div class="hero-tech-pills">
          <span>Python</span>
          <span>HTML</span>
          <span>CSS</span>
          <span>JavaScript</span>
          <span>PHP</span>
          <span>MySQL</span>
        </div>

        <!-- Action buttons -->
        <div class="hero-actions">
          <a href="#projects" class="btn-link primary">View Projects</a>
          <a href="assets/Ganesh_Resume.pdf" target="_blank" class="btn-link secondary">Download Resume &gt;</a>
        </div>
      </div>

      <!-- Right Column: Video Container -->
      <div class="hero-video-right">
        <div class="video-frame-wrapper">
          <!-- Ambient Blurred Background Video -->
          <video id="bgVideo" class="bg-video-blur" autoplay loop muted playsinline preload="auto">
            <source src="assets/videos/hero-fg.mp4" type="video/mp4">
          </video>
          <!-- Crisp Foreground Video -->
          <video id="fgVideo" class="fg-video" autoplay loop muted playsinline preload="auto">
            <source src="assets/videos/hero-fg.mp4" type="video/mp4">
          </video>
          
          <!-- Glassmorphic Media Control Panel overlay inside video frame -->
          <div class="hero-control-panel">
            <button id="playPauseBtn" class="control-btn" aria-label="Play or Pause Video">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="6" y="4" width="4" height="16" rx="1" fill="currentColor"/><rect x="14" y="4" width="4" height="16" rx="1" fill="currentColor"/></svg>
            </button>
            <button id="muteBtn" class="control-btn" aria-label="Mute or Unmute Video">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 5L6 9H2v6h4l5 4V5z"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg>
            </button>
          </div>

          <!-- Mute Hint Notification inside video frame -->
          <div id="tapSoundHint" class="tap-sound-hint">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H2v6h4l5 4V5z"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
            <span>Tap for Sound</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
      <div class="scroll-mouse">
        <div class="scroll-wheel"></div>
      </div>
    </div>
  </header>

  <!-- About Section -->
  <section id="about" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tagline">Overview</span>
        <h2 class="section-title">Who I Am</h2>
      </div>

      <div class="about-grid">
        <!-- Profile details -->
        <div class="about-left">
          <div class="profile-card glow-card">
            <div class="profile-frame">
              <img src="assets/images/profile.jpg" class="profile-image" alt="Ganesh Bijapurkar Profile Picture">
            </div>
            <h3 class="profile-name">Ganesh Bijapurkar</h3>
            <p class="profile-title">Software Engineer</p>
            <div class="profile-details">
              <div class="profile-item">
                <span class="profile-label">Based in:</span>
                <span class="profile-value">Hyderabad, India</span>
              </div>
              <div class="profile-item">
                <span class="profile-label">Email:</span>
                <span class="profile-value">ganeshbijapurkar@gmail.com</span>
              </div>
              <div class="profile-item">
                <span class="profile-label">Education:</span>
                <span class="profile-value">B.Tech IT (2022–2026)</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Career goals and background -->
        <div class="about-right">
          <div class="about-card glow-card">
            <p class="about-text">
              <strong>Professional Summary:</strong> Key focus areas include requirement analysis, process improvement, data handling, and designing efficient real-time applications using strong programming and database fundamentals.
            </p>
            <p class="about-text">
              I am an aspiring <strong>Full Stack Developer</strong> and <strong>AI Enthusiast</strong>. Currently pursuing my engineering degree, I focus on the synergy between efficient algorithms, secure systems, and highly responsive modern user experiences.
            </p>
            
            <div class="grid-cards-sub">
              <div class="sub-card glow-card">
                <h3>Backend & Systems</h3>
                <p>Developing secure database integrations, query optimization, and structured PHP backends with OOP principles.</p>
              </div>
              <div class="sub-card glow-card">
                <h3>IoT & Automation</h3>
                <p>Connecting hardware sensors and microcontrollers with Python algorithms to create real-time safety solutions.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Skills Section -->
  <section id="skills" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tagline">My Arsenal</span>
        <h2 class="section-title">Technical Expertise</h2>
      </div>

      <div class="skills-grid">
        <!-- Programming Languages Card -->
        <div class="skill-card glow-card">
          <div class="skill-header">
            <div class="skill-icon-wrapper">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
            </div>
            <h3 class="skill-category-title">Languages</h3>
          </div>
          <ul class="skill-list">
            <li class="skill-item">Python</li>
            <li class="skill-item">Java</li>
          </ul>
        </div>

        <!-- Web Technologies Card -->
        <div class="skill-card glow-card">
          <div class="skill-header">
            <div class="skill-icon-wrapper">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
            </div>
            <h3 class="skill-category-title">Web Tech</h3>
          </div>
          <ul class="skill-list">
            <li class="skill-item">HTML5</li>
            <li class="skill-item">CSS3</li>
            <li class="skill-item">JavaScript (ES6+)</li>
            <li class="skill-item">PHP</li>
            <li class="skill-item">GSAP</li>
          </ul>
        </div>

        <!-- Databases Card -->
        <div class="skill-card glow-card">
          <div class="skill-header">
            <div class="skill-icon-wrapper">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"/></svg>
            </div>
            <h3 class="skill-category-title">Databases</h3>
          </div>
          <ul class="skill-list">
            <li class="skill-item">MySQL</li>
            <li class="skill-item">CRUD Operations</li>
            <li class="skill-item">Query Design</li>
          </ul>
        </div>

        <!-- Data & Tools Card -->
        <div class="skill-card glow-card">
          <div class="skill-header">
            <div class="skill-icon-wrapper">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
            </div>
            <h3 class="skill-category-title">Tools & Data</h3>
          </div>
          <ul class="skill-list">
            <li class="skill-item">GitHub</li>
            <li class="skill-item">VS Code</li>
            <li class="skill-item">Figma</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Projects Section -->
  <section id="projects" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tagline">Showcase</span>
        <h2 class="section-title">Featured Projects</h2>
      </div>

      <div class="projects-grid">
        <!-- Project 1: E-Canteen Management System -->
        <div class="project-card glow-card">
          <div class="project-img-wrapper">
            <img src="assets/images/project-cafeteria.png" class="project-img" alt="NNRG Cafeteria Application Screen Mockup">
            <div class="project-card-overlay"></div>
          </div>
          <div class="project-content">
            <h3 class="project-title">E-Canteen Management System</h3>
            <p class="project-description">
              A live cafeteria pre-ordering and management application. Minimizes queues, digitalizes order tracking, and streamlines canteen operations for students. Hosted live on Hostinger.
            </p>
            <ul class="project-tech-list">
              <li class="project-tech-tag">HTML/CSS</li>
              <li class="project-tech-tag">JavaScript</li>
              <li class="project-tech-tag">PHP</li>
              <li class="project-tech-tag">MySQL</li>
              <li class="project-tech-tag">Hostinger</li>
            </ul>
            <div class="project-links">
              <a href="http://nnrgcafeteria.in" target="_blank" class="btn-link primary">Live Demo</a>
              <a href="#" class="btn-link secondary">GitHub</a>
            </div>
          </div>
        </div>

        <!-- Project 2: rracres.in – Freelance Real Estate Platform -->
        <div class="project-card glow-card">
          <div class="project-img-wrapper">
            <img src="assets/images/project-realestate.jpg" class="project-img" alt="rracres.in Real Estate Site Screen Mockup">
            <div class="project-card-overlay"></div>
          </div>
          <div class="project-content">
            <h3 class="project-title">rracres.in — Real Estate Portal</h3>
            <p class="project-description">
              A dynamic real estate portal developed for a client as a freelance project. Features advanced property search, listing management, custom filters, and a modern, high-performance responsive layout.
            </p>
            <ul class="project-tech-list">
              <li class="project-tech-tag">HTML/CSS</li>
              <li class="project-tech-tag">JavaScript</li>
              <li class="project-tech-tag">PHP</li>
              <li class="project-tech-tag">MySQL</li>
              <li class="project-tech-tag">Freelance</li>
            </ul>
            <div class="project-links">
              <a href="https://rracres.in" target="_blank" class="btn-link primary">Live Demo</a>
              <a href="#" class="btn-link secondary">Details</a>
            </div>
          </div>
        </div>

        <!-- Project 3: AI-Powered HR Department Multi Agent System -->
        <div class="project-card glow-card">
          <div class="project-img-wrapper">
            <img src="assets/images/project-hr.png" class="project-img" alt="AI-Powered HR Department Screen Mockup">
            <div class="project-card-overlay"></div>
          </div>
          <div class="project-content">
            <h3 class="project-title">AI-Powered HR Department</h3>
            <p class="project-description">
              An advanced multi-agent HR system that automates CV screening, schedules interviews, and handles queries using AI orchestration. Integrated with secure workflow automation.
            </p>
            <ul class="project-tech-list">
              <li class="project-tech-tag">N8n Automation</li>
              <li class="project-tech-tag">Firebase</li>
              <li class="project-tech-tag">AI Agents</li>
            </ul>
            <div class="project-links">
              <a href="#" class="btn-link primary">System Demo</a>
              <a href="#" class="btn-link secondary">GitHub</a>
            </div>
          </div>
        </div>

        <!-- Project 4: IoT-Based Anti-Accident Sensor System -->
        <div class="project-card glow-card">
          <div class="project-img-wrapper">
            <img src="assets/images/project-sensor.png" class="project-img" alt="IoT Accident Avoidance Sensor System Visual Mockup">
            <div class="project-card-overlay"></div>
          </div>
          <div class="project-content">
            <h3 class="project-title">IoT Anti-Accident Sensor</h3>
            <p class="project-description">
              An IoT safety solution designed to detect physical obstacles at railway crossings and prevent collisions. Employs hardware infrared sensors integrated with Python logic for real-time alert dispatch.
            </p>
            <ul class="project-tech-list">
              <li class="project-tech-tag">Arduino</li>
              <li class="project-tech-tag">IR Sensors</li>
              <li class="project-tech-tag">Python</li>
            </ul>
            <div class="project-links">
              <a href="#" class="btn-link primary">System Demo</a>
              <a href="#" class="btn-link secondary">GitHub</a>
            </div>
          </div>
        </div>

        <!-- Project 5: Agri-AI – Crop Prediction System -->
        <div class="project-card glow-card">
          <div class="project-img-wrapper">
            <img src="assets/images/project-agritime.png" class="project-img" alt="Agri-AI Crop Prediction Dashboard Screen Mockup">
            <div class="project-card-overlay"></div>
          </div>
          <div class="project-content">
            <h3 class="project-title">Agri-AI Crop Prediction</h3>
            <p class="project-description">
              A predictive Machine Learning model that recommends suitable crop categories for cultivation by analyzing soil components and climate conditions (humidity, rainfall, temperature).
            </p>
            <ul class="project-tech-list">
              <li class="project-tech-tag">Python</li>
              <li class="project-tech-tag">Machine Learning</li>
              <li class="project-tech-tag">Data Analysis</li>
            </ul>
            <div class="project-links">
              <a href="#" class="btn-link primary">ML Demo</a>
              <a href="#" class="btn-link secondary">GitHub</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Certifications Section -->
  <section id="certifications" class="section animate-on-scroll">
    <div class="container">
      <div class="section-header">
        <span class="section-tagline">Credentials</span>
        <h2 class="section-title">Certifications</h2>
      </div>

      <div class="certifications-grid">
        <!-- Certificate 1: AI Workshop -->
        <div class="certification-card glow-card animate-on-scroll">
          <div class="cert-icon-wrapper">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
          </div>
          <div class="cert-content">
            <h3 class="cert-title">AI Workshop</h3>
            <p class="cert-issuer">BITS Hyderabad</p>
            <p class="cert-desc">Hands-on workshop exploring artificial intelligence concepts, neural network architectures, and dynamic ML workflows.</p>
            <div class="cert-footer">
              <a href="Certifications/BITS-HYD-Ai-Workshop.pdf" target="_blank" class="btn-link primary">View Certificate</a>
            </div>
          </div>
        </div>

        <!-- Certificate 2: Data Analytics -->
        <div class="certification-card glow-card animate-on-scroll">
          <div class="cert-icon-wrapper">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83M22 12A10 10 0 0 0 12 2v10z"/></svg>
          </div>
          <div class="cert-content">
            <h3 class="cert-title">Data Analytics</h3>
            <p class="cert-issuer">Infosys Springboard</p>
            <p class="cert-desc">Comprehensive training in data manipulation, descriptive statistics, visualization techniques, and predictive data modeling.</p>
            <div class="cert-footer">
              <a href="Certifications/Data-Analytics-Infosys.pdf" target="_blank" class="btn-link primary">View Certificate</a>
            </div>
          </div>
        </div>

        <!-- Certificate 3: MySQL Database -->
        <div class="certification-card glow-card animate-on-scroll">
          <div class="cert-icon-wrapper">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"/></svg>
          </div>
          <div class="cert-content">
            <h3 class="cert-title">MySQL Database</h3>
            <p class="cert-issuer">Infosys Springboard</p>
            <p class="cert-desc">Advanced database management system training covering query optimization, indexing strategies, complex joins, and schema designs.</p>
            <div class="cert-footer">
              <a href="Certifications/MY-SQL-INFOSYS.pdf" target="_blank" class="btn-link primary">View Certificate</a>
            </div>
          </div>
        </div>

        <!-- Certificate 4: Mobile Application Development -->
        <div class="certification-card glow-card animate-on-scroll">
          <div class="cert-icon-wrapper">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
          </div>
          <div class="cert-content">
            <h3 class="cert-title">Mobile App Development</h3>
            <p class="cert-issuer">BITS Hyderabad</p>
            <p class="cert-desc">Practical session on cross-platform mobile application development, covering interface layout design, state lifecycle management, and API integrations.</p>
            <div class="cert-footer">
              <a href="Certifications/Mobile-Appln-workshop-BITS.pdf" target="_blank" class="btn-link primary">View Certificate</a>
            </div>
          </div>
        </div>

        <!-- Certificate 5: Power BI -->
        <div class="certification-card glow-card animate-on-scroll">
          <div class="cert-icon-wrapper">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
          </div>
          <div class="cert-content">
            <h3 class="cert-title">Power BI</h3>
            <p class="cert-issuer">Infosys Springboard</p>
            <p class="cert-desc">Professional dashboarding and reports creation, detailing data transformation, interactive visualization matrices, and analytical reports deployment.</p>
            <div class="cert-footer">
              <a href="Certifications/POWER-BI.pdf" target="_blank" class="btn-link primary">View Certificate</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Experience & Education Section -->
  <section id="experience" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tagline">My Journey</span>
        <h2 class="section-title">Timeline</h2>
      </div>

      <div class="timeline-wrapper">
        <!-- Item 1: B.Tech -->
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-card glow-card">
            <span class="timeline-date">2022 - 2026</span>
            <h3 class="timeline-role">B.Tech in Information Technology — 7.62 CGPA</h3>
            <p class="timeline-org">Nalla Narsimha Reddy Group of Institutions, Hyderabad</p>
            <div class="timeline-details">
              <ul>
                <li>Active focus on Database Management Systems, Data Structures, OOP, and Web Technologies.</li>
                <li>Presented innovative technical projects at engineering symposiums.</li>
                <li>Participated in BITS Hyderabad Hackathon events.</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Item 2: Palo Alto Cybersecurity Virtual Internship -->
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-card glow-card">
            <span class="timeline-date">Jul 2024 - Sep 2024</span>
            <h3 class="timeline-role">Palo Alto Cybersecurity Virtual Intern</h3>
            <p class="timeline-org">EduSkills Foundation</p>
            <div class="timeline-details">
              <ul>
                <li>Gained functional insight into threat intelligence, network firewalls, and data threat vectors.</li>
                <li>Acquired skills in risk assessment and proactive network intrusion security.</li>
                <li>Achieved official Palo Alto Cybersecurity Virtual Internship credentials.</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Item 3: Intermediate Education -->
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-card glow-card">
            <span class="timeline-date">2020 - 2022</span>
            <h3 class="timeline-role">Intermediate (MPC) — 72%</h3>
            <p class="timeline-org">Indrani Junior College</p>
            <div class="timeline-details">
              <ul>
                <li>Specialized coursework in Mathematics, Physics, and Chemistry.</li>
                <li>Built a logical analytical base crucial for core software programming.</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Item 4: SSC Education -->
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-card glow-card">
            <span class="timeline-date">Graduated 2020</span>
            <h3 class="timeline-role">SSC Secondary School Education — 90%</h3>
            <p class="timeline-org">Sagar Grammar High School, Uppal</p>
            <div class="timeline-details">
              <ul>
                <li>Consistently excelled in Science and Mathematics, laying the groundwork for engineering studies.</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Item 5: Achievements & Activities -->
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-card glow-card">
            <span class="timeline-date">Hackathons & Extra-Curriculars</span>
            <h3 class="timeline-role">Hackathon Participant & Symposia Speaker</h3>
            <p class="timeline-org">Smart India Hackathon (SIH) & BITS Hackathon</p>
            <div class="timeline-details">
              <ul>
                <li>Participated in national level Smart India Hackathon (SIH) events.</li>
                <li>Spearheaded IoT and ML system demonstrations before panel judges.</li>
                <li>Exhibited strong team cooperation and software debugging capabilities.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tagline">Get In Touch</span>
        <h2 class="section-title">Start A Conversation</h2>
      </div>

      <div class="contact-grid">
        <!-- Contact details -->
        <div class="contact-info">
          <div class="contact-card-info glow-card">
            <div class="info-item">
              <div class="info-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              </div>
              <div class="info-text">
                <h4>Email</h4>
                <p>ganeshbijapurkar@gmail.com</p>
              </div>
            </div>

            <div class="info-item">
              <div class="info-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
              </div>
              <div class="info-text">
                <h4>LinkedIn</h4>
                <p>linkedin.com/in/ganesh-bijapurkar</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact form -->
        <div class="contact-form-wrapper">
          <div class="contact-form-card glow-card">
            <div id="formAlert" class="form-alert"></div>
            
            <form id="contactForm" novalidate>
              <!-- CSRF Security Token -->
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
              
              <!-- Honeypot spam prevention field (hidden from screen) -->
              <div style="display: none;">
                <label for="website">Leave this blank</label>
                <input type="text" name="website" id="website" autocomplete="off">
              </div>

              <div class="form-grid">
                <div class="form-group">
                  <label for="name" class="form-label">Full Name *</label>
                  <input type="text" name="name" id="name" class="form-input" required placeholder="Ganesh Bijapurkar">
                  <div id="error-name" class="error-message"></div>
                </div>

                <div class="form-group">
                  <label for="email" class="form-label">Email Address *</label>
                  <input type="email" name="email" id="email" class="form-input" required placeholder="name@domain.com">
                  <div id="error-email" class="error-message"></div>
                </div>

                <div class="form-group">
                  <label for="phone" class="form-label">Phone Number</label>
                  <input type="tel" name="phone" id="phone" class="form-input" placeholder="+91 XXXXX XXXXX">
                  <div id="error-phone" class="error-message"></div>
                </div>

                <div class="form-group">
                  <label for="company" class="form-label">Company</label>
                  <input type="text" name="company" id="company" class="form-input" placeholder="Organization name">
                  <div id="error-company" class="error-message"></div>
                </div>

                <div class="form-group full-width">
                  <label for="subject" class="form-label">Subject *</label>
                  <input type="text" name="subject" id="subject" class="form-input" required placeholder="Project Inquiry / Collaboration opportunity">
                  <div id="error-subject" class="error-message"></div>
                </div>

                <div class="form-group full-width">
                  <label for="message" class="form-label">Message *</label>
                  <textarea name="message" id="message" class="form-input" required placeholder="Tell me about your project or inquiry..."></textarea>
                  <div id="error-message" class="error-message"></div>
                </div>
              </div>

              <button type="submit" class="btn-submit">
                <span id="submitSpinner" class="submit-spinner"></span>
                <span id="submitText">Send Message</span>
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-logo">
        GANESH<span>.</span>
      </div>
      <div class="footer-socials">
        <a href="https://github.com" target="_blank" class="social-link" aria-label="GitHub Profile">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>
        </a>
        <a href="https://linkedin.com/in/ganesh-bijapurkar" target="_blank" class="social-link" aria-label="LinkedIn Profile">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
        </a>
        <a href="mailto:ganeshbijapurkar@gmail.com" class="social-link" aria-label="Email Address">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </a>
      </div>
      <p class="footer-text">&copy; <?php echo date('Y'); ?> Ganesh Bijapurkar. All rights reserved.</p>
      <p class="footer-text" style="font-size: 0.75rem; color: var(--text-muted);">Cinematic Developer Portfolio</p>
    </div>
  </footer>

  <!-- CDNs for JS dependencies (No build steps required) -->
  
  <!-- GSAP & ScrollTrigger (Animation Engine) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
  
  <!-- Main Portfolio Scripts -->
  <script src="assets/js/main.js?v=<?php echo filemtime(__DIR__ . '/assets/js/main.js'); ?>"></script>
</body>
</html>
