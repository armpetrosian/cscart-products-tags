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

// Обработка сохранения чекбокса "Разрешить использовать бирки"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if ($mode == 'update') {
        
        if (!empty($_REQUEST['product_data']['allow_product_tags'])) {
            $allow_tags = $_REQUEST['product_data']['allow_product_tags'];
            $product_id = !empty($_REQUEST['product_id']) ? $_REQUEST['product_id'] : 0;
            
            if ($product_id) {
                db_query(
                    "UPDATE ?:products SET allow_product_tags = ?s WHERE product_id = ?i",
                    $allow_tags,
                    $product_id
                );
            }
        }
    }
}
