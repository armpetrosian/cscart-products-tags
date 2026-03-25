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

// Список бирок
if ($mode == 'manage') {
    
    $params = $_REQUEST;
    
    list($tags, $search) = fn_product_tags_get_tags($params, Registry::get('settings.Appearance.admin_elements_per_page'));
    
    Tygh::$app['view']->assign('tags', $tags);
    Tygh::$app['view']->assign('search', $search);
    
} elseif ($mode == 'add' || $mode == 'update') {
    
    // Форма добавления/редактирования бирки
    $tag_id = !empty($_REQUEST['tag_id']) ? $_REQUEST['tag_id'] : 0;
    
    if ($tag_id) {
        $tag_data = fn_product_tags_get_tag_data($tag_id);
        Tygh::$app['view']->assign('tag_data', $tag_data);
    }
    
    // Получаем списки материалов и форм
    $materials = fn_product_tags_get_materials();
    $shapes = fn_product_tags_get_shapes();
    
    Tygh::$app['view']->assign('materials', $materials);
    Tygh::$app['view']->assign('shapes', $shapes);
    
} elseif ($mode == 'delete') {
    
    // Удаление бирки
    if (!empty($_REQUEST['tag_id'])) {
        fn_product_tags_delete_tag($_REQUEST['tag_id']);
        fn_set_notification('N', __('notice'), __('product_tags.tag_deleted'));
    }
    
    return array(CONTROLLER_STATUS_REDIRECT, 'product_tags.manage');
}

// POST запросы
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $return_url = 'product_tags.manage';
    
    if ($mode == 'm_delete') {
        
        // Множественное удаление
        if (!empty($_REQUEST['tag_ids'])) {
            foreach ($_REQUEST['tag_ids'] as $tag_id) {
                fn_product_tags_delete_tag($tag_id);
            }
            fn_set_notification('N', __('notice'), __('product_tags.tags_deleted'));
        }
        
    } elseif ($mode == 'update') {
        
        // Обновление/создание бирки
        $tag_data = $_REQUEST['tag_data'];
        $tag_id = !empty($_REQUEST['tag_id']) ? $_REQUEST['tag_id'] : 0;
        
        // Обработка основных данных
        $data = array(
            'status' => isset($tag_data['status']) ? $tag_data['status'] : 'A',
            'length' => isset($tag_data['length']) ? floatval($tag_data['length']) : 0,
            'width' => isset($tag_data['width']) ? floatval($tag_data['width']) : 0,
            'material' => isset($tag_data['material']) ? $tag_data['material'] : '',
            'shape' => isset($tag_data['shape']) ? $tag_data['shape'] : '',
        );
        
        // Добавляем описания
        if (isset($tag_data['name'])) {
            $data['name'] = $tag_data['name'];
        }
        if (isset($tag_data['description'])) {
            $data['description'] = $tag_data['description'];
        }
        
        // Обработка изображения
        if (!empty($_REQUEST['file_product_tag_image'])) {
            $data['main_pair'] = $_REQUEST['file_product_tag_image'];
        }
        
        $tag_id = fn_product_tags_update_tag($data, $tag_id);
        
        if ($tag_id) {
            fn_set_notification('N', __('notice'), __('product_tags.tag_updated'));
            $return_url = 'product_tags.update?tag_id=' . $tag_id;
        } else {
            fn_set_notification('E', __('error'), __('product_tags.tag_update_failed'));
        }
        
    } elseif ($mode == 'm_update_statuses') {
        
        // Массовое обновление статусов
        if (!empty($_REQUEST['tag_ids']) && !empty($_REQUEST['status'])) {
            foreach ($_REQUEST['tag_ids'] as $tag_id) {
                db_query("UPDATE ?:product_tags SET status = ?s WHERE tag_id = ?i", $_REQUEST['status'], $tag_id);
            }
            fn_set_notification('N', __('notice'), __('product_tags.statuses_updated'));
        }
    }
    
    return array(CONTROLLER_STATUS_REDIRECT, $return_url);
}
