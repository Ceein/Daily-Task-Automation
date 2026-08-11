<?php
// 1. START A SESSION TO TRACK IF THEY'VE SEEN THE FRONT PAGE
session_start();

// 2. FORCE FRONT PAGE ON INITIAL LOAD
// If they haven't seen the front page yet this session, force them to it.
if (!isset($_SESSION['has_seen_front'])) {
    // If they aren't already on the front page, redirect them.
    if (!isset($_GET['page']) || $_GET['page'] !== 'front') {
        header("Location: index.php?page=front");
        exit;
    }
    // Once they land on the front page, mark that they've seen it.
    if (isset($_GET['page']) && $_GET['page'] === 'front') {
        $_SESSION['has_seen_front'] = true;
    }
}

// 3. Include dependencies
require 'db.php';
require 'functions.php';

// 4. Handle Form Submissions (Add, Update, Delete)
handleActions($pdo);

// 5. Determine which page we are on
 $page = $_GET['page'] ?? 'front';

// 6. Fetch data based on the page
 $stats = getStats($pdo);
 $attention_tasks = getAttentionTasks($pdo);
 $printers = getPrinters($pdo); 
 $test_rounds = getTestRounds($pdo); 

if ($page == 'history') {
    $tasks = getTasks($pdo, 'done');
} else {
    $tasks = getTasks($pdo);
}

// 7. Start capturing the page content (Output Buffering)
ob_start();

// 8. Load the specific page content
if ($page == 'dashboard') {
    require 'view_dashboard.php';
} elseif ($page == 'tasks') {
    require 'view_tasks.php';
} elseif ($page == 'history') {
    require 'view_history.php';
} elseif ($page == 'lfp') {
    require 'view_lfp.php'; 
} elseif ($page == 'front') {
    require 'view_front.php';
} else {
    // If someone types an invalid page, default back to front
    require 'view_front.php'; 
}

// 9. Save the captured content into a variable
 $content = ob_get_clean();

// 10. Load the single layout file (which contains header + footer + the content)
require 'layout.php';
?>