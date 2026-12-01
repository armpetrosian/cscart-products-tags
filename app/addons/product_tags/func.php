<?php
/***************************************************************************
 *                                                                          *
 *   (c) 2024 Product Tags Module                                          *
 *                                                                          *
 ****************************************************************************
 * PLEASE READ THE FULL TEXT OF THE SOFTWARE LICENSE AGREEMENT IN THE      *
 * "copyright.txt" FILE PROVIDED WITH THIS DISTRIBUTION PACKAGE.           *
 ****************************************************************************/

use Tygh\Languages\Languages;
use Tygh\Registry;

if (!defined('BOOTSTRAP')) { die('Access denied'); }

/** Тип объекта для изображений бирок */
define('PRODUCT_TAGS_IMAGE_TYPE', 'product_tag');

/** Имя поля загрузки изображения в форме редактирования бирки */
define('PRODUCT_TAGS_IMAGE_NAME', 'tag_main');

/** Максимальное значение длины/ширины (ограничение decimal(12,2)) */
define('PRODUCT_TAGS_MAX_SIZE', 9999999999.99);

/* =========================================================================
 * Установка / удаление
 * ========================================================================= */

/**
 * Создаёт таблицы модуля и поле allow_product_tags в ?:products.
 * Можно вызывать повторно — ничего не сломается.
 */
