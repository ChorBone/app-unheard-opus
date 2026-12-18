BEGIN;

-- epochs テーブル（10件）
INSERT INTO epochs (id, name) VALUES
    (1, 'Medieval'),
    (2, 'Renaissance'),
    (3, 'Baroque'),
    (4, 'Classical'),
    (5, 'Early Romantic'),
    (6, 'Romantic'),
    (7, 'Late Romantic'),
    (8, '20th Century'),
    (9, 'Post-War')
ON CONFLICT (id) DO NOTHING;

-- genres テーブル（5件）
INSERT INTO genres (id, name) VALUES
    (1, 'Chamber'),
    (2, 'Keyboard'),
    (3, 'Orchestral'),
    (4, 'Stage'),
    (5, 'Vocal')
ON CONFLICT (id) DO NOTHING;

COMMIT;