<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TimeTrack Pro — Workforce Management Made Simple</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<!-- ═══ NAVIGATION ═══════════════════════════════════ -->
<header class="nav" id="nav">
  <div class="container">
    <div class="nav-inner">
      <a href="#" class="nav-logo">
          <img src="logo.png" alt="Time Track Pro Logo">
        <span class="nav-logo-text">TimeTrack<span> Pro</span></span>
      </a>
      <nav class="nav-links">
        <a href="#features">Features</a>
        <a href="#pricing">Pricing</a>
        <a href="#industries">Industries</a>
        <a href="#faq">FAQ</a>
      </nav>
      <div class="nav-cta">
        <a href="login.php" class="nav-login">Login</a>
        <a href="#pricing" class="nav-get-started">Get Started</a>
      </div>
      <button class="nav-hamburger" id="hamburgerBtn" aria-label="Open menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
      </button>
    </div>
  </div>
  <div class="nav-mobile" id="mobileMenu">
    <a href="#features">Features</a>
    <a href="#pricing">Pricing</a>
    <a href="#industries">Industries</a>
    <a href="#faq">FAQ</a>
    <a href="login.php">Login</a>
    <a href="#pricing" class="mob-cta">Get Started →</a>
  </div>
</header>

<!-- ═══ HERO ══════════════════════════════════════════ -->
<section class="hero">
  <div class="container" id="hero-container">
    <div class="hero-inner">
      <!-- Text -->
      <div class="reveal">
        <h1 class="hero-h1">Workforce Management<br /><span class="accent">Made Simple</span></h1>
        <p class="hero-sub">Know who's working, when they're working, and what they're working on. One platform for attendance, projects, and teams.</p>
        <div class="hero-cta">
          <a href="legacy_pages/contact.php" class="btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            Get Started
          </a>
          <a href="#features" class="btn-ghost">View Features</a>
        </div>
        <div class="hero-stats">
          <div>
            <div class="hero-stat-num"><span class="counter" data-target="156">0</span>+</div>
            <div class="hero-stat-label">Active Employees</div>
          </div>
          <div>
            <div class="hero-stat-num"><span class="counter" data-target="42">0</span></div>
            <div class="hero-stat-label">Live Projects</div>
          </div>
          <div>
            <div class="hero-stat-num"><span class="counter" data-target="94">0</span>%</div>
            <div class="hero-stat-label">Attendance Rate</div>
          </div>
        </div>
      </div>

      <!-- Dashboard Mockup -->
      <div class="hero-visual reveal reveal-delay-2">
        <div class="dash-window">
          <div class="dash-titlebar">
            <div class="dash-dots">
              <div class="dash-dot red"></div>
              <div class="dash-dot yellow"></div>
              <div class="dash-dot green"></div>
            </div>
            <span class="dash-title-text">TimeTrack Pro — Dashboard</span>
            <div style="width:52px"></div>
          </div>
          <div class="dash-body">
            <div class="dash-sidebar">
              <div class="dash-sidebar-icon active">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
              </div>
              <div class="dash-sidebar-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
              </div>
              <div class="dash-sidebar-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
              </div>
              <div class="dash-sidebar-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
              </div>
            </div>
            <div class="dash-content">
              <div class="dash-top-row">
                <div class="dash-metric">
                  <div class="dash-metric-val">94%</div>
                  <div class="dash-metric-label">Attendance</div>
                  <div class="dash-metric-badge">↑ 3.2%</div>
                </div>
                <div class="dash-metric">
                  <div class="dash-metric-val">42</div>
                  <div class="dash-metric-label">Projects</div>
                  <div class="dash-metric-badge">8 done</div>
                </div>
                <div class="dash-metric">
                  <div class="dash-metric-val">156</div>
                  <div class="dash-metric-label">Employees</div>
                  <div class="dash-metric-badge">+12</div>
                </div>
                <div class="dash-metric">
                  <div class="dash-metric-val">278</div>
                  <div class="dash-metric-label">Tasks</div>
                  <div class="dash-metric-badge">Active</div>
                </div>
              </div>
              <div class="dash-charts">
                <div class="dash-chart-card">
                  <div class="dash-chart-title">Weekly Activity</div>
                  <div class="bar-chart">
                    <div class="bar"     style="height:60%"></div>
                    <div class="bar alt" style="height:75%"></div>
                    <div class="bar"     style="height:85%"></div>
                    <div class="bar alt" style="height:70%"></div>
                    <div class="bar"     style="height:90%"></div>
                    <div class="bar alt" style="height:65%"></div>
                    <div class="bar"     style="height:55%"></div>
                  </div>
                  <div class="bar-labels">
                    <span class="bar-label">M</span><span class="bar-label">T</span>
                    <span class="bar-label">W</span><span class="bar-label">T</span>
                    <span class="bar-label">F</span><span class="bar-label">S</span>
                    <span class="bar-label">S</span>
                  </div>
                </div>
                <div class="dash-chart-card">
                  <div class="dash-chart-title">Project Status</div>
                  <div class="donut-wrap">
                    <svg class="donut-svg" viewBox="0 0 42 42" id="herodonut">
                      <circle cx="21" cy="21" r="16" fill="none" stroke="#E2E8F0" stroke-width="5"/>
                      <circle cx="21" cy="21" r="16" fill="none" stroke="#2563EB" stroke-width="5"
                        stroke-dasharray="0 100" stroke-dashoffset="25" stroke-linecap="round"
                        id="donut-completed" transform="rotate(-90 21 21)" style="transition:stroke-dasharray 1s ease"/>
                      <circle cx="21" cy="21" r="16" fill="none" stroke="#60A5FA" stroke-width="5"
                        stroke-dasharray="0 100" stroke-dashoffset="-35" stroke-linecap="round"
                        id="donut-progress" transform="rotate(-90 21 21)" style="transition:stroke-dasharray 1s ease 0.3s"/>
                      <circle cx="21" cy="21" r="16" fill="none" stroke="#BFDBFE" stroke-width="5"
                        stroke-dasharray="0 100" stroke-dashoffset="-60" stroke-linecap="round"
                        id="donut-pending" transform="rotate(-90 21 21)" style="transition:stroke-dasharray 1s ease 0.5s"/>
                      <text x="21" y="18" text-anchor="middle" font-size="5" font-weight="800" fill="#0F172A">60%</text>
                      <text x="21" y="24" text-anchor="middle" font-size="3.5" fill="#64748B">Done</text>
                    </svg>
                    <div class="donut-legend">
                      <div class="donut-legend-row">
                        <div class="donut-legend-dot" style="background:#2563EB"></div>
                        <span class="donut-legend-label">Completed</span>
                        <span class="donut-legend-pct">60%</span>
                      </div>
                      <div class="donut-legend-row">
                        <div class="donut-legend-dot" style="background:#60A5FA"></div>
                        <span class="donut-legend-label">In Progress</span>
                        <span class="donut-legend-pct">25%</span>
                      </div>
                      <div class="donut-legend-row">
                        <div class="donut-legend-dot" style="background:#BFDBFE"></div>
                        <span class="donut-legend-label">Pending</span>
                        <span class="donut-legend-pct">15%</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Crystal floating cards -->
        <div class="crystal-card cc-top-right">
          <div class="cc-label">Team Online</div>
          <div class="cc-value">12 Members</div>
          <div class="cc-users">
            <div class="cc-avatar" style="background:#2563EB">JD</div>
            <div class="cc-avatar" style="background:#60A5FA">AO</div>
            <div class="cc-avatar" style="background:#93C5FD">FN</div>
            <div class="cc-avatar" style="background:#BFDBFE;color:#2563EB">+9</div>
          </div>
        </div>
        <div class="crystal-card cc-bottom-left">
          <div class="cc-label">Today's Attendance</div>
          <div class="cc-value">148 / 156</div>
          <div class="cc-sub">↑ 94.8% attendance rate</div>
        </div>

        <!-- Samsung-style phone mockup: Clock In / Out -->
        <div class="phone-mockup" aria-hidden="true">
          <div class="phone-screen">
            <div class="phone-notch"></div>
            <div class="phone-statusbar">
              <span>9:41</span>
              <span class="icons">●●● ▮</span>
            </div>
            <div class="phone-header">
              <div class="phone-greet">Good morning,</div>
              <div class="phone-name">Timothy A.</div>
            </div>
            <div class="phone-time-card">
              <div class="phone-time-label">CURRENT TIME</div>
              <div class="phone-time-big" id="phoneClock">09:41:22</div>
              <div class="phone-time-date">Mon, 09 Jun 2026</div>
              <div class="phone-status-pill"><span class="pulse"></span> Clocked In</div>
            </div>
            <div class="phone-actions">
              <button class="phone-btn in">Clock In</button>
              <button class="phone-btn out">Clock Out</button>
            </div>
            <div class="phone-log">
              <div class="phone-log-title">TODAY'S LOG</div>
              <div class="phone-log-row">
                <span class="phone-log-type"><span class="phone-log-dot in"></span>Clock In</span>
                <span class="phone-log-time">07:55 AM</span>
              </div>
              <div class="phone-log-row">
                <span class="phone-log-type"><span class="phone-log-dot out"></span>Plan/Report</span>
                <span class="phone-log-time">8:00 AM</span>
              </div>
              <div class="phone-log-row">
                <span class="phone-log-type"><span class="phone-log-dot in"></span>Clock Out</span>
                <span class="phone-log-time">5:00 PM</span>
              </div>
            </div>
            <div class="phone-home"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- ═══ TRUST BAR ═════════════════════════════════════ -->
