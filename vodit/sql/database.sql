-- ============================================================
--  ИНФОРМАЦИОННАЯ СИСТЕМА "Водить.РФ"
--  Запись на курсы вождения речного транспорта
--  СУБД: MySQL 5.7+/8.0  |  Кодировка: utf8mb4
-- ============================================================

DROP DATABASE IF EXISTS vodit_rf;
CREATE DATABASE vodit_rf CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vodit_rf;

-- ------------------------------------------------------------
--  Таблица: users (пользователи)
-- ------------------------------------------------------------
CREATE TABLE users (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    login        VARCHAR(50)  NOT NULL UNIQUE,        -- латиница+цифры, >=6
    password     VARCHAR(255) NOT NULL,               -- хеш (password_hash)
    full_name    VARCHAR(150) NOT NULL,               -- ФИО
    birth_date   DATE         NOT NULL,               -- дата рождения
    phone        VARCHAR(20)  NOT NULL,               -- контактный телефон
    email        VARCHAR(120) NOT NULL,               -- e-mail
    created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  Таблица: transport_types (виды транспорта) — справочник
-- ------------------------------------------------------------
CREATE TABLE transport_types (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

INSERT INTO transport_types (name) VALUES
    ('Катер'),
    ('Круизный лайнер'),
    ('Яхта');

-- ------------------------------------------------------------
--  Таблица: applications (заявки на обучение)
--  Связь: users 1 -- N applications,  transport_types 1 -- N applications
-- ------------------------------------------------------------
CREATE TABLE applications (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT NOT NULL,
    transport_id  INT NOT NULL,
    start_date    DATE NOT NULL,                       -- желаемая дата старта
    payment_type  ENUM('Наличные','Картой','Безналичный расчёт') NOT NULL,
    status        ENUM('Новая','Идет обучение','Обучение завершено')
                  NOT NULL DEFAULT 'Новая',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_app_user
        FOREIGN KEY (user_id)      REFERENCES users(id)           ON DELETE CASCADE,
    CONSTRAINT fk_app_transport
        FOREIGN KEY (transport_id) REFERENCES transport_types(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  Таблица: reviews (отзывы)
--  Отзыв можно оставить только после смены статуса администратором.
--  Связь: applications 1 -- 1 reviews (один отзыв на заявку)
-- ------------------------------------------------------------
CREATE TABLE reviews (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    application_id  INT NOT NULL UNIQUE,
    user_id         INT NOT NULL,
    rating          TINYINT NOT NULL,                  -- 1..5
    comment         TEXT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rev_app
        FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    CONSTRAINT fk_rev_user
        FOREIGN KEY (user_id)        REFERENCES users(id)        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  Демонстрационные данные
-- ------------------------------------------------------------
-- Пароль для demo-пользователя: "parol123" (хеш сгенерирован password_hash)
INSERT INTO users (login, password, full_name, birth_date, phone, email) VALUES
('ivanov01', '$2y$10$G8AJZ/O9FVjpv3wCrYgv..dNBAPgD7jRRuaI5Na/bdDQwIsPWw8bS',
 'Иванов Иван Иванович', '1995-06-15', '+79001234567', 'ivanov@mail.ru');
