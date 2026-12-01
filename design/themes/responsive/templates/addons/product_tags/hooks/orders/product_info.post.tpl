{** Выбранная бирка в деталях заказа в личном кабинете покупателя **}

{if $product.extra.product_tag}
    <div class="ty-product-tags-selected">
        <span class="ty-product-tags-selected__label">{__("product_tags.selected_tag")}:</span>
        {include file="addons/product_tags/components/tag_info.tpl"
            product_tag=$product.extra.product_tag
            show_image=false
            show_description=false
            show_characteristics=true
        }
    </div>
{/if}
