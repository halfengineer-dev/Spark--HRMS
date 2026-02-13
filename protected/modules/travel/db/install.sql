SET SQL_QUOTE_SHOW_CREATE = 1;
SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
-- -------------------------------------------
-- -------------------------------------------
-- START BACKUP
-- -------------------------------------------
-- --------------------------------------------
-- TABLE `tbl_travel_type`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_travel_type`;
CREATE TABLE IF NOT EXISTS `tbl_travel_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `state_id` int(11) NOT NULL COMMENT 'Pending,Active,Deleted',
  `type_id` int(11) DEFAULT NULL,
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `FK_travel_type_created_by_id` (`created_by_id`),
  CONSTRAINT `FK_travel_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- TABLE `tbl_travel_request`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_travel_request`;
CREATE TABLE IF NOT EXISTS `tbl_travel_request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `destination` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `travel_date` DATE NOT NULL,
  `return_date` DATE DEFAULT NULL,
  `mode` int(11) NOT NULL COMMENT 'Bus,Train,Flight,Car,Other',
  `employee_id` int(11) NOT NULL,
  `purpose` text COLLATE utf8mb4_unicode_ci,
  `conclusion` text COLLATE utf8mb4_unicode_ci,
  `state_id` int(11) NOT NULL COMMENT 'Pending,Approved,Rejected,Cancelled,Inreview,Complete,Deleted',
  `type_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`name`),
  INDEX(`destination`),
  INDEX(`travel_date`),
  INDEX(`return_date`),
  INDEX(`state_id`),
  INDEX(`created_on`),
  KEY `FK_travel_request_created_by_id` (`created_by_id`),
  KEY `FK_travel_request_employee_id` (`employee_id`),
  KEY `FK_travel_request_type_id` (`type_id`),
  CONSTRAINT `FK_travel_request_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_travel_type` (`id`),
  CONSTRAINT `FK_travel_request_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `FK_travel_request_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- TABLE `tbl_travel_route`
