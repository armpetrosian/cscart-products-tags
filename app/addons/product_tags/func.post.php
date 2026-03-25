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

/**
 * Хук для сохранения выбранной бирки при добавлении товара в корзину
 */
fn_register_hooks(
    'add_product_to_cart',
    'place_order'
);

/**
 * Обработчик хука add_product_to_cart
 * Сохраняет выбранную бирку в данных корзины
 */
function fn_product_tags_add_product_to_cart(&$product_data, &$cart, &$auth, &$update)
{
    if (!empty($product_data['product_tag_id'])) {
        // Сохраняем ID выбранной бирки в данных товара в корзине
        $cart['products'][$product_data['product_id']]['product_tag_id'] = $product_data['product_tag_id'];
        
        // Получаем данные бирки для отображения в корзине
        $tag_data = fn_product_tags_get_tag_data($product_data['product_tag_id']);
        if ($tag_data) {
            $cart['products'][$product_data['product_id']]['product_tag_data'] = $tag_data;
        }
    }
}

/**
 * Обработчик хука place_order
 * Сохраняет выбранные бирки в заказе
 */
function fn_product_tags_place_order(&$order_id, &$action, &$order_status, &$cart, &$auth)
{
    if ($action == 'save' && !empty($order_id) && !empty($cart['products'])) {
        foreach ($cart['products'] as $product_id => $product) {
            if (!empty($product['product_tag_id'])) {
                fn_product_tags_save_order_tag($order_id, $product_id, $product['product_tag_id']);
            }
        }
    }
}
