<?php

use function CipiBlog\Theme\badge;
use function CipiBlog\Theme\icon;
use function CipiBlog\Theme\stack;

get_header();

?>
<section class="mb-10 flex flex-col items-start gap-4">
    <span class="<?php echo esc_attr(badge('outline')); ?>"><?php echo esc_html(stack()['name']); ?></span>
    <h1 class="max-w-2xl text-3xl font-semibold tracking-tight text-balance sm:text-4xl">
        <?php echo esc_html(get_bloginfo('description') ?: 'Notes on shipping apps to your own server'); ?>
    </h1>
    <p class="max-w-2xl text-muted-foreground"><?php echo esc_html(stack()['tagline']); ?></p>
</section>

<div class="flex flex-col gap-8">
    <?php if (have_posts()) : ?>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php while (have_posts()) : the_post(); ?>
                <?php get_template_part('parts/post-card'); ?>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <div class="flex flex-col items-center gap-2 rounded-xl border border-dashed p-12 text-center">
            <?php echo icon('newspaper', 'size-8 text-muted-foreground'); ?>
            <p class="font-medium">No posts yet</p>
            <p class="text-sm text-muted-foreground">Run <code class="rounded bg-muted px-1.5 py-0.5 font-mono text-[0.875em]">wp cipi-blog seed</code> or write the first one.</p>
        </div>
    <?php endif; ?>

    <?php get_template_part('parts/pagination'); ?>
</div>
<?php

get_footer();
