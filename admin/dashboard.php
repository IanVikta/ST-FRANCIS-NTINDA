<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
sfAdminSession();
sfAdminRequire();
$adminUser = (string) $_SESSION['sf_admin_id'];
$csrfToken = sfAdminCsrf();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="robots" content="noindex,nofollow">
  <meta name="csrf-token" content="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
  <title>Admin Control Panel - St. Francis Day &amp; Boarding Primary School Ntinda</title>
  <link href="../assets/img/bdg.png" rel="icon" type="image/png">
  <link href="../assets/img/bdg.png" rel="apple-touch-icon">
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root {
      --sf-font-heading: 'Manrope', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
      --sf-font-body: 'DM Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
      --sf-crimson: #be2438;
      --sf-crimson-dark: #9c1b2c;
      --sf-navy: #152b40;
      --sf-navy-dark: #0f2133;
      --sf-bg: #f8fafc;
      --sf-border: #e2e8f0;
    }

    body {
      background-color: var(--sf-bg);
      font-family: var(--sf-font-body);
      color: #334155;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    h1, h2, h3, h4, h5, h6 {
      font-family: var(--sf-font-heading);
      letter-spacing: -0.015em;
    }

    /* Layout */
    .admin-wrapper {
      display: flex;
      flex: 1;
      min-height: 100vh;
    }

    /* Sidebar */
    .admin-sidebar {
      width: 270px;
      background: linear-gradient(180deg, var(--sf-navy-dark) 0%, var(--sf-navy) 100%);
      color: #ffffff;
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      box-shadow: 4px 0 20px rgba(0, 0, 0, 0.12);
      z-index: 1030;
      transition: transform 0.25s ease;
    }

    .sidebar-brand {
      padding: 22px 20px;
      border-bottom: 3px solid var(--sf-crimson);
      background: rgba(0, 0, 0, 0.18);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .sidebar-brand img {
      width: 48px;
      height: 48px;
      object-fit: contain;
      background: #fff;
      border-radius: 50%;
      padding: 4px;
      flex-shrink: 0;
    }

    .sidebar-brand h5 {
      font-family: var(--sf-font-heading);
      font-weight: 800;
      font-size: 1rem;
      margin: 0;
      color: #fff;
      line-height: 1.2;
    }

    .sidebar-brand small {
      color: rgba(255, 255, 255, 0.72);
      font-size: 0.74rem;
      display: block;
      margin-top: 2px;
    }

    .sidebar-nav {
      padding: 18px 12px;
      flex: 1;
    }

    .sidebar-section-label {
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: rgba(255, 255, 255, 0.5);
      padding: 8px 14px 6px;
      font-weight: 700;
    }

    .sidebar-link {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 16px;
      color: rgba(255, 255, 255, 0.85);
      text-decoration: none;
      border-radius: 10px;
      margin-bottom: 6px;
      font-weight: 500;
      font-size: 0.94rem;
      transition: all 0.2s ease;
      cursor: pointer;
      border: none;
      background: transparent;
      width: 100%;
      text-align: left;
    }

    .sidebar-link .link-left {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .sidebar-link i {
      font-size: 1.15rem;
      width: 22px;
      text-align: center;
    }

    .sidebar-link:hover {
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
    }

    .sidebar-link.active {
      background: linear-gradient(135deg, var(--sf-crimson) 0%, var(--sf-crimson-dark) 100%);
      color: #fff;
      font-weight: 600;
      box-shadow: 0 6px 15px rgba(211, 47, 47, 0.35);
    }

    .sidebar-badge {
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      font-size: 0.74rem;
      padding: 2px 8px;
      border-radius: 50px;
      font-weight: 700;
    }

    .sidebar-link.active .sidebar-badge {
      background: #fff;
      color: var(--sf-crimson-dark);
    }

    .sidebar-footer {
      padding: 16px;
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      background: rgba(0, 0, 0, 0.15);
    }

    /* Main Content Area */
    .admin-main {
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
    }

    .admin-topbar {
      background: #ffffff;
      border-bottom: 1px solid var(--sf-border);
      padding: 14px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 1020;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    }

    .admin-content {
      padding: 28px;
      flex: 1;
    }

    /* KPI Stat Cards */
    .stat-card {
      background: #ffffff;
      border-radius: 14px;
      padding: 22px;
      border: 1px solid var(--sf-border);
      border-left: 5px solid var(--sf-crimson);
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      cursor: pointer;
      height: 100%;
    }

    .stat-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    }

    .stat-card.navy-accent {
      border-left-color: var(--sf-navy);
    }

    .stat-card .stat-icon {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
    }

    .stat-card .stat-value {
      font-family: var(--sf-font-heading);
      font-weight: 800;
      font-size: 1.9rem;
      color: var(--sf-navy-dark);
      line-height: 1.1;
    }

    .stat-card .stat-label {
      font-size: 0.85rem;
      color: #64748b;
      font-weight: 600;
    }

    /* Panel Cards */
    .panel-card {
      background: #ffffff;
      border-radius: 14px;
      border: 1px solid var(--sf-border);
      box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
      overflow: hidden;
      margin-bottom: 24px;
    }

    .panel-card-header {
      background: #f8fafb;
      padding: 18px 24px;
      border-bottom: 2px solid #eef2f5;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
    }

    .panel-card-header h5 {
      font-family: var(--sf-font-heading);
      font-weight: 800;
      color: var(--sf-navy-dark);
      margin: 0;
      font-size: 1.12rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .panel-card-body {
      padding: 22px 24px;
    }

    /* Tables */
    .table-admin th {
      background-color: var(--sf-navy-dark);
      color: #ffffff;
      font-weight: 600;
      font-size: 0.82rem;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      border: none;
      padding: 12px 14px;
      white-space: nowrap;
    }

    .table-admin td {
      vertical-align: middle;
      font-size: 0.9rem;
      padding: 13px 14px;
      border-bottom: 1px solid #eef2f5;
    }

    .table-admin tbody tr:hover {
      background-color: #fcfdfd;
    }

    /* Status Badges */
    .badge-status {
      font-size: 0.76rem;
      font-weight: 700;
      padding: 5px 10px;
      border-radius: 50px;
      display: inline-flex;
      align-items: center;
      gap: 4px;
    }
    .badge-unread, .badge-new, .badge-pending {
      background-color: #fff3cd;
      color: #997404;
      border: 1px solid #ffe69c;
    }
    .badge-read, .badge-contacted, .badge-confirmed, .badge-waitlisted {
      background-color: #cff4fc;
      color: #055160;
      border: 1px solid #9eeaf9;
    }
    .badge-replied, .badge-resolved, .badge-completed, .badge-admitted {
      background-color: #d1e7dd;
      color: #0f5132;
      border: 1px solid #a3cfbb;
    }
    .badge-cancelled, .badge-declined {
      background-color: #f8d7da;
      color: #842029;
      border: 1px solid #f1aeb5;
    }

    /* Buttons */
    .btn-crimson {
      background: linear-gradient(135deg, var(--sf-crimson) 0%, var(--sf-crimson-dark) 100%);
      color: #fff;
      border: none;
      font-weight: 600;
    }
    .btn-crimson:hover {
      background: linear-gradient(135deg, var(--sf-crimson-dark) 0%, #8e0000 100%);
      color: #fff;
    }
    .btn-navy {
      background: var(--sf-navy);
      color: #fff;
      border: none;
      font-weight: 600;
    }
    .btn-navy:hover {
      background: var(--sf-navy-dark);
      color: #fff;
    }

    /* Gallery Admin Cards */
    .album-pill {
      border: 1.5px solid var(--sf-border);
      background: #fff;
      color: var(--sf-navy-dark);
      padding: 9px 16px;
      border-radius: 10px;
      font-weight: 600;
      font-size: 0.88rem;
      cursor: pointer;
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .album-pill:hover {
      border-color: var(--sf-crimson);
      color: var(--sf-crimson);
    }
    .album-pill.active {
      background: var(--sf-navy-dark);
      color: #fff;
      border-color: var(--sf-navy-dark);
    }

    .gallery-photo-card {
      border: 1px solid var(--sf-border);
      border-radius: 12px;
      overflow: hidden;
      background: #fff;
      height: 100%;
      display: flex;
      flex-direction: column;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.04);
    }
    .gallery-photo-card img {
      width: 100%;
      height: 175px;
      object-fit: cover;
      background: #f1f5f9;
    }
    .gallery-photo-card .photo-body {
      padding: 14px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    /* Dossier Grid for Admissions Modal */
    .dossier-section-title {
      background: var(--sf-navy-dark);
      color: #fff;
      padding: 8px 14px;
      font-weight: 700;
      font-size: 0.88rem;
      border-left: 4px solid var(--sf-crimson);
      border-radius: 4px;
      margin-top: 16px;
      margin-bottom: 10px;
    }
    .dossier-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 10px;
    }
    .dossier-item {
      background: #f8fafb;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      padding: 8px 12px;
    }
    .dossier-item small {
      display: block;
      color: #64748b;
      font-size: 0.73rem;
      text-transform: uppercase;
      font-weight: 700;
    }
    .dossier-item strong {
      color: #1e293b;
      font-size: 0.9rem;
      word-break: break-word;
    }

    /* Toast Notification */
    #adminToastContainer {
      position: fixed;
      bottom: 24px;
      right: 24px;
      z-index: 2000;
    }

    @media (max-width: 991.98px) {
      .admin-sidebar {
        position: fixed;
        top: 0;
        bottom: 0;
        left: 0;
        transform: translateX(-100%);
      }
      .admin-sidebar.show {
        transform: translateX(0);
      }
      .admin-content {
        padding: 18px 14px;
      }
    }
  </style>
</head>
<body>

<div class="admin-wrapper">
  <!-- Sidebar -->
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
      <img src="../assets/img/bdg.png" alt="St. Francis Badge">
      <div>
        <h5>ST. FRANCIS P/S</h5>
        <small>Ntinda Admin Control Panel</small>
      </div>
    </div>

    <div class="sidebar-nav">
      <div class="sidebar-section-label">Dashboard</div>
      <button type="button" class="sidebar-link active" data-tab="overview">
        <span class="link-left"><i class="bi bi-grid-1x2-fill"></i> Overview</span>
      </button>

      <div class="sidebar-section-label mt-3">Management Modules</div>
      <button type="button" class="sidebar-link" data-tab="emails">
        <span class="link-left"><i class="bi bi-envelope-paper-fill"></i> Emails &amp; Newsletter</span>
        <span class="sidebar-badge" id="navBadgeEmails">0</span>
      </button>

      <button type="button" class="sidebar-link" data-tab="inquiries">
        <span class="link-left"><i class="bi bi-chat-left-Text-fill bi-chat-dots-fill"></i> Inquiries &amp; Tours</span>
        <span class="sidebar-badge" id="navBadgeInquiries">0</span>
      </button>

      <button type="button" class="sidebar-link" data-tab="gallery">
        <span class="link-left"><i class="bi bi-images"></i> Photo Gallery</span>
        <span class="sidebar-badge" id="navBadgeGallery">0</span>
      </button>

      <button type="button" class="sidebar-link" data-tab="admissions">
        <span class="link-left"><i class="bi bi-mortarboard-fill"></i> Admissions</span>
        <span class="sidebar-badge" id="navBadgeAdmissions">0</span>
      </button>

      <div class="sidebar-section-label mt-4">Quick Links</div>
      <a href="../index.html" target="_blank" class="sidebar-link">
        <span class="link-left"><i class="bi bi-globe2"></i> View Live Website</span>
        <i class="bi bi-box-arrow-up-right" style="font-size:0.8rem;"></i>
      </a>
      <a href="../gallery.html" target="_blank" class="sidebar-link">
        <span class="link-left"><i class="bi bi-collection-play"></i> Live Gallery Page</span>
        <i class="bi bi-box-arrow-up-right" style="font-size:0.8rem;"></i>
      </a>
      <a href="../application-form.html" target="_blank" class="sidebar-link">
        <span class="link-left"><i class="bi bi-file-earmark-pdf"></i> Admission Form</span>
        <i class="bi bi-box-arrow-up-right" style="font-size:0.8rem;"></i>
      </a>
    </div>

    <div class="sidebar-footer">
      <div class="d-flex align-items-center justify-content-between">
        <div class="text-truncate me-2">
          <div class="small fw-bold text-white text-truncate"><?php echo htmlspecialchars($adminUser, ENT_QUOTES, 'UTF-8'); ?></div>
          <div style="font-size:0.72rem;color:rgba(255,255,255,0.65);"><i class="bi bi-circle-fill text-success me-1" style="font-size:0.5rem;"></i>Administrator</div>
        </div>
        <a href="login.php?logout=1" class="btn btn-sm btn-outline-light" title="Sign Out">
          <i class="bi bi-box-arrow-right"></i>
        </a>
      </div>
    </div>
  </aside>

  <!-- Main Content -->
  <div class="admin-main">
    <!-- Topbar -->
    <header class="admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-outline-secondary d-lg-none" id="sidebarToggleBtn" type="button">
          <i class="bi bi-list fs-5"></i>
        </button>
        <div>
          <h4 class="mb-0 fw-bold" style="color:var(--sf-navy-dark);" id="topbarTitle">Control Panel Overview</h4>
          <small class="text-muted" id="topbarSubtitle">Manage Emails, Inquiries, School Gallery &amp; Student Admissions</small>
        </div>
      </div>

      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary" id="refreshDataBtn" title="Refresh Data">
          <i class="bi bi-arrow-clockwise me-1"></i> Refresh
        </button>
        <a href="login.php?logout=1" class="btn btn-sm btn-crimson">
          <i class="bi bi-box-arrow-right me-1"></i> Sign Out
        </a>
      </div>
    </header>

    <!-- Content Area -->
    <div class="admin-content">

      <!-- ==================== TAB 0: OVERVIEW ==================== -->
      <div class="admin-tab-pane" id="tab-overview">
        <div class="row g-3 mb-4">
          <div class="col-sm-6 col-xl-3">
            <div class="stat-card" onclick="switchTab('emails')">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="stat-label">EMAILS &amp; SUBSCRIBERS</div>
                  <div class="stat-value my-1" id="kpiEmailsTotal">0</div>
                  <div class="small text-danger fw-semibold" id="kpiEmailsSub">0 unread messages</div>
                </div>
                <div class="stat-icon" style="background:#fff0f0;color:var(--sf-crimson);">
                  <i class="bi bi-envelope-paper-fill"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-6 col-xl-3">
            <div class="stat-card navy-accent" onclick="switchTab('inquiries')">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="stat-label">INQUIRIES &amp; TOURS</div>
                  <div class="stat-value my-1" id="kpiInquiriesTotal">0</div>
                  <div class="small text-primary fw-semibold" id="kpiInquiriesSub">0 new requests</div>
                </div>
                <div class="stat-icon" style="background:#eef4f8;color:var(--sf-navy);">
                  <i class="bi bi-chat-dots-fill"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-6 col-xl-3">
            <div class="stat-card" onclick="switchTab('gallery')">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="stat-label">GALLERY PHOTOS</div>
                  <div class="stat-value my-1" id="kpiGalleryTotal">0</div>
                  <div class="small text-success fw-semibold" id="kpiGallerySub">Across 6 albums</div>
                </div>
                <div class="stat-icon" style="background:#eefaf2;color:#198754;">
                  <i class="bi bi-images"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-6 col-xl-3">
            <div class="stat-card navy-accent" onclick="switchTab('admissions')">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="stat-label">ADMISSION APPLICATIONS</div>
                  <div class="stat-value my-1" id="kpiAdmissionsTotal">0</div>
                  <div class="small text-warning-emphasis fw-semibold" id="kpiAdmissionsSub">0 pending review</div>
                </div>
                <div class="stat-icon" style="background:#fff8e6;color:#b45309;">
                  <i class="bi bi-mortarboard-fill"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row g-4">
          <!-- Recent Admission Applications -->
          <div class="col-lg-7">
            <div class="panel-card h-100 mb-0">
              <div class="panel-card-header">
                <h5><i class="bi bi-mortarboard-fill text-danger"></i> Recent Admission Applications</h5>
                <button class="btn btn-sm btn-outline-danger" onclick="switchTab('admissions')">Manage All</button>
              </div>
              <div class="panel-card-body p-0">
                <div class="table-responsive">
                  <table class="table table-admin mb-0">
                    <thead>
                      <tr>
                        <th>Ref No.</th>
                        <th>Pupil Name</th>
                        <th>Class / Section</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody id="overviewAdmissionsBody"></tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- Recent Emails & Inquiries -->
          <div class="col-lg-5">
            <div class="panel-card h-100 mb-0">
              <div class="panel-card-header">
                <h5><i class="bi bi-envelope-exclamation-fill text-danger"></i> Latest Emails &amp; Inquiries</h5>
                <button class="btn btn-sm btn-outline-secondary" onclick="switchTab('emails')">Open Inbox</button>
              </div>
              <div class="panel-card-body" id="overviewInboxList"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- ==================== TAB 1: EMAILS & NEWSLETTER ==================== -->
      <div class="admin-tab-pane d-none" id="tab-emails">
        <!-- Contact Form Emails -->
        <div class="panel-card">
          <div class="panel-card-header">
            <h5><i class="bi bi-envelope-fill text-danger"></i> Contact Form Emails</h5>
            <div class="d-flex flex-wrap gap-2 align-items-center">
              <input type="search" class="form-control form-control-sm" id="emailSearchInput" placeholder="Search sender or subject..." style="width:210px;">
              <select class="form-select form-select-sm" id="emailStatusFilter" style="width:140px;">
                <option value="ALL">All Statuses</option>
                <option value="Unread">Unread</option>
                <option value="Read">Read</option>
                <option value="Replied">Replied</option>
              </select>
            </div>
          </div>
          <div class="panel-card-body p-0">
            <div class="table-responsive">
              <table class="table table-admin mb-0">
                <thead>
                  <tr>
                    <th>Status</th>
                    <th>Sender</th>
                    <th>Subject &amp; Preview</th>
                    <th>Date Received</th>
                    <th class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody id="emailsTableBody"></tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Newsletter Subscribers -->
        <div class="panel-card">
          <div class="panel-card-header">
            <h5><i class="bi bi-newspaper text-danger"></i> Newsletter Email Subscribers</h5>
            <div class="d-flex flex-wrap gap-2">
              <form id="addSubscriberForm" class="d-flex gap-2">
                <input type="email" class="form-control form-control-sm" id="newSubscriberEmail" placeholder="Add subscriber email..." required style="width:220px;">
                <button type="submit" class="btn btn-sm btn-navy"><i class="bi bi-plus-lg me-1"></i>Add</button>
              </form>
              <button type="button" class="btn btn-sm btn-outline-secondary" id="copySubscribersBtn">
                <i class="bi bi-clipboard me-1"></i> Copy All Emails
              </button>
              <button type="button" class="btn btn-sm btn-outline-success" id="exportSubscribersCsvBtn">
                <i class="bi bi-download me-1"></i> Export CSV
              </button>
            </div>
          </div>
          <div class="panel-card-body p-0">
            <div class="table-responsive">
              <table class="table table-admin mb-0">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Subscriber Email Address</th>
                    <th>Subscribed Date</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody id="newsletterTableBody"></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- ==================== TAB 2: INQUIRIES & TOURS ==================== -->
      <div class="admin-tab-pane d-none" id="tab-inquiries">
        <!-- Admission Information Inquiries -->
        <div class="panel-card">
          <div class="panel-card-header">
            <h5><i class="bi bi-question-diamond-fill text-danger"></i> Admissions Information Inquiries</h5>
            <div class="d-flex flex-wrap gap-2">
              <input type="search" class="form-control form-control-sm" id="inquirySearchInput" placeholder="Search name, phone, program..." style="width:220px;">
              <select class="form-select form-select-sm" id="inquiryStatusFilter" style="width:150px;">
                <option value="ALL">All Statuses</option>
                <option value="New">New</option>
                <option value="Contacted">Contacted</option>
                <option value="Resolved">Resolved</option>
              </select>
            </div>
          </div>
          <div class="panel-card-body p-0">
            <div class="table-responsive">
              <table class="table table-admin mb-0">
                <thead>
                  <tr>
                    <th>Status</th>
                    <th>Parent / Enquirer</th>
                    <th>Phone &amp; Email</th>
                    <th>Program / Section</th>
                    <th>Inquiry Message</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody id="inquiriesTableBody"></tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Scheduled Campus Tours -->
        <div class="panel-card">
          <div class="panel-card-header">
            <h5><i class="bi bi-calendar2-check-fill text-danger"></i> Scheduled Campus Tours (Ntinda Campus)</h5>
            <select class="form-select form-select-sm" id="tourStatusFilter" style="width:160px;">
              <option value="ALL">All Tour Bookings</option>
              <option value="Pending">Pending</option>
              <option value="Confirmed">Confirmed</option>
              <option value="Completed">Completed</option>
              <option value="Cancelled">Cancelled</option>
            </select>
          </div>
          <div class="panel-card-body p-0">
            <div class="table-responsive">
              <table class="table table-admin mb-0">
                <thead>
                  <tr>
                    <th>Status</th>
                    <th>Visitor Name</th>
                    <th>Contact Info</th>
                    <th>Preferred Date &amp; Time</th>
                    <th>Visitor Notes</th>
                    <th class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody id="toursTableBody"></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- ==================== TAB 3: GALLERY MANAGEMENT ==================== -->
      <div class="admin-tab-pane d-none" id="tab-gallery">
        <div class="panel-card">
          <div class="panel-card-header">
            <h5><i class="bi bi-images text-danger"></i> School Photo Gallery Manager</h5>
            <div class="d-flex flex-wrap gap-2">
              <button type="button" class="btn btn-sm btn-crimson" data-bs-toggle="modal" data-bs-target="#addPhotoModal">
                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload / Add New Photo
              </button>
              <button type="button" class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#addAlbumModal">
                <i class="bi bi-folder-plus me-1"></i> New Album
              </button>
              <a href="../gallery.html" target="_blank" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-eye me-1"></i> Preview Live Gallery
              </a>
            </div>
          </div>
          <div class="panel-card-body">
            <div class="mb-3">
              <label class="small fw-bold text-uppercase text-muted d-block mb-2">Select Album to View &amp; Manage Photos:</label>
              <div class="d-flex flex-wrap gap-2" id="galleryAlbumPills"></div>
            </div>

            <div class="bg-light border rounded-3 p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2" id="currentAlbumBar">
              <div>
                <h6 class="fw-bold mb-1" id="activeAlbumTitle">Album Title</h6>
                <p class="small text-muted mb-0" id="activeAlbumDesc">Album Description</p>
              </div>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-dark" id="editAlbumMetaBtn">
                  <i class="bi bi-pencil-square me-1"></i> Edit Album Info
                </button>
              </div>
            </div>

            <div class="row g-3" id="galleryPhotosGrid"></div>
          </div>
        </div>
      </div>

      <!-- ==================== TAB 4: ADMISSIONS ==================== -->
      <div class="admin-tab-pane d-none" id="tab-admissions">
        <div class="panel-card">
          <div class="panel-card-header">
            <h5><i class="bi bi-mortarboard-fill text-danger"></i> Submitted Pupil Admission Applications</h5>
            <div class="d-flex flex-wrap gap-2 align-items-center">
              <input type="search" class="form-control form-control-sm" id="admissionSearchInput" placeholder="Search pupil, parent, ref..." style="width:210px;">
              <select class="form-select form-select-sm" id="admissionSectionFilter" style="width:160px;">
                <option value="ALL">Day &amp; Boarding</option>
                <option value="Day Scholar">Day Scholars</option>
                <option value="Boarding Scholar">Boarding Scholars</option>
              </select>
              <select class="form-select form-select-sm" id="admissionStatusFilter" style="width:165px;">
                <option value="ALL">All Statuses</option>
                <option value="Pending Review">Pending Review</option>
                <option value="Admitted">Admitted</option>
                <option value="Waitlisted">Waitlisted</option>
                <option value="Declined">Declined</option>
              </select>
              <button type="button" class="btn btn-sm btn-outline-success" id="exportAdmissionsCsvBtn">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
              </button>
            </div>
          </div>
          <div class="panel-card-body p-0">
            <div class="table-responsive">
              <table class="table table-admin mb-0">
                <thead>
                  <tr>
                    <th>Reference</th>
                    <th>Pupil Name &amp; Gender</th>
                    <th>Class &amp; Section</th>
                    <th>Parent / Guardian</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody id="admissionsTableBody"></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div><!-- /admin-content -->
  </div><!-- /admin-main -->
</div><!-- /admin-wrapper -->

<!-- ==================== MODAL 1: VIEW EMAIL MESSAGE ==================== -->
<div class="modal fade" id="viewEmailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background:var(--sf-navy-dark);color:#fff;">
        <h5 class="modal-title"><i class="bi bi-envelope-open-fill text-danger me-2"></i>Email Message Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 border-bottom pb-3 mb-3">
          <div>
            <h5 class="fw-bold mb-1" id="modalEmailSubject">Subject</h5>
            <div class="small text-muted">From: <strong class="text-dark" id="modalEmailSender"></strong> &lt;<a href="#" id="modalEmailAddress"></a>&gt;</div>
          </div>
          <div class="text-end">
            <span class="badge bg-secondary" id="modalEmailDate"></span>
          </div>
        </div>
        <div class="p-3 bg-light rounded-3 border mb-3" style="white-space:pre-wrap;line-height:1.6;" id="modalEmailBody"></div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
          <div class="d-flex align-items-center gap-2">
            <label class="small fw-bold mb-0">Update Status:</label>
            <select class="form-select form-select-sm" id="modalEmailStatusSelect" style="width:150px;">
              <option value="Unread">Unread</option>
              <option value="Read">Read</option>
              <option value="Replied">Replied</option>
            </select>
          </div>
          <a href="#" class="btn btn-sm btn-crimson" id="modalEmailReplyBtn">
            <i class="bi bi-reply-fill me-1"></i> Reply via Email Client
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ==================== MODAL 2: ADD / UPLOAD GALLERY PHOTO ==================== -->
<div class="modal fade" id="addPhotoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addPhotoForm">
        <div class="modal-header" style="background:var(--sf-navy-dark);color:#fff;">
          <h5 class="modal-title"><i class="bi bi-cloud-arrow-up-fill text-danger me-2"></i>Add Photo to School Gallery</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Target Photo Album *</label>
            <select class="form-select" id="photoAlbumSelect" name="album_id" required></select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Photo Title / Heading *</label>
            <input type="text" class="form-control" id="photoTitleInput" name="title" placeholder="e.g. P.7 Science Practical Session" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Caption / Description *</label>
            <textarea class="form-control" id="photoDescInput" name="desc" rows="2" placeholder="Short description of the moment..." required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Upload Photo File (JPG, PNG, WEBP)</label>
            <input type="file" class="form-control" id="photoFileInput" name="photo_file" accept="image/*">
            <small class="text-muted">Or select / enter an existing school image path below:</small>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold small">Image Path or URL (Optional if uploading file)</label>
            <input type="text" class="form-control" id="photoUrlInput" name="image_url" placeholder="e.g. assets/img/education/campus-3.webp">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-crimson" id="savePhotoBtn"><i class="bi bi-check2-circle me-1"></i>Add Photo to Gallery</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ==================== MODAL 3: CREATE / EDIT ALBUM ==================== -->
<div class="modal fade" id="addAlbumModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="albumModalForm">
        <input type="hidden" id="editAlbumModeId" value="">
        <div class="modal-header" style="background:var(--sf-navy-dark);color:#fff;">
          <h5 class="modal-title" id="albumModalHeaderTitle"><i class="bi bi-folder-plus text-danger me-2"></i>Create New Photo Album</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Album Title *</label>
            <input type="text" class="form-control" id="albumTitleInput" placeholder="e.g. 2026 Sports Day Gala" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Album Description *</label>
            <textarea class="form-control" id="albumDescInput" rows="2" placeholder="Describe what photos belong in this album..." required></textarea>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold small">Album Cover Image Path</label>
            <input type="text" class="form-control" id="albumCoverInput" placeholder="assets/img/education/cover.jpg" value="assets/img/education/cover.jpg">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-crimson">Save Album</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ==================== MODAL 4: EDIT PHOTO & COMMENTS ==================== -->
<div class="modal fade" id="editPhotoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editPhotoForm">
        <input type="hidden" id="editPhotoIndex">
        <div class="modal-header" style="background:var(--sf-navy-dark);color:#fff;">
          <h5 class="modal-title"><i class="bi bi-pencil-square text-danger me-2"></i>Edit Photo &amp; Moderate Comments</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Photo Title *</label>
            <input type="text" class="form-control" id="editPhotoTitle" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Photo Description *</label>
            <textarea class="form-control" id="editPhotoDesc" rows="2" required></textarea>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold small">Public Comments (<span id="editPhotoCommentCount">0</span>)</label>
            <div id="editPhotoCommentsList" class="border rounded p-2 bg-light" style="max-height:160px;overflow-y:auto;"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-crimson">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ==================== MODAL 5: VIEW FULL ADMISSION APPLICATION ==================== -->
<div class="modal fade" id="viewAdmissionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header" style="background:var(--sf-navy-dark);color:#fff;">
        <div>
          <h5 class="modal-title mb-0"><i class="bi bi-file-earmark-person-fill text-danger me-2"></i>Pupil Admission Application Dossier</h5>
          <small class="text-white-50" id="dossierRefSubtitle">Reference: SFP-2026-00000</small>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="dossierModalBody"></div>
      <div class="modal-footer justify-content-between flex-wrap">
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <label class="fw-bold small mb-0">Application Decision:</label>
          <select class="form-select form-select-sm" id="dossierStatusSelect" style="width:170px;">
            <option value="Pending Review">Pending Review</option>
            <option value="Admitted">Admitted</option>
            <option value="Waitlisted">Waitlisted</option>
            <option value="Declined">Declined</option>
          </select>
          <input type="text" class="form-control form-control-sm" id="dossierAdminNotes" placeholder="Add admissions committee remark..." style="width:260px;">
          <button type="button" class="btn btn-sm btn-crimson" id="saveDossierDecisionBtn">
            <i class="bi bi-check2-circle me-1"></i> Save Decision
          </button>
        </div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-outline-dark" id="printDossierBtn">
            <i class="bi bi-printer me-1"></i> Print Dossier
          </button>
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Toast Container -->
<div id="adminToastContainer"></div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
  // ==================== ADMIN STATE & DATA ENGINE ====================

  let state = {
    messages: [],
    newsletter: [],
    inquiries: [],
    tours: [],
    admissions: [],
    gallery: [],
    selectedAlbumId: 'campus',
    activeEmailId: null,
    activeAdmissionRef: null
  };

  function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(str);
    return div.innerHTML;
  }

  function formatDate(isoStr) {
    if (!isoStr) return 'N/A';
    const d = new Date(isoStr);
    if (isNaN(d.getTime())) return isoStr;
    return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
  }

  function showToast(msg, type = 'success') {
    const container = document.getElementById('adminToastContainer');
    const id = 'toast_' + Date.now();
    const bgClass = type === 'danger' ? 'bg-danger' : (type === 'info' ? 'bg-dark' : 'bg-success');
    const html = `
      <div id="${id}" class="toast align-items-center text-white ${bgClass} border-0 show mb-2 shadow" role="alert">
        <div class="d-flex">
          <div class="toast-body fw-medium"><i class="bi bi-check-circle-fill me-2"></i>${escapeHtml(msg)}</div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" onclick="document.getElementById('${id}').remove()"></button>
        </div>
      </div>`;
    container.insertAdjacentHTML('beforeend', html);
    setTimeout(() => {
      const el = document.getElementById(id);
      if (el) el.remove();
    }, 3500);
  }

  function statusBadgeHtml(status) {
    const s = (status || 'Pending').trim();
    const lower = s.toLowerCase();
    let cls = 'badge-pending';
    if (lower.includes('unread') || lower.includes('new') || lower.includes('pending')) cls = 'badge-pending';
    else if (lower.includes('read') || lower.includes('contacted') || lower.includes('confirmed') || lower.includes('waitlist')) cls = 'badge-read';
    else if (lower.includes('replied') || lower.includes('resolved') || lower.includes('completed') || lower.includes('admitted')) cls = 'badge-replied';
    else if (lower.includes('cancel') || lower.includes('declin')) cls = 'badge-cancelled';
    return `<span class="badge-status ${cls}">${escapeHtml(s)}</span>`;
  }

  // Do not persist confidential pupil and guardian information to localStorage.
  function saveLocalCache() { /* No-op: server is authoritative. */ }

  async function loadAllData(showNotification = false) {
    try {
      const res = await fetch('api.php?action=all', {
        headers: { 'X-CSRF-Token': document.querySelector('meta[name=\"csrf-token\"]')?.content || '' }
      });
      const json = await res.json();
      if (!res.ok) throw new Error('Could not access the administration API.');
      if (json && json.success && json.data) {
        state.messages = json.data.messages || [];
        state.newsletter = json.data.newsletter || [];
        state.inquiries = json.data.inquiries || [];
        state.tours = json.data.tours || [];
        state.admissions = json.data.admissions || [];
        state.gallery = json.data.gallery || [];

        if (state.gallery.length > 0 && !state.gallery.some(a => a.id === state.selectedAlbumId)) {
          state.selectedAlbumId = state.gallery[0].id;
        }
        saveLocalCache();
        renderAll();
        if (showNotification) showToast('Control panel data refreshed.');
      }
    } catch (err) {
      console.error('Error loading admin data:', err);
    }
  }

  async function postAdminAction(payload) {
    const res = await fetch('api.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || ''
      },
      body: JSON.stringify(payload)
    });
    if (!res.ok) {
      showToast('Unable to save your change. Please refresh and try again.', 'danger');
      throw new Error('Admin save failed: ' + res.status);
    }
    return res.json();
  }

  // ==================== NAVIGATION TABS ====================
  const tabMeta = {
    overview: { title: 'Control Panel Overview', sub: 'Manage Emails, Inquiries, School Gallery & Student Admissions' },
    emails: { title: 'Emails & Newsletter Management', sub: 'Read & reply to contact emails and manage newsletter subscribers' },
    inquiries: { title: 'Inquiries & Campus Tours', sub: 'Track parent admission inquiries and scheduled campus tour bookings' },
    gallery: { title: 'School Photo Gallery Manager', sub: 'Upload photos, organize albums, and moderate public gallery comments' },
    admissions: { title: 'Student Admission Applications', sub: 'Review pupil dossiers, verify documents, and record admission decisions' }
  };

  function switchTab(tabId) {
    document.querySelectorAll('.admin-tab-pane').forEach(el => el.classList.add('d-none'));
    const target = document.getElementById('tab-' + tabId);
    if (target) target.classList.remove('d-none');

    document.querySelectorAll('.sidebar-link[data-tab]').forEach(btn => {
      btn.classList.toggle('active', btn.getAttribute('data-tab') === tabId);
    });

    if (tabMeta[tabId]) {
      document.getElementById('topbarTitle').textContent = tabMeta[tabId].title;
      document.getElementById('topbarSubtitle').textContent = tabMeta[tabId].sub;
    }

    document.getElementById('adminSidebar').classList.remove('show');
  }

  document.querySelectorAll('.sidebar-link[data-tab]').forEach(btn => {
    btn.addEventListener('click', () => switchTab(btn.getAttribute('data-tab')));
  });

  document.getElementById('sidebarToggleBtn').addEventListener('click', () => {
    document.getElementById('adminSidebar').classList.toggle('show');
  });

  document.getElementById('refreshDataBtn').addEventListener('click', () => loadAllData(true));

  // ==================== RENDER ALL MODULES ====================
  function renderAll() {
    renderKPIsAndOverview();
    renderEmailsAndNewsletter();
    renderInquiriesAndTours();
    renderGalleryManager();
    renderAdmissionsTable();
  }

  function renderKPIsAndOverview() {
    const unreadEmails = state.messages.filter(m => (m.status || 'Unread') === 'Unread').length;
    const newInquiries = state.inquiries.filter(i => (i.status || 'New') === 'New').length;
    const pendingTours = state.tours.filter(t => (t.status || 'Pending') === 'Pending').length;
    const totalPhotos = state.gallery.reduce((acc, a) => acc + (Array.isArray(a.images) ? a.images.length : 0), 0);
    const pendingAdmissions = state.admissions.filter(a => (a.status || 'Pending Review') === 'Pending Review').length;

    // Sidebar badges
    document.getElementById('navBadgeEmails').textContent = unreadEmails > 0 ? unreadEmails : state.messages.length;
    document.getElementById('navBadgeInquiries').textContent = (newInquiries + pendingTours) || (state.inquiries.length + state.tours.length);
    document.getElementById('navBadgeGallery').textContent = totalPhotos;
    document.getElementById('navBadgeAdmissions').textContent = state.admissions.length;

    // KPI Cards
    document.getElementById('kpiEmailsTotal').textContent = state.messages.length + state.newsletter.length;
    document.getElementById('kpiEmailsSub').textContent = `${unreadEmails} unread email(s) • ${state.newsletter.length} subscribers`;

    document.getElementById('kpiInquiriesTotal').textContent = state.inquiries.length + state.tours.length;
    document.getElementById('kpiInquiriesSub').textContent = `${newInquiries} new inquiries • ${pendingTours} pending tours`;

    document.getElementById('kpiGalleryTotal').textContent = totalPhotos;
    document.getElementById('kpiGallerySub').textContent = `Across ${state.gallery.length} active photo albums`;

    document.getElementById('kpiAdmissionsTotal').textContent = state.admissions.length;
    document.getElementById('kpiAdmissionsSub').textContent = `${pendingAdmissions} pending review`;

    // Overview Recent Admissions
    const admBody = document.getElementById('overviewAdmissionsBody');
    if (state.admissions.length === 0) {
      admBody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-4">No admission applications submitted yet.</td></tr>`;
    } else {
      admBody.innerHTML = state.admissions.slice(0, 5).map(adm => {
        const app = adm.applicant || {};
        const fullName = `${app.student_first_name || ''} ${app.student_last_name || ''}`.trim() || 'Applicant';
        const section = app.boarding_status ? `${app.student_grade || ''} (${app.boarding_status})` : (app.student_grade || 'N/A');
        return `
          <tr>
            <td><code class="fw-bold text-danger">${escapeHtml(adm.reference)}</code></td>
            <td class="fw-semibold">${escapeHtml(fullName)}</td>
            <td>${escapeHtml(section)}</td>
            <td>${statusBadgeHtml(adm.status || 'Pending Review')}</td>
            <td>
              <button class="btn btn-sm btn-outline-dark py-0 px-2" onclick="openAdmissionDossier('${escapeHtml(adm.reference)}')">
                Inspect
              </button>
            </td>
          </tr>`;
      }).join('');
    }

    // Overview Inbox List
    const inboxEl = document.getElementById('overviewInboxList');
    const combined = [
      ...state.messages.map(m => ({ type: 'Email', title: m.subject, sender: m.name, date: m.created_at, status: m.status || 'Unread', tab: 'emails' })),
      ...state.inquiries.map(i => ({ type: 'Inquiry', title: i.subject, sender: i.name, date: i.created_at, status: i.status || 'New', tab: 'inquiries' }))
    ].sort((a, b) => new Date(b.date || 0) - new Date(a.date || 0)).slice(0, 4);

    if (combined.length === 0) {
      inboxEl.innerHTML = `<div class="text-center text-muted py-4">No messages or inquiries yet.</div>`;
    } else {
      inboxEl.innerHTML = combined.map(item => `
        <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
          <div class="me-2">
            <span class="badge ${item.type === 'Email' ? 'bg-danger' : 'bg-dark'} me-1">${item.type}</span>
            <strong class="small text-dark">${escapeHtml(item.title)}</strong>
            <div class="small text-muted">From: ${escapeHtml(item.sender)} • ${formatDate(item.date)}</div>
          </div>
          <div>${statusBadgeHtml(item.status)}</div>
        </div>
      `).join('');
    }
  }

  // ==================== 1. EMAILS & NEWSLETTER ====================
  function renderEmailsAndNewsletter() {
    const q = (document.getElementById('emailSearchInput').value || '').toLowerCase().trim();
    const statusFilter = document.getElementById('emailStatusFilter').value;

    const filteredEmails = state.messages.filter(m => {
      const st = m.status || 'Unread';
      if (statusFilter !== 'ALL' && st !== statusFilter) return false;
      if (q) {
        const hay = `${m.name || ''} ${m.email || ''} ${m.subject || ''} ${m.message || ''}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });

    const emailTbody = document.getElementById('emailsTableBody');
    if (filteredEmails.length === 0) {
      emailTbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-4">No matching contact emails found.</td></tr>`;
    } else {
      emailTbody.innerHTML = filteredEmails.map(m => `
        <tr class="${(m.status || 'Unread') === 'Unread' ? 'fw-semibold' : ''}">
          <td>${statusBadgeHtml(m.status || 'Unread')}</td>
          <td>
            <div>${escapeHtml(m.name)}</div>
            <small class="text-muted">${escapeHtml(m.email)}</small>
          </td>
          <td style="max-width:340px;">
            <div class="text-truncate text-dark">${escapeHtml(m.subject)}</div>
            <small class="text-muted text-truncate d-block">${escapeHtml(m.message)}</small>
          </td>
          <td>${formatDate(m.created_at)}</td>
          <td class="text-end text-nowrap">
            <button class="btn btn-sm btn-outline-primary me-1" onclick="openEmailModal('${escapeHtml(m.id)}')" title="Read & Reply">
              <i class="bi bi-envelope-open"></i> Read
            </button>
            <button class="btn btn-sm btn-outline-danger" onclick="deleteEmail('${escapeHtml(m.id)}')" title="Delete Email">
              <i class="bi bi-trash"></i>
            </button>
          </td>
        </tr>
      `).join('');
    }

    // Newsletter Table
    const subTbody = document.getElementById('newsletterTableBody');
    if (state.newsletter.length === 0) {
      subTbody.innerHTML = `<tr><td colspan="4" class="text-center text-muted py-4">No newsletter subscribers yet.</td></tr>`;
    } else {
      subTbody.innerHTML = state.newsletter.map((s, idx) => `
        <tr>
          <td>${idx + 1}</td>
          <td class="fw-medium"><i class="bi bi-envelope-check text-success me-2"></i>${escapeHtml(s.email)}</td>
          <td>${formatDate(s.subscribed_at)}</td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-danger" onclick="deleteSubscriber('${escapeHtml(s.email)}')">
              <i class="bi bi-trash"></i> Remove
            </button>
          </td>
        </tr>
      `).join('');
    }
  }

  document.getElementById('emailSearchInput').addEventListener('input', renderEmailsAndNewsletter);
  document.getElementById('emailStatusFilter').addEventListener('change', renderEmailsAndNewsletter);

  window.openEmailModal = function(id) {
    const msg = state.messages.find(m => m.id === id);
    if (!msg) return;
    state.activeEmailId = id;
    if (!msg.status || msg.status === 'Unread') {
      msg.status = 'Read';
      postAdminAction({ action: 'update_message_status', id, status: 'Read' });
      renderAll();
    }
    document.getElementById('modalEmailSubject').textContent = msg.subject || '(No Subject)';
    document.getElementById('modalEmailSender').textContent = msg.name || 'Sender';
    const emailLink = document.getElementById('modalEmailAddress');
    emailLink.textContent = msg.email || '';
    emailLink.href = 'mailto:' + (msg.email || '');
    document.getElementById('modalEmailDate').textContent = formatDate(msg.created_at);
    document.getElementById('modalEmailBody').textContent = msg.message || '';
    document.getElementById('modalEmailStatusSelect').value = msg.status || 'Read';
    document.getElementById('modalEmailReplyBtn').href =
      `mailto:${encodeURIComponent(msg.email || '')}?subject=${encodeURIComponent('Re: ' + (msg.subject || 'St. Francis Primary School Ntinda'))}`;

    new bootstrap.Modal(document.getElementById('viewEmailModal')).show();
  };

  document.getElementById('modalEmailStatusSelect').addEventListener('change', function() {
    if (!state.activeEmailId) return;
    const msg = state.messages.find(m => m.id === state.activeEmailId);
    if (msg) {
      msg.status = this.value;
      postAdminAction({ action: 'update_message_status', id: msg.id, status: msg.status });
      renderAll();
      showToast(`Email status updated to ${msg.status}.`);
    }
  });

  window.deleteEmail = function(id) {
    if (!confirm('Delete this email message permanently?')) return;
    state.messages = state.messages.filter(m => m.id !== id);
    postAdminAction({ action: 'delete_message', id });
    renderAll();
    showToast('Email message deleted.', 'danger');
  };

  document.getElementById('addSubscriberForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const input = document.getElementById('newSubscriberEmail');
    const email = input.value.trim().toLowerCase();
    if (!email) return;
    if (state.newsletter.some(s => (s.email || '').toLowerCase() === email)) {
      showToast('This email is already subscribed.', 'info');
      return;
    }
    state.newsletter.unshift({
      id: 'sub_' + Date.now(),
      email,
      subscribed_at: new Date().toISOString()
    });
    postAdminAction({ action: 'add_subscriber', email });
    input.value = '';
    renderAll();
    showToast('Subscriber added to newsletter list.');
  });

  window.deleteSubscriber = function(email) {
    if (!confirm(`Remove ${email} from newsletter subscribers?`)) return;
    state.newsletter = state.newsletter.filter(s => (s.email || '').toLowerCase() !== email.toLowerCase());
    postAdminAction({ action: 'delete_subscriber', email });
    renderAll();
    showToast('Subscriber removed.', 'danger');
  };

  document.getElementById('copySubscribersBtn').addEventListener('click', function() {
    const list = state.newsletter.map(s => s.email).join(', ');
    navigator.clipboard.writeText(list).then(() => showToast('All subscriber emails copied to clipboard!'));
  });

  document.getElementById('exportSubscribersCsvBtn').addEventListener('click', function() {
    const rows = [['Email Address', 'Subscribed Date']];
    state.newsletter.forEach(s => rows.push([s.email || '', s.subscribed_at || '']));
    downloadCsv('St_Francis_Newsletter_Subscribers.csv', rows);
  });

  // ==================== 2. INQUIRIES & TOURS ====================
  function renderInquiriesAndTours() {
    const q = (document.getElementById('inquirySearchInput').value || '').toLowerCase().trim();
    const stFilter = document.getElementById('inquiryStatusFilter').value;

    const filteredInq = state.inquiries.filter(i => {
      const st = i.status || 'New';
      if (stFilter !== 'ALL' && st !== stFilter) return false;
      if (q) {
        const hay = `${i.name || ''} ${i.email || ''} ${i.phone || ''} ${i.subject || ''} ${i.message || ''}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });

    const inqBody = document.getElementById('inquiriesTableBody');
    if (filteredInq.length === 0) {
      inqBody.innerHTML = `<tr><td colspan="7" class="text-center text-muted py-4">No admission inquiries matching filter.</td></tr>`;
    } else {
      inqBody.innerHTML = filteredInq.map(i => `
        <tr>
          <td>
            <select class="form-select form-select-sm" style="width:125px;font-weight:600;" onchange="updateInquiryStatus('${escapeHtml(i.id)}', this.value)">
              <option value="New" ${(i.status || 'New') === 'New' ? 'selected' : ''}>New</option>
              <option value="Contacted" ${i.status === 'Contacted' ? 'selected' : ''}>Contacted</option>
              <option value="Resolved" ${i.status === 'Resolved' ? 'selected' : ''}>Resolved</option>
            </select>
          </td>
          <td class="fw-semibold">${escapeHtml(i.name)}</td>
          <td>
            <div><a href="tel:${escapeHtml(i.phone)}" class="text-decoration-none"><i class="bi bi-telephone me-1"></i>${escapeHtml(i.phone || 'N/A')}</a></div>
            <small><a href="mailto:${escapeHtml(i.email)}" class="text-muted">${escapeHtml(i.email)}</a></small>
          </td>
          <td><span class="badge bg-dark">${escapeHtml(i.subject)}</span></td>
          <td style="max-width:280px;"><div class="small">${escapeHtml(i.message)}</div></td>
          <td>${formatDate(i.created_at)}</td>
          <td class="text-end text-nowrap">
            <a href="mailto:${encodeURIComponent(i.email || '')}?subject=${encodeURIComponent('St. Francis P/S Ntinda - ' + (i.subject || 'Admissions Inquiry'))}" class="btn btn-sm btn-outline-primary me-1" title="Reply by Email">
              <i class="bi bi-reply"></i>
            </a>
            <button class="btn btn-sm btn-outline-danger" onclick="deleteInquiry('${escapeHtml(i.id)}')" title="Delete Inquiry">
              <i class="bi bi-trash"></i>
            </button>
          </td>
        </tr>
      `).join('');
    }

    // Tours Table
    const tourStFilter = document.getElementById('tourStatusFilter').value;
    const filteredTours = state.tours.filter(t => {
      const st = t.status || 'Pending';
      return tourStFilter === 'ALL' || st === tourStFilter;
    });

    const toursBody = document.getElementById('toursTableBody');
    if (filteredTours.length === 0) {
      toursBody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">No campus tour requests found.</td></tr>`;
    } else {
      toursBody.innerHTML = filteredTours.map(t => `
        <tr>
          <td>
            <select class="form-select form-select-sm" style="width:130px;font-weight:600;" onchange="updateTourStatus('${escapeHtml(t.id)}', this.value)">
              <option value="Pending" ${(t.status || 'Pending') === 'Pending' ? 'selected' : ''}>Pending</option>
              <option value="Confirmed" ${t.status === 'Confirmed' ? 'selected' : ''}>Confirmed</option>
              <option value="Completed" ${t.status === 'Completed' ? 'selected' : ''}>Completed</option>
              <option value="Cancelled" ${t.status === 'Cancelled' ? 'selected' : ''}>Cancelled</option>
            </select>
          </td>
          <td class="fw-semibold">${escapeHtml(t.name)}</td>
          <td>
            <div><a href="tel:${escapeHtml(t.phone)}" class="text-decoration-none"><i class="bi bi-telephone me-1"></i>${escapeHtml(t.phone)}</a></div>
            <small class="text-muted">${escapeHtml(t.email)}</small>
          </td>
          <td>
            <span class="badge bg-danger"><i class="bi bi-calendar-event me-1"></i>${escapeHtml(t.date)}</span>
            <span class="badge bg-secondary ms-1"><i class="bi bi-clock me-1"></i>${escapeHtml(t.time)}</span>
          </td>
          <td style="max-width:260px;"><div class="small text-muted">${escapeHtml(t.message || 'No additional notes')}</div></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-danger" onclick="deleteTour('${escapeHtml(t.id)}')" title="Delete Tour Booking">
              <i class="bi bi-trash"></i>
            </button>
          </td>
        </tr>
      `).join('');
    }
  }

  document.getElementById('inquirySearchInput').addEventListener('input', renderInquiriesAndTours);
  document.getElementById('inquiryStatusFilter').addEventListener('change', renderInquiriesAndTours);
  document.getElementById('tourStatusFilter').addEventListener('change', renderInquiriesAndTours);

  window.updateInquiryStatus = function(id, status) {
    const item = state.inquiries.find(i => i.id === id);
    if (item) {
      item.status = status;
      postAdminAction({ action: 'update_inquiry_status', id, status });
      renderAll();
      showToast(`Inquiry marked as ${status}.`);
    }
  };

  window.deleteInquiry = function(id) {
    if (!confirm('Delete this inquiry permanently?')) return;
    state.inquiries = state.inquiries.filter(i => i.id !== id);
    postAdminAction({ action: 'delete_inquiry', id });
    renderAll();
    showToast('Inquiry deleted.', 'danger');
  };

  window.updateTourStatus = function(id, status) {
    const item = state.tours.find(t => t.id === id);
    if (item) {
      item.status = status;
      postAdminAction({ action: 'update_tour_status', id, status });
      renderAll();
      showToast(`Tour booking status updated to ${status}.`);
    }
  };

  window.deleteTour = function(id) {
    if (!confirm('Delete this campus tour booking?')) return;
    state.tours = state.tours.filter(t => t.id !== id);
    postAdminAction({ action: 'delete_tour', id });
    renderAll();
    showToast('Tour booking deleted.', 'danger');
  };

  // ==================== 3. GALLERY MANAGEMENT ====================
  function resolveGalleryImgSrc(src) {
    if (!src) return '../assets/img/education/cover.jpg';
    if (src.startsWith('data:') || src.startsWith('http://') || src.startsWith('https://') || src.startsWith('/')) {
      return src;
    }
    return '../' + src.replace(/^\.\//, '');
  }

  function renderGalleryManager() {
    const pillsContainer = document.getElementById('galleryAlbumPills');
    const albumSelect = document.getElementById('photoAlbumSelect');

    pillsContainer.innerHTML = state.gallery.map(album => `
      <button type="button" class="album-pill ${album.id === state.selectedAlbumId ? 'active' : ''}" onclick="selectGalleryAlbum('${escapeHtml(album.id)}')">
        <i class="bi bi-folder2-open"></i> ${escapeHtml(album.title)}
        <span class="badge bg-danger rounded-pill">${(album.images || []).length}</span>
      </button>
    `).join('');

    albumSelect.innerHTML = state.gallery.map(album => `
      <option value="${escapeHtml(album.id)}" ${album.id === state.selectedAlbumId ? 'selected' : ''}>${escapeHtml(album.title)}</option>
    `).join('');

    const activeAlbum = state.gallery.find(a => a.id === state.selectedAlbumId) || state.gallery[0];
    const grid = document.getElementById('galleryPhotosGrid');

    if (!activeAlbum) {
      grid.innerHTML = `<div class="col-12 text-center text-muted py-4">No albums available. Click "New Album" to create one.</div>`;
      return;
    }

    document.getElementById('activeAlbumTitle').textContent = activeAlbum.title;
    document.getElementById('activeAlbumDesc').textContent = activeAlbum.desc;

    const images = activeAlbum.images || [];
    if (images.length === 0) {
      grid.innerHTML = `<div class="col-12 text-center text-muted py-5 border rounded bg-light">No photos in this album yet. Click "Upload / Add New Photo" above.</div>`;
    } else {
      grid.innerHTML = images.map((img, idx) => {
        const isCover = activeAlbum.cover === img.src;
        return `
          <div class="col-sm-6 col-md-4 col-xl-3">
            <div class="gallery-photo-card">
              <div class="position-relative">
                <img src="${escapeHtml(resolveGalleryImgSrc(img.src))}" alt="${escapeHtml(img.title)}">
                ${isCover ? `<span class="badge bg-danger position-absolute top-0 start-0 m-2">Album Cover</span>` : ''}
              </div>
              <div class="photo-body">
                <h6 class="fw-bold mb-1 text-dark">${escapeHtml(img.title)}</h6>
                <p class="small text-muted mb-2 flex-grow-1">${escapeHtml(img.desc)}</p>
                <div class="d-flex justify-content-between align-items-center small text-secondary border-top pt-2 mb-2">
                  <span><i class="bi bi-heart-fill text-danger me-1"></i>${img.likes || 0} Likes</span>
                  <span><i class="bi bi-chat-dots-fill text-primary me-1"></i>${(img.comments || []).length} Comments</span>
                </div>
                <div class="d-flex gap-1">
                  <button type="button" class="btn btn-sm btn-outline-dark flex-grow-1" onclick="openEditPhotoModal(${idx})">
                    <i class="bi bi-pencil"></i> Edit
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setAlbumCover(${idx})" title="Set as Album Cover">
                    <i class="bi bi-star"></i>
                  </button>
                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteGalleryPhoto(${idx})" title="Delete Photo">
                    <i class="bi bi-trash"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>`;
      }).join('');
    }
  }

  window.selectGalleryAlbum = function(albumId) {
    state.selectedAlbumId = albumId;
    renderGalleryManager();
  };

  // Upload / Add Photo Form
  document.getElementById('addPhotoForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('savePhotoBtn');
    const albumId = document.getElementById('photoAlbumSelect').value;
    const title = document.getElementById('photoTitleInput').value.trim();
    const desc = document.getElementById('photoDescInput').value.trim();
    const fileInput = document.getElementById('photoFileInput');
    let imageUrl = document.getElementById('photoUrlInput').value.trim();

    if (!fileInput.files.length && !imageUrl) {
      alert('Please either select an image file to upload or enter an image path.');
      return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Uploading...';

    try {
      const fd = new FormData(this);
      fd.append('action', 'upload_gallery_photo');
      const res = await fetch('api.php', {
        method: 'POST',
        headers: { 'X-CSRF-Token': document.querySelector('meta[name=\"csrf-token\"]')?.content || '' },
        body: fd
      });
      const data = await res.json();
      if (data && data.success && data.uploaded_src) {
        imageUrl = data.uploaded_src;
      } else {
        throw new Error(data?.message || 'Upload was not saved on the server.');
      }

      const album = state.gallery.find(a => a.id === albumId);
      if (album) {
        album.images = album.images || [];
        album.images.unshift({
          id: 'img_' + Date.now(),
          src: imageUrl,
          title,
          desc,
          likes: 0,
          dislikes: 0,
          comments: []
        });
        state.selectedAlbumId = albumId;
        await postAdminAction({ action: 'save_gallery', gallery: state.gallery });
        renderAll();
        showToast('New photo added to gallery album!');
      }

      this.reset();
      bootstrap.Modal.getInstance(document.getElementById('addPhotoModal')).hide();
    } catch (err) {
      alert('Could not add photo: ' + (err.message || 'Unknown error'));
    } finally {
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Add Photo to Gallery';
    }
  });

  window.openEditPhotoModal = function(idx) {
    const album = state.gallery.find(a => a.id === state.selectedAlbumId);
    if (!album || !album.images[idx]) return;
    const img = album.images[idx];
    document.getElementById('editPhotoIndex').value = idx;
    document.getElementById('editPhotoTitle').value = img.title || '';
    document.getElementById('editPhotoDesc').value = img.desc || '';
    renderEditPhotoComments(img);
    new bootstrap.Modal(document.getElementById('editPhotoModal')).show();
  };

  function renderEditPhotoComments(img) {
    const comments = img.comments || [];
    document.getElementById('editPhotoCommentCount').textContent = comments.length;
    const listEl = document.getElementById('editPhotoCommentsList');
    if (comments.length === 0) {
      listEl.innerHTML = `<div class="small text-muted">No comments on this photo.</div>`;
    } else {
      listEl.innerHTML = comments.map((c, cIdx) => `
        <div class="d-flex justify-content-between align-items-center border-bottom py-1 small">
          <span>${escapeHtml(c)}</span>
          <button type="button" class="btn btn-sm text-danger py-0 px-1" onclick="deletePhotoComment(${cIdx})" title="Remove Comment">
            <i class="bi bi-x-circle-fill"></i>
          </button>
        </div>
      `).join('');
    }
  }

  window.deletePhotoComment = function(cIdx) {
    const idx = parseInt(document.getElementById('editPhotoIndex').value, 10);
    const album = state.gallery.find(a => a.id === state.selectedAlbumId);
    if (!album || !album.images[idx]) return;
    album.images[idx].comments.splice(cIdx, 1);
    renderEditPhotoComments(album.images[idx]);
    postAdminAction({ action: 'save_gallery', gallery: state.gallery });
    renderAll();
  };

  document.getElementById('editPhotoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const idx = parseInt(document.getElementById('editPhotoIndex').value, 10);
    const album = state.gallery.find(a => a.id === state.selectedAlbumId);
    if (!album || !album.images[idx]) return;
    album.images[idx].title = document.getElementById('editPhotoTitle').value.trim();
    album.images[idx].desc = document.getElementById('editPhotoDesc').value.trim();
    postAdminAction({ action: 'save_gallery', gallery: state.gallery });
    renderAll();
    bootstrap.Modal.getInstance(document.getElementById('editPhotoModal')).hide();
    showToast('Photo details updated.');
  });

  window.setAlbumCover = function(idx) {
    const album = state.gallery.find(a => a.id === state.selectedAlbumId);
    if (!album || !album.images[idx]) return;
    album.cover = album.images[idx].src;
    postAdminAction({ action: 'save_gallery', gallery: state.gallery });
    renderAll();
    showToast('Album cover photo updated.');
  };

  window.deleteGalleryPhoto = function(idx) {
    if (!confirm('Remove this photo from the album?')) return;
    const album = state.gallery.find(a => a.id === state.selectedAlbumId);
    if (!album || !album.images[idx]) return;
    album.images.splice(idx, 1);
    postAdminAction({ action: 'save_gallery', gallery: state.gallery });
    renderAll();
    showToast('Photo removed from gallery.', 'danger');
  };

  // Edit / Create Album Modal
  document.getElementById('editAlbumMetaBtn').addEventListener('click', function() {
    const album = state.gallery.find(a => a.id === state.selectedAlbumId);
    if (!album) return;
    document.getElementById('editAlbumModeId').value = album.id;
    document.getElementById('albumModalHeaderTitle').innerHTML = '<i class="bi bi-pencil-square text-danger me-2"></i>Edit Album Information';
    document.getElementById('albumTitleInput').value = album.title || '';
    document.getElementById('albumDescInput').value = album.desc || '';
    document.getElementById('albumCoverInput').value = album.cover || '';
    new bootstrap.Modal(document.getElementById('addAlbumModal')).show();
  });

  document.querySelector('[data-bs-target="#addAlbumModal"]').addEventListener('click', function() {
    document.getElementById('editAlbumModeId').value = '';
    document.getElementById('albumModalHeaderTitle').innerHTML = '<i class="bi bi-folder-plus text-danger me-2"></i>Create New Photo Album';
    document.getElementById('albumModalForm').reset();
    document.getElementById('albumCoverInput').value = 'assets/img/education/cover.jpg';
  });

  document.getElementById('albumModalForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const editId = document.getElementById('editAlbumModeId').value;
    const title = document.getElementById('albumTitleInput').value.trim();
    const desc = document.getElementById('albumDescInput').value.trim();
    const cover = document.getElementById('albumCoverInput').value.trim() || 'assets/img/education/cover.jpg';

    if (editId) {
      const album = state.gallery.find(a => a.id === editId);
      if (album) {
        album.title = title;
        album.desc = desc;
        album.cover = cover;
      }
      showToast('Album details updated.');
    } else {
      const newId = title.toLowerCase().replace(/[^a-z0-9]+/g, '-') + '-' + Math.floor(100 + Math.random() * 900);
      state.gallery.push({
        id: newId,
        title,
        desc,
        cover,
        images: []
      });
      state.selectedAlbumId = newId;
      showToast('New photo album created.');
    }
    postAdminAction({ action: 'save_gallery', gallery: state.gallery });
    renderAll();
    bootstrap.Modal.getInstance(document.getElementById('addAlbumModal')).hide();
  });

  // ==================== 4. ADMISSIONS MANAGEMENT ====================
  function renderAdmissionsTable() {
    const q = (document.getElementById('admissionSearchInput').value || '').toLowerCase().trim();
    const secFilter = document.getElementById('admissionSectionFilter').value;
    const stFilter = document.getElementById('admissionStatusFilter').value;

    const filtered = state.admissions.filter(adm => {
      const app = adm.applicant || {};
      const st = adm.status || 'Pending Review';
      if (stFilter !== 'ALL' && st !== stFilter) return false;
      if (secFilter !== 'ALL' && (app.boarding_status || '') !== secFilter) return false;
      if (q) {
        const hay = `${adm.reference || ''} ${app.student_first_name || ''} ${app.student_last_name || ''} ${app.guardian1_fullname || ''} ${app.guardian1_phone_primary || ''} ${app.student_grade || ''}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });

    const tbody = document.getElementById('admissionsTableBody');
    if (filtered.length === 0) {
      tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted py-4">No admission applications match your current filter.</td></tr>`;
    } else {
      tbody.innerHTML = filtered.map(adm => {
        const app = adm.applicant || {};
        const pupilName = `${app.student_first_name || ''} ${app.student_middle_name || ''} ${app.student_last_name || ''}`.replace(/\s+/g, ' ').trim();
        const sectionBadge = (app.boarding_status || '').includes('Boarding')
          ? `<span class="badge bg-danger ms-1">Boarding</span>`
          : `<span class="badge bg-secondary ms-1">Day</span>`;

        return `
          <tr>
            <td><code class="fw-bold text-danger">${escapeHtml(adm.reference)}</code></td>
            <td>
              <div class="fw-bold text-dark">${escapeHtml(pupilName)}</div>
              <small class="text-muted">${escapeHtml(app.student_gender || '')} • DOB: ${escapeHtml(app.student_dob || 'N/A')}</small>
            </td>
            <td>
              <span class="fw-semibold">${escapeHtml(app.student_grade || 'N/A')}</span>
              ${sectionBadge}
              <div class="small text-muted">${escapeHtml(app.entry_term || 'Term I')}</div>
            </td>
            <td>
              <div class="fw-medium">${escapeHtml(app.guardian1_fullname || 'N/A')} (${escapeHtml(app.guardian1_relationship || 'Guardian')})</div>
              <small class="text-muted"><i class="bi bi-telephone me-1"></i>${escapeHtml(app.guardian1_phone_primary || '')}</small>
            </td>
            <td>${formatDate(adm.submitted_at)}</td>
            <td>${statusBadgeHtml(adm.status || 'Pending Review')}</td>
            <td class="text-end text-nowrap">
              <button class="btn btn-sm btn-navy me-1" onclick="openAdmissionDossier('${escapeHtml(adm.reference)}')">
                <i class="bi bi-eye me-1"></i> Full Dossier
              </button>
              <button class="btn btn-sm btn-outline-danger" onclick="deleteAdmission('${escapeHtml(adm.reference)}')" title="Delete Application">
                <i class="bi bi-trash"></i>
              </button>
            </td>
          </tr>`;
      }).join('');
    }
  }

  document.getElementById('admissionSearchInput').addEventListener('input', renderAdmissionsTable);
  document.getElementById('admissionSectionFilter').addEventListener('change', renderAdmissionsTable);
  document.getElementById('admissionStatusFilter').addEventListener('change', renderAdmissionsTable);

  window.openAdmissionDossier = function(reference) {
    const adm = state.admissions.find(a => a.reference === reference);
    if (!adm) return;
    state.activeAdmissionRef = reference;
    const app = adm.applicant || {};
    const docs = adm.documents || {};

    document.getElementById('dossierRefSubtitle').textContent =
      `Reference: ${adm.reference} • Submitted: ${formatDate(adm.submitted_at)}`;
    document.getElementById('dossierStatusSelect').value = adm.status || 'Pending Review';
    document.getElementById('dossierAdminNotes').value = adm.admin_notes || '';

    const item = (label, val) => `
      <div class="dossier-item">
        <small>${escapeHtml(label)}</small>
        <strong>${escapeHtml(val || '—')}</strong>
      </div>`;

    let docsHtml = '';
    const docKeys = Object.keys(docs);
    if (docKeys.length === 0) {
      docsHtml = `<div class="small text-muted">Physical copies to be presented at the Admissions Office during interview.</div>`;
    } else {
      docsHtml = `<div class="d-flex flex-wrap gap-2">` + docKeys.map(k => {
        const val = docs[k];
        const paths = Array.isArray(val) ? val : [val];
        return paths.map(p => `<a href="download.php?file=${encodeURIComponent(String(p).split('/').pop())}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-danger"><i class="bi bi-paperclip me-1"></i>${escapeHtml(k.replace(/_/g, ' '))}</a>`).join('');
      }).join('') + `</div>`;
    }

    document.getElementById('dossierModalBody').innerHTML = `
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 bg-light p-3 rounded border mb-2">
        <div>
          <h4 class="fw-bold mb-1" style="color:var(--sf-navy-dark);">${escapeHtml(app.student_first_name || '')} ${escapeHtml(app.student_middle_name || '')} ${escapeHtml(app.student_last_name || '')}</h4>
          <span class="badge bg-danger me-1">${escapeHtml(app.student_grade || 'N/A')}</span>
          <span class="badge bg-dark me-1">${escapeHtml(app.boarding_status || 'Day Scholar')}</span>
          <span class="badge bg-secondary">${escapeHtml(app.entry_term || 'Term I')}</span>
        </div>
        <div>${statusBadgeHtml(adm.status || 'Pending Review')}</div>
      </div>

      <div class="dossier-section-title">1. Pupil &amp; Enrollment Particulars</div>
      <div class="dossier-grid">
        ${item('Date of Birth', app.student_dob)}
        ${item('Gender', app.student_gender)}
        ${item('Nationality', app.student_nationality)}
        ${item('Religion', app.student_religion)}
        ${item('Learner ID (LIN)', app.student_lin)}
        ${item('School Transport', app.transport_needed)}
        ${item('Home Address', app.student_address)}
        ${item('Previous School', app.previous_school_name)}
        ${item('Previous Class', app.previous_class_grade)}
        ${item('Reason for Transfer', app.reason_for_transfer)}
      </div>

      <div class="dossier-section-title">2. Parent / Legal Guardian Particulars</div>
      <div class="dossier-grid">
        ${item('Guardian 1 Name', app.guardian1_fullname)}
        ${item('Relationship', app.guardian1_relationship)}
        ${item('Guardian 1 NIN / ID', app.guardian1_nin)}
        ${item('Primary Phone', app.guardian1_phone_primary)}
        ${item('Alt Phone', app.guardian1_phone_alt)}
        ${item('Email Address', app.guardian1_email)}
        ${item('Occupation', app.guardian1_occupation)}
        ${item('Guardian 2 Name', app.guardian2_fullname)}
        ${item('Guardian 2 Relationship', app.guardian2_relationship)}
        ${item('Guardian 2 Phone', app.guardian2_phone_primary)}
      </div>

      <div class="dossier-section-title">3. Emergency Contact &amp; Medical Profile</div>
      <div class="dossier-grid">
        ${item('Emergency Contact', app.emergency_fullname)}
        ${item('Relationship', app.emergency_relationship)}
        ${item('Emergency Phone', app.emergency_phone_primary)}
        ${item('Emergency Address', app.emergency_address)}
        ${item('Immunization Status', app.immunization_status)}
        ${item('Blood Group', app.blood_group)}
        ${item('Special Diet', app.dietary_needs)}
        ${item('Known Allergies', app.allergies)}
        ${item('Chronic Conditions', app.chronic_conditions)}
        ${item('Regular Medications', app.current_medications)}
      </div>

      <div class="dossier-section-title">4. Learning Support, Interests &amp; Declarations</div>
      <div class="dossier-grid">
        ${item('Special Needs (SEN)', (app.special_needs || 'No') + (app.special_needs_details ? ' - ' + app.special_needs_details : ''))}
        ${item('Home Languages', app.preferred_language)}
        ${item('Co-Curricular Interests', app.pupil_interests)}
        ${item('Siblings at St. Francis', (app.siblings_enrolled || 'No') + (app.siblings_details ? ' (' + app.siblings_details + ')' : ''))}
        ${item('Signed By', app.parent_signature)}
        ${item('Signature Date', app.signature_date)}
      </div>

      <div class="dossier-section-title">5. Uploaded Supporting Documents</div>
      <div class="p-2">${docsHtml}</div>
    `;

    new bootstrap.Modal(document.getElementById('viewAdmissionModal')).show();
  };

  document.getElementById('saveDossierDecisionBtn').addEventListener('click', function() {
    if (!state.activeAdmissionRef) return;
    const adm = state.admissions.find(a => a.reference === state.activeAdmissionRef);
    if (!adm) return;
    adm.status = document.getElementById('dossierStatusSelect').value;
    adm.admin_notes = document.getElementById('dossierAdminNotes').value.trim();
    postAdminAction({
      action: 'update_admission',
      reference: adm.reference,
      status: adm.status,
      admin_notes: adm.admin_notes
    });
    renderAll();
    showToast(`Application ${adm.reference} updated to "${adm.status}".`);
  });

  document.getElementById('printDossierBtn').addEventListener('click', function() {
    window.print();
  });

  window.deleteAdmission = function(reference) {
    if (!confirm(`Delete admission application ${reference} permanently?`)) return;
    state.admissions = state.admissions.filter(a => a.reference !== reference);
    postAdminAction({ action: 'delete_admission', reference });
    renderAll();
    showToast(`Application ${reference} deleted.`, 'danger');
  };

  document.getElementById('exportAdmissionsCsvBtn').addEventListener('click', function() {
    const rows = [['Reference', 'First Name', 'Last Name', 'Gender', 'DOB', 'Class', 'Section', 'Guardian Name', 'Guardian Phone', 'Guardian Email', 'Status', 'Submitted At']];
    state.admissions.forEach(adm => {
      const a = adm.applicant || {};
      rows.push([
        adm.reference || '',
        a.student_first_name || '',
        a.student_last_name || '',
        a.student_gender || '',
        a.student_dob || '',
        a.student_grade || '',
        a.boarding_status || '',
        a.guardian1_fullname || '',
        a.guardian1_phone_primary || '',
        a.guardian1_email || '',
        adm.status || 'Pending Review',
        adm.submitted_at || ''
      ]);
    });
    downloadCsv('St_Francis_Admissions_Applications.csv', rows);
  });

  function downloadCsv(filename, rows) {
    const csvContent = rows.map(r => r.map(field => `"${String(field).replace(/"/g, '""')}"`).join(',')).join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
  }

  // Initial load
  loadAllData(false);
</script>
</body>
</html>

