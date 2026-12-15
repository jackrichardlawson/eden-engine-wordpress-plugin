<?php
defined( 'ABSPATH' ) || exit;
$kind = eden_founder_kind();
$person = eden_founder_person();
$profile = 'profile' === $kind;
$letter = 'letter' === $kind;
$audio = $letter ? eden_founder_audio_url( get_queried_object() ) : '';
$journal = home_url( '/founders-journal/' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'eden-engine-template' ); ?>>
<?php wp_body_open(); ?>
<div class="eden-site eden-editorial eden-journal-shell">
<a class="skip-link" href="#eden-main-content">Skip to main content</a>
<?php echo eden_engine_nav_html(); ?>
<main id="eden-main-content" class="ef" tabindex="-1">
<?php while ( have_posts() ) : the_post(); ?>
<article>
<header class="ef-hero">
    <div class="ee-frame ef-grid">
        <div>
            <a class="ef-label" href="<?php echo esc_url( $letter ? $journal : home_url( $profile ? '/company/' : '/journal/' ) ); ?>">← <?php echo $letter ? 'Founder’s Journal' : ( $profile ? 'Company' : 'Research journal' ); ?></a>
            <h1><?php the_title(); ?></h1>
            <?php if ( $profile ) : ?>
                <p>Founder, Eden Engine Technologies</p>
                <a href="<?php echo esc_url( $journal ); ?>">Read my journal →</a> &nbsp; <a href="<?php echo esc_url( $person['sameAs'][0] ); ?>">LinkedIn ↗</a>
            <?php else : ?>
                <?php if ( ! $letter ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
                <a class="ef-author" rel="author" href="<?php echo esc_url( $person['url'] ); ?>">
                    <img src="<?php echo esc_url( $person['image'] ); ?>" width="54" height="54" alt="">Jack Lawson
                </a>
                <?php if ( $letter ) : ?><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time><?php endif; ?>
                <?php if ( $audio ) : ?>
                    <div class="ef-listen">
                        <strong id="ef-listen-title">Listen to this article</strong>
                        <audio controls preload="metadata" aria-labelledby="ef-listen-title" aria-describedby="ef-voice">
                            <source src="<?php echo esc_url( $audio ); ?>" type="audio/mpeg">
                        </audio>
                        <div><span id="ef-voice">AI narration using Jack Lawson’s voice</span>
                            <a download href="<?php echo esc_url( $audio ); ?>">Download MP3</a>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php if ( $profile ) : ?>
            <img class="ef-portrait" src="<?php echo esc_url( $person['image'] ); ?>" alt="Jack Lawson, founder of Eden Engine" width="1086" height="1448">
        <?php else : ?>
            <figure><img src="<?php echo esc_url( EDEN_ENGINE_PLUGIN_URL . 'assets/images/eden-engine/pages/home/protein-fold.webp' ); ?>" alt="Illustration of a folded protein suspended inside a droplet"><figcaption>Protein fold · Concept art</figcaption></figure>
        <?php endif; ?>
    </div>
</header>
<div class="ef-copy">
    <?php the_content(); ?>
    <?php if ( $letter ) : ?>
        <hr><a href="<?php echo esc_url( $journal ); ?>">All founder entries →</a>
    <?php else : ?>
        <h2><?php echo $profile ? 'From Jack’s journal' : 'Journal entries'; ?></h2>
        <?php
        $letters = get_posts( array(
            'post_type' => 'post', 'post_status' => 'publish', 'has_password' => false,
            'meta_key' => '_eden_founder_kind', 'meta_value' => 'letter', 'posts_per_page' => $profile ? 3 : -1,
        ) );
        foreach ( $letters as $entry ) : ?>
            <div class="ef-entry">
                <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $entry ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y', $entry ) ); ?></time>
                <h3><a href="<?php echo esc_url( get_permalink( $entry ) ); ?>"><?php echo esc_html( get_the_title( $entry ) ); ?> →</a></h3>
                <p><?php echo esc_html( get_the_excerpt( $entry ) ); ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</article>
<?php endwhile; ?>
</main>
<?php echo eden_engine_footer_html(); ?>
</div>
<?php wp_footer(); ?>
</body></html>
