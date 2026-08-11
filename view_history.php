<?php
// 1. Prepare History Data First
 $history_data = [];
foreach ($tasks as $task) {
    if ($task['status'] != 'done') continue;
    
    $date_str = $task['task_date'];
    $ts = strtotime($date_str);
    
    $month_key = date('F Y', $ts);        
    $month_id = date('Y-m', $ts);         
    $day_num = date('j', $ts);            
    $week_num = ceil($day_num / 7);       
    $day_key = date('l, d M Y', $ts);     
    
    $history_data[$month_key]['id'] = $month_id;
    $history_data[$month_key]['weeks'][$week_num][$day_key][] = $task;
}
 $has_history = !empty($history_data);
?>

<style>
    /* Accordion Styling for Months */
    details { margin-bottom: 15px; }
    summary {
        cursor: pointer; list-style: none; font-weight: 700; padding: 12px 20px;
        background: rgba(40, 12, 68, 0.8); backdrop-filter: blur(8px);
        border: 1px solid rgba(196, 181, 253, 0.4); border-radius: 10px;
        margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between;
        transition: all 0.2s;
    }
    summary:hover { border-color: var(--accent); }
    summary::-webkit-details-marker { display: none; }
    
    /* Custom Arrow */
    summary::after {
        content: '▼'; font-size: 12px; color: var(--text-muted);
        transition: transform 0.2s ease; flex-shrink: 0; 
    }
    details[open] summary::after { transform: rotate(180deg); }
    
    .history-month summary {
        font-size: 18px; color: var(--text-main); border-left: 4px solid var(--accent);
    }

    /* Week Buttons */
    .weeks-container { padding: 10px 20px 10px 25px; display: flex; flex-direction: column; gap: 10px; }
    .week-btn {
        background: rgba(20, 8, 35, 0.6); border: 1px solid var(--border-color);
        border-left: 4px solid var(--primary); color: var(--text-main);
        padding: 15px 20px; border-radius: 10px; font-size: 16px; font-weight: 600;
        cursor: pointer; transition: all 0.2s; text-align: left;
        display: flex; justify-content: space-between; align-items: center;
    }
    .week-btn:hover {
        border-color: var(--accent); background: rgba(40, 12, 68, 0.8); transform: translateX(5px);
    }
    .week-btn span { font-size: 12px; color: var(--accent); font-weight: 700; }

    /* Modal Popup Shared Styles */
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
    }
    .modal-header {
        display: flex; justify-content: space-between; align-items: center;
        border-bottom: 1px solid var(--border-color); margin-bottom: 20px; padding-bottom: 15px;
    }
    .modal-header h2 { margin: 0; font-size: 22px; color: var(--text-main); }
    .modal-close {
        background: rgba(239, 68, 68, 0.2); border: 1px solid var(--danger);
        color: var(--danger); width: 36px; height: 36px; border-radius: 8px; cursor: pointer;
        font-size: 16px; transition: all 0.2s;
    }
    .modal-close:hover { background: var(--danger); color: white; }

    /* Custom Confirmation Modal Specifics & Higher Z-Index to sit above Week Modals */
    .confirm-modal-box { max-width: 450px; text-align: center; }
    #confirmDeleteModal, #confirmSingleDeleteModal {
        z-index: 3000; /* Ensures it pops up IN FRONT of the open Week modal */
    }
    .confirm-modal-box .modal-header { justify-content: center; border: none; margin-bottom: 10px; }
    .confirm-modal-box p { margin-bottom: 25px; color: var(--text-muted); font-size: 15px; line-height: 1.5; }
    .confirm-actions { display: flex; gap: 15px; justify-content: center; }
    .btn-action {
        padding: 10px 25px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.2s; border: 1px solid;
    }
    .btn-cancel { background: rgba(255, 255, 255, 0.1); color: var(--text-main); border-color: var(--border-color); }
    .btn-cancel:hover { background: rgba(255, 255, 255, 0.2); }
    .btn-confirm-delete { background: var(--danger); color: white; border-color: var(--danger); }
    .btn-confirm-delete:hover { box-shadow: 0 0 15px rgba(239, 68, 68, 0.5); }

    /* Day Headers inside Modal */
    .history-day-header {
        margin-top: 15px; margin-bottom: 10px; font-size: 14px;
        color: var(--text-muted); font-weight: 700; text-transform: uppercase;
        letter-spacing: 1px; border-bottom: 2px solid var(--border-color); padding-bottom: 5px;
    }

    /* Expandable Task Item */
    .history-task-details {
        background: rgba(35, 15, 55, 0.85); backdrop-filter: blur(10px);
        border: 1px solid var(--border-color); border-radius: 10px;
        margin-bottom: 10px; overflow: hidden;
    }
    .history-task-details summary {
        background: none; border: none; border-radius: 0; padding: 16px; margin: 0; width: 100%; 
    }
    .history-task-details summary::after { display: none; } 
    .history-task-details summary:hover { background: rgba(139, 92, 246, 0.1); }
    .history-task-details summary .task-left { flex-grow: 1; }
    
    .history-task-details summary .task-actions {
        display: flex; align-items: center; gap: 15px; flex-shrink: 0;
    }
    
    .task-arrow {
        font-size: 12px; color: var(--text-muted);
        transition: transform 0.2s ease; display: inline-block; margin-left: 5px;
    }
    .history-task-details[open] .task-arrow { transform: rotate(180deg); }
    
    .status-completed-badge {
        background: rgba(16, 185, 129, 0.2); color: var(--success);
        border: 1px solid var(--success); padding: 6px 12px; border-radius: 6px;
        font-size: 12px; font-weight: 700; display: inline-flex; align-items: center;
        height: 32px; white-space: nowrap;
    }
    .btn-delete {
        display: flex; align-items: center; justify-content: center;
        height: 32px; width: 32px; padding: 0; margin: 0;
    }
    
    /* Hidden details body */
    .history-details-body {
        padding: 0 16px 16px 16px; border-top: 1px solid var(--border-color);
        display: flex; flex-wrap: wrap; gap: 20px; font-size: 13px;
        color: var(--text-muted); align-items: center; padding-top: 15px;
    }
    .qa-info-item { display: flex; flex-direction: column; gap: 2px; }
    .qa-info-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.7; }
    .qa-info-value { font-size: 14px; color: var(--text-main); font-weight: 500; }
    .qa-info-link { font-size: 13px; color: var(--primary); text-decoration: none; font-weight: 600; }
    .qa-info-link:hover { text-decoration: underline; }

    /* Styled Header Box */
    .header-box {
        display: flex; justify-content: space-between; align-items: center;
        background: rgba(40, 12, 68, 0.9); backdrop-filter: blur(8px);
        border: 1px solid rgba(196, 181, 253, 0.4); border-left: 4px solid var(--accent);
        border-radius: 12px; padding: 15px 20px; margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3), 0 0 10px rgba(236, 72, 153, 0.1); 
    }
    .header-box h1 { margin: 0; color: var(--text-main); font-size: 24px; letter-spacing: -0.5px; }
    .header-box p { margin: 5px 0 0 0; font-size: 13px; color: var(--text-muted); }
    .header-right { display: flex; align-items: center; gap: 15px; }
    .header-icon { font-size: 24px; opacity: 0.8; }

    /* Delete All Icon Button */
    .btn-delete-all-icon {
        background: rgba(239, 68, 68, 0.2); color: var(--danger);
        border: 1px solid var(--danger); width: 40px; height: 40px;
        border-radius: 8px; cursor: pointer; font-size: 18px; transition: all 0.2s;
        display: flex; align-items: center; justify-content: center;
    }
    .btn-delete-all-icon:hover {
        background: var(--danger); color: white; box-shadow: 0 0 10px rgba(239, 68, 68, 0.4);
    }
