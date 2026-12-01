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

/** @var string $mode */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $suffix = '.manage';

    if ($mode === 'update') {

        $tag_id = !empty($_REQUEST['tag_id']) ? (int) $_REQUEST['tag_id'] : 0;
        $raw_data = (!empty($_REQUEST['tag_data']) && is_array($_REQUEST['tag_data'])) ? $_REQUEST['tag_data'] : array();

        list($tag_data, $errors) = fn_product_tags_prepare_tag_data($raw_data);

        if (!empty($errors)) {
            foreach ($errors as $error) {
                fn_set_notification('E', __('error'), $error);
            }
            $suffix = $tag_id ? ".update?tag_id={$tag_id}" : '.add';

        } else {
            $is_new = empty($tag_id);
            $tag_id = fn_product_tags_update_tag($tag_data, $tag_id, DESCR_SL);

            if ($tag_id) {
                fn_set_notification('N', __('notice'), $is_new ? __('product_tags.tag_created') : __('product_tags.tag_updated'));
                $suffix = ".update?tag_id={$tag_id}";
            } else {
                fn_set_notification('E', __('error'), __('product_tags.tag_update_failed'));
            }
        }

    } elseif ($mode === 'delete') {

        if (!empty($_REQUEST['tag_id'])) {
            fn_product_tags_delete_tag($_REQUEST['tag_id']);
            fn_set_notification('N', __('notice'), __('product_tags.tag_deleted'));
        }

    } elseif ($mode === 'm_delete') {

        if (!empty($_REQUEST['tag_ids']) && is_array($_REQUEST['tag_ids'])) {
            foreach ($_REQUEST['tag_ids'] as $tag_id) {
                fn_product_tags_delete_tag($tag_id);
            }
            fn_set_notification('N', __('notice'), __('product_tags.tags_deleted'));
        }
    }

    return array(CONTROLLER_STATUS_OK, 'product_tags' . $suffix);
}

if ($mode === 'manage') {

    list($tags, $search) = fn_product_tags_get_tags(
        $_REQUEST,
        Registry::get('settings.Appearance.admin_elements_per_page'),
        DESCR_SL
    );

    Tygh::$app['view']->assign(array(
        'tags'   => $tags,
        'search' => $search,
    ));

} elseif ($mode === 'add' || $mode === 'update') {

    if ($mode === 'update') {
        $tag_data = fn_product_tags_get_tag_data(isset($_REQUEST['tag_id']) ? $_REQUEST['tag_id'] : 0, DESCR_SL);

        if (empty($tag_data)) {
            return array(CONTROLLER_STATUS_NO_PAGE);
        }

        Tygh::$app['view']->assign('tag_data', $tag_data);
    }

    Tygh::$app['view']->assign(array(
        'materials' => fn_product_tags_get_materials(),
        'shapes'    => fn_product_tags_get_shapes(),
    ));
}
