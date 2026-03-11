<?php

if (!defined('ABSPATH')) {
    exit;
}

?>
<?php if (aya_opt('site_info_box_bool', 'land')): ?>
    <!-- Info Box -->
    <div class="flex-shrink-0 p-4 w-auto">
        <div class="p-4 border border-base-200 rounded-md bg-base-200/50 transition-all duration-300 ease-in-out">
            <?php if (aya_opt('site_info_url_text', 'land') !== ''): ?>
                <a href="<?php aya_echo(aya_opt('site_info_url_text', 'land')); ?>" target="_blank" class="flex items-center text-base text-primary font-bold mb-3 ">
                    <?php aya_echo(aya_opt('site_info_title_text', 'land')); ?>
                    <icon name="arrow-top-right-on-square" class="size-4 ml-2"></icon>
                </a>
            <?php else: ?>
                <h5 class="text-base text-primary font-bold mb-3 ">
                    <?php aya_echo(aya_opt('site_info_title_text', 'land')); ?>
                </h5>
            <?php endif; ?>
            <p class="text-base-content/70">
                <?php aya_echo(htmlspecialchars_decode(aya_opt('site_info_desc_text', 'land'))); ?>
            </p>
        </div>
    </div>
<?php endif; ?>