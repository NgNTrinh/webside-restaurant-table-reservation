<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quản lý | Đặt Bàn Nhà Hàng</title>

  <!-- Google Font: Inter -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="//cdn.datatables.net/2.3.0/css/dataTables.dataTables.min.css">
  
  <style>
    :root {
      --primary-color: #2563eb;
      --primary-hover: #1d4ed8;
      --white: #ffffff;
      --light-bg: #f8fafc;
      --border-color: #e2e8f0;
      --text-primary: #1e293b;
      --text-secondary: #64748b;
      --success: #10b981;
      --danger: #ef4444;
      --warning: #f59e0b;
      --info: #3b82f6;
      --border-radius: 12px;
      --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
      --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
      --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    * {
      font-family: 'Inter', sans-serif;
    }

    body {
      background-color: var(--light-bg);
      color: var(--text-primary);
    }

    /* Modern Sidebar */
    /* Sidebar fixed left, 240px */
    .main-sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 240px;
      height: 100vh;
      background: linear-gradient(180deg, #0f172a, #0b1220); /* dark navy */
      color: #cbd5e1;
      box-shadow: var(--shadow-md);
      border-right: 1px solid rgba(255,255,255,0.04);
      z-index: 1040;
      overflow-y: auto;
      padding-bottom: 4rem;
    }

    .brand-link {
      display:flex; align-items:center; gap:0.5rem;
      padding: 1rem 1rem;
      border-bottom: none;
      color: #fff;
    }

    .brand-text {
      color: #fff !important;
      font-weight: 700;
      font-size: 1rem;
    }

    /* Sidebar heading colors: ensure good contrast on dark background */
    .main-sidebar .text-muted,
    .main-sidebar h6.text-muted {
      color: rgba(255,255,255,0.85) !important;
    }

    .main-sidebar h6 {
      color: #ffffff !important;
      font-weight: 600;
      letter-spacing: 0.02em;
    }

    .user-panel {
      padding: 0.75rem 1rem;
      display:flex; align-items:center; gap:0.75rem;
    }

    .user-panel .image img {
      width:40px; height:40px; border-radius:8px; object-fit:cover;
      border:2px solid rgba(255,255,255,0.06);
    }

    .user-panel .info a {
      color: #cbd5e1;
      font-weight:600;
      font-size:0.95rem;
      text-decoration:none;
    }

    .nav-sidebar .nav-item .nav-link {
      color: #cbd5e1;
      border-radius: 8px;
      margin: 0.15rem 0.5rem;
      padding: 0.5rem 0.9rem;
      transition: all 0.15s;
      display:flex; align-items:center; gap:0.75rem;
      font-weight:500;
    }

    .nav-sidebar .nav-item .nav-link:hover {
      background: rgba(255,255,255,0.03);
      color: #fff;
      transform: translateX(3px);
    }

    .nav-sidebar .nav-item .nav-link.active {
      background: linear-gradient(90deg, rgba(255,255,255,0.06), rgba(255,255,255,0.03));
      color: #fff;
    }

    .nav-sidebar .nav-treeview .nav-link {
      padding-left: 2.5rem;
      font-size: 0.9rem;
    }

    /* Modern Navbar */
    /* Navbar fixed to top, to the right of sidebar */
    .main-header {
      position: fixed;
      top: 0;
      left: 240px;
      right: 0;
      height: 56px;
      background: var(--white) !important;
      box-shadow: var(--shadow-sm);
      border-bottom: 1px solid var(--border-color);
      z-index: 1030;
      display:flex; align-items:center;
    }

    .navbar-nav .nav-link {
      color: var(--text-secondary);
      transition: color 0.2s;
    }

    .navbar-nav .nav-link:hover {
      color: var(--primary-color);
    }

    /* Content Wrapper */
    /* main content sits to the right of the fixed sidebar and below navbar */
    .content-wrapper {
      margin-left: 240px;
      padding: 1.5rem 2rem 3rem 2rem;
      padding-top: 80px; /* account for fixed navbar */
      background-color: var(--light-bg);
      min-height: calc(100vh - 80px);
    }

    /* Modern Cards */
    .card {
      border: none;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow);
      margin-bottom: 1.5rem;
    }

    .card-header {
      background: var(--white);
      border-bottom: 1px solid var(--border-color);
      padding: 1.5rem;
      border-radius: var(--border-radius) var(--border-radius) 0 0;
    }

    .card-title {
      color: var(--text-primary);
      font-weight: 600;
      font-size: 1.25rem;
      margin: 0;
    }

    .card-body {
      padding: 1.5rem;
    }

    .card-footer {
      background: var(--white);
      border-top: 1px solid var(--border-color);
      padding: 1.5rem;
      border-radius: 0 0 var(--border-radius) var(--border-radius);
    }

    /* Modern Buttons */
    .btn {
      border-radius: 8px;
      font-weight: 500;
      padding: 0.5rem 1.25rem;
      transition: all 0.2s;
      border: none;
    }

    .btn-primary {
      background-color: var(--primary-color);
      color: var(--white);
    }

    .btn-primary:hover {
      background-color: var(--primary-hover);
      transform: translateY(-1px);
      box-shadow: var(--shadow-md);
    }

    .btn-sm {
      padding: 0.375rem 0.875rem;
      font-size: 0.875rem;
    }

    .btn-warning {
      background-color: var(--warning);
      color: var(--white);
    }

    .btn-danger {
      background-color: var(--danger);
      color: var(--white);
    }

    .btn-info {
      background-color: var(--info);
      color: var(--white);
    }

    .btn-secondary {
      background-color: var(--text-secondary);
      color: var(--white);
    }

    /* Modern Forms */
    .form-control, .form-select {
      border: 1px solid var(--border-color);
      border-radius: 8px;
      padding: 0.625rem 0.875rem;
      transition: all 0.2s;
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-label {
      font-weight: 500;
      color: var(--text-primary);
      margin-bottom: 0.5rem;
    }

    .richtext-wrapper {
      border: 1px solid var(--border-color);
      border-radius: 12px;
      padding: 0.75rem;
      background-color: var(--white);
    }

    .richtext-toolbar .btn {
      border: 1px solid var(--border-color);
      color: var(--text-secondary);
    }

    .richtext-toolbar .btn.active,
    .richtext-toolbar .btn:focus,
    .richtext-toolbar .btn:hover {
      background-color: var(--light-bg);
      color: var(--primary-color);
      box-shadow: none;
    }

    .richtext-editor {
      min-height: 200px;
      border: 1px dashed var(--border-color);
      border-radius: 8px;
      padding: 0.75rem;
      overflow-y: auto;
      line-height: 1.6;
    }

    .richtext-editor:focus {
      outline: none;
      border-color: var(--primary-color);
      box-shadow: inset 0 0 0 2px rgba(37, 99, 235, 0.1);
    }

    .richtext-editor:empty::before {
      content: attr(data-placeholder);
      color: var(--text-secondary);
      font-style: italic;
    }

    /* Modern Tables */
    .table {
      background: var(--white);
      border-radius: var(--border-radius);
      overflow: hidden;
    }

    .table thead th {
      background-color: var(--light-bg);
      color: var(--text-primary);
      font-weight: 600;
      border-bottom: 2px solid var(--border-color);
      padding: 1rem;
    }

    .table tbody td {
      padding: 1rem;
      border-bottom: 1px solid var(--border-color);
    }

    .table tbody tr:hover {
      background-color: var(--light-bg);
    }

    /* Modern Alerts */
    .alert {
      border: none;
      border-radius: var(--border-radius);
      padding: 1rem 1.25rem;
      margin-bottom: 1.5rem;
    }

    .alert-danger {
      background-color: #fee2e2;
      color: #991b1b;
    }

    .alert-success {
      background-color: #d1fae5;
      color: #065f46;
    }

    .alert-info {
      background-color: #dbeafe;
      color: #1e40af;
    }

    /* Modern Badges */
    .badge {
      padding: 0.375rem 0.75rem;
      border-radius: 6px;
      font-weight: 500;
      font-size: 0.75rem;
    }

    .badge-success, .bg-success {
      background-color: var(--success) !important;
    }

    .badge-danger, .bg-danger {
      background-color: var(--danger) !important;
    }

    .badge-warning, .bg-warning {
      background-color: var(--warning) !important;
    }

    /* Content Header */
    .content-header {
      background: var(--white);
      padding: 1.5rem 0;
      margin-bottom: 2rem;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow-sm);
    }

    .content-header h1 {
      color: var(--text-primary);
      font-weight: 600;
      font-size: 1.75rem;
    }

    .breadcrumb {
      background: transparent;
      padding: 0;
      margin: 0;
    }

    .breadcrumb-item a {
      color: var(--primary-color);
      text-decoration: none;
    }

    .breadcrumb-item.active {
      color: var(--text-secondary);
    }

    /* Custom File Input */
    .custom-file-label {
      border: 1px solid var(--border-color);
      border-radius: 8px;
      padding: 0.625rem 0.875rem;
    }

    .custom-file-input:focus ~ .custom-file-label {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    /* Form Check */
    .form-check-input {
      width: 1.25rem;
      height: 1.25rem;
      border-radius: 4px;
      border: 2px solid var(--border-color);
    }

    .form-check-input:checked {
      background-color: var(--primary-color);
      border-color: var(--primary-color);
    }

    /* Dropdown Menu */
    .dropdown-menu {
      border: none;
      box-shadow: var(--shadow-lg);
      border-radius: var(--border-radius);
      padding: 0.5rem 0;
      margin-top: 0.5rem;
    }

    .dropdown-item {
      padding: 0.625rem 1.25rem;
      color: var(--text-primary);
      transition: all 0.2s;
    }

    .dropdown-item:hover {
      background-color: var(--light-bg);
      color: var(--primary-color);
    }

    .dropdown-divider {
      margin: 0.5rem 0;
      border-top: 1px solid var(--border-color);
    }

    /* Responsive */
    @media (max-width: 768px) {
      .content-wrapper {
        padding: 1rem;
      }
    }
    /* Off-canvas behavior for small screens */
    @media (max-width: 991px) {
      .main-sidebar {
        transform: translateX(-100%);
        transition: transform 0.25s ease-in-out;
        z-index: 1060;
      }

      .main-sidebar.open {
        transform: translateX(0);
      }

      .content-wrapper {
        margin-left: 0;
        padding-top: 70px;
      }

      .sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.45);
        z-index: 1055;
      }
      .sidebar-overlay.show {
        display: block;
      }
    }
  </style>
