<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Creative Edition</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #8b5cf6; --primary-hover: #7c3aed;
            --accent: #ec4899; --success: #10b981;
            --warning: #f59e0b; --danger: #ef4444;
            --bg-color: #120318; --card-bg: rgba(35, 15, 55, 0.85); 
            --text-main: #ffffff; --text-muted: #c4b5fd;
            --border-color: rgba(139, 92, 246, 0.3);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background: var(--bg-color); color: var(--text-main); line-height: 1.6; }

        /* SIDEBAR */
        .sidebar {
            position: fixed; top: 0; left: 0; height: 100vh; width: 250px;
            background: rgba(20, 8, 35, 0.9); backdrop-filter: blur(15px);
            border-right: 1px solid var(--border-color); display: flex; flex-direction: column;
            padding: 25px 15px; transition: width 0.3s ease, transform 0.3s ease; z-index: 1000;
        }
        .sidebar.hidden { width: 80px; }
        
        .toggle-btn { 
            position: absolute; top: 25px; right: -16px; 
            background: rgba(20, 8, 35, 0.9); border: 1px solid var(--border-color); 
            color: var(--text-main); width: 32px; height: 32px; border-radius: 50%; 
            cursor: pointer; display: flex; align-items: center; justify-content: center; 
            transition: all 0.3s ease; z-index: 1001; box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
        }
        .toggle-btn:hover { background: var(--primary); border-color: var(--primary); color: white; }
        /* Push the arrow further out to the right when hidden to create a gap */
        .sidebar.hidden .toggle-btn { transform: rotate(180deg); right: -24px; }

        .sidebar-header { 
            display: flex; 
            align-items: center; 
            justify-content: center;       /* Centered the logo */
            margin-bottom: 40px; 
            padding: 0 25px 0 10px;        /* Slight offset to account for the toggle button on the right */
            height: 32px; 
            transition: justify-content 0.3s ease; 
        }
        .sidebar.hidden .sidebar-header { justify-content: center; padding: 0; margin-bottom: 30px; } 
        
        .brand-logo { 
            font-weight: 800; font-size: 22px; text-decoration: none; 
            background: linear-gradient(90deg, var(--primary), var(--accent)); 
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; 
            white-space: nowrap; display: flex; align-items: center; gap: 8px; overflow: hidden;
        }
        .logo-icon { font-size: 24px; flex-shrink: 0; }
        .logo-text { transition: opacity 0.2s ease, width 0.2s ease; }
        .sidebar.hidden .logo-text { opacity: 0; width: 0; display: none; }
        
        /* Shared Nav Link Styling */
        .nav-links, .sidebar-bottom { display: flex; flex-direction: column; gap: 15px; }
        .nav-links { flex-grow: 1; }
        .sidebar-bottom {
            margin-top: auto; padding-top: 15px; border-top: 1px solid var(--border-color);
        }
        .nav-links a, .sidebar-bottom a {
            color: var(--text-muted); text-decoration: none; font-weight: 600; padding: 12px 15px;
            border-radius: 10px; display: flex; align-items: center; gap: 15px; transition: all 0.3s ease;
            white-space: nowrap; overflow: hidden; cursor: pointer;
        }
        .nav-links a:hover, .sidebar-bottom a:hover { background: rgba(139, 92, 246, 0.1); color: var(--text-main); }
        .nav-links a.active, .sidebar-bottom a.active { background: linear-gradient(90deg, var(--primary), var(--accent)); color: white; box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4); }
        .sidebar-bottom a.exit-btn:hover { background: rgba(239, 68, 68, 0.15); color: var(--danger); }
        
        .nav-links a .icon, .sidebar-bottom a .icon { font-size: 20px; flex-shrink: 0; }
        .nav-links a .text, .sidebar-bottom a .text { transition: opacity 0.2s ease; }

        /* ================== HIDDEN SIDEBAR TILES LOOK ================== */
        .sidebar.hidden .nav-links,
        .sidebar.hidden .sidebar-bottom {
            align-items: center;
            gap: 20px; 
        }
        .sidebar.hidden .nav-links a,
        .sidebar.hidden .sidebar-bottom a {
            width: 48px;
            height: 48px;
            padding: 0;
            margin: 0 auto;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05); 
            border: 1px solid var(--border-color);
            justify-content: center;
            align-items: center;
            gap: 0;
        }
        .sidebar.hidden .brand-logo {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            justify-content: center;
            align-items: center;
            gap: 0;
            -webkit-text-fill-color: var(--primary); 
        }
        .sidebar.hidden .nav-links a.active,
        .sidebar.hidden .sidebar-bottom a.active {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-color: transparent;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
        }
        .sidebar.hidden .nav-links a .text,
        .sidebar.hidden .sidebar-bottom a .text { 
            opacity: 0; 
            display: none; 
            width: 0; 
            margin: 0; 
        }
        /* =============================================================== */

        /* MAIN CONTENT WITH QA BACKGROUND */
        .main-content {
            margin-left: 250px; padding: 30px; transition: margin-left 0.3s ease; min-height: 100vh;
            background: 
                linear-gradient(135deg, rgba(15, 17, 21, 0.92) 0%, rgba(88, 28, 135, 0.85) 50%, rgba(15, 17, 21, 0.95) 100%),
                url('https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?q=80&w=2940&auto=format&fit=crop') center/cover no-repeat fixed;
            border-top-left-radius: 24px;
            border-left: 1px solid rgba(139, 92, 246, 0.15);
            border-top: 1px solid rgba(139, 92, 246, 0.15);
            box-shadow: -10px 0 30px rgba(0, 0, 0, 0.3);
        }
        .main-content.expanded { margin-left: 80px; }

        .container { 
            max-width: 1100px; margin: 0 auto; position: relative; z-index: 1; 
            animation: contentFadeIn 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        @keyframes contentFadeIn {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        
        .card { 
            background: var(--card-bg); backdrop-filter: blur(10px);
            padding: 24px; border-radius: 16px; border: 1px solid var(--border-color); 
            margin-bottom: 24px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }
        h1, h2, h3 { color: var(--text-main); margin-bottom: 16px; } 
        h1 { font-size: 28px; letter-spacing: -1px; } h2 { font-size: 22px; }
        p { color: var(--text-muted); margin-bottom: 16px; }

        .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .charts-row { display: grid; grid-template-columns: 1fr 2fr; gap: 24px; margin-bottom: 30px; }
        .stat-card { padding: 20px; border-radius: 16px; background: var(--card-bg); border: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; transition: transform 0.2s, border-color 0.2s; backdrop-filter: blur(10px); }
        .stat-card:hover { transform: translateY(-3px); border-color: var(--accent); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .stat-info h3 { font-size: 14px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
        .stat-info .number { font-size: 28px; font-weight: 700; color: var(--text-main); }
        .bg-total { background: rgba(139, 92, 246, 0.2); color: var(--primary); } 
        .bg-done { background: rgba(16, 185, 129, 0.2); color: var(--success); }
        .bg-pending { background: rgba(245, 158, 11, 0.2); color: var(--warning); } 
        .bg-blocked { background: rgba(239, 68, 68, 0.2); color: var(--danger); }

        .chart-container { position: relative; height: 240px; width: 100%; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .attention-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid var(--border-color); }
        .attention-item:last-child { border-bottom: none; }
        .attention-left { display: flex; align-items: center; gap: 12px; }
        .tag { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .tag-EPIC { background: rgba(139, 92, 246, 0.2); color: var(--primary); border: 1px solid var(--primary); } 
        .tag-BUG { background: rgba(239, 68, 68, 0.2); color: var(--danger); border: 1px solid var(--danger); } 
        .tag-Sanity { background: rgba(16, 185, 129, 0.2); color: var(--success); border: 1px solid var(--success); }
        .status-badge { padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .status-pending { background: rgba(245, 158, 11, 0.2); color: var(--warning); } 
        .status-blocked { background: rgba(239, 68, 68, 0.2); color: var(--danger); }

        .add-form { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
        .add-form input, .add-form select { padding: 12px 16px; background: rgba(15, 5, 25, 0.6); border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; transition: all 0.2s; color: var(--text-main); }
        .add-form input::placeholder { color: var(--text-muted); }
        .add-form input:focus, .add-form select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.2); }
        .add-form input[type="text"] { flex-grow: 1; min-width: 200px; }
        .btn { padding: 12px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 14px; transition: all 0.2s; text-decoration: none; display: inline-block;}
        .btn-primary { background: linear-gradient(90deg, var(--primary), var(--accent)); color: white; } 
        .btn-primary:hover { box-shadow: 0 0 20px rgba(139, 92, 246, 0.5); }
        .btn-delete { background: transparent; color: var(--text-muted); padding: 8px; font-size: 18px; border: none; cursor: pointer;} 
        .btn-delete:hover { color: var(--danger); background: rgba(239, 68, 68, 0.1); border-radius: 8px; }

        .task-date-header { color: var(--text-muted); font-size: 14px; font-weight: 700; margin-top: 24px; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 1px; }
        .task-item { display: flex; justify-content: space-between; align-items: center; padding: 16px; background: rgba(35, 15, 55, 0.85); backdrop-filter: blur(10px); border: 1px solid var(--border-color); border-radius: 10px; margin-bottom: 10px; transition: border-color 0.2s; }
        .task-item:hover { border-color: var(--accent); }
        .task-left { display: flex; align-items: center; gap: 12px; }
        .ticket-id { color: var(--text-muted); font-size: 13px; font-weight: 600; } 
        .task-name { font-weight: 500; color: var(--text-main); }
        .task-actions { display: flex; align-items: center; gap: 10px; }
        select.status-dropdown { padding: 8px 12px; border-radius: 6px; border: 1px solid var(--border-color); background: rgba(15, 5, 25, 0.8); color: var(--text-main); font-weight: 600; font-size: 13px; cursor: pointer; }
        .empty-state { text-align: center; padding: 40px; color: var(--text-muted); } 
        .empty-state-icon { font-size: 48px; margin-bottom: 10px; }
        .front-page-wrapper { margin-left: 0 !important; padding: 0 !important; background: none !important; border: none !important; box-shadow: none !important; }

        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            background: rgba(0, 0, 0, 0.7); backdrop-filter: blur(5px);
            z-index: 2000; display: none; align-items: center; justify-content: center;
            padding: 20px; padding-left: 250px; 
        }
        .main-content.expanded .modal-overlay { padding-left: 80px; }
        .modal-overlay.active { display: flex; }
        .modal-box {
            background: #1a072b; border: 1px solid var(--border-color);
            border-radius: 16px; width: 100%; max-width: 800px; max-height: 85vh;
            overflow-y: auto; padding: 25px; box-shadow: 0 0 30px rgba(139, 92, 246, 0.3);
            animation: modalPop 0.3s ease-out;
        }
        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .modal-header {
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid var(--border-color); margin-bottom: 20px; padding-bottom: 15px;
        }
        .modal-header h2 { margin: 0; font-size: 22px; color: var(--text-main); }

        .confirm-modal-box { max-width: 450px; text-align: center; }
        #exitConfirmModal { 
            z-index: 3000; 
            padding: 0 !important; 
        }
        .confirm-modal-box .modal-header { justify-content: center; border: none; margin-bottom: 10px; }
        .confirm-modal-box p { margin-bottom: 25px; color: var(--text-muted); font-size: 15px; line-height: 1.5; }
        .confirm-actions { display: flex; gap: 15px; justify-content: center; }
        .btn-action {
            padding: 10px 25px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s; border: 1px solid;
        }
        .btn-cancel { background: rgba(255, 255, 255, 0.1); color: var(--text-main); border-color: var(--border-color); }
        .btn-cancel:hover { background: rgba(255, 255, 255, 0.2); }
        .btn-confirm-exit { background: var(--danger); color: white; border-color: var(--danger); }
        .btn-confirm-exit:hover { box-shadow: 0 0 15px rgba(239, 68, 68, 0.5); }
    </style>
</head>
<body>

<?php 
 $current_page = $page ?? 'front'; 
 $is_front = ($current_page === 'front');
?>

<?php if (!$is_front): ?>
    <aside class="sidebar" id="sidebar">
        <button class="toggle-btn" onclick="toggleSidebar()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
        </button>

        <div class="sidebar-header">
            <a href="index.php?page=dashboard" class="brand-logo">
                <span class="logo-icon">⬢</span>
                <span class="logo-text">TaskFlow</span>
            </a>
        </div>
        
        <nav class="nav-links">
            <a href="index.php?page=dashboard" class="<?= $current_page == 'dashboard' ? 'active' : '' ?>"><span class="icon">📊</span> <span class="text">Dashboard</span></a>
            <a href="index.php?page=tasks" class="<?= $current_page == 'tasks' ? 'active' : '' ?>"><span class="icon">📝</span> <span class="text">Daily Tasks</span></a>
            <a href="index.php?page=history" class="<?= $current_page == 'history' ? 'active' : '' ?>"><span class="icon">📜</span> <span class="text">History</span></a>
        </nav>

        <div class="sidebar-bottom">
            <a href="index.php?page=lfp" class="<?= $current_page == 'lfp' ? 'active' : '' ?>"><span class="icon">⚙️</span> <span class="text">Settings</span></a>
            <a class="exit-btn" onclick="openExitConfirmModal()"><span class="icon">🚪</span> <span class="text">Exit</span></a>
        </div>
    </aside>

    <main class="main-content" id="main-content">
        <div class="container">
            <?= $content ?>
        </div>
    </main>

    <!-- Exit Confirmation Modal -->
    <div id="exitConfirmModal" class="modal-overlay" onclick="if(event.target === this) closeExitConfirmModal()">
        <div class="modal-box confirm-modal-box">
            <div class="modal-header">
                <h2 style="color: var(--danger);">🚪 Confirm Exit</h2>
            </div>
            <p>Are you sure you want to exit to the front page?<br>Your current progress is saved automatically.</p>
            <div class="confirm-actions">
                <button type="button" class="btn-action btn-cancel" onclick="closeExitConfirmModal()">Cancel</button>
                <button type="button" class="btn-action btn-confirm-exit" onclick="window.location.href='index.php?page=front'">Yes, Exit</button>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('hidden');
            document.getElementById('main-content').classList.toggle('expanded');
        }

        function openExitConfirmModal() {
            document.getElementById('exitConfirmModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeExitConfirmModal() {
            document.getElementById('exitConfirmModal').classList.remove('active');
            document.body.style.overflow = 'auto'; 
        }

        document.addEventListener('keydown', function(event) {
            if(event.key === "Escape") {
                closeExitConfirmModal();
            }
        });
    </script>
<?php else: ?>
    <main class="front-page-wrapper">
        <?= $content ?>
    </main>
<?php endif; ?>

</body>
</html>