{** Отображение выбранных бирок в заказе **}

{if $order_info.products}
    {foreach from=$order_info.products item=product}
        {if $product.product_tag_id}
            <div class="ty-order-product-tag">
                <strong>{__("product_tags.selected_tag")}:</strong>
                {if $product.product_tag_data}
                    <div class="ty-order-product-tag__info">
                        <p><strong>{$product.product_tag_data.name}</strong></p>
                        {if $product.product_tag_data.description}
                            <p class="ty-muted">{$product.product_tag_data.description}</p>
                        {/if}
                        <p class="ty-order-product-tag__specs">
                            {__("product_tags.size")}: {$product.product_tag_data.length} x {$product.product_tag_data.width} мм<br/>
                            {__("product_tags.material")}: {__("product_tags.material_`$product.product_tag_data.material`")}<br/>
                            {__("product_tags.shape")}: {__("product_tags.shape_`$product.product_tag_data.shape`")}
                        </p>
                    </div>
                {/if}
            </div>
        {/if}
    {/foreach}
{/if}
