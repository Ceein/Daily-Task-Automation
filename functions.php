<?php

// Handle Form Submissions
function handleActions($pdo) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
                // ADD TASK
        if (isset($_POST['add_task'])) {
            $total = intval($_POST['total_test_cases']);
            $done = 0; 
            $status = 'pending'; // Always start as pending

            $stmt = $pdo->prepare("INSERT INTO tasks (task_date, ticket_type, task_name, printer, total_test_cases, done_test_cases, firmware, ip_address, jira_id, link_test_round, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['task_date'], 
                $_POST['ticket_type'], 
                $_POST['task_name'],
                $_POST['printer'], 
                $total, 
                $done, 
                $_POST['firmware'],
                $_POST['ip_address'],
                $_POST['jira_id'],
                $_POST['link_test_round'],
                $status
            ]);
            header("Location: index.php?page=tasks");
            exit;
        }

        // UPDATE PROGRESS (Automatic Status Calculation)
        if (isset($_POST['update_progress'])) {
            $id = $_POST['task_id'];
            $total = intval($_POST['total_test_cases']);
            $done = intval($_POST['done_test_cases']);
            
            // Automatic 3-Status Logic
            $status = 'pending';
            if ($total > 0) {
                if ($done >= $total) {
                    $status = 'completed';
                } elseif ($done > 0) {
                    $status = 'in progress';
                }
            }

            $stmt = $pdo->prepare("UPDATE tasks SET done_test_cases = ?, total_test_cases = ?, status = ? WHERE id = ?");
            $stmt->execute([$done, $total, $status, $id]);
            header("Location: index.php?page=tasks");
            exit;
        }

        // MARK TASK AS DONE (Manual Button Click to move to History)
        if (isset($_POST['mark_done'])) {
            $id = $_POST['task_id'];
            $stmt = $pdo->prepare("UPDATE tasks SET status = 'done' WHERE id = ?");
            $stmt->execute([$id]);
            header("Location: index.php?page=tasks");
            exit;
        }
        
             // DELETE TASK
        if (isset($_POST['delete_task'])) {
            $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
            $stmt->execute([$_POST['task_id']]);
            // Redirect back to the page the user came from
            $redirect_page = isset($_POST['redirect_page']) ? $_POST['redirect_page'] : 'tasks';
            header("Location: index.php?page=" . $redirect_page);
            exit;
        }

                // DELETE ALL HISTORY
        if (isset($_POST['delete_all_history'])) {
            $stmt = $pdo->prepare("DELETE FROM tasks WHERE status = 'done'");
            $stmt->execute();
            header("Location: index.php?page=history");
            exit;
        }

        // LFP: ADD PRINTER
        if (isset($_POST['add_printer'])) {
            $stmt = $pdo->prepare("INSERT INTO printers (name) VALUES (?)");
            $stmt->execute([$_POST['printer_name']]);
            header("Location: index.php?page=lfp");
            exit;
        }

        // LFP: DELETE PRINTER
        if (isset($_POST['delete_printer'])) {
            $stmt = $pdo->prepare("DELETE FROM printers WHERE id = ?");
            $stmt->execute([$_POST['printer_id']]);
            header("Location: index.php?page=lfp");
            exit;
        }

        // LFP: ADD TEST ROUND
        if (isset($_POST['add_round'])) {
            $stmt = $pdo->prepare("INSERT INTO test_rounds (name) VALUES (?)");
            $stmt->execute([$_POST['round_name']]);
            header("Location: index.php?page=lfp");
            exit;
        }

        // LFP: DELETE TEST ROUND
        if (isset($_POST['delete_round'])) {
            $stmt = $pdo->prepare("DELETE FROM test_rounds WHERE id = ?");
            $stmt->execute([$_POST['round_id']]);
            header("Location: index.php?page=lfp");
            exit;
        }
    }
}

// Fetch Stats
function getStats($pdo) {
    return [
        'total' => $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn(),
        'done' => $pdo->query("SELECT COUNT(*) FROM tasks WHERE status='done'")->fetchColumn(),
        'pending' => $pdo->query("SELECT COUNT(*) FROM tasks WHERE status='pending'")->fetchColumn(),
        'in_progress' => $pdo->query("SELECT COUNT(*) FROM tasks WHERE status='in progress'")->fetchColumn(),
        'blocked' => $pdo->query("SELECT COUNT(*) FROM tasks WHERE status='blocked'")->fetchColumn(),
        'epic' => $pdo->query("SELECT COUNT(*) FROM tasks WHERE ticket_type='EPIC'")->fetchColumn(),
        'bug' => $pdo->query("SELECT COUNT(*) FROM tasks WHERE ticket_type='BUG'")->fetchColumn(),
        'sanity' => $pdo->query("SELECT COUNT(*) FROM tasks WHERE ticket_type='Sanity'")->fetchColumn(),
    ];
}

// Fetch Tasks
function getTasks($pdo, $status_filter = null) {
    if ($status_filter) {
        $stmt = $pdo->prepare("SELECT * FROM tasks WHERE status = ? ORDER BY task_date DESC");
        $stmt->execute([$status_filter]);
    } else {
        $stmt = $pdo->query("SELECT * FROM tasks ORDER BY task_date DESC");
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fetch Attention Tasks
function getAttentionTasks($pdo) {
    $stmt = $pdo->query("SELECT * FROM tasks WHERE status IN ('pending', 'blocked', 'in progress', 'completed') ORDER BY task_date ASC LIMIT 5");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fetch LFP Data
function getPrinters($pdo) {
    return $pdo->query("SELECT * FROM printers ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
}

function getTestRounds($pdo) {
    return $pdo->query("SELECT * FROM test_rounds ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
}
?>