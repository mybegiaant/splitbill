-- =====================================================================
-- SplitBill - Skema database + data contoh
-- Import file ini melalui phpMyAdmin atau:
--   mysql -u root -p < database/splitbill.sql
-- =====================================================================

CREATE DATABASE IF NOT EXISTS splitbill
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE splitbill;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS item_members;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS members;
DROP TABLE IF EXISTS bill_sessions;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE bill_sessions (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    code            VARCHAR(16)  NOT NULL,
    tax_percent     DECIMAL(5, 2) NOT NULL DEFAULT 0.00,
    service_percent DECIMAL(5, 2) NOT NULL DEFAULT 0.00,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_bill_sessions_code (code)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

CREATE TABLE members (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    session_id INT UNSIGNED NOT NULL,
    name       VARCHAR(60)  NOT NULL,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    KEY idx_members_session (session_id, sort_order),
    CONSTRAINT fk_members_session
        FOREIGN KEY (session_id) REFERENCES bill_sessions (id)
        ON DELETE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

CREATE TABLE items (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    session_id INT UNSIGNED NOT NULL,
    name       VARCHAR(100) NOT NULL,
    price      INT UNSIGNED NOT NULL,
    quantity   SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    KEY idx_items_session (session_id, sort_order),
    CONSTRAINT fk_items_session
        FOREIGN KEY (session_id) REFERENCES bill_sessions (id)
        ON DELETE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

CREATE TABLE item_members (
    item_id   INT UNSIGNED NOT NULL,
    member_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (item_id, member_id),
    KEY idx_item_members_member (member_id),
    CONSTRAINT fk_item_members_item
        FOREIGN KEY (item_id) REFERENCES items (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_item_members_member
        FOREIGN KEY (member_id) REFERENCES members (id)
        ON DELETE CASCADE
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Data contoh: sesi DEMO1234
-- Bisa dibuka langsung di result.php?code=DEMO1234
-- ---------------------------------------------------------------------

INSERT INTO bill_sessions (id, code, tax_percent, service_percent)
VALUES (1, 'DEMO1234', 10.00, 5.00);

INSERT INTO members (id, session_id, name, sort_order) VALUES
    (1, 1, 'Andi',  1),
    (2, 1, 'Budi',  2),
    (3, 1, 'Citra', 3),
    (4, 1, 'Dewi',  4);

INSERT INTO items (id, session_id, name, price, quantity, sort_order) VALUES
    (1, 1, 'Nasi Goreng Spesial', 32000, 1, 1),
    (2, 1, 'Mie Ayam Bakso',      28000, 2, 2),
    (3, 1, 'Es Teh Manis',         8000, 4, 3),
    (4, 1, 'Ayam Bakar Madu',     35000, 1, 4);

INSERT INTO item_members (item_id, member_id) VALUES
    (1, 1), (1, 2),
    (2, 3), (2, 4),
    (3, 1), (3, 2), (3, 3), (3, 4),
    (4, 1), (4, 3);
