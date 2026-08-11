<style>
    /* LFP Grid & Cards (Background is now handled globally in layout.php) */
    .lfp-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
    .lfp-card { background: rgba(35, 15, 55, 0.85); border: 1px solid var(--border-color); border-radius: 12px; padding: 24px; backdrop-filter: blur(10px); }
    .lfp-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color); }
    .lfp-header h2 { margin: 0; font-size: 18px; }
    .lfp-input-group { display: flex; gap: 10px; margin-bottom: 20px; }
    .lfp-input-group input { flex-grow: 1; padding: 10px 15px; background: rgba(15, 5, 25, 0.6); border: 1px solid var(--border-color); border-radius: 8px; color: var(--text-main); }
    .lfp-input-group input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.2); }
    .lfp-list { list-style: none; padding: 0; margin: 0; max-height: 300px; overflow-y: auto; }
    .lfp-list-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 15px; background: rgba(15,5,25,0.4); border: 1px solid var(--border-color); border-radius: 8px; margin-bottom: 8px; transition: border-color 0.2s; }
    .lfp-list-item:hover { border-color: var(--accent); }
    .lfp-list-item form { margin: 0; }
    
    @media (max-width: 768px) { .lfp-grid { grid-template-columns: 1fr; } }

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
    .header-icon { font-size: 24px; opacity: 0.8; }
</style>

<div class="header-box">
    <div>
        <h1>Settings</h1>
        <p>Add or remove Printers and Test Rounds. Changes will instantly update the Daily Tasks dropdowns.</p>
    </div>
    <div class="header-icon">⚙️</div>
</div>

<div class="lfp-grid">
    <div class="lfp-card">
        <div class="lfp-header"><h2>🖨️ Printers</h2></div>
        <form method="POST" class="lfp-input-group">
            <input type="text" name="printer_name" placeholder="Add new printer name..." required>
            <button type="submit" name="add_printer" class="btn btn-primary">+ Add</button>
        </form>
        <ul class="lfp-list">
            <?php if (empty($printers)): ?>
                <li style="color: var(--text-muted); text-align: center; padding: 20px;">No printers added yet.</li>
            <?php else: ?>
                <?php foreach ($printers as $printer): ?>
                    <li class="lfp-list-item">
                        <span><?= htmlspecialchars($printer['name']) ?></span>
                        <form method="POST">
                            <input type="hidden" name="printer_id" value="<?= $printer['id'] ?>">
                            <button type="submit" name="delete_printer" class="btn-delete">🗑</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>

    <div class="lfp-card">
        <div class="lfp-header"><h2>🧪 Test Rounds</h2></div>
        <form method="POST" class="lfp-input-group">
            <input type="text" name="round_name" placeholder="Add new test round..." required>
            <button type="submit" name="add_round" class="btn btn-primary">+ Add</button>
        </form>
        <ul class="lfp-list">
            <?php if (empty($test_rounds)): ?>
                <li style="color: var(--text-muted); text-align: center; padding: 20px;">No test rounds added yet.</li>
            <?php else: ?>
                <?php foreach ($test_rounds as $round): ?>
                    <li class="lfp-list-item">
                        <span><?= htmlspecialchars($round['name']) ?></span>
                        <form method="POST">
                            <input type="hidden" name="round_id" value="<?= $round['id'] ?>">
                            <button type="submit" name="delete_round" class="btn-delete">🗑</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</div>