-- 2026-12-30: "Do you want us to print?" option on New order (customer panel).
-- Run once on the live database before uploading the changed files.
ALTER TABLE `order_temporary_data` ADD COLUMN `want_print` TINYINT(1) NOT NULL DEFAULT 0 AFTER `ai_tool`;
ALTER TABLE `orders` ADD COLUMN `want_print` TINYINT(1) NOT NULL DEFAULT 0 AFTER `ai_tool`;
