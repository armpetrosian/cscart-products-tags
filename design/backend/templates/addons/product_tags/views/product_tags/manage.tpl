{** Список бирок товаров **}

{capture name="mainbox"}

<form action="{""|fn_url}" method="post" name="product_tags_form" id="product_tags_form">

{include file="common/pagination.tpl" save_current_page=true save_current_url=true div_id="pagination_contents"}

{if $tags}
    <div class="table-responsive-wrapper">
        <table width="100%" class="table table-middle table-responsive">
        <thead>
        <tr>
            <th width="1%" class="left mobile-hide">
                {include file="common/check_items.tpl"}
            </th>
            <th width="7%">{__("id")}</th>
            <th width="8%">{__("image")}</th>
            <th width="30%">{__("name")}</th>
            <th width="14%">{__("product_tags.material")}</th>
            <th width="14%">{__("product_tags.shape")}</th>
            <th width="14%">{__("product_tags.size")}</th>
            <th width="6%">&nbsp;</th>
            <th width="10%" class="right">{__("status")}</th>
        </tr>
        </thead>
        <tbody>
        {foreach $tags as $tag}
            {$edit_url = "product_tags.update?tag_id=`$tag.tag_id`"}
            <tr class="cm-row-status-{$tag.status|lower}">
                <td class="left mobile-hide">
                    <input type="checkbox" name="tag_ids[]" value="{$tag.tag_id}" class="cm-item" />
                </td>
                <td data-th="{__("id")}">
                    <a href="{$edit_url|fn_url}">#{$tag.tag_id}</a>
                </td>
                <td data-th="{__("image")}">
                    {$tag_image = $tag.main_pair.icon|default:$tag.main_pair.detailed}
                    {if $tag_image.image_path}
                        <img src="{$tag_image.image_path}" alt="" width="40" class="product-tags-thumb" />
                    {else}
                        &mdash;
                    {/if}
                </td>
                <td data-th="{__("name")}">
                    <a href="{$edit_url|fn_url}" class="row-status">{if $tag.name}{$tag.name}{else}&mdash;{/if}</a>
                </td>
                <td data-th="{__("product_tags.material")}">
                    {$material_name = $tag.material|fn_product_tags_get_material_name}
                    {if $material_name}{$material_name}{else}&mdash;{/if}
                </td>
                <td data-th="{__("product_tags.shape")}">
                    {$shape_name = $tag.shape|fn_product_tags_get_shape_name}
                    {if $shape_name}{$shape_name}{else}&mdash;{/if}
                </td>
                <td data-th="{__("product_tags.size")}">
                    {if $tag.length > 0 || $tag.width > 0}
                        {$tag.length|floatval} &times; {$tag.width|floatval} {__("product_tags.mm")}
                    {else}
                        &mdash;
                    {/if}
                </td>
                <td class="nowrap">
                    {capture name="tools_list"}
                        <li>{btn type="list" text=__("edit") href=$edit_url}</li>
                        <li>{btn type="list" text=__("delete") class="cm-confirm" href="product_tags.delete?tag_id=`$tag.tag_id`" method="POST"}</li>
                    {/capture}
                    <div class="hidden-tools">
                        {dropdown content=$smarty.capture.tools_list}
                    </div>
                </td>
                <td class="right" data-th="{__("status")}">
                    {include file="common/select_popup.tpl"
                        id=$tag.tag_id
                        status=$tag.status
                        hidden=false
                        object_id_name="tag_id"
                        table="product_tags"
                    }
                </td>
            </tr>
        {/foreach}
        </tbody>
        </table>
    </div>
{else}
    <p class="no-items">{__("no_data")}</p>
{/if}

{include file="common/pagination.tpl" div_id="pagination_contents"}

</form>

{/capture}

{capture name="buttons"}
    {if $tags}
        {capture name="tools_list"}
            <li>{btn type="delete_selected" dispatch="dispatch[product_tags.m_delete]" form="product_tags_form"}</li>
        {/capture}
        {dropdown content=$smarty.capture.tools_list}
    {/if}
{/capture}

{capture name="adv_buttons"}
    {include file="common/tools.tpl" tool_href="product_tags.add" prefix="top" title=__("product_tags.add_tag") hide_tools=true icon="icon-plus"}
{/capture}

{include file="common/mainbox.tpl"
    title=__("product_tags.product_tags")
    content=$smarty.capture.mainbox
    buttons=$smarty.capture.buttons
    adv_buttons=$smarty.capture.adv_buttons
    select_languages=true
}
