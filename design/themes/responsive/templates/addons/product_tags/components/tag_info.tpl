{**
 * Информация о бирке.
 *
 * Параметры:
 *   $product_tag          — данные бирки (полные или снимок из extra товара)
 *   $show_image           — показывать изображение
 *   $show_description     — показывать описание
 *   $show_characteristics — показывать размер, материал, форму
 *   $show_name            — показывать название (по умолчанию да)
 **}

{$show_name = $show_name|default:true}
{$tag_image = $product_tag.main_pair.icon|default:$product_tag.main_pair.detailed}
{$material_name = $product_tag.material|fn_product_tags_get_material_name}
{$shape_name = $product_tag.shape|fn_product_tags_get_shape_name}
{$has_size = $product_tag.length > 0 || $product_tag.width > 0}

<div class="ty-product-tag-info">
    {if $show_image && $tag_image.image_path}
        <div class="ty-product-tag-info__image">
            <img src="{$tag_image.image_path}" alt="{$product_tag.name}" class="ty-product-tag-info__img" />
        </div>
    {/if}

    <div class="ty-product-tag-info__body">
        {if $show_name}
            <div class="ty-product-tag-info__name">{$product_tag.name}</div>
        {/if}

        {if $show_description && $product_tag.description}
            <div class="ty-product-tag-info__description">{$product_tag.description}</div>
        {/if}

        {if $show_characteristics && ($has_size || $material_name || $shape_name)}
            <ul class="ty-product-tag-info__specs">
                {if $has_size}
                    <li><span class="ty-product-tag-info__label">{__("product_tags.size")}:</span> {$product_tag.length|floatval} &times; {$product_tag.width|floatval} {__("product_tags.mm")}</li>
                {/if}
                {if $material_name}
                    <li><span class="ty-product-tag-info__label">{__("product_tags.material")}:</span> {$material_name}</li>
                {/if}
                {if $shape_name}
                    <li><span class="ty-product-tag-info__label">{__("product_tags.shape")}:</span> {$shape_name}</li>
                {/if}
            </ul>
        {/if}
    </div>
</div>
