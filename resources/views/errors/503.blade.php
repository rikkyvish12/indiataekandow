<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>Under Maintenance | Taekwondo Federation of India</title>
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    :root{--red:#e63946;--blue:#3a86ff;--bg1:#0d0b1f;--bg2:#241b4b}
    html,body{height:100%}
    body{
      font-family:"Segoe UI",Roboto,Helvetica,Arial,sans-serif;color:#fff;overflow:hidden;
      background:radial-gradient(ellipse at top,var(--bg2),var(--bg1) 70%);
      display:flex;align-items:center;justify-content:center;text-align:center;padding:24px;
    }
    .glow{position:fixed;border-radius:50%;filter:blur(90px);opacity:.45;z-index:0;animation:float 12s ease-in-out infinite}
    .g1{width:380px;height:380px;background:var(--red);top:-120px;left:-100px}
    .g2{width:420px;height:420px;background:var(--blue);bottom:-150px;right:-120px;animation-delay:-6s}
    @keyframes float{50%{transform:translate(40px,30px) scale(1.1)}}

    .card{
      position:relative;z-index:1;max-width:620px;width:100%;padding:56px 40px;border-radius:24px;
      background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);
      backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);
      box-shadow:0 30px 80px rgba(0,0,0,.45);animation:rise .9s ease-out both;
    }
    @keyframes rise{from{opacity:0;transform:translateY(30px)}}

    /* Logo (image has empty space on the right, so shift slightly to look centered) */
    .logo{margin:0 auto 26px;width:min(300px,80%)}
    .logo img{width:100%;height:auto;display:block;transform:translateX(12%);
      filter:drop-shadow(0 8px 24px rgba(0,0,0,.45));animation:bob 4s ease-in-out infinite}
    @keyframes bob{50%{transform:translateX(12%) translateY(-8px)}}

    .badge{display:inline-block;font-size:12px;letter-spacing:3px;text-transform:uppercase;
      padding:6px 14px;border-radius:999px;background:rgba(230,57,70,.15);color:#ff8a93;border:1px solid rgba(230,57,70,.4);margin-bottom:18px}
    h1{font-size:clamp(28px,5vw,42px);font-weight:800;line-height:1.15;margin-bottom:14px}
    h1 span{background:linear-gradient(90deg,var(--red),#ff9f1c);-webkit-background-clip:text;background-clip:text;color:transparent}
    p{color:rgba(255,255,255,.75);font-size:16px;line-height:1.7;margin-bottom:30px}

    .progress{height:6px;border-radius:999px;background:rgba(255,255,255,.1);overflow:hidden;margin:0 auto 12px;max-width:360px}
    .progress i{display:block;height:100%;width:40%;border-radius:999px;
      background:linear-gradient(90deg,var(--red),var(--blue));animation:load 2.2s ease-in-out infinite}
    @keyframes load{0%{transform:translateX(-100%)}100%{transform:translateX(260%)}}
    .small{font-size:13px;color:rgba(255,255,255,.5);margin-bottom:0}

    .footer{margin-top:34px;padding-top:22px;border-top:1px solid rgba(255,255,255,.1);font-size:13px;color:rgba(255,255,255,.55)}
    .footer strong{color:#fff;letter-spacing:1px}
    @media(max-width:480px){.card{padding:44px 22px}}
    @media(prefers-reduced-motion:reduce){*{animation:none!important}}
  </style>
</head>
<body>
  <div class="glow g1"></div>
  <div class="glow g2"></div>

  <main class="card">
    <div class="logo">
      <img src="/assets/web_logo.png" alt="India Taekwondo">
    </div>

    <div class="badge">Scheduled Maintenance</div>
    <h1>We're <span>training harder</span><br>to serve you better</h1>
    <p>Our website is currently undergoing maintenance and upgrades.<br>
       We'll be back shortly. Thank you for your patience and support.</p>

    <div class="progress"><i></i></div>
    <p class="small">Work in progress&hellip;</p>

    <div class="footer">
      <strong>TAEKWONDO FEDERATION OF INDIA</strong><br>
      &copy; {{ date('Y') }} All rights reserved.
    </div>
  </main>
</body>
</html>