<div class="trust-bar">
  <div class="container">
    <div class="trust-inner">
      <span class="trust-label">Trusted by organizations across Nigeria</span>
      <div class="trust-divider"></div>
      <div class="trust-items">
        <span class="trust-item">Schools</span>
        <span class="trust-item">Businesses</span>
        <span class="trust-item">NGOs</span>
        <!-- <span class="trust-item">Construction</span>
        <span class="trust-item">Hospitality</span> -->
        <span class="trust-item">Tech Startups</span>
      </div>
    </div>
  </div>
</div>
</section>

<!-- ═══ PROBLEM / SOLUTION ════════════════════════════ -->
<section class="problem-section">
  <div class="container">
    <div class="problem-grid">
      <div class="reveal">
        <h2 class="problem-heading">Still Managing Attendance<br />with <span>Spreadsheets?</span></h2>
        <p class="problem-sub">Growing organizations deserve better than manual tracking, scattered records, and hours wasted on reports.</p>
        <div class="problem-list">
          <div class="problem-item">
            <div class="problem-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <span class="problem-text">Scattered attendance spreadsheets with no single source of truth</span>
          </div>
          <div class="problem-item">
            <div class="problem-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <span class="problem-text">Zero visibility into who is actually present and working</span>
          </div>
          <div class="problem-item">
            <div class="problem-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <span class="problem-text">Project tracking spread across emails, WhatsApp, and notebooks</span>
          </div>
          <div class="problem-item">
            <div class="problem-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <span class="problem-text">Reports that take hours to compile — manually, every month</span>
          </div>
        </div>
      </div>
      <div class="reveal reveal-delay-2">
        <div class="solution-cards">
          <div class="sol-card">
            <div class="sol-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="sol-title">Attendance Tracking</div>
            <div class="sol-desc">Real-time clock-in/out with unique ID-based identification and configurable time windows.</div>
          </div>
          <div class="sol-card">
            <div class="sol-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div class="sol-title">Project Management</div>
            <div class="sol-desc">Multi-phase projects, task assignments, and budget vs. actual hour tracking in one place.</div>
          </div>
          <div class="sol-card">
            <div class="sol-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="sol-title">Team Accountability</div>
            <div class="sol-desc">Know exactly who's on what task, their progress, and team-wide performance at a glance.</div>
          </div>
          <div class="sol-card">
            <div class="sol-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            <div class="sol-title">Smart Reporting</div>
            <div class="sol-desc">Generate comprehensive reports in seconds. Export data for payroll, compliance, and analysis.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ HOW IT WORKS ══════════════════════════════════ -->
