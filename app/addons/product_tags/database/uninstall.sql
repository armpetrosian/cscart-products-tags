-- Удаление таблиц при деинсталляции модуля
DROP TABLE IF EXISTS `?:product_tags`;
DROP TABLE IF EXISTS `?:product_tags_descriptions`;
DROP TABLE IF EXISTS `?:product_tag_links`;
DROP TABLE IF EXISTS `?:order_product_tags`;

-- Удаление добавленного поля из таблицы товаров
ALTER TABLE `?:products` DROP COLUMN IF EXISTS `allow_product_tags`;
