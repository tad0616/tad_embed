<div class="tad-embed-header">
    <div>
        <h1 id="tad-embed-form-heading" class="tad-embed-title"><{$smarty.const._MD_TAD_EMBED_FORM}></h1>
    </div>
    <div class="tad-embed-actions">
        <a href="add.php" class="btn btn-outline-dark">
            <i class="fa fa-arrow-left" aria-hidden="true"></i> <{$smarty.const._MD_TAD_EMBED_LIST}>
        </a>
    </div>
</div>

<div class="tad-embed-panel">
    <form action="add.php" method="post" id="myForm" enctype="multipart/form-data" aria-labelledby="tad-embed-form-heading">
        <{$xoops_token|default:''}>
        <!--標題-->
        <div class="row mb-3 align-items-center">
            <label for="title" class="col-md-2 col-form-label text-md-end">
                <{$smarty.const._MD_TADEMBED_TITLE}>
            </label>
            <div class="col-md-10">
                <input type="text" name="title" class="form-control" value="<{$title|default:''|escape}>" id="title">
            </div>
        </div>

        <{if $options|default:false}>
        <!--設定項目-->
        <div class="row mb-3">
            <div class="col-md-2 col-form-label text-md-end">
                <{$smarty.const._MD_TADEMBED_BLOCK_OPTIONS}>
            </div>
            <div class="col-md-10" id="options">
                <{$options|default:''}>
            </div>
        </div>
        <{/if}>

        <!--寬度與高度-->
        <div class="row mb-3 align-items-center">
            <label for="width" class="col-md-2 col-form-label text-md-end">
                <{$smarty.const._MD_TADEMBED_WIDTH}>
            </label>
            <div class="col-md-4 mb-2 mb-md-0">
                <input type="text" name="width" class="form-control" value="<{$width|default:''|escape}>" id="width" autocorrect="off" autocapitalize="none" spellcheck="false">
            </div>
            <label for="height" class="col-md-2 col-form-label text-md-end">
                <{$smarty.const._MD_TADEMBED_HEIGHT}>
            </label>
            <div class="col-md-4">
                <input type="text" name="height" class="form-control" value="<{$height|default:''|escape}>" id="height" autocorrect="off" autocapitalize="none" spellcheck="false">
            </div>
        </div>

        <!--框線-->
        <fieldset class="row mb-3 align-items-center">
            <legend class="col-md-2 col-form-label text-md-end pt-0">
                <{$smarty.const._MD_TADEMBED_BORDER}>
            </legend>
            <div class="col-md-10">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="border" id="border_1" value="1" <{if $border == '1'}>checked<{/if}>>
                    <label class="form-check-label" for="border_1"><{$smarty.const._YES}></label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="border" id="border_0" value="0" <{if $border != '1'}>checked<{/if}>>
                    <label class="form-check-label" for="border_0"><{$smarty.const._NO}></label>
                </div>
            </div>
        </fieldset>

        <!--捲軸-->
        <fieldset class="row mb-3 align-items-center">
            <legend class="col-md-2 col-form-label text-md-end pt-0">
                <{$smarty.const._MD_TADEMBED_SCROLLING}>
            </legend>
            <div class="col-md-10">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="scrolling" id="scrolling_no" value="no" <{if $scrolling == 'no'}>checked<{/if}>>
                    <label class="form-check-label" for="scrolling_no"><{$smarty.const._MD_TADEMBED_NO}></label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="scrolling" id="scrolling_yes" value="yes" <{if $scrolling == 'yes'}>checked<{/if}>>
                    <label class="form-check-label" for="scrolling_yes"><{$smarty.const._MD_TADEMBED_YES}></label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="scrolling" id="scrolling_auto" value="auto" <{if $scrolling == 'auto'}>checked<{/if}>>
                    <label class="form-check-label" for="scrolling_auto"><{$smarty.const._MD_TADEMBED_AUTO}></label>
                </div>
            </div>
        </fieldset>

        <!--備註-->
        <div class="row mb-4">
            <label for="note" class="col-md-2 col-form-label text-md-end">
                <{$smarty.const._MD_TADEMBED_NOTE}>
            </label>
            <div class="col-md-10">
                <textarea name="note" rows="3" id="note" class="form-control"><{$note|default:''|escape}></textarea>
            </div>
        </div>

        <div class="d-flex justify-content-center gap-2">
            <input type="hidden" name="ebsn" value="<{$ebsn|default:''|escape}>">
            <input type="hidden" name="blockid" value="<{$blockid|default:''|escape}>">
            <input type="hidden" name="op" value="<{$op|default:''|escape}>">
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
            </button>
            <a href="add.php" class="btn btn-outline-dark">
                <{$smarty.const._MD_TADEMBED_CANCEL}>
            </a>
        </div>
    </form>
</div>