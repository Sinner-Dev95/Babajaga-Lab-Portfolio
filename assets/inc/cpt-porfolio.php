<?php
/**
 * CPT Portfolio - Custom post type per progetti portfolio
 * 
 * @package Blocksy Child Theme
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

function babajaga_register_cpt_portfolio() {
    register_post_type('portfolio', [
        'labels'      => [
            'name'          => 'Progetti',
            'singular_name' => 'Progetto',
            'add_new_item'  => 'Aggiungi Progetto',
            'edit_item'     => 'Modifica Progetto',
            'menu_name'     => 'Portfolio',
            'all_items'     => 'Tutti i Progetti',
            'not_found'     => 'Nessun Progetto trovato',
        ],
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'query_var'           => true,
        'has_archive'         => false,
        'hierarchical'        => false,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-portfolio',
        'supports'            => ['title', 'thumbnail', 'excerpt'],
        'rewrite'             => ['slug' => 'progetti'],
        'show_in_rest'        => true,  // Permette Gutenberg
    ]);
}
add_action('init', 'babajaga_register_cpt_portfolio');

/**
 * Flush rewrite rules all'attivazione del tema
 * Evita errori 404 dopo aver creato il CPT
 */
function babajaga_portfolio_flush_on_switch() {
    babajaga_register_cpt_portfolio();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'babajaga_portfolio_flush_on_switch');
