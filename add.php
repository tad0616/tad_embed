<?php
use Xmf\Request;
use XoopsModules\Tadtools\BootstrapTable;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\Utility;

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'tad_embed_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

if (!$tad_embed_adm) {
    redirect_header('index.php', 3, _MD_TADEMBED_NO_PERMISSION);
    exit;
}
/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$ebsn = Request::getInt('ebsn');

switch ($op) {

    //新增資料
    case 'insert_tad_embed':
        if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header('add.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()) ?: _MD_TADEMBED_NO_PERMISSION);
            exit;
        }
        $ebsn = insert_tad_embed();
        header("location: index.php?ebsn=$ebsn");
        exit;

    //更新資料
    case 'update_tad_embed':
        if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header('add.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()) ?: _MD_TADEMBED_NO_PERMISSION);
            exit;
        }
        update_tad_embed($ebsn);
        header("location: index.php?ebsn=$ebsn");
        exit;

    //更新資料
    case 'update_tad_embed_config':
        if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header('index.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()) ?: _MD_TADEMBED_NO_PERMISSION);
            exit;
        }
        update_tad_embed_config($ebsn);
        header("location: index.php?ebsn=$ebsn");
        exit;

    //新增區塊
    case 'select_block':
        select_block();
        break;

    //設定區塊
    case 'tad_embed_form':
        tad_embed_form($ebsn);
        break;

    //刪除資料
    case 'delete_tad_embed':
        if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header('add.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()) ?: _MD_TADEMBED_NO_PERMISSION);
            exit;
        }
        delete_tad_embed($ebsn);
        header('location: add.php');
        exit;

    //預設動作
    default:
        list_all_tad_embed();
        $op = 'list_all_tad_embed';
        break;

}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('now_op', $op);
$xoopsTpl->assign('tad_embed_adm', $tad_embed_adm);
$xoopsTpl->assign('has_blank_theme', tad_embed_has_blank_theme());
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoTheme->addStylesheet('modules/tadtools/css/my-input.css');
$xoTheme->addStylesheet('modules/tad_embed/css/module.css?v=' . filemtime(__DIR__ . '/css/module.css'));
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------function區--------------*/
//tad_embed編輯表單
function tad_embed_form($ebsn = '')
{
    global $xoopsDB, $xoopsUser, $xoopsTpl;
    require_once XOOPS_ROOT_PATH . '/class/xoopsformloader.php';
    require_once XOOPS_ROOT_PATH . '/class/xoopsblock.php';
    //include_once(XOOPS_ROOT_PATH."/class/xoopseditor/xoopseditor.php");

    //抓取預設值
    if (!empty($ebsn)) {
        $DBV = get_tad_embed($ebsn);
    } else {
        $DBV = [];
    }

    //預設值設定

    //設定「ebsn」欄位預設值
    $ebsn = (!isset($DBV['ebsn'])) ? $ebsn : $DBV['ebsn'];
    $xoopsTpl->assign('ebsn', $ebsn);

    //設定「blockid」欄位預設值
    $blockid = (!isset($DBV['blockid'])) ? Request::getInt('blockid') : (int) $DBV['blockid'];
    $xoopsTpl->assign('blockid', $blockid);

    //設定「width」欄位預設值
    $width = (!isset($DBV['width'])) ? '100%' : $DBV['width'];
    $xoopsTpl->assign('width', $width);

    //設定「height」欄位預設值
    $height = (!isset($DBV['height'])) ? '800px' : $DBV['height'];
    $xoopsTpl->assign('height', $height);

    //設定「border」欄位預設值
    $border = (!isset($DBV['border'])) ? '0' : (string) $DBV['border'];
    $xoopsTpl->assign('border', $border);

    //設定「note」欄位預設值
    $note = (!isset($DBV['note'])) ? '' : $DBV['note'];
    $xoopsTpl->assign('note', $note);

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('newblocks') . '` WHERE `bid` = ?';
    $result = Utility::query($sql, 'i', [$blockid]) or Utility::web_error($sql, __FILE__, __LINE__);

    $row = $xoopsDB->fetchArray($result);
    if (!is_array($row)) {
        $row = [];
    }

    //設定「title」欄位預設值
    $title = (!isset($DBV['title'])) ? ($row['title'] ?? '') : $DBV['title'];
    $xoopsTpl->assign('title', $title);

    //設定「options」欄位預設值
    $options = (!isset($DBV['options'])) ? ($row['options'] ?? '') : $DBV['options'];
    $xoopsTpl->assign('options', $options);

    //設定「scrolling」欄位預設值
    $scrolling = (!isset($DBV['scrolling'])) ? 'auto' : $DBV['scrolling'];
    $xoopsTpl->assign('scrolling', $scrolling);

    //設定「uid」欄位預設值
    $user_uid = ($xoopsUser) ? (int) $xoopsUser->uid() : 0;
    $uid = (!isset($DBV['uid'])) ? $user_uid : (int) $DBV['uid'];
    $xoopsTpl->assign('user_uid', $uid);

    //設定「update_date」欄位預設值
    $update_date = (!isset($DBV['update_date'])) ? date('Y-m-d H:i:s') : $DBV['update_date'];
    $xoopsTpl->assign('update_date', $update_date);

    //設定「counter」欄位預設值
    $counter = (!isset($DBV['counter'])) ? null : $DBV['counter'];
    $xoopsTpl->assign('counter', $counter);

    $op = (empty($ebsn)) ? 'insert_tad_embed' : 'update_tad_embed';
    //$op="replace_tad_embed";
    $xoopsTpl->assign('op', $op);
    $xoopsTpl->assign('xoops_token', $GLOBALS['xoopsSecurity']->getTokenHTML());

    $FormValidator = new FormValidator('#myForm', true);
    $FormValidator->render();

    $options_html = '';
    if (!empty($row)) {
        $row['options'] = $options;
        $row['title'] = $title;

        $Block = new \XoopsBlock($row);

        $options_form = $Block->getOptions();
        if ($options_form) {
            $XoopsFormLabel = new \XoopsFormLabel(_MD_TADEMBED_BLOCK_OPTIONS, $options_form);
            $options_html = $XoopsFormLabel->render();
        }
    }

    $xoopsTpl->assign('options', $options_html);
}

