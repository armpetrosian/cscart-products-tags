# Структура модуля "Бирки товаров"

## Общая структура

```
cscart-product-tags/
├── app/
│   └── addons/
│       └── product_tags/
│           ├── addon.xml                      # Манифест модуля
│           ├── init.php                       # Инициализация модуля
│           ├── func.php                       # Основные функции
│           ├── func.post.php                  # Хуки и обработчики событий
│           ├── controllers/
│           │   ├── backend/
│           │   │   ├── product_tags.php       # Контроллер админ-панели для бирок
│           │   │   └── products.post.php      # Расширение контроллера товаров (админка)
│           │   └── frontend/
│           │       └── products.post.php      # Расширение контроллера товаров (фронтенд)
│           ├── database/
│           │   ├── install.sql                # SQL для установки
│           │   └── uninstall.sql              # SQL для удаления
│           └── schemas/
│               └── menu/
│                   └── menu.post.php          # Добавление пунктов в меню админки
├── design/
│   ├── backend/
│   │   └── templates/
│   │       └── addons/
│   │           └── product_tags/
│   │               ├── views/
│   │               │   └── product_tags/
│   │               │       ├── manage.tpl     # Список бирок
│   │               │       └── update.tpl     # Форма редактирования бирки
│   │               └── hooks/
│   │                   └── products/
│   │                       └── detailed_content.post.tpl  # Чекбокс на странице товара
│   └── themes/
│       └── responsive/
│           └── templates/
│               └── addons/
│                   └── product_tags/
│                       └── hooks/
│                           ├── products/
│                           │   └── product_detail.post.tpl  # Селектбокс на странице товара
│                           └── checkout/
│                               └── order_detail.post.tpl    # Отображение в заказе
├── var/
│   └── langs/
│       ├── ru/
│       │   └── addons/
│       │       └── product_tags.po           # Русские переводы
│       └── en/
│           └── addons/
│               └── product_tags.po           # Английские переводы
├── README.md                                  # Основная документация
├── INSTALLATION.md                            # Инструкция по установке
├── STRUCTURE.md                               # Этот файл
└── .gitignore                                 # Игнорируемые файлы
```

## Описание компонентов

### Backend (Админ-панель)

#### `app/addons/product_tags/addon.xml`
Манифест модуля, содержит:
- Метаданные (ID, версия, название, описание)
- Настройки модуля
- Переводы на разные языки

#### `app/addons/product_tags/init.php`
Инициализация модуля при загрузке:
- Регистрация типов изображений для бирок

#### `app/addons/product_tags/func.php`
Основные функции модуля:
- `fn_product_tags_get_tags()` - получение списка бирок
- `fn_product_tags_get_tag_data()` - получение данных одной бирки
- `fn_product_tags_update_tag()` - создание/обновление бирки
- `fn_product_tags_delete_tag()` - удаление бирки
- `fn_product_tags_get_materials()` - список материалов
- `fn_product_tags_get_shapes()` - список форм
- `fn_product_tags_get_product_tags()` - получение бирок для товара
- `fn_product_tags_save_order_tag()` - сохранение бирки в заказе
- `fn_product_tags_get_order_tags()` - получение бирок из заказа

#### `app/addons/product_tags/func.post.php`
Регистрация и обработка хуков:
- `fn_product_tags_add_product_to_cart()` - сохранение выбранной бирки в корзине
- `fn_product_tags_place_order()` - сохранение бирки при оформлении заказа

#### `app/addons/product_tags/controllers/backend/product_tags.php`
Контроллер для управления бирками в админке:
- `manage` - список всех бирок
- `add` - форма добавления новой бирки
- `update` - форма редактирования бирки
- `delete` - удаление бирки
- `m_delete` - массовое удаление
- `m_update_statuses` - массовое обновление статусов

#### `app/addons/product_tags/controllers/backend/products.post.php`
Расширение контроллера товаров для сохранения чекбокса "Разрешить использовать бирки"

#### `app/addons/product_tags/schemas/menu/menu.post.php`
Добавление пункта "Бирки товаров" в меню "Товары" админ-панели

### Frontend (Витрина)

