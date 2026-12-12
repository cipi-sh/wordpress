<?php

use function CipiBlog\Theme\button;

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class('antialiased'); ?>>
<div class="flex min-h-svh flex-col items-center justify-center gap-6 p-6 text-center">
    <?php get_template_part('parts/logo', null, ['class' => 'size-8']); ?>
    <div class="flex flex-col gap-2">
        <p class="text-sm font-medium text-muted-foreground">Error 404</p>
        <h1 class="text-2xl font-semibold tracking-tight">Not Found</h1>
    </div>
    <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo esc_attr(button('outline')); ?>">Back to the blog</a>
</div>
<?php wp_footer(); ?>
</body>
</html>
