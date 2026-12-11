
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#f6f7fb">
  <title>Nova Admin — Dashboard</title>

  <!-- Bootstrap 6 Alpha 2 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ"
        crossorigin="anonymous">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

  <style>
    :root {
      color-scheme: light;
      --body: #f6f7fb;
      --surface: #ffffff;
      --surface-2: #f8f9fc;
      --text: #202536;
      --muted: #8991a5;
      --border: #eaecf2;
      --primary: #635bdb;
      --primary-soft: #eeedff;
      --sidebar-width: 260px;
      --navbar-height: 72px;
      --shadow: 0 4px 20px rgba(30, 35, 70, .045);
    }

    [data-theme="dark"] {
      color-scheme: dark;
      --body: #111522;
      --surface: #1a2030;
      --surface-2: #20283a;
      --text: #edf0fa;
      --muted: #9ca6bb;
      --border: #30394d;
      --primary: #938bff;
      --primary-soft: #302e54;
      --shadow: 0 4px 20px rgba(0, 0, 0, .16);
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      background: var(--body);
      color: var(--text);
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      transition: background .25s, color .25s;
      overflow-x: hidden;
    }

    button, a {
      -webkit-tap-highlight-color: transparent;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    /* TOP NAVBAR */

    .topbar {
      height: var(--navbar-height);
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1050;
      display: flex;
      align-items: center;
      padding: 0 25px;
      transition: background .25s;
    }

    .menu-btn, .icon-btn {
      width: 40px;
      height: 40px;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--text);
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      cursor: pointer;
      transition: .2s;
      position: relative;
    }

    .menu-btn:hover, .icon-btn:hover {
      background: var(--primary-soft);
      color: var(--primary);
      border-color: transparent;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 20px;
      font-weight: 800;
      letter-spacing: -.8px;
      white-space: nowrap;
    }

    .brand-icon {
      width: 36px;
      height: 36px;
      border-radius: 11px;
      background: linear-gradient(135deg, #7568ef, #5146c8);
      color: white;
      display: grid;
      place-items: center;
      font-size: 19px;
    }

    .top-links {
      display: flex;
      align-items: center;
      gap: 26px;
      margin-left: 45px;
    }

    .top-links a {
      color: var(--muted);
      font-weight: 600;
      transition: .2s;
    }

    .top-links a:hover,
    .top-links a.active {
      color: var(--primary);
    }

    .top-actions {
      margin-left: auto;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .notification-dot {
      width: 8px;
      height: 8px;
      background: #f04462;
      border-radius: 50%;
      position: absolute;
      top: 8px;
      right: 8px;
      border: 1px solid var(--surface);
    }

    .user-trigger {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 5px 10px 5px 5px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      cursor: pointer;
      color: var(--text);
    }

    .avatar {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      display: grid;
      place-items: center;
      background: #e6e3ff;
      color: #5e54d6;
      font-weight: 800;
      flex-shrink: 0;
    }

    .user-info {
      text-align: left;
      line-height: 1.5;
    }

    .user-info strong {
      display: block;
      font-size: 12px;
    }

    .user-info small {
      color: var(--muted);
      font-size: 10px;
    }

    /* DROPDOWNS */

    .dropdown-menu-custom {
      position: absolute;
      top: calc(100% + 12px);
      right: 0;
      width: 240px;
      background: var(--surface);
      border: 1px solid var(--border);
      box-shadow: var(--shadow);
      border-radius: 13px;
      padding: 8px;
      opacity: 0;
      visibility: hidden;
      transform: translateY(-8px);
      transition: .2s;
      z-index: 1100;
    }

    .dropdown-menu-custom.show {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .dropdown-menu-custom a,
    .dropdown-menu-custom button {
      width: 100%;
      border: 0;
      background: transparent;
      display: flex;
      align-items: center;
      gap: 11px;
      padding: 11px;
      border-radius: 8px;
      color: var(--text);
      font-size: 13px;
      text-align: left;
      cursor: pointer;
    }

    .dropdown-menu-custom a:hover,
    .dropdown-menu-custom button:hover {
      background: var(--surface-2);
      color: var(--primary);
    }

    .dropdown-menu-custom i {
      font-size: 17px;
    }

    .dropdown-wrap {
      position: relative;
    }

    .dropdown-heading {
      padding: 10px 12px;
      border-bottom: 1px solid var(--border);
      margin-bottom: 5px;
      font-weight: 700;
    }

    /* SIDEBAR */

    .sidebar {
      width: var(--sidebar-width);
      position: fixed;
      top: var(--navbar-height);
      bottom: 0;
      left: 0;
      background: var(--surface);
      border-right: 1px solid var(--border);
      padding: 24px 15px;
      overflow-y: auto;
      z-index: 1000;
      transition: transform .3s ease, width .3s ease;
    }

    .sidebar-label {
      color: var(--muted);
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 1.2px;
      padding: 0 12px;
      margin: 17px 0 10px;
    }

    .sidebar-label:first-child {
      margin-top: 0;
    }

    .sidebar-link {
      display: flex;
      align-items: center;
      gap: 13px;
      padding: 12px;
      margin-bottom: 4px;
      color: var(--muted);
      border-radius: 9px;
      font-weight: 600;
      transition: .2s;
      white-space: nowrap;
    }

    .sidebar-link i {
      font-size: 18px;
      min-width: 20px;
    }

    .sidebar-link:hover {
      background: var(--surface-2);
      color: var(--primary);
      transform: translateX(3px);
    }

    .sidebar-link.active {
      color: var(--primary);
      background: var(--primary-soft);
    }

    .sidebar-bottom {
      margin-top: 30px;
      padding: 15px;
      background: var(--surface-2);
      border-radius: 12px;
    }

    .sidebar-bottom p {
      color: var(--muted);
      font-size: 11px;
      line-height: 1.7;
    }

    /* MAIN CONTENT */

    .main-wrapper {
      margin-left: var(--sidebar-width);
      padding-top: var(--navbar-height);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      transition: margin-left .3s;
    }

    .main-content {
      padding: 30px;
      flex: 1;
      width: 100%;
      max-width: 1700px;
      margin: 0 auto;
    }

    .page-heading {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 15px;
      margin-bottom: 28px;
    }

    .page-heading h1 {
      font-size: 24px;
      font-weight: 800;
      letter-spacing: -.7px;
      margin: 0 0 7px;
    }

    .page-heading p {
      margin: 0;
      color: var(--muted);
      font-size: 13px;
    }

    .primary-btn {
      border: 0;
      background: var(--primary);
      color: white;
      padding: 11px 17px;
      border-radius: 9px;
      font-weight: 600;
      font-size: 12px;
      transition: .2s;
      cursor: pointer;
    }

    .primary-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(99, 91, 219, .25);
    }

    /* STAT CARDS */

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 18px;
      margin-bottom: 24px;
    }

    .stat-card {
      padding: 21px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      box-shadow: var(--shadow);
      transition: transform .25s, box-shadow .25s;
      animation: fadeUp .55s both;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 28px rgba(30, 35, 70, .08);
    }

    .stat-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .stat-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      display: grid;
      place-items: center;
      font-size: 21px;
    }

    .purple { background: #eeedff; color: #685de0; }
    .green { background: #e4f8ef; color: #17a66a; }
    .orange { background: #fff1df; color: #ed9832; }
    .pink { background: #ffe8ef; color: #e15d89; }

    .trend {
      font-size: 11px;
      font-weight: 700;
      color: #17a66a;
      background: #e4f8ef;
      padding: 5px 8px;
      border-radius: 20px;
    }

    .stat-number {
      font-size: 27px;
      font-weight: 800;
      letter-spacing: -1px;
      margin-bottom: 5px;
    }

    .stat-title {
      color: var(--muted);
      font-size: 12px;
      font-weight: 500;
    }

    /* PANELS */

    .panel {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 22px;
      box-shadow: var(--shadow);
      height: 100%;
      min-width: 0;
    }

    .panel-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 22px;
    }

    .panel-header h3 {
      font-size: 15px;
      font-weight: 800;
      margin: 0 0 5px;
    }

    .panel-header p {
      font-size: 11px;
      color: var(--muted);
      margin: 0;
    }

    .select-control {
      background: var(--surface-2);
      color: var(--text);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 8px 10px;
      font-size: 11px;
      outline: none;
    }

    .chart-container {
      height: 290px;
      position: relative;
    }

    .activity-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 13px 0;
      border-bottom: 1px solid var(--border);
    }

    .activity-item:last-child {
      border-bottom: 0;
    }

    .activity-icon {
      width: 34px;
      height: 34px;
      flex-shrink: 0;
      border-radius: 10px;
      display: grid;
      place-items: center;
    }

    .activity-text {
      font-size: 12px;
      line-height: 1.6;
    }

    .activity-text strong {
      font-weight: 700;
    }

    .activity-text small {
      display: block;
      color: var(--muted);
      font-size: 10px;
    }

    /* TABLE */

    .table-panel {
      margin-top: 24px;
    }

    .table-responsive {
      overflow-x: auto;
    }

    .dashboard-table {
      width: 100%;
      min-width: 570px;
      border-collapse: collapse;
    }

    .dashboard-table th {
      color: var(--muted);
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: .7px;
      font-weight: 700;
      padding: 13px;
      border-bottom: 1px solid var(--border);
      text-align: left;
    }

    .dashboard-table td {
      padding: 15px 13px;
      font-size: 12px;
      border-bottom: 1px solid var(--border);
    }

    .dashboard-table tr:last-child td {
      border-bottom: 0;
    }

    .post-title {
      font-weight: 700;
    }

    .status {
      display: inline-block;
      padding: 5px 9px;
      border-radius: 20px;
      font-size: 10px;
      font-weight: 700;
    }

    .published {
      color: #15945d;
      background: #e4f8ef;
    }

    .draft {
      color: #ce8a24;
      background: #fff1df;
    }

    /* FOOTER */

    .footer {
      background: var(--surface);
      border-top: 1px solid var(--border);
      padding: 20px 30px;
      color: var(--muted);
      font-size: 11px;
      display: flex;
      justify-content: space-between;
      gap: 12px;
    }

    .footer a {
      color: var(--primary);
      margin-left: 14px;
    }

    /* MOBILE OVERLAY */

    .sidebar-overlay {
      position: fixed;
      inset: var(--navbar-height) 0 0;
      background: rgba(12, 17, 30, .45);
      z-index: 999;
      opacity: 0;
      visibility: hidden;
      transition: .25s;
    }

    .sidebar-overlay.show {
      opacity: 1;
      visibility: visible;
    }

    /* DESKTOP COLLAPSED */

    body.sidebar-collapsed .sidebar {
      transform: translateX(-100%);
    }

    body.sidebar-collapsed .main-wrapper {
      margin-left: 0;
    }

    /* ANIMATIONS */

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(15px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .stat-card:nth-child(2) { animation-delay: .08s; }
    .stat-card:nth-child(3) { animation-delay: .16s; }
    .stat-card:nth-child(4) { animation-delay: .24s; }

    /* RESPONSIVE */

    @media (max-width: 1100px) {
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .sidebar {
        transform: translateX(-100%);
      }

      .main-wrapper {
        margin-left: 0;
      }

      body.mobile-sidebar-open .sidebar {
        transform: translateX(0);
      }
    }

    @media (max-width: 767px) {
      :root {
        --navbar-height: 64px;
      }

      .topbar {
        padding: 0 13px;
      }

      .brand {
        font-size: 17px;
      }

      .brand-icon {
        width: 33px;
        height: 33px;
      }

      .top-links {
        display: none;
      }

      .top-actions {
        gap: 7px;
      }

      .user-info,
      .user-trigger > .bi-chevron-down {
        display: none;
      }

      .user-trigger {
        border: 0;
        padding: 2px;
      }

      .main-content {
        padding: 22px 15px;
      }

      .page-heading {
        align-items: flex-start;
      }

      .page-heading h1 {
        font-size: 21px;
      }

      .stats-grid {
        gap: 12px;
      }

      .stat-card {
        padding: 15px;
      }

      .stat-number {
        font-size: 23px;
      }

      .panel {
        padding: 16px;
      }

      .chart-container {
        height: 240px;
      }

      .footer {
        padding: 17px;
        flex-direction: column;
      }
    }

    @media (max-width: 380px) {
      .stats-grid {
        grid-template-columns: 1fr;
      }

      .page-heading .primary-btn {
        padding: 9px;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: .01ms !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
      }
    }
  </style>
</head>

<body>

  <!-- TOP NAVBAR -->
  <header class="topbar">

    <button class="menu-btn" id="menuToggle"
            aria-label="Toggle sidebar" aria-expanded="true">
      <i class="bi bi-list"></i>
    </button>

    <a href="#" class="brand ms-3">
      <span class="brand-icon">
        <i class="bi bi-grid-1x2-fill"></i>
      </span>
      <span>Nova<span style="color:var(--primary)">Admin</span></span>
    </a>

    <nav class="top-links">
      <a href="#" class="active">Dashboard</a>
      <a href="#posts">Posts</a>
      <a href="#users">Users</a>
      <a href="#analytics">Analytics</a>
    </nav>

    <div class="top-actions">

      <!-- NOTIFICATIONS -->
      <div class="dropdown-wrap">
        <button class="icon-btn" id="notificationToggle"
                aria-label="Notifications" aria-expanded="false">
          <i class="bi bi-bell"></i>
          <span class="notification-dot"></span>
        </button>

        <div class="dropdown-menu-custom" id="notificationMenu">
          <div class="dropdown-heading">Notifications</div>

          <a href="#">
            <i class="bi bi-person-plus text-primary"></i>
            <span>New user registered</span>
          </a>

          <a href="#">
            <i class="bi bi-file-earmark-check text-success"></i>
            <span>New post published</span>
          </a>

          <a href="#">
            <i class="bi bi-chat-left-text text-warning"></i>
            <span>New comment received</span>
          </a>

          <a href="#" style="justify-content:center;color:var(--primary)">
            View all notifications
          </a>
        </div>
      </div>

      <!-- THEME -->
      <button class="icon-btn" id="themeToggle"
              aria-label="Toggle dark mode">
        <i class="bi bi-moon-stars" id="themeIcon"></i>
      </button>

      <!-- USER -->
      <div class="dropdown-wrap">
        <button class="user-trigger" id="userToggle"
                aria-expanded="false">
          <span class="avatar">SK</span>
          <span class="user-info">
            <strong>Sushil Kumar</strong>
            <small>Administrator</small>
          </span>
          <i class="bi bi-chevron-down"></i>
        </button>

        <div class="dropdown-menu-custom" id="userMenu">
          <div class="dropdown-heading">My Account</div>
          <a href="#profile"><i class="bi bi-person"></i> My Profile</a>
          <a href="#settings"><i class="bi bi-gear"></i> Settings</a>
          <a href="#activity"><i class="bi bi-clock-history"></i> Activity Log</a>
          <hr style="border-color:var(--border);margin:5px">
          <button id="logoutButton" style="color:#e05265">
            <i class="bi bi-box-arrow-right"></i> Logout
          </button>
        </div>
      </div>

    </div>
  </header>

  <!-- MOBILE OVERLAY -->
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">

    <div class="sidebar-label">MAIN MENU</div>

    <a href="#" class="sidebar-link active">
      <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="#analytics" class="sidebar-link">
      <i class="bi bi-bar-chart-line"></i> Analytics
    </a>

    <div class="sidebar-label">CONTENT MANAGEMENT</div>

    <a href="#posts" class="sidebar-link">
      <i class="bi bi-file-earmark-text"></i> Posts
    </a>

    <a href="#categories" class="sidebar-link">
      <i class="bi bi-tags"></i> Categories
    </a>

    <a href="#comments" class="sidebar-link">
      <i class="bi bi-chat-left-text"></i> Comments
    </a>

    <a href="#media" class="sidebar-link">
      <i class="bi bi-images"></i> Media Library
    </a>

    <div class="sidebar-label">USER MANAGEMENT</div>

    <a href="#users" class="sidebar-link">
      <i class="bi bi-people"></i> All Users
    </a>

    <a href="#roles" class="sidebar-link">
      <i class="bi bi-shield-check"></i> Roles & Permissions
    </a>

    <div class="sidebar-label">SYSTEM</div>

    <a href="#settings" class="sidebar-link">
      <i class="bi bi-gear"></i> Settings
    </a>

    <a href="#profile" class="sidebar-link">
      <i class="bi bi-person-circle"></i> My Profile
    </a>

    <div class="sidebar-bottom">
      <strong style="font-size:12px">Nova Admin</strong>
      <p class="mt-2 mb-2">
        Manage your content and website from one place.
      </p>
      <small style="color:var(--muted)">Version 1.0.0</small>
    </div>

  </aside>

  <!-- MAIN WRAPPER -->
  <div class="main-wrapper">

    <main class="main-content">

      <!-- PAGE HEADER -->
      <div class="page-heading">
        <div>
          <h1>Dashboard Overview</h1>
          <p>Welcome back! Here's what's happening with your website.</p>
        </div>

        <button class="primary-btn" id="reportButton">
          <i class="bi bi-download me-1"></i> Export Report
        </button>
      </div>

      <!-- STATISTICS -->
      <section class="stats-grid">

        <article class="stat-card">
          <div class="stat-top">
            <span class="stat-icon purple">
              <i class="bi bi-file-earmark-text"></i>
            </span>
            <span class="trend">+12.5% ↑</span>
          </div>
          <div class="stat-number" data-count="1250">0</div>
          <div class="stat-title">Total Posts</div>
        </article>

        <article class="stat-card">
          <div class="stat-top">
            <span class="stat-icon green">
              <i class="bi bi-people"></i>
            </span>
            <span class="trend">+8.2% ↑</span>
          </div>
          <div class="stat-number" data-count="850">0</div>
          <div class="stat-title">Total Users</div>
        </article>

        <article class="stat-card">
          <div class="stat-top">
            <span class="stat-icon orange">
              <i class="bi bi-eye"></i>
            </span>
            <span class="trend">+18.4% ↑</span>
          </div>
          <div class="stat-number" data-count="12450">0</div>
          <div class="stat-title">Total Visitors</div>
        </article>

        <article class="stat-card">
          <div class="stat-top">
            <span class="stat-icon pink">
              <i class="bi bi-graph-up-arrow"></i>
            </span>
            <span class="trend">+6.7% ↑</span>
          </div>
          <div class="stat-number" data-count="25680">0</div>
          <div class="stat-title">Page Views</div>
        </article>

      </section>

      <!-- CHART AND ACTIVITY -->
      <section class="row g-4" id="analytics">

        <div class="col-xl-8">
          <div class="panel">

            <div class="panel-header">
              <div>
                <h3>Website Analytics</h3>
                <p>Visitors and page views over time</p>
              </div>

              <select class="select-control" id="chartPeriod">
                <option value="week">Last 7 days</option>
                <option value="month" selected>Last 30 days</option>
                <option value="year">Last 12 months</option>
              </select>
            </div>

            <div class="chart-container">
              <canvas id="analyticsChart"></canvas>
            </div>

          </div>
        </div>

        <div class="col-xl-4">
          <div class="panel">

            <div class="panel-header">
              <div>
                <h3>Recent Activity</h3>
                <p>Latest updates from your website</p>
              </div>
              <a href="#activity" style="color:var(--primary);font-size:11px">
                View all
              </a>
            </div>

            <div class="activity-item">
              <span class="activity-icon green">
                <i class="bi bi-person-plus"></i>
              </span>
              <div class="activity-text">
                <strong>New user registered</strong>
                <small>Rahul joined your website · 5 min ago</small>
              </div>
            </div>

            <div class="activity-item">
              <span class="activity-icon purple">
                <i class="bi bi-file-earmark-plus"></i>
              </span>
              <div class="activity-text">
                <strong>New post published</strong>
                <small>Getting started with PHP · 20 min ago</small>
              </div>
            </div>

            <div class="activity-item">
              <span class="activity-icon orange">
                <i class="bi bi-chat-left-text"></i>
              </span>
              <div class="activity-text">
                <strong>New comment received</strong>
                <small>On your latest article · 1 hour ago</small>
              </div>
            </div>

            <div class="activity-item">
              <span class="activity-icon pink">
                <i class="bi bi-pencil-square"></i>
              </span>
              <div class="activity-text">
                <strong>Post updated</strong>
                <small>Updated website documentation · 3 hours ago</small>
              </div>
            </div>

          </div>
        </div>

      </section>

      <!-- RECENT POSTS -->
      <section class="panel table-panel" id="posts">

        <div class="panel-header">
          <div>
            <h3>Recent Posts</h3>
            <p>Manage your latest published content</p>
          </div>

          <a href="#all-posts" class="primary-btn">
            View All Posts
          </a>
        </div>

        <div class="table-responsive">
          <table class="dashboard-table">
            <thead>
              <tr>
                <th>Post Title</th>
                <th>Author</th>
                <th>Date</th>
                <th>Status</th>
                <th>Views</th>
              </tr>
            </thead>

            <tbody>
              <tr>
                <td class="post-title">Getting Started with PHP</td>
                <td>Sushil Kumar</td>
                <td>Dec 10, 2026</td>
                <td><span class="status published">Published</span></td>
                <td>2,450</td>
              </tr>

              <tr>
                <td class="post-title">Modern Web Development</td>
                <td>Rahul</td>
                <td>Dec 09, 2026</td>
                <td><span class="status published">Published</span></td>
                <td>1,820</td>
              </tr>

              <tr>
                <td class="post-title">Understanding JavaScript</td>
                <td>Sushil Kumar</td>
                <td>Dec 08, 2026</td>
                <td><span class="status draft">Draft</span></td>
                <td>0</td>
              </tr>

              <tr>
                <td class="post-title">Building REST APIs</td>
                <td>Rahul</td>
                <td>Dec 07, 2026</td>
                <td><span class="status published">Published</span></td>
                <td>3,120</td>
              </tr>
            </tbody>
          </table>
        </div>

      </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
      <span>© 2026 Nova Admin. All rights reserved.</span>
      <span>
        <a href="#privacy">Privacy</a>
        <a href="#terms">Terms</a>
        <a href="#help">Help</a>
      </span>
    </footer>

  </div>

  <!-- CHART.JS -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>

  <script>
    // ELEMENTS
    const body = document.body;
    const menuToggle = document.getElementById('menuToggle');
    const overlay = document.getElementById('sidebarOverlay');
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');

    const notificationToggle =
      document.getElementById('notificationToggle');
    const notificationMenu =
      document.getElementById('notificationMenu');

    const userToggle = document.getElementById('userToggle');
    const userMenu = document.getElementById('userMenu');

    const mobileQuery = window.matchMedia('(max-width: 1100px)');

    // SIDEBAR
    function setSidebarState(open) {
      const mobile = mobileQuery.matches;

      if (mobile) {
        body.classList.toggle('mobile-sidebar-open', open);
        overlay.classList.toggle('show', open);
      } else {
        body.classList.toggle('sidebar-collapsed', !open);
        overlay.classList.remove('show');
        body.classList.remove('mobile-sidebar-open');
      }

      menuToggle.setAttribute('aria-expanded', String(open));
    }

    menuToggle.addEventListener('click', () => {
      const isOpen = mobileQuery.matches
        ? body.classList.contains('mobile-sidebar-open')
        : !body.classList.contains('sidebar-collapsed');

      setSidebarState(!isOpen);
    });

    overlay.addEventListener('click', () => setSidebarState(false));

    mobileQuery.addEventListener('change', () => {
      setSidebarState(!mobileQuery.matches);
    });

    document.addEventListener('keydown', event => {
      if (event.key === 'Escape') {
        setSidebarState(false);
        closeDropdowns();
      }
    });

    // CLOSE DROPDOWNS
    function closeDropdowns() {
      notificationMenu.classList.remove('show');
      userMenu.classList.remove('show');
      notificationToggle.setAttribute('aria-expanded', 'false');
      userToggle.setAttribute('aria-expanded', 'false');
    }

    function toggleDropdown(menu, button, otherMenu) {
      const willOpen = !menu.classList.contains('show');

      closeDropdowns();

      if (willOpen) {
        menu.classList.add('show');
        button.setAttribute('aria-expanded', 'true');
      }
    }

    notificationToggle.addEventListener('click', event => {
      event.stopPropagation();
      toggleDropdown(notificationMenu, notificationToggle, userMenu);
    });

    userToggle.addEventListener('click', event => {
      event.stopPropagation();
      toggleDropdown(userMenu, userToggle, notificationMenu);
    });

    document.addEventListener('click', event => {
      if (!event.target.closest('.dropdown-wrap')) {
        closeDropdowns();
      }
    });

    // THEME
    function applyTheme(theme) {
      document.documentElement.dataset.theme = theme;

      themeIcon.className = theme === 'dark'
        ? 'bi bi-sun'
        : 'bi bi-moon-stars';

      document.querySelector('meta[name="theme-color"]')
        .setAttribute('content', theme === 'dark' ? '#111522' : '#f6f7fb');

      localStorage.setItem('nova-theme', theme);
    }

    const savedTheme = localStorage.getItem('nova-theme') || 'light';
    applyTheme(savedTheme);

    themeToggle.addEventListener('click', () => {
      const currentTheme = document.documentElement.dataset.theme;
      applyTheme(currentTheme === 'light' ? 'dark' : 'light');
      updateChartTheme();
    });

    // COUNTER ANIMATION
    function animateCounters() {
      document.querySelectorAll('[data-count]').forEach(element => {
        const target = Number(element.dataset.count);
        const duration = 1200;
        const start = performance.now();

        function update(now) {
          const progress = Math.min((now - start) / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 4);

          element.textContent = Math.floor(target * eased)
            .toLocaleString('en-US');

          if (progress < 1) requestAnimationFrame(update);
        }

        requestAnimationFrame(update);
      });
    }

    animateCounters();

    // CHART DATA
    const chartData = {
      week: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        visitors: [420, 580, 490, 720, 640, 850, 780],
        views: [750, 920, 800, 1100, 980, 1250, 1150]
      },
      month: {
        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
        visitors: [2400, 3100, 2800, 4150],
        views: [4200, 5100, 4700, 6800]
      },
      year: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        visitors: [1200, 1500, 1800, 1700, 2200, 2500,
                   2800, 2600, 3100, 3500, 3800, 4200],
        views: [1800, 2100, 2600, 2400, 3000, 3500,
                3900, 3700, 4300, 4800, 5200, 5900]
      }
    };

    const chartCanvas = document.getElementById('analyticsChart');
    const isDark = () =>
      document.documentElement.dataset.theme === 'dark';

    const analyticsChart = new Chart(chartCanvas, {
      type: 'line',
      data: {
        labels: chartData.month.labels,
        datasets: [
          {
            label: 'Visitors',
            data: chartData.month.visitors,
            borderColor: '#685de0',
            backgroundColor: 'rgba(104,93,224,.10)',
            fill: true,
            tension: .4,
            borderWidth: 2.5,
            pointRadius: 3,
            pointHoverRadius: 6
          },
          {
            label: 'Page Views',
            data: chartData.month.views,
            borderColor: '#17a66a',
            backgroundColor: 'transparent',
            fill: false,
            tension: .4,
            borderWidth: 2.5,
            pointRadius: 3,
            pointHoverRadius: 6
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          intersect: false,
          mode: 'index'
        },
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              usePointStyle: true,
              boxWidth: 7,
              padding: 20,
              color: isDark() ? '#aab2c5' : '#8991a5',
              font: { family: 'Inter', size: 11 }
            }
          },
          tooltip: {
            backgroundColor: '#202536',
            padding: 12,
            cornerRadius: 8
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: isDark() ? '#aab2c5' : '#8991a5' }
          },
          y: {
            beginAtZero: true,
            grid: {
              color: isDark() ? '#30394d' : '#eaecf2'
            },
            border: { display: false },
            ticks: { color: isDark() ? '#aab2c5' : '#8991a5' }
          }
        }
      }
    });

    // CHANGE CHART PERIOD
    document.getElementById('chartPeriod')
      .addEventListener('change', event => {
        const data = chartData[event.target.value];

        analyticsChart.data.labels = data.labels;
        analyticsChart.data.datasets[0].data = data.visitors;
        analyticsChart.data.datasets[1].data = data.views;

        analyticsChart.update();
      });

    // UPDATE CHART THEME
    function updateChartTheme() {
      const color = isDark() ? '#aab2c5' : '#8991a5';
      const grid = isDark() ? '#30394d' : '#eaecf2';

      analyticsChart.options.scales.x.ticks.color = color;
      analyticsChart.options.scales.y.ticks.color = color;
      analyticsChart.options.scales.y.grid.color = grid;
      analyticsChart.options.plugins.legend.labels.color = color;

      analyticsChart.update();
    }

    // SIDEBAR ACTIVE LINKS
    document.querySelectorAll('.sidebar-link').forEach(link => {
      link.addEventListener('click', () => {
        document.querySelectorAll('.sidebar-link')
          .forEach(item => item.classList.remove('active'));

        link.classList.add('active');

        if (mobileQuery.matches) setSidebarState(false);
      });
    });

    // LOGOUT PLACEHOLDER
    document.getElementById('logoutButton').addEventListener('click', () => {
      closeDropdowns();

      if (confirm('Are you sure you want to logout?')) {
        alert('Connect this action to your backend logout route.');
      }
    });

    // EXPORT PLACEHOLDER
    document.getElementById('reportButton').addEventListener('click', () => {
      window.print();
    });
  </script>

</body>
</html>

