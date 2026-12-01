/* Модуль «Бирки товаров»: показ информации о выбранной бирке на странице товара */
(function (_, $) {
    var HIDDEN_CLASS = 'ty-product-tags__details--hidden';

    // Выбор запоминается, чтобы восстановить его, когда CS-Cart
    // перерисовывает блок товара по AJAX (например, при смене опций)
    var selected = {};

    function render($container) {
        var $select = $container.find('.cm-product-tags-select');
        var tagId = $select.val();

        $container.find('[data-ca-product-tag-id]').addClass(HIDDEN_CLASS);

        if (tagId) {
            $container.find('[data-ca-product-tag-id="' + tagId + '"]').removeClass(HIDDEN_CLASS);
        }
    }

    $(_.doc).on('change', '.cm-product-tags-select', function () {
        var $container = $(this).closest('.cm-product-tags');

        selected[$container.data('caProductTagsKey')] = $(this).val();
        render($container);
    });

    $.ceEvent('on', 'ce.commoninit', function (context) {
        $('.cm-product-tags', context).each(function () {
            var $container = $(this);
            var key = $container.data('caProductTagsKey');
            var $select = $container.find('.cm-product-tags-select');

            if (selected.hasOwnProperty(key) && $select.find('option[value="' + selected[key] + '"]').length) {
                $select.val(selected[key]);
            }

            render($container);
        });
    });
}(Tygh, Tygh.$));
