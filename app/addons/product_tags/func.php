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
 * Получить список всех бирок
 *
 * @param array $params Параметры фильтрации
 * @param int $items_per_page Количество элементов на странице
 * @param string $lang_code Код языка
 * @return array Массив с бирками и параметрами пагинации
 */
function fn_product_tags_get_tags($params = array(), $items_per_page = 0, $lang_code = CART_LANGUAGE)
{
    $default_params = array(
        'page' => 1,
        'items_per_page' => $items_per_page,
        'status' => 'A',
    );

    $params = array_merge($default_params, $params);

    $fields = array(
        'pt.tag_id',
        'pt.status',
        'pt.length',
        'pt.width',
        'pt.material',
        'pt.shape',
        'pt.timestamp',
        'ptd.name',
        'ptd.description',
    );

    $join = db_quote(
        " LEFT JOIN ?:product_tags_descriptions AS ptd ON ptd.tag_id = pt.tag_id AND ptd.lang_code = ?s",
        $lang_code
    );

    $condition = '';

    if (!empty($params['status'])) {
        $condition .= db_quote(" AND pt.status = ?s", $params['status']);
    }

    if (!empty($params['tag_id'])) {
        $condition .= db_quote(" AND pt.tag_id = ?i", $params['tag_id']);
    }

    $sorting = db_quote(" ORDER BY pt.tag_id DESC");

    $limit = '';
    if (!empty($params['items_per_page'])) {
        $params['total_items'] = db_get_field(
            "SELECT COUNT(*) FROM ?:product_tags AS pt WHERE 1 ?p",
            $condition
        );
        $limit = db_paginate($params['page'], $params['items_per_page'], $params['total_items']);
    }

    $tags = db_get_hash_array(
        "SELECT " . implode(', ', $fields) . " FROM ?:product_tags AS pt ?p WHERE 1 ?p ?p ?p",
        'tag_id',
        $join,
        $condition,
        $sorting,
        $limit
    );

    // Загружаем изображения для каждой бирки
    foreach ($tags as $tag_id => &$tag) {
        $tag['main_pair'] = fn_get_image_pairs($tag_id, 'product_tag', 'M', true, true, $lang_code);
    }

    return array($tags, $params);
}

/**
 * Получить данные одной бирки
 *
 * @param int $tag_id ID бирки
 * @param string $lang_code Код языка
 * @return array|false Данные бирки или false
 */
function fn_product_tags_get_tag_data($tag_id, $lang_code = CART_LANGUAGE)
{
    $tag = db_get_row(
        "SELECT pt.*, ptd.name, ptd.description "
        . "FROM ?:product_tags AS pt "
        . "LEFT JOIN ?:product_tags_descriptions AS ptd ON ptd.tag_id = pt.tag_id AND ptd.lang_code = ?s "
        . "WHERE pt.tag_id = ?i",
        $lang_code,
        $tag_id
    );

    if (!empty($tag)) {
        $tag['main_pair'] = fn_get_image_pairs($tag_id, 'product_tag', 'M', true, true, $lang_code);
    }

    return $tag;
}

/**
 * Обновить или создать бирку
 *
 * @param array $tag_data Данные бирки
 * @param int $tag_id ID бирки (0 для создания новой)
 * @param string $lang_code Код языка
 * @return int ID бирки
 */
function fn_product_tags_update_tag($tag_data, $tag_id = 0, $lang_code = CART_LANGUAGE)
{
    if (empty($tag_id)) {
        $tag_data['timestamp'] = TIME;
        $tag_id = db_query("INSERT INTO ?:product_tags ?e", $tag_data);
    } else {
        db_query("UPDATE ?:product_tags SET ?u WHERE tag_id = ?i", $tag_data, $tag_id);
    }

    // Обновляем описания
    if (!empty($tag_data['name']) || !empty($tag_data['description'])) {
        $description_data = array(
            'name' => isset($tag_data['name']) ? $tag_data['name'] : '',
            'description' => isset($tag_data['description']) ? $tag_data['description'] : '',
        );

        db_query(
            "REPLACE INTO ?:product_tags_descriptions ?e",
            array_merge($description_data, array(
                'tag_id' => $tag_id,
                'lang_code' => $lang_code
            ))
        );
    }

    // Обработка загрузки изображения
    if (!empty($tag_data['main_pair'])) {
        fn_attach_image_pairs('product_tag', $tag_id, $tag_data['main_pair'], $lang_code);
    }

    return $tag_id;
}

