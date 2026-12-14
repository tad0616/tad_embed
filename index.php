<?php
use Xmf\Request;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'tad_embed_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$ebsn = Request::getInt('ebsn');

switch ($op) {
    default:
        list_tad_embed($ebsn);
        $op = 'list_tad_embed';
        break;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('tad_embed_adm', $tad_embed_adm);
$xoopsTpl->assign('has_blank_theme', tad_embed_has_blank_theme());
$xoopsTpl->assign('now_op', $op);
$xoTheme->addStylesheet('modules/tad_embed/css/module.css?v=' . filemtime(__DIR__ . '/css/module.css'));
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------function區--------------*/
function list_tad_embed($ebsn)
{
    global $xoopsDB, $xoopsTpl, $tad_embed_adm;

    $sql = 'SELECT `ebsn`, `title` FROM `' . $xoopsDB->prefix('tad_embed') . '` ORDER BY `ebsn` DESC';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $menu = [];
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $menu[] = $all;
    }
    $xoopsTpl->assign('menu', $menu);

    $xoopsTpl->assign('ebsn', $ebsn);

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
    $embed['http_referer'] = tad_embed_sanitize_url($embed['http_referer'] ?? '');

    $width_smarty = $safe_width === '' ? '' : "width: {$safe_width};";
    $height_smarty = $safe_height === '' ? '' : "height: {$safe_height};";
    $border_smarty = $safe_border === '0' ? 'border:none;' : 'border: 1px solid gray;';

    //高亮度語法
    Utility::prism();

    $xoopsTpl->assign('width_smarty', $width_smarty);
    $xoopsTpl->assign('height_smarty', $height_smarty);
    $xoopsTpl->assign('border_smarty', $border_smarty);
    $xoopsTpl->assign('embed', $embed);

    if ($tad_embed_adm) {
        $xoopsTpl->assign('xoops_token', $GLOBALS['xoopsSecurity']->getTokenHTML());
        $SweetAlert2 = new SweetAlert2();
        $SweetAlert2->setVar('method', 'post');
        $SweetAlert2->render('delete_tad_embed_func', 'add.php?', [
            'op' => 'delete_tad_embed',
            'XOOPS_TOKEN_REQUEST' => $GLOBALS['xoopsSecurity']->createToken(),
            'ebsn',
        ]);
    }
}
