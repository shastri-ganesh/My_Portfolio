# Ganesh Bijapurkar - Software Engineer Portfolio

A premium, cinematic developer portfolio website designed to showcase academic timeline milestones, verified technical certifications, and end-to-end full-stack software applications.

## 🌐 Live Website
The live portfolio is deployed at: **[https://ganeshshastri.in](https://ganeshshastri.in)**

## 🚀 Live Local Server
To run this project locally, start a PHP development server in the root directory:
```bash
php -S localhost:8000 -t public_html
```

---

## 🛠️ Tech Stack & Architecture

* **Backend:** PHP (Object-Oriented Programming, security-first form handling with CSRF tokens)
* **Frontend:** HTML5, CSS3 (Vanilla design tokens, custom responsive layout grids)
* **Animation Engine:** GSAP (GreenSock Animation Platform) & ScrollTrigger plugin for smooth entrance transitions
* **Database:** MySQL (Structured relational design, optimized query parameters)

---

## ✨ Key Features

1. **Interactive Hero Section:** Responsive dual-column split containing a status badge, custom technical tags, and double-layered blurred video playback frame with glassmorphic audio/playback controls.
2. **Project Showcase Grid:** Interactive cards displaying responsive design mocks, detailed scope descriptions, tech tag badges, and live demo targets (featuring `rracres.in` and `nnrgcafeteria.in`).
3. **Credentials / Certifications:** Specialized certificate gallery grid featuring direct-to-PDF viewing links (compiled workshop credentials from BITS Hyderabad and database/data analysis certifications from Infosys Springboard).
4. **Academic Timeline:** An structured chronicle detailing B.Tech IT specialization progress, GPA metrics, cybersecurity internships, and hackathon accomplishments.
5. **Contact Handling:** Secure asynchronous form submission with built-in input sanitation, honeypot filters, and server-side SMTP mailer relay configuration.

---

## 📂 Project Structure

```
├── public_html/
│   ├── Certifications/      # Verified PDF Certificates
│   ├── assets/              # Static styling assets, images, media videos
│   │   ├── css/
│   │   ├── images/
│   │   └── js/
│   ├── includes/            # PHP mail handling and CSRF validation functions
│   ├── index.php            # Primary portfolio landing page
│   └── contact.php          # Contact form processor endpoint
├── .gitignore
└── README.md
```