<section class="how-section" id="about">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-label">How It Works</span>
      <h2 class="section-heading">Up and running in under 5 minutes</h2>
      <p class="section-sub" style="max-width:520px;margin:14px auto 0">No complex setup, no IT department required. Your whole team can be tracked and managed today.</p>
    </div>
    <div class="how-steps">
      <div class="how-step reveal reveal-delay-1" id="step1">
        <div class="how-step-num">01</div>
        <div class="how-step-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <h3>Set Up Your Organization</h3>
        <p>Configure your business hours, attendance rules, and import your team. Unique identifiers are issued automatically for seamless clock-in.</p>
      </div>
      <div class="how-step reveal reveal-delay-2" id="step2">
        <div class="how-step-num">02</div>
        <div class="how-step-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <h3>Track Daily in Real-Time</h3>
        <p>Staff clock in and out instantly. Managers see live attendance, assign tasks, monitor projects, and stay on top of everything from one dashboard.</p>
      </div>
      <div class="how-step reveal reveal-delay-3" id="step3">
        <div class="how-step-num">03</div>
        <div class="how-step-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
        </div>
        <h3>Analyse and Improve</h3>
        <p>Generate payroll-ready reports, spot attendance trends, review project hours vs. budget, and make decisions backed by real data.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ FEATURES ══════════════════════════════════════ -->
