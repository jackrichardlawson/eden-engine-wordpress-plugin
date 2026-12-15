<?php
/**
 * Eden Engine native WordPress journal index template.
 *
 * @package EdenEngine
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$is_search = is_search();
$is_archive = is_archive();

if ( $is_search ) {
    $journal_title = sprintf(
        /* translators: %s is the current search query. */
        __( 'Search Results for "%s"', 'eden-engine' ),
        get_search_query()
    );
    $journal_intro = 'Matching entries from the Eden Engine journal.';
} elseif ( $is_archive ) {
    $journal_title = wp_strip_all_tags( get_the_archive_title() );
    $journal_intro = wp_strip_all_tags( get_the_archive_description() );
    $journal_intro = $journal_intro ?: 'A focused collection from the Eden Engine build log.';
} else {
    $journal_title = 'Journal';
    $journal_intro = 'Follow the questions behind Eden Protein, the models we use and the measurements we still need.';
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
<div class="eden-site eden-editorial eden-journal-shell">
    <a class="skip-link" href="#eden-main-content">Skip to main content</a>
    <?php echo eden_engine_nav_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <main id="eden-main-content" tabindex="-1">

    <section class="eden-journal-hero" aria-labelledby="eden-journal-title">
        <div class="eden-journal-hero__copy">
            <p class="eden-journal-eyebrow">Eden Engine · Field notes</p>
            <h1 id="eden-journal-title"><?php echo esc_html( $journal_title ); ?></h1>
            <p><?php echo esc_html( $journal_intro ); ?></p>
            <?php if ( ! $is_search && ! $is_archive && ! is_paged() ) : ?>
                <a class="eden-library-intro" href="<?php echo esc_url( home_url( '/founders-journal/' ) ); ?>">Read Jack Lawson’s Founder’s Journal →</a><br>
                <a class="eden-library-intro" href="<?php echo esc_url( home_url( '/library/' ) ); ?>">Knowledge library · Guides and free worksheets →</a>
            <?php endif; ?>
        </div>
    </section>

    <?php if ( ! is_paged() && ! $is_search && ! $is_archive ) : ?>
    <section class="research-notes" aria-labelledby="research-notes-title">
        <p class="research-notes__meta"><time datetime="2026-12-11">December 11, 2026</time> · Exploratory analysis · Awaiting independent review</p>
        <h2 id="research-notes-title">Computational studies</h2>
        <div class="research-notes__studies">
            <article>
                <h3>What can a 99% reading hide?</h3>
                <p>We modeled five published amino acid profiles. Assuming at least 99% of carbon across 18 amino acids came from one source, the share in histidine could be as low as 57.36%.</p>
                <p>The lower bound rises to 92.94% across all nine essential amino acids only with separate 99% evidence for each of two chosen groups. Neither scenario measures carbon origin.</p>
                <a href="https://efsa.onlinelibrary.wiley.com/doi/10.2903/j.efsa.2026.10327">Read the source profiles in EFSA Appendix B</a>
            </article>
            <article>
                <h3>When would a buyer pay less?</h3>
                <p>We used retail pack counts and labels for Nutricost, NOW Sports and Isopure to size a hypothetical order. At the same assumed offer price, changing the comparison from whey isolate to concentrate can turn a saving into an extra cost.</p>
                <p>The model tests ingredient prices per kilogram of protein. Actual orders, supplier costs and company savings remain unknown.</p>
                <a href="https://mymarketnews.ams.usda.gov/filerepo/sites/default/files/2998/2026-12-04/1369887/ams_2998_00361.pdf#page=7">See USDA whey market commentary (PDF)</a>
            </article>
        </div>
        <div class="research-notes__actions">
            <a href="<?php echo esc_url( home_url( '/?section=research-lab' ) ); ?>">Explore both studies</a>
            <a href="<?php echo esc_url( home_url( '/partner/?section=partner-form&inquiry=matched-records' ) ); ?>">Discuss a data review</a>
        </div>
    </section>
    <?php endif; ?>

    <details class="eden-native-guide">
    <summary>How we label evidence in the journal</summary>
    <section class="eden-journal-publication-guide" aria-labelledby="eden-journal-contract-title">
        <div class="eden-journal-publication-guide__intro">
            <h2 id="eden-journal-contract-title">What does “Artifact-backed” mean?</h2>
            <p>The label requires all seven fields and a published, linked record. Check the claim state to distinguish a model, a plan or a measurement.</p>
        </div>
        <dl class="eden-journal-publication-guide__grid">
            <?php
            $publication_contract_fields = array(
                array( 'Artifact', 'A repository document, experiment ID, model version, or dated output.' ),
                array( 'Claim state', 'External precedent, modeled, planned, synthetic, measured, reviewed, or future.' ),
                array( 'What changed', 'The concrete technical or program decision represented by the update.' ),
                array( 'Supports', 'The smallest defensible claim the reviewed artifact permits.' ),
                array( 'Excludes', 'Production, safety, nutrition, scale, economics, deployment, or other unsupported inferences.' ),
                array( 'Evidence', 'Reviewed Eden artifacts or sources, with Eden’s interpretation kept separate.' ),
                array( 'Next gate', 'The next observation or decision, plus the date the public claim was reviewed.' ),
            );

            foreach ( $publication_contract_fields as $field_index => $publication_contract_field ) :
                ?>
                <div>
                    <dt><span><?php echo esc_html( str_pad( (string) ( $field_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><?php echo esc_html( $publication_contract_field[0] ); ?></dt>
                    <dd><?php echo esc_html( $publication_contract_field[1] ); ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
        <p class="eden-journal-publication-guide__source-note">Each source record separates the original finding from Eden’s interpretation and explains the limits of the evidence.</p>
    </section>
    </details>

    <section class="eden-journal-posts" aria-label="Journal posts">
        <?php if ( have_posts() ) : ?>
            <?php
            $post_index    = 0;
            $show_featured = ! is_paged() && ! $is_search;

            while ( have_posts() ) :
                the_post();
                ++$post_index;

                if ( 1 === $post_index && $show_featured ) {
                    eden_engine_render_journal_card( 'featured' );
                    echo '<div class="eden-journal-grid">';
                    continue;
                }

                if ( 1 === $post_index && ! $show_featured ) {
                    echo '<div class="eden-journal-grid eden-journal-grid--full">';
                }

                eden_engine_render_journal_card();
            endwhile;

            if ( $show_featured || $post_index > 0 ) {
                echo '</div>';
            }
            ?>

            <?php
            the_posts_pagination(
                array(
                    'mid_size'           => 1,
                    'prev_text'          => 'Previous',
                    'next_text'          => 'Next',
                    'screen_reader_text' => 'Journal pagination',
                    'class'              => 'eden-journal-pagination',
                )
            );
            ?>
        <?php else : ?>
            <div class="eden-journal-empty">
                <h2>No journal posts matched this request.</h2>
                <p>Return to the journal index or try a different search term.</p>
                <a class="eden-journal-button" href="<?php echo esc_url( home_url( '/journal/' ) ); ?>">Back to Journal</a>
            </div>
        <?php endif; ?>
    </section>
    </main>
    <?php echo eden_engine_footer_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
