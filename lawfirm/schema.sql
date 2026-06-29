-- Схема БД для сайта юридической компании.
-- Можно импортировать вручную; db.php также создаёт эти таблицы автоматически.

CREATE TABLE IF NOT EXISTS leads (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    service     VARCHAR(255) NOT NULL,
    name        VARCHAR(255) NOT NULL,
    phone       VARCHAR(64)  NOT NULL,
    email       VARCHAR(255) NOT NULL,
    sent_to_crm TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reviews (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    author     VARCHAR(255) NOT NULL,
    position   VARCHAR(255) NULL,
    text       TEXT         NOT NULL,
    rating     TINYINT      NOT NULL DEFAULT 5,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
