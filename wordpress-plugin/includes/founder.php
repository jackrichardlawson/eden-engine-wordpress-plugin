<?php
/** Public, approved copy only. Future drafts stay outside WordPress and Git. */
defined( 'ABSPATH' ) || exit;

function eden_founder_entries(): array {
    return array(
        'jack-lawson' => array(
            'profile', 'Jack Lawson', 'Founder of Eden Engine Technologies and Recon Survival. Jack writes about preparedness, local food production and the evidence needed to make protein from CO₂.',
            <<<'HTML'
<p>Jack Lawson is a veteran, a builder and the founder of Recon Survival. His work in preparedness started with a question about storing enough food for a family. It led to a bigger one. If deliveries stopped, what could a community produce for itself?</p>
<p>He founded Eden Engine Technologies to explore whether communities could use locally available carbon, water, nutrients and energy to make food ingredients. The first research question is how to trace the carbon in a proposed microbial protein ingredient.</p>
<h2>What Jack is working on</h2>
<p>Jack is building Eden Control to compare assumptions and identify what physical measurements would be needed. The <a href="/?section=research-lab">public research lab</a> lets readers explore the calculations. Independent review and physical validation are still ahead.</p>
<h2>Selected milestones</h2>
<ul>
<li><strong>August 29, 2026</strong> · The team documented <a href="/why-synthetic-data-can-test-edens-pipeline-but-cannot-become-measured-eden-evidence/">the limits of synthetic data</a>.</li>
<li><strong>December 11, 2026</strong> · Eden published <a href="/journal/">computational studies</a> on carbon attribution and ingredient costs. These results await independent review.</li>
<li><strong>December 15, 2026</strong> · Jack opened the <a href="/founders-journal/">Founder’s Journal</a> to share the decisions behind the work.</li>
</ul>
HTML
        ),
        'founders-journal' => array(
            'series', 'Founder’s Journal', 'Field notes from Jack Lawson on building Eden Engine, changing direction and finding out what it would take to produce food from CO₂.',
            '<p>Personal reflections from the founder. For methods, assumptions and evidence, visit the <a href="/journal/">research journal</a>.</p>',
        ),
        'why-im-still-working-on-making-food-from-co2' => array(
            'letter', 'Why I’m Still Working on Making Food From CO₂', 'Jack Lawson on the shift from sugar to microbial protein, why he built Eden Control and what he still needs to prove.',
            <<<'HTML'
<p>When I first started thinking about Eden Engine, I kept coming back to a relatively simple question.</p>
<p><strong>What if we could produce food almost anywhere?</strong></p>
<p>I’ve spent a considerable amount of time thinking about preparedness, resilience and what happens when the systems we depend on stop functioning the way we expect them to.</p>
<p>Food is one of our most fundamental needs, yet most of us have very little control over how it reaches us.</p>
<p>That bothers me.</p>
<p>And it’s one of the reasons I started Eden Engine.</p>
<p>The original idea was ambitious. Could we take carbon dioxide, water, energy and other necessary inputs and turn them into something that could eventually feed people?</p>
<p>Since then, the project has evolved considerably.</p>
<h2>The idea has changed. The mission hasn’t.</h2>
<p>Early on, I spent a lot of time exploring the possibility of producing sugar from carbon dioxide.</p>
<p>As I continued researching the science and economics, I began focusing more heavily on <a href="/protein/">microbial protein</a> as a potential first ingredient.</p>
<p>That decision forced me to ask harder questions.</p>
<p>How much energy would it require? What would production actually cost? How would we verify where the carbon in the finished ingredient came from? What evidence would a scientist need before taking the results seriously?</p>
<p>Those questions have shaped much of my recent work.</p>
<h2>What I’ve been building</h2>
<p>Eden Engine now includes a working research software platform called <a href="/?section=eden-control">Eden Control</a>.</p>
<p>The software allows me to explore assumptions, investigate production economics and examine what different forms of scientific evidence could establish.</p>
<p>One of the most interesting questions I’ve been investigating is whether an impressive overall measurement could conceal important differences in individual amino acids.</p>
<p>The <a href="/?section=research-lab">preliminary computational work</a> has given me new questions to pursue.</p>
<p>There is still a considerable amount of work ahead.</p>
<p>Eden Engine has yet to produce a physically validated food ingredient. <a href="/evidence/">Independent scientific review, laboratory validation, food safety assessment and commercial feasibility</a> remain significant milestones.</p>
<p>I want to be transparent about that.</p>
<h2>Why I keep going</h2>
<p>I think about communities that struggle with food security. I think about disaster recovery, remote locations, agricultural disruption and the increasing complexity of the systems responsible for feeding us.</p>
<p>I also think about what would happen if humanity developed a way to manufacture essential food ingredients reliably, close to where people actually live.</p>
<p>That possibility is worth exploring.</p>
<p>I don’t know exactly how long it will take. I don’t know which parts of the current design will survive scientific scrutiny.</p>
<p>But I intend to keep asking questions, building, testing and documenting what I learn along the way.</p>
<p><strong>The ultimate goal remains the same. To make the production of food more resilient, more accessible and less dependent on geography.</strong></p>
<p>— <a href="/jack-lawson/">Jack Lawson</a><br>Founder, Eden Engine Technologies</p>
HTML
        ),
    );
}