-- -------------------------------------------
DROP TABLE IF EXISTS `tbl_travel_route`;
CREATE TABLE IF NOT EXISTS `tbl_travel_route` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `destination` varchar(255) NOT NULL,
  `departure_date` datetime NOT NULL,
  `arrival_date` datetime DEFAULT NULL,
  `purpose` text COLLATE utf8mb4_unicode_ci,
  `conclusion` text COLLATE utf8mb4_unicode_ci,
  `mode` int(11) NOT NULL COMMENT 'Bus,Train,Flight,Car,Other',
  `request_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL COMMENT 'Pending,Approved,Rejected,Cancelled,Deleted',
  `type_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_travel_route_request_id` (`request_id`),
  KEY `FK_travel_route_created_by_id` (`created_by_id`),
  KEY `FK_travel_route_type_id` (`type_id`),
  CONSTRAINT `FK_travel_route_request_id` FOREIGN KEY (`request_id`) REFERENCES `tbl_travel_request` (`id`),
  CONSTRAINT `FK_travel_route_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `FK_travel_route_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_travel_type` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- tbl_travel_agenda
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `tbl_travel_agenda`;
CREATE TABLE IF NOT EXISTS `tbl_travel_agenda` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `request_id` int(11) NOT NULL,
  `route_id` int(11) DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` text COLLATE utf8mb4_unicode_ci,
  `file` INT DEFAULT NULL,
  `state_id` int(11) NOT NULL COMMENT 'Inactive,Active,Deleted',
  `type_id` int(11) NOT NULL COMMENT 'Technical,Commericial,Other',
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_travel_agenda_request_id` (`request_id`),
  KEY `FK_travel_agenda_route_id` (`route_id`),
  KEY `FK_travel_agenda_created_by_id` (`created_by_id`),
  CONSTRAINT `FK_travel_agenda_request_id` FOREIGN KEY (`request_id`) REFERENCES `tbl_travel_request` (`id`),
  CONSTRAINT `FK_travel_agenda_route_id` FOREIGN KEY (`route_id`) REFERENCES `tbl_travel_route` (`id`),
  CONSTRAINT `FK_travel_agenda_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- TABLE: tbl_travel_booking
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `tbl_travel_booking`;
CREATE TABLE IF NOT EXISTS `tbl_travel_booking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `provider_name` varchar(255) DEFAULT NULL COMMENT 'e.g. Emirates, Uber, Amtrak',
  `pnr` varchar(128) DEFAULT NULL,
  `seat_no` varchar(50) DEFAULT NULL,
  `file` int(11) DEFAULT NULL,
  `charges` decimal(10,2) DEFAULT '0.00',
  `extra_charges` decimal(10,2) DEFAULT '0.00',
  `currency_id` INT NOT NULL,
  `request_id` int(11) NOT NULL,
  `route_id` int(11) DEFAULT NULL,
  `mode` int(11) NOT NULL COMMENT 'Bus,Train,Flight,Car,Other',
  `state_id` int(11) NOT NULL COMMENT 'Pending,Approved,Rejected,Cancelled,Deleted',
  `type_id` int(11) NOT NULL COMMENT 'CompanyPaid, EmployeePaid, Pending',
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_travel_booking_request_id` (`request_id`),
  KEY `FK_travel_booking_route_id` (`route_id`),
  KEY `FK_travel_booking_currency_id` (`currency_id`),
  KEY `FK_travel_booking_created_by_id` (`created_by_id`),
  CONSTRAINT `FK_travel_booking_request_id` FOREIGN KEY (`request_id`) REFERENCES `tbl_travel_request` (`id`),
  CONSTRAINT `FK_travel_booking_route_id` FOREIGN KEY (`route_id`) REFERENCES `tbl_travel_route` (`id`),
  CONSTRAINT `FK_travel_booking_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_finance_currency` (`id`),
   CONSTRAINT `FK_travel_booking_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------
-- TABLE: tbl_travel_accomodation 
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `tbl_travel_accomodation`;
CREATE TABLE IF NOT EXISTS `tbl_travel_accomodation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `check_in` datetime NOT NULL,
  `check_out` datetime DEFAULT NULL,
  `confirmation_no` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `charges` decimal(10,2) DEFAULT '0.00',
  `extra_charges` decimal(10,2) DEFAULT '0.00',
  `file` INT DEFAULT NULL,
  `request_id` int(11) NOT NULL,
  `route_id` int(11) DEFAULT NULL,
  `currency_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1' COMMENT 'Planned,Approved,Confirmed, Cancelled,Deleted',
  `type_id` int(11) NOT NULL COMMENT 'CompanyPaid, EmployeePai, Pending',
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
   KEY `FK_travel_accomodation_request_id` (`request_id`),
  KEY `FK_travel_accomodation_route_id` (`route_id`),
  KEY `FK_travel_accomodation_currency_id` (`currency_id`),
  KEY `FK_travel_accomodation_created_by_id` (`created_by_id`),
  CONSTRAINT `FK_travel_accomodation_request_id` FOREIGN KEY (`request_id`) REFERENCES `tbl_travel_request` (`id`),
  CONSTRAINT `FK_travel_accomodation_route_id` FOREIGN KEY (`route_id`) REFERENCES `tbl_travel_route` (`id`),
  CONSTRAINT `FK_travel_accomodation_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_finance_currency` (`id`),
   CONSTRAINT `FK_travel_accomodation_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- ---------------------------------------------------------
-- tbl_travel_event 
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `tbl_travel_event`;
CREATE TABLE IF NOT EXISTS `tbl_travel_event` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `confirmation_no` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purpose` text COLLATE utf8mb4_unicode_ci,
  `conclusion` text COLLATE utf8mb4_unicode_ci,
  `charges` decimal(10,2) DEFAULT '0.00',
  `extra_charges` decimal(10,2) DEFAULT '0.00',
  `file` INT DEFAULT NULL,
  `request_id` int(11) NOT NULL,
  `route_id` int(11) DEFAULT NULL,
  `currency_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '1' COMMENT 'Planned,Approved,Confirmed, Cancelled,Deleted',
  `type_id` int(11) NOT NULL COMMENT 'CompanyPaid, EmployeePaid, Pending',
  `created_on` datetime NOT NULL,
  `updated_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_travel_event_request_id` (`request_id`),
  KEY `FK_travel_event_route_id` (`route_id`),
  KEY `FK_travel_event_currency_id` (`currency_id`),
  KEY `FK_travel_event_created_by_id` (`created_by_id`),
  CONSTRAINT `FK_travel_event_request_id` FOREIGN KEY (`request_id`) REFERENCES `tbl_travel_request` (`id`),
  CONSTRAINT `FK_travel_event_route_id` FOREIGN KEY (`route_id`) REFERENCES `tbl_travel_route` (`id`),
  CONSTRAINT `FK_travel_event_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_finance_currency` (`id`),
   CONSTRAINT `FK_travel_event_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------
