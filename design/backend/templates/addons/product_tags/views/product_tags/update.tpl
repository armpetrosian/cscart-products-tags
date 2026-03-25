{** Форма редактирования бирки **}

{capture name="mainbox"}

<form action="{""|fn_url}" method="post" name="tag_update_form" class="form-horizontal form-edit" enctype="multipart/form-data">
<input type="hidden" name="tag_id" value="{$tag_data.tag_id}" />

<div class="tabs cm-j-tabs">
    <ul class="nav nav-tabs">
        <li id="tab_general" class="cm-js active"><a>{__("general")}</a></li>
    </ul>
</div>

<div class="cm-tabs-content" id="content_tab_general">
    
    <div class="control-group">
        <label class="control-label cm-required" for="elm_tag_name">{__("name")}:</label>
        <div class="controls">
            <input type="text" name="tag_data[name]" id="elm_tag_name" size="55" value="{$tag_data.name}" class="input-large" />
        </div>
    </div>

    <div class="control-group">
        <label class="control-label" for="elm_tag_description">{__("description")}:</label>
        <div class="controls">
            <textarea name="tag_data[description]" id="elm_tag_description" cols="55" rows="8" class="input-large">{$tag_data.description}</textarea>
        </div>
    </div>

    <div class="control-group">
        <label class="control-label" for="elm_tag_length">{__("product_tags.length")} (мм):</label>
        <div class="controls">
            <input type="text" name="tag_data[length]" id="elm_tag_length" size="10" value="{$tag_data.length}" class="input-small" />
        </div>
    </div>

    <div class="control-group">
        <label class="control-label" for="elm_tag_width">{__("product_tags.width")} (мм):</label>
        <div class="controls">
            <input type="text" name="tag_data[width]" id="elm_tag_width" size="10" value="{$tag_data.width}" class="input-small" />
        </div>
    </div>

    <div class="control-group">
        <label class="control-label" for="elm_tag_material">{__("product_tags.material")}:</label>
        <div class="controls">
            <select name="tag_data[material]" id="elm_tag_material">
                <option value="">-- {__("select")} --</option>
                {foreach from=$materials key=material_key item=material_name}
                    <option value="{$material_key}" {if $tag_data.material == $material_key}selected="selected"{/if}>
                        {$material_name}
                    </option>
                {/foreach}
            </select>
        </div>
    </div>

    <div class="control-group">
        <label class="control-label" for="elm_tag_shape">{__("product_tags.shape")}:</label>
        <div class="controls">
            <select name="tag_data[shape]" id="elm_tag_shape">
                <option value="">-- {__("select")} --</option>
                {foreach from=$shapes key=shape_key item=shape_name}
                    <option value="{$shape_key}" {if $tag_data.shape == $shape_key}selected="selected"{/if}>
                        {$shape_name}
                    </option>
                {/foreach}
            </select>
        </div>
    </div>

    <div class="control-group">
        <label class="control-label">{__("image")}:</label>
        <div class="controls">
            {include file="common/attach_images.tpl" 
                image_name="product_tag_image"
                image_object_type="product_tag" 
                image_pair=$tag_data.main_pair 
                image_object_id=$tag_data.tag_id 
                no_detailed=true
            }
        </div>
    </div>

    <div class="control-group">
        <label class="control-label" for="elm_tag_status">{__("status")}:</label>
        <div class="controls">
            <select name="tag_data[status]" id="elm_tag_status">
                <option value="A" {if $tag_data.status == "A"}selected="selected"{/if}>{__("active")}</option>
                <option value="D" {if $tag_data.status == "D"}selected="selected"{/if}>{__("disabled")}</option>
            </select>
        </div>
    </div>

</div>

{capture name="buttons"}
    {include file="buttons/save_cancel.tpl" but_name="dispatch[product_tags.update]" cancel_action="close" save=$tag_data.tag_id}
{/capture}

</form>

{/capture}

{include file="common/mainbox.tpl" 
    title=($tag_data.tag_id) ? $tag_data.name : __("product_tags.new_tag")
    content=$smarty.capture.mainbox 
    buttons=$smarty.capture.buttons
    select_languages=true
}
