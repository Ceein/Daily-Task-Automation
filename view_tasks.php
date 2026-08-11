<style>
    /* Styled Header Boxes */
    .header-box {
        display: flex; justify-content: space-between; align-items: center;
        background: rgba(40, 12, 68, 0.9); backdrop-filter: blur(8px);
        border: 1px solid rgba(196, 181, 253, 0.4); border-left: 4px solid var(--accent);
        border-radius: 12px; padding: 15px 20px; margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3), 0 0 10px rgba(236, 72, 153, 0.1); 
    }
    .header-box h1, .header-box h2 { margin: 0; color: var(--text-main); }
    .header-box h1 { font-size: 18px; letter-spacing: -0.5px; }
    .header-box h2 { font-size: 24px; letter-spacing: -0.3px; }
    .header-box p { margin: 5px 0 0 0; font-size: 13px; color: var(--text-muted); }
    .header-icon { font-size: 24px; opacity: 0.8; }

    /* Neater Form Styling */
    .qa-form {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;
    }
    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-group label {
        font-size: 12px; color: var(--text-muted); font-weight: 600;
        text-transform: uppercase; letter-spacing: 0.5px; padding-left: 4px;
    }
    .form-group input, .form-group select {
        width: 100%; padding: 12px 16px; background: rgba(15, 5, 25, 0.8); 
        border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px;
        color: var(--text-main); transition: all 0.2s; cursor: pointer;
    }
    .form-group input[type="text"], .form-group input[type="url"] { cursor: text; }
    .form-group input:focus, .form-group select:focus {
        outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.2);
    }

    /* EASY CALENDAR PICKER STYLING FOR DARK MODE */
    .form-group input[type="date"] {
        cursor: pointer; 
    }
    .form-group input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1); 
        cursor: pointer;
        opacity: 0.7;
        transition: opacity 0.2s;
    }
    .form-group input[type="date"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1; 
    }

    .form-submit { grid-column: 1 / -1; display: flex; justify-content: flex-end; margin-top: 10px; }
    
    /* Neater Active Log Styling */
    .qa-info-grid {
        display: flex; flex-wrap: wrap; gap: 20px; font-size: 13px; color: var(--text-muted);
        padding-left: 10px; border-left: 2px solid var(--border-color); align-items: center; padding-top: 10px;
    }
    .qa-info-item { display: flex; flex-direction: column; gap: 2px; }
    .qa-info-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.7; }
    .qa-info-value { font-size: 14px; color: var(--text-main); font-weight: 500; }
    .qa-info-link { font-size: 13px; color: var(--primary); text-decoration: none; font-weight: 600; }
    .qa-info-link:hover { text-decoration: underline; }
    
    .progress-wrapper { margin-left: auto; display: flex; flex-direction: column; align-items: flex-end; gap: 10px; }
    .progress-form { display: flex; align-items: center; gap: 8px; }
    
    /* Enforced text-align center for the number inputs */
    .progress-form input {
        width: 50px; padding: 6px; background: rgba(15, 5, 25, 0.9);
        border: 1px solid var(--border-color); color: var(--text-main); border-radius: 6px; 
        text-align: center !important; /* Forces numbers to be perfectly centered */
    }
    /* Make the Total Cases input look locked and uneditable */
    .progress-form input[readonly] {
        background: rgba(15, 5, 25, 0.6);
        color: var(--text-muted);
        cursor: not-allowed;
        opacity: 0.7;
    }

    .btn-done {
        background: rgba(16, 185, 129, 0.2); color: var(--success); border: 1px solid var(--success);
        padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 700; cursor: pointer;
        transition: all 0.2s; width: 100%;
    }
    .btn-done:hover { background: var(--success); color: white; box-shadow: 0 0 10px rgba(16, 185, 129, 0.4); }
</style>

<!-- Styled Header Box for Active Logs (TOP) -->
<div class="header-box">
    <h2>Daily Tasks & Checklist</h2>
    <div class="header-icon">🧪</div>
</div>

<?php 
 $current_date = null; 
 $has_tasks = false;

foreach ($tasks as $task): 
    if ($task['status'] == 'done') continue; 
    $has_tasks = true;
    
    if ($current_date != $task['task_date']): 
        $current_date = $task['task_date'];
        echo "<div class='task-date-header'>" . date('l, d M Y', strtotime($current_date)) . "</div>";
    endif;

    $tests_complete = ($task['total_test_cases'] > 0 && $task['done_test_cases'] >= $task['total_test_cases']);
