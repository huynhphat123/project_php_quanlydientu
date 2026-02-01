-- Migration: remove user_type and username columns from users table, and drop role table if exists
-- Run this in your database (phpMyAdmin or mysql client)

-- Drop `user_type` column if exists (MySQL 8+ supports IF EXISTS)
ALTER TABLE users
  DROP COLUMN IF EXISTS user_type;

-- Drop `username` column if exists
ALTER TABLE users
  DROP COLUMN IF EXISTS username;

-- If there is a separate `role` table (not the `role` column), drop it
DROP TABLE IF EXISTS role;

-- Note: If your MySQL version does not support DROP COLUMN IF EXISTS,
-- run the following checks in phpMyAdmin and drop the columns manually:
-- SHOW COLUMNS FROM users LIKE 'user_type';
-- SHOW COLUMNS FROM users LIKE 'username';

-- Always backup your database before running migrations.
