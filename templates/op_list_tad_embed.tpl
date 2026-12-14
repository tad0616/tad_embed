<div class="tad-embed-header">
    <div>
        <h1 class="tad-embed-title"><{$smarty.const._MD_TADEMBED_PREVIEW}></h1>
    </div>
    <{if $tad_embed_adm}>
        <div class="tad-embed-actions">
            <{if $ebsn && $embed}>
                <a href="add.php?op=tad_embed_form&amp;ebsn=<{$ebsn|escape}>" class="btn btn-warning" aria-label="<{$smarty.const._TAD_EDIT}>「<{$embed.title|default:''|escape}>」">
                    <i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>
                </a>
                <button type="button" onclick="delete_tad_embed_func(<{$ebsn|escape}>);" class="btn btn-danger" aria-label="<{$smarty.const._TAD_DEL}>「<{$embed.title|default:''|escape}>」">
                    <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                </button>
            <{/if}>
            <a href="add.php?op=select_block" class="btn btn-success">
                <i class="fa fa-square-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}>
            </a>
        </div>
    <{/if}>
</div>

<div class="tad-embed-panel">
    <div class="row g-2 align-items-center">
        <div class="col-md-9">
            <label for="tad_embed_select" class="visually-hidden"><{$smarty.const._MD_TADEMBED_SELECT_BLOCK}></label>
            <select id="tad_embed_select" onchange="if (this.value !== '') { location.href='index.php?ebsn=' + encodeURIComponent(this.value); } else { location.href='index.php'; }" class="form-select">
                <option value=""><{$smarty.const._MD_TADEMBED_SELECT_BLOCK}></option>
                <{foreach from=$menu|default:[] item=block}>
                    <option value="<{$block.ebsn|escape}>" <{if $block.ebsn == $ebsn}>selected<{/if}>><{$block.title|escape}></option>
                <{/foreach}>
            </select>
        </div>
        <{if $ebsn && $embed}>
            <div class="col-md-3 d-grid">
                <a href="page.php?ebsn=<{$ebsn|escape}>" class="btn btn-outline-dark">
                    <i class="fa fa-up-right-from-square" aria-hidden="true"></i> <{$smarty.const._MD_TADEMBED_PAGE}>
                </a>
            </div>
        <{/if}>
    </div>
</div>

<{if $ebsn && $embed}>
    <section aria-labelledby="tad-embed-code-heading">
        <div class="tad-embed-section-head">
            <h2 id="tad-embed-code-heading" class="tad-embed-section-title">
                <label for="embed_code" class="mb-0"><{$smarty.const._MD_TADEMBED_COPY}></label>
            </h2>
            <button type="button" id="copy_embed_btn" class="btn btn-primary">
                <i class="fa fa-copy" aria-hidden="true"></i> <{$smarty.const._MD_TADEMBED_COPY}>
            </button>
        </div>

        <textarea class="form-control tad-embed-code" id="embed_code" autocorrect="off" autocapitalize="none" spellcheck="false"><base target="_parent">
