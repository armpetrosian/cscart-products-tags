{** Бирка, выбранная покупателем, на странице заказа в админке **}

{$product_tag = $oi.extra.product_tag}
{if $product_tag}
    <div class="product-tags-order-info">
        <strong>{__("product_tags.selected_tag")}:</strong> {$product_tag.name}
        {if $product_tag.length > 0 || $product_tag.width > 0}
            <br />{__("product_tags.size")}: {$product_tag.length|floatval} &times; {$product_tag.width|floatval} {__("product_tags.mm")}
        {/if}
        {$material_name = $product_tag.material|fn_product_tags_get_material_name}
        {if $material_name}
            <br />{__("product_tags.material")}: {$material_name}
        {/if}
        {$shape_name = $product_tag.shape|fn_product_tags_get_shape_name}
        {if $shape_name}
            <br />{__("product_tags.shape")}: {$shape_name}
        {/if}
    </div>
{/if}
