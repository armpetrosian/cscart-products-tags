<?php
/***************************************************************************
 *                                                                          *
 *   (c) 2024 Product Tags Module                                          *
 *                                                                          *
 ****************************************************************************
 * PLEASE READ THE FULL TEXT OF THE SOFTWARE LICENSE AGREEMENT IN THE      *
 * "copyright.txt" FILE PROVIDED WITH THIS DISTRIBUTION PACKAGE.           *
 ****************************************************************************/

if (!defined('BOOTSTRAP')) { die('Access denied'); }

/** @var array $schema */

// Пункт «Товары → Бирки товаров». Раздел «Товары» находится в central, а не в top.
// Название пункта берётся из языковой переменной product_tags.
$schema['central']['products']['items']['product_tags'] = array(
    'href'     => 'product_tags.manage',
    'alt'      => 'product_tags.add,product_tags.update',
    'position' => 600,
);

return $schema;
