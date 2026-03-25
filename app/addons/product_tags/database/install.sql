-- Таблица для хранения бирок товаров
CREATE TABLE IF NOT EXISTS `?:product_tags` (
  `tag_id` mediumint(8) unsigned NOT NULL AUTO_INCREMENT,
  `status` char(1) NOT NULL DEFAULT 'A',
  `length` decimal(12,2) NOT NULL DEFAULT '0.00',
  `width` decimal(12,2) NOT NULL DEFAULT '0.00',
  `material` varchar(50) NOT NULL DEFAULT '',
  `shape` varchar(50) NOT NULL DEFAULT '',
  `timestamp` int(11) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`tag_id`),
  KEY `status` (`status`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- Таблица для хранения переводов названий и описаний бирок
CREATE TABLE IF NOT EXISTS `?:product_tags_descriptions` (
  `tag_id` mediumint(8) unsigned NOT NULL,
  `lang_code` char(2) NOT NULL DEFAULT '',
  `name` varchar(255) NOT NULL DEFAULT '',
  `description` mediumtext,
  PRIMARY KEY (`tag_id`, `lang_code`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- Таблица для связи товаров с бирками (если потребуется в будущем)
CREATE TABLE IF NOT EXISTS `?:product_tag_links` (
  `product_id` mediumint(8) unsigned NOT NULL,
  `tag_id` mediumint(8) unsigned NOT NULL,
  PRIMARY KEY (`product_id`, `tag_id`),
  KEY `tag_id` (`tag_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- Таблица для хранения выбранных бирок в заказах
CREATE TABLE IF NOT EXISTS `?:order_product_tags` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` mediumint(8) unsigned NOT NULL,
  `product_id` mediumint(8) unsigned NOT NULL,
  `tag_id` mediumint(8) unsigned NOT NULL,
  `tag_name` varchar(255) NOT NULL DEFAULT '',
  `tag_description` mediumtext,
  `length` decimal(12,2) NOT NULL DEFAULT '0.00',
  `width` decimal(12,2) NOT NULL DEFAULT '0.00',
  `material` varchar(50) NOT NULL DEFAULT '',
  `shape` varchar(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- Добавляем поле в таблицу товаров для разрешения использования бирок
ALTER TABLE `?:products` ADD COLUMN `allow_product_tags` char(1) NOT NULL DEFAULT 'N';
