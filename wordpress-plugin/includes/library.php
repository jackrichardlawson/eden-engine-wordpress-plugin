<?php
/** Native, crawlable WordPress pages. No calls to Eden Control or the research lab. */
defined( 'ABSPATH' ) || exit;

function eden_library_guides(): array {
    static $guides;
    if ( ! isset( $guides ) ) {
        $guides = require EDEN_ENGINE_PLUGIN_PATH . 'includes/guides.php';
    }
    return $guides;
}

function eden_library_home(): array {
    return array(
        'title' => 'Carbon-to-food knowledge library',
        'summary' => 'Read ingredient specifications, compare CO₂ supply quotes and check climate claims with worked examples and free worksheets.',
    );
}

function eden_library_path( string $slug ): string {
    return 'library' === $slug ? 'library' : 'library/' . $slug;
}

function eden_library_url( string $slug ): string {
    return home_url( '/' . eden_library_path( $slug ) . '/' );
}

function eden_library_matches( $page, string $slug ): bool {
    return $page && 'page' === $page->post_type && 'publish' === $page->post_status && '' === $page->post_password
        && '[eden_library]' === trim( $page->post_content ) && get_page_uri( $page ) === eden_library_path( $slug );
}

function eden_library_visible(): array {
    return array_filter( eden_library_guides(), static function ( $slug ) {
        return eden_library_matches( get_page_by_path( eden_library_path( $slug ) ), $slug );
    }, ARRAY_FILTER_USE_KEY );
}

function eden_library_current(): string {
    if ( ! is_page() ) {
        return '';
    }
    $page = get_queried_object();
    if ( ! $page || ! isset( $page->post_name ) ) {
        return '';
    }
    $slug = $page->post_name;
    return ( 'library' === $slug || isset( eden_library_guides()[ $slug ] ) ) && eden_library_matches( $page, $slug ) ? $slug : '';
}

// Provision missing paths once on a publisher's dashboard visit. Never republish a removed
// page, take over a conflicting slug, or change the status of an editor's draft.
function eden_library_sync(): void {
    if ( ! eden_public_origin() || ! current_user_can( 'publish_pages' ) || wp_doing_ajax()
        || EDEN_ENGINE_VERSION === get_option( 'eden_library_version' ) ) {
        return;
    }
    $known = (array) get_option( 'eden_library_ids', array() );
    $parent = 0;
    $catalog = array();
    foreach ( array( 'library' => eden_library_home() ) + eden_library_guides() as $slug => $data ) {
        $path = eden_library_path( $slug );
        $page = get_page_by_path( $path );
        if ( ! $page && ! isset( $known[ $slug ] ) ) {
            $id = wp_insert_post( wp_slash( array(
                'post_title' => $data['title'], 'post_name' => $slug, 'post_parent' => $parent,
                'post_type' => 'page', 'post_content' => '[eden_library]', 'post_excerpt' => $data['summary'],
                'post_status' => 'publish', 'comment_status' => 'closed', 'ping_status' => 'closed',
            ) ), true );
            if ( is_wp_error( $id ) || ! $id ) {
                return;
            }
            $page = get_post( $id );
        }
        if ( ! eden_library_matches( $page, $slug ) ) {
            if ( 'library' === $slug ) {
                return;
            }
            continue;
        }
        $known[ $slug ] = $page->ID;
        update_option( 'eden_library_ids', $known, false );
        if ( 'library' === $slug ) {
            $parent = $page->ID;
        } else {
            $catalog[ $slug ] = array_intersect_key( $data, array_flip( array( 'title', 'summary', 'topic' ) ) );
            unset( $data['modified'], $data['terms'] );
            eden_indexnow_queue( $page, wp_json_encode( $data ) );
        }
        do_action( 'litespeed_purge_url', eden_library_url( $slug ) );
    }
    eden_indexnow_queue( get_post( $parent ), wp_json_encode( array( eden_library_home(), $catalog ) ) );
    foreach ( array( 'wp-sitemap.xml', 'wp-sitemap-posts-page-1.xml', 'wp-sitemap-posts-post-1.xml', 'journal/' ) as $path ) {
        do_action( 'litespeed_purge_url', home_url( '/' . $path ) );
    }
    update_option( 'eden_library_version', EDEN_ENGINE_VERSION, false );
}
add_action( 'admin_init', 'eden_library_sync', 25 );