<section class="features-section" id="features">
  <div class="container">
    <div class="text-center reveal" style="margin-bottom:64px">
      <span class="section-label">Features</span>
      <h2 class="section-heading">Everything you need to manage your workforce</h2>
      <p class="section-sub" style="max-width:540px;margin:14px auto 0">Purpose-built modules that work together, giving you full visibility from attendance to project delivery.</p>
    </div>

    <!-- Feature 1 -->
    <div class="features-row">
      <div class="feature-visual reveal reveal-delay-1">
        <div class="bar-chart-big" id="feat-bar-chart">
          <div class="bar-big"     style="height:85%"></div>
          <div class="bar-big alt" style="height:92%"></div>
          <div class="bar-big"     style="height:88%"></div>
          <div class="bar-big alt" style="height:95%"></div>
          <div class="bar-big"     style="height:90%"></div>
          <div class="bar-big alt" style="height:78%"></div>
          <div class="bar-big"     style="height:70%"></div>
        </div>
        <div class="bar-labels" style="margin-top:8px">
          <span class="bar-label" style="font-size:0.75rem">Mon</span>
          <span class="bar-label" style="font-size:0.75rem">Tue</span>
          <span class="bar-label" style="font-size:0.75rem">Wed</span>
          <span class="bar-label" style="font-size:0.75rem">Thu</span>
          <span class="bar-label" style="font-size:0.75rem">Fri</span>
          <span class="bar-label" style="font-size:0.75rem">Sat</span>
          <span class="bar-label" style="font-size:0.75rem">Sun</span>
        </div>
        <div style="margin-top:16px;padding:14px;background:var(--white);border-radius:12px;border:1px solid var(--border)">
          <div style="font-size:0.8rem;color:var(--muted)">Weekly Attendance Rate</div>
          <div style="font-size:1.5rem;font-weight:800;color:var(--blue);margin-top:4px">94.8% <span style="font-size:0.875rem;color:#16A34A;font-weight:600">↑ 3.2%</span></div>
        </div>
      </div>
      <div class="feature-text reveal reveal-delay-2">
        <span class="section-label">Attendance</span>
        <h3>Real-Time Attendance Management</h3>
        <p>Track every clock-in and clock-out the moment it happens. Set configurable time windows, view daily summaries, and never wonder who's actually at work again.</p>
        <div class="check-list">
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Unique ID-based identification (barcode / card)
          </div>
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Live attendance dashboard with instant status
          </div>
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Configurable early, late, and overtime windows
          </div>
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Historical records with trend analysis
          </div>
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Seamless system integration via APIs.
          </div>
        </div>
      </div>
    </div>

    <!-- Feature 2 -->
    <div class="features-row reverse">
      <div class="feature-visual reveal reveal-delay-1">
        <div class="project-list">
          <div class="project-row">
            <div class="project-row-left">
              <div class="project-row-ico" style="background:#DCFCE7">
                <svg viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              </div>
              <div>
                <div class="project-row-name">Website Redesign</div>
                <div class="project-row-phase">Phase 3 of 5 · 42 tasks</div>
              </div>
            </div>
            <span class="status-badge status-done">Completed</span>
          </div>
          <div class="project-row">
            <div class="project-row-left">
              <div class="project-row-ico" style="background:#DBEAFE">
                <svg viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              </div>
              <div>
                <div class="project-row-name">Mobile App Development</div>
                <div class="project-row-phase">Phase 2 of 4 · 28 tasks</div>
              </div>
            </div>
            <span class="status-badge status-prog">In Progress</span>
          </div>
          <div class="project-row">
            <div class="project-row-left">
              <div class="project-row-ico" style="background:#FEF9C3">
                <svg viewBox="0 0 24 24" fill="none" stroke="#854D0E" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
              </div>
              <div>
                <div class="project-row-name">Marketing Campaign Q3</div>
                <div class="project-row-phase">Phase 1 of 3 · 15 tasks</div>
              </div>
            </div>
            <span class="status-badge status-plan">Planning</span>
          </div>
        </div>
        <div style="margin-top:14px;display:grid;grid-template-columns:1fr 1fr;gap:10px">
          <div style="background:var(--white);border:1px solid var(--border);border-radius:12px;padding:14px">
            <div style="font-size:0.72rem;color:var(--muted)">Budget Used</div>
            <div style="font-size:1.25rem;font-weight:800;color:var(--navy)">₦2.4M</div>
            <div style="font-size:0.72rem;color:#16A34A;font-weight:600">of ₦3.2M total</div>
          </div>
          <div style="background:var(--white);border:1px solid var(--border);border-radius:12px;padding:14px">
            <div style="font-size:0.72rem;color:var(--muted)">Hours Logged</div>
            <div style="font-size:1.25rem;font-weight:800;color:var(--navy)">2,450h</div>
            <div style="font-size:0.72rem;color:#2563EB;font-weight:600">this month</div>
          </div>
        </div>
      </div>
      <div class="feature-text reveal reveal-delay-2">
        <span class="section-label">Projects</span>
        <h3>Comprehensive Project Management</h3>
        <p>Manage multi-phase projects, assign tasks, track hours vs. budget, and monitor team progress — all in one organized workspace that scales with your team.</p>
        <div class="check-list">
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Multi-phase project lifecycle tracking
          </div>
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Task assignment with deadlines and priorities
          </div>
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Budget vs actual hours monitoring
          </div>
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Team-level productivity insights
          </div>
        </div>
      </div>
    </div>

    <!-- Feature 3 -->
    <div class="features-row">
      <div class="feature-visual reveal reveal-delay-1">
        <div style="background:var(--white);border-radius:12px;border:1px solid var(--border);padding:18px;margin-bottom:12px">
          <div style="font-size:0.8rem;font-weight:700;color:var(--navy);margin-bottom:14px">Today's Plans</div>
          <div class="schedule-list">
            <div class="schedule-item">
              <div class="schedule-bar" style="background:#2563EB"></div>
              <div>
                <div class="schedule-title">Team Standup</div>
                <div class="schedule-time">09:00 AM – 09:30 AM</div>
              </div>
            </div>
            <div class="schedule-item">
              <div class="schedule-bar" style="background:#60A5FA"></div>
              <div>
                <div class="schedule-title">Project Review — Mobile App</div>
                <div class="schedule-time">11:00 AM – 12:00 PM</div>
              </div>
            </div>
            <div class="schedule-item">
              <div class="schedule-bar" style="background:#93C5FD"></div>
              <div>
                <div class="schedule-title">Client Presentation</div>
                <div class="schedule-time">02:00 PM – 03:30 PM</div>
              </div>
            </div>
            <div class="schedule-item">
              <div class="schedule-bar" style="background:#BFDBFE"></div>
              <div>
                <div class="schedule-title">Development Sprint</div>
                <div class="schedule-time">04:00 PM – 06:00 PM</div>
              </div>
            </div>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
          <div style="background:linear-gradient(135deg,#2563EB,#60A5FA);border-radius:12px;padding:16px;color:#fff">
            <div style="font-size:0.72rem;opacity:0.8">Present Today</div>
            <div style="font-size:1.5rem;font-weight:800;margin-top:4px">148</div>
            <div style="font-size:0.72rem;opacity:0.7;margin-top:2px">of 156 staff</div>
          </div>
          <div style="background:var(--white);border:1px solid var(--border);border-radius:12px;padding:16px">
            <div style="font-size:0.72rem;color:var(--muted)">Avg. Hours/Day</div>
            <div style="font-size:1.5rem;font-weight:800;color:var(--navy);margin-top:4px">8.2h</div>
            <div style="font-size:0.72rem;color:#16A34A;font-weight:600;margin-top:2px">↑ On target</div>
          </div>
        </div>
      </div>
      <div class="feature-text reveal reveal-delay-2">
        <span class="section-label">Mobile Access</span>
        <h3>Full Access, Anywhere</h3>
        <p>Your team doesn't stay in one place — neither should your workforce tools. TimeTrack Pro works seamlessly on any device, letting staff clock in and managers stay in control from anywhere.</p>
        <div class="check-list">
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Mobile clock-in/out from any smartphone
          </div>
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Task and project access on the go
          </div>
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Push alerts for deadlines and attendance
          </div>
          <div class="check-item">
            <div class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Responsive on all screen sizes
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ═══ INDUSTRIES ════════════════════════════════════ -->
<section class="industries-section" id="industries">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-label">Industries</span>
      <h2 class="section-heading">Built for every kind of organization</h2>
      <p class="section-sub" style="max-width:520px;margin:14px auto 0">TimeTrack Pro adapts to your sector's specific needs — whether you manage 10 staff or 1,000, on-site or remote.</p>
    </div>
    <div class="industry-grid">
      <div class="industry-card reveal reveal-delay-1">
        <div class="industry-icon" style="background:#EFF6FF">
          <svg viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        </div>
        <h3>Schools & Education</h3>
        <p>Track teacher attendance, manage lesson schedules, and generate compliance reports for the Ministry of Education effortlessly.</p>
        <div class="industry-tags">
          <span class="industry-tag">Universities</span>
          <span class="industry-tag">Secondary Schools</span>
          <span class="industry-tag">Training Centers</span>
        </div>
      </div>
      <div class="industry-card reveal reveal-delay-2">
        <div class="industry-icon" style="background:#F0FDF4">
          <svg viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        </div>
        <h3>Corporations & Businesses</h3>
        <p>Streamline workforce management, track project hours, and optimize productivity across departments and multiple locations.</p>
        <div class="industry-tags">
          <span class="industry-tag">Manufacturing</span>
          <span class="industry-tag">Finance</span>
          <span class="industry-tag">Retail Chains</span>
        </div>
      </div>
      <div class="industry-card reveal reveal-delay-3">
        <div class="industry-icon" style="background:#FAF5FF">
          <svg viewBox="0 0 24 24" fill="none" stroke="#7C3AED" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <h3>Organizations & NGOs</h3>
        <p>Manage volunteer schedules, track field activities, and ensure accountability in programme delivery and donor reporting.</p>
        <div class="industry-tags">
          <span class="industry-tag">Non-Profits</span>
          <span class="industry-tag">Government</span>
          <span class="industry-tag">Healthcare</span>
        </div>
      </div>
      <div class="industry-card reveal reveal-delay-1">
        <div class="industry-icon" style="background:#FFF7ED">
          <svg viewBox="0 0 24 24" fill="none" stroke="#EA580C" stroke-width="2"><path d="M2 20h20M4 20V10l8-7 8 7v10M10 20v-6h4v6"/></svg>
        </div>
        <h3>Construction & Engineering</h3>
        <p>Track site attendance, manage project phases, monitor contractor hours, and ensure safety compliance across locations.</p>
        <div class="industry-tags">
          <span class="industry-tag">Contractors</span>
          <span class="industry-tag">Engineering Firms</span>
          <span class="industry-tag">Infrastructure</span>
        </div>
      </div>
      <div class="industry-card reveal reveal-delay-2">
        <div class="industry-icon" style="background:#FFF1F2">
          <svg viewBox="0 0 24 24" fill="none" stroke="#E11D48" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        </div>
        <h3>Hospitality & Services</h3>
        <p>Manage shift schedules, track service hours, monitor customer service teams, and optimize staffing during peak periods.</p>
        <div class="industry-tags">
          <span class="industry-tag">Hotels</span>
          <span class="industry-tag">Restaurants</span>
          <span class="industry-tag">Security</span>
        </div>
      </div>
      <div class="industry-card reveal reveal-delay-3">
        <div class="industry-icon" style="background:#EFF6FF">
          <svg viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
        </div>
        <h3>Technology & Startups</h3>
        <p>Track remote work, manage agile teams, monitor deliverables, and maintain productivity in flexible work environments.</p>
        <div class="industry-tags">
          <span class="industry-tag">Software Teams</span>
          <span class="industry-tag">Digital Agencies</span>
          <span class="industry-tag">Startups</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ TESTIMONIALS ══════════════════════════════════ -->
