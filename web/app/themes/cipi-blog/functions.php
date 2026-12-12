<?php

/**
 * Cipi Blog theme: the stylesheet, a few helpers for the templates, and the login page.
 */

namespace CipiBlog\Theme;

use WP_Post;

require_once __DIR__ . '/icons.php';

add_action('after_setup_theme', function (): void {
    add_theme_support('title-tag');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
});

add_action('wp_enqueue_scripts', function (): void {
    $file = get_theme_file_path('build/app.css');

    wp_enqueue_style('cipi-blog-fonts', 'https://fonts.bunny.net/css?family=inter:400,500,600', [], null);
    wp_enqueue_style('cipi-blog', get_theme_file_uri('build/app.css'), [], is_file($file) ? (string) filemtime($file) : null);
});

// The theme styles its own content: WordPress's block styles would fight with it...
add_action('wp_enqueue_scripts', function (): void {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
}, 100);

add_filter('document_title_separator', fn(): string => '·');

add_filter('excerpt_more', fn(): string => '…');

add_action('login_enqueue_scripts', function (): void {
    wp_enqueue_style('cipi-blog-fonts', 'https://fonts.bunny.net/css?family=inter:400,500,600', [], null);

    $logo = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><rect x="2" y="2" width="9" height="9" rx="2" fill="#171717"/><rect x="13" y="2" width="9" height="9" rx="2" fill="#171717" fill-opacity=".6"/><rect x="2" y="13" width="9" height="9" rx="2" fill="#171717" fill-opacity=".6"/><rect x="13" y="13" width="9" height="9" rx="2" fill="#171717" fill-opacity=".3"/></svg>');

    wp_add_inline_style('login', <<<CSS
        body.login { background: #fafafa; font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        .login h1 a { background-image: url("{$logo}"); background-size: 40px; width: 40px; height: 40px; }
        .login form { border: 1px solid #e5e5e5; border-radius: 0.75rem; box-shadow: 0 1px 2px rgb(0 0 0 / 0.05); }
        .login form .input, .login input[type=text], .login input[type=password] { border-radius: 0.375rem; border-color: #e5e5e5; font-size: 14px; }
        .wp-core-ui .button-primary { background: #171717; border-color: #171717; border-radius: 0.375rem; }
        .wp-core-ui .button-primary:hover, .wp-core-ui .button-primary:focus { background: #262626; border-color: #262626; }
        .login #nav a, .login #backtoblog a { color: #737373; }
        .login .button.wp-hide-pw .dashicons { color: #737373; }
        CSS);
});

add_filter('login_headerurl', fn(): string => home_url('/'));
add_filter('login_headertext', fn(): string => 'Cipi Blog');

/**
 * The class names of the shadcn/ui components the React editions of the blog use.
 */
function button(string $variant = 'default', string $size = 'default'): string
{
    $variants = [
        'default' => 'bg-primary text-primary-foreground shadow-xs hover:bg-primary/90',
        'outline' => 'border border-input bg-background shadow-xs hover:bg-accent hover:text-accent-foreground',
        'ghost' => 'hover:bg-accent hover:text-accent-foreground',
    ];
    $sizes = [
        'default' => 'h-9 px-4 py-2 has-[>svg]:px-3',
        'sm' => 'h-8 rounded-md px-3 has-[>svg]:px-2.5',
        'icon' => 'size-9',
    ];

    return "inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-[color,box-shadow] disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg:not([class*='size-'])]:size-4 [&_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] {$variants[$variant]} {$sizes[$size]}";
}

function badge(string $variant = 'secondary'): string
{
    $variants = [
        'secondary' => 'border-transparent bg-secondary text-secondary-foreground',
        'outline' => 'text-foreground',
    ];

    return 'inline-flex items-center justify-center rounded-md border px-2 py-0.5 text-xs font-medium w-fit whitespace-nowrap shrink-0 [&>svg]:size-3 gap-1 overflow-hidden ' . $variants[$variant];
}

function reading_time(WP_Post $post): string
{
    $words = str_word_count(wp_strip_all_tags($post->post_content));

    return max(1, (int) round($words / 220)) . ' min read';
}

function excerpt_of(WP_Post $post): string
{
    if ($post->post_excerpt !== '') {
        return $post->post_excerpt;
    }

    $text = trim((string) preg_replace('/\s+/', ' ', wp_strip_all_tags(strip_shortcodes($post->post_content))));

    return mb_strlen($text) > 180 ? mb_substr($text, 0, 177) . '…' : $text;
}

/**
 * The stack serving the page: from the Cipi Blog must-use plugin, or a fallback when it is missing.
 *
 * @return array{name: string, tagline: string, repository: string, details: list<array{label: string, value: string}>}
 */
function stack(): array
{
    if (function_exists('CipiBlog\\stack')) {
        return \CipiBlog\stack();
    }

    return [
        'name' => 'WordPress',
        'tagline' => get_bloginfo('description'),
        'repository' => 'https://github.com/cipi-sh/wordpress',
        'details' => [['label' => 'Framework', 'value' => 'WordPress ' . get_bloginfo('version')]],
    ];
}
