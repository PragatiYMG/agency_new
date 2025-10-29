-- Add description column to categories table
ALTER TABLE `categories` ADD COLUMN `description` TEXT NULL AFTER `name`;

-- Add description column to subcategories table
ALTER TABLE `subcategories` ADD COLUMN `description` TEXT NULL AFTER `name`;