</style>

<!-- Styled Header Box for History -->
<div class="header-box">
    <div>
        <h1>Task History</h1>
        <p>Review your completed tasks and validations.</p>
    </div>
    <div class="header-right">
        <div class="header-icon">📜</div>
        <?php if ($has_history): ?>
            <!-- Hidden form for Delete All -->
            <form method="POST" id="deleteAllHistoryForm" style="display: none;">
                <input type="hidden" name="delete_all_history" value="1">
            </form>
            <button type="button" onclick="openConfirmDeleteModal()" class="btn-delete-all-icon" title="Delete All History">
                🗑
            </button>
        <?php endif; ?>
    </div>
</div>

<?php
// 2. Render Main List (Months and Week Buttons)
if ($has_history):
    foreach ($history_data as $month_name => $m_data):
        $m_id = $m_data['id'];
?>
        <details class='history-month'>
            <summary><?php echo $month_name; ?></summary>
            <div class="weeks-container">
                <?php 
                for ($w = 1; $w <= 5; $w++): 
                    if (isset($m_data['weeks'][$w])): 
                        $modal_id = "modal-{$m_id}-w{$w}";
                ?>
                        <button class="week-btn" onclick="openHistoryModal('<?php echo $modal_id; ?>')">
                            📅 Week <?php echo $w; ?>
                            <span>View Tasks →</span>
                        </button>
                <?php 
                    endif; 
                endfor; 
                ?>
            </div>
        </details>
