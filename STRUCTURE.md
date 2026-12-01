# Структура модуля «Бирки товаров»

```
app/addons/product_tags/
├── addon.xml                              # Манифест (scheme 3.0), настройки, функции установки/удаления
├── init.php                               # Регистрация хуков
├── func.php                               # Вся логика модуля и обработчики хуков
├── controllers/backend/product_tags.php   # CRUD бирок в админке
└── schemas/
    ├── menu/menu.post.php                 # Пункт «Товары → Бирки товаров»
    └── permissions/admin.post.php         # Права доступа администраторов

design/backend/templates/addons/product_tags/
├── views/product_tags/manage.tpl          # Список бирок
├── views/product_tags/update.tpl          # Форма бирки
└── hooks/
    ├── products/detailed_content.post.tpl # Чекбокс «Разрешить использовать бирки» у товара
    └── orders/product_info.post.tpl       # Бирка в заказе (админка)

design/themes/responsive/
├── templates/addons/product_tags/
│   ├── components/tag_info.tpl                    # Вывод информации о бирке
│   └── hooks/
│       ├── products/product_option_content.post.tpl  # Выбор бирки на странице товара (внутри формы)
│       ├── checkout/product_info.post.tpl            # Бирка в корзине / при оформлении
│       ├── orders/product_info.post.tpl              # Бирка в заказе (личный кабинет)
│       └── index/{styles,scripts}.post.tpl           # Подключение CSS и JS
└── css/addons/product_tags/styles.less

js/addons/product_tags/func.js             # Показ деталей выбранной бирки

var/langs/{ru,en}/addons/product_tags.po   # Переводы

docker/                                    # Локальное окружение (Docker)
```

## База данных

| Таблица | Назначение |
|---------|------------|
| `?:product_tags` | `tag_id`, `status` (A/D), `length`, `width` (мм), `material`, `shape`, `timestamp` |
| `?:product_tags_descriptions` | `tag_id`, `lang_code`, `name`, `description` |
| `?:products.allow_product_tags` | `Y`/`N` — разрешены ли бирки товару |
| `?:images_links` (штатная) | изображения бирок, `object_type = 'product_tag'` |
| `?:order_details.extra` (штатная) | `product_tag_id` и снимок `product_tag` в позиции заказа |

## Хуки PHP

| Хук | Обработчик | Зачем |
|-----|------------|-------|
| `get_product_data_post` | `fn_product_tags_get_product_data_post` | Добавить `product_tags` в данные товара на витрине |
| `gather_additional_product_data_post` | `fn_product_tags_gather_additional_product_data_post` | То же при AJAX-перезагрузке блока товара |
| `pre_add_to_cart` | `fn_product_tags_pre_add_to_cart` | Проверить бирку и сохранить снимок в `extra` |
| `generate_cart_id` | `fn_product_tags_generate_cart_id` | Разные бирки — разные позиции корзины |

## Поток данных

1. Админ создаёт бирку → `product_tags.update` (POST) → `fn_product_tags_prepare_tag_data()` (валидация) → `fn_product_tags_update_tag()`. Новая бирка получает название на всех языках; при редактировании сохраняется язык, выбранный в админке.
2. Админ отмечает чекбокс у товара → поле сохраняется штатным `fn_update_product`.
3. Покупатель открывает товар → хук добавляет активные бирки в `$product.product_tags` → шаблон выводит `<select name="product_data[ID][extra][product_tag_id]">` внутри формы товара.
4. Добавление в корзину → `pre_add_to_cart` проверяет бирку и пишет снимок в `extra.product_tag`; если бирка недопустима, она отбрасывается.
5. Оформление заказа → CS-Cart сохраняет `extra` в `?:order_details`; шаблоны заказов читают `extra.product_tag`.

## Расширение

- Новые материалы/формы: `fn_product_tags_get_materials()` / `fn_product_tags_get_shapes()` + переводы в `.po`.
- Привязка конкретных бирок к товару: таблица связей + фильтр в `fn_product_tags_attach_to_product()` и `fn_product_tags_pre_add_to_cart()`.
