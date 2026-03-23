<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0"/>
<meta name="theme-color" content="#f8f6f1"/>
  <title>Ravishankar | MCA Student & Developer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800;900&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300&display=swap" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
  <style>
    :root {
      --bg: #f8f6f1;
      --bg2: #ffffff;
      --card: #ffffff;
      --accent: #1a1a2e;
      --gray: #29b84f;
      --accent2: #e63946;
      --accent3: #f4a261;
      --text: #1a1a2e;
      --muted: #6b7280;
      --border: #e5e7eb;
      --soft: #f0ede8;
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { background:var(--bg); color:var(--text); font-family:'Plus Jakarta Sans',sans-serif; overflow-x:hidden; -webkit-font-smoothing:antialiased; }
html { overflow-x:hidden; max-width:100%; }
img, video, iframe { max-width:100%; display:block; }

    /* NAVBAR */
    .navbar { background:rgba(248,246,241,0.95); backdrop-filter:blur(20px); border-bottom:1px solid var(--border); padding:16px 0; position:fixed; top:0; left:0; right:0; z-index:1000; }
    .navbar-brand { font-family:'Playfair Display',serif; font-weight:900; font-size:1.6rem; color:var(--accent) !important; }
    .navbar-brand span { color:var(--accent2); }
    .nav-link { color:var(--muted) !important; font-weight:500; font-size:0.88rem; letter-spacing:0.06em; text-transform:uppercase; transition:color 0.2s; }
    .nav-link:hover { color:var(--accent2) !important; }
    .btn-nav { background:var(--accent) !important; color:#fff !important; border-radius:50px; padding:9px 22px !important; font-size:0.82rem !important; font-weight:600; transition:all 0.2s; }
    .btn-nav:hover { background:var(--accent3) !important; transform:translateY(-2px); }

    /* HERO */
    #hero { min-height:100vh; display:flex; align-items:center; padding-top:90px; position:relative; overflow:hidden; }
    .hero-blob { position:absolute; top:-180px; right:-180px; width:650px; height:650px; border-radius:60% 40% 55% 45%/50% 60% 40% 50%; background:linear-gradient(135deg,rgba(230,57,70,0.07),rgba(244,162,97,0.08)); pointer-events:none; animation:blobFloat 8s ease-in-out infinite; }
    .hero-blob2 { position:absolute; bottom:-200px; left:-150px; width:500px; height:500px; border-radius:40% 60% 45% 55%/60% 40% 55% 45%; background:linear-gradient(135deg,rgba(26,26,46,0.03),rgba(230,57,70,0.04)); pointer-events:none; animation:blobFloat 10s ease-in-out infinite reverse; }
    @keyframes blobFloat { 0%,100%{transform:translate(0,0) rotate(0deg)} 33%{transform:translate(20px,-20px) rotate(5deg)} 66%{transform:translate(-15px,15px) rotate(-3deg)} }

    .hero-tag { display:inline-flex; align-items:center; gap:8px; background:rgba(230,57,70,0.08); border:1px solid rgba(230,57,70,0.2); color:var(--accent2); font-size:0.78rem; letter-spacing:0.14em; text-transform:uppercase; font-weight:600; padding:7px 18px; border-radius:50px; margin-bottom:24px; animation:slideIn 0.6s ease both; }
    .hero-name { font-family:'Playfair Display',serif; font-size:clamp(3rem,8vw,6rem); font-weight:600; line-height:1.02; letter-spacing:-0.02em; margin-bottom:20px; animation:slideIn 0.7s 0.1s ease both; }
    .hero-name .highlight { color:var(--accent2); position:relative; display:inline-block; }
    .hero-name .highlight::after { content:''; position:absolute; bottom:4px; left:0; right:0; height:6px; background:rgba(244,162,97,0.35); border-radius:4px; z-index:-1; }
    .hero-role { font-size:1.1rem; color:var(--muted); margin-bottom:24px; animation:slideIn 0.7s 0.2s ease both; }
    .hero-role strong { color:var(--accent); font-weight:700; }
    .hero-desc { font-size:1rem; color:var(--muted); line-height:1.85; max-width:500px; margin-bottom:36px; animation:slideIn 0.7s 0.3s ease both; }
    @keyframes slideIn { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }

    .btn-main { background:var(--gray); color: #fff; padding:15px 34px; border-radius:50px; font-weight:700; font-size:0.92rem; text-decoration:none; display:inline-flex; align-items:center; gap:10px; transition:all 0.25s; border:none; cursor:pointer; }
    .btn-main:hover { background:var(--accent2); color:#fff; transform:translateY(-3px); box-shadow:0 12px 35px rgba(230,57,70,0.25); }
    .btn-outline { background:var(--accent3); border:2px solid var(--border); color:var(--text); padding:13px 28px; border-radius:50px; font-weight:600; font-size:0.92rem; text-decoration:none; display:inline-flex; align-items:center; gap:10px; transition:all 0.25s; }
    .btn-outline:hover { border-color:var(--accent2); color:var(--accent2); }

    /* PHOTO */
    .photo-wrapper { position:relative; display:flex; justify-content:center; align-items:center; animation:slideIn 0.9s 0.3s ease both; }
    .photo-bg-shape { position:absolute; width:320px; height:380px; border-radius:40% 60% 55% 45%/50% 45% 55% 50%; background:linear-gradient(135deg,rgba(230,57,70,0.09),rgba(244,162,97,0.11)); top:50%; left:50%; transform:translate(-50%,-50%); animation:blobFloat 7s ease-in-out infinite; }
    .photo-frame { width:280px; height:340px; border-radius:50%; background:linear-gradient(145deg,var(--soft),#e8e4dc); border:4px solid #fff; box-shadow:0 20px 60px rgba(26,26,46,0.12),0 4px 16px rgba(230,57,70,0.08); display:flex; align-items:center; justify-content:center; overflow:hidden; position:relative; z-index:2; }
    .photo-frame img { width:100%; height:100%; object-fit:cover; }
    .photo-placeholder-icon { font-size:8rem; color:rgba(26,26,46,0.15); display:none; align-items:center; justify-content:center; }

    .floating-chip { position:absolute; background:#fff; border:1px solid var(--border); border-radius:50px; padding:10px 18px; display:flex; align-items:center; gap:10px; font-size:0.82rem; font-weight:600; color:var(--text); box-shadow:0 8px 24px rgba(0,0,0,0.08); z-index:3; animation:chipFloat 4s ease-in-out infinite; }
    .chip1 { top:20px; left:-30px; animation-delay:0s; }
    .chip2 { bottom:60px; right:-40px; animation-delay:1.5s; }
    .chip3 { bottom:-10px; left:10px; animation-delay:0.8s; }
    .chip-icon { width:32px; height:32px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1rem; }
    @keyframes chipFloat { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }

    /* STATS */
    .stats-row { display:flex; gap:16px; flex-wrap:wrap; animation:slideIn 0.7s 0.5s ease both; }
    .stat-box { background:#fff; border:1px solid var(--border); border-radius:16px; padding:16px 22px; text-align:center; box-shadow:0 4px 16px rgba(0,0,0,0.04); }
    .stat-num { font-family:'Playfair Display',serif; font-size:1.8rem; font-weight:900; color:var(--accent2); }
    .stat-label { font-size:0.72rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.08em; font-weight:600; }

    /* SECTION */
    section { padding:90px 0; }
    .section-tag { font-size:0.72rem; letter-spacing:0.18em; text-transform:uppercase; color:var(--accent2); font-weight:700; margin-bottom:8px; }
    .section-title { font-family:'Playfair Display',serif; font-size:clamp(2rem,4vw,3rem); font-weight:900; letter-spacing:-0.02em; margin-bottom:14px; line-height:1.1; }
    .section-line { width:48px; height:4px; background:linear-gradient(90deg,var(--accent2),var(--accent3)); border-radius:4px; margin-bottom:50px; }

    /* ABOUT */
    #about { background:#fff; }
    .about-card { background:var(--soft); border-radius:24px; padding:36px; border:1px solid var(--border); }
    .info-grid { border:1px solid var(--border); border-radius:14px; overflow:hidden; }
    .info-cell { padding:10px 16px; border-bottom:1px solid var(--border); display:flex; flex-direction:column; gap:2px; }    
    .info-cell:last-child { border-bottom:none; }
    .info-cell-label { font-size:0.7rem; text-transform:uppercase; letter-spacing:0.1em; color:var(--muted); font-weight:600; }
    .info-cell-value { font-size:0.92rem; font-weight:600; color:var(--text); }
    .social-links { display:flex; gap:10px; }
    .social-btn { width:42px; height:42px; border-radius:12px; background:#fff; border:1px solid var(--border); display:flex; align-items:center; justify-content:center; color:var(--muted); text-decoration:none; font-size:0.95rem; transition:all 0.2s; }
    .social-btn:hover { background:var(--accent2); color:#fff; border-color:var(--accent2); transform:translateY(-3px); }

    /* SKILLS */
    #skills { background:var(--bg); }
    .skill-card { background:#fff; border:1px solid var(--border); border-radius:20px; padding:28px; height:100%; transition:all 0.3s; box-shadow:0 2px 12px rgba(0,0,0,0.04); position:relative; overflow:hidden; }
    .skill-card::before { content:''; position:absolute; top:0; left:0; right:0; height:4px; background:linear-gradient(90deg,var(--accent2),var(--accent3)); transform:scaleX(0); transform-origin:left; transition:transform 0.4s ease; }
    .skill-card:hover { transform:translateY(-6px); box-shadow:0 20px 50px rgba(0,0,0,0.1); }
    .skill-card:hover::before { transform:scaleX(1); }
    .skill-icon-wrap { width:52px; height:52px; border-radius:14px; background:var(--soft); display:flex; align-items:center; justify-content:center; font-size:1.6rem; margin-bottom:16px; }
    .skill-name { font-weight:700; font-size:1rem; margin-bottom:4px; }
    .skill-sub { font-size:0.78rem; color:var(--muted); margin-bottom:14px; }
    .skill-bar-track { height:7px; background:var(--soft); border-radius:4px; overflow:hidden; }
    .skill-bar-fill { height:100%; border-radius:4px; background:linear-gradient(90deg,var(--accent2),var(--accent3)); transition:width 1.4s cubic-bezier(0.4,0,0.2,1); width:0; }
    .skill-pct { font-size:0.78rem; font-weight:700; color:var(--accent2); float:right; }
    .tech-badges { display:flex; flex-wrap:wrap; gap:8px; }
    .tech-badge { background:#fff; border:1px solid var(--border); border-radius:50px; padding:8px 18px; font-size:0.82rem; font-weight:600; color:var(--text); box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; align-items:center; gap:8px; }

    /* EDUCATION */
    #education { background:#fff; }
    .timeline { position:relative; padding-left:36px; }
    .timeline::before { content:''; position:absolute; left:10px; top:0; bottom:0; width:2px; background:linear-gradient(180deg,var(--accent2),var(--accent3),rgba(0,0,0,0.05)); }
    .timeline-item { position:relative; margin-bottom:15px; }
    .timeline-dot { position:absolute; left:-30px; top:8px; width:16px; height:16px; border-radius:50%; background:var(--accent2); border:3px solid #fff; box-shadow:0 0 0 3px rgba(230,57,70,0.15); }
    .timeline-card { background:var(--soft); border:1px solid var(--border); border-radius:18px; padding:24px 28px; transition:all 0.3s; }
    .timeline-card:hover { background:#fff; box-shadow:0 12px 40px rgba(0,0,0,0.08); transform:translateX(4px); }
    .t-year { font-size:0.72rem; text-transform:uppercase; letter-spacing:0.12em; color:var(--accent2); font-weight:700; margin-bottom:6px; }
    .t-title { font-family:'Playfair Display',serif; font-weight:700; font-size:1.1rem; margin-bottom:4px; }
    .t-sub { color:var(--muted); font-size:0.86rem; }
    .badge-grade { display:inline-block; background:rgba(230,57,70,0.08); color:var(--accent2); border:1px solid rgba(230,57,70,0.2); border-radius:6px; padding:3px 10px; font-size:0.74rem; font-weight:700; margin-top:8px; }

    /* PROJECTS */
    #projects { background:var(--bg); }
    .project-card { background:#fff; border:1px solid var(--border); border-radius:20px; overflow:hidden; height:100%; transition:all 0.3s; box-shadow:0 2px 12px rgba(0,0,0,0.04); }
    .project-card:hover { transform:translateY(-8px); box-shadow:0 24px 60px rgba(0,0,0,0.1); }
    .project-thumb { height:150px; display:flex; align-items:center; justify-content:center; font-size:3.5rem; }
    .pt-1{background:linear-gradient(135deg,#fef3e2,#fde8c8)} .pt-2{background:linear-gradient(135deg,#fde8e8,#fad0d0)} .pt-3{background:linear-gradient(135deg,#e8f4fd,#d0e8f8)} .pt-4{background:linear-gradient(135deg,#e8fdf0,#c8f0d8)} .pt-5{background:linear-gradient(135deg,#f3e8fd,#e0c8f5)} .pt-6{background:linear-gradient(135deg,#fdf8e8,#f5ecc8)}
    .project-body { padding:22px; }
    .p-tags { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:10px; }
    .p-tag { font-size:0.7rem; background:var(--soft); color:var(--muted); border-radius:4px; padding:3px 9px; font-weight:600; border:1px solid var(--border); }
    .p-title { font-weight:700; font-size:1rem; margin-bottom:6px; }
    .p-desc { color:var(--muted); font-size:0.84rem; line-height:1.7; }

    /* CONTACT */
    #contact { background:#fff; }
    .contact-dark-card { background:var(--accent); border-radius:28px; padding:50px 40px; color:#fff; position:relative; overflow:hidden; }
    .contact-dark-card::before { content:''; position:absolute; top:-100px; right:-100px; width:350px; height:350px; border-radius:50%; background:rgba(230,57,70,0.15); }
    .contact-dark-card::after { content:''; position:absolute; bottom:-80px; left:-80px; width:250px; height:250px; border-radius:50%; background:rgba(244,162,97,0.1); }
    .c-item { display:flex; align-items:center; gap:16px; margin-bottom:22px; position:relative; z-index:1; }
    .c-icon { width:48px; height:48px; background:rgba(255,255,255,0.1); border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0; }
    .c-label { font-size:0.7rem; text-transform:uppercase; letter-spacing:0.1em; opacity:0.6; font-weight:600; }
    .c-val { font-size:0.92rem; font-weight:600; opacity:0.95; }
    .form-card { background:var(--soft); border-radius:24px; padding:40px; border:1px solid var(--border); }
    .f-label { font-size:0.78rem; font-weight:600; color:var(--muted); letter-spacing:0.06em; text-transform:uppercase; display:block; margin-bottom:8px; }
    .f-input { width:100%; padding:13px 16px; border:1.5px solid var(--border); border-radius:12px; font-family:'Plus Jakarta Sans',sans-serif; font-size:0.9rem; color:var(--text); background:#fff; outline:none; transition:border-color 0.2s,box-shadow 0.2s; margin-bottom:18px; }
    .f-input:focus { border-color:var(--accent2); box-shadow:0 0 0 3px rgba(230,57,70,0.1); }
    .f-input::placeholder { color:#9ca3af; }
    textarea.f-input { resize:vertical; min-height:130px; }

    /* FOOTER */
    footer { background:var(--accent); color:rgba(255,255,255,0.65); padding:28px 0; text-align:center; font-size:0.85rem; }
    footer strong { color:#fff; }
    footer .heart { color:var(--accent2); }

    /* REVEAL */
    .reveal { opacity:0; transform:translateY(28px); transition:opacity 0.7s ease,transform 0.7s ease; }
    .reveal.visible { opacity:1; transform:translateY(0); }

    /* SCROLLBAR */
    ::-webkit-scrollbar { width:6px; }
    ::-webkit-scrollbar-track { background:var(--bg); }
    ::-webkit-scrollbar-thumb { background:var(--accent2); border-radius:3px; }

    @media(max-width:768px) {
      .chip1,.chip2,.chip3{display:none}
      .contact-dark-card{padding:30px 24px}
      .form-card{padding:28px 20px}
    }
    /* ── MOBILE OVERRIDES ── */
    @media(max-width:575px){
      section { padding:55px 0; }
      .hero-name { font-size:clamp(2.2rem,11vw,3rem); }
      .btn-main, .btn-line { padding:12px 22px; font-size:.82rem; }
      .cta-wrap { flex-direction:column; }
      .cta-wrap a, .cta-wrap button { width:100%; justify-content:center; }
      .stats-row .stat-box { padding:12px 10px; }
      .about-card { padding:20px 16px; }
      .form-card { padding:22px 16px; }
      .contact-dark { padding:26px 20px; }
      .skill-card { padding:18px; }
      .tl-card { padding:16px 18px; }
      .proj-thumb { height:110px; font-size:2.5rem; }
      .proj-body { padding:14px; }
      .p-tags .p-tag { font-size:.65rem; }
    }

    @media(max-width:400px){
      .hero-name { font-size:2rem; }
      .section-title { font-size:1.6rem; }
      .photo-wrap { width:180px; height:216px; }
    }

    @keyframes pulse2 { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.5;transform:scale(0.8)} }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#hero">R S<span>.</span></a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <i class="fas fa-bars" style="color:var(--accent)"></i>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto gap-lg-1 align-items-center">
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
        <li class="nav-item"><a class="nav-link" href="#education">Education</a></li>
        <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        <li class="nav-item ms-2">
          <a href="resume.pdf" download class="nav-link btn-nav">
            <i class="fas fa-download me-1"></i>Resume
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section id="hero">
  <div class="hero-blob"></div>
  <div class="hero-blob2"></div>
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="hero-tag">
          <span style="width:8px;height:8px;background: #22c55e;border-radius:50%;display:inline-block;animation:pulse2 1.5s infinite"></span>
          Available for IT Jobs
        </div>
        <h1 class="hero-name">
          Hello, I'm<br><span class="highlight">Ravishankar</span>
        </h1>
        <p class="hero-role">MCA Student &nbsp;·&nbsp; <strong>Php Developer</strong> &nbsp;·&nbsp; IT Job Seeker</p>
        <p class="hero-desc">
          A passionate developer pursuing MCA, skilled in HTML, CSS, Bootstrap, PHP, MySQL, JavaScript, and more. Ready to contribute to your IT team and grow with every challenge.
        </p>
        <div class="d-flex flex-wrap gap-3 mb-5" style="animation:slideIn 0.7s 0.4s ease both">
          <a href="#contact" class="btn-main"><i class="fas fa-paper-plane"></i> Hire Me</a>
          <a href="resume.pdf" download class="btn-outline"><i class="fas fa-file-download"></i> Download Resume</a>
        </div>
        <div class="stats-row">
          <div class="stat-box"><div class="stat-num">5+</div><div class="stat-label">Projects</div></div>
          <div class="stat-box"><div class="stat-num">MCA</div><div class="stat-label">Post-Graduate (PG)</div></div>
          <div class="stat-box"><div class="stat-num">3+</div><div class="stat-label">Months Internship</div></div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="photo-wrapper">
          <div class="photo-bg-shape"></div>
          <div class="floating-chip chip1"><div class="chip-icon" style="background:#fde8c8">💻</div> Web Developer</div>
          <div class="floating-chip chip2"><div class="chip-icon" style="background:#fde8e8">🎓</div> MCA Student</div>
          <div class="floating-chip chip3"><div class="chip-icon" style="background:#e8fdf0">✅</div> Open to Work</div>
          <div class="photo-frame">
            <!-- Replace photo.jpg with your actual photo file -->
            <img src="photo.jpeg" alt="Ravishankar"
              onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"/>
            <div class="photo-placeholder-icon"><i class="fas fa-user"></i></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="about">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-5 reveal">
        <p class="section-tag">About Me</p>
        <h2 class="section-title">A Bit About<br>Myself</h2>
        <div class="section-line"></div>
        <p style="color:var(--muted);line-height:1.9;margin-bottom:18px;font-size:1rem;">
          I'm <strong style="color:var(--text)">Ravishankar</strong>, an enthusiastic MCA student with a strong foundation in computer science and a genuine love for building web applications. I enjoy turning complex problems into clean, elegant solutions.
        </p>
        <p style="color:var(--muted);line-height:1.9;margin-bottom:28px;font-size:1rem;">
          My goal is to join a reputed IT company where I can apply my skills, learn from experienced professionals, and contribute to meaningful products. I'm a quick learner, a team player, and detail-oriented.
        </p>
        <div class="social-links">
          <a href="#" class="social-btn" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="social-btn" title="GitHub"><i class="fab fa-github"></i></a>
          <a href="mailto:802158ravishankar@gmail.com" class="social-btn" title="Email"><i class="fas fa-envelope"></i></a>
        </div>
      </div>
      <div class="col-lg-7 reveal">
        <div class="about-card">
          <h5 style="font-family:'Playfair Display',serif;font-weight:600;margin-bottom:10px;font-size:1.1rem;">Personal Information</h5>
          <div class="info-grid">
            <div class="info-cell"><span class="info-cell-label">Full Name</span><span class="info-cell-value">Ravishankar</span></div>
            <div class="info-cell"><span class="info-cell-label">Degree</span><span class="info-cell-value">MCA – Master of Computer Applications</span></div>
            <div class="info-cell"><span class="info-cell-label">Email</span><span class="info-cell-value">802158ravishankar@gmail.com</span></div>
            <div class="info-cell"><span class="info-cell-label">Phone</span><span class="info-cell-value">+91 62028 21964</span></div>
            <div class="info-cell"><span class="info-cell-label">Location</span><span class="info-cell-value">Gandhinagar, Gujarat, India</span></div>
            <div class="info-cell"><span class="info-cell-label">Looking For</span><span class="info-cell-value">IT /Php Developer Role</span></div>
            <div class="info-cell"><span class="info-cell-label">Languages</span><span class="info-cell-value">· Hindi · English </span></div>
            <div class="info-cell"><span class="info-cell-label">Status</span><span class="info-cell-value" style="color:#22c55e;font-weight:700;">● Open to Opportunities</span></div>
          </div>
          <div class="mt-4">
            <a href="resume.pdf" download class="btn-main w-100 justify-content-center" style="border-radius:12px;">
              <i class="fas fa-file-pdf"></i> Download My Resume
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SKILLS -->
<section id="skills">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <p class="section-tag">What I Know</p>
      <h2 class="section-title">My Technical Skills</h2>
      <div class="section-line mx-auto"></div>
    </div>
    <div class="row g-4">
      <div class="col-sm-6 col-lg-4 reveal"><div class="skill-card">
        <div class="skill-icon-wrap">🌐</div>
        <div class="skill-name">HTML5 & CSS3</div>
        <div class="skill-sub">Semantic markup, animations, responsive design</div>
        <div class="d-flex justify-content-between"><small style="color:var(--muted)">Proficiency</small><span class="skill-pct">92%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-width="92"></div></div>
      </div></div>
      <div class="col-sm-6 col-lg-4 reveal"><div class="skill-card">
        <div class="skill-icon-wrap">🅱️</div>
        <div class="skill-name">Bootstrap 5</div>
        <div class="skill-sub">Grid, components, utilities, custom themes</div>
        <div class="d-flex justify-content-between"><small style="color:var(--muted)">Proficiency</small><span class="skill-pct">88%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-width="88"></div></div>
      </div></div>
      <div class="col-sm-6 col-lg-4 reveal"><div class="skill-card">
        <div class="skill-icon-wrap">⚡</div>
        <div class="skill-name">JavaScript</div>
        <div class="skill-sub">ES6+, DOM, Fetch API, AJAX, async/await</div>
        <div class="d-flex justify-content-between"><small style="color:var(--muted)">Proficiency</small><span class="skill-pct">80%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-width="80"></div></div>
      </div></div>
      <div class="col-sm-6 col-lg-4 reveal"><div class="skill-card">
        <div class="skill-icon-wrap">🐘</div>
        <div class="skill-name">PHP</div>
        <div class="skill-sub">OOP, MVC, REST APIs, sessions, file handling</div>
        <div class="d-flex justify-content-between"><small style="color:var(--muted)">Proficiency</small><span class="skill-pct">82%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-width="82"></div></div>
      </div></div>
      <div class="col-sm-6 col-lg-4 reveal"><div class="skill-card">
        <div class="skill-icon-wrap">🗄️</div>
        <div class="skill-name">MySQL</div>
        <div class="skill-sub">CRUD, joins, stored procedures, PDO, indexing</div>
        <div class="d-flex justify-content-between"><small style="color:var(--muted)">Proficiency</small><span class="skill-pct">80%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-width="80"></div></div>
      </div></div>
      <div class="col-sm-6 col-lg-4 reveal"><div class="skill-card">
        <div class="skill-icon-wrap">🐍</div>
        <div class="skill-name">Python</div>
        <div class="skill-sub">Flask, scripting, data structures, automation</div>
        <div class="d-flex justify-content-between"><small style="color:var(--muted)">Proficiency</small><span class="skill-pct">68%</span></div>
        <div class="skill-bar-track"><div class="skill-bar-fill" data-width="68"></div></div>
      </div></div>

    </div>
    <div class="reveal mt-5">
      <p class="section-tag mb-3">Also Familiar With</p>
      <div class="tech-badges">
        <span class="tech-badge">🔗 REST APIs</span>
        <span class="tech-badge">📦 JSON / XML</span>
        <span class="tech-badge">🏛️ MVC Architecture</span>
        <span class="tech-badge">🌐 AJAX</span>
        <span class="tech-badge">📊 Data Structures</span>
        <span class="tech-badge">🧩 OOP Concepts</span>
        <span class="tech-badge">📱 Responsive Design</span>
        <span class="tech-badge">⚙️ XAMPP / WAMP</span>
        <span class="tech-badge">🖥️ Linux Basics</span>
        <span class="tech-badge">🔒 Basic Cybersecurity</span>
      </div>
    </div>
  </div>
</section>

<!-- EDUCATION -->
<section id="education">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4 reveal">
        <p class="section-tag">Academic Background</p>
        <h2 class="section-title">Education &<br>Certifications</h2>
        <div class="section-line"></div>
        <p style="color:var(--muted);line-height:1.85;margin-bottom:24px;">
          Consistent academic track record with a focus on computer science, web technologies, and software engineering.
        </p>
        <div style="background:var(--soft);border-radius:16px;padding:22px;border:1px solid var(--border);">
          <div style="font-size:0.72rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:8px;font-weight:600;">Career Goal</div>
          <div style="font-weight:700;font-size:0.95rem;margin-bottom:4px;">Full-Stack IT Developer</div>
          <div style="color:var(--muted);font-size:0.84rem;">Seeking a full-time IT role after MCA to build impactful, production-grade web applications.</div>
        </div>

        <div class="timeline-item" style="margin-top:15px;">
            <div class="timeline-dot" style="background:#a855f7;box-shadow:0 0 0 3px rgba(168,85,247,0.15)"></div>
            <div class="timeline-card">
              <div class="t-year">Certification</div>
              <div class="t-title">Full-Stack Web Development Bootcamp</div>
              <div class="t-sub">Online Platform (Udemy / Coursera)</div>
              <span class="badge-grade" style="background:rgba(168,85,247,0.08);color:#a855f7;border-color:rgba(168,85,247,0.2);">✓ Completed</span>
            </div>
        </div>
 
      </div>
      <div class="col-lg-8 reveal">
        <div class="timeline">
          <div class="timeline-item">
            <div class="timeline-dot"></div>
            <div class="timeline-card">
              <div class="t-year">2024 – 2026</div>
              <div class="t-title">Master of Computer Applications (MCA)</div>
              <div class="t-sub">LDRP Institute of Technology and Research, Gandhinagar</div>
              <div class="t-sub">Kadi Sarva Vishwavidyalaya University (Ksv), Kadi, Gujarat</div>
              <span class="badge-grade">🎓 CGPA: 8.26</span>
              <p style="color:var(--muted);font-size:0.84rem;margin-top:10px;">Advanced Web Technologies, DBMS, Software Engineering, Data Structures, Cloud Computing, Operating Systems.</p>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-dot" style="background:var(--accent3)"></div>
            <div class="timeline-card">
              <div class="t-year">2018 – 2022</div>
              <div class="t-title">Bachelor of Science (BSC)</div>
              <div class="t-sub">Dr. K.K Mandal College Jagdishpur , Bhojpur</div>
              <div class="t-sub">Veer Kunwar Singh University (Vksu), Arrah, Bihar</div>
              <span class="badge-grade">🎓 Per: 63.86</span>
              <p style="color:var(--muted);font-size:0.84rem;margin-top:10px;">C, C++, Java, PHP, Web Development, DBMS, Computer Networks, Operating Systems, Data Structures.</p>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-dot" style="background:#6b7280"></div>
            <div class="timeline-card">
              <div class="t-year">2018</div>
              <div class="t-title">Intermediate of Science (ISC)</div>
              <div class="t-sub">Dr. K.K Mandal College Jagdishpur , Bhojpur</div>
              <div class="t-sub">Veer Kunwar Singh University (Vksu), Arrah, Bihar</div>
              <span class="badge-grade">🎓 Per: 50.4</span>
            </div>
          </div>
          <div class="timeline-item">
            <div class="timeline-dot" style="background:#6b7280"></div>
            <div class="timeline-card">
              <div class="t-year">2016</div>
              <div class="t-title">Secondary School Examination (10th)</div>
              <div class="t-sub">Dr. K.K Mandal College Jagdishpur , Bhojpur</div>
              <div class="t-sub">Veer Kunwar Singh University (Vksu), Arrah, Bihar</div>
              <div class="t-sub">BSEB Board, Bihar</div>
              <span class="badge-grade">🎓 Per: 59.4</span>
            </div>
          </div>
          
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PROJECTS -->
<section id="projects">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <p class="section-tag">My Work</p>
      <h2 class="section-title">Featured Projects</h2>
      <div class="section-line mx-auto"></div>
      <p style="color:var(--muted);max-width:480px;margin:0 auto;font-size:0.95rem;">Real-world projects built during studies and self-learning using modern web technologies.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4 reveal"><div class="project-card">
        <div class="project-thumb pt-1">🛒</div>
        <div class="project-body">
          <div class="p-tags"><span class="p-tag">PHP</span><span class="p-tag">MySQL</span><span class="p-tag">Bootstrap</span></div>
          <div class="p-title">E-Commerce Web App</div>
          <p class="p-desc">Full online store with cart, payment gateway, admin panel, and inventory management.</p>
        </div>
      </div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="project-card">
        <div class="project-thumb pt-2">📋</div>
        <div class="project-body">
          <div class="p-tags"><span class="p-tag">PHP</span><span class="p-tag">JavaScript</span><span class="p-tag">MySQL</span></div>
          <div class="p-title">Task Management System</div>
          <p class="p-desc">Kanban-style tracker with user roles, deadlines, and real-time status updates.</p>
        </div>
      </div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="project-card">
        <div class="project-thumb pt-3">🎓</div>
        <div class="project-body">
          <div class="p-tags"><span class="p-tag">Python</span><span class="p-tag">Flask</span><span class="p-tag">SQLite</span></div>
          <div class="p-title">College ERP System</div>
          <p class="p-desc">ERP for student records, attendance, timetable, and faculty with role-based access.</p>
        </div>
      </div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="project-card">
        <div class="project-thumb pt-4">💬</div>
        <div class="project-body">
          <div class="p-tags"><span class="p-tag">PHP</span><span class="p-tag">Ajax</span><span class="p-tag">MySQL</span></div>
          <div class="p-title">Real-Time Chat App</div>
          <p class="p-desc">Live messaging with group rooms, file sharing, emoji support, and online status.</p>
        </div>
      </div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="project-card">
        <div class="project-thumb pt-5">📊</div>
        <div class="project-body">
          <div class="p-tags"><span class="p-tag">JavaScript</span><span class="p-tag">Chart.js</span><span class="p-tag">CSS</span></div>
          <div class="p-title">Analytics Dashboard</div>
          <p class="p-desc">Interactive data visualization with dynamic charts and KPI cards.</p>
        </div>
      </div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="project-card">
        <div class="project-thumb pt-6">🌤️</div>
        <div class="project-body">
          <div class="p-tags"><span class="p-tag">JavaScript</span><span class="p-tag">REST API</span><span class="p-tag">CSS</span></div>
          <div class="p-title">Weather Forecast App</div>
          <p class="p-desc">Real-time weather with 7-day forecast, geolocation, and animated UI.</p>
        </div>
      </div></div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <p class="section-tag">Let's Connect</p>
      <h2 class="section-title">Get In Touch</h2>
      <div class="section-line mx-auto"></div>
    </div>
    <div class="row g-4 align-items-start">
      <div class="col-lg-5 reveal">
        <div class="contact-dark-card">
          <div style="position:relative;z-index:1">
            <h4 style="font-family:'Playfair Display',serif;font-weight:800;font-size:1.7rem;margin-bottom:6px;">Ravishankar</h4>
            <p style="opacity:0.6;margin-bottom:32px;font-size:0.88rem;">MCA Student · Php Developer · Open to Work</p>
            <div class="c-item">
              <div class="c-icon"><i class="fas fa-envelope"></i></div>
              <div><div class="c-label">Email</div><div class="c-val">802158ravishankar@gmail.com</div></div>
            </div>
            <div class="c-item">
              <div class="c-icon"><i class="fas fa-phone"></i></div>
              <div><div class="c-label">Phone</div><div class="c-val">+91 62028 21964</div></div>
            </div>
            <div class="c-item">
              <div class="c-icon"><i class="fas fa-map-marker-alt"></i></div>
              <div><div class="c-label">Location</div><div class="c-val">Gandhinagar, Gujarat, India</div></div>
            </div>
            <div class="c-item">
              <div class="c-icon"><i class="fab fa-linkedin-in"></i></div>
              <div><div class="c-label">LinkedIn</div><div class="c-val">linkedin.com/in/ravishankar</div></div>
            </div>
            <div class="c-item">
              <div class="c-icon"><i class="fab fa-github"></i></div>
              <div><div class="c-label">GitHub</div><div class="c-val">github.com/ravishankar</div></div>
            </div>
            <hr style="border-color:rgba(255, 255, 255, 0.21);margin:24px 0"/>
            <a href="resume.pdf" download
               style="display:inline-flex;align-items:center;gap:10px;background:rgba(255,255,255,0.1);color:#fff;border:1px solid rgba(255,255,255,0.22);border-radius:12px;padding:14px 24px;text-decoration:none;font-weight:600;font-size:0.88rem;width:100%;justify-content:center;transition:background 0.2s;"
               onmouseover="this.style.background='rgba(255,255,255,0.18)'"
               onmouseout="this.style.background='rgba(255,255,255,0.1)'">
              <i class="fas fa-file-download"></i> Download Resume (PDF)
            </a>
          </div>
        </div>
      </div>
      <div class="col-lg-7 reveal">
        <div class="form-card">
          <h5 style="font-family:'Playfair Display',serif;font-weight:700;font-size:1.3rem;margin-bottom:6px;">Send a Message</h5>
          <p style="color:var(--muted);font-size:0.86rem;margin-bottom:26px;">I'll respond as soon as possible!</p>
          <form id="contactForm">
            <div class="row g-0">
              <div class="col-md-6 pe-md-2">
                <label class="f-label">Your Name</label>
                <input type="text" class="f-input" placeholder="Full Name" required/>
              </div>
              <div class="col-md-6 ps-md-2">
                <label class="f-label">Email Address</label>
                <input type="email" class="f-input" placeholder="you@example.com" required/>
              </div>
              <div class="col-12">
                <label class="f-label">Subject</label>
                <input type="text" class="f-input" placeholder="Job Opportunity / Project Inquiry"/>
              </div>
              <div class="col-12">
                <label class="f-label">Message</label>
                <textarea class="f-input" placeholder="Write your message here..." required></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-main w-100 justify-content-center" style="border-radius:12px;">
                  <i class="fas fa-paper-plane"></i> Send Message
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <p style="font-size:1.05rem;margin-bottom:2px;">Made with <span class="heart">❤️</span> by <strong>Ravishankar</strong></p>
    <p>MCA Student & Php Developer &nbsp;·&nbsp; Gandhinagar, India</p>
    <p style="margin-top:8px;font-size:0.76rem;">© 2026 Ravishankar. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Scroll reveal + skill bar
  const io = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        entry.target.querySelectorAll('.skill-bar-fill').forEach(b => {
          const w = b.getAttribute('data-width');
          setTimeout(() => { b.style.width = w + '%'; }, 150);
        });
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  // Contact form
  document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    const orig = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-check"></i> Message Sent!';
    btn.style.background = '#22c55e';
    setTimeout(() => { btn.innerHTML = orig; btn.style.background = ''; this.reset(); }, 3500);
  });

  // Active nav
  const secs = document.querySelectorAll('section[id]');
  const navLs = document.querySelectorAll('a.nav-link:not(.btn-nav)');
  window.addEventListener('scroll', () => {
    let cur = '';
    secs.forEach(s => { if (window.scrollY >= s.offsetTop - 130) cur = s.id; });
    navLs.forEach(l => {
      l.style.color = '';
      if (l.getAttribute('href') === '#' + cur) l.style.color = 'var(--accent2)';
    });
  });
</script>
</body>
</html>