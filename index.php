<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ChatSpace — Where Students Actually Talk</title>
<link href="https://fonts.googleapis.com/css2?family=Cabinet+Grotesk:wght@400;500;700;800;900&family=Satoshi:wght@400;500;700&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}

:root{
  --bg:     #080810;
  --card:   #0f0f1a;
  --card2:  #15152a;
  --border: rgba(255,255,255,0.07);
  --text:   #f0f0ff;
  --muted:  #6b6b90;
  --p:      #7c6af7;
  --p2:     #a78bfa;
  --g:      #34d399;
  --y:      #fbbf24;
  --r:      #f87171;
  --b:      #38bdf8;
}

html{scroll-behavior:smooth;}

body{
  background:var(--bg);
  font-family:'Satoshi',sans-serif;
  color:var(--text);
  overflow-x:hidden;
  cursor:none;
}

/* ── CUSTOM CURSOR ── */
.cursor{
  width:12px;height:12px;
  background:var(--p);
  border-radius:50%;
  position:fixed;pointer-events:none;
  z-index:9999;
  transform:translate(-50%,-50%);
  transition:width 0.2s,height 0.2s,background 0.2s;
  mix-blend-mode:screen;
}
.cursor-ring{
  width:36px;height:36px;
  border:1.5px solid rgba(124,106,247,0.5);
  border-radius:50%;
  position:fixed;pointer-events:none;
  z-index:9998;
  transform:translate(-50%,-50%);
  transition:all 0.12s ease;
}

/* ── NOISE OVERLAY ── */
body::after{
  content:"";
  position:fixed;inset:0;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
  pointer-events:none;z-index:1000;opacity:0.5;
}

/* ── NAVBAR ── */
.nav{
  position:fixed;top:0;left:0;right:0;z-index:500;
  padding:16px 48px;
  display:flex;align-items:center;justify-content:space-between;
  background:rgba(8,8,16,0.7);
  backdrop-filter:blur(24px);
  border-bottom:1px solid var(--border);
  animation:fadeDown 0.6s ease both;
}
@keyframes fadeDown{from{opacity:0;transform:translateY(-20px);}to{opacity:1;transform:translateY(0);}}

