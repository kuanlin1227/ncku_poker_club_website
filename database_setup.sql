-- database_setup.sql - 資料庫建立腳本

-- 建立資料庫
CREATE DATABASE IF NOT EXISTS if0_39985488_ncku_poker_club CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 使用資料庫
USE if0_39985488_ncku_poker_club;

-- 建立玩家資料表
CREATE TABLE players (
    id INT AUTO_INCREMENT PRIMARY KEY,
    player_name VARCHAR(100) NOT NULL COMMENT '玩家姓名',
    pokerfans_id VARCHAR(50) UNIQUE NOT NULL COMMENT 'Pokerfans ID',
    score DECIMAL(10,2) DEFAULT 0.00 COMMENT '積分',
    total_session INT DEFAULT 0 COMMENT '場次',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '建立時間',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新時間'
) ENGINE=InnoDB COMMENT='玩家資料表';

-- 建立索引以提升查詢效能
-- CREATE INDEX idx_score ON players(score DESC);
-- CREATE INDEX idx_rank ON players(rank_position);
-- CREATE INDEX idx_name ON players(name);
-- CREATE INDEX idx_pokerfans_id ON players(pokerfans_id);

-- -- 建立積分異動紀錄表（選用）
-- CREATE TABLE score_history (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     player_id INT NOT NULL,
--     old_score DECIMAL(10,2) NOT NULL COMMENT '舊積分',
--     new_score DECIMAL(10,2) NOT NULL COMMENT '新積分',
--     score_change DECIMAL(10,2) NOT NULL COMMENT '積分變動',
--     reason VARCHAR(255) DEFAULT '手動調整' COMMENT '變動原因',
--     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '變動時間',
--     FOREIGN KEY (player_id) REFERENCES players(id) ON DELETE CASCADE
-- ) ENGINE=InnoDB COMMENT='積分異動紀錄表';

-- 插入測試資料
INSERT INTO players (player_name, pokerfans_id, score, total_session) VALUES
('王小明', '342127', 461.17, 1);
INSERT INTO players (player_name, pokerfans_id, score, total_session) VALUES
('李四', '342128', 350.00, 2);

-- 建立更新排名的預存程序
DELIMITER //
BEGIN
-- 查詢排行榜時即時計算排名
SELECT 
    id,
    player_name,
    pokerfans_id,
    score,
    total_session,
    ROW_NUMBER() OVER (ORDER BY score DESC) as rank_position
FROM players
ORDER BY score DESC;
END //
DELIMITER ;

-- 執行一次排名更新
-- CALL UpdatePlayerRanks();

-- -- 建立觸發器：當積分更新時自動記錄到歷史表
-- DELIMITER //
-- CREATE TRIGGER score_update_trigger 
-- AFTER UPDATE ON players
-- FOR EACH ROW
-- BEGIN
--     IF OLD.score != NEW.score THEN
--         INSERT INTO score_history (player_id, old_score, new_score, score_change)
--         VALUES (NEW.id, OLD.score, NEW.score, NEW.score - OLD.score);
        
--         -- 更新所有玩家排名
--         CALL UpdatePlayerRanks();
--     END IF;
-- END //
-- DELIMITER ;

CREATE TABLE IF NOT EXISTS game_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    player_id INT NOT NULL COMMENT '玩家ID',
    pokerfans_id VARCHAR(50) NOT NULL COMMENT 'Pokerfans ID',
    session_date DATE NOT NULL COMMENT '場次日期',
    tournament_name VARCHAR(100) COMMENT '賽事名稱',
    rank_info VARCHAR(50) COMMENT '排名資訊 (例: 1/12)',
    prize_money DECIMAL(10,2) DEFAULT 0.00 COMMENT '獎金',
    ko_score DECIMAL(10,2) DEFAULT 0.00 COMMENT '積分',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '建立時間',
    FOREIGN KEY (player_id) REFERENCES players(id) ON DELETE CASCADE,
    INDEX idx_pokerfans_id (pokerfans_id),
    INDEX idx_session_date (session_date DESC)
) ENGINE=InnoDB COMMENT='場次記錄表';