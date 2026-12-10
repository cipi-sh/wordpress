<?php

use function CipiBlog\Theme\excerpt_of;
use function CipiBlog\Theme\icon;
use function CipiBlog\Theme\reading_time;

$post = get_post();

?>
<article class="group relative flex flex-col gap-3 rounded-xl border bg-card p-6 shadow-xs transition-colors hover:bg-accent/40">
    <p class="text-xs text-muted-foreground">
        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('M j, Y')); ?></time>
        <span aria-hidden="true"> · </span>
        <?php echo esc_html(reading_time($post)); ?>
    </p>
    <h2 class="text-lg leading-snug font-semibold tracking-tight">
        <a href="<?php the_permalink(); ?>" class="after:absolute after:inset-0"><?php the_title(); ?></a>
    </h2>
    <p class="line-clamp-3 text-sm text-muted-foreground"><?php echo esc_html(excerpt_of($post)); ?></p>
    <span class="mt-auto inline-flex items-center gap-1 text-sm font-medium">
        Read post
        <?php echo icon('arrow-right', 'size-4 transition-transform group-hover:translate-x-0.5'); ?>
    </span>
</article>
