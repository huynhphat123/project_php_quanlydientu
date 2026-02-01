-- Migration: drop parent_id column from categories
-- Run this in your database (phpMyAdmin or mysql client)
ALTER TABLE categories
  DROP COLUMN parent_id;
