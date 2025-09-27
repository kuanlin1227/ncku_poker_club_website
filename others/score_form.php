<?php
// components/score_form.php - 積分調整表單組件
?>
<style>
    .score-input:focus {
        border-color: #2196F3;
        box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
    }

    .score-submit-button {
        width: 100%;
        padding: 15px;
        background-color: #2196F3;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
    }

    .score-submit-button:hover {
        background-color: #1976D2;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .score-hint {
        font-size: 14px;
        color: #666;
        margin-top: 5px;
        font-style: italic;
    }

    .score-result {
        background-color: #e3f2fd;
        color: #1565c0;
        border-left: 4px solid #2196F3;
    }

    .player-suggestion {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        max-height: 200px;
        overflow-y: auto;
        margin-top: 5px;
        display: none;
    }

    .player-suggestion.show {
        display: block;
    }

    .player-item {
        padding: 10px;
        cursor: pointer;
        border-bottom: 1px solid #dee2e6;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .player-item:hover {
        background-color: #e9ecef;
    }

    .player-item:last-child {
        border-bottom: none;
    }

    .player-info {
        display: flex;
        flex-direction: column;
        text-align: left;
    }

    .player-name-suggest {
        font-weight: bold;
        color: #333;
    }

    .player-details {
        font-size: 12px;
        color: #666;
    }

    .current-score {
        font-weight: bold;
        color: #2196F3;
    }
</style>

<div class="form-container">
    <div class="form-title">🎯 積分調整</div>

    <!-- 顯示目前的玩家排行榜簡要資訊 -->
    <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <h4 style="margin-bottom: 10px; color: #333;">📊 目前排行榜前5名：</h4>
        <?php
        try {
            $topPlayers = getAllPlayers();
            $topPlayers = array_slice($topPlayers, 0, 5); // 只顯示前5名
        
            if (!empty($topPlayers)) {
                foreach ($topPlayers as $player) {
                    echo "<div style='display: flex; justify-content: space-between; margin-bottom: 5px; padding: 5px; background: white; border-radius: 4px;'>";
                    echo "<span>" . (isset($player['rank_icon']) ? $player['rank_icon'] : '') . " " . htmlspecialchars($player['name']) . "</span>";
                    echo "<span style='color: #2196F3; font-weight: bold;'>" . htmlspecialchars($player['score']) . "</span>";
                    echo "</div>";
                }
            }
        } catch (Exception $e) {
            echo "<div style='color: #f44336;'>無法載入排行榜資料</div>";
        }
        ?>
    </div>

    <form method="POST" id="scoreForm">
        <div class="form-group">
            <label class="form-label" for="playerName">玩家姓名</label>
            <div style="position: relative;">
                <input type="text" id="playerName" name="playerName" class="form-input score-input"
                    placeholder="請輸入玩家姓名" required autocomplete="off" oninput="searchPlayers(this.value)"
                    value="<?php echo isset($_POST['playerName']) ? htmlspecialchars($_POST['playerName']) : ''; ?>">
                <div id="playerSuggestions" class="player-suggestion"></div>
            </div>
            <div class="score-hint">
                🔍 輸入時會自動搜尋玩家姓名
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="scoreAdjustment">積分調整</label>
            <input type="number" id="scoreAdjustment" name="scoreAdjustment" class="form-input score-input"
                placeholder="輸入調整值（正數增加，負數減少）" step="0.01" min="-10000" max="10000" required
                value="<?php echo isset($_POST['scoreAdjustment']) ? htmlspecialchars($_POST['scoreAdjustment']) : ''; ?>">
            <div class="score-hint">
                💡 範例：+50（增加50分）、-20（減少20分）
            </div>
        </div>

        <button type="submit" name="adjustScore" class="score-submit-button">
            ⚡ 調整積分
        </button>
    </form>

    <!-- <div class="back-container">
        <a href="?" class="back-button">← 返回主頁</a>
    </div> -->