<section class="testimonials-section">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-label">Testimonials</span>
      <h2 class="section-heading">What our customers say</h2>
    </div>
    <div class="testimonial-grid">
      <div class="testimonial-card reveal reveal-delay-1">
        <div class="t-quote">"</div>
        <p class="t-text">TimeTrack Pro completely transformed how we manage staff attendance. We track teaching hours accurately and generate Ministry of Education reports in minutes, not days.</p>
        <div class="t-author">
          <div>
            <div class="t-name">Mrs. Adunni</div>
            <div class="t-role">Principal, Secondary School</div>
          </div>
        </div>
      </div>
      <div class="testimonial-card reveal reveal-delay-2">
        <div class="t-quote">"</div>
        <p class="t-text">Managing shift workers across our production facilities was a nightmare until TimeTrack Pro. The barcode system works perfectly in our factory environment — no more disputes.</p>
        <div class="t-author">
          <div>
            <div class="t-name">Mr. Chukwuma</div>
            <div class="t-role">Operations Manager, Manufacturing</div>
          </div>
        </div>
      </div>
      <div class="testimonial-card reveal reveal-delay-3">
        <div class="t-quote">"</div>
        <p class="t-text">Tracking medical staff schedules and ensuring adequate coverage is critical. TimeTrack Pro helps us maintain proper staffing and comply with health regulations effortlessly.</p>
        <div class="t-author">
          <div>
            <div class="t-name">Dr. Fatima</div>
            <div class="t-role">Medical Director, Healthcare</div>
          </div>
        </div>
      </div>
      <div class="testimonial-card reveal reveal-delay-4">
        <div class="t-quote">"</div>
        <p class="t-text">Construction projects require precise time tracking for billing and compliance. TimeTrack Pro improved our project delivery by 25% and reduced contractor disputes significantly.</p>
        <div class="t-author">
          <div>
            <div class="t-name">Engr. Olumide</div>
            <div class="t-role">Project Director, Construction</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ FAQ ════════════════════════════════════════════ -->
