-- -------------------------------------------
SET AUTOCOMMIT=0;
START TRANSACTION;
SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;

-- -------------------------------------------
-- TABLE `tbl_inventory_type`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_inventory_type`;
CREATE TABLE IF NOT EXISTS `tbl_inventory_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_inventory_type_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_inventory_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------
-- TABLE `tbl_inventory`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_inventory_item`;
CREATE TABLE IF NOT EXISTS `tbl_inventory_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `min_threshold` int(11) NOT NULL,
  `max_threshold` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `current_stock` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_inventory_item_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_inventory_item_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  KEY `fk_inventory_item_type_id` (`type_id`),
  CONSTRAINT `fk_inventory_item_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_inventory_type` (`id`)  
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_inventory_consume`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_inventory_consume`;
CREATE TABLE IF NOT EXISTS `tbl_inventory_consume` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inventory_item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_inventory_consume_inventory_id` (`inventory_item_id`),
  KEY `fk_inventory_consume_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_inventory_consume_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_inventory_consume_inventory_id` FOREIGN KEY (`inventory_item_id`) REFERENCES `tbl_inventory_item` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------
-- TABLE `tbl_inventory_order`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_inventory_order`;
CREATE TABLE IF NOT EXISTS `tbl_inventory_order` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `detail` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `inventory_item_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `expected_date` date DEFAULT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_inventory_order_inventory_id` (`inventory_item_id`),
  KEY `fk_inventory_order_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_inventory_order_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_inventory_order_inventory_id` FOREIGN KEY (`inventory_item_id`) REFERENCES `tbl_inventory_item` (`id`)

) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
COMMIT;