.nav-logo{
  display:flex;align-items:center;gap:10px;
  font-family:'Cabinet Grotesk',sans-serif;
  font-weight:900;font-size:22px;letter-spacing:-0.5px;
}
.logo-icon{
  width:36px;height:36px;
  background:linear-gradient(135deg,var(--p),#f76a8c);
  border-radius:10px;
  display:flex;align-items:center;justify-content:center;
  font-size:17px;
}
.nav-links{display:flex;align-items:center;gap:8px;}
.nav-link{
  padding:8px 16px;border-radius:8px;
  color:var(--muted);text-decoration:none;font-size:14px;font-weight:500;
  transition:color 0.2s,background 0.2s;
}
.nav-link:hover{color:var(--text);background:rgba(255,255,255,0.06);}
.nav-cta{
  padding:9px 20px;border-radius:10px;
  background:linear-gradient(135deg,var(--p),#9b7ff7);
  color:#fff;text-decoration:none;font-size:14px;font-weight:700;
  font-family:'Cabinet Grotesk',sans-serif;
  letter-spacing:0.2px;
  transition:opacity 0.2s,transform 0.15s;
  box-shadow:0 0 20px rgba(124,106,247,0.35);
}
.nav-cta:hover{opacity:0.88;transform:translateY(-1px);}

/* ── HERO ── */
.hero{
  min-height:100vh;
  display:flex;flex-direction:column;
  align-items:center;justify-content:center;
  text-align:center;
  padding:120px 24px 80px;
  position:relative;
  overflow:hidden;
}

/* mesh gradient bg */
.hero-bg{
  position:absolute;inset:0;z-index:0;
  background:
    radial-gradient(ellipse 60% 50% at 20% 40%, rgba(124,106,247,0.18) 0%, transparent 60%),
    radial-gradient(ellipse 50% 40% at 80% 60%, rgba(247,106,140,0.14) 0%, transparent 60%),
    radial-gradient(ellipse 40% 50% at 50% 10%, rgba(56,189,248,0.1) 0%, transparent 60%);
}

/* floating blobs */
.blob{
  position:absolute;border-radius:50%;filter:blur(70px);opacity:0.2;
  animation:blobFloat 8s ease-in-out infinite alternate;
  pointer-events:none;
}
.blob1{width:400px;height:400px;background:var(--p);top:-100px;left:-100px;animation-delay:0s;}
.blob2{width:300px;height:300px;background:#f76a8c;bottom:-80px;right:-60px;animation-delay:-4s;}
.blob3{width:250px;height:250px;background:var(--b);top:50%;left:60%;animation-delay:-2s;}
@keyframes blobFloat{from{transform:translate(0,0) scale(1);}to{transform:translate(30px,20px) scale(1.1);}}

/* floating emoji */
.float-emoji{
  position:absolute;font-size:28px;
  animation:floatUp 6s ease-in-out infinite;
  pointer-events:none;opacity:0.7;
}
.fe1{top:15%;left:8%;animation-delay:0s;}
.fe2{top:25%;right:10%;animation-delay:-1.5s;font-size:22px;}
.fe3{bottom:25%;left:12%;animation-delay:-3s;font-size:24px;}
.fe4{bottom:20%;right:8%;animation-delay:-4.5s;}
.fe5{top:60%;left:5%;animation-delay:-2s;font-size:20px;}
.fe6{top:10%;right:25%;animation-delay:-0.8s;font-size:18px;}
@keyframes floatUp{
  0%,100%{transform:translateY(0) rotate(-5deg);}
  50%{transform:translateY(-20px) rotate(5deg);}
}

.hero-content{position:relative;z-index:2;max-width:780px;}

/* badge */
.badge{
  display:inline-flex;align-items:center;gap:6px;
  background:rgba(124,106,247,0.12);
  border:1px solid rgba(124,106,247,0.3);
  border-radius:50px;
  padding:6px 14px;
  font-size:12px;font-weight:600;
  letter-spacing:0.5px;
  color:var(--p2);
  margin-bottom:24px;
  animation:fadeUp 0.6s 0.1s ease both;
}
.badge-dot{width:6px;height:6px;background:var(--g);border-radius:50%;animation:pulse 2s infinite;}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.5;transform:scale(1.5);}}

.hero h1{
  font-family:'Cabinet Grotesk',sans-serif;
  font-size:clamp(48px,8vw,88px);
  font-weight:900;
  line-height:1.0;
  letter-spacing:-3px;
  margin-bottom:24px;
  animation:fadeUp 0.6s 0.2s ease both;
}

.grad-text{
  background:linear-gradient(135deg,var(--p2) 0%,#f76a8c 50%,var(--y) 100%);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}

.hero p{
  font-size:clamp(16px,2.5vw,20px);
  color:var(--muted);
  line-height:1.7;
  max-width:520px;
  margin:0 auto 40px;
  animation:fadeUp 0.6s 0.3s ease both;
}

.hero-btns{
  display:flex;align-items:center;justify-content:center;gap:12px;
  flex-wrap:wrap;
  animation:fadeUp 0.6s 0.4s ease both;
}

.btn-main{
  display:inline-flex;align-items:center;gap:8px;
  padding:14px 28px;border-radius:12px;
  background:linear-gradient(135deg,var(--p),#f76a8c);
  color:#fff;text-decoration:none;
  font-family:'Cabinet Grotesk',sans-serif;
  font-size:16px;font-weight:800;
  box-shadow:0 0 30px rgba(124,106,247,0.4);
  transition:transform 0.2s,box-shadow 0.2s;
}
.btn-main:hover{transform:translateY(-3px) scale(1.02);box-shadow:0 0 50px rgba(124,106,247,0.6);}

.btn-ghost{
  display:inline-flex;align-items:center;gap:8px;
  padding:14px 28px;border-radius:12px;
  background:rgba(255,255,255,0.05);
  border:1px solid var(--border);
  color:var(--text);text-decoration:none;
  font-family:'Cabinet Grotesk',sans-serif;
  font-size:16px;font-weight:700;
  transition:background 0.2s,transform 0.2s;
}
.btn-ghost:hover{background:rgba(255,255,255,0.09);transform:translateY(-2px);}

/* stats row */
.stats-row{
  display:flex;align-items:center;justify-content:center;gap:32px;
  margin-top:56px;
  flex-wrap:wrap;
  animation:fadeUp 0.6s 0.5s ease both;
}
.stat-item{text-align:center;}
.stat-num{
  font-family:'Cabinet Grotesk',sans-serif;
  font-size:28px;font-weight:900;
  background:linear-gradient(135deg,var(--p2),var(--b));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.stat-label{font-size:12px;color:var(--muted);margin-top:2px;letter-spacing:0.3px;}
.stat-div{width:1px;height:32px;background:var(--border);}

@keyframes fadeUp{from{opacity:0;transform:translateY(24px);}to{opacity:1;transform:translateY(0);}}

/* ── MARQUEE ── */
.marquee-wrap{
  padding:20px 0;
  background:rgba(124,106,247,0.06);
  border-top:1px solid var(--border);
  border-bottom:1px solid var(--border);
  overflow:hidden;
  position:relative;z-index:2;
}
.marquee-track{
  display:flex;gap:40px;
  animation:marquee 18s linear infinite;
  white-space:nowrap;width:max-content;
}
.marquee-track:hover{animation-play-state:paused;}
.marquee-item{
  display:flex;align-items:center;gap:8px;
  font-size:13px;font-weight:600;
  color:var(--muted);letter-spacing:0.3px;
  text-transform:uppercase;
}
.marquee-item span{font-size:16px;}
@keyframes marquee{from{transform:translateX(0);}to{transform:translateX(-50%);}}

/* ── FEATURES ── */
.section{padding:100px 48px;position:relative;z-index:2;}
.section-label{
  display:inline-flex;align-items:center;gap:6px;
  font-size:11px;font-weight:700;
  letter-spacing:1.5px;text-transform:uppercase;
  color:var(--p2);margin-bottom:14px;
}
.section-title{
  font-family:'Cabinet Grotesk',sans-serif;
  font-size:clamp(32px,5vw,52px);
  font-weight:900;letter-spacing:-2px;
  line-height:1.1;margin-bottom:16px;
}
.section-sub{font-size:17px;color:var(--muted);max-width:480px;line-height:1.7;}

.features-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
  gap:16px;
  margin-top:56px;
}

.feat-card{
  background:var(--card);
  border:1px solid var(--border);
  border-radius:20px;
  padding:28px;
  position:relative;
  overflow:hidden;
  transition:transform 0.25s,border-color 0.25s,box-shadow 0.25s;
  cursor:default;
}
.feat-card::before{
  content:"";position:absolute;inset:0;
  background:radial-gradient(circle at top left,rgba(124,106,247,0.07),transparent 60%);
  opacity:0;transition:opacity 0.3s;
}
.feat-card:hover{transform:translateY(-6px);border-color:rgba(124,106,247,0.3);box-shadow:0 20px 60px rgba(0,0,0,0.4);}
.feat-card:hover::before{opacity:1;}

.feat-icon{
  width:48px;height:48px;border-radius:14px;
  display:flex;align-items:center;justify-content:center;
  font-size:22px;margin-bottom:18px;
}
.feat-card h3{
  font-family:'Cabinet Grotesk',sans-serif;
  font-size:19px;font-weight:800;
  letter-spacing:-0.4px;margin-bottom:8px;
}
.feat-card p{font-size:14px;color:var(--muted);line-height:1.65;}

/* colour variants */
.ic-p{background:rgba(124,106,247,0.15);}
.ic-g{background:rgba(52,211,153,0.12);}
.ic-y{background:rgba(251,191,36,0.12);}
.ic-r{background:rgba(248,113,113,0.12);}
.ic-b{background:rgba(56,189,248,0.12);}
.ic-o{background:rgba(251,146,60,0.12);}

/* ── HOW IT WORKS ── */
.how-wrap{
  max-width:900px;margin:56px auto 0;
  display:grid;grid-template-columns:repeat(3,1fr);gap:20px;
}
.step-card{
  background:var(--card2);
  border:1px solid var(--border);
  border-radius:20px;padding:28px 24px;
  text-align:center;
  transition:transform 0.2s;
}
.step-card:hover{transform:translateY(-4px);}
.step-num{
  width:40px;height:40px;border-radius:50%;
  background:linear-gradient(135deg,var(--p),#f76a8c);
  display:flex;align-items:center;justify-content:center;
  font-family:'Cabinet Grotesk',sans-serif;
  font-weight:900;font-size:16px;color:#fff;
  margin:0 auto 16px;
}
.step-card h3{font-family:'Cabinet Grotesk',sans-serif;font-size:17px;font-weight:800;margin-bottom:8px;letter-spacing:-0.3px;}
.step-card p{font-size:13px;color:var(--muted);line-height:1.6;}

/* ── CHAT PREVIEW ── */
.preview-wrap{
  max-width:680px;margin:56px auto 0;
  background:var(--card);
  border:1px solid var(--border);
  border-radius:20px;
  overflow:hidden;
  box-shadow:0 40px 100px rgba(0,0,0,0.5);
}
.preview-header{
  background:rgba(124,106,247,0.12);
  border-bottom:1px solid var(--border);
  padding:14px 18px;
  display:flex;align-items:center;gap:10px;
}
.preview-dot{width:8px;height:8px;border-radius:50%;}
.preview-msgs{padding:18px;display:flex;flex-direction:column;gap:10px;}
.pm{display:flex;align-items:flex-end;gap:8px;}
.pm.right{flex-direction:row-reverse;}
.pm-av{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;flex-shrink:0;}
.pm-bubble{padding:9px 13px;border-radius:14px;font-size:13px;max-width:65%;}
.pm.left .pm-bubble{background:var(--card2);border:1px solid var(--border);border-bottom-left-radius:3px;}
.pm.right .pm-bubble{background:linear-gradient(135deg,var(--p),#9b7ff7);border-bottom-right-radius:3px;color:#fff;}
.pm-name{font-size:10px;font-weight:700;color:var(--p2);margin-bottom:3px;font-family:'Cabinet Grotesk',sans-serif;}
.pm.right .pm-name{display:none;}
.pm-time{font-size:9px;opacity:0.4;text-align:right;margin-top:3px;}
.typing-row{display:flex;align-items:center;gap:8px;padding:0 18px 14px;}
.typing-av{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#34d399,#059669);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;}
.typing-bubble{background:var(--card2);border:1px solid var(--border);border-radius:14px;border-bottom-left-radius:3px;padding:10px 14px;display:flex;gap:4px;align-items:center;}
.dot{width:6px;height:6px;border-radius:50%;background:var(--muted);animation:typingDot 1.4s infinite ease-in-out;}
.dot:nth-child(2){animation-delay:0.2s;}
.dot:nth-child(3){animation-delay:0.4s;}
@keyframes typingDot{0%,60%,100%{transform:translateY(0);}30%{transform:translateY(-6px);}}

/* ── CTA SECTION ── */
.cta-section{
  padding:100px 24px;text-align:center;
  position:relative;z-index:2;overflow:hidden;
}
.cta-bg{
  position:absolute;inset:0;
  background:radial-gradient(ellipse 70% 60% at 50% 50%,rgba(124,106,247,0.15),transparent 70%);
  pointer-events:none;
}
.cta-section h2{
  font-family:'Cabinet Grotesk',sans-serif;
  font-size:clamp(36px,6vw,64px);
  font-weight:900;letter-spacing:-2px;
  line-height:1.1;margin-bottom:20px;
  position:relative;z-index:1;
}
.cta-section p{font-size:17px;color:var(--muted);margin-bottom:36px;position:relative;z-index:1;}
.cta-section .btn-main{position:relative;z-index:1;font-size:17px;padding:16px 36px;}

/* ── FOOTER ── */
footer{
  border-top:1px solid var(--border);
  padding:32px 48px;
  display:flex;align-items:center;justify-content:space-between;
  position:relative;z-index:2;
  flex-wrap:wrap;gap:16px;
}
.footer-brand{
  display:flex;align-items:center;gap:8px;
  font-family:'Cabinet Grotesk',sans-serif;
  font-weight:800;font-size:16px;
}
.footer-links{display:flex;gap:20px;}
.footer-links a{color:var(--muted);text-decoration:none;font-size:13px;transition:color 0.2s;}
.footer-links a:hover{color:var(--text);}
.footer-copy{font-size:12px;color:var(--muted);}

/* ── SCROLL REVEAL ── */
.reveal{opacity:0;transform:translateY(30px);transition:opacity 0.6s ease,transform 0.6s ease;}
.reveal.visible{opacity:1;transform:translateY(0);}
</style>
</head>
<body>

<!-- custom cursor -->
<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

<!-- NAVBAR -->
<nav class="nav">
  <div class="nav-logo">
    <div class="logo-icon">💬</div>
    ChatSpace
  </div>
  <div class="nav-links">
    <a href="#features" class="nav-link">Features</a>
    <a href="#how" class="nav-link">How it works</a>
    <a href="login.php" class="nav-link">Login</a>
    <a href="register.php" class="nav-cta">Get Started 🚀</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="blob blob1"></div>
  <div class="blob blob2"></div>
  <div class="blob blob3"></div>

  <!-- floating emojis -->
  <div class="float-emoji fe1">📚</div>
  <div class="float-emoji fe2">🎯</div>
  <div class="float-emoji fe3">💡</div>
  <div class="float-emoji fe4">🔥</div>
  <div class="float-emoji fe5">⚡</div>
  <div class="float-emoji fe6">✨</div>

  <div class="hero-content">
    <div class="badge">
      <span class="badge-dot"></span>
      Built for students, by students
    </div>

    <h1>Study.<br><span class="grad-text">Chat. Vibe.</span></h1>

    <p>The only chat app that actually gets students. Jump into subject rooms, share notes, ask questions and link up with your whole class — no cap. 🎓</p>

    <div class="hero-btns">
      <a href="register.php" class="btn-main">
        Start Chatting Free
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </a>
      <a href="login.php" class="btn-ghost">
        Already got an acc? →
      </a>
    </div>

    <div class="stats-row">
      <div class="stat-item">
        <div class="stat-num">100%</div>
        <div class="stat-label">Free forever</div>
      </div>
      <div class="stat-div"></div>
      <div class="stat-item">
        <div class="stat-num">Real-time</div>
        <div class="stat-label">Instant messages</div>
      </div>
      <div class="stat-div"></div>
      <div class="stat-item">
        <div class="stat-num">No ads</div>
        <div class="stat-label">Zero distractions</div>
      </div>
    </div>
  </div>
</section>

<!-- MARQUEE -->
<div class="marquee-wrap">
  <div class="marquee-track">
    <div class="marquee-item"><span>📐</span> Maths</div>
    <div class="marquee-item"><span>🔬</span> Science</div>
    <div class="marquee-item"><span>💻</span> Web Tech</div>
    <div class="marquee-item"><span>🗄️</span> DBMS</div>
    <div class="marquee-item"><span>🌐</span> Networks</div>
    <div class="marquee-item"><span>⚙️</span> OS</div>
    <div class="marquee-item"><span>📊</span> Statistics</div>
    <div class="marquee-item"><span>🎨</span> Design</div>
    <div class="marquee-item"><span>📝</span> English</div>
    <div class="marquee-item"><span>🧠</span> AI & ML</div>
    <!-- duplicate for infinite loop -->
    <div class="marquee-item"><span>📐</span> Maths</div>
    <div class="marquee-item"><span>🔬</span> Science</div>
    <div class="marquee-item"><span>💻</span> Web Tech</div>
    <div class="marquee-item"><span>🗄️</span> DBMS</div>
    <div class="marquee-item"><span>🌐</span> Networks</div>
    <div class="marquee-item"><span>⚙️</span> OS</div>
    <div class="marquee-item"><span>📊</span> Statistics</div>
    <div class="marquee-item"><span>🎨</span> Design</div>
    <div class="marquee-item"><span>📝</span> English</div>
    <div class="marquee-item"><span>🧠</span> AI & ML</div>
  </div>
</div>

<!-- FEATURES -->
<section class="section" id="features">
  <div style="max-width:1100px;margin:0 auto;">
    <div class="reveal">
      <div class="section-label">✦ Why ChatSpace</div>
      <h2 class="section-title">Built different.<br>For students who <span class="grad-text">actually</span> study.</h2>
      <p class="section-sub">No randos. No spam. Just your class, your subjects, your convos. Finally an app that respects your grind.</p>
    </div>

    <div class="features-grid reveal">
      <div class="feat-card">
        <div class="feat-icon ic-p">💬</div>
        <h3>Subject Rooms</h3>
        <p>Every subject gets its own dedicated room. Maths chat stays in maths. No more scrolling through chaos to find what you need.</p>
      </div>
      <div class="feat-card">
        <div class="feat-icon ic-g">⚡</div>
        <h3>Real-Time Messaging</h3>
        <p>Messages pop up instantly — no refresh needed. Your chats update live so you never miss a thing when it's crunch time.</p>
      </div>
      <div class="feat-card">
        <div class="feat-icon ic-y">😎</div>
        <h3>Emoji Reactions</h3>
        <p>Express yourself without typing a paragraph. Drop an emoji, react to messages, keep the vibes going during late-night study sessions.</p>
      </div>
      <div class="feat-card">
        <div class="feat-icon ic-b">📁</div>
        <h3>Share Files</h3>
        <p>Send notes, PDFs, screenshots straight in chat. No more "can you send that again" — everything stays in the room forever.</p>
      </div>
      <div class="feat-card">
        <div class="feat-icon ic-r">🔐</div>
        <h3>Secure Login</h3>
        <p>Your account, your messages. Register once and you're in. Clean and simple — no unnecessary drama with the auth.</p>
      </div>
      <div class="feat-card">
        <div class="feat-icon ic-o">🌙</div>
        <h3>Dark Mode Always</h3>
        <p>Because who studies with a blinding white screen at 2am? ChatSpace is dark by default. Your eyes will thank you fr.</p>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section" id="how" style="background:rgba(255,255,255,0.015);border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
  <div style="max-width:900px;margin:0 auto;text-align:center;">
    <div class="reveal">
      <div class="section-label">✦ Super simple</div>
      <h2 class="section-title">Go from zero to <span class="grad-text">chatting</span><br>in 3 steps</h2>
    </div>
    <div class="how-wrap reveal">
      <div class="step-card">
        <div class="step-num">1</div>
        <h3>Create Account</h3>
        <p>Sign up in seconds. No email verification, no waiting. Just pick a username and you're in.</p>
      </div>
      <div class="step-card">
        <div class="step-num">2</div>
        <h3>Pick a Subject</h3>
        <p>Choose from all your subject rooms on the dashboard. Each one is a separate chat space for your class.</p>
      </div>
      <div class="step-card">
        <div class="step-num">3</div>
        <h3>Start Chatting</h3>
        <p>Type, react, share files. Your classmates see your messages instantly. That's literally it. No cap.</p>
      </div>
    </div>
  </div>
</section>

<!-- CHAT PREVIEW -->
<section class="section">
  <div style="max-width:900px;margin:0 auto;text-align:center;">
    <div class="reveal">
      <div class="section-label">✦ Live preview</div>
      <h2 class="section-title">Looks this <span class="grad-text">clean</span> IRL</h2>
      <p class="section-sub" style="margin:0 auto;">This is literally what your chat rooms look like. Slick, fast, no clutter.</p>
    </div>

    <div class="preview-wrap reveal">
      <div class="preview-header">
        <div class="preview-dot" style="background:#f87171;"></div>
        <div class="preview-dot" style="background:#fbbf24;margin-left:4px;"></div>
        <div class="preview-dot" style="background:#34d399;margin-left:4px;"></div>
        <span style="margin-left:12px;font-size:13px;color:var(--muted);font-family:'Cabinet Grotesk',sans-serif;font-weight:700;">💬 Web Technology Room</span>
      </div>
      <div class="preview-msgs">
        <div class="pm left">
          <div class="pm-av" style="background:linear-gradient(135deg,#667eea,#764ba2);">A</div>
          <div class="pm-bubble">
            <div class="pm-name">Aryan</div>
            yo did anyone understand the PHP session stuff from today 😭
            <div class="pm-time">09:41 AM</div>
          </div>
        </div>
        <div class="pm left">
          <div class="pm-av" style="background:linear-gradient(135deg,#34d399,#059669);">P</div>
          <div class="pm-bubble">
            <div class="pm-name">Priya</div>
            bro same I was so lost 💀 Unnati explain pls
            <div class="pm-time">09:42 AM</div>
          </div>
        </div>
        <div class="pm right">
          <div class="pm-av" style="background:linear-gradient(135deg,var(--p),#f76a8c);">U</div>
          <div class="pm-bubble">
            ok ok so basically session_start() goes at the TOP of every page, before any HTML 🙏
            <div class="pm-time">09:43 AM</div>
          </div>
        </div>
        <div class="pm right">
          <div class="pm-av" style="background:linear-gradient(135deg,var(--p),#f76a8c);">U</div>
          <div class="pm-bubble">
            then $_SESSION['username'] stores the logged-in user ✨ easy
            <div class="pm-time">09:43 AM</div>
          </div>
        </div>
        <div class="pm left">
          <div class="pm-av" style="background:linear-gradient(135deg,#f59e0b,#d97706);">R</div>
          <div class="pm-bubble">
            <div class="pm-name">Rahul</div>
            omg thank you bestie 🔥🔥
            <div class="pm-time">09:44 AM</div>
          </div>
        </div>
      </div>
      <div class="typing-row">
        <div class="typing-av">P</div>
        <div class="typing-bubble">
          <div class="dot"></div>
          <div class="dot"></div>
          <div class="dot"></div>
        </div>
        <span style="font-size:11px;color:var(--muted);margin-left:4px;">Priya is typing...</span>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="cta-bg"></div>
  <h2>Ready to stop<br>studying <span class="grad-text">alone?</span></h2>
  <p>Join your classmates on ChatSpace. It's free, it's fast, and it actually slaps. 🔥</p>
  <a href="register.php" class="btn-main">
    Create your account →
  </a>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-brand">
    <div class="logo-icon" style="width:28px;height:28px;font-size:13px;">💬</div>
    ChatSpace
  </div>
  <div class="footer-links">
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
    <a href="#features">Features</a>
  </div>
  <div class="footer-copy">Made with 💜 for students</div>
</footer>

<script>
// Custom cursor
const cursor     = document.getElementById('cursor');
const cursorRing = document.getElementById('cursorRing');
let mx=0,my=0,rx=0,ry=0;

document.addEventListener('mousemove',e=>{
  mx=e.clientX; my=e.clientY;
  cursor.style.left = mx+'px';
  cursor.style.top  = my+'px';
});

function animRing(){
  rx += (mx-rx)*0.12;
  ry += (my-ry)*0.12;
  cursorRing.style.left = rx+'px';
  cursorRing.style.top  = ry+'px';
  requestAnimationFrame(animRing);
}
animRing();

document.querySelectorAll('a,button').forEach(el=>{
  el.addEventListener('mouseenter',()=>{
    cursor.style.width='20px';cursor.style.height='20px';
    cursorRing.style.width='52px';cursorRing.style.height='52px';
  });
  el.addEventListener('mouseleave',()=>{
    cursor.style.width='12px';cursor.style.height='12px';
    cursorRing.style.width='36px';cursorRing.style.height='36px';
  });
});

// Scroll reveal
const revealEls = document.querySelectorAll('.reveal');
const observer  = new IntersectionObserver(entries=>{
  entries.forEach(e=>{
    if(e.isIntersecting) e.target.classList.add('visible');
  });
},{threshold:0.12});
revealEls.forEach(el=>observer.observe(el));

// Smooth scroll for nav links
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click',e=>{
    e.preventDefault();
    document.querySelector(a.getAttribute('href'))?.scrollIntoView({behavior:'smooth'});
  });
});
</script>
</body>
</html>