<section class="faq-section" id="faq">
  <div class="container">
    <div class="faq-inner">
      <div>
        <span class="section-label">FAQ</span>
        <h2 class="section-heading reveal">Frequently Asked Questions</h2>
        <div class="faq-list">
          <div class="faq-item reveal reveal-delay-1">
            <button class="faq-question" onclick="toggleFaq(this)">
              What is TimeTrack Pro?
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div class="faq-answer">TimeTrack Pro is a comprehensive workforce management platform combining attendance tracking, project management, and team collaboration in one integrated, easy-to-use solution designed for Nigerian organizations.</div>
          </div>
          <div class="faq-item reveal reveal-delay-2">
            <button class="faq-question" onclick="toggleFaq(this)">
              How secure is the platform?
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div class="faq-answer">We use bank-grade encryption, password hashing, and prepared SQL statements at every level. Your data is protected with security best practices baked in from day one.</div>
          </div>
          <div class="faq-item reveal reveal-delay-3">
            <button class="faq-question" onclick="toggleFaq(this)">
              What are the pricing plans?
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div class="faq-answer">Pricing is simple and transparent: ₦1,000 per staff member per year. No hidden fees, no complicated tiers. You only pay for the staff you need to track.</div>
          </div>
          <div class="faq-item reveal reveal-delay-4">
            <button class="faq-question" onclick="toggleFaq(this)">
              Can I integrate with other tools?
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div class="faq-answer">Yes! TimeTrack Pro offers API access for integration with payroll systems, HR platforms, and other business tools your team already uses.</div>
          </div>
          <div class="faq-item reveal reveal-delay-1">
            <button class="faq-question" onclick="toggleFaq(this)">
              Does it work on mobile devices?
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div class="faq-answer">Absolutely. TimeTrack Pro works seamlessly on all devices. Our responsive interface ensures your workforce can clock in, view tasks, and stay connected from any smartphone or tablet.</div>
          </div>
          <div class="faq-item reveal reveal-delay-2">
            <button class="faq-question" onclick="toggleFaq(this)">
              Can I manage multiple locations?
              <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div class="faq-answer">Yes. TimeTrack Pro supports multi-location organizations. Manage separate sites, departments, or branches from a single admin account with consolidated reporting.</div>
          </div>
        </div>
      </div>
      <div class="reveal reveal-delay-3">
        <div class="faq-cta-card">
          <div class="faq-cta-top">
            <h3>Want to know more?</h3>
            <p>Download our comprehensive product guide or reach out for a personalized demo tailored to your industry.</p>
          </div>
          <div class="faq-cta-body">
            <p>Get detailed information about features, implementation, pricing, and success stories from organizations just like yours.</p>
            <a href="download-product-guide.php" class="faq-cta-btn">Download Product Guide →</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ PRICING ════════════════════════════════════════ -->
