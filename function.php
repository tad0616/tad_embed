<?php
use XoopsModules\Tadtools\Utility;
xoops_loadLanguage('main', 'tadtools');

/********************* 自訂函數 ********************
 * @param string $ebsn
 * @return array|false|void
 */

//以流水號取得某筆tad_embed資料
function get_tad_embed($ebsn = '')
{
    global $xoopsDB;
    if (empty($ebsn)) {
        return;
    }

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_embed') . '` WHERE `ebsn` = ?';
    $result = Utility::query($sql, 'i', [$ebsn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $data = $xoopsDB->fetchArray($result);

    return $data;
}

// 驗證 CSS 寬高格式（僅允許數字與常見單位，避免樣式或屬性注入）
function tad_embed_sanitize_dimension($value, $default = '')
{
    $value = trim((string) $value);
    if ($value === '') {
        return $default;
    }
    if (preg_match('/^\d+(?:\.\d+)?(?:px|%|em|rem|vw|vh)?$/i', $value)) {
        return $value;
    }

    return $default;
}

// 驗證 scrolling 白名單
function tad_embed_sanitize_scrolling($value, $default = 'auto')
{
    $value = strtolower(trim((string) $value));

    return in_array($value, ['no', 'yes', 'auto'], true) ? $value : $default;
}

// 驗證僅允許 http/https 的外部 URL
function tad_embed_sanitize_url($url)
{
    $url = trim((string) $url);
    if ($url === '') {
        return '';
    }
    $parts = parse_url($url);
    if (empty($parts['scheme']) || empty($parts['host'])) {
        return '';
    }
    if (!in_array(strtolower($parts['scheme']), ['http', 'https'], true)) {
        return '';
    }

    return $url;
}

// 依合法 HTTP_REFERER 送出 X-Frame-Options 標頭
function tad_embed_send_frame_header()
{
    $referer = \Xmf\Request::getString('HTTP_REFERER', '', 'SERVER');
    if ($referer === '') {
        return;
    }
    $url = parse_url($referer);
    $scheme = isset($url['scheme']) ? strtolower((string) $url['scheme']) : '';
    $host = isset($url['host']) ? (string) $url['host'] : '';
    if (in_array($scheme, ['http', 'https'], true) && $host !== '' && preg_match('/^[a-z0-9.\-:]+$/i', $host)) {
        header("X-Frame-Options: ALLOW-FROM {$scheme}://{$host}/*");
    }
}

// 檢查是否已安裝 blank_theme 空白佈景
function tad_embed_has_blank_theme()
{
    $theme_dir = XOOPS_ROOT_PATH . '/themes/blank_theme';

    return is_dir($theme_dir) && (file_exists($theme_dir . '/theme.tpl') || file_exists($theme_dir . '/theme.html'));
}
