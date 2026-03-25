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

// Добавляем бирки на страницу товара
if ($mode == 'view') {
    
    $product_id = !empty($_REQUEST['product_id']) ? $_REQUEST['product_id'] : 0;
    
    if ($product_id) {
        // Получаем доступные бирки для товара
        $product_tags = fn_product_tags_get_product_tags($product_id);
        
        if (!empty($product_tags)) {
            Tygh::$app['view']->assign('product_tags', $product_tags);
            Tygh::$app['view']->assign('materials_list', fn_product_tags_get_materials());
            Tygh::$app['view']->assign('shapes_list', fn_product_tags_get_shapes());
        }
    }
}