<section class="pricing-section" id="pricing">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-label">Pricing</span>
      <h2 class="section-heading">Simple, honest pricing</h2>
      <p class="section-sub" style="max-width:480px;margin:14px auto 0">One rate. No tiers hidden behind asterisks. <strong style="color:var(--navy)">₦1,000 per staff member per year</strong> — pay only for who you track.</p>
    </div>

    <div class="pricing-grid">

      <!-- Starter -->
      <div class="pricing-card reveal reveal-delay-1">
        <div class="pricing-tier">Starter</div>
        <div class="pricing-name">Small Team</div>
        <div class="pricing-desc">Perfect for growing businesses and schools just getting started with workforce tracking.</div>
        <div class="pricing-price-row">
          <span class="pricing-currency">₦</span>
          <span class="pricing-amount">10,000</span>
        </div>
        <div class="pricing-per">per year</div>
        <div class="pricing-staff-note">📌 Up to 10 staff members · ₦1,000/staff</div>
        <div class="pricing-divider"></div>
        <ul class="pricing-features">
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Real-time attendance tracking
          </li>
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Project & task management
          </li>
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Monthly reports & exports
          </li>
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Mobile access for all staff
          </li>
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Email support
          </li>
        </ul>
        <a href="#" class="pricing-btn pricing-btn-outline tt-buy" data-plan="Starter" data-staff="10" data-amount="10000">Choose Starter →</a>
      </div>

      <!-- Growth — featured -->
      <div class="pricing-card featured reveal reveal-delay-2">
        <div class="pricing-popular">Most Popular</div>
        <div class="pricing-tier">Growth</div>
        <div class="pricing-name">Mid-Size Org</div>
        <div class="pricing-desc">For organizations scaling up — businesses, NGOs, schools, and construction firms.</div>
        <div class="pricing-price-row">
          <span class="pricing-currency">₦</span>
          <span class="pricing-amount">50,000</span>
        </div>
        <div class="pricing-per">per year</div>
        <div class="pricing-staff-note">📌 Up to 50 staff members · ₦1,000/staff</div>
        <div class="pricing-divider"></div>
        <ul class="pricing-features">
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Everything in Starter
          </li>
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Multi-department management
          </li>
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Advanced analytics & insights
          </li>
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Payroll-ready report exports
          </li>
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Priority support
          </li>
        </ul>
        <a href="#" class="pricing-btn pricing-btn-solid tt-buy" data-plan="Growth" data-staff="50" data-amount="50000">Choose Growth →</a>
      </div>

      <!-- Enterprise -->
      <div class="pricing-card reveal reveal-delay-3">
        <div class="pricing-tier">Enterprise</div>
        <div class="pricing-name">Large Organization</div>
        <div class="pricing-desc">For large companies and institutions with complex multi-location workforce needs.</div>
        <div class="pricing-price-row">
          <span class="pricing-currency">₦</span>
          <span class="pricing-amount">156,000</span>
        </div>
        <div class="pricing-per">per year</div>
        <div class="pricing-staff-note">📌 Up to 156 staff members · ₦1,000/staff</div>
        <div class="pricing-divider"></div>
        <ul class="pricing-features">
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Everything in Growth
          </li>
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Multi-location support
          </li>
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            API & third-party integrations
          </li>
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Custom onboarding & training
          </li>
          <li class="pricing-feature">
            <div class="pricing-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg></div>
            Dedicated account manager
          </li>
        </ul>
        <a href="#" class="pricing-btn pricing-btn-outline tt-buy" data-plan="Enterprise" data-staff="156" data-amount="156000">Choose Enterprise →</a>
      </div>

    </div>
    <!-- Live Calculator -->
    <div class="pricing-calc reveal">
      <div class="pricing-calc-inner">
        <div class="calc-left">
          <h3>Calculate your exact cost</h3>
          <p>Enter the number of staff you need to track and see your monthly total instantly. Scale up or down any time — you only ever pay for active employees.</p>
          <div class="calc-input-row">
            <span class="calc-label">Number of staff:</span>
            <input type="number" class="calc-input" id="staffCount" value="20" min="1" max="9999" oninput="updateCalc()" />
          </div>
        </div>
        <div class="calc-right">
          <div class="calc-result-label">Your monthly cost</div>
          <div class="calc-result-amount" id="calcAmount">₦20,000</div>
          <div class="calc-result-sub" id="calcSub">for 20 staff members</div>
          <div class="calc-result-note">₦1,000 × <span id="calcStaff">20</span> staff = <span id="calcTotal">₦20,000</span>/mo</div>
          <a href="#pricing" class="calc-result-btn tt-buy-calc">Get Started →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ FINAL CTA ══════════════════════════════════════ -->
