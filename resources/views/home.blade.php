<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hoomans Digital — Web, Software &amp; App Development</title>
<meta name="description" content="Hoomans Digital designs and builds websites, software and mobile apps, and hosts them — a technical studio for businesses that need it done properly.">
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' fill='%23F4F5F7'/%3E%3Crect x='2' y='2' width='28' height='28' fill='none' stroke='%2310141A' stroke-width='2'/%3E%3Ctext x='16' y='22' text-anchor='middle' font-family='sans-serif' font-weight='700' font-size='17' fill='%2310141A'%3EH%3C/text%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#F4F5F7;
    --surface:#FFFFFF;
    --ink:#10141A;
    --ink-dim:#59616C;
    --ink-faint:#8992A0;
    --line: rgba(16,20,26,0.11);
    --line-soft: rgba(16,20,26,0.07);
    --cobalt:#2947D2;
    --cobalt-deep:#1B2F94;
    --brass:#A9782F;
  }

  *{ margin:0; padding:0; box-sizing:border-box; }
  html{ scroll-behavior:smooth; }

  body{
    background:var(--bg);
    color:var(--ink);
    font-family:'Inter', sans-serif;
    line-height:1.6;
    -webkit-font-smoothing:antialiased;
  }

  ::selection{ background:var(--cobalt); color:#fff; }
  a{ color:inherit; }
  .wrap{ max-width:1140px; margin:0 auto; padding:0 32px; }
  .mono{ font-family:'IBM Plex Mono', monospace; }

  /* ---------- NAV ---------- */
  nav{
    position:sticky; top:0; z-index:50;
    background:rgba(244,245,247,0.90);
    backdrop-filter:blur(10px);
    border-bottom:1px solid var(--line);
  }
  nav .wrap{ display:flex; align-items:center; justify-content:space-between; height:78px; }
  .brand{
    font-family:'Sora', sans-serif; font-weight:700; font-size:1.12rem;
    text-decoration:none; color:var(--ink);
    display:flex; align-items:center; gap:10px;
  }
  .brand .mark{
    width:30px; height:30px; border:1.5px solid var(--ink); display:flex;
    align-items:center; justify-content:center; font-family:'Sora'; font-weight:700;
    font-size:0.82rem; flex-shrink:0;
  }
  nav ul{ list-style:none; display:flex; gap:38px; }
  nav ul a{
    text-decoration:none; font-size:0.9rem; font-weight:500; color:var(--ink-dim);
    transition:color 0.2s ease;
  }
  nav ul a:hover{ color:var(--ink); }
  .nav-links-desktop{ display:flex; align-items:center; gap:38px; }
  .nav-cta{
    background:var(--ink); color:#fff; text-decoration:none;
    font-size:0.86rem; font-weight:600; padding:11px 22px;
    transition:background 0.2s ease;
  }
  .nav-cta:hover{ background:var(--cobalt); }

  /* ---------- HERO ---------- */
  header.hero{ padding:96px 0 88px; }
  .hero-grid{ display:grid; grid-template-columns:1.15fr 0.85fr; gap:64px; align-items:start; }

  .eyebrow{
    font-family:'IBM Plex Mono', monospace; font-size:0.8rem;
    color:var(--cobalt); letter-spacing:0.03em;
    display:flex; align-items:center; gap:10px; margin-bottom:24px;
  }
  .eyebrow::before{ content:''; width:22px; height:1.5px; background:var(--cobalt); }

  h1.headline{
    font-family:'Sora', sans-serif; font-weight:700;
    font-size:clamp(2.3rem, 4.4vw, 3.35rem);
    line-height:1.14; letter-spacing:-0.015em;
    max-width:640px;
  }
  h1.headline .u{
    position:relative; white-space:nowrap;
  }
  h1.headline .u::after{
    content:''; position:absolute; left:0; right:0; bottom:0.06em; height:0.34em;
    background:rgba(41,71,210,0.14); z-index:-1;
  }
  .hero-sub{
    margin-top:24px; font-size:1.06rem; color:var(--ink-dim); max-width:460px;
  }
  .hero-actions{ margin-top:38px; display:flex; gap:14px; flex-wrap:wrap; }
  .btn-primary{
    background:var(--ink); color:#fff; padding:15px 26px;
    text-decoration:none; font-weight:600; font-size:0.92rem;
    display:inline-flex; align-items:center; gap:8px;
    transition:background 0.2s ease;
  }
  .btn-primary:hover{ background:var(--cobalt); }
  .btn-secondary{
    border:1px solid var(--line); color:var(--ink);
    padding:15px 26px; text-decoration:none; font-weight:600; font-size:0.92rem;
    transition:border-color 0.2s ease;
  }
  .btn-secondary:hover{ border-color:var(--ink); }

  /* corner-bracket frame — signature motif */
  .bracket-frame{
    position:relative; padding:34px 28px;
    border:1px solid var(--line);
    background:var(--surface);
  }
  .bracket-frame::before, .bracket-frame::after,
  .bracket-frame .bc2, .bracket-frame .bc3{
    content:''; position:absolute; width:16px; height:16px;
  }
  .bracket-frame::before{ top:-1px; left:-1px; border-top:2px solid var(--cobalt); border-left:2px solid var(--cobalt); }
  .bracket-frame::after{ top:-1px; right:-1px; border-top:2px solid var(--cobalt); border-right:2px solid var(--cobalt); }
  .bracket-frame .bc2{ bottom:-1px; left:-1px; border-bottom:2px solid var(--cobalt); border-left:2px solid var(--cobalt); }
  .bracket-frame .bc3{ bottom:-1px; right:-1px; border-bottom:2px solid var(--cobalt); border-right:2px solid var(--cobalt); }

  .capability-panel .cap-label{
    font-family:'IBM Plex Mono', monospace; font-size:0.76rem; color:var(--ink-faint);
    text-transform:uppercase; letter-spacing:0.05em; margin-bottom:18px;
  }
  .cap-list{ list-style:none; display:flex; flex-direction:column; gap:14px; }
  .cap-list li{
    display:flex; align-items:center; gap:10px;
    font-size:0.93rem; font-weight:500;
  }
  .cap-list li::before{
    content:''; width:6px; height:6px; background:var(--cobalt); flex-shrink:0;
  }
  .cap-note{
    margin-top:24px; padding-top:20px; border-top:1px solid var(--line-soft);
    font-size:0.84rem; color:var(--ink-dim);
  }

  /* ---------- SECTIONS ---------- */
  section{ padding:92px 0; }
  .section-head{
    display:flex; justify-content:space-between; align-items:flex-end;
    margin-bottom:50px; gap:24px; flex-wrap:wrap;
  }
  .section-tag{
    font-family:'IBM Plex Mono', monospace; font-size:0.8rem; color:var(--cobalt);
    display:flex; align-items:center; gap:10px; margin-bottom:14px;
  }
  .section-tag::before{ content:''; width:22px; height:1.5px; background:var(--cobalt); }
  h2.section-title{
    font-family:'Sora', sans-serif; font-weight:700;
    font-size:clamp(1.6rem, 2.8vw, 2.15rem); letter-spacing:-0.01em; max-width:560px;
  }
  .section-note{ max-width:280px; font-size:0.92rem; color:var(--ink-dim); }

  /* services */
  .services{
    display:grid; grid-template-columns:repeat(3, 1fr); gap:1px;
    background:var(--line); border:1px solid var(--line);
  }
  .service-card{ background:var(--surface); padding:36px 30px; transition:background 0.2s ease; }
  .service-card:hover{ background:#FAFBFC; }
  .service-icon{ width:34px; height:34px; color:var(--cobalt); }
  .service-card h3{
    font-family:'Sora', sans-serif; font-weight:600; font-size:1.06rem; margin:20px 0 10px;
  }
  .service-card p{ font-size:0.89rem; color:var(--ink-dim); }

  /* process */
  .process-list{ border-top:1px solid var(--line); }
  .process-row{
    display:grid; grid-template-columns:90px 220px 1fr; gap:24px;
    padding:26px 0; border-bottom:1px solid var(--line); align-items:baseline;
  }
  .process-row .pnum{ font-family:'IBM Plex Mono', monospace; color:var(--ink-faint); font-size:0.85rem; }
  .process-row h4{ font-family:'Sora', sans-serif; font-weight:600; font-size:1.02rem; }
  .process-row p{ font-size:0.9rem; color:var(--ink-dim); max-width:480px; }

  /* contact */
  .contact-inner{
    display:grid; grid-template-columns:1.1fr 0.9fr; gap:0;
  }
  .contact-left{ padding:48px; border:1px solid var(--line); border-right:none; }
  .contact-right{
    padding:48px; border:1px solid var(--line); background:var(--ink); color:#fff;
  }
  .contact-email{
    font-family:'Sora', sans-serif; font-weight:700;
    font-size:clamp(1.4rem, 2.6vw, 1.85rem);
    text-decoration:none; color:var(--ink); border-bottom:2px solid var(--cobalt);
    padding-bottom:4px; display:inline-block; word-break:break-word;
  }
  .contact-left p{ margin-top:18px; color:var(--ink-dim); font-size:0.94rem; max-width:400px; }
  .contact-right .r-label{
    font-family:'IBM Plex Mono', monospace; font-size:0.74rem; opacity:0.55;
    text-transform:uppercase; letter-spacing:0.05em; margin-bottom:6px;
  }
  .contact-right .r-row{ margin-bottom:26px; }
  .contact-right .r-row:last-child{ margin-bottom:0; }
  .contact-right .r-value{ font-size:0.95rem; }

  footer{ border-top:1px solid var(--line); padding:30px 0; }
  footer .wrap{
    display:flex; justify-content:space-between; align-items:center;
    font-size:0.82rem; color:var(--ink-faint); flex-wrap:wrap; gap:10px;
  }

  [data-reveal]{ opacity:0; transform:translateY(16px); transition:opacity 0.6s ease, transform 0.6s ease; }
  [data-reveal].is-visible{ opacity:1; transform:translateY(0); }

  @media (prefers-reduced-motion: reduce){
    html{ scroll-behavior:auto; }
    [data-reveal]{ opacity:1; transform:none; transition:none; }
  }

  @media (max-width: 900px){
    .hero-grid{ grid-template-columns:1fr; }
    .services{ grid-template-columns:1fr 1fr; }
    .process-row{ grid-template-columns:60px 1fr; }
    .process-row p{ grid-column:2; }
    .contact-inner{ grid-template-columns:1fr; }
    .contact-left{ border-right:1px solid var(--line); border-bottom:none; }
  }
  @media (max-width: 620px){
    .wrap{ padding:0 20px; }
    nav ul{ display:none; }
    .services{ grid-template-columns:1fr; }
    section{ padding:66px 0; }
    .contact-left, .contact-right{ padding:32px; }
  }
</style>
</head>
<body>

<nav>
  <div class="wrap">
    <a href="#top" class="brand"><span class="mark">H</span>Hoomans Digital</a>
    <div class="nav-links-desktop">
      <ul>
        <li><a href="#services">Services</a></li>
        <li><a href="#process">Process</a></li>
      </ul>
      <a href="#contact" class="nav-cta">Get in touch</a>
    </div>
  </div>
</nav>

<header class="hero" id="top">
  <div class="wrap">
    <div class="hero-grid">
      <div>
        <div class="eyebrow">WEB · SOFTWARE · MOBILE · HOSTING</div>
        <h1 class="headline">A technical studio for businesses that need it built <span class="u">properly</span>.</h1>
        <p class="hero-sub">Hoomans Digital designs and develops websites, software and mobile applications — then hosts and maintains them, so you have one accountable team instead of five vendors.</p>
        <div class="hero-actions">
          <a href="#contact" class="btn-primary">Start a project</a>
          <a href="#services" class="btn-secondary">View services</a>
        </div>
      </div>

      <div class="bracket-frame capability-panel" data-reveal>
        <span class="bc2"></span><span class="bc3"></span>
        <div class="cap-label">What's included</div>
        <ul class="cap-list">
          <li>Web design &amp; development</li>
          <li>Software development</li>
          <li>Mobile app development</li>
          <li>Web hosting &amp; maintenance</li>
        </ul>
        <div class="cap-note">Every engagement is scoped, quoted and delivered by the same team from first call to launch.</div>
      </div>
    </div>
  </div>
</header>

<section id="services">
  <div class="wrap">
    <div class="section-head" data-reveal>
      <div>
        <div class="section-tag">SERVICES</div>
        <h2 class="section-title">Everything a digital product needs, under one roof.</h2>
      </div>
      <p class="section-note">Engage us for a single service, or the full build-and-host lifecycle.</p>
    </div>

    <div class="services" data-reveal>
      <div class="service-card">
        <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="13" rx="1"/><path d="M8 21h8M12 17v4"/></svg>
        <h3>Web Designing</h3>
        <p>Interfaces built around what your users need to do, not what's trending.</p>
      </div>
      <div class="service-card">
        <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 6l-6 6 6 6M16 6l6 6-6 6"/></svg>
        <h3>Web Development</h3>
        <p>Marketing sites to full web applications, built with clean, maintainable code.</p>
      </div>
      <div class="service-card">
        <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M9 9h6v6H9zM4 9h2M4 15h2M18 9h2M18 15h2M9 4v2M15 4v2M9 18v2M15 18v2"/></svg>
        <h3>Software Development</h3>
        <p>Custom internal tools and systems, built around how your business actually runs.</p>
      </div>
      <div class="service-card">
        <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg>
        <h3>Application / Mobile App Development</h3>
        <p>Native and cross-platform apps for iOS and Android, from prototype to release.</p>
      </div>
      <div class="service-card">
        <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="6" rx="1"/><rect x="3" y="14" width="18" height="6" rx="1"/><path d="M7 7h.01M7 17h.01"/></svg>
        <h3>Web Hosting Services</h3>
        <p>Reliable, monitored hosting for everything we build — one less vendor to manage.</p>
      </div>
      <div class="service-card">
        <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2l3 6 6 1-4.5 4.5L17 20l-5-3-5 3 1.5-6.5L4 9l6-1z"/></svg>
        <h3>Ongoing Support</h3>
        <p>Updates, fixes and scaling support after launch — we stay involved.</p>
      </div>
    </div>
  </div>
</section>

<section id="process">
  <div class="wrap">
    <div class="section-head" data-reveal>
      <div>
        <div class="section-tag">PROCESS</div>
        <h2 class="section-title">How an engagement runs, start to finish.</h2>
      </div>
    </div>

    <div class="process-list" data-reveal>
      <div class="process-row">
        <div class="pnum">01</div>
        <h4>Discovery call</h4>
        <p>We talk through what you're building, who it's for, and what success looks like.</p>
      </div>
      <div class="process-row">
        <div class="pnum">02</div>
        <h4>Scope &amp; proposal</h4>
        <p>A clear, fixed scope and timeline before any work begins — no surprise invoices.</p>
      </div>
      <div class="process-row">
        <div class="pnum">03</div>
        <h4>Design &amp; build</h4>
        <p>Regular check-ins as the work progresses, so you're never waiting for a big reveal.</p>
      </div>
      <div class="process-row">
        <div class="pnum">04</div>
        <h4>Launch &amp; host</h4>
        <p>We ship it, host it, and stay on to keep it running and up to date.</p>
      </div>
    </div>
  </div>
</section>

<section id="contact">
  <div class="wrap">
    <div class="section-head" data-reveal>
      <div>
        <div class="section-tag">CONTACT</div>
        <h2 class="section-title">Tell us what you're building.</h2>
      </div>
    </div>

    <div class="contact-inner" data-reveal>
      <div class="contact-left">
        <a href="mailto:hello@hoomansdigital.com" class="contact-email">hello@hoomansdigital.com</a>
        <p>Send a short brief and we'll come back with a scope and timeline — usually within one working day.</p>
      </div>
      <div class="contact-right">
        <div class="r-row">
          <div class="r-label">Based in</div>
          <div class="r-value">Sri Lanka — working with clients worldwide</div>
        </div>
        <div class="r-row">
          <div class="r-label">Services</div>
          <div class="r-value">Web · Software · Mobile · Hosting</div>
        </div>
        <div class="r-row">
          <div class="r-label">Response time</div>
          <div class="r-value">Within one working day</div>
        </div>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="wrap">
    <span>© 2026 Hoomans Digital. All rights reserved.</span>
    <span class="mono">hoomansdigital.com</span>
  </div>
</footer>

<script>
  const items = document.querySelectorAll('[data-reveal]');
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if(e.isIntersecting){
        e.target.classList.add('is-visible');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  items.forEach(i => io.observe(i));
</script>

</body>
</html>
