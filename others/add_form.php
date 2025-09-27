<?php
// components/add_form.php - 簡化的新增表單組件
?>

<div class="form-container">
    <div class="form-title">新增玩家資料</div>
    <form method="POST">
        <div class="form-group">
            <label class="form-label" for="playerName">姓名</label>
            <input type="text" id="playerName" name="playerName" class="form-input" placeholder="請輸入玩家姓名" required
                value="<?php echo isset($_POST['playerName']) ? htmlspecialchars($_POST['playerName']) : ''; ?>">
        </div>

        <div class="form-group">
            <label class="form-label" for="playerScore">積分</label>
            <input type="number" id="playerScore" name="playerScore" class="form-input" placeholder="請輸入積分" step="0.01"
                required
                value="<?php echo isset($_POST['playerScore']) ? htmlspecialchars($_POST['playerScore']) : ''; ?>">
        </div>

        <button type="submit" name="addPlayer" class="submit-button">
            新增玩家
        </button>
    </form>

    <div class="back-container">
        <a href="?" class="back-button">← 返回主頁</a>
    </div>
</div>

<!-- 新增結果顯示 -->
<?php if (!empty($addResult)): ?>
    <div class="result-container <?php echo strpos($addResult, '成功') !== false ? 'result-success' : 'result-error'; ?>">
        <?php echo $addResult; ?>
    </div>
<?php endif; ?>