-- TABLE: tbl_travel_expense (extra expense after travel or before travel)
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `tbl_travel_expense`;
CREATE TABLE IF NOT EXISTS `tbl_travel_expense` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `file` INT DEFAULT NULL,
  `mode` int(11) DEFAULT NULL COMMENT 'Before, After',
  `currency_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `route_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL COMMENT 'Requested, Approved, Cancelled, Rejected,Deleted',
  `type_id` int(11) NOT NULL COMMENT 'CompanyPaid, EmployeePaid, Pending',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_travel_expense_request_id` (`request_id`),
  KEY `FK_travel_expense_route_id` (`route_id`),
  KEY `FK_travel_expense_currency_id` (`currency_id`),
  KEY `FK_travel_expense_created_by_id` (`created_by_id`),
  CONSTRAINT `FK_travel_expense_request_id` FOREIGN KEY (`request_id`) REFERENCES `tbl_travel_request` (`id`),
  CONSTRAINT `FK_travel_expense_route_id` FOREIGN KEY (`route_id`) REFERENCES `tbl_travel_route` (`id`),
  CONSTRAINT `FK_travel_expense_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_finance_currency` (`id`),
  CONSTRAINT `FK_travel_expense_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ---------------------------------------------------------
-- tbl_travel_participant
-- ---------------------------------------------------------
DROP TABLE IF EXISTS `tbl_travel_participant`;
CREATE TABLE IF NOT EXISTS `tbl_travel_participant` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(256) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` text COLLATE utf8mb4_unicode_ci,
  `request_id` int(11) NOT NULL,
  `route_id` int(11) DEFAULT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `state_id` int(11) NOT NULL COMMENT 'Requested, Approved, Cancelled, Rejected,Deleted',
  `type_id` int(11) NOT NULL COMMENT 'PrimaryTraveller, CoTraveller, ReportingManager,Guest,Staff',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_travel_participant_request_id` (`request_id`),
  KEY `FK_travel_participant_route_id` (`route_id`),
  KEY `FK_travel_participant_employee_id` (`employee_id`),
  KEY `FK_travel_participant_created_by_id` (`created_by_id`),
  CONSTRAINT `FK_travel_participant_request_id` FOREIGN KEY (`request_id`) REFERENCES `tbl_travel_request` (`id`),
  CONSTRAINT `FK_travel_participant_route_id` FOREIGN KEY (`route_id`) REFERENCES `tbl_travel_route` (`id`),
  CONSTRAINT `FK_travel_participant_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`),
  CONSTRAINT `FK_travel_participant_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

-- -------------------------------------------
-- -------------------------------------------
-- END BACKUP
-- -------------------------------------------

