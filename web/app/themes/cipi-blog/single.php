<?php

use function CipiBlog\Theme\button;
use function CipiBlog\Theme\icon;
use function CipiBlog\Theme\reading_time;

get_header();

while (have_posts()) :
    the_post();
    $post = get_post();

    ?>
    <article class="mx-auto flex max-w-2xl flex-col gap-8">
        <div class="flex items-center justify-between gap-2">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo esc_attr(button('ghost', 'sm')); ?> -ml-3">
                <?php echo icon('arrow-left'); ?>
                All posts
            </a>
            <?php if (current_user_can('edit_post', $post->ID)) : ?>
                <a href="<?php echo esc_url((string) get_edit_post_link($post->ID)); ?>" class="<?php echo esc_attr(button('outline', 'sm')); ?>">
                    <?php echo icon('pencil'); ?>
                    Edit
                </a>
            <?php endif; ?>
        </div>

        <header class="flex flex-col gap-4">
            <p class="text-sm text-muted-foreground">
                <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('M j, Y')); ?></time>
                <span aria-hidden="true"> · </span>
                <?php echo esc_html(reading_time($post)); ?>
            </p>
            <h1 class="text-3xl font-semibold tracking-tight text-balance sm:text-4xl"><?php the_title(); ?></h1>
            <?php if (has_excerpt()) : ?>
                <p class="text-lg text-muted-foreground"><?php echo esc_html(get_the_excerpt()); ?></p>
            <?php endif; ?>
        </header>

        <div data-orientation="horizontal" role="none" class="h-px w-full shrink-0 bg-border"></div>

        <?php get_template_part('parts/post-body'); ?>
    </article>
    <?php
endwhile;

get_footer();
