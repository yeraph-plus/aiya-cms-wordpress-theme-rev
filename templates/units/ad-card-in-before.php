<?php

if (!defined('ABSPATH')) {
    exit;
}

//广告位内容为空时
if (aya_opt('site_ad_home_before', 'land') == '') {
    return;
}

if (aya_opt('site_sponsor_ad_block_bool', 'access') && aya_is_sponsor()) {
    return;
}

?>
<!-- Advertisement -->
<div class="container mx-auto transition-all duration-300 ease-in-out">
    <div class="relative flex-shrink-0 w-auto p-4">
        <div class="border border-base-300 rounded-lg bg-base-200/50 transition-all p-2">
            <div class="absolute flex m-4 badge">
                <?php aya_echo(__('推广', 'AIYA')); ?>
            </div>
            <?php aya_echo(aya_opt('site_ad_home_before', 'land')); ?>
        </div>
    </div>
</div>