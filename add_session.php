<?php
// add_session_page.php - 新增場次頁面
require_once 'config/database.php';
require_once 'includes/admin_check.php';
require_once 'handlers/session_handler.php';

// 檢查管理員權限
requireAdmin();

// 引入頁面標題
require_once 'includes/header.php';
?>

<!-- 新增場次表單 -->
<div class="form-container">
    <h2 class="form-title">📝 新增場次記錄</h2>

    <?php if (!empty($sessionResult)): ?>
        <div
            class="result-container <?php echo strpos($sessionResult, '✅') !== false ? 'result-success' : 'result-error'; ?>">
            <?php echo $sessionResult; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label class="form-label">Pokerfans ID *</label>
            <input type="text" name="pokerfansId" class="form-input" placeholder="請輸入 Pokerfans ID" required
                value="<?php echo isset($_POST['pokerfansId']) ? htmlspecialchars($_POST['pokerfansId']) : ''; ?>">
        </div>

        <div class="form-group">
            <label class="form-label">場次日期 *</label>
            <input type="date" name="sessionDate" class="form-input" required
                value="<?php echo isset($_POST['sessionDate']) ? $_POST['sessionDate'] : date('Y-m-d'); ?>">
        </div>

        <div class="form-group">
            <label class="form-label">賽事名稱 *</label>
            <input type="text" name="tournamentName" class="form-input" placeholder="例：3400-4" required
                value="<?php echo isset($_POST['tournamentName']) ? htmlspecialchars($_POST['tournamentName']) : ''; ?>">
        </div>

        <div class="form-group">
            <label class="form-label">排名資訊 *</label>
            <input type="text" name="rankInfo" class="form-input" placeholder="例：1/12" required
                value="<?php echo isset($_POST['rankInfo']) ? htmlspecialchars($_POST['rankInfo']) : ''; ?>">
        </div>

        <div class="form-group">
            <label class="form-label">獎金</label>
            <input type="number" step="0.01" name="prizeMoney" class="form-input" placeholder="0.00" value="0">
        </div>

        <div class="form-group">
            <label class="form-label">積分 *</label>
            <input type="number" step="0.01" name="koScore" class="form-input" placeholder="0.00" required value="0">
        </div>

        <button type="submit" name="addSession" class="submit-button">
            提交場次記錄
        </button>
    </form>

    <div class="back-container">
        <a href="index.php" class="back-button">← 返回主頁</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>