<iframe src="<{$xoops_url|escape}>/modules/tad_embed/tad_embed_demo.php?ebsn=<{$ebsn|escape}>" style="<{$width_smarty|default:''|escape}> <{$height_smarty|default:''|escape}> <{$border_smarty|default:''|escape}>" scrolling="<{$embed.scrolling|default:'auto'|escape}>" title="<{$embed.title|default:'embed'|escape}>"></iframe></textarea>

        <div id="copyMessage" class="tad-embed-copy-status" role="status" aria-live="polite"><{$smarty.const._MD_TADEMBED_COPIED}></div>
    </section>

    <section aria-labelledby="tad-embed-preview-heading">
        <div class="tad-embed-section-head">
            <h2 id="tad-embed-preview-heading" class="tad-embed-section-title"><{$smarty.const._MD_TADEMBED_DEMO}></h2>
        </div>

        <div class="tad-embed-panel">
            <form action="add.php" method="post" id="myForm" aria-labelledby="tad-embed-preview-heading">
                <{$xoops_token|default:''}>
                <div class="row g-2 align-items-center">
                    <div class="col-sm-6 col-lg-3">
                        <div class="input-group">
                            <label for="width" class="input-group-text"><{$smarty.const._MD_TADEMBED_WIDTH}></label>
                            <input type="text" name="width" class="form-control" value="<{$embed.width|default:''|escape}>" id="width" autocorrect="off" autocapitalize="none" spellcheck="false">
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="input-group">
                            <label for="height" class="input-group-text"><{$smarty.const._MD_TADEMBED_HEIGHT}></label>
                            <input type="text" name="height" class="form-control" value="<{$embed.height|default:''|escape}>" id="height" autocorrect="off" autocapitalize="none" spellcheck="false">
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <div class="input-group">
                            <label for="border" class="input-group-text"><{$smarty.const._MD_TADEMBED_BORDER}></label>
                            <select name="border" id="border" class="form-select validate[required]">
                                <option value="0" <{if $embed.border != '1'}>selected<{/if}>><{$smarty.const._NO}></option>
                                <option value="1" <{if $embed.border == '1'}>selected<{/if}>><{$smarty.const._YES}></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="input-group">
                            <label for="scrolling" class="input-group-text"><{$smarty.const._MD_TADEMBED_SCROLLING2}></label>
                            <select name="scrolling" id="scrolling" class="form-select validate[required]">
                                <option value="no" <{if $embed.scrolling == 'no'}>selected<{/if}>><{$smarty.const._MD_TADEMBED_NO}></option>
                                <option value="yes" <{if $embed.scrolling == 'yes'}>selected<{/if}>><{$smarty.const._MD_TADEMBED_YES}></option>
                                <option value="auto" <{if $embed.scrolling == 'auto'}>selected<{/if}>><{$smarty.const._MD_TADEMBED_AUTO}></option>
                            </select>
                            <{if $tad_embed_adm && $ebsn}>
                                <input type="hidden" name="ebsn" value="<{$ebsn|escape}>">
                                <input type="hidden" name="blockid" value="<{$embed.blockid|default:0|escape}>">
                                <input type="hidden" name="op" value="update_tad_embed_config">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
                                </button>
                            <{/if}>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="tad-embed-preview-frame">
            <iframe id="embed_demo" src="<{$xoops_url|escape}>/modules/tad_embed/tad_embed_demo.php?ebsn=<{$ebsn|escape}>" style="<{$width_smarty|default:''|escape}> <{$height_smarty|default:''|escape}> <{$border_smarty|default:''|escape}>" scrolling="<{$embed.scrolling|default:'auto'|escape}>" title="<{$embed.title|default:'embed demo'|escape}>">
            </iframe>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const embedDemoUrl = '<{$xoops_url|escape:"javascript"}>/modules/tad_embed/tad_embed_demo.php?ebsn=<{$ebsn|escape}>';
            const embedTitle = '<{$embed.title|default:"embed"|escape:"javascript"}>';
<{literal}>
            const embedCodeTextarea = document.getElementById('embed_code');
            const copyEmbedBtn = document.getElementById('copy_embed_btn');
            const demoIframe = document.getElementById('embed_demo');

            document.getElementById('width').addEventListener('input', updateEmbedCode);
            document.getElementById('height').addEventListener('input', updateEmbedCode);
            document.getElementById('border').addEventListener('change', updateEmbedCode);
            document.getElementById('scrolling').addEventListener('change', updateEmbedCode);

            function updateEmbedCode() {
                const width = document.getElementById('width').value.trim();
                const height = document.getElementById('height').value.trim();
                const border = document.getElementById('border').value === '1' ? '1px solid gray' : '0';
                const scrolling = document.getElementById('scrolling').value;

                const newEmbedCode = '<base target="_parent">\n<iframe src="' + embedDemoUrl + '" style="width: ' + width + '; height: ' + height + '; border: ' + border + ';" scrolling="' + scrolling + '" title="' + embedTitle.replace(/"/g, '&quot;') + '"></iframe>';
                embedCodeTextarea.value = newEmbedCode;

                demoIframe.style.width = width;
                demoIframe.style.height = height;
                demoIframe.style.border = border;
                demoIframe.setAttribute('scrolling', scrolling);
            }

            function copyEmbedCode() {
                embedCodeTextarea.select();
                const showCopied = function () {
                    const copyMessage = document.getElementById('copyMessage');
                    copyMessage.style.display = 'block';
                    setTimeout(function () {
                        copyMessage.style.display = 'none';
                    }, 2000);
                };
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(embedCodeTextarea.value).then(showCopied).catch(function () {
                        document.execCommand('copy');
                        showCopied();
                    });
                } else {
                    document.execCommand('copy');
                    showCopied();
                }
            }

            embedCodeTextarea.addEventListener('click', copyEmbedCode);
            if (copyEmbedBtn) {
                copyEmbedBtn.addEventListener('click', copyEmbedCode);
            }
        });
<{/literal}>
    </script>
<{else}>
    <div class="tad-embed-empty">
        <h2><{$smarty.const._MD_TADEMBED_SELECT_BLOCK}></h2>
    </div>
<{/if}>

<{if $tad_embed_adm && $ebsn && $embed.http_referer|default:''}>
    <div class="tad-embed-referer">
        <span><{$smarty.const._MD_TADEMBED_HTTP_REFERER}>：</span>
        <a href="<{$embed.http_referer|escape}>" target="_blank" rel="noopener noreferrer"><{$embed.http_referer|escape}><span class="visually-hidden">（另開新視窗）</span></a>
    </div>
<{/if}>