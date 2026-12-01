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

// Права администраторов: просмотр — как у каталога, изменение — управление каталогом
$schema['product_tags'] = array(
    'permissions' => array('GET' => 'view_catalog', 'POST' => 'manage_catalog'),
);

// Переключение статуса бирки из списка (tools.update_status&table=product_tags)
$schema['tools']['modes']['update_status']['param_permissions']['table']['product_tags'] = 'manage_catalog';

return $schema;