//取得所有區塊
function get_block_id_opt($blockid = '')
{
    global $xoopsDB;

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('newblocks') . '` WHERE `visible`=1';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $option = '';

    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        //以下會產生這些變數： $ebsn , $blockid , $width , $height , $border , $note , $title , $uid , $update_date , $counter
        foreach ($all as $k => $v) {
            $$k = $v;
        }
        $selected = $blockid == $bid ? 'selected' : '';
        $option .= "<option value='$bid' $selected>$name</option>";
    }

    return $option;
}

//新增tad_embed計數器
function add_tad_embed_counter($ebsn = '')
{
    global $xoopsDB;
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_embed') . '` SET `counter` = `counter` + 1 WHERE `ebsn` = ?';
    Utility::query($sql, 'i', [$ebsn]) or Utility::web_error($sql, __FILE__, __LINE__);

}

//新增資料到tad_embed中
function insert_tad_embed()
{
    global $xoopsDB, $xoopsUser;

    //取得使用者編號
    $uid = ($xoopsUser) ? (int) $xoopsUser->uid() : 0;

    $border = (string) (Request::getInt('border', 0, 'POST') === 1 ? '1' : '0');
    $blockid = Request::getInt('blockid', 0, 'POST');
    $scrolling = tad_embed_sanitize_scrolling(Request::getString('scrolling', 'auto', 'POST'));
    $width = tad_embed_sanitize_dimension(Request::getString('width', '100%', 'POST'), '100%');
    $title = Request::getString('title', '', 'POST');
    $note = Request::getString('note', '', 'POST');
    $height = tad_embed_sanitize_dimension(Request::getString('height', '800px', 'POST'), '800px');

    $raw_options = Request::getArray('options', [], 'POST');
    $options = !empty($raw_options) ? implode('|', $raw_options) : '';

    $now = date('Y-m-d H:i:s', xoops_getUserTimestamp(time()));
    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_embed') . '`
    (`blockid`, `width`, `height`, `border`, `note`, `title`, `options`, `scrolling`, `uid`, `update_date`, `http_referer`, `counter`)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)';
    Utility::query($sql, 'isssssssiss', [$blockid, $width, $height, $border, $note, $title, $options, $scrolling, $uid, $now, '']) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得最後新增資料的流水編號
    $ebsn = $xoopsDB->getInsertId();

    return $ebsn;
}

