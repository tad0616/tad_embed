<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
tad_embed_send_frame_header();
$GLOBALS['xoopsOption']['template_main'] = 'tad_embed_index.tpl';

require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$ebsn = Request::getInt('ebsn');

switch ($op) {
    default:
        show_tad_embed($ebsn);
        $op = 'show_tad_embed';
        break;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('now_op', $op);
$xoopsTpl->assign('tad_embed_adm', $tad_embed_adm);
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoTheme->addStylesheet('modules/tad_embed/css/module.css?v=' . filemtime(__DIR__ . '/css/module.css'));
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------function區--------------*/
function show_tad_embed($ebsn)
{
    global $xoopsTpl;

    if (empty($ebsn)) {
        return;
    }

    $embed = get_tad_embed($ebsn);
    if (empty($embed)) {
        $xoopsTpl->assign('embed', []);
        return;
    }

    $safe_width = tad_embed_sanitize_dimension($embed['width'] ?? '');
    $safe_height = tad_embed_sanitize_dimension($embed['height'] ?? '');
    $safe_border = ((string) ($embed['border'] ?? '0') === '1') ? '1' : '0';
    $embed['width'] = $safe_width;
    $embed['height'] = $safe_height;
    $embed['border'] = $safe_border;
    $embed['scrolling'] = tad_embed_sanitize_scrolling($embed['scrolling'] ?? 'auto');
    $xoopsTpl->assign('embed', $embed);

    $width_smarty = $safe_width === '' ? '' : "width: {$safe_width};";
    $height_smarty = $safe_height === '' ? '' : "height: {$safe_height};";
    $border_smarty = $safe_border === '0' ? 'border:none;' : 'border: 1px solid gray;';

    $xoopsTpl->assign('width_smarty', $width_smarty);
    $xoopsTpl->assign('height_smarty', $height_smarty);
    $xoopsTpl->assign('border_smarty', $border_smarty);

}