add_filter( 'template_include', static function ( $template ) {
    return eden_library_current() ? EDEN_ENGINE_PLUGIN_PATH . 'templates/library.php' : $template;
}, 105 );

add_action( 'wp_enqueue_scripts', static function () {
    if ( ! eden_library_current() ) {
        return;
    }
    eden_engine_enqueue_assets( false );
    eden_engine_enqueue_journal_nav();
    wp_enqueue_style( 'eden-library', EDEN_ENGINE_PLUGIN_URL . 'templates/library.css', array( 'eden-engine-native' ), EDEN_ENGINE_VERSION );
    wp_enqueue_script( 'eden-library', EDEN_ENGINE_PLUGIN_URL . 'templates/library.js', array(), EDEN_ENGINE_VERSION, true );
} );

add_filter( 'document_title_parts', static function ( $parts ) {
    $slug = eden_library_current();
    if ( $slug ) {
        $parts['title'] = ( eden_library_guides()[ $slug ] ?? eden_library_home() )['title'];
    }
    return $parts;
}, 40 );

function eden_library_head(): void {
    $slug = eden_library_current();
    if ( ! $slug ) {
        return;
    }
    $home = 'library' === $slug;
    $data = $home ? eden_library_home() : eden_library_guides()[ $slug ];
    $url = eden_library_url( $slug );
    $schema = array(
        '@context' => 'https://schema.org', '@type' => $home ? 'CollectionPage' : 'Article',
        'url' => $url, 'name' => $data['title'], 'description' => $data['summary'],
        'inLanguage' => 'en', 'isAccessibleForFree' => true, 'publisher' => eden_engine_publisher_schema(),
    );
    if ( $home ) {
        $schema['mainEntity'] = array( '@type' => 'ItemList', 'itemListElement' => array() );
        $position = 1;
        foreach ( eden_library_visible() as $key => $guide ) {
            $schema['mainEntity']['itemListElement'][] = array(
                '@type' => 'ListItem', 'name' => $guide['title'], 'position' => $position++, 'url' => eden_library_url( $key ),
            );
        }
    } else {
        $schema['headline'] = $data['title'];
        $schema['author'] = eden_engine_publisher_schema();
        $schema['datePublished'] = $data['published'];
        $schema['dateModified'] = $data['modified'];
        $schema['citation'] = array_values( $data['sources'] );
        $schema['isPartOf'] = array( '@type' => 'CollectionPage', 'url' => eden_library_url( 'library' ) );
    }
    // WordPress core supplies the singular canonical.
    echo '<meta name="description" content="' . esc_attr( $data['summary'] ) . '" />' . "\n";
    $social = array( 'type' => $home ? 'website' : 'article', 'url' => $url, 'title' => $data['title'],
        'description' => $data['summary'], 'image' => eden_engine_logo_url() );
    foreach ( $social as $name => $value ) {
        echo '<meta property="og:' . esc_attr( $name ) . '" content="' . esc_attr( $value ) . '" />' . "\n";
    }
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'eden_library_head', 5 );

// A fixed, reviewed sample and two blank rows. No reader input or uploaded data.
function eden_library_worksheet( array $data ): string {
    $stream = fopen( 'php://temp', 'w+' );
    $empty = array_fill( 0, count( $data['fields'] ), '' );
    foreach ( array( $data['fields'], $data['sample'], $empty, $empty ) as $row ) {
        fputcsv( $stream, $row, ',', '"', '' );
    }
    rewind( $stream );
    $csv = stream_get_contents( $stream );
    fclose( $stream );
    return 'data:text/csv;charset=utf-8;base64,' . base64_encode( $csv );
}