/**
 * Удалить бирку
 *
 * @param int $tag_id ID бирки
 * @return bool Успешность операции
 */
function fn_product_tags_delete_tag($tag_id)
{
    if (empty($tag_id)) {
        return false;
    }

    db_query("DELETE FROM ?:product_tags WHERE tag_id = ?i", $tag_id);
    db_query("DELETE FROM ?:product_tags_descriptions WHERE tag_id = ?i", $tag_id);
    db_query("DELETE FROM ?:product_tag_links WHERE tag_id = ?i", $tag_id);
    
    // Удаляем изображения
    fn_delete_image_pairs($tag_id, 'product_tag');

    return true;
}

/**
 * Получить список материалов для бирок
 *
 * @return array Массив материалов
 */
function fn_product_tags_get_materials()
{
    return array(
        'leather' => __('product_tags.material_leather'),
        'plastic' => __('product_tags.material_plastic'),
        'cardboard' => __('product_tags.material_cardboard'),
        'glass' => __('product_tags.material_glass'),
        'metal' => __('product_tags.material_metal'),
        'wood' => __('product_tags.material_wood'),
    );
}

/**
 * Получить список форм для бирок
 *
 * @return array Массив форм
 */
function fn_product_tags_get_shapes()
{
    return array(
        'rectangle' => __('product_tags.shape_rectangle'),
        'ellipse' => __('product_tags.shape_ellipse'),
        'star' => __('product_tags.shape_star'),
        'ball' => __('product_tags.shape_ball'),
        'triangle' => __('product_tags.shape_triangle'),
        'heart' => __('product_tags.shape_heart'),
    );
}

/**
 * Получить бирки для конкретного товара
 *
 * @param int $product_id ID товара
 * @param string $lang_code Код языка
 * @return array Массив доступных бирок
 */
function fn_product_tags_get_product_tags($product_id, $lang_code = CART_LANGUAGE)
{
    // Проверяем, разрешены ли бирки для этого товара
    $allow_tags = db_get_field(
        "SELECT allow_product_tags FROM ?:products WHERE product_id = ?i",
        $product_id
    );

    if ($allow_tags != 'Y') {
        return array();
    }

    // Получаем все активные бирки
    list($tags, ) = fn_product_tags_get_tags(array('status' => 'A'), 0, $lang_code);

    return $tags;
}

/**
 * Сохранить выбранную бирку в заказе
 *
 * @param int $order_id ID заказа
 * @param int $product_id ID товара
 * @param int $tag_id ID бирки
 * @return bool Успешность операции
 */
function fn_product_tags_save_order_tag($order_id, $product_id, $tag_id)
{
    if (empty($order_id) || empty($product_id) || empty($tag_id)) {
        return false;
    }

    $tag_data = fn_product_tags_get_tag_data($tag_id);
    
    if (empty($tag_data)) {
        return false;
    }

    db_query(
        "INSERT INTO ?:order_product_tags SET ?e",
        array(
            'order_id' => $order_id,
            'product_id' => $product_id,
            'tag_id' => $tag_id,
            'tag_name' => $tag_data['name'],
            'tag_description' => $tag_data['description'],
            'length' => $tag_data['length'],
            'width' => $tag_data['width'],
            'material' => $tag_data['material'],
            'shape' => $tag_data['shape'],
        )
    );

    return true;
}

/**
 * Получить бирки из заказа
 *
 * @param int $order_id ID заказа
 * @return array Массив бирок в заказе
 */
function fn_product_tags_get_order_tags($order_id)
{
    return db_get_hash_array(
        "SELECT * FROM ?:order_product_tags WHERE order_id = ?i",
        'product_id',
        $order_id
    );
}
