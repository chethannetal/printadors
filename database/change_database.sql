ALTER TABLE `customers` ADD `company_name` VARCHAR(100) NULL AFTER `email_id`;

ALTER TABLE `psub_category` ADD `price` FLOAT(10,2) NULL AFTER `slug`;



ALTER TABLE `customers` ADD `stripe_payment_intent_customer_id` VARCHAR(100) NULL AFTER `stripe_card_id`, 
ADD `stripe_payment_intent_customer_email` VARCHAR(100) NULL AFTER `stripe_payment_intent_customer_id`, 
ADD `stripe_payment_intent_card_id` VARCHAR(100) NULL AFTER `stripe_payment_intent_customer_email`;