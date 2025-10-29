-- Create software_categories table
CREATE TABLE IF NOT EXISTS `software_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `software_categories_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create software_subcategories table
CREATE TABLE IF NOT EXISTS `software_subcategories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `software_subcategories_category_id_foreign` (`category_id`),
  CONSTRAINT `software_subcategories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `software_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create software_products table
CREATE TABLE IF NOT EXISTS `software_products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `subcategory_id` bigint(20) unsigned DEFAULT NULL,
  `vendor` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `pricing_model` varchar(255) DEFAULT NULL,
  `features` json DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `software_products_category_id_foreign` (`category_id`),
  KEY `software_products_subcategory_id_foreign` (`subcategory_id`),
  CONSTRAINT `software_products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `software_categories` (`id`),
  CONSTRAINT `software_products_subcategory_id_foreign` FOREIGN KEY (`subcategory_id`) REFERENCES `software_subcategories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert some sample data
INSERT IGNORE INTO `software_categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Project Management', 'Tools for managing projects and teams', NOW(), NOW()),
(2, 'CRM', 'Customer Relationship Management software', NOW(), NOW()),
(3, 'Accounting', 'Financial and accounting software', NOW(), NOW()),
(4, 'HR', 'Human Resources management tools', NOW(), NOW()),
(5, 'Marketing', 'Marketing automation and analytics tools', NOW(), NOW());

INSERT IGNORE INTO `software_products` (`id`, `name`, `description`, `category_id`, `vendor`, `website`, `price`, `pricing_model`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Trello', 'Visual project management tool', 1, 'Atlassian', 'https://trello.com', 17.50, 'Monthly', 1, 1, NOW(), NOW()),
(2, 'Asana', 'Work management platform', 1, 'Asana', 'https://asana.com', 10.99, 'Monthly', 1, 1, NOW(), NOW()),
(3, 'HubSpot CRM', 'Free CRM with marketing tools', 2, 'HubSpot', 'https://hubspot.com', 0.00, 'Free', 1, 1, NOW(), NOW()),
(4, 'QuickBooks', 'Accounting and financial management', 3, 'Intuit', 'https://quickbooks.intuit.com', 15.00, 'Monthly', 1, 1, NOW(), NOW()),
(5, 'BambooHR', 'HR management software', 4, 'BambooHR', 'https://bamboohr.com', 8.95, 'Per user/month', 1, 1, NOW(), NOW()),
(6, 'Mailchimp', 'Email marketing platform', 5, 'Mailchimp', 'https://mailchimp.com', 9.99, 'Monthly', 1, 1, NOW(), NOW());