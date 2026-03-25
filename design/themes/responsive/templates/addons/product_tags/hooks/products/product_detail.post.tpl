{** Хук для отображения селектбокса с бирками на странице товара **}

{if $product_tags}
<div class="ty-product-tags" id="product_tags_block">
    <div class="ty-control-group ty-product-tags__select">
        <label for="product_tag_select" class="ty-control-group__label">
            {__("product_tags.select_tag")}:
        </label>
        <select name="product_tag_id" 
                id="product_tag_select" 
                class="ty-product-tags__select-box cm-product-tag-selector">
            <option value="">-- {__("product_tags.choose_tag")} --</option>
            {foreach from=$product_tags item=tag}
                <option value="{$tag.tag_id}" 
                        data-ca-tag-name="{$tag.name|escape}"
                        data-ca-tag-description="{$tag.description|escape}"
                        data-ca-tag-length="{$tag.length}"
                        data-ca-tag-width="{$tag.width}"
                        data-ca-tag-material="{__("product_tags.material_`$tag.material`")}"
                        data-ca-tag-shape="{__("product_tags.shape_`$tag.shape`")}"
                        data-ca-tag-image="{if $tag.main_pair.detailed.image_path}{$tag.main_pair.detailed.image_path}{/if}">
                    {$tag.name}
                </option>
            {/foreach}
        </select>
    </div>

    <div class="ty-product-tags__details" id="product_tag_details" style="display: none;">
        <div class="ty-product-tags__image" id="product_tag_image_container" style="display: none;">
            <img src="" alt="" id="product_tag_image" class="ty-product-tags__img" />
        </div>
        
        <div class="ty-product-tags__info">
            <h4 class="ty-product-tags__title" id="product_tag_name"></h4>
            <div class="ty-product-tags__description" id="product_tag_description"></div>
            
            <div class="ty-product-tags__characteristics" id="product_tag_characteristics">
                <h5>{__("product_tags.characteristics")}:</h5>
                <ul class="ty-product-tags__char-list">
                    <li>
                        <strong>{__("product_tags.size")}:</strong> 
                        <span id="product_tag_size"></span>
                    </li>
                    <li>
                        <strong>{__("product_tags.material")}:</strong> 
                        <span id="product_tag_material"></span>
                    </li>
                    <li>
                        <strong>{__("product_tags.shape")}:</strong> 
                        <span id="product_tag_shape"></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
(function(_, $) {
    $(document).ready(function() {
        $('#product_tag_select').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var tagId = selectedOption.val();
            
            if (tagId) {
                var tagName = selectedOption.data('ca-tag-name');
                var tagDescription = selectedOption.data('ca-tag-description');
                var tagLength = selectedOption.data('ca-tag-length');
                var tagWidth = selectedOption.data('ca-tag-width');
                var tagMaterial = selectedOption.data('ca-tag-material');
                var tagShape = selectedOption.data('ca-tag-shape');
                var tagImage = selectedOption.data('ca-tag-image');
                
                $('#product_tag_name').text(tagName);
                $('#product_tag_description').text(tagDescription);
                $('#product_tag_size').text(tagLength + ' x ' + tagWidth + ' мм');
                $('#product_tag_material').text(tagMaterial);
                $('#product_tag_shape').text(tagShape);
                
                if (tagImage) {
                    $('#product_tag_image').attr('src', tagImage);
                    $('#product_tag_image_container').show();
                } else {
                    $('#product_tag_image_container').hide();
                }
                
                $('#product_tag_details').slideDown();
            } else {
                $('#product_tag_details').slideUp();
            }
        });
        
        // Сохраняем выбранную бирку в скрытое поле для отправки с формой
        $('form[name="product_form"]').on('submit', function() {
            var tagId = $('#product_tag_select').val();
            if (tagId) {
                $('<input>').attr({
                    type: 'hidden',
                    name: 'product_data[{$product.product_id}][product_tag_id]',
                    value: tagId
                }).appendTo($(this));
            }
        });
    });
}(Tygh, Tygh.$));
</script>

<style>
.ty-product-tags {
    margin: 20px 0;
    padding: 15px;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    background: #f9f9f9;
}

.ty-product-tags__select {
    margin-bottom: 15px;
}

.ty-product-tags__select-box {
    width: 100%;
    max-width: 400px;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.ty-product-tags__details {
    margin-top: 20px;
    padding: 15px;
    background: #fff;
    border-radius: 4px;
}

.ty-product-tags__image {
    margin-bottom: 15px;
}

.ty-product-tags__img {
    max-width: 300px;
    height: auto;
    border-radius: 4px;
}

.ty-product-tags__title {
    margin-top: 0;
    margin-bottom: 10px;
    font-size: 18px;
    font-weight: bold;
}

.ty-product-tags__description {
    margin-bottom: 15px;
    color: #666;
}

.ty-product-tags__characteristics h5 {
    margin-bottom: 10px;
    font-size: 14px;
    font-weight: bold;
}

.ty-product-tags__char-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.ty-product-tags__char-list li {
    padding: 5px 0;
    border-bottom: 1px solid #f0f0f0;
}

.ty-product-tags__char-list li:last-child {
    border-bottom: none;
}
</style>
{/if}