//更新tad_embed某一筆資料
function update_tad_embed($ebsn = '')
{
    global $xoopsDB, $xoopsUser;

    //取得使用者編號
    $uid = ($xoopsUser) ? (int) $xoopsUser->uid() : 0;

    $border = (string) (Request::getInt('border', 0, 'POST') === 1 ? '1' : '0');
    $blockid = Request::getInt('blockid', 0, 'POST');

    $scrolling = tad_embed_sanitize_scrolling(Request::getString('scrolling', 'auto', 'POST'));
    $width = tad_embed_sanitize_dimension(Request::getString('width', '100%', 'POST'), '100%');
    $height = tad_embed_sanitize_dimension(Request::getString('height', '800px', 'POST'), '800px');

    $title = Request::getString('title', '', 'POST');
    $note = Request::getString('note', '', 'POST');
    $raw_options = Request::getArray('options', [], 'POST');
    $options = !empty($raw_options) ? implode('|', $raw_options) : '';

    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_embed') . '` SET
    `blockid` = ?,
    `width` = ?,
    `height` = ?,
    `border` = ?,
    `note` = ?,
    `title` = ?,
    `options` = ?,
    `scrolling` = ?,
    `uid` = ?
    WHERE `ebsn` = ?';
    Utility::query($sql, 'isssssssii', [$blockid, $width, $height, $border, $note, $title, $options, $scrolling, $uid, $ebsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    return $ebsn;
}

//更新tad_embed某一筆資料
function update_tad_embed_config($ebsn = '')
{
    global $xoopsDB;

    $border = (string) (Request::getInt('border', 0, 'POST') === 1 ? '1' : '0');
    $blockid = Request::getInt('blockid', 0, 'POST');

    $scrolling = tad_embed_sanitize_scrolling(Request::getString('scrolling', 'auto', 'POST'));
    $width = tad_embed_sanitize_dimension(Request::getString('width', '100%', 'POST'), '100%');
    $height = tad_embed_sanitize_dimension(Request::getString('height', '800px', 'POST'), '800px');

    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_embed') . '` SET
    `blockid` = ?,
    `width` = ?,
    `height` = ?,
    `border` = ?,
    `scrolling` = ?
    WHERE `ebsn` = ?';
    Utility::query($sql, 'issssi', [$blockid, $width, $height, $border, $scrolling, $ebsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    return $ebsn;
}

//列出所有tad_embed資料
function list_all_tad_embed()
{
    global $xoopsDB, $xoopsTpl;

    BootstrapTable::render(false, false, true);

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_embed') . '` ORDER BY `update_date` DESC';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $all_content = [];
    $i = 0;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $all_content[$i] = $all;

        $border = (1 == $all['border']) ? _YES : _NO;
        $uid = (int) $all['uid'];
        $uid_name = \XoopsUser::getUnameFromId($uid, 1);
        if (empty($uid_name)) {
            $uid_name = \XoopsUser::getUnameFromId($uid, 0);
        }
        $all_content[$i]['uid_name'] = $uid_name;
        $all_content[$i]['border'] = $border;
        $i++;
    }

    $xoopsTpl->assign('all_content', $all_content);
    $xoopsTpl->assign('item_count', count($all_content));
    $xoopsTpl->assign('total', count($all_content));

    $SweetAlert2 = new SweetAlert2();
    $SweetAlert2->setVar('method', 'post');
    $SweetAlert2->render('delete_tad_embed_func', 'add.php?', [
        'op' => 'delete_tad_embed',
        'XOOPS_TOKEN_REQUEST' => $GLOBALS['xoopsSecurity']->createToken(),
        'ebsn',
    ]);
}

//刪除tad_embed某筆資料資料
function delete_tad_embed($ebsn = '')
{
    global $xoopsDB;
    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_embed') . '` WHERE `ebsn` = ?';
    Utility::query($sql, 'i', [$ebsn]) or Utility::web_error($sql, __FILE__, __LINE__);

}

function select_block()
{
    global $xoopsTpl;
    $pageblockHandler = \XoopsModules\Tad_embed\Helper::getInstance()->getHandler('PageBlock');
    $allblocks = $pageblockHandler->getAllBlocks();
    $allcustomblocks = $pageblockHandler->getAllCustomBlocks();
    $arr = $allblocks + $allcustomblocks;
    $xoopsTpl->assign('arr', $arr);
}
