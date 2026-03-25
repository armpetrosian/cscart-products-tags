{** Список бирок товаров **}

{capture name="mainbox"}

<form action="{""|fn_url}" method="post" name="product_tags_form" id="product_tags_form">

{include file="common/pagination.tpl" save_current_page=true save_current_url=true div_id="pagination_contents"}

{$c_url=$config.current_url|fn_query_remove:"sort_by":"sort_order"}

{if $tags}
    {capture name="product_tags_table"}
        <div class="table-responsive-wrapper longtap-selection">
            <table width="100%" class="table table-middle table--relative table-responsive">
            <thead
                data-ca-bulkedit-default-object="true"
                data-ca-bulkedit-component="defaultObject"
            >
            <tr>
                <th width="6%" class="left mobile-hide">
                    {include file="common/check_items.tpl" check_statuses=''|fn_get_default_statuses:true}
                </th>
                <th width="10%">{__("id")}</th>
                <th width="30%">{__("name")}</th>
                <th width="15%">{__("product_tags.material")}</th>
                <th width="15%">{__("product_tags.shape")}</th>
                <th width="10%">{__("product_tags.size")}</th>
                <th width="8%" class="right">{__("status")}</th>
                <th width="6%" class="right">&nbsp;</th>
            </tr>
            </thead>
            <tbody>
            {foreach from=$tags item=tag}
            <tr class="cm-row-status-{$tag.status|lower} cm-longtap-target"
                data-ca-longtap-action="setCheckBox"
                data-ca-longtap-target="input.cm-item"
                data-ca-id="{$tag.tag_id}"
            >
                <td width="6%" class="left mobile-hide">
                    <input type="checkbox" name="tag_ids[]" value="{$tag.tag_id}" class="cm-item cm-item-status-{$tag.status|lower} hide" />
                </td>
                <td width="10%" data-th="{__("id")}">
                    <a href="{"product_tags.update?tag_id=`$tag.tag_id`"|fn_url}">{$tag.tag_id}</a>
                </td>
                <td width="30%" data-th="{__("name")}">
                    <a href="{"product_tags.update?tag_id=`$tag.tag_id`"|fn_url}" class="row-status">{$tag.name}</a>
                </td>
                <td width="15%" data-th="{__("product_tags.material")}">
                    {if $tag.material}
                        {__("product_tags.material_`$tag.material`")}
                    {else}
                        &mdash;
                    {/if}
                </td>
                <td width="15%" data-th="{__("product_tags.shape")}">
                    {if $tag.shape}
                        {__("product_tags.shape_`$tag.shape`")}
                    {else}
                        &mdash;
                    {/if}
                </td>
                <td width="10%" data-th="{__("product_tags.size")}">
                    {if $tag.length && $tag.width}
                        {$tag.length} x {$tag.width} мм
                    {else}
                        &mdash;
                    {/if}
                </td>
                <td width="8%" class="right" data-th="{__("status")}">
                    {include file="common/select_popup.tpl" 
                        id=$tag.tag_id 
                        status=$tag.status 
                        hidden=false 
                        object_id_name="tag_id" 
                        table="product_tags"
                    }
                </td>
                <td width="6%" class="right">
                    {capture name="tools_list"}
                        <li>{btn type="list" text=__("edit") href="product_tags.update?tag_id=`$tag.tag_id`"}</li>
                        <li>{btn type="list" text=__("delete") class="cm-confirm" href="product_tags.delete?tag_id=`$tag.tag_id`" method="POST"}</li>
                    {/capture}
                    <div class="hidden-tools">
                        {dropdown content=$smarty.capture.tools_list}
                    </div>
                </td>
            </tr>
            {/foreach}
            </tbody>
            </table>
        </div>
    {/capture}

    {include file="common/context_menu_wrapper.tpl"
        form="product_tags_form"
        object="product_tags"
        items=$smarty.capture.product_tags_table
    }
{else}
    <p class="no-items">{__("no_data")}</p>
{/if}

{include file="common/pagination.tpl" div_id="pagination_contents"}

</form>

{/capture}

{capture name="buttons"}
    {capture name="tools_list"}
        {if $tags}
            <li>{btn type="delete_selected" dispatch="dispatch[product_tags.m_delete]" form="product_tags_form"}</li>
        {/if}
    {/capture}
    {dropdown content=$smarty.capture.tools_list}
{/capture}

{capture name="adv_buttons"}
    {include file="common/tools.tpl" 
        tool_href="product_tags.add" 
        prefix="top" 
        title=__("product_tags.add_tag") 
        hide_tools=true 
        icon="icon-plus"
    }
{/capture}

{include file="common/mainbox.tpl" 
    title=__("product_tags.product_tags") 
    content=$smarty.capture.mainbox 
    buttons=$smarty.capture.buttons 
    adv_buttons=$smarty.capture.adv_buttons
    select_languages=true
}