<?php 
    endforeach;
else: 
    echo '<div class="card empty-state"><div class="empty-state-icon">📜</div><h3>No History Yet</h3><p>Once you mark tasks as "Done", they will appear here.</p></div>';
endif;
?>

<!-- 3. Hidden Form for Single Task Delete -->
<form method="POST" id="deleteSingleTaskForm" style="display: none;">
    <input type="hidden" name="task_id" id="singleTaskIdInput" value="">
    <input type="hidden" name="redirect_page" value="history">
    <input type="hidden" name="delete_task" value="1">
</form>

<!-- 4. Custom Confirmation Modals -->
<?php if ($has_history): ?>
    <!-- Delete All Modal -->
    <div id="confirmDeleteModal" class="modal-overlay" onclick="if(event.target === this) closeConfirmDeleteModal()">
        <div class="modal-box confirm-modal-box">
            <div class="modal-header">
                <h2 style="color: var(--danger);">⚠️ Confirm Deletion</h2>
            </div>
            <p>Are you absolutely sure you want to delete <strong>ALL</strong> completed history tasks?<br><strong>This action cannot be undone.</strong></p>
            <div class="confirm-actions">
                <button type="button" class="btn-action btn-cancel" onclick="closeConfirmDeleteModal()">Cancel</button>
                <button type="button" class="btn-action btn-confirm-delete" onclick="document.getElementById('deleteAllHistoryForm').submit();">Yes, Delete All</button>
            </div>
        </div>
    </div>

    <!-- Single Task Delete Modal -->
    <div id="confirmSingleDeleteModal" class="modal-overlay" onclick="if(event.target === this) closeConfirmSingleDeleteModal()">
        <div class="modal-box confirm-modal-box">
            <div class="modal-header">
                <h2 style="color: var(--danger);">⚠️ Delete Task</h2>
            </div>
            <p>Are you sure you want to delete this task?<br><strong>This action cannot be undone.</strong></p>
            <div class="confirm-actions">
                <button type="button" class="btn-action btn-cancel" onclick="closeConfirmSingleDeleteModal()">Cancel</button>
                <button type="button" class="btn-action btn-confirm-delete" onclick="document.getElementById('deleteSingleTaskForm').submit();">Yes, Delete</button>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- 5. Render Hidden Popups (Modals) for each Week -->
