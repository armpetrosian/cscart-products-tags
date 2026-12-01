{** Выбор бирки на странице товара / в быстром просмотре.
    Хук находится внутри формы товара, поэтому select отправляется вместе с ней
    (в т.ч. при AJAX-добавлении в корзину). Бирка попадает в extra товара в корзине. **}

{if $product.product_tags}
    {$pt_key = "`$obj_prefix``$obj_id`"|default:$product.product_id}
    {$pt_select_id = "product_tag_select_`$pt_key`"}
    {$pt_selected = $product.extra.product_tag_id|default:0}
    {$pt_show_image = $addons.product_tags.show_tag_image == "Y"}
    {$pt_show_description = $addons.product_tags.show_tag_description == "Y"}
    {$pt_show_characteristics = $addons.product_tags.show_tag_characteristics == "Y"}

    <div class="ty-product-tags cm-product-tags" data-ca-product-tags-key="{$pt_key}">
        <div class="ty-control-group ty-product-tags__control">
            <label for="{$pt_select_id}" class="ty-control-group__label">{__("product_tags.select_tag")}:</label>
            <select name="product_data[{$product.product_id}][extra][product_tag_id]"
                    id="{$pt_select_id}"
                    class="ty-product-tags__select cm-product-tags-select">
                <option value="">{__("product_tags.no_tag")}</option>
                {foreach $product.product_tags as $tag}
                    <option value="{$tag.tag_id}" {if $pt_selected == $tag.tag_id}selected="selected"{/if}>{$tag.name}</option>
                {/foreach}
            </select>
        </div>

        {foreach $product.product_tags as $tag}
            <div class="ty-product-tags__details{if $pt_selected != $tag.tag_id} ty-product-tags__details--hidden{/if}" data-ca-product-tag-id="{$tag.tag_id}">
                {include file="addons/product_tags/components/tag_info.tpl"
                    product_tag=$tag
                    show_image=$pt_show_image
                    show_description=$pt_show_description
                    show_characteristics=$pt_show_characteristics
                }
            </div>
        {/foreach}
    </div>
{/if}