function fn_product_tags_install()
{
    db_query(
        "CREATE TABLE IF NOT EXISTS ?:product_tags ("
        . " tag_id mediumint(8) unsigned NOT NULL AUTO_INCREMENT,"
        . " status char(1) NOT NULL DEFAULT 'A',"
        . " length decimal(12,2) NOT NULL DEFAULT '0.00',"
        . " width decimal(12,2) NOT NULL DEFAULT '0.00',"
        . " material varchar(32) NOT NULL DEFAULT '',"
        . " shape varchar(32) NOT NULL DEFAULT '',"
        . " timestamp int(11) unsigned NOT NULL DEFAULT '0',"
        . " PRIMARY KEY (tag_id),"
        . " KEY status (status)"
        . ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    db_query(
        "CREATE TABLE IF NOT EXISTS ?:product_tags_descriptions ("
        . " tag_id mediumint(8) unsigned NOT NULL,"
        . " lang_code char(2) NOT NULL DEFAULT '',"
        . " name varchar(255) NOT NULL DEFAULT '',"
        . " description mediumtext,"
        . " PRIMARY KEY (tag_id, lang_code)"
        . ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    if (!fn_product_tags_products_column_exists()) {
        db_query("ALTER TABLE ?:products ADD allow_product_tags char(1) NOT NULL DEFAULT 'N'");
    }
}

/**
 * Удаляет изображения бирок, таблицы модуля и поле allow_product_tags.
 * Данные о бирках в уже оформленных заказах сохраняются (они лежат в ?:order_details.extra).
 */
function fn_product_tags_uninstall()
{
    if (db_get_field("SHOW TABLES LIKE '?:product_tags'")) {
        foreach (db_get_fields("SELECT tag_id FROM ?:product_tags") as $tag_id) {
            fn_delete_image_pairs($tag_id, PRODUCT_TAGS_IMAGE_TYPE);
        }
    }

    db_query("DROP TABLE IF EXISTS ?:product_tags");
    db_query("DROP TABLE IF EXISTS ?:product_tags_descriptions");

    // MySQL не поддерживает DROP COLUMN IF EXISTS, поэтому проверяем вручную
    if (fn_product_tags_products_column_exists()) {
        db_query("ALTER TABLE ?:products DROP allow_product_tags");
    }
}

/**
 * @return bool Есть ли поле allow_product_tags в ?:products
 */
function fn_product_tags_products_column_exists()
{
    return (bool) db_get_field("SHOW COLUMNS FROM ?:products LIKE 'allow_product_tags'");
}

/* =========================================================================
 * Справочники
 * ========================================================================= */

/**
 * @return array Материалы: ключ => название
 */
function fn_product_tags_get_materials()
{
    return array(
        'leather'   => __('product_tags.material_leather'),
        'plastic'   => __('product_tags.material_plastic'),
        'cardboard' => __('product_tags.material_cardboard'),
        'glass'     => __('product_tags.material_glass'),
        'metal'     => __('product_tags.material_metal'),
        'wood'      => __('product_tags.material_wood'),
    );
}

/**
 * @return array Формы: ключ => название
 */
function fn_product_tags_get_shapes()
{
    return array(
        'rectangle' => __('product_tags.shape_rectangle'),
        'ellipse'   => __('product_tags.shape_ellipse'),
        'star'      => __('product_tags.shape_star'),
        'ball'      => __('product_tags.shape_ball'),
        'triangle'  => __('product_tags.shape_triangle'),
        'heart'     => __('product_tags.shape_heart'),
    );
}

/**
 * Название материала по ключу (используется в шаблонах как модификатор).
 *
 * @param string $material Ключ материала
 * @return string Название или пустая строка для неизвестного ключа
 */
function fn_product_tags_get_material_name($material)
{
    $materials = fn_product_tags_get_materials();

    return isset($materials[$material]) ? $materials[$material] : '';
}

/**
 * Название формы по ключу (используется в шаблонах как модификатор).
 *
 * @param string $shape Ключ формы
 * @return string Название или пустая строка для неизвестного ключа
 */
function fn_product_tags_get_shape_name($shape)
{
    $shapes = fn_product_tags_get_shapes();

    return isset($shapes[$shape]) ? $shapes[$shape] : '';
}

/* =========================================================================
 * Бирки: чтение
 * ========================================================================= */

/**
 * Список бирок.
 *
 * @param array  $params         Параметры: status (A|D, по умолчанию — все), page, sort_by (tag_id|name)
 * @param int    $items_per_page Кол-во на странице (0 — без пагинации)
 * @param string $lang_code      Код языка
 * @return array [бирки, параметры]
 */
function fn_product_tags_get_tags($params = array(), $items_per_page = 0, $lang_code = CART_LANGUAGE)
{
    $params = array_merge(array(
        'page'           => 1,
        'items_per_page' => $items_per_page,
        'sort_by'        => 'tag_id',
    ), $params);

    $condition = '';

    if (!empty($params['status']) && in_array($params['status'], array('A', 'D'), true)) {
        $condition .= db_quote(' AND pt.status = ?s', $params['status']);
    }

    $sorting = ($params['sort_by'] === 'name')
        ? ' ORDER BY ptd.name ASC, pt.tag_id ASC'
        : ' ORDER BY pt.tag_id DESC';

    $limit = '';
    if (!empty($params['items_per_page'])) {
        $params['total_items'] = db_get_field("SELECT COUNT(*) FROM ?:product_tags AS pt WHERE 1 ?p", $condition);
        $limit = db_paginate($params['page'], $params['items_per_page'], $params['total_items']);
    }

    $tags = db_get_hash_array(
        "SELECT pt.*, ptd.name, ptd.description"
        . " FROM ?:product_tags AS pt"
        . " LEFT JOIN ?:product_tags_descriptions AS ptd ON ptd.tag_id = pt.tag_id AND ptd.lang_code = ?s"
        . " WHERE 1 ?p ?p ?p",
        'tag_id',
        $lang_code,
        $condition,
        $sorting,
        $limit
    );

    if (!empty($tags)) {
        // Одним запросом получаем изображения всех бирок
        $pairs = fn_get_image_pairs(array_keys($tags), PRODUCT_TAGS_IMAGE_TYPE, 'M', true, true, $lang_code);

        foreach ($tags as $tag_id => &$tag) {
            $tag['main_pair'] = !empty($pairs[$tag_id]) ? reset($pairs[$tag_id]) : array();
        }
        unset($tag);
    }

    return array($tags, $params);
}

/**
 * Данные одной бирки.
 *
 * @param int    $tag_id      ID бирки
 * @param string $lang_code   Код языка
 * @param bool   $only_active Вернуть только активную бирку
 * @return array Данные бирки или пустой массив
 */
function fn_product_tags_get_tag_data($tag_id, $lang_code = CART_LANGUAGE, $only_active = false)
{
    $tag_id = (int) $tag_id;
    if ($tag_id <= 0) {
        return array();
    }

    $condition = $only_active ? db_quote(' AND pt.status = ?s', 'A') : '';

    $tag = db_get_row(
        "SELECT pt.*, ptd.name, ptd.description"
        . " FROM ?:product_tags AS pt"
        . " LEFT JOIN ?:product_tags_descriptions AS ptd ON ptd.tag_id = pt.tag_id AND ptd.lang_code = ?s"
        . " WHERE pt.tag_id = ?i ?p",
        $lang_code,
        $tag_id,
        $condition
    );

    if (empty($tag)) {
        return array();
    }

    $tag['main_pair'] = fn_get_image_pairs($tag_id, PRODUCT_TAGS_IMAGE_TYPE, 'M', true, true, $lang_code);

    return $tag;
}

/**
 * Активные бирки для витрины (кешируются на время запроса).
 *
 * @param string $lang_code Код языка
 * @return array
 */
function fn_product_tags_get_active_tags($lang_code = CART_LANGUAGE)
{
    static $cache = array();

    if (!isset($cache[$lang_code])) {
        list($cache[$lang_code]) = fn_product_tags_get_tags(array('status' => 'A', 'sort_by' => 'name'), 0, $lang_code);
    }

    return $cache[$lang_code];
}

/* =========================================================================
 * Бирки: запись
 * ========================================================================= */

/**
 * Проверяет и нормализует данные бирки из формы.
 *
 * @param array $tag_data Сырые данные из $_REQUEST
 * @return array [нормализованные данные, массив текстов ошибок]
 */
function fn_product_tags_prepare_tag_data(array $tag_data)
{
    $errors = array();

    $data = array(
        'name'        => isset($tag_data['name']) ? trim((string) $tag_data['name']) : '',
        'description' => isset($tag_data['description']) ? trim((string) $tag_data['description']) : '',
        'status'      => (isset($tag_data['status']) && $tag_data['status'] === 'D') ? 'D' : 'A',
        'material'    => isset($tag_data['material']) ? (string) $tag_data['material'] : '',
        'shape'       => isset($tag_data['shape']) ? (string) $tag_data['shape'] : '',
    );

    if ($data['name'] === '') {
        $errors[] = __('product_tags.error_name_required');
    } elseif (function_exists('mb_strlen') ? mb_strlen($data['name']) > 255 : strlen($data['name']) > 255) {
        $errors[] = __('product_tags.error_name_too_long');
    }

    foreach (array('length', 'width') as $field) {
        $value = isset($tag_data[$field]) ? str_replace(',', '.', trim((string) $tag_data[$field])) : '';

        if ($value === '') {
            $data[$field] = 0;
        } elseif (!is_numeric($value) || $value < 0 || $value > PRODUCT_TAGS_MAX_SIZE) {
            $errors[] = __('product_tags.error_invalid_size', array('[field]' => __('product_tags.' . $field)));
        } else {
            $data[$field] = round((float) $value, 2);
        }
    }

    if ($data['material'] !== '' && !array_key_exists($data['material'], fn_product_tags_get_materials())) {
        $errors[] = __('product_tags.error_invalid_material');
    }

    if ($data['shape'] !== '' && !array_key_exists($data['shape'], fn_product_tags_get_shapes())) {
        $errors[] = __('product_tags.error_invalid_shape');
    }

    return array($data, $errors);
}

/**
 * Создаёт или обновляет бирку. Данные должны быть предварительно проверены
 * функцией fn_product_tags_prepare_tag_data().
 *
 * @param array  $tag_data  Данные бирки
 * @param int    $tag_id    ID бирки (0 — создать новую)
 * @param string $lang_code Язык, на котором сохраняются название и описание
 * @return int|false ID бирки или false
 */
function fn_product_tags_update_tag(array $tag_data, $tag_id = 0, $lang_code = DESCR_SL)
{
    $tag_id = (int) $tag_id;

    $main_data = array_intersect_key($tag_data, array_flip(array('status', 'length', 'width', 'material', 'shape')));
    $description_data = array(
        'name'        => isset($tag_data['name']) ? $tag_data['name'] : '',
        'description' => isset($tag_data['description']) ? $tag_data['description'] : '',
    );

    if (empty($tag_id)) {
        $main_data['timestamp'] = TIME;
        $tag_id = (int) db_query("INSERT INTO ?:product_tags ?e", $main_data);

        if (empty($tag_id)) {
            return false;
        }

        // Новая бирка получает название/описание на всех языках,
        // иначе при переключении языка она будет без названия
        $description_data['tag_id'] = $tag_id;
        foreach (array_keys(Languages::getAll()) as $description_data['lang_code']) {
            db_query("INSERT INTO ?:product_tags_descriptions ?e", $description_data);
        }
    } else {
        if (!db_get_field("SELECT tag_id FROM ?:product_tags WHERE tag_id = ?i", $tag_id)) {
            return false;
        }

        db_query("UPDATE ?:product_tags SET ?u WHERE tag_id = ?i", $main_data, $tag_id);

        $description_data['tag_id'] = $tag_id;
        $description_data['lang_code'] = $lang_code;
        db_query("REPLACE INTO ?:product_tags_descriptions ?e", $description_data);
    }

    fn_attach_image_pairs(PRODUCT_TAGS_IMAGE_NAME, PRODUCT_TAGS_IMAGE_TYPE, $tag_id, $lang_code);

    return $tag_id;
}

/**
 * Удаляет бирку вместе с описаниями и изображением.
 * На уже оформленные заказы не влияет — там хранится снимок данных бирки.
 *
 * @param int $tag_id ID бирки
 * @return bool
 */
function fn_product_tags_delete_tag($tag_id)
{
    $tag_id = (int) $tag_id;
    if ($tag_id <= 0) {
        return false;
    }

    db_query("DELETE FROM ?:product_tags WHERE tag_id = ?i", $tag_id);
    db_query("DELETE FROM ?:product_tags_descriptions WHERE tag_id = ?i", $tag_id);
    fn_delete_image_pairs($tag_id, PRODUCT_TAGS_IMAGE_TYPE);

    return true;
}

/* =========================================================================
 * Витрина и корзина
 * ========================================================================= */

/**
 * @return bool Включены ли бирки в настройках модуля
 */
function fn_product_tags_is_enabled()
{
    return Registry::get('addons.product_tags.enable_tags') === 'Y';
}

/**
 * Можно ли выбрать бирку для товара.
 *
 * @param int $product_id ID товара
 * @return bool
 */
function fn_product_tags_is_allowed_for_product($product_id)
{
    if (!fn_product_tags_is_enabled() || empty($product_id)) {
        return false;
    }

    return db_get_field("SELECT allow_product_tags FROM ?:products WHERE product_id = ?i", $product_id) === 'Y';
}

/**
 * Снимок данных бирки для хранения в корзине и заказе.
 * Сохраняется копия, чтобы последующее изменение или удаление бирки
 * не меняло уже оформленные заказы.
 *
 * @param array $tag Данные бирки
 * @return array
 */
function fn_product_tags_build_snapshot(array $tag)
{
    return array(
        'tag_id'      => (int) $tag['tag_id'],
        'name'        => (string) $tag['name'],
        'description' => (string) $tag['description'],
        'length'      => (float) $tag['length'],
        'width'       => (float) $tag['width'],
        'material'    => (string) $tag['material'],
        'shape'       => (string) $tag['shape'],
    );
}

/**
 * Добавляет список доступных бирок в данные товара (только витрина).
 *
 * @param array $product Данные товара
 */
function fn_product_tags_attach_to_product(array &$product)
{
    if (AREA !== 'C' || isset($product['product_tags']) || empty($product['product_id'])) {
        return;
    }

    // Поле есть только при полной загрузке товара (страница товара, быстрый просмотр);
    // в списках товаров его нет — там бирки не нужны
    if (!isset($product['allow_product_tags'])) {
        return;
    }

    $product['product_tags'] = ($product['allow_product_tags'] === 'Y' && fn_product_tags_is_enabled())
        ? fn_product_tags_get_active_tags(CART_LANGUAGE)
        : array();
}

/**
 * Хук: fn_get_product_data — после загрузки данных товара.
 */
function fn_product_tags_get_product_data_post(&$product_data)
{
    if (is_array($product_data)) {
        fn_product_tags_attach_to_product($product_data);
    }
}

/**
 * Хук: fn_gather_additional_product_data — нужен для AJAX-перезагрузки блока товара при смене опций.
 */
function fn_product_tags_gather_additional_product_data_post(&$product)
{
    if (is_array($product)) {
        fn_product_tags_attach_to_product($product);
    }
}

/**
 * Хук: fn_add_product_to_cart — до добавления товаров в корзину.
 * Проверяет выбранную бирку (переданный ID может быть подделан) и сохраняет её снимок в extra.
 * Extra товара CS-Cart сам переносит в заказ (?:order_details.extra).
 *
 * @param array $product_data Товары: ключ — product_id (добавление) или cart_id (обновление корзины)
 */
function fn_product_tags_pre_add_to_cart(&$product_data)
{
    if (empty($product_data) || !is_array($product_data)) {
        return;
    }

    foreach ($product_data as $key => &$data) {
        if (!is_array($data)) {
            continue;
        }

        // Снимок формируется только сервером — из запроса его не принимаем
        if (isset($data['extra']['product_tag'])) {
            unset($data['extra']['product_tag']);
        }

        if (!isset($data['extra']['product_tag_id'])) {
            continue;
        }

        $product_id = !empty($data['product_id']) ? (int) $data['product_id'] : (int) $key;
        $tag_id = (int) $data['extra']['product_tag_id'];
        $tag = array();

        if ($tag_id > 0 && fn_product_tags_is_allowed_for_product($product_id)) {
            $tag = fn_product_tags_get_tag_data($tag_id, CART_LANGUAGE, true);
        }

        if (empty($tag)) {
            // Бирка не выбрана, отключена, удалена или не разрешена для товара
            unset($data['extra']['product_tag_id']);
            continue;
        }

        $data['extra']['product_tag_id'] = $tag_id;
        $data['extra']['product_tag'] = fn_product_tags_build_snapshot($tag);
    }
    unset($data);
}

/**
 * Хук: fn_generate_cart_id — товар с разными бирками должен быть разными позициями корзины.
 */
function fn_product_tags_generate_cart_id(&$_cid, $extra)
{
    if (!empty($extra['product_tag_id'])) {
        $_cid[] = 'product_tag_' . (int) $extra['product_tag_id'];
    }
}
