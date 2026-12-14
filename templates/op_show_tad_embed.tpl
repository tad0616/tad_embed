<{if isset($embed.options) && $embed.options !== ''}>
    <{xoBlock id=$embed.blockid options=$embed.options}>
<{else}>
    <{xoBlock id=$embed.blockid}>
<{/if}>
