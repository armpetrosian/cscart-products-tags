<?php
/***************************************************************************
 *                                                                          *
 *   (c) 2024 Product Tags Module                                          *
 *                                                                          *
 ****************************************************************************
 * PLEASE READ THE FULL TEXT OF THE SOFTWARE LICENSE AGREEMENT IN THE      *
 * "copyright.txt" FILE PROVIDED WITH THIS DISTRIBUTION PACKAGE.           *
 ****************************************************************************/

use Tygh\Registry;

if (!defined('BOOTSTRAP')) { die('Access denied'); }

// Добавляем пункт меню в раздел "Товары"
$schema['top']['products']['items']['product_tags'] = array(
    'href' => 'product_tags.manage',
    'position' => 600,
    'subitems' => array(
        'manage' => array(
            'href' => 'product_tags.manage',
            'position' => 100
        ),
        'add' => array(
            'href' => 'product_tags.add',
            'position' => 200
        ),
    )
);

return $schema;
