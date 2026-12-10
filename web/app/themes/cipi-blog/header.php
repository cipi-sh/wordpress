<?php

use function CipiBlog\Theme\badge;
use function CipiBlog\Theme\button;
use function CipiBlog\Theme\icon;
use function CipiBlog\Theme\stack;

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class('antialiased'); ?>>
<?php wp_body_open(); ?>
<div class="flex min-h-svh flex-col">
    <header class="site-header sticky top-0 z-40 border-b bg-background/80 backdrop-blur supports-[backdrop-filter]:bg-background/60">
        <div class="mx-auto flex h-14 max-w-5xl items-center gap-3 px-4 sm:px-6">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2 font-semibold tracking-tight">
                <?php get_template_part('parts/logo', null, ['class' => 'size-5']); ?>
                <span>Cipi Blog</span>
            </a>
            <span class="hidden sm:inline-flex"><span class="<?php echo esc_attr(badge('secondary')); ?>"><?php echo esc_html(stack()['name']); ?></span></span>
            <nav class="ml-auto flex items-center gap-1">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo esc_attr(button('ghost', 'sm')); ?>">Blog</a>
                <?php if (is_user_logged_in()) : ?>
                    <a href="<?php echo esc_url(admin_url('edit.php')); ?>" class="<?php echo esc_attr(button('ghost', 'sm')); ?>">
                        <?php echo icon('layout-dashboard'); ?>
                        Admin
                    </a>
                    <a href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>" class="<?php echo esc_attr(button('outline', 'sm')); ?>">
                        <?php echo icon('log-out'); ?>
                        Sign out
                    </a>
                <?php else : ?>
                    <a href="<?php echo esc_url(wp_login_url(admin_url('edit.php'))); ?>" class="<?php echo esc_attr(button('outline', 'sm')); ?>">
                        <?php echo icon('log-in'); ?>
                        Sign in
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-10 sm:px-6 sm:py-14">
