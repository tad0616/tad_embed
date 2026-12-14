<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
tad_embed_send_frame_header();
$xoopsConfig['theme_set'] = 'blank_theme';
$GLOBALS['xoopsOption']['template_main'] = 'tad_embed_demo.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------秀出結果區--------------*/
$op = Request::getString('op');
$ebsn = Request::getInt('ebsn');
// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;

$embed = get_tad_embed($ebsn);
$block = !empty($embed) ? blockShow($ebsn, $embed) : '';

$safe_width = tad_embed_sanitize_dimension($embed['width'] ?? '');
$safe_border = ((string) ($embed['border'] ?? '0') === '1') ? '1' : '0';
$width_smarty = $safe_width === '' ? '' : "width: {$safe_width};";
$height_smarty = '';
$border_smarty = $safe_border === '0' ? '' : 'border: 1px solid gray;';

$xoopsTpl->assign('embed_title', $embed['title'] ?? 'embed demo');
$xoopsTpl->assign('width', $width_smarty);
$xoopsTpl->assign('height', $height_smarty);
$xoopsTpl->assign('border', $border_smarty);
$xoopsTpl->assign('content', $block);
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------function區--------------*/

function blockShow($ebsn, $bb = null)
{
    global $xoopsDB;
    if (empty($bb)) {
        $bb = get_tad_embed($ebsn);
    }
    if (empty($bb)) {
        return '';
    }
    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('newblocks') . '` WHERE `bid` =?';
    $result = Utility::query($sql, 'i', [$bb['blockid']]) or Utility::web_error($sql, __FILE__, __LINE__);

    require_once XOOPS_ROOT_PATH . '/class/xoopsblock.php';
    require_once XOOPS_ROOT_PATH . '/class/template.php';
    $row = $xoopsDB->fetchArray($result);
    if (empty($row)) {
        return '';
    }
    $row['options'] = $bb['options'];
    $row['title'] = $bb['title'];

    $XoopsBlock = new \XoopsBlock($row);
    $template = new \XoopsTpl();

    $template->caching = 0;
    $tplName = ($tplName = $XoopsBlock->getVar('template')) ? "db:$tplName" : 'db:system_block_dummy.tpl';

    $cacheid = 'blk_' . $ebsn . '_' . md5($_SERVER['REQUEST_URI'] ?? '');

    $block = '<base target="_blank">';
    if (!$template->isCached($tplName, $cacheid)) {
        //$xoopsLogger->addBlock( $XoopsBlock->getVar('title') );
        if (!($bresult = $XoopsBlock->buildBlock())) {
            return false;
        }
        $template->assign('block', $bresult);
        $block .= $template->fetch($tplName, $cacheid);
    } else {
        //$xoopsLogger->addBlock($XoopsBlock->getVar('name'), true, 0);
        $block .= $template->fetch($tplName, $cacheid);
    }

    $now = date('Y-m-d H:i:s', xoops_getUserTimestamp(time()));
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_embed') . '` SET `update_date` = ?, `http_referer`= ?, `counter` = `counter` + 1 WHERE `ebsn` = ?';
    Utility::query($sql, 'ssi', [$now, Request::getString('HTTP_REFERER', '', 'SERVER'), $ebsn]);

    //$block=$template->display($tplName);
    return $block;
}