<?php if ($has_history): ?>
    <?php foreach ($history_data as $month_name => $m_data): ?>
        <?php foreach ($m_data['weeks'] as $week_num => $days): ?>
            <?php $modal_id = "modal-{$m_data['id']}-w{$week_num}"; ?>
            <div id="<?php echo $modal_id; ?>" class="modal-overlay" onclick="if(event.target === this) closeHistoryModal('<?php echo $modal_id; ?>')">
                <div class="modal-box">
                    <div class="modal-header">
                        <h2><?php echo $month_name; ?> - Week <?php echo $week_num; ?></h2>
                        <button class="modal-close" onclick="closeHistoryModal('<?php echo $modal_id; ?>')">✖</button>
                    </div>
                    
                    <?php foreach ($days as $day_name => $day_tasks): ?>
                        <div class='history-day-header'><?php echo $day_name; ?></div>
                        
                        <?php foreach ($day_tasks as $task): ?>
                            <details class="history-task-details">
                                <summary>
                                    <div class="task-left">
                                        <span class="tag tag-<?= htmlspecialchars($task['ticket_type']) ?>" style="background: rgba(139, 92, 246, 0.2); color: var(--primary); border: 1px solid var(--primary);">
                                            <?= htmlspecialchars($task['ticket_type']) ?: 'N/A' ?>
                                        </span>
                                        <div>
                                            <span class="task-name"><?= htmlspecialchars($task['task_name']) ?></span><br>
                                            <span class="ticket-id" style="color: var(--text-muted); font-size: 13px;">
                                                <?php if(!empty($task['jira_id'])): ?>
                                                    🎫 <?= htmlspecialchars($task['jira_id']) ?>
                                                <?php elseif(!empty($task['firmware'])): ?>
                                                    💾 <?= htmlspecialchars($task['firmware']) ?>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="task-actions" onclick="event.stopPropagation();">
                                        <span class="status-completed-badge">✅ Completed</span>
                                        
                                        <!-- Single Delete Button Triggers Custom Modal -->
                                        <button type="button" onclick="openConfirmSingleDeleteModal(<?= $task['id'] ?>)" class="btn-delete">🗑</button>
                                        <span class="task-arrow">▼</span>
                                    </div>
                                </summary>
                                
                                <div class="history-details-body">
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
                                    <div class="qa-info-item">
                                        <span class="qa-info-label">Test Cases</span>
                                        <span class="qa-info-value">🧪 <?= htmlspecialchars($task['done_test_cases']) ?> / <?= htmlspecialchars($task['total_test_cases']) ?></span>
                                    </div>
                                    <?php if(!empty($task['link_test_round'])): ?>
                                    <div class="qa-info-item">
                                        <span class="qa-info-label">Test Round Link</span>
                                        <a href="<?= htmlspecialchars($task['link_test_round']) ?>" target="_blank" class="qa-info-link">🔗 Open Link</a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </details>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endforeach; ?>
<?php endif; ?>

<!-- JavaScript for Modals -->
<script>
    // History Week Modals
    function openHistoryModal(modalId) {
        document.getElementById(modalId).classList.add('active');
        document.body.style.overflow = 'hidden'; 
    }
    function closeHistoryModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
        document.body.style.overflow = 'auto'; 
    }

    // Delete All Confirmation Modal
    function openConfirmDeleteModal() {
        document.getElementById('confirmDeleteModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeConfirmDeleteModal() {
        document.getElementById('confirmDeleteModal').classList.remove('active');
        document.body.style.overflow = 'auto'; 
    }

    // Single Task Delete Confirmation Modal
    function openConfirmSingleDeleteModal(taskId) {
        document.getElementById('singleTaskIdInput').value = taskId; // Put task ID into hidden form
        document.getElementById('confirmSingleDeleteModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeConfirmSingleDeleteModal() {
        document.getElementById('confirmSingleDeleteModal').classList.remove('active');
        document.body.style.overflow = 'auto'; 
    }

    // Close any modal if Escape key is pressed
    document.addEventListener('keydown', function(event) {
        if(event.key === "Escape") {
            document.querySelectorAll('.modal-overlay.active').forEach(function(modal) {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
            });
        }
    });
</script>