// One-time release on the production dashboard. A stored ID prevents recreating removed entries.
function eden_founder_install(): void {
    if ( ! eden_public_origin() || ! current_user_can( 'manage_options' ) || ! current_user_can( 'publish_posts' )
        || ! current_user_can( 'publish_pages' ) || get_option( 'eden_founder_launched' ) ) {
        return;
    }
    if ( ! add_option( 'eden_founder_installing', time(), '', false ) ) {
        return;
    }
    try {
        $ids = get_option( 'eden_founder_ids', array() );
        foreach ( eden_founder_entries() as $slug => $entry ) {
            if ( empty( $ids[ $slug ] ) && get_page_by_path( $slug, OBJECT, array( 'page', 'post', 'attachment' ) ) ) {
                return;
            }
        }
        foreach ( eden_founder_entries() as $slug => list( $kind, $title, $excerpt, $body ) ) {
            if ( ! empty( $ids[ $slug ] ) ) {
                continue;
            }
            $id = wp_insert_post( wp_slash( array(
                'post_type' => 'letter' === $kind ? 'post' : 'page', 'post_status' => 'publish',
                'post_title' => $title, 'post_name' => $slug, 'post_excerpt' => $excerpt, 'post_content' => $body,
                'comment_status' => 'closed', 'ping_status' => 'closed',
                'meta_input' => array( '_eden_founder_kind' => $kind, '_wpas_skip_all' => 1 ),
            ) ), true );
            if ( ! $id || is_wp_error( $id ) ) {
                return;
            }
            $ids[ $slug ] = $id;
            update_option( 'eden_founder_ids', $ids, false );
        }
        update_option( 'eden_founder_launched', 1, false );
        do_action( 'litespeed_purge_url', home_url( '/journal/' ) );
    } finally {
        delete_option( 'eden_founder_installing' );
    }
}
add_action( 'load-plugins.php', 'eden_founder_install' );

function eden_founder_kind(): string {
    if ( ! is_singular( array( 'page', 'post' ) ) ) {
        return '';
    }
    $post = get_queried_object();
    if ( ! $post || 'publish' !== $post->post_status || '' !== $post->post_password ) {
        return '';
    }
    $kind = get_post_meta( $post->ID, '_eden_founder_kind', true );
    return in_array( $kind, array( 'profile', 'series', 'letter' ), true ) ? $kind : '';
}

