-- Создание базы (выполнить один раз от суперпользователя postgres):
-- psql -U postgres -f sql/01_create_database.sql

CREATE DATABASE applications_db
    WITH ENCODING 'UTF8'
         TEMPLATE template0;
