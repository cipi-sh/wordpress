<?php

get_header();

while (have_posts()) :
    the_post();

    ?>
    <article class="mx-auto flex max-w-2xl flex-col gap-8">
        <h1 class="text-3xl font-semibold tracking-tight text-balance sm:text-4xl"><?php the_title(); ?></h1>
        <div data-orientation="horizontal" role="none" class="h-px w-full shrink-0 bg-border"></div>
        <?php get_template_part('parts/post-body'); ?>
    </article>
    <?php
endwhile;

get_footer();
