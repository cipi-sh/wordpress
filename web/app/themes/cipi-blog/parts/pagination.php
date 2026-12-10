<?php

use function CipiBlog\Theme\button;
use function CipiBlog\Theme\icon;

global $wp_query;

$last = (int) $wp_query->max_num_pages;
$current = max(1, (int) get_query_var('paged'));

if ($last <= 1) {
    return;
}

$numbers = [];
$previous = 0;

for ($n = 1; $n <= $last; $n++) {
    if ($n > 2 && $n < $last - 1 && abs($n - $current) > 3) {
        continue;
    }

    if ($n - $previous > 1) {
        $numbers[] = null;
    }

    $numbers[] = $n;
    $previous = $n;
}

?>
<nav aria-label="Pagination" class="flex items-center justify-center gap-1">
    <?php if ($current > 1) : ?>
        <a href="<?php echo esc_url(get_pagenum_link($current - 1)); ?>" aria-label="Previous" class="<?php echo esc_attr(button('ghost', 'sm')); ?>">
            <?php echo icon('chevron-left'); ?><span class="hidden sm:inline">Previous</span>
        </a>
    <?php else : ?>
        <button type="button" disabled aria-label="Previous" class="<?php echo esc_attr(button('ghost', 'sm')); ?>">
            <?php echo icon('chevron-left'); ?><span class="hidden sm:inline">Previous</span>
        </button>
    <?php endif; ?>

    <?php foreach ($numbers as $n) : ?>
        <?php if ($n === null) : ?>
            <span class="px-2 text-sm text-muted-foreground">…</span>
        <?php else : ?>
            <a href="<?php echo esc_url(get_pagenum_link($n)); ?>"<?php echo $n === $current ? ' aria-current="page"' : ''; ?> class="<?php echo esc_attr(button($n === $current ? 'outline' : 'ghost', 'icon')); ?>"><?php echo (int) $n; ?></a>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if ($current < $last) : ?>
        <a href="<?php echo esc_url(get_pagenum_link($current + 1)); ?>" aria-label="Next" class="<?php echo esc_attr(button('ghost', 'sm')); ?>">
            <span class="hidden sm:inline">Next</span><?php echo icon('chevron-right'); ?>
        </a>
    <?php else : ?>
        <button type="button" disabled aria-label="Next" class="<?php echo esc_attr(button('ghost', 'sm')); ?>">
            <span class="hidden sm:inline">Next</span><?php echo icon('chevron-right'); ?>
        </button>
    <?php endif; ?>
</nav>