<section class="cta-section" id="cta">
  <div class="container" style="position:relative;z-index:1">
    <div class="reveal">
      <h2>Ready to Take Control<br />of Your Workforce?</h2>
      <p>Join hundreds of Nigerian organizations already managing smarter with TimeTrack Pro.</p>
      <div class="cta-btns">
        <a href="legacy_pages/contact.php" class="btn-white">Get Started Today</a>
        <a href="#features" class="btn-outline">Explore Features</a>
      </div>
    </div>
  </div>
</section>

<!-- ═══ FOOTER ════════════════════════════════════════ -->
<footer class="footer">
  <div class="container" id="footer-container">
    <div class="footer-inner">
      <div class="footer-brand">
        <a href="#" class="nav-logo" style="text-decoration:none">
          <img src="logo.png" alt="Time Track Pro Logo">
          <span class="nav-logo-text" style="color:#fff">TimeTrack<span>Pro</span></span>
        </a>
        <p>The modern way businesses track time, manage teams, and deliver projects — built by Livepetal for Nigerian organizations.</p>
        <div class="footer-contact">
          <div>info@livepetal.com</div>
          <div>+234 803 271 6283</div>
        </div>
        <div class="footer-socials">
          <a href="https://x.com/livepetal" target="_blank" class="footer-social">𝕏</a>
          <a href="https://www.instagram.com/livepetal" target="_blank" class="footer-social">in</a>
          <a href="https://www.facebook.com/livepetals" target="_blank" class="footer-social">f</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Product</h4>
        <a href="#features">Features</a>
        <a href="#pricing">Pricing</a>
        <a href="#industries">Industries</a>
        <a href="#faq">FAQ</a>
      </div>
      <div class="footer-col">
        <h4>Company</h4>
        <a href="#about">About Us</a>
        <a href="https://www.livepetal.com" target="_blank">Livepetal.com</a>
        <a href="download-product-guide.php">Product Guide</a>
        <a href="legacy_pages/contact.php">Contact</a>
      </div>
      <div class="footer-col">
        <h4>Account</h4>
        <a href="login.php">Login</a>
        <a href="#pricing">Get Started</a>
        <a href="privacy-policy.php">Privacy Policy</a>
        <a href="terms-of-service.php">Terms of Service</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span class="footer-copy">© 2026 TimeTrack Pro. All rights reserved.</span>
      <div class="footer-legal">
        <a href="privacy-policy.php">Privacy Policy</a>
        <a href="terms-of-service.php">Terms of Service</a>
      </div>
    </div>
  </div>
</footer>


<!-- ═══ PAYMENT FLOW ═══ -->
<script src="https://js.paystack.co/v1/inline.js"></script>

<div class="tt-modal-backdrop" id="ttModal" role="dialog" aria-modal="true">
  <div class="tt-modal">
    <div class="tt-modal-head">
      <div>
        <h3>Complete your purchase</h3>
        <p class="tt-sub">Tell us about your business to set up your account.</p>
      </div>
      <button class="tt-x" type="button" onclick="ttCloseModal()" aria-label="Close">×</button>
    </div>
    <div class="tt-summary">
      <div><span id="ttPlanName">Plan</span> · <span id="ttPlanStaff">0</span> staff</div>
      <strong id="ttPlanAmount">₦0</strong>
    </div>
    <form id="ttBizForm" autocomplete="on">
      <div class="tt-field">
        <label for="ttOrg">Organization Name</label>
        <input type="text" id="ttOrg" name="organization" required maxlength="120" />
      </div>
      <div class="tt-field">
        <label for="ttContact">Contact Person</label>
        <input type="text" id="ttContact" name="contact" required maxlength="120" />
      </div>
      <div class="tt-row">
        <div class="tt-field">
          <label for="ttEmail">Email</label>
          <input type="email" id="ttEmail" name="email" required maxlength="180" />
        </div>
        <div class="tt-field">
          <label for="ttPhone">Phone Number</label>
          <input type="tel" id="ttPhone" name="phone" required pattern="[0-9+\s\-]{7,20}" />
        </div>
      </div>
      <div class="tt-row">
        <div class="tt-field">
          <label for="ttIndustry">Industry</label>
          <select id="ttIndustry" name="industry" required>
            <option value="">Select…</option>
            <option>Business / Corporate</option>
            <option>Education / School</option>
            <option>NGO / Non-profit</option>
            <option>Construction</option>
            <option>Healthcare</option>
            <option>Government</option>
            <option>Retail / Hospitality</option>
            <option>Other</option>
          </select>
        </div>
        <div class="tt-field">
          <label for="ttStaff">Staff Count</label>
          <input type="number" id="ttStaff" name="staff" min="1" max="9999" required />
        </div>
      </div>
      <button type="submit" class="tt-submit" id="ttSubmit">Proceed to Payment →</button>
    </form>
  </div>
</div>

<script src="script.js"></script>
</body>
</html>
