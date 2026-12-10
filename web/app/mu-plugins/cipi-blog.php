<?php

/**
 * Plugin Name:  Cipi Blog
 * Description:  The demo of the Cipi Blog: `wp cipi-blog seed` sets the site up (theme, permalinks, the Cipi Cache plugin, the demo account and posts), and the footer says which stack serves it.
 * Author:       Cipi
 * Author URI:   https://cipi.sh
 * License:      MIT License
 */

namespace CipiBlog;

const DEMO_LOGIN = 'demo';
const DEMO_EMAIL = 'demo@cipi.sh';
const DEMO_PASSWORD = 'Demo[123]@_CiPi!!!';

/**
 * What is serving the request: shown in the footer of the theme.
 *
 * @return array{name: string, tagline: string, repository: string, details: list<array{label: string, value: string}>}
 */
function stack(): array
{
    return [
        'name' => 'WordPress',
        'tagline' => 'This edition is WordPress on Bedrock, kept in Git and deployed by Cipi with zero-downtime releases. Nginx serves its pages from the page cache, and the Cipi Cache plugin purges what a change touches.',
        'repository' => 'https://github.com/cipi-sh/wordpress',
        'details' => [
            ['label' => 'Framework', 'value' => 'WordPress ' . get_bloginfo('version')],
            ['label' => 'Runtime', 'value' => 'PHP ' . PHP_VERSION],
            ['label' => 'Server', 'value' => PHP_SAPI === 'fpm-fcgi' ? 'PHP-FPM' : PHP_SAPI],
            ['label' => 'Database', 'value' => 'MariaDB'],
        ],
    ];
}

/**
 * The demo posts every edition of the blog shares, written in a small text format:
 * paragraphs split by a blank line, "## " for a heading, `backticks` for code.
 * Here they become blocks of the WordPress editor.
 */
function blocks(string $body): string
{
    $blocks = [];

    foreach (preg_split('/\n{2,}/', str_replace("\r\n", "\n", trim($body))) ?: [] as $chunk) {
        $chunk = trim($chunk);

        if (str_starts_with($chunk, '## ')) {
            $blocks[] = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . inline(substr($chunk, 3)) . "</h2>\n<!-- /wp:heading -->";
        } elseif ($chunk !== '') {
            $blocks[] = "<!-- wp:paragraph -->\n<p>" . inline(str_replace("\n", ' ', $chunk)) . "</p>\n<!-- /wp:paragraph -->";
        }
    }

    return implode("\n\n", $blocks);
}

function inline(string $text): string
{
    return (string) preg_replace('/`([^`]+)`/', '<code>$1</code>', esc_html(trim($text)));
}

/**
 * wp cipi-blog seed — set the demo site up. Safe to run again: it restores the demo posts,
 * keeps the posts you wrote and leaves the demo account's password as it is.
 */
function seed(): void
{
    $user = get_user_by('email', DEMO_EMAIL);

    if (! $user) {
        $id = wp_insert_user([
            'user_login' => DEMO_LOGIN,
            'user_email' => DEMO_EMAIL,
            'user_pass' => DEMO_PASSWORD,
            'display_name' => 'Cipi Demo',
            'role' => 'administrator',
        ]);

        if (is_wp_error($id)) {
            \WP_CLI::error($id);
        }

        $user = get_user_by('id', $id);
        \WP_CLI::log('Created the demo account ' . DEMO_EMAIL);
    }

    switch_theme('cipi-blog');
    update_option('blogname', 'Cipi Blog');
    update_option('blogdescription', 'Notes on shipping apps to your own server');
    update_option('posts_per_page', 9);
    update_option('show_on_front', 'posts');
    update_option('permalink_structure', '/posts/%postname%/');
    flush_rewrite_rules();

    // The samples a new WordPress comes with: removed while they are still untouched.
    $samples = ['hello-world' => 'Hello world!', 'sample-page' => 'Sample Page', 'privacy-policy' => 'Privacy Policy'];

    foreach ($samples as $slug => $title) {
        $post = get_page_by_path($slug, OBJECT, ['post', 'page']);

        if ($post && $post->post_title === $title && $post->post_modified_gmt === $post->post_date_gmt) {
            wp_delete_post($post->ID, true);
        }
    }

    $file = dirname(__DIR__, 3) . '/data/posts.json';
    $posts = json_decode((string) file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);

    foreach ($posts as $data) {
        $existing = get_page_by_path($data['slug'], OBJECT, 'post');
        $date = gmdate('Y-m-d H:i:s', time() - $data['days_ago'] * DAY_IN_SECONDS);

        $id = wp_insert_post([
            'ID' => $existing ? $existing->ID : 0,
            'post_type' => 'post',
            'post_name' => $data['slug'],
            'post_title' => $data['title'],
            'post_excerpt' => $data['excerpt'],
            'post_content' => blocks($data['body']),
            'post_status' => $data['published'] ? 'publish' : 'draft',
            'post_author' => $user->ID,
            'post_date_gmt' => $date,
            'post_date' => get_date_from_gmt($date),
        ], true);

        if (is_wp_error($id)) {
            \WP_CLI::error($id);
        }
    }

    \WP_CLI::log(count($posts) . ' demo posts seeded.');

    if (! function_exists('activate_plugin')) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }

    $cache = activate_plugin('cipi-cache/cipi-cache.php');

    if (is_wp_error($cache)) {
        \WP_CLI::warning('Cipi Cache is not active: ' . $cache->get_error_message() . ' (run composer install).');
    } else {
        \WP_CLI::log('Cipi Cache is active.');
    }

    \WP_CLI::success('The Cipi Blog is ready.');
}

if (defined('WP_CLI') && WP_CLI) {
    \WP_CLI::add_command('cipi-blog seed', __NAMESPACE__ . '\\seed');
}
