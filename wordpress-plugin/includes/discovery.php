<?php
/** Discovery for the public Eden site. These three verification values must be public. */
defined( 'ABSPATH' ) || exit;

const EDEN_INDEXNOW_PUBLIC_KEY = '3219693cb6474e89acdfa5afb4bcf6d9';

function eden_public_origin(): bool {
    return 'https://theedenengine.com/' === home_url( '/' ) && (bool) get_option( 'blog_public' );
}

function eden_search_ownership(): void {
    if ( eden_public_origin() && is_front_page() ) {
        echo '<meta name="google-site-verification" content="23QprNgYZLMcpag_Kn7coAxy1OjLHuGnV348S_C1kPY" />' . "\n";
        echo '<meta name="msvalidate.01" content="E1532196A60D4C203DA4FFE655ABC838" />' . "\n";
    }
}
add_action( 'wp_head', 'eden_search_ownership', 2 );

function eden_indexnow_key_file(): void {
    if ( '/' . EDEN_INDEXNOW_PUBLIC_KEY . '.txt' !== ( $_SERVER['REQUEST_URI'] ?? '' ) || ! eden_public_origin() ) {
        return;
    }
    status_header( 200 );
    header( 'Content-Type: text/plain; charset=utf-8' );
    header( 'X-Robots-Tag: noindex' );
    echo EDEN_INDEXNOW_PUBLIC_KEY;
    exit;
}
add_action( 'init', 'eden_indexnow_key_file', 1 );

// Do not suggest the single-author mirror or hundreds of overlapping tag archives for discovery.
add_filter( 'wp_sitemaps_add_provider', static function ( $provider, $name ) {
    return 'users' === $name ? false : $provider;
}, 10, 2 );
add_filter( 'wp_sitemaps_taxonomies', static function ( $taxonomies ) {
    unset( $taxonomies['post_tag'] );
    return $taxonomies;
} );

function eden_public_sitemap_query( array $args, string $type ): array {
    $args['has_password'] = false;
    if ( 'post' === $type ) {
        foreach ( array_keys( eden_engine_legacy_journal_redirects() ) as $slug ) {
            $post = get_page_by_path( $slug, OBJECT, 'post' );
            if ( $post ) {
                $args['post__not_in'][] = $post->ID;
            }
        }
    }
    return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'eden_public_sitemap_query', 15, 2 );

function eden_indexable_url( $post ): string {
    if ( ! $post || ! eden_public_origin() || ! in_array( $post->post_type, array( 'post', 'page' ), true )
        || 'publish' !== $post->post_status || '' !== $post->post_password || ! is_post_publicly_viewable( $post )
        || ( 'post' === $post->post_type && isset( eden_engine_legacy_journal_redirects()[ $post->post_name ] ) )
        || ( 'page' === $post->post_type && in_array( $post->ID, eden_engine_legacy_alias_page_ids(), true ) ) ) {
        return '';
    }
    $url = (string) get_permalink( $post );
    return preg_match( '~^https://theedenengine\.com/[^?#\s]*$~D', $url ) ? $url : '';
}

function eden_indexnow_schedule( int $delay = 12 ): void {
    if ( ! wp_next_scheduled( 'eden_indexnow_batch' ) ) {
        wp_schedule_single_event( time() + $delay, 'eden_indexnow_batch' );
    }
}

// A pending fingerprint belongs to one post. Multiple saves collapse into one delivery.
function eden_indexnow_queue( $post, string $content ): void {
    $url = eden_indexable_url( $post );
    if ( ! $url ) {
        return;
    }
    $hash = hash( 'sha256', $url . "\n" . $content );
    if ( get_post_meta( $post->ID, '_eden_index_sent', true ) === $hash ) {
        delete_post_meta( $post->ID, '_eden_index_pending' );
        return;
    }
    if ( get_post_meta( $post->ID, '_eden_index_pending', true ) !== $hash ) {
        update_post_meta( $post->ID, '_eden_index_pending', $hash );
        delete_post_meta( $post->ID, '_eden_index_failures' );
    }
    eden_indexnow_schedule();
}

function eden_public_content( $post ): string {
    $body = $post->post_title . ' ' . $post->post_excerpt . ' ' . $post->post_content;
    return trim( preg_replace( '/\s+/', ' ', preg_replace( '/<!--.*?-->/s', '', $body ) ) );
}

