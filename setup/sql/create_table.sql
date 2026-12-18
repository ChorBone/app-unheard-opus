BEGIN;

-- 1. ジャンルマスタ（setupで7行投入予定）
CREATE TABLE genres (
    id INTEGER PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE
);

-- 2. 時代（エポック）マスタ（setupで10行投入予定）
CREATE TABLE epochs (
    id INTEGER PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE
);

-- 3. 作曲家マスタ（setupで250行投入予定）
CREATE TABLE composers (
    id INTEGER PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    complete_name VARCHAR(100),
    birth VARCHAR(30),
    death VARCHAR(30),
    portrait TEXT
);

-- 4. プリセットテーブル（ランダム抽出の条件設定）
CREATE TABLE presets (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    genre_id INTEGER REFERENCES genres(id) ON DELETE SET NULL,
    epoch_id INTEGER REFERENCES epochs(id) ON DELETE SET NULL,
    name VARCHAR(100) NOT NULL,
    popularwork BOOLEAN NOT NULL DEFAULT FALSE,
    recommendedwork BOOLEAN NOT NULL DEFAULT FALSE,
    popularcomposer BOOLEAN NOT NULL DEFAULT FALSE,
    recommendedcomposer BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 5. 作品テーブル
CREATE TABLE works (
    id INTEGER PRIMARY KEY,
    composer_id INTEGER NOT NULL REFERENCES composers(id) ON DELETE RESTRICT,
    epoch_id INTEGER REFERENCES epochs(id) ON DELETE SET NULL,
    genre_id INTEGER REFERENCES genres(id) ON DELETE SET NULL,
    title VARCHAR(255) NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

COMMIT;