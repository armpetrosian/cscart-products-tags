{** Хук для добавления чекбокса "Разрешить использовать бирки" на странице редактирования товара **}

<div class="control-group">
    <label class="control-label" for="elm_allow_product_tags">{__("product_tags.allow_tags")}:</label>
    <div class="controls">
        <input type="hidden" name="product_data[allow_product_tags]" value="N" />
        <input type="checkbox" 
               name="product_data[allow_product_tags]" 
               id="elm_allow_product_tags" 
               value="Y" 
               {if $product_data.allow_product_tags == "Y"}checked="checked"{/if} 
        />
        <span class="help-inline">{__("product_tags.allow_tags_description")}</span>
    </div>
</div>