?>
    <div class="task-item" style="flex-direction: column; align-items: stretch; gap: 15px; background: rgba(35, 15, 55, 0.85); backdrop-filter: blur(10px);">
        
        <!-- Top Row: Main Info & Status Badge -->
        <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
            <div class="task-left">
                <span class="tag tag-Sanity" style="background: rgba(139, 92, 246, 0.2); color: var(--primary); border: 1px solid var(--primary);">
                    <?= htmlspecialchars($task['ticket_type']) ?: 'N/A' ?>
                </span>
                <span class="task-name" style="font-size: 16px;"><?= htmlspecialchars($task['task_name']) ?></span>
            </div>
            <div class="task-actions">
                <?php 
                    $badge_color = 'var(--warning)'; $badge_bg = 'rgba(245, 158, 11, 0.2)'; $badge_text = '⏳ Pending';
                    if ($task['status'] == 'completed') { $badge_color = 'var(--success)'; $badge_bg = 'rgba(16, 185, 129, 0.2)'; $badge_text = '✅ Completed'; } 
                    elseif ($task['status'] == 'in progress') { $badge_color = 'var(--primary)'; $badge_bg = 'rgba(139, 92, 246, 0.2)'; $badge_text = '🚧 In Progress'; } 
                    elseif ($task['status'] == 'blocked') { $badge_color = 'var(--danger)'; $badge_bg = 'rgba(239, 68, 68, 0.2)'; $badge_text = '🛑 Blocked'; }
                ?>
                <span style="background: <?= $badge_bg; ?>; color: <?= $badge_color; ?>; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700;">
                    <?= $badge_text ?>
                </span>
                <form method="POST">
                    <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                    <button type="submit" name="delete_task" class="btn-delete">🗑</button>
                </form>
            </div>
        </div>

        <!-- Bottom Row: Neat QA Info Grid & Inline Progress Updater -->
        <div class="qa-info-grid">
            <div class="qa-info-item">
                <span class="qa-info-label">Printer</span>
                <span class="qa-info-value">🖨️ <?= htmlspecialchars($task['printer']) ?: 'N/A' ?></span>
            </div>
            <div class="qa-info-item">
                <span class="qa-info-label">Firmware</span>
                <span class="qa-info-value">💾 <?= htmlspecialchars($task['firmware']) ?: 'N/A' ?></span>
            </div>
            <div class="qa-info-item">
                <span class="qa-info-label">IP Address</span>
                <span class="qa-info-value">🌐 <?= htmlspecialchars($task['ip_address']) ?: 'N/A' ?></span>
            </div>
            <div class="qa-info-item">
                <span class="qa-info-label">JIRA ID</span>
                <span class="qa-info-value">🎫 <?= htmlspecialchars($task['jira_id']) ?: 'N/A' ?></span>
            </div>
            <?php if(!empty($task['link_test_round'])): ?>
            <div class="qa-info-item">
                <span class="qa-info-label">Test Round Link</span>
                <a href="<?= htmlspecialchars($task['link_test_round']) ?>" target="_blank" class="qa-info-link">🔗 Open Link</a>
            </div>
            <?php endif; ?>
            
            <div class="progress-wrapper">
                <form method="POST" class="progress-form">
                    <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                    <span style="font-size: 12px; color: var(--text-muted);">Update Progress:</span>
                    <input type="number" name="done_test_cases" value="<?= htmlspecialchars($task['done_test_cases']) ?>" min="0" onchange="this.form.submit()" style="<?= $tests_complete ? 'color: var(--success); border-color: var(--success);' : '' ?>">
                    <span style="color: var(--text-muted);">/</span>
                    <input type="number" name="total_test_cases" value="<?= htmlspecialchars($task['total_test_cases']) ?>" min="0" readonly style="<?= $tests_complete ? 'color: var(--success); border-color: var(--success);' : '' ?>">
                    <input type="hidden" name="update_progress" value="1">
                </form>

                <?php if ($task['status'] == 'completed'): ?>
                    <form method="POST">
                        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                        <button type="submit" name="mark_done" class="btn-done">➡ Done</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        
    </div>
<?php endforeach; 

if(!$has_tasks) {
    echo '<div class="card empty-state" style="background: rgba(35, 15, 55, 0.85); backdrop-filter: blur(10px);"><div class="empty-state-icon">🎉</div><h3>All Clear!</h3><p>You have no pending tasks. Add a new task below to get started.</p></div>';
}
?>

<!-- Styled Header Box for Add Task (BOTTOM) -->
<div class="header-box" style="margin-top: 30px;">
    <div>
        <h1>Add Task</h1>
        <p>Add new bugs, epics, or sanity checks to your daily workflow.</p>
    </div>
    <div class="header-icon">📝</div>
</div>

<div class="card" style="background: rgba(35, 15, 55, 0.85); backdrop-filter: blur(10px);">
    <form method="POST" class="qa-form">
        
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="task_date" required>
        </div>
        <div class="form-group">
            <label>Test Round</label>
            <select name="ticket_type" required>
                <option value="">Select Test Round...</option>
                <?php foreach ($test_rounds as $round): ?>
                    <option value="<?= htmlspecialchars($round['name']) ?>"><?= htmlspecialchars($round['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Printer</label>
            <select name="printer">
                <option value="">Select Printer...</option>
                <?php foreach ($printers as $printer): ?>
                    <option value="<?= htmlspecialchars($printer['name']) ?>"><?= htmlspecialchars($printer['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" style="grid-column: span 2;">
            <label>Task Name</label>
            <input type="text" name="task_name" placeholder="e.g. Mars Sanity Check" required>
        </div>
        <div class="form-group">
            <label>Firmware Version</label>
            <input type="text" name="firmware" placeholder="e.g. v1.2.3">
        </div>
        <div class="form-group">
            <label>Total Test Cases</label>
            <input type="number" name="total_test_cases" placeholder="0" min="0">
        </div>

        <!-- New Fields -->
        <div class="form-group">
            <label>IP Address</label>
            <input type="text" name="ip_address" placeholder="e.g. 192.168.1.5">
        </div>
        <div class="form-group">
            <label>JIRA ID</label>
            <input type="text" name="jira_id" placeholder="e.g. LFPFT-1234">
        </div>
        <div class="form-group" style="grid-column: span 2;">
            <label>Link Test Round</label>
            <input type="url" name="link_test_round" placeholder="https://jira.yourcompany.com/testround...">
        </div>

        <div class="form-submit">
            <button type="submit" name="add_task" class="btn btn-primary" style="padding: 12px 30px;">+ Add Task</button>
        </div>
    </form>
</div>