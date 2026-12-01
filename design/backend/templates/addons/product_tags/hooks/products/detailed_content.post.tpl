{** Чекбокс «Разрешить использовать бирки» на странице редактирования товара.
    Поле сохраняется штатно через fn_update_product (колонка есть в ?:products). **}

{include file="common/subheader.tpl" title=__("product_tags.product_tags") target="#product_tags_product_setting"}
<div id="product_tags_product_setting" class="in collapse">
    <div class="control-group">
        <label class="control-label" for="elm_allow_product_tags">{__("product_tags.allow_tags")}:</label>
        <div class="controls">
            <input type="hidden" name="product_data[allow_product_tags]" value="N" />
            <input type="checkbox" name="product_data[allow_product_tags]" id="elm_allow_product_tags" value="Y" {if $product_data.allow_product_tags == "Y"}checked="checked"{/if} />
            <p class="muted description">{__("product_tags.allow_tags_description")}</p>
        </div>
    </div>
</div>