#### `app/addons/product_tags/controllers/frontend/products.post.php`
Расширение контроллера товаров для загрузки доступных бирок на странице товара

#### `design/themes/responsive/templates/addons/product_tags/hooks/products/product_detail.post.tpl`
Шаблон для отображения селектбокса с бирками на странице товара:
- Селектбокс со списком бирок
- JavaScript для динамического отображения деталей выбранной бирки
- CSS-стили для оформления

#### `design/themes/responsive/templates/addons/product_tags/hooks/checkout/order_detail.post.tpl`
Шаблон для отображения выбранных бирок в деталях заказа

### База данных

#### `app/addons/product_tags/database/install.sql`
Создает следующие таблицы:
- `cscart_product_tags` - основная таблица бирок
- `cscart_product_tags_descriptions` - переводы названий и описаний
- `cscart_product_tag_links` - связь товаров с бирками (резерв)
- `cscart_order_product_tags` - сохранение выбранных бирок в заказах
- Добавляет поле `allow_product_tags` в таблицу `cscart_products`

#### Схема таблицы `cscart_product_tags`
```sql
tag_id          - ID бирки (PRIMARY KEY)
status          - Статус (A - активна, D - отключена)
length          - Длина в мм
width           - Ширина в мм
material        - Материал (leather, plastic, cardboard, glass, metal, wood)
shape           - Форма (rectangle, ellipse, star, ball, triangle, heart)
timestamp       - Время создания
```

#### Схема таблицы `cscart_product_tags_descriptions`
```sql
tag_id          - ID бирки (FOREIGN KEY)
lang_code       - Код языка (ru, en)
name            - Название бирки
description     - Описание бирки
```

#### Схема таблицы `cscart_order_product_tags`
```sql
id              - ID записи (PRIMARY KEY)
order_id        - ID заказа
product_id      - ID товара
tag_id          - ID бирки
tag_name        - Название бирки (снимок на момент заказа)
tag_description - Описание бирки
length          - Длина
width           - Ширина
material        - Материал
shape           - Форма
```

### Языковые файлы

#### `var/langs/ru/addons/product_tags.po`
Русские переводы всех текстовых строк модуля

#### `var/langs/en/addons/product_tags.po`
Английские переводы всех текстовых строк модуля

## Поток данных

### Создание бирки
1. Админ заходит в **Товары → Бирки товаров → Добавить бирку**
2. Заполняет форму (`update.tpl`)
3. Отправка на `product_tags.update` (контроллер)
4. Вызов `fn_product_tags_update_tag()`
5. Сохранение в БД (`cscart_product_tags` + `cscart_product_tags_descriptions`)
6. Загрузка изображения через `fn_attach_image_pairs()`

### Включение бирок для товара
1. Админ редактирует товар
2. Отмечает чекбокс "Разрешить использовать бирки" (`detailed_content.post.tpl`)
3. Сохранение через `products.post.php` (backend)
4. Обновление поля `allow_product_tags` в таблице `cscart_products`

### Выбор бирки покупателем
1. Покупатель открывает страницу товара
2. `products.post.php` (frontend) загружает доступные бирки
3. Отображается селектбокс (`product_detail.post.tpl`)
4. При выборе бирки JavaScript отображает детали
5. При добавлении в корзину срабатывает хук `add_product_to_cart`
6. ID бирки сохраняется в данных корзины

### Оформление заказа
1. При создании заказа срабатывает хук `place_order`
2. Вызов `fn_product_tags_save_order_tag()`
3. Сохранение в таблицу `cscart_order_product_tags`
4. Отображение в деталях заказа (`order_detail.post.tpl`)

## Расширяемость

Модуль можно расширить:

1. **Добавление новых материалов/форм**: редактировать `fn_product_tags_get_materials()` и `fn_product_tags_get_shapes()`

2. **Связь бирок с конкретными товарами**: использовать таблицу `cscart_product_tag_links`

3. **Цены на бирки**: добавить поле `price` в таблицу `cscart_product_tags` и логику расчета

4. **Множественный выбор бирок**: изменить селектбокс на чекбоксы

5. **Фильтрация товаров по биркам**: добавить фильтры в каталог

6. **Экспорт/импорт бирок**: создать контроллеры для работы с CSV/XML
