<div class="mod-tad-embed">
    <{$toolbar|default:''}>
    <{if $tad_embed_adm && isset($has_blank_theme) && !$has_blank_theme}>
        <div class="tad-embed-alert-warning" role="alert">
            <i class="fa fa-triangle-exclamation" aria-hidden="true"></i>
            <span><{$smarty.const._MD_TADEMBED_MISSING_BLANK_THEME}></span>
        </div>
    <{/if}>
    <{include file="$xoops_rootpath/modules/tad_embed/templates/op_`$now_op`.tpl"}>
</div>

<script>
<{literal}>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.bootstrap && typeof window.bootstrap.Tooltip === 'function') {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
                new window.bootstrap.Tooltip(el);
            });
        }
    });
<{/literal}>
</script>