<?php
// components/delete_confirm.php - 刪除確認對話框（後台專用版本）
?>

<?php if ($showDeleteConfirm && $playerToDelete): ?>
    <div class="delete-confirm-overlay">
        <div class="delete-confirm-dialog">
            <div class="delete-confirm-title">⚠️ 確認刪除</div>
            <div class="delete-confirm-message">
                您確定要刪除以下玩家嗎？<br><br>
                <strong>姓名：</strong><?php echo htmlspecialchars($playerToDelete['name']); ?><br>
                <strong>Pokerfans ID：</strong><?php echo htmlspecialchars($playerToDelete['poker_id']); ?><br>
                <strong>積分：</strong><?php echo htmlspecialchars($playerToDelete['score']); ?><br><br>
                <span style="color: #f44336; font-size: 14px;">
                    ⚠️ 此操作無法復原，相關的積分歷史記錄也會一併刪除！
                </span>
            </div>
            <div class="delete-confirm-buttons">
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="deleteId" value="<?php echo $playerToDelete['id']; ?>">
                    <input type="hidden" name="currentAction" value="<?php echo $_GET['action'] ?? 'manage'; ?>">
                    <?php if (!empty($_GET['search'])): ?>
                        <input type="hidden" name="returnSearch" value="<?php echo htmlspecialchars($_GET['search']); ?>">
                    <?php endif; ?>
                    <button type="submit" name="confirmDelete" class="confirm-btn">
                        確認刪除
                    </button>
                </form>
                <a href="?action=<?php echo $_GET['action'] ?? 'manage'; ?><?php echo !empty($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>"
                    class="cancel-btn">
                    取消
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- 刪除結果顯示 -->
<?php if (!empty($deleteResult)): ?>
    <div class="result-container <?php echo strpos($deleteResult, '成功') !== false ? 'result-success' : 'result-error'; ?>">
        <?php echo $deleteResult; ?>
    </div>
<?php endif; ?>