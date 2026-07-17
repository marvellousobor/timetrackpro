<?php
// login.php — Register / Login UI (no backend yet)
$mode = isset($_GET['mode']) && $_GET['mode'] === 'login' ? 'login' : 'register';
$ref  = isset($_GET['ref']) ? htmlspecialchars($_GET['ref'], ENT_QUOTES, 'UTF-8') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $mode === 'login' ? 'Sign In' : 'Create your account' ?> — TimeTrack Pro</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    :root{
      --blue:#2563EB;--blue-light:#60A5FA;--navy:#0F172A;--bg:#F8FAFC;
      --white:#FFF;--border:#E2E8F0;--text:#1E293B;--muted:#64748B;
    }
    body{
      font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);
      min-height:100vh;display:flex;align-items:center;justify-content:center;
      padding:24px;-webkit-font-smoothing:antialiased;
      background-image:radial-gradient(circle at 10% 10%,rgba(37,99,235,0.08),transparent 40%),
                       radial-gradient(circle at 90% 80%,rgba(96,165,250,0.10),transparent 50%);
    }
    .wrap{width:100%;max-width:460px}
    .brand{display:flex;align-items:center;gap:10px;justify-content:center;margin-bottom:24px;text-decoration:none}
    .brand-mark{width:36px;height:36px;border-radius:10px;background:var(--blue);display:flex;align-items:center;justify-content:center}
    .brand-text{font-weight:800;font-size:1.15rem;color:var(--navy)}
    .brand-text span{color:var(--blue)}
    .card{
      background:var(--white);border-radius:20px;padding:36px 32px;
      box-shadow:0 20px 60px rgba(15,23,42,0.08);border:1px solid var(--border);
    }
    .tabs{display:flex;gap:6px;background:#F1F5F9;padding:5px;border-radius:50px;margin-bottom:26px}
    .tab{
      flex:1;text-align:center;padding:10px 12px;border-radius:50px;
      font-weight:700;font-size:0.875rem;color:var(--muted);
      text-decoration:none;transition:all .2s;
    }
    .tab.active{background:var(--white);color:var(--navy);box-shadow:0 2px 8px rgba(15,23,42,0.06)}
    h1{font-size:1.5rem;font-weight:800;color:var(--navy);margin-bottom:6px}
    .sub{font-size:0.9rem;color:var(--muted);margin-bottom:24px}
    .field{margin-bottom:14px}
    label{display:block;font-size:0.8rem;font-weight:600;color:var(--navy);margin-bottom:6px}
    input,select{
      width:100%;padding:12px 14px;border:1.5px solid var(--border);border-radius:10px;
      font-family:inherit;font-size:0.9rem;color:var(--text);background:#fff;transition:border-color .15s;
    }
    input:focus,select:focus{outline:none;border-color:var(--blue)}
    .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    @media(max-width:480px){.row{grid-template-columns:1fr}}
    .btn{
      width:100%;padding:13px;border:none;border-radius:50px;background:var(--blue);
      color:#fff;font-weight:700;font-size:0.95rem;cursor:pointer;margin-top:10px;
      box-shadow:0 4px 20px rgba(37,99,235,0.35);transition:background .2s,transform .15s;
    }
    .btn:hover{background:#1D4ED8;transform:translateY(-1px)}
    .alt{text-align:center;margin-top:18px;font-size:0.85rem;color:var(--muted)}
    .alt a{color:var(--blue);font-weight:600;text-decoration:none}
    .ref-banner{
      background:#ECFDF5;color:#065F46;border:1px solid #A7F3D0;
      padding:10px 14px;border-radius:10px;font-size:0.825rem;margin-bottom:18px;
      display:flex;align-items:center;gap:8px;
    }
    .ref-banner b{font-family:ui-monospace,Menlo,monospace}
    .forgot{text-align:right;font-size:0.8rem;margin-top:-4px;margin-bottom:8px}
    .forgot a{color:var(--blue);text-decoration:none;font-weight:600}
  </style>
</head>
<body>
  <div class="wrap">
    <a href="index.php" class="brand">
      <div class="brand-mark">
        <svg viewBox="0 0 20 20" fill="none" width="20" height="20">
          <circle cx="10" cy="10" r="8" stroke="#fff" stroke-width="1.5" fill="none"/>
          <path d="M10 5.5V10L13 12.5" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
      </div>
      <div class="brand-text">TimeTrack<span>Pro</span></div>
    </a>

    <div class="card">
      <div class="tabs">
        <a href="?mode=register" class="tab <?= $mode==='register'?'active':'' ?>">Create account</a>
        <a href="?mode=login" class="tab <?= $mode==='login'?'active':'' ?>">Sign in</a>
      </div>

      <?php if ($mode === 'register'): ?>
        <h1>Create your account</h1>
        <p class="sub">Finish setting up TimeTrack Pro for your team.</p>

        <?php if ($ref): ?>
          <div class="ref-banner">
            ✓ Payment confirmed · Ref <b><?= $ref ?></b>
          </div>
        <?php endif; ?>

        <form id="registerForm" method="post" autocomplete="on">
          <input type="hidden" name="payment_ref" value="<?= $ref ?>" />
          <div class="field">
            <label for="org">Organization Name</label>
            <input type="text" id="org" name="organization" required maxlength="120" />
          </div>
          <div class="row">
            <div class="field">
              <label for="fullname">Full Name</label>
              <input type="text" id="fullname" name="fullname" required maxlength="120" />
            </div>
            <div class="field">
              <label for="phone">Phone</label>
              <input type="tel" id="phone" name="phone" required />
            </div>
          </div>
          <div class="field">
            <label for="email">Work Email</label>
            <input type="email" id="email" name="email" required maxlength="180" />
          </div>
          <div class="row">
            <div class="field">
              <label for="password">Password</label>
              <input type="password" id="password" name="password" required minlength="8" />
            </div>
            <div class="field">
              <label for="confirm">Confirm Password</label>
              <input type="password" id="confirm" name="confirm" required minlength="8" />
            </div>
          </div>
          <button type="submit" class="btn">Create account →</button>
        </form>
        <p class="alt">Already have an account? <a href="?mode=login">Sign in</a></p>

      <?php else: ?>
        <h1>Welcome back</h1>
        <p class="sub">Sign in to your TimeTrack Pro dashboard.</p>
        <form id="loginForm" method="post" autocomplete="on">
          <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required maxlength="180" />
          </div>
          <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required />
          </div>
          <div class="forgot"><a href="#">Forgot password?</a></div>
          <button type="submit" class="btn">Sign in →</button>
        </form>
        <p class="alt">New to TimeTrack Pro? <a href="?mode=register">Create an account</a></p>
      <?php endif; ?>
    </div>
  </div>

  <script>
    // Prefill register from sessionStorage if user just paid
    (function(){
      const mode = <?= json_encode($mode) ?>;
      if (mode !== 'register') return;
      try {
        const biz = JSON.parse(sessionStorage.getItem('tt_business') || '{}');
        if (biz.organization) document.getElementById('org').value = biz.organization;
        if (biz.contact)      document.getElementById('fullname').value = biz.contact;
        if (biz.phone)        document.getElementById('phone').value = biz.phone;
        if (biz.email)        document.getElementById('email').value = biz.email;
      } catch(_) {}
    })();

    // Client-side validation; replace with real backend POST later
    const rf = document.getElementById('registerForm');
    if (rf) rf.addEventListener('submit', e => {
      const pw = document.getElementById('password').value;
      const cf = document.getElementById('confirm').value;
      if (pw !== cf) { e.preventDefault(); alert('Passwords do not match.'); return; }
      // TODO: POST to your backend (PHP handler) to create the account.
      // For now, just show a success message:
      e.preventDefault();
      alert('Account created! (Wire this form up to your backend to persist.)');
    });

    const lf = document.getElementById('loginForm');
    if (lf) lf.addEventListener('submit', e => {
      e.preventDefault();
      alert('Login submitted! (Wire this form up to your backend to authenticate.)');
    });
  </script>
</body>
</html>
