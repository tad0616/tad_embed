<div class="mod-tad-embed">
    <{$toolbar|default:''}>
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