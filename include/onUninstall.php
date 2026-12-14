<?php

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

function xoops_module_uninstall_tad_embed(&$module)
{
    global $xoopsDB;
    $date = date('Ymd');
    $src = XOOPS_ROOT_PATH . '/uploads/tad_embed';
    if (is_dir($src)) {
        rename($src, XOOPS_ROOT_PATH . "/uploads/tad_embed_bak_{$date}");
    }

    return true;
}