</div>

<!-- 積分調整結果顯示 -->
<?php if (!empty($scoreResult)): ?>
    <div class="result-container <?php echo strpos($scoreResult, '成功') !== false ? 'score-result' : 'result-error'; ?>">
        <?php echo $scoreResult; ?>
        <!-- <?php if (strpos($scoreResult, '成功') !== false): ?>
            <div style="margin-top: 10px;">
                <a href="?action=intro"
                    style="background: #4CAF50; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-size: 14px;">
                    📊 查看更新後排行榜
                </a>
            </div>
        <?php endif; ?> -->
    </div>
<?php endif; ?>

<script>
    // 玩家搜尋建議功能
    let searchTimeout;
    let allPlayers = [];

    // 載入所有玩家資料
    async function loadPlayers() {
        try {
            const response = await fetch('api/get_players.php');
            if (response.ok) {
                allPlayers = await response.json();
            }
        } catch (error) {
            console.log('無法載入玩家資料進行自動完成');
        }
    }

    function searchPlayers(query) {
        const suggestionsDiv = document.getElementById('playerSuggestions');

        // 清除之前的搜尋計時器
        clearTimeout(searchTimeout);

        if (query.length < 1) {
            suggestionsDiv.classList.remove('show');
            return;
        }

        // 延遲搜尋以避免過度請求
        searchTimeout = setTimeout(() => {
            // 使用 PHP 內建的玩家搜尋
            showPlayerSuggestions(query);
        }, 300);
    }

    function showPlayerSuggestions(query) {
        const suggestionsDiv = document.getElementById('playerSuggestions');

        // 模擬從伺服器搜尋玩家（實際上應該從後端API取得）
        <?php
        try {
            $allPlayers = getAllPlayers();
            echo "const phpPlayers = " . json_encode($allPlayers) . ";";
        } catch (Exception $e) {
            echo "const phpPlayers = [];";
        }
        ?>

        const matchedPlayers = phpPlayers.filter(player =>
            player.name.toLowerCase().includes(query.toLowerCase())
        ).slice(0, 5); // 最多顯示5個建議

        if (matchedPlayers.length > 0) {
            let html = '';
            matchedPlayers.forEach(player => {
                html += `
                <div class="player-item" onclick="selectPlayer('${player.name}', '${player.score}')">
                    <div class="player-info">
                        <div class="player-name-suggest">${player.name}</div>
                        <div class="player-details">ID: ${player.poker_id} | 排名: ${player.rank}</div>
                    </div>
                    <div class="current-score">${player.score}</div>
                </div>
            `;
            });
            suggestionsDiv.innerHTML = html;
            suggestionsDiv.classList.add('show');
        } else {
            suggestionsDiv.classList.remove('show');
        }
    }

    function selectPlayer(name, currentScore) {
        document.getElementById('playerName').value = name;
        document.getElementById('playerSuggestions').classList.remove('show');

        // 顯示玩家目前積分
        const hint = document.querySelector('#playerName').parentNode.nextElementSibling;
        hint.innerHTML = `✅ 選中玩家：${name}（目前積分：${currentScore}）`;
        hint.style.color = '#2196F3';

        // 焦點移到積分輸入框
        document.getElementById('scoreAdjustment').focus();
    }

    // 點擊其他地方時隱藏建議
    document.addEventListener('click', function (e) {
        if (!e.target.closest('#playerName') && !e.target.closest('#playerSuggestions')) {
            document.getElementById('playerSuggestions').classList.remove('show');
        }
    });

    // 表單提交確認
    document.getElementById('scoreForm').addEventListener('submit', function (e) {
        const playerName = document.getElementById('playerName').value;
        const scoreChange = document.getElementById('scoreAdjustment').value;

        if (!confirm(`確定要為玩家「${playerName}」調整積分 ${scoreChange} 嗎？`)) {
            e.preventDefault();
        }
    });
</script>