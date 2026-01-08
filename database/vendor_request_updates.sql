-- Vendor Request System Updates for Eventique Database
-- Add request_id field to review_vendor table for linking reviews to specific requests

-- Add request_id field to review_vendor table
ALTER TABLE `review_vendor` ADD COLUMN `request_id` INT(11) DEFAULT NULL AFTER `vendor_id`;

-- Add foreign key constraint for request_id
ALTER TABLE `review_vendor` ADD CONSTRAINT `review_vendor_ibfk_3` 
FOREIGN KEY (`request_id`) REFERENCES `vendor_requests` (`request_id`) ON DELETE SET NULL;

-- Create index for better performance
CREATE INDEX `idx_vendor_requests_status` ON `vendor_requests` (`status_request`);
CREATE INDEX `idx_vendor_requests_vendor` ON `vendor_requests` (`vendor_id`, `status_request`);
CREATE INDEX `idx_vendor_requests_user` ON `vendor_requests` (`user_id`, `status_request`);
CREATE INDEX `idx_review_vendor_rating` ON `review_vendor` (`vendor_id`, `rating`);

-- Insert sample vendor with WhatsApp for testing
UPDATE `vendor` SET `whatsapp` = '6281234567890' WHERE `vendor_id` = 1;
UPDATE `vendor` SET `whatsapp` = '6289876543210' WHERE `vendor_id` = 2;