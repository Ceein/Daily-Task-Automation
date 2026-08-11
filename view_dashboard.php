<?php
// Dynamically count tasks for each Test Round (Strictly matching LFP list)
 $chart_labels = [];
 $done_data = [];
 $pending_data = [];
 $in_progress_data = [];

// Create an array of valid round names directly from the LFP database
 $valid_round_names = [];
if (!empty($test_rounds)) {
    foreach ($test_rounds as $r) {
        $valid_round_names[] = $r['name'];
        $chart_labels[] = $r['name'];
        // Initialize data arrays to 0 for each round
        $done_data[$r['name']] = 0;
        $pending_data[$r['name']] = 0;
        $in_progress_data[$r['name']] = 0;
    }
}

// Count actual tasks and separate them by status for each round
if (!empty($tasks)) {
    foreach ($tasks as $t) {
        $type = $t['ticket_type'];
        $status = $t['status'];
        
        if (!empty($type) && in_array($type, $valid_round_names)) {
            if ($status == 'done') {
                $done_data[$type]++;
            } elseif ($status == 'pending') {
                $pending_data[$type]++;
            } elseif ($status == 'in progress') {
                $in_progress_data[$type]++;
            }
        }
    }
}
?>

<style>
    /* Neat styling for the Needs Attention list */
    .attention-text {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .attention-meta {
        display: flex;
        gap: 15px;
        font-size: 12px;
        color: var(--text-muted);
        font-weight: 500;
    }
    .meta-item {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* --- Stacked Progress Bar Styles (Storage Breakdown Concept) --- */
    .progress-row {
        margin-bottom: 24px;
        padding-bottom: 24px;
        border-bottom: 1px solid rgba(139, 92, 246, 0.15);
    }
    .progress-row:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }
    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 10px;
    }
    .progress-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-main);
    }
    .progress-stats {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 500;
    }
    .progress-stats strong {
        color: var(--text-main);
    }

    /* The actual bar container */
    .stacked-bar-container {
        width: 100%;
        height: 14px;
        background-color: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        overflow: hidden;
        display: flex;
        margin-bottom: 8px;
        border: 1px solid rgba(139, 92, 246, 0.1);
    }
    .stacked-segment {
        height: 100%;
        transition: width 0.6s ease-in-out;
    }
    .seg-done { background-color: #10b981; }
    .seg-progress { background-color: #f59e0b; }
    .seg-pending { background-color: #64748b; opacity: 0.6; }

    /* Legend below the bar */
    .bar-legend {
        display: flex;
        gap: 16px;
        font-size: 11px;
        color: var(--text-muted);
    }
    .legend-item {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }
    .empty-bar-text {
        font-size: 13px;
        color: var(--text-muted);
        font-style: italic;
        text-align: center;
        padding: 10px 0;
    }
</style>

<h1>Dashboard</h1>
<p>Welcome back! Here is your task overview for today.</p>

<!-- Stat Cards Row -->
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-info"><h3>Total</h3><div class="number"><?= $stats['total'] ?></div></div>
        <div class="stat-icon bg-total">📋</div>
    </div>
    <div class="stat-card">
        <div class="stat-info"><h3>Completed</h3><div class="number"><?= $stats['done'] ?></div></div>
        <div class="stat-icon bg-done">✅</div>
    </div>
    <div class="stat-card">
        <div class="stat-info"><h3>Pending</h3><div class="number"><?= $stats['pending'] ?></div></div>
        <div class="stat-icon bg-pending">⏳</div>
    </div>
    <div class="stat-card">
        <div class="stat-info"><h3>In Progress</h3><div class="number"><?= $stats['in_progress'] ?></div></div>
        <div class="stat-icon" style="background: rgba(139, 92, 246, 0.2); color: var(--primary);">🚧</div>
    </div>
</div>

<!-- Charts Row -->
<div class="charts-row">
    <div class="card">
        <div class="card-header"><h2 style="font-size: 18px; margin: 0;">Task Status</h2></div>
        <div class="chart-container"><canvas id="statusChart"></canvas></div>
    </div>
    
    <!-- NEW: Stacked Progress Bars for Tasks by Test Round -->
    <div class="card">
        <div class="card-header"><h2 style="font-size: 18px; margin: 0;">Tasks by Test Round</h2></div>
        
        <div style="padding: 10px 0;">
            <?php if (empty($chart_labels)): ?>
                <p style="text-align: center; padding: 20px; color: var(--text-muted);">No test rounds found.</p>
            <?php else: ?>
                <?php foreach ($chart_labels as $round_name): 
                    $done = $done_data[$round_name] ?? 0;
                    $pending = $pending_data[$round_name] ?? 0;
                    $in_progress = $in_progress_data[$round_name] ?? 0;
                    $total_round = $done + $pending + $in_progress;
                    
                    // Calculate percentages for the bar widths
                    $done_pct = $total_round > 0 ? ($done / $total_round) * 100 : 0;
                    $prog_pct = $total_round > 0 ? ($in_progress / $total_round) * 100 : 0;
                    $pend_pct = $total_round > 0 ? ($pending / $total_round) * 100 : 0;
                ?>
                    <div class="progress-row">
                        <div class="progress-header">
                            <span class="progress-title"><?= htmlspecialchars($round_name) ?></span>
                            <span class="progress-stats">
                                <strong><?= $done ?></strong> / <?= $total_round ?> Done
                            </span>
                        </div>
                        
                        <?php if ($total_round > 0): ?>
                            <!-- The stacked bar -->
                            <div class="stacked-bar-container">
                                <div class="stacked-segment seg-done" style="width: <?= $done_pct ?>%" title="<?= $done ?> Completed"></div>
                                <div class="stacked-segment seg-progress" style="width: <?= $prog_pct ?>%" title="<?= $in_progress ?> In Progress"></div>
                                <div class="stacked-segment seg-pending" style="width: <?= $pend_pct ?>%" title="<?= $pending ?> Pending"></div>
                            </div>
                            
                            <!-- Legend below the bar -->
                            <div class="bar-legend">
                                <div class="legend-item"><div class="legend-dot" style="background:#10b981"></div> <?= $done ?> Completed</div>
                                <div class="legend-item"><div class="legend-dot" style="background:#f59e0b"></div> <?= $in_progress ?> Active</div>
                                <div class="legend-item"><div class="legend-dot" style="background:#64748b"></div> <?= $pending ?> Pending</div>
                            </div>
                        <?php else: ?>
                            <div class="empty-bar-text">No tasks assigned to this round yet.</div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Needs Attention List -->
<div class="card">
    <div class="card-header">
        <h2 style="font-size: 18px; margin: 0;">⚠️ Needs Attention</h2>
        <a href="index.php?page=tasks" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px;">View All</a>
    </div>
    <?php if (empty($attention_tasks)): ?>
        <p style="text-align: center; padding: 20px; color: var(--text-muted);">All caught up! No pending or blocked tasks. 🎉</p>
    <?php else: ?>
        <?php foreach ($attention_tasks as $task): 
            $badge_color = 'var(--warning)'; $badge_bg = 'rgba(245, 158, 11, 0.2)'; $badge_text = '⏳ Pending';
            if ($task['status'] == 'completed') { $badge_color = 'var(--success)'; $badge_bg = 'rgba(16, 185, 129, 0.2)'; $badge_text = '✅ Completed'; } 
            elseif ($task['status'] == 'in progress') { $badge_color = 'var(--primary)'; $badge_bg = 'rgba(139, 92, 246, 0.2)'; $badge_text = '🚧 In Progress'; } 
            elseif ($task['status'] == 'blocked') { $badge_color = 'var(--danger)'; $badge_bg = 'rgba(239, 68, 68, 0.2)'; $badge_text = '🛑 Blocked'; }
        ?>
            <div class="attention-item">
                <div class="attention-left">
                    <span class="tag" style="background: rgba(139, 92, 246, 0.2); color: var(--primary); border: 1px solid var(--primary);">
                        <?= htmlspecialchars($task['ticket_type']) ?: 'N/A' ?>
                    </span>
                    <div class="attention-text">
                        <span class="task-name" style="font-weight: 600; color: var(--text-main);"><?= htmlspecialchars($task['task_name']) ?></span>
                        <div class="attention-meta">
                            <span class="meta-item">📅 <?= date('d M Y', strtotime($task['task_date'])) ?></span>
                            <?php if(!empty($task['firmware'])): ?>
                                <span class="meta-item">💾 <?= htmlspecialchars($task['firmware']) ?></span>
                            <?php endif; ?>
                            <?php if(!empty($task['printer'])): ?>
                                <span class="meta-item">🖨️ <?= htmlspecialchars($task['printer']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <span style="background: <?= $badge_bg; ?>; color: <?= $badge_color; ?>; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700;">
                    <?= $badge_text ?>
                </span>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Chart.js Script -->
<script>
    // Set global chart colors
    Chart.defaults.color = '#c4b5fd';
    Chart.defaults.borderColor = 'rgba(139, 92, 246, 0.1)';

    // 1. Doughnut Chart for Task Status (Kept as is)
    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Pending', 'In Progress'],
            datasets: [{
                data: [<?= $stats['done'] ?>, <?= $stats['pending'] ?>, <?= $stats['in_progress'] ?>],
                backgroundColor: ['#10b981', '#f59e0b', '#8b5cf6'], 
                borderWidth: 0, 
                hoverOffset: 8
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            plugins: { 
                legend: { 
                    position: 'bottom', 
                    labels: { font: { size: 12 }, padding: 15, usePointStyle: true } 
                } 
            } 
        }
    });
</script>