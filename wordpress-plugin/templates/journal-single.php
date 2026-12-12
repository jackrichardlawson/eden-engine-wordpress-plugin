<?php
/**
 * Eden Engine native WordPress single post template.
 *
 * @package EdenEngine
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'eden-engine-template' ); ?>>
<?php
if ( function_exists( 'wp_body_open' ) ) {
    wp_body_open();
}
?>
<div class="eden-site eden-editorial eden-post-shell">
    <a class="skip-link" href="#eden-main-content">Skip to main content</a>
    <?php echo eden_engine_nav_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <main id="eden-main-content" tabindex="-1">

    <?php
    while ( have_posts() ) :
        the_post();
        $post_id              = get_the_ID();
        $review_policy        = function_exists( 'eden_engine_reviewed_journal_policy_for_post' )
            ? eden_engine_reviewed_journal_policy_for_post( $post_id )
            : array();
        $publication_contract = function_exists( 'eden_engine_journal_publication_contract_for_post' )
            ? eden_engine_journal_publication_contract_for_post( $post_id )
            : array();
        $claim_class          = ! empty( $publication_contract['claim_state_label'] )
            ? (string) $publication_contract['claim_state_label']
            : ( ! empty( $review_policy['claim_class'] ) ? (string) $review_policy['claim_class'] : 'Research / build note' );
        ?>
        <article <?php post_class( 'eden-post' ); ?>>
            <header class="eden-post-hero">
                <div class="eden-post-hero__copy">
                    <a class="eden-post-back" href="<?php echo esc_url( home_url( '/journal/' ) ); ?>">Journal</a>
                    <p class="eden-journal-eyebrow"><?php echo esc_html( eden_engine_post_kicker( $post_id ) ); ?></p>
                    <h1><?php echo esc_html( get_the_title( $post_id ) ); ?></h1>
                    <p class="eden-post-dek"><?php echo esc_html( eden_engine_post_excerpt( $post_id, 34 ) ); ?></p>
                    <div class="eden-post-hero__meta" aria-label="Post metadata">
                        <span><?php echo esc_html( get_the_date( '', $post_id ) ); ?></span>
                        <span><?php echo esc_html( eden_engine_post_read_time( $post_id ) ); ?></span>
                        <span><?php echo esc_html( get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) ) ); ?></span>
                        <?php if ( function_exists( 'eden_engine_journal_artifact_badge_html' ) ) : ?>
                            <?php echo eden_engine_journal_artifact_badge_html( $post_id, $publication_contract ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated and escaped by the contract helper. ?>
                        <?php endif; ?>
                    </div>
                </div>
                <figure class="eden-post-hero__media">
                    <img
                        src="<?php echo esc_url( eden_engine_post_image_url( $post_id, 'large' ) ); ?>"
                        alt="<?php echo esc_attr( eden_engine_post_image_alt( $post_id ) ); ?>"
                        loading="eager"
                        fetchpriority="high"
                    />
                    <?php if ( ! has_post_thumbnail( $post_id ) ) : ?>
                        <figcaption class="eden-native-art-label">Concept illustration</figcaption>
                    <?php endif; ?>
                </figure>
            </header>

            <div class="eden-post-layout">
                <aside class="eden-post-readout" aria-label="About this entry">
                    <p class="eden-journal-eyebrow">About this entry</p>
                    <dl>
                        <div>
                            <dt>Claim class</dt>
                            <dd><?php echo esc_html( $claim_class ); ?></dd>
                        </div>
                        <?php if ( ! empty( $publication_contract['has_contract'] ) ) : ?>
                            <div>
                                <dt>Evidence contract</dt>
                                <dd>
                                    <?php
                                    echo esc_html(
                                        function_exists( 'eden_engine_journal_contract_status_label' )
                                            ? eden_engine_journal_contract_status_label( $publication_contract )
                                            : 'Not labeled artifact-backed'
                                    );
                                    ?>
                                </dd>
                            </div>
                        <?php endif; ?>
                        <div>
                            <dt>Topic</dt>
                            <dd><?php echo esc_html( eden_engine_post_kicker( $post_id ) ); ?></dd>
                        </div>
                        <div>
                            <dt>Reading time</dt>
                            <dd><?php echo esc_html( eden_engine_post_read_time( $post_id ) ); ?></dd>
                        </div>
                    </dl>
                    <a class="eden-journal-button" href="<?php echo esc_url( home_url( '/technical-brief/' ) ); ?>">Read Technical Brief</a>
                </aside>

                <div class="eden-post-content">
                    <?php
                    the_content();
                    wp_link_pages(
                        array(
                            'before' => '<nav class="eden-post-page-links" aria-label="Post pages">',
                            'after'  => '</nav>',
                        )
                    );

                    if ( function_exists( 'eden_engine_journal_publication_contract_html' ) ) {
                        echo eden_engine_journal_publication_contract_html( $post_id, $publication_contract ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated and escaped by the contract helper.
                    }
                    ?>
                </div>
            </div>

            <?php
            $previous_post = get_previous_post();
            $next_post     = get_next_post();
            ?>
            <?php if ( $previous_post || $next_post ) : ?>
                <nav class="eden-post-navigation" aria-label="Adjacent journal posts">
                    <?php if ( $previous_post ) : ?>
                        <div>
                            <span>Previous</span>
                            <a href="<?php echo esc_url( get_permalink( $previous_post ) ); ?>"><?php echo esc_html( get_the_title( $previous_post ) ); ?></a>
                        </div>
                    <?php endif; ?>
                    <?php if ( $next_post ) : ?>
                        <div>
                            <span>Next</span>
                            <a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>"><?php echo esc_html( get_the_title( $next_post ) ); ?></a>
                        </div>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </article>
    <?php endwhile; ?>
    </main>
    <?php echo eden_engine_footer_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
