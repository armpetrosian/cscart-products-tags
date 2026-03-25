<?php
/***************************************************************************
 *                                                                          *
 *   (c) 2024 Product Tags Module                                          *
 *                                                                          *
 *   This is commercial software, only users who have purchased a valid    *
 *   license and accept to the terms of the License Agreement can install  *
 *   and use this program.                                                 *
 *                                                                          *
 ****************************************************************************
 * PLEASE READ THE FULL TEXT OF THE SOFTWARE LICENSE AGREEMENT IN THE      *
 * "copyright.txt" FILE PROVIDED WITH THIS DISTRIBUTION PACKAGE.           *
 ****************************************************************************/

use Tygh\Registry;

if (!defined('BOOTSTRAP')) { die('Access denied'); }

// Регистрация типов объектов для загрузки изображений
fn_register_image_type('product_tag', 'product_tags', 'M');