function eden_indexnow_saved( $id, $post, $update, $before ): void {
    if ( ! in_array( $post->post_type, array( 'post', 'page' ), true ) || ! eden_public_origin() ) {
        return;
    }
    if ( 'publish' !== $post->post_status || '' !== $post->post_password ) {
        delete_post_meta( $id, '_eden_index_pending' );
        delete_post_meta( $id, '_eden_index_sent' );
        return;
    }
    // The library uses the rendered editorial fields, never its placeholder shortcode.
    if ( '[eden_library]' === trim( $post->post_content ) ) {
        return;
    }
    $content = eden_public_content( $post );
    if ( $update && $before && 'publish' === $before->post_status && '' === $before->post_password
        && $before->post_name === $post->post_name && $before->post_parent === $post->post_parent
        && $content === eden_public_content( $before ) ) {
        return;
    }
    eden_indexnow_queue( $post, $content );
}
add_action( 'wp_after_insert_post', 'eden_indexnow_saved', 20, 4 );

function eden_indexnow_batch(): void {
    if ( ! eden_public_origin() || get_transient( 'eden_index_busy' ) ) {
        return;
    }
    set_transient( 'eden_index_busy', 1, 90 );
    try {
        $posts = get_posts( array(
            'post_type' => array( 'post', 'page' ), 'post_status' => 'publish',
            'posts_per_page' => 50, 'meta_key' => '_eden_index_pending',
        ) );
        $batch = array();
        $urls  = array();
        foreach ( $posts as $post ) {
            $url = eden_indexable_url( $post );
            $hash = get_post_meta( $post->ID, '_eden_index_pending', true );
            if ( ! $url || ! $hash || $hash === get_post_meta( $post->ID, '_eden_index_sent', true ) ) {
                delete_post_meta( $post->ID, '_eden_index_pending', $hash );
                continue;
            }
            $urls[] = $url;
            $batch[ $post->ID ] = $hash;
        }
        if ( ! $batch ) {
            return;
        }
        $response = wp_remote_post( 'https://api.indexnow.org/indexnow', array(
            'timeout' => 12, 'redirection' => 0, 'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ),
            'body' => wp_json_encode( array(
                'host' => 'theedenengine.com', 'key' => EDEN_INDEXNOW_PUBLIC_KEY,
                'keyLocation' => home_url( '/' . EDEN_INDEXNOW_PUBLIC_KEY . '.txt' ),
                'urlList' => array_values( array_unique( $urls ) ),
            ), JSON_UNESCAPED_SLASHES ),
        ) );
        $code = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
        $accepted = in_array( $code, array( 200, 202 ), true );
        $retry = false;
        foreach ( $batch as $id => $hash ) {
            if ( get_post_meta( $id, '_eden_index_pending', true ) !== $hash ) {
                continue;
            }
            if ( $accepted ) {
                update_post_meta( $id, '_eden_index_sent', $hash );
                delete_post_meta( $id, '_eden_index_failures' );
            } else {
                $attempt = (int) get_post_meta( $id, '_eden_index_failures', true ) + 1;
                update_post_meta( $id, '_eden_index_failures', $attempt );
                if ( $attempt < 4 ) {
                    $retry = true;
                    continue;
                }
            }
            delete_post_meta( $id, '_eden_index_pending', $hash );
        }
        update_option( 'eden_indexnow_receipt', array( 'code' => $code, 'urls' => $urls, 'utc' => gmdate( 'Y-m-d H:i' ) ), false );
        if ( $retry || count( $posts ) >= 50 ) {
            eden_indexnow_schedule( $retry ? 900 : 60 );
        }
    } finally {
        delete_transient( 'eden_index_busy' );
    }
}
add_action( 'eden_indexnow_batch', 'eden_indexnow_batch' );

add_action( 'admin_notices', static function () {
    global $pagenow;
    if ( 'plugins.php' !== $pagenow || ! current_user_can( 'manage_options' ) || ! eden_public_origin() ) {
        return;
    }
    $receipt = get_option( 'eden_indexnow_receipt' );
    if ( $receipt ) {
        $status = $receipt['code'] ? 'HTTP ' . $receipt['code'] : 'Network error';
        echo '<div class="notice notice-info"><details><summary>Eden IndexNow · ' . esc_html( $status . ' · ' . count( $receipt['urls'] ) . ' URLs · ' . $receipt['utc'] . ' UTC' ) . '</summary>';
        echo '<p>' . esc_html( implode( ' · ', $receipt['urls'] ) ) . '</p></details></div>';
    }
} );
