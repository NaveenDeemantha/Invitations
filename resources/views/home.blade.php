@php
  $phoneDisplay = config('services.hoomans.phone', '+94 70 42 14 986');
  $phoneDigits = preg_replace('/[^0-9]/', '', $phoneDisplay);
  $phoneTel = '+' . $phoneDigits;
  $linkedinUrl = config('services.hoomans.linkedin_url', 'https://www.linkedin.com/company/143003913/');
  $facebookUrl = config('services.hoomans.facebook_url', 'https://www.facebook.com/profile.php?id=61573101604913');
  $sociablekitId = config('services.hoomans.linkedin_sociablekit_id');
  $elfsightId = config('services.hoomans.linkedin_elfsight_id');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hoomans Digital — Web, Software &amp; App Development Studio</title>
<meta name="description" content="Hoomans Digital designs, engineers, and hosts websites, custom software, mobile apps, and digital products — one accountable technical studio from first call to launch.">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Hoomans Digital">
<meta property="og:title" content="Hoomans Digital — Web, Software &amp; App Development Studio">
<meta property="og:description" content="A technical studio for businesses that need websites, software, mobile apps, and digital products built properly.">
<meta property="og:url" content="https://hoomansdigital.com">
<meta property="og:image" content="{{ asset('images/hoomans/og-hoomans.jpg') }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="{{ asset('images/hoomans/og-hoomans.jpg') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/hoomans/favicon-192x192.png') }}?v=2">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/hoomans/favicon-32x32.png') }}?v=2">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/hoomans/apple-touch-icon.png') }}?v=2">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#F4F5F7;
    --surface:#FFFFFF;
    --surface-subtle:#FAFBFC;
    --ink:#10141A;
    --ink-dim:#555E6B;
    --ink-faint:#858F9E;
    --line: rgba(16,20,26,0.11);
    --line-soft: rgba(16,20,26,0.07);
    --cobalt:#2947D2;
    --cobalt-deep:#1B2F94;
    --cobalt-soft: rgba(41,71,210,0.09);
    --emerald:#16A34A;
    --gold:#C4A462;
  }

  *{ margin:0; padding:0; box-sizing:border-box; }
  html{ scroll-behavior:smooth; overflow-x:clip; max-width:100%; }

  body{
    background:var(--bg);
    color:var(--ink);
    font-family:'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    line-height:1.6;
    -webkit-font-smoothing:antialiased;
    overflow-x:clip;
    max-width:100%;
  }

  ::selection{ background:var(--cobalt); color:#fff; }
  a{ color:inherit; }
  button{ font-family:inherit; }
  img, svg, iframe{ max-width:100%; }
  .wrap{ width:100%; max-width:1840px; margin:0 auto; padding:0 clamp(18px, 3.5vw, 56px); }
  .mono{ font-family:'IBM Plex Mono', monospace; }

  /* ---------- TOP NAV ---------- */
  nav.top-nav{
    position:sticky; top:0; z-index:60;
    background:rgba(244,245,247,0.88);
    backdrop-filter:blur(12px);
    -webkit-backdrop-filter:blur(12px);
    border-bottom:1px solid var(--line);
  }
  nav.top-nav .wrap{ display:flex; align-items:center; justify-content:space-between; height:74px; gap:20px; }
  .brand{
    text-decoration:none; color:var(--ink);
    display:inline-flex; align-items:center; flex-shrink:0;
    transition:opacity 0.2s ease;
  }
  .brand:hover{ opacity:0.82; }
  .brand-logo{
    display:block; height:34px; width:auto; object-fit:contain;
  }
  .contact-brand-row{
    display:flex; align-items:center; justify-content:space-between; gap:12px;
    padding-bottom:20px; margin-bottom:22px; border-bottom:1px solid rgba(255,255,255,0.12);
  }
  .contact-brand-icon{ display:block; height:26px; width:auto; opacity:0.95; }
  .footer-brand{ display:inline-flex; align-items:center; gap:10px; }
  .footer-brand-icon{ display:block; height:18px; width:auto; opacity:0.88; }

  .nav-links-desktop{ display:flex; align-items:center; gap:34px; }
  .nav-links-desktop ul{ list-style:none; display:flex; gap:30px; }
  .nav-links-desktop ul a{
    text-decoration:none; font-size:0.88rem; font-weight:500; color:var(--ink-dim);
    transition:color 0.2s ease; position:relative;
  }
  .nav-links-desktop ul a:hover{ color:var(--ink); }

  .status-pill{
    display:inline-flex; align-items:center; gap:7px;
    font-family:'IBM Plex Mono', monospace; font-size:0.72rem; color:var(--ink-dim);
    padding:6px 11px; border:1px solid var(--line); background:var(--surface);
  }
  .status-dot{
    width:7px; height:7px; border-radius:50%; background:var(--emerald);
    box-shadow:0 0 0 3px rgba(22,163,74,0.16);
    animation:pulseDot 2.4s ease-in-out infinite;
  }
  @keyframes pulseDot{
    0%,100%{ box-shadow:0 0 0 3px rgba(22,163,74,0.16); }
    50%{ box-shadow:0 0 0 6px rgba(22,163,74,0.04); }
  }

  .nav-cta{
    background:var(--ink); color:#fff; text-decoration:none;
    font-size:0.85rem; font-weight:600; padding:10px 20px;
    transition:background 0.2s ease, transform 0.15s ease;
    display:inline-flex; align-items:center; gap:6px;
  }
  .nav-cta:hover{ background:var(--cobalt); }
  .nav-cta:active{ transform:scale(0.98); }

  .menu-btn{
    display:none; background:var(--surface); border:1px solid var(--line);
    width:40px; height:40px; align-items:center; justify-content:center;
    cursor:pointer; color:var(--ink);
  }
  .mobile-drawer{
    display:none; border-top:1px solid var(--line); background:var(--surface);
    padding:16px 20px 22px;
  }
  .mobile-drawer.open{ display:block; }
  .mobile-drawer a{
    display:block; padding:11px 0; text-decoration:none; font-size:0.95rem;
    font-weight:500; color:var(--ink); border-bottom:1px solid var(--line-soft);
  }
  .mobile-drawer a:last-child{ border-bottom:none; }
  .mobile-drawer .drawer-cta{
    margin-top:14px; background:var(--ink); color:#fff; text-align:center;
    padding:12px 16px; font-weight:600; border-bottom:none;
  }

  /* ---------- HERO WITH ARCHITECTURAL GRID ---------- */
  header.hero{
    position:relative; padding:clamp(44px, 7vw, 88px) 0 clamp(48px, 7vw, 84px); overflow:hidden;
    background-image:
      linear-gradient(to right, rgba(16,20,26,0.04) 1px, transparent 1px),
      linear-gradient(to bottom, rgba(16,20,26,0.04) 1px, transparent 1px);
    background-size:48px 48px;
  }
  header.hero::after{
    content:''; position:absolute; inset:0; pointer-events:none;
    background:radial-gradient(ellipse 80% 70% at 50% 0%, transparent 35%, var(--bg) 96%);
  }
  header.hero .wrap{ position:relative; z-index:2; }
  .hero-grid{ display:grid; grid-template-columns:minmax(0, 1.15fr) minmax(0, 0.85fr); gap:clamp(28px, 4vw, 72px); align-items:center; }
  .hero-grid > *{ min-width:0; }

  .eyebrow{
    font-family:'IBM Plex Mono', monospace; font-size:clamp(0.7rem, 1.8vw, 0.78rem); font-weight:500;
    color:var(--cobalt); letter-spacing:0.04em;
    display:flex; align-items:center; gap:10px; margin-bottom:20px; flex-wrap:wrap;
  }
  .eyebrow::before{ content:''; width:22px; height:1.5px; background:var(--cobalt); flex-shrink:0; }

  h1.headline{
    font-family:'Sora', sans-serif; font-weight:700;
    font-size:clamp(1.95rem, 3.9vw, 3.85rem);
    line-height:1.1; letter-spacing:-0.02em;
    max-width:780px; color:var(--ink);
    overflow-wrap:break-word;
  }
  h1.headline .u{ position:relative; display:inline-block; z-index:1; }
  h1.headline .u::after{
    content:''; position:absolute; left:-2px; right:-2px; bottom:0.08em; height:0.32em;
    background:rgba(41,71,210,0.16); z-index:-1;
  }

  .hero-sub{
    margin-top:22px; font-size:clamp(0.98rem, 1.1vw, 1.12rem); color:var(--ink-dim); max-width:620px;
  }
  .hero-actions{ margin-top:34px; display:flex; gap:12px; flex-wrap:wrap; }
  .btn-primary{
    background:var(--ink); color:#fff; padding:14px 26px;
    text-decoration:none; font-weight:600; font-size:0.9rem;
    display:inline-flex; align-items:center; gap:8px;
    transition:background 0.2s ease, transform 0.15s ease;
  }
  .btn-primary:hover{ background:var(--cobalt); }
  .btn-primary:active{ transform:scale(0.98); }

  .btn-secondary{
    border:1px solid var(--line); background:var(--surface); color:var(--ink);
    padding:14px 24px; text-decoration:none; font-weight:600; font-size:0.9rem;
    display:inline-flex; align-items:center; gap:8px;
    transition:border-color 0.2s ease, background 0.2s ease;
  }
  .btn-secondary:hover{ border-color:var(--ink); background:var(--surface-subtle); }

  .hero-proof{
    margin-top:36px; padding-top:22px; border-top:1px solid var(--line);
    display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:20px;
    max-width:620px;
  }
  .proof-item .pv{
    font-family:'Sora', sans-serif; font-weight:700; font-size:1.05rem; color:var(--ink);
  }
  .proof-item .pl{
    font-family:'IBM Plex Mono', monospace; font-size:0.7rem; color:var(--ink-faint);
    text-transform:uppercase; letter-spacing:0.04em; margin-top:2px;
  }

  /* ---------- SIGNATURE INTERACTIVE CORNER-BRACKET STUDIO CONSOLE ---------- */
  .bracket-frame{
    position:relative; padding:28px 26px;
    border:1px solid var(--line);
    background:var(--surface);
    box-shadow:0 22px 50px -28px rgba(16,20,26,0.18);
  }
  .bracket-frame::before, .bracket-frame::after,
  .bracket-frame .bc2, .bracket-frame .bc3{
    content:''; position:absolute; width:16px; height:16px; pointer-events:none;
  }
  .bracket-frame::before{ top:-1px; left:-1px; border-top:2px solid var(--cobalt); border-left:2px solid var(--cobalt); }
  .bracket-frame::after{ top:-1px; right:-1px; border-top:2px solid var(--cobalt); border-right:2px solid var(--cobalt); }
  .bracket-frame .bc2{ bottom:-1px; left:-1px; border-bottom:2px solid var(--cobalt); border-left:2px solid var(--cobalt); }
  .bracket-frame .bc3{ bottom:-1px; right:-1px; border-bottom:2px solid var(--cobalt); border-right:2px solid var(--cobalt); }

  .console-top{
    display:flex; align-items:center; justify-content:space-between; gap:12px;
    margin-bottom:18px;
  }
  .cap-label{
    font-family:'IBM Plex Mono', monospace; font-size:0.74rem; color:var(--ink-faint);
    text-transform:uppercase; letter-spacing:0.06em;
  }
  .console-tabs{
    display:grid; grid-template-columns:repeat(4, 1fr); gap:6px;
    margin-bottom:20px; padding:4px; background:var(--bg); border:1px solid var(--line-soft);
  }
  .console-tab{
    border:none; background:transparent; color:var(--ink-dim);
    font-family:'IBM Plex Mono', monospace; font-size:0.74rem; font-weight:500;
    padding:8px 6px; cursor:pointer; transition:all 0.18s ease; text-align:center;
  }
  .console-tab:hover{ color:var(--ink); }
  .console-tab.active{
    background:var(--ink); color:#fff;
  }

  .console-title{
    font-family:'Sora', sans-serif; font-weight:700; font-size:1.08rem;
    color:var(--ink); margin-bottom:8px;
  }
  .console-desc{
    font-size:0.88rem; color:var(--ink-dim); margin-bottom:18px; min-height:44px;
  }
  .cap-list{ list-style:none; display:flex; flex-direction:column; gap:10px; }
  .cap-list li{
    display:flex; align-items:center; gap:10px;
    font-size:0.88rem; font-weight:500; color:var(--ink);
  }
  .cap-list li::before{
    content:''; width:6px; height:6px; background:var(--cobalt); flex-shrink:0;
  }
  .stack-tags{
    margin-top:20px; padding-top:16px; border-top:1px solid var(--line-soft);
    display:flex; flex-wrap:wrap; gap:6px;
  }
  .stack-tag{
    font-family:'IBM Plex Mono', monospace; font-size:0.7rem; color:var(--cobalt-deep);
    background:var(--cobalt-soft); padding:4px 9px;
  }

  /* ---------- SECTIONS ---------- */
  section{ padding:clamp(52px, 7vw, 88px) 0; }
  .section-head{
    display:flex; justify-content:space-between; align-items:flex-end;
    margin-bottom:clamp(28px, 4vw, 44px); gap:18px 24px; flex-wrap:wrap;
  }
  .section-tag{
    font-family:'IBM Plex Mono', monospace; font-size:0.78rem; font-weight:500; color:var(--cobalt);
    display:flex; align-items:center; gap:10px; margin-bottom:12px; letter-spacing:0.04em;
  }
  .section-tag::before{ content:''; width:22px; height:1.5px; background:var(--cobalt); }
  h2.section-title{
    font-family:'Sora', sans-serif; font-weight:700;
    font-size:clamp(1.6rem, 2.6vw, 2.45rem); letter-spacing:-0.015em; max-width:740px; line-height:1.16;
  }
  .section-note{ max-width:400px; font-size:0.94rem; color:var(--ink-dim); }

  /* ---------- SERVICES GRID ---------- */
  .services{
    display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:1px;
    background:var(--line); border:1px solid var(--line);
  }
  .services > *{ min-width:0; }
  .service-card{
    background:var(--surface); padding:34px 28px 28px;
    display:flex; flex-direction:column; justify-content:space-between;
    position:relative; transition:background 0.2s ease;
  }
  .service-card::before{
    content:''; position:absolute; top:0; left:0; right:0; height:2px;
    background:var(--cobalt); transform:scaleX(0); transform-origin:left;
    transition:transform 0.28s ease;
  }
  .service-card:hover{ background:var(--surface-subtle); }
  .service-card:hover::before{ transform:scaleX(1); }
  .service-top{ display:flex; align-items:center; justify-content:space-between; }
  .service-icon{ width:32px; height:32px; color:var(--cobalt); }
  .service-num{ font-family:'IBM Plex Mono', monospace; font-size:0.74rem; color:var(--ink-faint); }
  .service-card h3{
    font-family:'Sora', sans-serif; font-weight:600; font-size:1.05rem; margin:20px 0 9px;
  }
  .service-card p{ font-size:0.88rem; color:var(--ink-dim); }
  .service-meta{
    margin-top:20px; padding-top:14px; border-top:1px solid var(--line-soft);
    font-family:'IBM Plex Mono', monospace; font-size:0.7rem; color:var(--ink-faint);
    letter-spacing:0.02em;
  }

  /* ---------- SOCIAL UPDATES & AUTO-SYNC LINKEDIN FEED ---------- */
  .updates-actions{ display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
  .social-btn{
    display:inline-flex; align-items:center; gap:8px;
    padding:10px 16px; border:1px solid var(--line); background:var(--surface);
    color:var(--ink); text-decoration:none; font-size:0.84rem; font-weight:600;
    transition:border-color 0.2s ease, background 0.2s ease, color 0.2s ease;
  }
  .social-btn:hover{ border-color:var(--cobalt); color:var(--cobalt); background:var(--surface-subtle); }
  .social-btn svg{ width:16px; height:16px; flex-shrink:0; }

  .social-cards-grid{
    display:grid; grid-template-columns:1fr 1fr; gap:1px;
    background:var(--line); border:1px solid var(--line);
  }
  .social-channel-card{
    background:var(--surface); padding:32px 28px;
    display:flex; flex-direction:column; justify-content:space-between; gap:20px;
    transition:background 0.2s ease;
  }
  .social-channel-card:hover{ background:var(--surface-subtle); }
  .channel-head{ display:flex; align-items:center; justify-content:space-between; gap:12px; }
  .channel-badge{
    display:inline-flex; align-items:center; gap:8px;
    font-family:'IBM Plex Mono', monospace; font-size:0.74rem; font-weight:500;
    color:var(--cobalt); letter-spacing:0.04em; text-transform:uppercase;
  }
  .channel-badge svg{ width:18px; height:18px; }
  .social-channel-card h3{
    font-family:'Sora', sans-serif; font-weight:700; font-size:1.12rem; color:var(--ink);
  }
  .social-channel-card p{
    font-size:0.88rem; color:var(--ink-dim); margin-top:8px;
  }
  .channel-link{
    display:inline-flex; align-items:center; gap:8px; align-self:flex-start;
    background:var(--ink); color:#fff; text-decoration:none;
    font-size:0.84rem; font-weight:600; padding:11px 18px;
    transition:background 0.2s ease;
  }
  .channel-link:hover{ background:var(--cobalt); }
  .feed-widget-frame{
    min-height:220px; width:100%; max-width:100%; overflow:hidden;
    padding:clamp(14px, 2.5vw, 28px);
  }
  .feed-widget-frame .sk-ww-linkedin-page-post,
  .feed-widget-frame iframe{
    width:100% !important; max-width:100% !important;
  }

  .contact-socials{ display:flex; gap:10px; flex-wrap:wrap; margin-top:8px; }
  .contact-social-pill{
    display:inline-flex; align-items:center; gap:7px;
    padding:8px 13px; border:1px solid rgba(255,255,255,0.18);
    background:rgba(255,255,255,0.05); color:#F4F5F7;
    text-decoration:none; font-size:0.8rem; font-weight:500;
    transition:border-color 0.2s ease, background 0.2s ease;
  }
  .contact-social-pill:hover{ border-color:#8BA3FF; background:rgba(41,71,210,0.28); color:#fff; }
  .contact-social-pill svg{ width:15px; height:15px; flex-shrink:0; }

  .footer-socials{ display:flex; align-items:center; gap:12px; }
  .footer-socials a{
    display:inline-flex; align-items:center; gap:5px;
    text-decoration:none; color:var(--ink-dim); font-size:0.8rem; font-weight:500;
    transition:color 0.2s ease;
  }
  .footer-socials a:hover{ color:var(--cobalt); }
  .footer-socials svg{ width:15px; height:15px; }

  /* ---------- PROCESS ---------- */
  .process-list{ border-top:1px solid var(--line); }
  .process-row{
    display:grid; grid-template-columns:72px 240px 1fr auto; gap:24px;
    padding:26px 12px; border-bottom:1px solid var(--line); align-items:center;
    transition:background 0.2s ease;
  }
  .process-row:hover{ background:rgba(255,255,255,0.7); }
  .process-row .pnum{ font-family:'IBM Plex Mono', monospace; color:var(--cobalt); font-size:0.84rem; font-weight:500; }
  .process-row h4{ font-family:'Sora', sans-serif; font-weight:600; font-size:1.05rem; }
  .process-row p{ font-size:0.92rem; color:var(--ink-dim); max-width:680px; }
  .process-out{
    font-family:'IBM Plex Mono', monospace; font-size:0.72rem; color:var(--ink-dim);
    border:1px solid var(--line); background:var(--surface); padding:5px 10px; white-space:nowrap;
  }

  /* ---------- CONTACT ---------- */
  .contact-inner{
    display:grid; grid-template-columns:minmax(0, 1.15fr) minmax(0, 0.85fr); gap:0;
    box-shadow:0 24px 60px -34px rgba(16,20,26,0.22);
  }
  .contact-inner > *{ min-width:0; }
  .contact-left{ padding:clamp(24px, 4vw, 44px); border:1px solid var(--line); border-right:none; background:var(--surface); }
  .contact-right{
    padding:clamp(24px, 4vw, 44px); border:1px solid var(--ink); background:var(--ink); color:#fff;
    display:flex; flex-direction:column; justify-content:space-between; gap:28px;
  }
  .email-row{ display:flex; align-items:center; flex-wrap:wrap; gap:14px; }
  .phone-row{
    margin-top:14px; display:flex; align-items:center; flex-wrap:wrap; gap:12px;
  }
  .contact-phone{
    font-family:'IBM Plex Mono', monospace; font-weight:600; font-size:0.98rem;
    color:var(--ink); text-decoration:none; display:inline-flex; align-items:center; gap:8px;
    transition:color 0.2s ease;
  }
  .contact-phone:hover{ color:var(--cobalt); }
  .call-chip{
    display:inline-flex; align-items:center; gap:6px;
    font-family:'IBM Plex Mono', monospace; font-size:0.72rem; font-weight:600;
    color:var(--cobalt-deep); background:var(--cobalt-soft); border:1px solid rgba(41,71,210,0.22);
    padding:5px 11px; text-decoration:none; transition:background 0.2s ease, color 0.2s ease;
  }
  .call-chip:hover{ background:var(--cobalt); color:#fff; }
  .contact-email{
    font-family:'Sora', sans-serif; font-weight:700;
    font-size:clamp(1.25rem, 2.3vw, 1.75rem);
    text-decoration:none; color:var(--ink); border-bottom:2px solid var(--cobalt);
    padding-bottom:3px; display:inline-block; word-break:break-word;
  }
  .copy-btn{
    border:1px solid var(--line); background:var(--bg); color:var(--ink);
    font-family:'IBM Plex Mono', monospace; font-size:0.72rem; font-weight:500;
    padding:7px 12px; cursor:pointer; transition:all 0.2s ease;
  }
  .copy-btn:hover{ border-color:var(--ink); background:var(--surface); }
  .copy-btn.copied{ background:var(--emerald); border-color:var(--emerald); color:#fff; }

  .contact-lead{ margin-top:16px; color:var(--ink-dim); font-size:0.94rem; max-width:580px; }

  .brief-builder{ margin-top:28px; padding-top:24px; border-top:1px solid var(--line-soft); }
  .brief-label{
    font-family:'IBM Plex Mono', monospace; font-size:0.72rem; color:var(--ink-faint);
    text-transform:uppercase; letter-spacing:0.05em; margin-bottom:10px; display:block;
  }
  .topic-pills{ display:flex; flex-wrap:wrap; gap:7px; margin-bottom:14px; }
  .topic-pill{
    border:1px solid var(--line); background:var(--bg); color:var(--ink-dim);
    font-size:0.78rem; font-weight:500; padding:7px 12px; cursor:pointer;
    transition:all 0.18s ease;
  }
  .topic-pill:hover{ border-color:var(--ink); color:var(--ink); }
  .topic-pill.selected{ background:var(--cobalt); border-color:var(--cobalt); color:#fff; }
  .brief-input{
    width:100%; border:1px solid var(--line); background:var(--bg); color:var(--ink);
    padding:12px 14px; font-family:inherit; font-size:0.88rem; resize:vertical;
    min-height:84px; transition:border-color 0.2s ease, background 0.2s ease;
  }
  .brief-input:focus{ outline:none; border-color:var(--cobalt); background:var(--surface); }
  .brief-send{
    margin-top:12px; background:var(--ink); color:#fff; border:none;
    padding:12px 22px; font-size:0.86rem; font-weight:600; cursor:pointer;
    display:inline-flex; align-items:center; gap:8px; transition:background 0.2s ease;
  }
  .brief-send:hover{ background:var(--cobalt); }

  .contact-right .r-label{
    font-family:'IBM Plex Mono', monospace; font-size:0.72rem; opacity:0.52;
    text-transform:uppercase; letter-spacing:0.06em; margin-bottom:5px;
  }
  .contact-right .r-row{ margin-bottom:24px; }
  .contact-right .r-row:last-child{ margin-bottom:0; }
  .contact-right .r-value{ font-size:0.94rem; color:#F4F5F7; }
  .studio-clock{
    padding-top:20px; border-top:1px solid rgba(255,255,255,0.12);
    display:flex; align-items:center; justify-content:space-between; gap:12px;
    font-family:'IBM Plex Mono', monospace; font-size:0.76rem; color:rgba(244,245,247,0.7);
  }
  .studio-clock strong{ color:#fff; font-weight:500; }

  /* ---------- FOOTER ---------- */
  footer{ border-top:1px solid var(--line); padding:30px 0; background:var(--surface); }
  footer .wrap{
    display:flex; justify-content:space-between; align-items:center;
    font-size:0.82rem; color:var(--ink-faint); flex-wrap:wrap; gap:14px;
  }
  .footer-links{ display:flex; gap:20px; flex-wrap:wrap; }
  .footer-links a{ text-decoration:none; transition:color 0.2s ease; }
  .footer-links a:hover{ color:var(--ink); }

  /* ---------- REVEAL MOTION ---------- */
  [data-reveal]{ opacity:0; transform:translateY(16px); transition:opacity 0.6s ease, transform 0.6s ease; }
  [data-reveal].is-visible{ opacity:1; transform:translateY(0); }

  @media (prefers-reduced-motion: reduce){
    html{ scroll-behavior:auto; }
    [data-reveal]{ opacity:1; transform:none; transition:none; }
    .status-dot{ animation:none; }
  }

  /* ---------- RESPONSIVE ---------- */
  @media (max-width: 1080px){
    .status-pill{ display:none; }
    .nav-links-desktop{ gap:22px; }
    .nav-links-desktop ul{ gap:22px; }
  }

  @media (max-width: 980px){
    .hero-grid{ grid-template-columns:1fr; gap:36px; }
    .services{ grid-template-columns:repeat(2, minmax(0, 1fr)); }
    .process-row{ grid-template-columns:52px minmax(0, 1fr); gap:8px 16px; }
    .process-row p, .process-row .process-out{ grid-column:2; justify-self:start; }
    .contact-inner{ grid-template-columns:1fr; }
    .contact-left{ border-right:1px solid var(--line); border-bottom:none; }
  }

  @media (max-width: 840px){
    .nav-links-desktop{ display:none; }
    .menu-btn{ display:inline-flex; }
    nav.top-nav .wrap{ height:64px; }
    .brand-logo{ height:28px; }
  }

  @media (max-width: 680px){
    .services{ grid-template-columns:1fr; }
    .social-cards-grid{ grid-template-columns:1fr; }
    .service-card{ padding:24px 20px 22px; }
    .bracket-frame{ padding:20px 16px; }
    .process-row{ grid-template-columns:1fr; gap:6px; padding:20px 4px; }
    .process-row p, .process-row .process-out{ grid-column:1; }
    .process-out{ margin-top:4px; }
    .hero-actions .btn-primary,
    .hero-actions .btn-secondary{ flex:1 1 140px; justify-content:center; padding:13px 16px; }
    .hero-proof{ gap:10px; }
    .proof-item .pv{ font-size:0.95rem; }
    .proof-item .pl{ font-size:0.65rem; }
    footer .wrap{ flex-direction:column; align-items:flex-start; gap:12px; }
  }

  @media (max-width: 420px){
    .console-tabs{ grid-template-columns:repeat(2, 1fr); }
    .console-top{ flex-wrap:wrap; }
    .brief-send{ width:100%; justify-content:center; }
    .updates-actions{ width:100%; }
    .updates-actions .social-btn{ flex:1 1 120px; justify-content:center; }
  }
</style>
</head>
<body>

<nav class="top-nav">
  <div class="wrap">
    <a href="#top" class="brand" aria-label="Hoomans Digital">
      <img src="{{ asset('images/hoomans/logo-full.png') }}" alt="Hoomans Digital" class="brand-logo">
    </a>

    <div class="nav-links-desktop">
      <ul>
        <li><a href="#services">Services</a></li>
        <li><a href="#updates">Updates</a></li>
        <li><a href="#process">Process</a></li>
      </ul>
      <span class="status-pill"><span class="status-dot"></span>Accepting projects</span>
      <a href="#contact" class="nav-cta">Get in touch <span>&rarr;</span></a>
    </div>

    <button type="button" class="menu-btn" id="menuBtn" aria-label="Toggle menu" aria-expanded="false">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="4" y1="7" x2="20" y2="7"/>
        <line x1="4" y1="12" x2="20" y2="12"/>
        <line x1="4" y1="17" x2="20" y2="17"/>
      </svg>
    </button>
  </div>

  <div class="mobile-drawer" id="mobileDrawer">
    <a href="#services">Services</a>
    <a href="#updates">LinkedIn &amp; Updates</a>
    <a href="#process">Process</a>
    <a href="#contact" class="drawer-cta">Start a project &rarr;</a>
  </div>
</nav>

<header class="hero" id="top">
  <div class="wrap">
    <div class="hero-grid">
      <div>
        <div class="eyebrow">WEB &middot; SOFTWARE &middot; MOBILE &middot; HOSTING</div>
        <h1 class="headline">A technical studio for businesses that need it built <span class="u">properly</span>.</h1>
        <p class="hero-sub">Hoomans Digital designs and engineers websites, custom software, and mobile applications — then hosts and maintains them under one accountable team.</p>

        <div class="hero-actions">
          <a href="#contact" class="btn-primary">Start a project <span>&rarr;</span></a>
          <a href="#services" class="btn-secondary">View services</a>
        </div>

        <div class="hero-proof">
          <div class="proof-item">
            <div class="pv">1 Team</div>
            <div class="pl">Design to Hosting</div>
          </div>
          <div class="proof-item">
            <div class="pv">&lt; 24h</div>
            <div class="pl">Proposal Response</div>
          </div>
          <div class="proof-item">
            <div class="pv">Global</div>
            <div class="pl">Based in Sri Lanka</div>
          </div>
        </div>
      </div>

      <!-- Interactive Studio Capabilities Console -->
      <div class="bracket-frame" data-reveal>
        <span class="bc2"></span><span class="bc3"></span>
        <div class="console-top">
          <span class="cap-label">Studio Capabilities</span>
          <span class="mono" style="font-size:0.72rem; color:var(--cobalt);">04 / Disciplines</span>
        </div>

        <div class="console-tabs" role="tablist" aria-label="Studio disciplines">
          <button type="button" class="console-tab active" data-tab="web" role="tab" aria-selected="true">Web</button>
          <button type="button" class="console-tab" data-tab="software" role="tab" aria-selected="false">Software</button>
          <button type="button" class="console-tab" data-tab="mobile" role="tab" aria-selected="false">Mobile</button>
          <button type="button" class="console-tab" data-tab="hosting" role="tab" aria-selected="false">Hosting</button>
        </div>

        <div id="consoleContent">
          <div class="console-title" id="conTitle">Web Design &amp; Engineering</div>
          <p class="console-desc" id="conDesc">Fast, accessible company websites, landing pages, and full-stack web applications crafted for real conversion and longevity.</p>
          <ul class="cap-list" id="conList">
            <li>Bespoke UI/UX &amp; responsive architecture</li>
            <li>Full-stack web apps &amp; admin portals</li>
            <li>SEO, speed optimization &amp; analytics</li>
          </ul>
          <div class="stack-tags" id="conTags">
            <span class="stack-tag">Laravel</span>
            <span class="stack-tag">Vue / React</span>
            <span class="stack-tag">Tailwind</span>
            <span class="stack-tag">REST APIs</span>
          </div>
        </div>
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
      <p class="section-note">Engage us for a focused build, or let us own the entire design, engineering, and hosting lifecycle.</p>
    </div>

    <div class="services" data-reveal>
      <div class="service-card">
        <div>
          <div class="service-top">
            <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="13" rx="1"/><path d="M8 21h8M12 17v4"/></svg>
            <span class="service-num">01</span>
          </div>
          <h3>Web Designing</h3>
          <p>Clean, purposeful interfaces built around what your visitors actually need to accomplish — sharp on both mobile and desktop.</p>
        </div>
        <div class="service-meta">UI/UX &middot; Design Systems &middot; Mobile-First</div>
      </div>

      <div class="service-card">
        <div>
          <div class="service-top">
            <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M8 6l-6 6 6 6M16 6l6 6-6 6"/></svg>
            <span class="service-num">02</span>
          </div>
          <h3>Web Development</h3>
          <p>From high-converting brand sites to full-featured web platforms with authentication, portals, and real-time workflows.</p>
        </div>
        <div class="service-meta">Laravel &middot; Vue &middot; React &middot; APIs</div>
      </div>

      <div class="service-card">
        <div>
          <div class="service-top">
            <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M9 9h6v6H9zM4 9h2M4 15h2M18 9h2M18 15h2M9 4v2M15 4v2M9 18v2M15 18v2"/></svg>
            <span class="service-num">03</span>
          </div>
          <h3>Software Development</h3>
          <p>Custom internal systems, booking tools, and business automation tailored around how your organization actually operates.</p>
        </div>
        <div class="service-meta">Custom Tools &middot; Databases &middot; Automation</div>
      </div>

      <div class="service-card">
        <div>
          <div class="service-top">
            <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg>
            <span class="service-num">04</span>
          </div>
          <h3>Mobile App Development</h3>
          <p>Polished native and cross-platform applications for iOS and Android, engineered from interactive prototype through store release.</p>
        </div>
        <div class="service-meta">iOS &middot; Android &middot; Cross-Platform</div>
      </div>

      <div class="service-card">
        <div>
          <div class="service-top">
            <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="6" rx="1"/><rect x="3" y="14" width="18" height="6" rx="1"/><path d="M7 7h.01M7 17h.01"/></svg>
            <span class="service-num">05</span>
          </div>
          <h3>Web Hosting Services</h3>
          <p>Fast, secure, monitored Linux &amp; Nginx hosting with automated backups and SSL — so you never have to juggle server vendors.</p>
        </div>
        <div class="service-meta">Ubuntu &middot; Nginx &middot; SSL &middot; Backups</div>
      </div>

      <div class="service-card">
        <div>
          <div class="service-top">
            <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2l3 6 6 1-4.5 4.5L17 20l-5-3-5 3 1.5-6.5L4 9l6-1z"/></svg>
            <span class="service-num">06</span>
          </div>
          <h3>Ongoing Support</h3>
          <p>Continuous updates, feature iterations, and performance tuning after launch — we stay accountable long after day one.</p>
        </div>
        <div class="service-meta">Maintenance &middot; Scaling &middot; Direct Team</div>
      </div>
    </div>
  </div>
</section>

<!-- LATEST UPDATES / LINKEDIN AUTO-SYNC FEED & SOCIAL CHANNELS -->
<section id="updates">
  <div class="wrap">
    <div class="section-head" data-reveal>
      <div>
        <div class="section-tag">UPDATES &amp; SOCIAL</div>
        <h2 class="section-title">Latest from Hoomans Digital.</h2>
      </div>
      <div class="updates-actions">
        <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" class="social-btn">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
          <span>LinkedIn &#8599;</span>
        </a>
        <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" class="social-btn">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
          <span>Facebook &#8599;</span>
        </a>
      </div>
    </div>

    @if($sociablekitId)
      <!-- Auto-Sync LinkedIn Feed via SociableKIT -->
      <div class="bracket-frame feed-widget-frame" data-reveal>
        <span class="bc2"></span><span class="bc3"></span>
        <div class="sk-ww-linkedin-page-post" data-embed-id="{{ $sociablekitId }}"></div>
        <script src="https://widgets.sociablekit.com/linkedin-page-posts/widget.js" defer></script>
      </div>
    @elseif($elfsightId)
      <!-- Auto-Sync LinkedIn Feed via Elfsight -->
      <div class="bracket-frame feed-widget-frame" data-reveal>
        <span class="bc2"></span><span class="bc3"></span>
        <div class="elfsight-app-{{ $elfsightId }}" data-elfsight-app-lazy></div>
        <script src="https://static.elfsight.com/platform/platform.js" async></script>
      </div>
    @else
      <!-- Clean Studio Social Channels (Automatically switches to live LinkedIn post feed once LINKEDIN_SOCIABLEKIT_ID or LINKEDIN_ELFSIGHT_ID is set in .env) -->
      <div class="social-cards-grid" data-reveal>
        <div class="social-channel-card">
          <div>
            <div class="channel-head">
              <span class="channel-badge">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                LinkedIn
              </span>
              <span class="mono" style="font-size:0.72rem; color:var(--ink-faint);">@hoomans-digital</span>
            </div>
            <h3 style="margin-top:16px;">Engineering Notes &amp; Studio Launches</h3>
            <p>Follow our LinkedIn company page for project launches, engineering insights, and behind-the-scenes updates from the Hoomans Digital team.</p>
          </div>
          <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" class="channel-link">
            <span>View Posts on LinkedIn</span>
            <span>&#8599;</span>
          </a>
        </div>

        <div class="social-channel-card">
          <div>
            <div class="channel-head">
              <span class="channel-badge">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
                Facebook
              </span>
              <span class="mono" style="font-size:0.72rem; color:var(--ink-faint);">Official Page</span>
            </div>
            <h3 style="margin-top:16px;">Community &amp; Client Highlights</h3>
            <p>Connect with us on Facebook for studio news, recent web and app showcases, and direct messaging with our team.</p>
          </div>
          <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" class="channel-link">
            <span>Visit Facebook Page</span>
            <span>&#8599;</span>
          </a>
        </div>
      </div>
    @endif
  </div>
</section>

<section id="process">
  <div class="wrap">
    <div class="section-head" data-reveal>
      <div>
        <div class="section-tag">PROCESS</div>
        <h2 class="section-title">How an engagement runs, start to finish.</h2>
      </div>
      <p class="section-note">Clear milestones, direct communication, and zero surprise invoices.</p>
    </div>

    <div class="process-list" data-reveal>
      <div class="process-row">
        <div class="pnum">01</div>
        <h4>Discovery call</h4>
        <p>We talk through what you're building, who it's for, and what success looks like in practical terms.</p>
        <span class="process-out">Goals &amp; architecture</span>
      </div>
      <div class="process-row">
        <div class="pnum">02</div>
        <h4>Scope &amp; proposal</h4>
        <p>A clear, fixed scope, deliverables list, and timeline before any work begins — no hidden fees.</p>
        <span class="process-out">Fixed quote &amp; roadmap</span>
      </div>
      <div class="process-row">
        <div class="pnum">03</div>
        <h4>Design &amp; build</h4>
        <p>Regular live preview links as we build, so you test progress early rather than waiting for a big reveal.</p>
        <span class="process-out">Live staging previews</span>
      </div>
      <div class="process-row">
        <div class="pnum">04</div>
        <h4>Launch &amp; host</h4>
        <p>We deploy it to production, configure hosting &amp; SSL, and stay on to keep everything fast and updated.</p>
        <span class="process-out">Production &amp; support</span>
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
      <p class="section-note">Direct access to the engineers who will scope and ship your project.</p>
    </div>

    <div class="contact-inner" data-reveal>
      <div class="contact-left">
        <div class="email-row">
          <a href="mailto:hello@hoomansdigital.com" class="contact-email">hello@hoomansdigital.com</a>
          <button type="button" class="copy-btn" id="copyEmailBtn">Copy email</button>
        </div>
        <div class="phone-row">
          <a href="tel:{{ $phoneTel }}" class="contact-phone">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span>{{ $phoneDisplay }}</span>
          </a>
          <a href="tel:{{ $phoneTel }}" class="call-chip">
            <span>Call directly</span>
          </a>
        </div>
        <p class="contact-lead">Send a short brief below, email us, or call directly — we typically reply with a clear scope and timeline within one working day.</p>

        <div class="brief-builder">
          <span class="brief-label">Quick Project Brief</span>
          <div class="topic-pills" id="topicPills">
            <button type="button" class="topic-pill selected" data-topic="Website">Website</button>
            <button type="button" class="topic-pill" data-topic="Custom Software">Custom Software</button>
            <button type="button" class="topic-pill" data-topic="Mobile App">Mobile App</button>
            <button type="button" class="topic-pill" data-topic="Hosting">Hosting</button>
          </div>
          <textarea id="briefNote" class="brief-input" placeholder="Briefly describe your project, timeline, or goals..."></textarea>
          <button type="button" class="brief-send" id="sendBriefBtn">Compose Email Brief <span>&rarr;</span></button>
        </div>
      </div>

      <div class="contact-right">
        <div>
          <div class="contact-brand-row">
            <img src="{{ asset('images/hoomans/icon-white.png') }}" alt="Hoomans Digital mark" class="contact-brand-icon">
            <span class="mono" style="font-size:0.7rem; letter-spacing:0.08em; opacity:0.65;">HOOMANS DIGITAL</span>
          </div>
          <div class="r-row">
            <div class="r-label">Direct phone</div>
            <div class="r-value">
              <a href="tel:{{ $phoneTel }}" class="mono" style="color:#fff; text-decoration:none; border-bottom:1px solid rgba(255,255,255,0.28);">{{ $phoneDisplay }}</a>
            </div>
          </div>
          <div class="r-row">
            <div class="r-label">Based in</div>
            <div class="r-value">Sri Lanka &mdash; working with clients worldwide</div>
          </div>
          <div class="r-row">
            <div class="r-label">Core disciplines</div>
            <div class="r-value">Web &middot; Software &middot; Mobile &middot; Hosting</div>
          </div>
          <div class="r-row">
            <div class="r-label">Response time</div>
            <div class="r-value">Within one working day</div>
          </div>
          <div class="r-row">
            <div class="r-label">Social channels</div>
            <div class="contact-socials">
              <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" class="contact-social-pill">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                <span>LinkedIn</span>
              </a>
              <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" class="contact-social-pill">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
                <span>Facebook</span>
              </a>
            </div>
          </div>
        </div>

        <div class="studio-clock">
          <span>STUDIO LOCAL TIME (LK)</span>
          <strong id="lkClock">--:--</strong>
        </div>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="wrap">
    <span class="footer-brand">
      <img src="{{ asset('images/hoomans/icon.png') }}" alt="" class="footer-brand-icon" aria-hidden="true">
      <span>&copy; 2026 Hoomans Digital. All rights reserved.</span>
    </span>
    <div class="footer-links">
      <a href="#services">Services</a>
      <a href="#updates">Updates</a>
      <a href="#process">Process</a>
      <a href="#contact">Contact</a>
    </div>
    <div class="footer-socials">
      <a href="tel:{{ $phoneTel }}" class="mono">{{ $phoneDisplay }}</a>
      <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Hoomans Digital on LinkedIn">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
        <span>LinkedIn</span>
      </a>
      <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Hoomans Digital on Facebook">
        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
        <span>Facebook</span>
      </a>
      <span class="mono" style="margin-left:6px;">hoomansdigital.com</span>
    </div>
  </div>
</footer>

<script>
  // 1. Scroll reveal
  const items = document.querySelectorAll('[data-reveal]');
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('is-visible');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.1 });
  items.forEach(i => io.observe(i));

  // 2. Mobile nav drawer
  const menuBtn = document.getElementById('menuBtn');
  const mobileDrawer = document.getElementById('mobileDrawer');
  if (menuBtn && mobileDrawer) {
    menuBtn.addEventListener('click', () => {
      const open = mobileDrawer.classList.toggle('open');
      menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    mobileDrawer.querySelectorAll('a').forEach(a => {
      a.addEventListener('click', () => {
        mobileDrawer.classList.remove('open');
        menuBtn.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // 3. Interactive Hero Capabilities Console
  const disciplines = {
    web: {
      title: 'Web Design & Engineering',
      desc: 'Fast, accessible company websites, landing pages, and full-stack web applications crafted for real conversion and longevity.',
      items: ['Bespoke UI/UX & responsive architecture', 'Full-stack web apps & admin portals', 'SEO, speed optimization & analytics'],
      tags: ['Laravel', 'Vue / React', 'Tailwind', 'REST APIs'],
    },
    software: {
      title: 'Custom Software Systems',
      desc: 'Tailored internal tools, dashboards, and workflow platforms engineered around the exact way your business operates.',
      items: ['Role-based admin & operations portals', 'Database modeling & CSV/PDF reporting', 'Third-party & WhatsApp integrations'],
      tags: ['PHP / Laravel', 'MySQL', 'Node.js', 'Automation'],
    },
    mobile: {
      title: 'Mobile App Development',
      desc: 'Smooth, reliable iOS and Android apps built from interactive wireframes through store submission and ongoing updates.',
      items: ['iOS & Android cross-platform builds', 'Offline-ready data & push notifications', 'App Store & Play Store deployment'],
      tags: ['Flutter', 'React Native', 'iOS', 'Android'],
    },
    hosting: {
      title: 'Managed Hosting & Care',
      desc: 'Monitored server infrastructure, SSL security, and ongoing technical support handled directly by the team that built your product.',
      items: ['Ubuntu & Nginx performance tuning', 'Automated daily backups & HTTPS SSL', 'Direct engineering support & updates'],
      tags: ['Linux VPS', 'Nginx', 'SSL / TLS', 'CI/CD'],
    },
  };

  const conTitle = document.getElementById('conTitle');
  const conDesc = document.getElementById('conDesc');
  const conList = document.getElementById('conList');
  const conTags = document.getElementById('conTags');

  document.querySelectorAll('.console-tab').forEach(btn => {
    btn.addEventListener('click', () => {
      const key = btn.dataset.tab;
      const d = disciplines[key];
      if (!d) return;
      document.querySelectorAll('.console-tab').forEach(b => {
        b.classList.remove('active');
        b.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('active');
      btn.setAttribute('aria-selected', 'true');
      conTitle.textContent = d.title;
      conDesc.textContent = d.desc;
      conList.innerHTML = d.items.map(i => `<li>${i}</li>`).join('');
      conTags.innerHTML = d.tags.map(t => `<span class="stack-tag">${t}</span>`).join('');
    });
  });

  // 4. Copy email button
  const copyEmailBtn = document.getElementById('copyEmailBtn');
  if (copyEmailBtn) {
    copyEmailBtn.addEventListener('click', () => {
      navigator.clipboard.writeText('hello@hoomansdigital.com').then(() => {
        copyEmailBtn.textContent = 'Copied!';
        copyEmailBtn.classList.add('copied');
        setTimeout(() => {
          copyEmailBtn.textContent = 'Copy email';
          copyEmailBtn.classList.remove('copied');
        }, 2000);
      });
    });
  }

  // 5. Interactive Quick Brief Composer
  const selectedTopics = new Set(['Website']);
  const syncTopicUI = () => {
    document.querySelectorAll('.topic-pill').forEach(p => {
      p.classList.toggle('selected', selectedTopics.has(p.dataset.topic));
    });
  };
  document.querySelectorAll('.topic-pill').forEach(pill => {
    pill.addEventListener('click', () => {
      const t = pill.dataset.topic;
      if (selectedTopics.has(t) && selectedTopics.size > 1) selectedTopics.delete(t);
      else selectedTopics.add(t);
      syncTopicUI();
    });
  });

  const sendBriefBtn = document.getElementById('sendBriefBtn');
  const briefNote = document.getElementById('briefNote');
  if (sendBriefBtn) {
    sendBriefBtn.addEventListener('click', () => {
      const topics = Array.from(selectedTopics).join(', ');
      const note = (briefNote?.value || '').trim();
      const subject = `Project Inquiry (${topics}) — Hoomans Digital`;
      const body = `Hi Hoomans Digital team,\n\nI'm interested in: ${topics}\n\nProject details:\n${note || '[Share your goals, timeline, or ideas here]'}\n\nThanks!`;
      window.location.href = `mailto:hello@hoomansdigital.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    });
  }

  // 6. Live Sri Lanka Studio Clock
  const lkClock = document.getElementById('lkClock');
  const updateClock = () => {
    if (!lkClock) return;
    try {
      const now = new Date();
      lkClock.textContent = now.toLocaleTimeString('en-US', {
        timeZone: 'Asia/Colombo',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true,
      });
    } catch (_) {}
  };
  updateClock();
  setInterval(updateClock, 30000);
</script>

</body>
</html>
