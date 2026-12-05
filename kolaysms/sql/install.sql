CREATE TABLE IF NOT EXISTS `PREFIX_kolaysms_log` (
  `id_kolaysms_log` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `phone` VARCHAR(32) NOT NULL DEFAULT '',
  `status` VARCHAR(16) NOT NULL DEFAULT '',
  `context` VARCHAR(64) NOT NULL DEFAULT '',
  `message` TEXT,
  `message_id` VARCHAR(64) NOT NULL DEFAULT '',
  `error` TEXT,
  `date_add` DATETIME NOT NULL,
  PRIMARY KEY (`id_kolaysms_log`)
) ENGINE=ENGINE_TYPE DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
