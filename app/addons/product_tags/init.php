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

fn_register_hooks(
    // Витрина: подгружаем бирки в данные товара (страница товара, быстрый просмотр, AJAX-перезагрузка опций)
    'get_product_data_post',
    'gather_additional_product_data_post',
    // Корзина: проверяем выбранную бирку и сохраняем её снимок в extra товара
    'pre_add_to_cart',
    // Один товар с разными бирками — разные позиции корзины
    'generate_cart_id'
);