function eden_founder_audio_url( $post ): string {
    $slug = $post->post_name;
    if ( ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug ) ) {
        return '';
    }
    // Preserve the opening letter's published MP3 URL.
    $file = 'why-im-still-working-on-making-food-from-co2' === $slug
        ? 'audio/food-from-co2.mp3' : 'audio/journal-' . $slug . '.mp3';
    if ( ! is_file( EDEN_ENGINE_PLUGIN_PATH . $file ) || ! filesize( EDEN_ENGINE_PLUGIN_PATH . $file ) ) {
        return '';
    }
    return EDEN_ENGINE_PLUGIN_URL . $file;
}

function eden_founder_person(): array {
    return array(
        '@type' => 'Person', '@id' => home_url( '/jack-lawson/#person' ), 'name' => 'Jack Lawson',
        'url' => home_url( '/jack-lawson/' ), 'jobTitle' => 'Founder',
        'image' => EDEN_ENGINE_PLUGIN_URL . 'assets/images/eden-engine/pages/company/jack-lawson.webp',
        'worksFor' => eden_engine_publisher_schema(), 'sameAs' => array( 'https://www.linkedin.com/in/jackrlawson' ),
    );
}

add_filter( 'template_include', static function ( $template ) {
    return eden_founder_kind() ? EDEN_ENGINE_PLUGIN_PATH . 'templates/founder.php' : $template;
}, 110 );

add_action( 'wp_enqueue_scripts', static function () {
    if ( ! eden_founder_kind() ) return;
    if ( ! is_singular( 'post' ) ) {
        eden_engine_enqueue_assets( false );
        eden_engine_enqueue_journal_nav();
    }
    wp_enqueue_style( 'eden-founder', EDEN_ENGINE_PLUGIN_URL . 'templates/founder.css', array( 'eden-engine-native' ), EDEN_ENGINE_VERSION );
} );

function eden_founder_head(): void {
    $kind = eden_founder_kind();
    if ( ! $kind ) return;
    $person = eden_founder_person();
    $post = get_queried_object();
    $types = array( 'letter' => 'BlogPosting', 'profile' => 'ProfilePage', 'series' => 'CollectionPage' );
    $schema = array(
        '@context' => 'https://schema.org', '@type' => $types[ $kind ], 'url' => get_permalink( $post ),
        'name' => $post->post_title, 'description' => $post->post_excerpt, 'publisher' => eden_engine_publisher_schema(),
        'image' => 'profile' === $kind ? $person['image'] : EDEN_ENGINE_PLUGIN_URL . 'assets/images/eden-engine/pages/home/protein-fold.webp',
    );
    if ( 'profile' === $kind ) {
        $schema['mainEntity'] = $person;
    } else {
        $schema['author'] = $person;
    }
    if ( 'letter' === $kind ) {
        $schema['headline'] = $post->post_title;
        $audio = eden_founder_audio_url( $post );
        if ( $audio ) {
            $schema['audio'] = array(
                '@type' => 'AudioObject', 'name' => $post->post_title,
                'contentUrl' => $audio, 'encodingFormat' => 'audio/mpeg',
                'description' => 'AI narration using Jack Lawson’s voice.',
            );
        }
        $schema['datePublished'] = get_the_date( DATE_W3C, $post );
        $schema['dateModified'] = get_the_modified_date( DATE_W3C, $post );
        $schema['isPartOf'] = array( '@type' => 'Blog', 'url' => home_url( '/founders-journal/' ), 'name' => 'Founder’s Journal' );
    }
    echo '<meta name="description" content="' . esc_attr( $post->post_excerpt ) . '">';
    foreach ( array( 'type' => 'letter' === $kind ? 'article' : 'website', 'title' => $schema['name'], 'description' => $schema['description'], 'url' => $schema['url'], 'image' => $schema['image'] ) as $key => $value ) {
        echo '<meta property="og:' . esc_attr( $key ) . '" content="' . esc_attr( $value ) . '">';
    }
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}
add_action( 'wp_head', 'eden_founder_head', 5 );
