<div class="tad-embed-header">
    <div>
        <h1 id="tad-embed-select-heading" class="tad-embed-title"><{$smarty.const._MD_TADEMBED_SELECT_BLOCK}></h1>
    </div>
    <div class="tad-embed-actions">
        <a href="add.php" class="btn btn-outline-dark">
            <i class="fa fa-arrow-left" aria-hidden="true"></i> <{$smarty.const._MD_TAD_EMBED_LIST}>
        </a>
    </div>
</div>

<div class="tad-embed-panel">
    <form action="add.php" method="post" id="myForm" aria-labelledby="tad-embed-select-heading">
        <div class="row g-3 align-items-center">
            <label for="select_blockid" class="col-md-2 col-form-label text-md-end">
                <{$smarty.const._MD_TADEMBED_SELECT_BLOCK}>
            </label>
            <div class="col-md-8">
                <select name="blockid" id="select_blockid" class="form-select">
                    <{foreach from=$arr|default:[] key=blockid item=blockName}>
                        <option value="<{$blockid|escape}>"><{$blockName|default:''|escape}></option>
                    <{/foreach}>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <input type="hidden" name="op" value="tad_embed_form">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
                </button>
            </div>
        </div>
    </form>
</div>