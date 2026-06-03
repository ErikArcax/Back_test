-- Таблица заявок (выполнить в базе applications_db):
-- psql -U postgres -d applications_db -f sql/02_create_table.sql

CREATE TABLE IF NOT EXISTS applications (
    id         SERIAL PRIMARY KEY,
    name       VARCHAR(255) NOT NULL,
    email      VARCHAR(255) NOT NULL,
    phone      VARCHAR(50)  NOT NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_applications_created_at
    ON applications (created_at);

COMMENT ON TABLE applications IS 'Заявки с формы на сайте';
COMMENT ON COLUMN applications.created_at IS 'Время отправки; проверка дубликата за 5 минут';
