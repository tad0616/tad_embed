<div class="tad-embed-header">
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <h1 id="tad-embed-list-heading" class="tad-embed-title"><{$smarty.const._MD_TAD_EMBED_LIST}></h1>
        <span class="tad-embed-badge">共 <{$item_count|default:0|escape}> 筆</span>
    </div>
    <div class="tad-embed-actions">
        <a href="add.php?op=select_block" class="btn btn-primary">
            <i class="fa fa-square-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}>
        </a>
    </div>
</div>

<{if $all_content|default:false}>
    <div tabindex="0" role="region" aria-labelledby="tad-embed-list-heading" class="table-responsive tad-embed-table-wrap">
        <table class="table table-hover"
            data-toggle="table"
            data-pagination="true"
            data-page-size="20"
            data-page-list="[10, 20, 50, 100, All]"
            data-search="true"
            data-mobile-responsive="true"
            data-sticky-header="true">
            <caption class="visually-hidden"><{$smarty.const._MD_TAD_EMBED_LIST}></caption>
            <thead>
                <tr>
                    <th scope="col" data-sortable="true"><{$smarty.const._MD_TADEMBED_BLOCKID}></th>
                    <th scope="col" data-sortable="true"><{$smarty.const._MD_TADEMBED_TITLE}></th>
                    <th scope="col" data-sortable="true"><{$smarty.const._MD_TADEMBED_WIDTH}></th>
                    <th scope="col" data-sortable="true"><{$smarty.const._MD_TADEMBED_HEIGHT}></th>
                    <th scope="col" data-sortable="true"><{$smarty.const._MD_TADEMBED_BORDER}></th>
                    <th scope="col" data-sortable="true"><{$smarty.const._MD_TADEMBED_UID}></th>
                    <th scope="col" data-sortable="true"><{$smarty.const._MD_TADEMBED_UPDATE_DATE}></th>
                    <th scope="col" data-sortable="true"><{$smarty.const._MD_TADEMBED_COUNTER}></th>
                    <th scope="col" data-sortable="false"><{$smarty.const._TAD_FUNCTION}></th>
                </tr>
            </thead>
            <tbody>
            <{foreach from=$all_content item=data}>
                <tr>
                    <td><{$data.blockid|escape}></td>
                    <td><a href="index.php?ebsn=<{$data.ebsn|escape}>" class="fw-semibold"><{$data.title|escape}></a></td>
                    <td><{$data.width|escape}></td>
                    <td><{$data.height|escape}></td>
                    <td><{$data.border|escape}></td>
                    <td><{$data.uid_name|escape}></td>
                    <td><{$data.update_date|escape}></td>
                    <td><{$data.counter|escape}></td>
                    <td>
                        <div class="tad-embed-actions">
                            <a href="add.php?op=tad_embed_form&amp;ebsn=<{$data.ebsn|escape}>" class="btn btn-warning" aria-label="<{$smarty.const._TAD_EDIT}>「<{$data.title|escape}>」">
                                <i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>
                            </a>
                            <button type="button" onclick="delete_tad_embed_func(<{$data.ebsn|escape}>);" class="btn btn-danger" aria-label="<{$smarty.const._TAD_DEL}>「<{$data.title|escape}>」">
                                <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                            </button>
                        </div>
                    </td>
                </tr>
            <{/foreach}>
            </tbody>
        </table>
    </div>
<{else}>
    <div class="tad-embed-empty">
        <h2><{$smarty.const._MD_TADEMBED_SELECT_BLOCK}></h2>
    </div>
<{/if}>