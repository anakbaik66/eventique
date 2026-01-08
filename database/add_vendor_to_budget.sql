-- Add vendor_id field to budget table to track which vendor is responsible for each expense

-- Add vendor_id field to budget table
ALTER TABLE `budget` ADD COLUMN `vendor_id` INT(11) DEFAULT NULL AFTER `event_id`;

-- Add foreign key constraint for vendor_id
ALTER TABLE `budget` ADD CONSTRAINT `budget_vendor_fk` 
FOREIGN KEY (`vendor_id`) REFERENCES `vendor` (`vendor_id`) ON DELETE SET NULL;

-- Add index for better performance
CREATE INDEX `idx_budget_vendor` ON `budget` (`vendor_id`);
CREATE INDEX `idx_budget_event_vendor` ON `budget` (`event_id`, `vendor_id`);

-- Show updated budget table structure
DESCRIBE `budget`;