</head>
<!--
`body` tag options:

  Apply one or more of the following classes to to the body tag
  to get the desired effect

  * sidebar-collapse
  * sidebar-mini
-->
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ route('trang_chu') }}" class="nav-link">
          <i class="fas fa-home me-1"></i>Trang chủ
        </a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ms-auto">
      <li class="nav-item dropdown">
        <a class="nav-link" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="fas fa-user-circle me-1"></i>
          <span>{{ Auth::user() ? Auth::user()->name : 'Khách' }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
          <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Thông tin tài khoản</a></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="dropdown-item">
                <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
              </button>
            </form>
          </li>
        </ul>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
    @include('layouts.include.sidebar')
    <div id="sidebarOverlay" class="sidebar-overlay" aria-hidden="true"></div>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    @yield('content')
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer" style="background: var(--white); border-top: 1px solid var(--border-color); padding: 1.5rem; margin-top: 2rem;">
    <div class="d-flex justify-content-between align-items-center">
      <strong style="color: var(--text-primary);">© {{ date('Y') }} Đặt Bàn Nhà Hàng. Tất cả quyền được bảo lưu.</strong>
      <div style="color: var(--text-secondary);">
        <i class="fas fa-heart text-danger"></i> Made with love
      </div>
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE -->
<script src="{{asset('backend/dist/js/adminlte.js')}}"></script>

<!-- OPTIONAL SCRIPTS -->
<script src="{{asset('backend/plugins/chart.js/Chart.min.js')}}"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="{{asset('backend/dist/js/pages/dashboard3.js')}}"></script>
<script src="//cdn.datatables.net/2.3.0/js/dataTables.min.js"></script>
<script>
  (function(){
    if (typeof window === 'undefined') {
      return;
    }

    function syncEditor(editor, textarea) {
      textarea.value = editor.innerHTML.trim();
    }

    var wrappers = document.querySelectorAll('[data-richtext-wrapper]');
    if (!wrappers.length) {
      return;
    }

    wrappers.forEach(function(wrapper){
      var editor = wrapper.querySelector('[data-richtext-editor]');
      var textarea = wrapper.querySelector('textarea[data-richtext="true"]');
      if (!editor || !textarea) {
        return;
      }

      if (!textarea.id) {
        textarea.id = 'richtext-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
      }

      editor.setAttribute('data-target', textarea.id);
      editor.innerHTML = textarea.value || '';

      var sync = function() {
        syncEditor(editor, textarea);
      };

      editor.addEventListener('input', sync);
      editor.addEventListener('blur', sync);

      wrapper.querySelectorAll('[data-richtext-cmd]').forEach(function(button){
        button.addEventListener('click', function(){
          var command = button.getAttribute('data-richtext-cmd');
          var value = button.getAttribute('data-richtext-value') || null;
          document.execCommand(command, false, value);
          editor.focus();
          sync();
        });
      });
    });

    document.addEventListener('submit', function (event) {
      if (!event.target || event.target.tagName !== 'FORM') {
        return;
      }
      document.querySelectorAll('[data-richtext-editor]').forEach(function(editor){
        var targetId = editor.getAttribute('data-target');
        if (!targetId) return;
        var textarea = document.getElementById(targetId);
        if (textarea) {
          textarea.value = editor.innerHTML.trim();
        }
      });
    }, true);
  })();
</script>
<script>
  $(document).ready(function() {
    if ($('#myTable').length) {
      $('#myTable').DataTable({
        language: {
          url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json'
        }
      });
    }
  });
</script>
<script>
  // Sidebar off-canvas toggle for small screens
  $(function(){
    $('[data-widget="pushmenu"]').on('click', function(e){
      e.preventDefault();
      $('.main-sidebar').toggleClass('open');
      $('#sidebarOverlay').toggleClass('show');
    });

    $('#sidebarOverlay').on('click', function(){
      $('.main-sidebar').removeClass('open');
      $(this).removeClass('show');
    });
  });
</script>
</body>
</html>
