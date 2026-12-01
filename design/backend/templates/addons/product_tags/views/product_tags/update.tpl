{** Форма создания / редактирования бирки **}

{$id = $tag_data.tag_id|default:0}

{capture name="mainbox"}

<form action="{""|fn_url}" method="post" name="tag_update_form" id="tag_update_form" class="form-horizontal form-edit" enctype="multipart/form-data">
<input type="hidden" name="tag_id" value="{$id}" />

<div id="content_general">

    <div class="control-group">
        <label class="control-label cm-required" for="elm_tag_name">{__("name")}:</label>
        <div class="controls">
            <input type="text" name="tag_data[name]" id="elm_tag_name" size="55" maxlength="255" value="{$tag_data.name}" class="input-large" />
        </div>
    </div>

    <div class="control-group">
        <label class="control-label" for="elm_tag_description">{__("description")}:</label>
        <div class="controls">
            <textarea name="tag_data[description]" id="elm_tag_description" cols="55" rows="6" class="input-large">{$tag_data.description}</textarea>
        </div>
    </div>

    <div class="control-group">
        <label class="control-label" for="elm_tag_length">{__("product_tags.length")} ({__("product_tags.mm")}):</label>
        <div class="controls">
            <input type="number" min="0" step="0.01" name="tag_data[length]" id="elm_tag_length" value="{if $tag_data.length > 0}{$tag_data.length|floatval}{/if}" class="input-small" />
        </div>
    </div>

    <div class="control-group">
        <label class="control-label" for="elm_tag_width">{__("product_tags.width")} ({__("product_tags.mm")}):</label>
        <div class="controls">
            <input type="number" min="0" step="0.01" name="tag_data[width]" id="elm_tag_width" value="{if $tag_data.width > 0}{$tag_data.width|floatval}{/if}" class="input-small" />
        </div>
    </div>

    <div class="control-group">
        <label class="control-label" for="elm_tag_material">{__("product_tags.material")}:</label>
        <div class="controls">
            <select name="tag_data[material]" id="elm_tag_material">
                <option value="">&mdash; {__("none")} &mdash;</option>
                {foreach $materials as $material_key => $material_name}
                    <option value="{$material_key}" {if $tag_data.material == $material_key}selected="selected"{/if}>{$material_name}</option>
                {/foreach}
            </select>
        </div>
    </div>

    <div class="control-group">
        <label class="control-label" for="elm_tag_shape">{__("product_tags.shape")}:</label>
        <div class="controls">
            <select name="tag_data[shape]" id="elm_tag_shape">
                <option value="">&mdash; {__("none")} &mdash;</option>
                {foreach $shapes as $shape_key => $shape_name}
                    <option value="{$shape_key}" {if $tag_data.shape == $shape_key}selected="selected"{/if}>{$shape_name}</option>
                {/foreach}
            </select>
        </div>
    </div>

    <div class="control-group">
        <label class="control-label">{__("image")}:</label>
        <div class="controls">
            {include file="common/attach_images.tpl"
                image_name="tag_main"
                image_object_type="product_tag"
                image_pair=$tag_data.main_pair
                image_object_id=$id
                no_detailed=true
                hide_titles=true
            }
        </div>
    </div>

    {include file="common/select_status.tpl" input_name="tag_data[status]" id="elm_tag_status" obj=$tag_data}

</div>

</form>

{/capture}

{capture name="buttons"}
    {include file="buttons/save_cancel.tpl"
        but_name="dispatch[product_tags.update]"
        but_role="submit-link"
        but_target_form="tag_update_form"
        save=$id
    }
{/capture}

{if $id}
    {$title = $tag_data.name|default:__("product_tags.product_tags")}
{else}
    {$title = __("product_tags.new_tag")}
{/if}

{include file="common/mainbox.tpl"
    title=$title
    content=$smarty.capture.mainbox
    buttons=$smarty.capture.buttons
    select_languages=$id
}
