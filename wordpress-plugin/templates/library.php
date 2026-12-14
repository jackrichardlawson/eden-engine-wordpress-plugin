<?php
defined( 'ABSPATH' ) || exit;
$slug = eden_library_current();
$library = eden_library_visible();
$is_hub = 'library' === $slug;
$guide = $is_hub ? eden_library_home() : $library[ $slug ];
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'eden-engine-template' ); ?>>
<?php wp_body_open(); ?>
<div class="eden-site eden-editorial eden-journal-shell">
    <a class="skip-link" href="#eden-main-content">Skip to main content</a>
    <?php echo eden_engine_nav_html(); ?>
    <main class="eden-lib" id="eden-main-content" tabindex="-1">
        <?php if ( $is_hub ) : ?>
            <header class="lib-banner">
                <div class="ee-frame">
                    <span class="lib-tag">Eden Engine &nbsp; / &nbsp; Carbon-to-food guides</span>
                    <h1>Knowledge <em>library</em></h1>
                    <p><?php echo esc_html( $guide['summary'] ); ?></p>
                    <div class="lib-search" hidden>
                        <label for="lib-find">Search the library</label>
                        <div><input type="search" id="lib-find" placeholder="Try moisture, CO₂ or DIAAS" autocomplete="off" />
                        <button type="button" data-clear>Clear</button></div>
                    </div>
                </div>
            </header>
            <section class="lib-catalog ee-frame" aria-labelledby="guides-heading">
                <div class="lib-row"><h2 id="guides-heading">Field guides</h2>
                    <span role="status" aria-live="polite" class="lib-tag" data-count><?php echo count( $library ); ?> guides</span>
                </div>
                <div class="lib-grid">
                    <?php foreach ( $library as $key => $entry ) : ?>
                        <a class="lib-entry" href="<?php echo esc_url( eden_library_url( $key ) ); ?>"
                           data-terms="<?php echo esc_attr( $entry['terms'] . ' ' . implode( ' ', array_keys( $entry['sections'] ) ) . ' ' . implode( ' ', $entry['sections'] ) ); ?>">
                            <span class="lib-tag"><?php echo esc_html( $entry['topic'] ); ?> <span aria-hidden="true">↗</span></span>
                            <h3><?php echo esc_html( $entry['title'] ); ?></h3>
                            <p><?php echo esc_html( $entry['summary'] ); ?></p>
                            <span class="lib-action">Read guide &amp; get worksheet →</span>
                        </a>
                    <?php endforeach; ?>
                </div>
                <p data-empty hidden>No guides match. Try a shorter term or clear the search.</p>
                <p class="lib-note">Examples use fictional values. For Eden’s own work, visit the <a href="<?php echo esc_url( home_url( '/journal/' ) ); ?>">research journal</a> or <a href="<?php echo esc_url( home_url( '/evidence/' ) ); ?>">review the evidence</a>.</p>
            </section>
        <?php else : ?>
            <article>
                <header class="lib-banner">
                    <div class="ee-frame">
                        <a class="lib-tag" href="<?php echo esc_url( eden_library_url( 'library' ) ); ?>">← Knowledge library</a>
                        <h1><?php echo esc_html( $guide['title'] ); ?></h1>
                        <p><?php echo esc_html( $guide['summary'] ); ?></p>
                        <div class="lib-byline">Eden Engine · <?php echo esc_html( $guide['topic'] ); ?> · Updated <time datetime="<?php echo esc_attr( $guide['modified'] ); ?>"><?php echo esc_html( gmdate( 'F j, Y', strtotime( $guide['modified'] . ' UTC' ) ) ); ?></time></div>
                    </div>
                </header>
                <div class="lib-body ee-frame">
                    <div>
                        <?php $i = 0; foreach ( $guide['sections'] as $subtitle => $copy ) : ?>
                            <h2><?php echo esc_html( $subtitle ); ?></h2>
                            <p><?php echo esc_html( $copy ); ?></p>
                            <?php if ( 2 === ++$i ) : ?>
                                <aside class="lib-example"><span class="lib-tag">Illustration · Assumed values</span>
                                    <p><?php echo esc_html( $guide['example'] ); ?></p></aside>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <h2>One check to make next</h2>
                        <p><?php echo esc_html( $guide['next'] ); ?></p>
                        <h2>Sources</h2>
                        <ul><?php foreach ( $guide['sources'] as $label => $url ) : ?>
                            <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
                        <?php endforeach; ?></ul>
                    </div>
                    <aside class="lib-tools">
                        <span class="lib-tag">Free worksheet</span>
                        <h2>Use your own numbers</h2>
                        <p>Open the CSV in a spreadsheet. The first row is a fictional example. Add your own rows and record what is missing.</p>
                        <a class="lib-download" href="<?php echo esc_attr( eden_library_worksheet( $guide ) ); ?>" download="eden-<?php echo esc_attr( $slug ); ?>.csv">Download CSV ↓</a>
                        <button type="button" data-print hidden>Print or save as PDF</button>
                        <p class="lib-small">Educational example only. Eden’s research is awaiting independent validation.</p>
                        <h2>Keep reading</h2>
                        <?php if ( isset( $library[ $guide['related'] ] ) ) : ?>
                            <a href="<?php echo esc_url( eden_library_url( $guide['related'] ) ); ?>"><?php echo esc_html( $library[ $guide['related'] ]['title'] ); ?> →</a>
                        <?php endif; ?>
                        <a href="<?php echo esc_url( home_url( '/' . $guide['link'][0] . '/' ) ); ?>"><?php echo esc_html( $guide['link'][1] ); ?> →</a>
                    </aside>
                </div>
            </article>
        <?php endif; ?>
    </main>
    <?php echo eden_engine_footer_html(); ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
