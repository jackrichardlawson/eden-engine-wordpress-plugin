<?php
/**
 * Public-facing Eden Engine custom pages and shortcodes.
 *
 * @package EdenEngine
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'eden_engine_partner_recipient' ) ) {
    function eden_engine_partner_recipient(): string {
        return sanitize_email(
            (string) apply_filters(
                'eden_engine_partner_request_recipient',
                apply_filters( 'eden_engine_brief_request_recipient', get_option( 'admin_email' ) )
            )
        );
    }
}

if ( ! function_exists( 'eden_engine_partner_public_email' ) ) {
    function eden_engine_partner_public_email(): string {
        $configured_email = defined( 'EDEN_ENGINE_PARTNER_EMAIL' )
            ? (string) EDEN_ENGINE_PARTNER_EMAIL
            : (string) get_option( 'eden_engine_partner_public_email', 'partners@theedenengine.com' );

        return sanitize_email(
            (string) apply_filters( 'eden_engine_partner_public_email', $configured_email )
        );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_names' ) ) {
    function eden_engine_shortcode_names(): array {
        return array(
            'eden_engine_showcase',
            'eden_digital_twin',
            'eden_target_mapper',
            'eden_pathway_demo',
            'eden_reactor_status',
            'eden_mission',
            'eden_protein',
            'eden_technology',
            'eden_evidence',
            'eden_system',
            'eden_applications',
            'eden_roadmap',
            'eden_company',
            'eden_investors',
            'eden_vision',
            'eden_partner',
            'eden_contact',
            'eden_technical_brief',
            'eden_whitepaper',
        );
    }
}

if ( ! function_exists( 'eden_engine_enqueue_assets' ) ) {
    function eden_engine_enqueue_assets( bool $include_script = true ): void {
        $style_path  = EDEN_ENGINE_PLUGIN_PATH . 'assets/eden-engine.css';
        $script_path = EDEN_ENGINE_PLUGIN_PATH . 'assets/eden-engine.js';

        $style_version  = file_exists( $style_path ) ? EDEN_ENGINE_VERSION . '-' . (string) filemtime( $style_path ) : EDEN_ENGINE_VERSION;
        $script_version = file_exists( $script_path ) ? EDEN_ENGINE_VERSION . '-' . (string) filemtime( $script_path ) : EDEN_ENGINE_VERSION;

        if ( file_exists( $style_path ) ) {
            $dependencies = array();
            $type_style   = 'assets/fonts/eden-type.css';
            if ( file_exists( EDEN_ENGINE_PLUGIN_PATH . $type_style ) ) {
                wp_enqueue_style(
                    'eden-engine-type',
                    EDEN_ENGINE_PLUGIN_URL . $type_style,
                    array(),
                    EDEN_ENGINE_VERSION . '-' . filemtime( EDEN_ENGINE_PLUGIN_PATH . $type_style )
                );
                $dependencies[] = 'eden-engine-type';
            }

            wp_enqueue_style(
                'eden-engine',
                EDEN_ENGINE_PLUGIN_URL . 'assets/eden-engine.css',
                $dependencies,
                $style_version
            );

            // Native Journal templates and the no-JavaScript fallback share this shell.
            $native_style = 'templates/native.css';
            if ( file_exists( EDEN_ENGINE_PLUGIN_PATH . $native_style ) ) {
                wp_enqueue_style(
                    'eden-engine-native',
                    EDEN_ENGINE_PLUGIN_URL . $native_style,
                    array( 'eden-engine' ),
                    EDEN_ENGINE_VERSION . '-' . filemtime( EDEN_ENGINE_PLUGIN_PATH . $native_style )
                );
            }
        }

        if ( $include_script && file_exists( $script_path ) ) {
            wp_enqueue_script(
                'eden-engine',
                EDEN_ENGINE_PLUGIN_URL . 'assets/eden-engine.js',
                array(),
                $script_version,
                true
            );

            wp_add_inline_script(
                'eden-engine',
                'window.EdenEngineAssetsBase = ' . wp_json_encode( EDEN_ENGINE_PLUGIN_URL . 'assets/' ) . ';' .
                'window.EdenEngineConfig = ' . wp_json_encode(
                    array(
                        'ajaxUrl'             => admin_url( 'admin-ajax.php' ),
                        'partnerRequestNonce' => wp_create_nonce( 'eden_engine_partner_request' ),
                        'partnerNonceUrl'     => add_query_arg(
                            'action',
                            'eden_engine_partner_nonce',
                            admin_url( 'admin-ajax.php' )
                        ),
                        'fallbackEmail'       => eden_engine_partner_public_email(),
                        'partnerUrl'          => home_url( '/partner/' ),
                        'technicalBriefUrl'   => home_url( '/technical-brief/' ),
                    )
                ) . ';',
                'before'
            );
        }
    }
}

if ( ! function_exists( 'eden_engine_enqueue_journal_nav' ) ) {
    function eden_engine_enqueue_journal_nav(): void {
        $script_path = EDEN_ENGINE_PLUGIN_PATH . 'assets/eden-engine-journal-nav.js';

        if ( ! file_exists( $script_path ) ) {
            return;
        }

        wp_enqueue_script(
            'eden-engine-journal-nav',
            EDEN_ENGINE_PLUGIN_URL . 'assets/eden-engine-journal-nav.js',
            array(),
            EDEN_ENGINE_VERSION . '-' . (string) filemtime( $script_path ),
            true
        );
    }
}

if ( ! function_exists( 'eden_engine_public_widget_content' ) ) {
    function eden_engine_public_widget_content( string $widget ): array {
        $content = array(
            'home'            => array(
                'title'   => 'From CO₂ to protein.',
                'summary' => 'Explore how Eden Engine studies protein from CO₂. Run a carbon-origin simulation, compare ingredient costs and see which evidence is still missing.',
                'cta'     => 'Read the investor brief',
                'url'     => home_url( '/investors/' ),
            ),
            'protein'         => array(
                'title'   => 'The Phase 1 Protein Program',
                'summary' => 'The selected Phase 1 route uses conditioned CO₂, electricity-derived H₂, O₂, nutrients, and a hydrogen-oxidizing microorganism to produce a traceable, non-food research biomass lot for independent characterization.',
                'cta'     => 'Partner on Validation',
                'url'     => home_url( '/partner/' ),
            ),
            'technology'      => array(
                'title'   => 'One Platform, Two Carbon Interfaces',
                'summary' => 'Direct CO₂/H₂ fermentation is Eden’s selected Phase 1 protein pathway. A future acetate interface could expand the platform to selected fungi, yeast, and algae after the protein route is validated.',
                'cta'     => 'View the Evidence Program',
                'url'     => home_url( '/evidence/' ),
            ),
            'evidence'        => array(
                'title'   => 'Evidence Before Scale',
                'summary' => 'The evidence program keeps external precedent, Eden-modeled integration, planned experiments, measured results, independent review, and future qualification in separate claim states.',
                'cta'     => 'Partner on Validation',
                'url'     => home_url( '/partner/' ),
            ),
            'system'          => array(
                'title'   => 'Target System Architecture',
                'summary' => 'The system page describes an intended modular architecture: what is modeled now, what Phase 1 must measure, and which modules remain future work.',
                'cta'     => 'View Roadmap',
                'url'     => home_url( '/roadmap/' ),
            ),
            'applications'    => array(
                'title'   => 'Motivating Use Cases',
                'summary' => 'Applications are organized by research, industrial, resilience, remote, and frontier horizons. They are motivating targets, not claims of current deployment or commercial output.',
                'cta'     => 'View the Evidence Program',
                'url'     => home_url( '/evidence/' ),
            ),
            'roadmap'         => array(
                'title'   => 'From First Protein Evidence to Platform Expansion',
                'summary' => 'Phase 1 qualifies, executes, and independently characterizes the direct CO₂/H₂ protein pathway. Acetate and broader product diversification remain later platform-expansion work.',
                'cta'     => 'View the Evidence Program',
                'url'     => home_url( '/evidence/' ),
            ),
            'journal'         => array(
                'title'   => 'Research Journal / Build Log',
                'summary' => 'Artifact-backed notes on what is modeled, what is planned, what has been measured, and what still needs evidence.',
                'cta'     => 'Read Field Notes',
                'url'     => home_url( '/journal/' ),
            ),
            'company'         => array(
                'title'   => 'About Eden Engine',
                'summary' => 'Meet founder Jack Lawson, explore Eden Control and see where independent reviewers and ingredient developers can contribute.',
                'cta'     => 'Partner with us',
                'url'     => home_url( '/partner/' ),
            ),
            'investors'       => array(
                'title'   => 'Investor brief',
                'summary' => 'Explore the case for microbial protein from CO₂, compare buyer costs and download Eden Engine’s investor brief and presentation.',
                'cta'     => 'Talk to the founder',
                'url'     => home_url( '/partner/?section=partner-form&inquiry=investment' ),
            ),
            'vision'          => array(
                'title'   => 'A Better Planet Starts With Better Infrastructure',
                'summary' => 'Vision is the long-term home for Eden Engine ambition: regenerative infrastructure, circular resources, and more resilient production systems.',
                'cta'     => 'View Roadmap',
                'url'     => home_url( '/roadmap/' ),
            ),
            'technical-brief' => array(
                'title'   => 'Eden Engine Technical Brief',
                'summary' => 'A focused technical overview of the Phase 1 hypothesis, bounded validation plan, evidence gates, system architecture, known risks, and next validation step.',
                'cta'     => 'Discuss the Technical Brief',
                'url'     => add_query_arg(
                    array(
                        'section' => 'partner-form',
                        'inquiry' => 'technical-brief',
                    ),
                    home_url( '/partner/' )
                ),
            ),
            'partner'         => array(
                'title'   => 'Partner with us',
                'summary' => 'Contact Eden Engine about independent review, research facilities, ingredient development, investment or a technical briefing.',
                'cta'     => 'Read the Technical Brief',
                'url'     => home_url( '/technical-brief/' ),
            ),
            'contact'         => array(
                'title'   => 'Partner on Validation',
                'summary' => 'Use the partner inquiry to identify the capability you can contribute, why you are contacting Eden Engine, and the next step you want to explore.',
                'cta'     => 'Read the Technical Brief',
                'url'     => home_url( '/technical-brief/' ),
            ),
        );

        return $content[ $widget ] ?? $content['home'];
    }
}

if ( ! function_exists( 'eden_engine_public_widget_sections' ) ) {
    function eden_engine_public_widget_sections( string $widget ): array {
        $aliases = array(
            'system'  => 'technology',
            'vision'  => 'company',
            'contact' => 'partner',
        );
        $widget  = $aliases[ $widget ] ?? $widget;
        $sections = array(
            'home' => array(
                array(
                    'id'    => 'protein-program',
                    'title' => 'Eden Protein',
                    'body'  => 'Eden Protein is the working name for a proposed microbial protein ingredient. The first research lot still needs independent characterization. Food use remains on hold.',
                ),
                array(
                    'id'    => 'research-lab',
                    'title' => 'What can one average hide?',
                    'body'  => 'Using five published compositions, an assumed 99% source share across 18 amino acids still permits 57.36% in histidine. Separate 99% evidence for each of two groups would support at least 92.94% in every essential amino acid.',
                    'items' => array(
                        'These are modeled limits. No Eden production measurements are available.',
                        'The next check needs one independent lot with withheld reference values.',
                        'The interactive research lab requires JavaScript.',
                    ),
                ),
                array(
                    'id'    => 'eden-control',
                    'title' => 'Eden Control',
                    'body'  => 'Our software connects a prediction to its assumptions and source records. A synthetic blind comparison shows how the software flags a conflicting result. Physical validation is pending.',
                ),
                array(
                    'id'    => 'buyer-case',
                    'title' => 'Would a buyer switch?',
                    'body'  => 'In a model of a new sports nutrition blend, a saving against whey isolate becomes an extra cost if concentrate also qualifies. No buyer order, Eden manufacturing cost or commercial saving has been verified.',
                ),
                array(
                    'title' => 'One selected Phase 1 pathway',
                    'body'  => 'Eden’s current program uses conditioned CO₂ and electricity-derived hydrogen directly in microbial fermentation to pursue protein-rich biomass.',
                    'items' => array(
                        'Conditioned CO₂ + H₂ + O₂ + nutrients',
                        'Hydrogen-oxidizing microbial fermentation',
                        'Traceable research biomass lot',
                        'Independent characterization and a documented continue, rescope, or stop decision',
                    ),
                ),
                array(
                    'title' => 'What must be proven next',
                    'body'  => 'The immediate objective is a controlled biological campaign with known inputs, measurable outputs, qualified analytical methods, carbon and resource reconciliation, uncertainty, and an explicit decision.',
                    'items' => array(),
                ),
            ),
            'protein' => array(
                array(
                    'title' => 'The objective',
                    'body'  => 'Develop a repeatable, measurable CO₂/H₂ microbial-biomass process and establish whether the resulting biomass can advance toward a qualified protein ingredient.',
                    'items' => array(),
                ),
                array(
                    'title' => 'How the biology works',
                    'body'  => 'CO₂ supplies carbon. Electricity-derived hydrogen supplies biological energy. Oxygen, nitrogen, minerals, and water support growth. A hydrogen-oxidizing microorganism converts those inputs into protein-rich biomass.',
                    'items' => array(
                        'Qualify carbon source, organism, facility, gas safety, and analytical methods',
                        'Execute controlled fermentation runs with traceable inputs and lot records',
                        'Recover a non-food research biomass lot',
                        'Independently characterize composition and safety-relevant attributes',
                        'Reconcile carbon, mass, gas, water, energy, and uncertainty',
                    ),
                ),
                array(
                    'title' => 'What Phase 1 measures',
                    'body'  => 'The program is designed to produce a decision-ready evidence package, not a premature food or commercial-production claim.',
                    'items' => array(
                        'Biomass identity and repeatability',
                        'Protein and amino-acid composition',
                        'Moisture, ash, lipids, carbohydrates, and nucleic acids',
                        'Contaminants and other safety-relevant attributes',
                        'Carbon and mass reconciliation',
                        'Energy, gas, water, and recovery burden',
                        'Preliminary functionality and application fit',
                    ),
                ),
                array(
                    'title' => 'Partner on validation',
                    'body'  => 'Eden is seeking a qualified bioprocess facility, H₂/O₂ safety expertise, an analytical laboratory, food-science and regulatory guidance, and an ingredient-development partner.',
                    'items' => array(),
                ),
            ),
            'technology' => array(
                array(
                    'title' => 'Direct gas-fed protein — Phase 1',
                    'body'  => 'Eden’s current protein program uses conditioned CO₂ and electricity-derived H₂ directly in microbial fermentation. This is the selected Phase 1 route for protein-rich biomass.',
                    'items' => array(
                        'Declared carbon origin, contaminants, conditioning, electricity source, water, nutrients, and opportunity cost',
                        'Controlled fermentation, recovery, lot traceability, assays, and resource accounting',
                        'Digital-twin feedback that remains labeled as modeled until bench data exists',
                    ),
                ),
                array(
                    'title' => 'Liquid-carbon expansion — Phase 2+',
                    'body'  => 'A future electrochemical acetate pathway could provide a storable liquid feedstock for selected fungi, yeast, and algae, broadening Eden into texture, cultured ingredients, lipids, and specialty food components.',
                    'items' => array(),
                ),
                array(
                    'title' => 'Why the platform uses both',
                    'body'  => 'Direct hydrogen fermentation prioritizes protein production. Acetate prioritizes biological and product flexibility. The architecture assigns each interface a clear role without presenting them as interchangeable.',
                    'items' => array(
                        'Current: direct CO₂/H₂ protein validation',
                        'Later: acetate-enabled organism and product diversification',
                    ),
                ),
            ),
            'evidence' => array(
                array(
                    'title' => 'Evidence states',
                    'body'  => 'One optimistic readiness label cannot substitute for a traceable evidence register.',
                    'items' => array(
                        'Established external precedent: primary literature, standards, and regulatory or product precedent',
                        'Eden-modeled: route assumptions, digital models, and system integration',
                        'Planned: approved hypotheses, controls, methods, and HOLD rules',
                        'Measured: dated Eden observations with uncertainty and provenance',
                        'Independently reviewed: external review of an Eden result or evidence package',
                        'Future vision: motivating targets that are not current capability',
                    ),
                ),
                array(
                    'title' => 'Active claim status',
                    'body'  => 'The design target is a US conventional food ingredient. Food release remains on hold. Eden has no independently reviewed production or safety result.',
                    'items' => array(),
                ),
                array(
                    'title' => 'Next evidence gate',
                    'body'  => 'Quantify feed, product, off-gas, liquid, solids, losses, and uncertainty for one bounded route with controls and a pre-written HOLD rule.',
                    'items' => array(),
                ),
            ),
            'roadmap' => array(
                array(
                    'title' => 'Phase 1 — selected protein pathway',
                    'body'  => 'The direct CO₂/H₂ program advances as one sequence. Later platform expansion remains dependent on measured evidence from this selected route.',
                    'items' => array(
                        'Qualify route, source, organism, facility, safety, methods, and acceptance criteria',
                        'Execute controlled runs and create a traceable non-food research lot',
                        'Independently characterize composition and safety-relevant attributes',
                        'Reconcile mass, carbon, gas, water, energy, and uncertainty',
                        'Make a documented continue, rescope, or stop decision',
                    ),
                ),
                array(
                    'title' => 'Phase 2+ — platform expansion',
                    'body'  => 'Only after the first protein route is characterized does Eden expand into acetate-fed fungi, yeast, algae, and broader ingredient applications.',
                    'items' => array(
                        'Acetate interface and biological diversification',
                        'Texture, cultured bases, lipids, and specialty components',
                        'Food-safety, regulatory, pilot, and application qualification',
                    ),
                ),
                array(
                    'title' => 'Failure is a roadmap result',
                    'body'  => 'If evidence does not close, the program narrows, repeats, changes method, selects a fallback route, or remains on HOLD. Calendar progress never overrides a failed gate.',
                    'items' => array(),
                ),
            ),
            'applications' => array(
                array(
                    'title' => 'Application horizons',
                    'body'  => 'Applications explain why the research matters; they do not imply current deployment.',
                    'items' => array(
                        'Near-term research: analytical services, route screening, and ingredient-relevant characterization',
                        'Industrial context: co-location and conditioned carbon-stream utilization after route validation',
                        'Resilience context: localized production concepts after safety, reliability, and integration evidence',
                        'Frontier context: remote or off-world systems only after mission-specific qualification',
                    ),
                ),
                array(
                    'title' => 'Maturity labels',
                    'body'  => 'Every application should be labeled as research precedent, modeled scenario, planned validation, measured evidence, or future vision.',
                    'items' => array(),
                ),
            ),
            'company' => array(
                array(
                    'title' => 'Jack Lawson, founder',
                    'body'  => 'Eden Engine grew from a question about resilience. Could communities make more of what they need using locally available carbon, water, nutrients and energy?',
                ),
                array(
                    'title' => 'What the company is building',
                    'body'  => 'Eden coordinates pathway science, software, experiment design, measurement, evidence review, product qualification, partnerships, and capital around one selected direct CO₂/H₂ protein program.',
                    'items' => array(
                        'Public: program boundaries, claim states, evidence gates, safety constraints, and next tests',
                        'Protected: unpublished route parameters, detailed apparatus choices, partner data, calibration records, and confidential methods',
                        'Shared in stages: non-confidential capability fit before controlled technical exchange',
                    ),
                ),
                array(
                    'title' => 'Current needs',
                    'body'  => 'The company is seeking a qualified bioprocess facility, H₂/O₂ safety expertise, analytical methods, food-science and regulatory guidance, ingredient-development collaboration, independent review, and focused early funding.',
                    'items' => array(),
                ),
            ),
            'investors' => array(
                array(
                    'title' => 'What exists today',
                    'body'  => 'Founder Jack Lawson is developing Eden Engine around two related efforts. Eden Control is working research software. Eden Protein is the working name for a proposed ingredient. Independent physical validation remains ahead.',
                ),
                array(
                    'title' => 'What could change the decision?',
                    'body'  => 'The first market hypothesis is a new blend for a sports nutrition company. A lower-cost qualifying alternative could eliminate the modeled savings.',
                    'items' => array(
                        'Compare a frozen prediction against nine withheld reference intervals from one independently documented historical lot.',
                        'Ask a buyer for a specification and comparable supplier quotes. Revisit the market if a cheaper ingredient qualifies.',
                        'Seek qualified partners to independently characterize a first research lot. Reassess the program if its evidence is incomplete or contradictory.',
                    ),
                ),
                array(
                    'title' => 'What remains unknown',
                    'body'  => 'Eden has no verified ingredient production costs, customer savings or food clearance. A software test alone cannot establish the origin, quality or safety of physical material.',
                ),
            ),
            'partner' => array(
                array(
                    'id'    => 'partner-form',
                    'title' => 'Choose a focused inquiry',
                    'body'  => 'Email us to start a conversation. For investment inquiries, include your name and organization. For technical work, describe your capability, the question it could address and a suggested next step.',
                    'items' => eden_engine_partner_inquiry_types(),
                ),
                array(
                    'id'    => 'privacy',
                    'title' => 'Inquiry privacy',
                    'body'  => 'The form sends your details to Eden Engine by email so we can reply. A short-lived rate limit helps prevent abuse. Please keep private records and confidential material out of this initial exchange.',
                ),
            ),
            'technical-brief' => array(
                array(
                    'title' => 'What the public brief contains',
                    'body'  => 'The web brief states the Phase 1 boundary, evidence classes, assumptions, risks, failure modes, safety constraints, and smallest useful next test.',
                    'items' => array(
                        'System boundary and source assumptions',
                        'Selected direct CO₂/H₂ protein hypothesis and later acetate expansion boundary',
                        'Evidence gates and active claim status',
                        'Mass, energy, carbon, safety, and product-qualification checks',
                        'Continue, revise, or HOLD decision logic',
                    ),
                ),
                array(
                    'title' => 'Current evidence boundary',
                    'body'  => 'No Eden-specific food-grade output, validated production performance, integrated pilot operation, or deployment is presented as measured and independently reviewed. Use Print / Save as PDF for the current public brief.',
                    'items' => array(),
                ),
            ),
        );

        return $sections[ $widget ] ?? $sections['home'];
    }
}

if ( ! function_exists( 'eden_engine_fallback_html' ) ) {
    function eden_engine_fallback_html( string $widget ): string {
        static $fallback_instance = 0;

        ++$fallback_instance;

        $content   = eden_engine_public_widget_content( $widget );
        $sections  = eden_engine_public_widget_sections( $widget );
        $full_page = function_exists( 'eden_engine_is_public_app_page' ) && eden_engine_is_public_app_page();
        $title_id  = 'eden-fallback-title-' . sanitize_html_class( $widget ) . '-' . $fallback_instance;

        if ( $full_page ) {
            $html  = '<div class="eden-site eden-editorial eden-server-fallback">';
            $html .= '<a class="skip-link" href="#eden-main-content">Skip to main content</a>';
            $html .= eden_engine_nav_html();
            $html .= '<main id="eden-main-content" tabindex="-1">';
            $html .= '<section class="eden-engine-crawlable-fallback" aria-labelledby="' . esc_attr( $title_id ) . '">';
        } else {
            $html = '<section class="eden-site eden-engine-crawlable-fallback eden-engine-crawlable-fallback--inline" aria-labelledby="' . esc_attr( $title_id ) . '">';
        }

        $html .= '<div class="eden-server-fallback__intro">';
        $html .= '<p class="eyebrow">Eden Engine · Phase 1</p>';
        $html .= $full_page
            ? '<h1 id="' . esc_attr( $title_id ) . '">' . esc_html( $content['title'] ) . '</h1>'
            : '<h2 id="' . esc_attr( $title_id ) . '">' . esc_html( $content['title'] ) . '</h2>';
        $html .= '<p>' . esc_html( $content['summary'] ) . '</p>';
        $html .= '</div>';
        $html .= '<div class="eden-server-fallback__status" aria-label="Current program status">';
        $html .= '<article><span>Program</span><strong>Protein from CO₂</strong><p>Our proposed ingredient is still in research.</p></article>';
        $html .= '<article><span>Available today</span><strong>Eden Control</strong><p>Working research software with a synthetic demonstration.</p></article>';
        $html .= '<article><span>Next milestone</span><strong>Independent data review</strong><p>Check the model against one historical lot. Physical validation is pending.</p></article>';
        $html .= '</div>';

        if ( 'investors' === $widget ) {
            $html .= '<p class="eden-server-fallback__email"><a href="' . esc_url( EDEN_ENGINE_PLUGIN_URL . 'assets/investors/eden-engine-brief.pdf' ) . '">Download the investor brief (PDF)</a> · ';
            $html .= '<a href="' . esc_url( EDEN_ENGINE_PLUGIN_URL . 'assets/investors/eden-engine-deck.pdf' ) . '">Download the presentation (PDF)</a></p>';
        }

        foreach ( $sections as $section_index => $section ) {
            $heading_id = 'eden-fallback-section-' . sanitize_html_class( $widget ) . '-' . $fallback_instance . '-' . absint( $section_index );
            $section_id = $full_page && ! empty( $section['id'] ) ? ' id="' . esc_attr( $section['id'] ) . '"' : '';
            $html      .= '<section class="eden-server-fallback__section"' . $section_id . ' aria-labelledby="' . esc_attr( $heading_id ) . '">';
            $html      .= '<h2 id="' . esc_attr( $heading_id ) . '">' . esc_html( (string) $section['title'] ) . '</h2>';
            $html      .= '<p>' . esc_html( (string) $section['body'] ) . '</p>';

            if ( ! empty( $section['items'] ) && is_array( $section['items'] ) ) {
                $html .= '<ul>';

                foreach ( $section['items'] as $item ) {
                    $html .= '<li>' . esc_html( (string) $item ) . '</li>';
                }

                $html .= '</ul>';
            }

            $html .= '</section>';
        }

        if ( in_array( $widget, array( 'partner', 'contact', 'investors' ), true ) ) {
            $fallback_email = eden_engine_partner_public_email();

            if ( is_email( $fallback_email ) ) {
                $html .= '<p class="eden-server-fallback__email"><strong>Contact Eden</strong> <a href="mailto:' . esc_attr( $fallback_email ) . '">' . esc_html( $fallback_email ) . '</a></p>';
            }
        }

        $html .= '<div class="eden-server-fallback__action"><a class="ee-pill" href="' . esc_url( $content['url'] ) . '">' . esc_html( $content['cta'] ) . '</a></div>';

        if ( $full_page ) {
            $html .= '</section></main>';
            $html .= eden_engine_footer_html();
            $html .= '</div>';
        } else {
            $html .= '</section>';
        }

        return $html;
    }
}

if ( ! function_exists( 'eden_engine_render' ) ) {
    function eden_engine_render( array $atts, string $widget ): string {
        eden_engine_enqueue_assets();

        $atts = shortcode_atts(
            array(
                'title'   => '',
                'compact' => 'false',
            ),
            $atts,
            'eden_engine_' . str_replace( '-', '_', $widget )
        );

        $title   = sanitize_text_field( (string) $atts['title'] );
        $compact = filter_var( $atts['compact'], FILTER_VALIDATE_BOOLEAN ) ? 'true' : 'false';

        return sprintf(
            '<div class="eden-engine-embed-root" data-eden-engine-embed data-widget="%1$s" data-title="%2$s" data-compact="%3$s">%4$s</div>',
            esc_attr( $widget ),
            esc_attr( $title ),
            esc_attr( $compact ),
            eden_engine_fallback_html( $widget )
        );
    }
}

if ( ! function_exists( 'eden_engine_page_has_shortcode' ) ) {
    function eden_engine_page_has_shortcode(): bool {
        if ( is_admin() ) {
            return false;
        }

        $post = get_post();

        if ( ! $post || empty( $post->post_content ) ) {
            return false;
        }

        foreach ( eden_engine_shortcode_names() as $shortcode ) {
            if ( has_shortcode( $post->post_content, $shortcode ) ) {
                return true;
            }
        }

        return false;
    }
}

if ( ! function_exists( 'eden_engine_should_style_blog' ) ) {
    function eden_engine_should_style_blog(): bool {
        $post_search = is_search() && 'post' === get_query_var( 'post_type' );

        return is_home() || is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date() || $post_search;
    }
}

if ( ! function_exists( 'eden_engine_is_public_app_page' ) ) {
    function eden_engine_is_public_app_page(): bool {
        if ( is_admin() ) {
            return false;
        }

        if ( is_front_page() && is_page() && ! is_home() ) {
            return true;
        }

        return is_page(
            array(
                'protein',
                'technology',
                'evidence',
                'roadmap',
                'applications',
                'company',
                'investors',
                'partner',
                'technical-brief',
            )
        );
    }
}

if ( ! function_exists( 'eden_engine_blog_template' ) ) {
    function eden_engine_blog_template( string $template ): string {
        if ( is_admin() ) {
            return $template;
        }

        if ( eden_engine_is_public_app_page() ) {
            $public_template = EDEN_ENGINE_PLUGIN_PATH . 'templates/public-page.php';

            return file_exists( $public_template ) ? $public_template : $template;
        }

        if ( eden_engine_should_style_blog() && ! is_singular( 'post' ) ) {
            $journal_template = EDEN_ENGINE_PLUGIN_PATH . 'templates/journal-index.php';

            return file_exists( $journal_template ) ? $journal_template : $template;
        }

        if ( is_singular( 'post' ) ) {
            $single_template = EDEN_ENGINE_PLUGIN_PATH . 'templates/journal-single.php';

            return file_exists( $single_template ) ? $single_template : $template;
        }

        return $template;
    }
}

add_filter( 'template_include', 'eden_engine_blog_template', 99 );

if ( ! function_exists( 'eden_engine_post_image_url' ) ) {
    function eden_engine_post_image_url( ?int $post_id = null, string $size = 'large' ): string {
        $post_id = $post_id ?: get_the_ID();

        if ( has_post_thumbnail( $post_id ) ) {
            $image_url = get_the_post_thumbnail_url( $post_id, $size );

            if ( $image_url ) {
                return $image_url;
            }
        }

        $proof_images = array(
            'why-im-still-working-on-making-food-from-co2' => 'pages/home/protein-fold.webp',
            'what-exp-bal-gas-must-measure-before-it-counts-as-eden-evidence' => 'pages/evidence/measurement-bench-v2.webp',
            'why-synthetic-data-can-test-edens-pipeline-but-cannot-become-measured-eden-evidence' => 'brand/eden-carbon.webp',
            'how-edens-current-evidence-gated-decision-protocol-works' => 'pages/roadmap/evidence-gates-v2.webp',
        );
        $post_slug   = (string) get_post_field( 'post_name', $post_id );

        if ( ! empty( $proof_images[ $post_slug ] ) ) {
            return EDEN_ENGINE_PLUGIN_URL . 'assets/images/eden-engine/' . $proof_images[ $post_slug ];
        }

        return EDEN_ENGINE_PLUGIN_URL . 'assets/images/eden-engine/brand/eden-carbon.webp';
    }
}

if ( ! function_exists( 'eden_engine_post_image_alt' ) ) {
    function eden_engine_post_image_alt( ?int $post_id = null ): string {
        $post_id = $post_id ?: get_the_ID();

        if ( has_post_thumbnail( $post_id ) ) {
            $alt = get_post_meta( get_post_thumbnail_id( $post_id ), '_wp_attachment_image_alt', true );

            if ( $alt ) {
                return (string) $alt;
            }
        }

        return '';
    }
}

if ( ! function_exists( 'eden_engine_post_kicker' ) ) {
    function eden_engine_post_kicker( ?int $post_id = null ): string {
        $post_id    = $post_id ?: get_the_ID();
        if ( 'letter' === get_post_meta( $post_id, '_eden_founder_kind', true ) ) {
            return 'Founder’s Journal · Jack Lawson';
        }
        $categories = get_the_category( $post_id );

        if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
            return $categories[0]->name;
        }

        return 'Eden Engine Journal';
    }
}

if ( ! function_exists( 'eden_engine_post_read_time' ) ) {
    function eden_engine_post_read_time( ?int $post_id = null ): string {
        $post_id = $post_id ?: get_the_ID();
        $content = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post_id ) ) );
        $words   = str_word_count( $content );
        $minutes = max( 1, (int) ceil( $words / 220 ) );

        return sprintf(
            /* translators: %d is an estimated reading time in minutes. */
            _n( '%d min read', '%d min read', $minutes, 'eden-engine' ),
            $minutes
        );
    }
}

if ( ! function_exists( 'eden_engine_post_excerpt' ) ) {
    function eden_engine_post_excerpt( ?int $post_id = null, int $words = 26 ): string {
        $post_id = $post_id ?: get_the_ID();
        $excerpt = get_the_excerpt( $post_id );

        if ( '' === trim( $excerpt ) ) {
            $excerpt = (string) get_post_field( 'post_content', $post_id );
        }

        return wp_trim_words( wp_strip_all_tags( $excerpt ), $words, '...' );
    }
}

if ( ! function_exists( 'eden_engine_render_journal_card' ) ) {
    function eden_engine_render_journal_card( string $variant = 'card' ): void {
        $post_id     = get_the_ID();
        $is_featured = 'featured' === $variant;
        $heading_tag = $is_featured ? 'h2' : 'h3';
        $class_name  = $is_featured ? 'eden-journal-card eden-journal-card--featured' : 'eden-journal-card';
        $image_size  = $is_featured ? 'large' : 'medium_large';
        $contract    = function_exists( 'eden_engine_journal_publication_contract_for_post' )
            ? eden_engine_journal_publication_contract_for_post( $post_id )
            : array();
        $badge_html  = function_exists( 'eden_engine_journal_artifact_badge_html' )
            ? eden_engine_journal_artifact_badge_html( $post_id, $contract )
            : '';
        ?>
        <article class="<?php echo esc_attr( $class_name ); ?>">
            <a class="eden-journal-card__media" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" aria-label="<?php echo esc_attr( get_the_title( $post_id ) ); ?>">
                <img
                    src="<?php echo esc_url( eden_engine_post_image_url( $post_id, $image_size ) ); ?>"
                    alt="<?php echo esc_attr( eden_engine_post_image_alt( $post_id ) ); ?>"
                    <?php echo $is_featured ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                />
                <?php if ( ! has_post_thumbnail( $post_id ) ) : ?>
                    <span class="eden-native-art-label">Concept illustration</span>
                <?php endif; ?>
            </a>
            <div class="eden-journal-card__body">
                <div class="eden-journal-card__meta" aria-label="Post metadata">
                    <span><?php echo esc_html( eden_engine_post_kicker( $post_id ) ); ?></span>
                    <span><?php echo esc_html( get_the_date( '', $post_id ) ); ?></span>
                    <span><?php echo esc_html( eden_engine_post_read_time( $post_id ) ); ?></span>
                    <?php if ( '' !== $badge_html ) : ?>
                        <?php echo $badge_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated and escaped by the contract helper. ?>
                        <?php if ( ! empty( $contract['claim_state_label'] ) ) : ?>
                            <span><?php echo esc_html( (string) $contract['claim_state_label'] ); ?></span>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                <<?php echo esc_attr( $heading_tag ); ?> class="eden-journal-card__title">
                    <a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a>
                </<?php echo esc_attr( $heading_tag ); ?>>
                <p class="eden-journal-card__excerpt"><?php echo esc_html( eden_engine_post_excerpt( $post_id, $is_featured ? 34 : 24 ) ); ?></p>
                <a class="eden-journal-card__link" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">Read field note</a>
            </div>
        </article>
        <?php
    }
}

if ( ! function_exists( 'eden_engine_maybe_enqueue_assets' ) ) {
    function eden_engine_maybe_enqueue_assets(): void {
        if ( eden_engine_page_has_shortcode() || '' !== eden_engine_current_page_widget() ) {
            eden_engine_enqueue_assets();
        } elseif ( eden_engine_should_style_blog() ) {
            eden_engine_enqueue_assets( false );
            eden_engine_enqueue_journal_nav();
        }
    }
}

add_action( 'wp_enqueue_scripts', 'eden_engine_maybe_enqueue_assets' );

if ( ! function_exists( 'eden_engine_dequeue_legacy_theme_assets' ) ) {
    function eden_engine_dequeue_legacy_theme_assets(): void {
        if ( '' === eden_engine_current_page_widget() && ! eden_engine_page_has_shortcode() && ! eden_engine_should_style_blog() ) {
            return;
        }

        wp_dequeue_style( 'eden-engine-style' );
        wp_deregister_style( 'eden-engine-style' );
        wp_dequeue_script( 'eden-engine-script' );
        wp_deregister_script( 'eden-engine-script' );
    }
}

add_action( 'wp_enqueue_scripts', 'eden_engine_dequeue_legacy_theme_assets', 100 );

if ( ! function_exists( 'eden_engine_shortcode_showcase' ) ) {
    function eden_engine_shortcode_showcase( array $atts ): string {
        return eden_engine_render( $atts, 'home' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_digital_twin' ) ) {
    function eden_engine_shortcode_digital_twin( array $atts ): string {
        return eden_engine_render( $atts, 'technology' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_target_mapper' ) ) {
    function eden_engine_shortcode_target_mapper( array $atts ): string {
        return eden_engine_render( $atts, 'technology' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_pathway_demo' ) ) {
    function eden_engine_shortcode_pathway_demo( array $atts ): string {
        return eden_engine_render( $atts, 'technology' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_reactor_status' ) ) {
    function eden_engine_shortcode_reactor_status( array $atts ): string {
        return eden_engine_render( $atts, 'home' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_mission' ) ) {
    function eden_engine_shortcode_mission( array $atts ): string {
        return eden_engine_render( $atts, 'company' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_protein' ) ) {
    function eden_engine_shortcode_protein( array $atts ): string {
        return eden_engine_render( $atts, 'protein' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_technology' ) ) {
    function eden_engine_shortcode_technology( array $atts ): string {
        return eden_engine_render( $atts, 'technology' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_evidence' ) ) {
    function eden_engine_shortcode_evidence( array $atts ): string {
        return eden_engine_render( $atts, 'evidence' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_system' ) ) {
    function eden_engine_shortcode_system( array $atts ): string {
        return eden_engine_render( $atts, 'system' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_applications' ) ) {
    function eden_engine_shortcode_applications( array $atts ): string {
        return eden_engine_render( $atts, 'applications' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_roadmap' ) ) {
    function eden_engine_shortcode_roadmap( array $atts ): string {
        return eden_engine_render( $atts, 'roadmap' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_company' ) ) {
    function eden_engine_shortcode_company( array $atts ): string {
        return eden_engine_render( $atts, 'company' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_investors' ) ) {
    function eden_engine_shortcode_investors( array $atts ): string {
        return eden_engine_render( $atts, 'investors' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_vision' ) ) {
    function eden_engine_shortcode_vision( array $atts ): string {
        return eden_engine_render( $atts, 'vision' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_partner' ) ) {
    function eden_engine_shortcode_partner( array $atts ): string {
        return eden_engine_render( $atts, 'partner' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_contact' ) ) {
    function eden_engine_shortcode_contact( array $atts ): string {
        return eden_engine_render( $atts, 'contact' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_technical_brief' ) ) {
    function eden_engine_shortcode_technical_brief( array $atts ): string {
        return eden_engine_render( $atts, 'technical-brief' );
    }
}

if ( ! function_exists( 'eden_engine_shortcode_whitepaper' ) ) {
    function eden_engine_shortcode_whitepaper( array $atts ): string {
        return eden_engine_render( $atts, 'technical-brief' );
    }
}

add_shortcode( 'eden_engine_showcase', 'eden_engine_shortcode_showcase' );
add_shortcode( 'eden_digital_twin', 'eden_engine_shortcode_digital_twin' );
add_shortcode( 'eden_target_mapper', 'eden_engine_shortcode_target_mapper' );
add_shortcode( 'eden_pathway_demo', 'eden_engine_shortcode_pathway_demo' );
add_shortcode( 'eden_reactor_status', 'eden_engine_shortcode_reactor_status' );
add_shortcode( 'eden_mission', 'eden_engine_shortcode_mission' );
add_shortcode( 'eden_protein', 'eden_engine_shortcode_protein' );
add_shortcode( 'eden_technology', 'eden_engine_shortcode_technology' );
add_shortcode( 'eden_evidence', 'eden_engine_shortcode_evidence' );
add_shortcode( 'eden_system', 'eden_engine_shortcode_system' );
add_shortcode( 'eden_applications', 'eden_engine_shortcode_applications' );
add_shortcode( 'eden_roadmap', 'eden_engine_shortcode_roadmap' );
add_shortcode( 'eden_company', 'eden_engine_shortcode_company' );
add_shortcode( 'eden_investors', 'eden_engine_shortcode_investors' );
add_shortcode( 'eden_vision', 'eden_engine_shortcode_vision' );
add_shortcode( 'eden_partner', 'eden_engine_shortcode_partner' );
add_shortcode( 'eden_contact', 'eden_engine_shortcode_contact' );
add_shortcode( 'eden_technical_brief', 'eden_engine_shortcode_technical_brief' );
add_shortcode( 'eden_whitepaper', 'eden_engine_shortcode_whitepaper' );

if ( ! function_exists( 'eden_engine_current_page_widget' ) ) {
    function eden_engine_current_page_widget(): string {
        if ( is_front_page() && is_page() && ! is_home() ) {
            return 'home';
        }

        if ( is_page( 'mission' ) ) {
            return 'company';
        }

        if ( is_page( 'protein' ) ) {
            return 'protein';
        }

        if ( is_page( 'technology' ) ) {
            return 'technology';
        }

        if ( is_page( 'evidence' ) ) {
            return 'evidence';
        }

        if ( is_page( 'system' ) ) {
            return 'system';
        }

        if ( is_page( 'applications' ) ) {
            return 'applications';
        }

        if ( is_page( 'roadmap' ) ) {
            return 'roadmap';
        }

        if ( is_page( 'company' ) ) {
            return 'company';
        }

        if ( is_page( 'investors' ) ) {
            return 'investors';
        }

        if ( is_page( 'vision' ) ) {
            return 'vision';
        }

        if ( is_page( 'partner' ) || is_page( 'contact' ) ) {
            return 'partner';
        }

        if ( is_page( 'technical-brief' ) || is_page( 'whitepaper' ) ) {
            return 'technical-brief';
        }

        return '';
    }
}

if ( ! function_exists( 'eden_engine_auto_custom_pages' ) ) {
    function eden_engine_auto_custom_pages( string $content ): string {
        if ( is_admin() || ! is_main_query() || ! in_the_loop() ) {
            return $content;
        }

        if (
            has_shortcode( $content, 'eden_engine_showcase' ) ||
            has_shortcode( $content, 'eden_mission' ) ||
            has_shortcode( $content, 'eden_protein' ) ||
            has_shortcode( $content, 'eden_technology' ) ||
            has_shortcode( $content, 'eden_evidence' ) ||
            has_shortcode( $content, 'eden_system' ) ||
            has_shortcode( $content, 'eden_applications' ) ||
            has_shortcode( $content, 'eden_roadmap' ) ||
            has_shortcode( $content, 'eden_company' ) ||
            has_shortcode( $content, 'eden_investors' ) ||
            has_shortcode( $content, 'eden_vision' ) ||
            has_shortcode( $content, 'eden_partner' ) ||
            has_shortcode( $content, 'eden_contact' ) ||
            has_shortcode( $content, 'eden_technical_brief' ) ||
            has_shortcode( $content, 'eden_whitepaper' ) ||
            str_contains( $content, 'data-eden-engine-embed' )
        ) {
            return $content;
        }

        $widget = eden_engine_current_page_widget();

        if ( '' === $widget ) {
            return $content;
        }

        return eden_engine_render( array(), $widget );
    }
}

add_filter( 'the_content', 'eden_engine_auto_custom_pages', 5 );

if ( ! function_exists( 'eden_engine_redirect_alias_pages' ) ) {
    function eden_engine_redirect_alias_pages(): void {
        if ( is_admin() ) {
            return;
        }

        $destination  = '';
        $request_path = '';

        if ( isset( $GLOBALS['wp'] ) && isset( $GLOBALS['wp']->request ) ) {
            $request_path = trim( (string) $GLOBALS['wp']->request, '/' );
        }

        if ( is_page( 'evidence-2' ) || ( is_404() && 'evidence-2' === $request_path ) ) {
            $destination = home_url( '/evidence/' );
        } elseif ( is_page( 'system' ) || ( is_404() && 'system' === $request_path ) ) {
            $destination = add_query_arg( 'section', 'architecture', home_url( '/technology/' ) );
        } elseif (
            is_page( 'mission' ) ||
            is_page( 'vision' ) ||
            ( is_404() && in_array( $request_path, array( 'mission', 'vision' ), true ) )
        ) {
            $destination = home_url( '/company/' );
        } elseif ( is_page( 'contact' ) || ( is_404() && 'contact' === $request_path ) ) {
            $destination = home_url( '/partner/' );
        } elseif ( is_page( 'whitepaper' ) || ( is_404() && 'whitepaper' === $request_path ) ) {
            $destination = home_url( '/technical-brief/' );
        }

        if ( '' === $destination ) {
            return;
        }

        wp_safe_redirect( $destination, 301 );
        exit;
    }
}

add_action( 'template_redirect', 'eden_engine_redirect_alias_pages', 1 );

if ( ! function_exists( 'eden_engine_legacy_alias_page_slugs' ) ) {
    function eden_engine_legacy_alias_page_slugs(): array {
        return array( 'evidence-2', 'system', 'mission', 'vision', 'contact', 'whitepaper' );
    }
}

if ( ! function_exists( 'eden_engine_legacy_alias_page_ids' ) ) {
    function eden_engine_legacy_alias_page_ids(): array {
        $post_ids = array();

        foreach ( eden_engine_legacy_alias_page_slugs() as $slug ) {
            $page = get_page_by_path( $slug, OBJECT, 'page' );
            if ( $page instanceof WP_Post ) {
                $post_ids[] = (int) $page->ID;
            }
        }

        return array_values( array_unique( array_filter( $post_ids ) ) );
    }
}

if ( ! function_exists( 'eden_engine_exclude_aliases_from_core_sitemap' ) ) {
    function eden_engine_exclude_aliases_from_core_sitemap( array $query_args, string $post_type ): array {
        if ( 'page' !== $post_type ) {
            return $query_args;
        }

        $query_args['post__not_in'] = array_values(
            array_unique(
                array_merge(
                    (array) ( $query_args['post__not_in'] ?? array() ),
                    eden_engine_legacy_alias_page_ids()
                )
            )
        );

        return $query_args;
    }
}

add_filter( 'wp_sitemaps_posts_query_args', 'eden_engine_exclude_aliases_from_core_sitemap', 10, 2 );

if ( ! function_exists( 'eden_engine_exclude_aliases_from_yoast_sitemap' ) ) {
    function eden_engine_exclude_aliases_from_yoast_sitemap( array $post_ids ): array {
        return array_values( array_unique( array_merge( $post_ids, eden_engine_legacy_alias_page_ids() ) ) );
    }
}

add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', 'eden_engine_exclude_aliases_from_yoast_sitemap' );

if ( ! function_exists( 'eden_engine_exclude_aliases_from_rank_math_sitemap' ) ) {
    function eden_engine_exclude_aliases_from_rank_math_sitemap( $url, string $type, $object ) {
        if ( 'post' !== $type || ! $object instanceof WP_Post || 'page' !== $object->post_type ) {
            return $url;
        }

        return in_array( (int) $object->ID, eden_engine_legacy_alias_page_ids(), true ) ? false : $url;
    }
}

add_filter( 'rank_math/sitemap/entry', 'eden_engine_exclude_aliases_from_rank_math_sitemap', 10, 3 );

if ( ! function_exists( 'eden_engine_brief_request_field' ) ) {
    function eden_engine_brief_request_field( string $key ): string {
        $value = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

        return sanitize_text_field( (string) $value );
    }
}

if ( ! function_exists( 'eden_engine_partner_request_textarea' ) ) {
    function eden_engine_partner_request_textarea( string $key ): string {
        $value = isset( $_POST[ $key ] ) ? (string) wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

        return sanitize_textarea_field( $value );
    }
}

if ( ! function_exists( 'eden_engine_partner_inquiry_types' ) ) {
    function eden_engine_partner_inquiry_types(): array {
        return array(
            'Laboratory or assay partner',
            'Bioprocess engineering',
            'Ingredient or industrial partner',
            'Academic collaboration',
            'Non-dilutive funding',
            'Strategic investment',
            'Media',
            'Technical brief request',
            'Independent data review',
        );
    }
}

if ( ! function_exists( 'eden_engine_partner_nonce' ) ) {
    function eden_engine_partner_nonce(): void {
        nocache_headers();
        wp_send_json_success( array( 'nonce' => wp_create_nonce( 'eden_engine_partner_request' ) ) );
    }
}

add_action( 'wp_ajax_nopriv_eden_engine_partner_nonce', 'eden_engine_partner_nonce' );
add_action( 'wp_ajax_eden_engine_partner_nonce', 'eden_engine_partner_nonce' );

if ( ! function_exists( 'eden_engine_partner_rate_limit_key' ) ) {
    function eden_engine_partner_rate_limit_key(): string {
        $remote_address = isset( $_SERVER['REMOTE_ADDR'] )
            ? sanitize_text_field( (string) wp_unslash( $_SERVER['REMOTE_ADDR'] ) )
            : 'unknown';

        return 'eden_partner_' . substr( hash_hmac( 'sha256', $remote_address, wp_salt( 'nonce' ) ), 0, 32 );
    }
}

if ( ! function_exists( 'eden_engine_handle_partner_request' ) ) {
    function eden_engine_handle_partner_request(): void {
        $nonce = eden_engine_brief_request_field( 'nonce' );

        if ( ! wp_verify_nonce( $nonce, 'eden_engine_partner_request' ) ) {
            wp_send_json_error( array( 'message' => 'The partner inquiry could not be verified. Please refresh and try again.' ), 403 );
        }

        if ( '' !== eden_engine_brief_request_field( 'website' ) ) {
            wp_send_json_error( array( 'message' => 'The partner inquiry could not be sent.' ), 400 );
        }

        $name                = eden_engine_brief_request_field( 'name' );
        $email               = sanitize_email( eden_engine_brief_request_field( 'email' ) );
        $organization        = eden_engine_brief_request_field( 'organization' );
        $role                = eden_engine_brief_request_field( 'role' );
        $inquiry_type        = eden_engine_brief_request_field( 'inquiryType' );
        $relevant_capability = eden_engine_partner_request_textarea( 'relevantCapability' );
        $reason_for_contact  = eden_engine_partner_request_textarea( 'reasonForContact' );
        $desired_next_step   = eden_engine_partner_request_textarea( 'desiredNextStep' );
        $attachment_url      = esc_url_raw( eden_engine_brief_request_field( 'attachmentUrl' ) );

        if ( '' === $inquiry_type ) {
            $inquiry_type = eden_engine_brief_request_field( 'interestType' );
        }

        if ( '' === $reason_for_contact ) {
            $reason_for_contact = eden_engine_partner_request_textarea( 'message' );
        }

        // Investors can ask for a conversation before sharing a technical scope.
        $needs_scope = 'Strategic investment' !== $inquiry_type;
        if (
            '' === $name ||
            '' === $email ||
            ! is_email( $email ) ||
            '' === $organization ||
            '' === $inquiry_type ||
            ( $needs_scope && (
                '' === $role ||
                '' === $relevant_capability ||
                '' === $reason_for_contact ||
                '' === $desired_next_step
            ) )
        ) {
            wp_send_json_error(
                array( 'message' => 'Please complete every required partner inquiry field with a valid email address.' ),
                400
            );
        }

        if ( ! in_array( $inquiry_type, eden_engine_partner_inquiry_types(), true ) ) {
            wp_send_json_error( array( 'message' => 'Please select a recognized inquiry type.' ), 400 );
        }

        $length_limits = array(
            array( $name, 120 ),
            array( $email, 254 ),
            array( $organization, 180 ),
            array( $role, 140 ),
            array( $inquiry_type, 180 ),
            array( $relevant_capability, 2000 ),
            array( $reason_for_contact, 3000 ),
            array( $desired_next_step, 2000 ),
            array( $attachment_url, 2048 ),
        );

        foreach ( $length_limits as $length_limit ) {
            if ( strlen( $length_limit[0] ) > $length_limit[1] ) {
                wp_send_json_error( array( 'message' => 'One or more inquiry fields exceed the allowed length.' ), 400 );
            }
        }

        $attachment_input = eden_engine_brief_request_field( 'attachmentUrl' );
        if ( '' !== $attachment_input && '' === $attachment_url ) {
            wp_send_json_error( array( 'message' => 'Please provide a valid optional reference URL.' ), 400 );
        }

        $recipient = eden_engine_partner_recipient();

        if ( ! is_email( $recipient ) ) {
            wp_send_json_error( array( 'message' => 'The partner inbox is not configured. Please use the direct email link instead.' ), 500 );
        }

        $rate_limit_key = eden_engine_partner_rate_limit_key();
        $request_count  = (int) get_transient( $rate_limit_key );

        if ( $request_count >= 5 ) {
            wp_send_json_error(
                array( 'message' => 'Too many partner inquiries were submitted from this connection. Please wait and try again or use the direct email link.' ),
                429
            );
        }

        set_transient( $rate_limit_key, $request_count + 1, 10 * MINUTE_IN_SECONDS );

        $subject = sprintf( 'Eden Engine Partner Inquiry - %s - %s', $inquiry_type, $name );
        $body    = implode(
            "\n",
            array(
                'New Eden Engine Phase 1 partner inquiry',
                '',
                'Contact',
                'Name: ' . $name,
                'Email: ' . $email,
                'Organization: ' . ( $organization ?: 'Not provided' ),
                'Role: ' . ( $role ?: 'Not provided' ),
                '',
                'Inquiry',
                'Inquiry type: ' . $inquiry_type,
                'Relevant capability: ' . ( $relevant_capability ?: 'Not provided' ),
                '',
                'Reason for contacting Eden Engine:',
                $reason_for_contact ?: 'Not provided',
                '',
                'Desired next step:',
                $desired_next_step ?: 'Not provided',
                '',
                'Optional attachment or reference link: ' . ( $attachment_url ?: 'Not provided' ),
            )
        );
        $headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

        if ( ! wp_mail( $recipient, $subject, $body, $headers ) ) {
            wp_send_json_error( array( 'message' => 'The partner inquiry could not be sent. Please use the direct email link instead.' ), 500 );
        }

        wp_send_json_success( array( 'message' => 'Partner inquiry sent. Eden Engine will follow up by email.' ) );
    }
}

add_action( 'wp_ajax_nopriv_eden_engine_partner_request', 'eden_engine_handle_partner_request' );
add_action( 'wp_ajax_eden_engine_partner_request', 'eden_engine_handle_partner_request' );

if ( ! function_exists( 'eden_engine_body_class' ) ) {
    function eden_engine_body_class( array $classes ): array {
        if ( '' !== eden_engine_current_page_widget() ) {
            $classes[] = 'eden-engine-custom-page';
        }

        if ( eden_engine_should_style_blog() ) {
            $classes[] = 'eden-engine-custom-page';
            $classes[] = 'eden-engine-journal-page';
        }

        return $classes;
    }
}

add_filter( 'body_class', 'eden_engine_body_class' );

if ( ! function_exists( 'eden_engine_ensure_public_pages' ) ) {
    function eden_engine_ensure_public_pages(): void {
        if ( get_option( 'eden_engine_pages_created_version' ) === EDEN_ENGINE_VERSION || ! current_user_can( 'publish_pages' ) ) {
            return;
        }

        $pages = array(
            'protein'         => array( 'Protein', '[eden_protein]' ),
            'technology'      => array( 'Technology', '[eden_technology]' ),
            'evidence'        => array( 'Evidence', '[eden_evidence]' ),
            'roadmap'         => array( 'Roadmap', '[eden_roadmap]' ),
            'applications'    => array( 'Applications', '[eden_applications]' ),
            'company'         => array( 'Company', '[eden_company]' ),
            'investors'       => array( 'Investors', '[eden_investors]' ),
            'partner'         => array( 'Partner', '[eden_partner]' ),
            'technical-brief' => array( 'Technical Brief', '[eden_technical_brief]' ),
        );

        foreach ( $pages as $slug => $page ) {
            if ( get_page_by_path( $slug ) ) {
                continue;
            }

            $page_id = wp_insert_post(
                array(
                    'post_title'   => $page[0],
                    'post_name'    => $slug,
                    'post_content' => $page[1],
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                )
            );

            // Retry on the next publisher visit if WordPress could not insert the page.
            if ( ! $page_id || is_wp_error( $page_id ) ) {
                return;
            }
        }

        update_option( 'eden_engine_pages_created_version', EDEN_ENGINE_VERSION, false );
    }
}

add_action( 'init', 'eden_engine_ensure_public_pages', 20 );

if ( ! function_exists( 'eden_engine_purge_cache_after_update' ) ) {
    function eden_engine_purge_cache_after_update(): void {
        if ( is_admin() ) {
            return;
        }

        $option_name = 'eden_engine_cache_purged_version';

        if ( get_option( $option_name ) === EDEN_ENGINE_VERSION ) {
            return;
        }

        do_action( 'litespeed_purge_url', home_url( '/' ) );
        do_action( 'litespeed_purge_url', home_url( '/protein/' ) );
        do_action( 'litespeed_purge_url', home_url( '/technology/' ) );
        do_action( 'litespeed_purge_url', home_url( '/evidence/' ) );
        do_action( 'litespeed_purge_url', home_url( '/evidence-2/' ) );
        do_action( 'litespeed_purge_url', home_url( '/system/' ) );
        do_action( 'litespeed_purge_url', home_url( '/applications/' ) );
        do_action( 'litespeed_purge_url', home_url( '/roadmap/' ) );
        do_action( 'litespeed_purge_url', home_url( '/company/' ) );
        do_action( 'litespeed_purge_url', home_url( '/investors/' ) );
        do_action( 'litespeed_purge_url', home_url( '/vision/' ) );
        do_action( 'litespeed_purge_url', home_url( '/partner/' ) );
        do_action( 'litespeed_purge_url', home_url( '/technical-brief/' ) );
        do_action( 'litespeed_purge_url', home_url( '/contact/' ) );
        do_action( 'litespeed_purge_url', home_url( '/journal/' ) );

        if ( function_exists( 'eden_engine_seeded_artifact_publications' ) ) {
            foreach ( array_keys( eden_engine_seeded_artifact_publications() ) as $publication_slug ) {
                do_action( 'litespeed_purge_url', home_url( '/' . sanitize_title( (string) $publication_slug ) . '/' ) );
            }
        }

        do_action( 'litespeed_purge_all' );

        if ( ! headers_sent() ) {
            header( 'X-LiteSpeed-Purge: *', false );
        }

        update_option( $option_name, EDEN_ENGINE_VERSION, false );
    }
}

add_action( 'wp', 'eden_engine_purge_cache_after_update', 20 );

if ( ! function_exists( 'eden_engine_public_tagline' ) ) {
    function eden_engine_public_tagline(): string {
        return 'Carbon In. Food Infrastructure Out.';
    }
}

add_filter( 'pre_option_blogdescription', 'eden_engine_public_tagline' );

if ( ! function_exists( 'eden_engine_public_route_metadata' ) ) {
    function eden_engine_public_route_metadata(): array {
        $widget = eden_engine_current_page_widget();

        if ( '' === $widget ) {
            return array();
        }

        $titles = array(
            'home'            => 'Tracing carbon from CO₂ to protein',
            'protein'         => 'Phase 1 Sustainable Protein Program',
            'technology'      => 'One Platform, Two Carbon Interfaces',
            'evidence'        => 'Evidence Program and Active Claim Status',
            'roadmap'         => 'Evidence-Gated Research Roadmap',
            'applications'    => 'Potential Applications and Evidence Boundaries',
            'company'         => 'Jack Lawson, founder',
            'investors'       => 'Investor overview',
            'partner'         => 'Partner with us',
            'technical-brief' => 'Phase 1 Technical Brief',
        );
        $content = eden_engine_public_widget_content( $widget );

        return array(
            'title'       => $titles[ $widget ] ?? (string) $content['title'],
            'description' => (string) $content['summary'],
        );
    }
}

if ( ! function_exists( 'eden_engine_document_title' ) ) {
    function eden_engine_document_title( array $parts ): array {
        $metadata = eden_engine_public_route_metadata();

        if ( ! empty( $metadata['title'] ) ) {
            $parts['title'] = (string) $metadata['title'];
            // Core uses a tagline on the front page and the site name elsewhere.
            $parts['site'] = get_bloginfo( 'name' );
            unset( $parts['tagline'] );
        }

        return $parts;
    }
}

add_filter( 'document_title_parts', 'eden_engine_document_title' );

if ( ! function_exists( 'eden_engine_filter_public_page_seo_title' ) ) {
    function eden_engine_filter_public_page_seo_title( string $title ): string {
        $metadata = eden_engine_public_route_metadata();

        return ! empty( $metadata['title'] ) ? (string) $metadata['title'] . ' | ' . get_bloginfo( 'name' ) : $title;
    }
}

if ( ! function_exists( 'eden_engine_filter_public_page_seo_description' ) ) {
    function eden_engine_filter_public_page_seo_description( string $description ): string {
        $metadata = eden_engine_public_route_metadata();

        return ! empty( $metadata['description'] ) ? (string) $metadata['description'] : $description;
    }
}

add_filter( 'wpseo_title', 'eden_engine_filter_public_page_seo_title', 30 );
add_filter( 'wpseo_opengraph_title', 'eden_engine_filter_public_page_seo_title', 30 );
add_filter( 'wpseo_twitter_title', 'eden_engine_filter_public_page_seo_title', 30 );
add_filter( 'rank_math/frontend/title', 'eden_engine_filter_public_page_seo_title', 30 );
add_filter( 'rank_math/opengraph/facebook/og_title', 'eden_engine_filter_public_page_seo_title', 30 );
add_filter( 'rank_math/opengraph/twitter/twitter_title', 'eden_engine_filter_public_page_seo_title', 30 );
add_filter( 'wpseo_metadesc', 'eden_engine_filter_public_page_seo_description', 30 );
add_filter( 'wpseo_opengraph_desc', 'eden_engine_filter_public_page_seo_description', 30 );
add_filter( 'wpseo_twitter_description', 'eden_engine_filter_public_page_seo_description', 30 );
add_filter( 'rank_math/frontend/description', 'eden_engine_filter_public_page_seo_description', 30 );
add_filter( 'rank_math/opengraph/facebook/og_description', 'eden_engine_filter_public_page_seo_description', 30 );
add_filter( 'rank_math/opengraph/twitter/twitter_description', 'eden_engine_filter_public_page_seo_description', 30 );

if ( ! function_exists( 'eden_engine_public_page_social_image' ) ) {
    function eden_engine_public_page_social_image(): string {
        $images = array(
            'home'            => 'pages/home/protein-fold.webp',
            'protein'         => 'pages/technology/bench-platform-hero-v2.webp',
            'technology'      => 'pages/technology/bench-platform-hero-v2.webp',
            'evidence'        => 'pages/evidence/measurement-bench-v2.webp',
            'roadmap'         => 'pages/roadmap/evidence-gates-v2.webp',
            'applications'    => 'pages/applications/hero-global-mission-map.jpg',
            'company'         => 'brand/eden-carbon.webp',
            'investors'       => 'brand/eden-carbon.webp',
            'partner'         => 'pages/partner/technical-review-v2.webp',
            'technical-brief' => 'pages/technical-brief/dossier-v2.webp',
        );
        $widget = eden_engine_current_page_widget();

        if ( empty( $images[ $widget ] ) ) {
            return '';
        }

        return EDEN_ENGINE_PLUGIN_URL . 'assets/images/eden-engine/' . $images[ $widget ];
    }
}

if ( ! function_exists( 'eden_engine_filter_public_page_social_image' ) ) {
    function eden_engine_filter_public_page_social_image( string $image ): string {
        $public_image = eden_engine_public_page_social_image();

        return '' !== $public_image ? $public_image : $image;
    }
}

add_filter( 'wpseo_opengraph_image', 'eden_engine_filter_public_page_social_image', 30 );
add_filter( 'wpseo_twitter_image', 'eden_engine_filter_public_page_social_image', 30 );
add_filter( 'rank_math/opengraph/facebook/og_image', 'eden_engine_filter_public_page_social_image', 30 );
add_filter( 'rank_math/opengraph/twitter/twitter_image', 'eden_engine_filter_public_page_social_image', 30 );

if ( ! function_exists( 'eden_engine_logo_url' ) ) {
    function eden_engine_logo_url(): string {
        return EDEN_ENGINE_PLUGIN_URL . 'assets/images/eden-engine/brand/legacy-tree-logo.png';
    }
}

if ( ! function_exists( 'eden_engine_publisher_schema' ) ) {
    function eden_engine_publisher_schema(): array {
        return array(
            '@type' => 'Organization',
            'name'  => get_bloginfo( 'name' ),
            'url'   => home_url( '/' ),
            'logo'  => eden_engine_logo_url(),
        );
    }
}

if ( ! function_exists( 'eden_engine_public_site_icon' ) ) {
    function eden_engine_public_site_icon(): void {
        if ( is_admin() || ( ! eden_engine_is_public_app_page() && ! eden_engine_should_style_blog() && ! eden_library_current() && ! eden_founder_kind() ) ) {
            return;
        }

        // Replace the default icon tags only on Eden templates. Leave the WordPress setting intact.
        remove_action( 'wp_head', 'wp_site_icon', 99 );
        $logo = esc_url( eden_engine_logo_url() );
        echo '<link rel="icon" type="image/png" sizes="1024x1024" href="' . $logo . '" />' . "\n";
        echo '<link rel="apple-touch-icon" href="' . $logo . '" />' . "\n";
        echo '<meta name="msapplication-TileImage" content="' . $logo . '" />' . "\n";
    }
}

add_action( 'wp_head', 'eden_engine_public_site_icon', 4 );

if ( ! function_exists( 'eden_engine_public_page_head_metadata' ) ) {
    function eden_engine_public_page_head_metadata(): void {
        if ( ! eden_engine_is_public_app_page() || defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
            return;
        }

        $metadata = eden_engine_public_route_metadata();

        if ( empty( $metadata ) ) {
            return;
        }

        $title       = (string) $metadata['title'] . ' | ' . get_bloginfo( 'name' );
        $description = (string) $metadata['description'];
        $url         = get_permalink( get_queried_object_id() ) ?: home_url( '/' );
        $image_url   = eden_engine_public_page_social_image();
        $schema      = array(
            '@context'    => 'https://schema.org',
            '@type'       => 'WebPage',
            'name'        => $title,
            'description' => $description,
            'url'         => $url,
            'publisher'   => eden_engine_publisher_schema(),
            'isPartOf'    => array(
                '@type' => 'WebSite',
                'name'  => get_bloginfo( 'name' ),
                'url'   => home_url( '/' ),
            ),
        );

        if ( '' !== $image_url ) {
            $schema['image'] = $image_url;
        }

        echo '<meta name="description" content="' . esc_attr( $description ) . '" />' . "\n";
        echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
        echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";
        echo '<meta property="og:type" content="website" />' . "\n";
        echo '<meta property="og:url" content="' . esc_url( $url ) . '" />' . "\n";
        if ( '' !== $image_url ) {
            echo '<meta property="og:image" content="' . esc_url( $image_url ) . '" />' . "\n";
            echo '<meta property="og:image:alt" content="' . esc_attr( $title ) . '" />' . "\n";
        }
        echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '" />' . "\n";
        if ( '' !== $image_url ) {
            echo '<meta name="twitter:image" content="' . esc_url( $image_url ) . '" />' . "\n";
        }
        echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
    }
}

add_action( 'wp_head', 'eden_engine_public_page_head_metadata', 5 );

if ( ! function_exists( 'eden_engine_brand_html' ) ) {
    function eden_engine_brand_html(): string {
        return '<a class="ee-wordmark" href="' . esc_url( home_url( '/' ) ) . '" aria-label="Eden Engine home">' .
            '<img src="' . esc_url( eden_engine_logo_url() ) . '" width="64" height="64" alt="" />Eden Engine</a>';
    }
}

if ( ! function_exists( 'eden_engine_route_links_html' ) ) {
    function eden_engine_route_links_html( string $group ): string {
        $routes = 'science' === $group
            ? array( 'protein' => 'Protein', 'technology' => 'Technology', 'evidence' => 'Evidence', 'roadmap' => 'Roadmap', 'applications' => 'Applications', 'library' => 'Knowledge library' )
            : array( 'journal' => 'Journal', 'company' => 'Company', 'investors' => 'Investors' );
        $html   = '';

        foreach ( $routes as $slug => $label ) {
            $is_current = ( 'journal' === $slug && eden_engine_should_style_blog() ) || is_page( $slug );
            $current    = $is_current ? ' aria-current="page"' : '';
            $html      .= '<a href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '"' . $current . '>' . esc_html( $label ) . '</a>';
        }

        return $html;
    }
}

if ( ! function_exists( 'eden_engine_nav_html' ) ) {
    function eden_engine_nav_html(): string {
        $html  = '<header class="ee-header" aria-label="Eden Engine site header" data-eden-wp-nav><div class="ee-frame ee-top">';
        $html .= eden_engine_brand_html();
        $html .= '<button class="ee-toggle" type="button" aria-controls="eden-wp-primary-menu" aria-expanded="false" aria-label="Open primary navigation" data-eden-wp-nav-toggle>';
        $html .= '<span data-eden-wp-nav-label>Menu ☰</span></button>';
        $html .= '<nav class="ee-nav" id="eden-wp-primary-menu" aria-label="Primary navigation" data-eden-wp-nav-panel>';
        $html .= '<details><summary>Science</summary><div>' . eden_engine_route_links_html( 'science' );
        $html .= '<a href="' . esc_url( home_url( '/technical-brief/' ) ) . '">Technical brief</a></div></details>';
        $html .= '<a href="' . esc_url( home_url( '/?section=research-lab' ) ) . '">Research lab</a>';
        $html .= eden_engine_route_links_html( 'primary' );
        $html .= '<a class="ee-pill" href="' . esc_url( home_url( '/partner/' ) ) . '">Partner with us ';
        $html .= '<svg class="ee-arrow" aria-hidden="true" viewBox="0 0 16 16" width="14" height="14" fill="none"><path d="M3 13 13 3M3.5 3H13v9.5" stroke="currentColor" stroke-width="1.5"/></svg></a>';
        $html .= '</nav></div></header>';

        return $html;
    }
}

if ( ! function_exists( 'eden_engine_footer_html' ) ) {
    function eden_engine_footer_html(): string {
        $privacy = get_privacy_policy_url();
        $html    = '<footer class="ee-footer"><div class="ee-frame"><div class="ee-base" aria-label="Footer navigation">';
        $html   .= '<div>' . eden_engine_brand_html() . '<p>' . esc_html( eden_engine_public_tagline() ) . '</p>';
        $html   .= '<p>Research stage. Independent validation and food safety review are pending.</p></div>';
        $html   .= '<div><h2>Science</h2>' . eden_engine_route_links_html( 'science' ) . '</div>';
        $html   .= '<div><h2>Explore</h2>' . eden_engine_route_links_html( 'primary' );
        $html   .= '<a href="' . esc_url( home_url( '/founders-journal/' ) ) . '">Founder’s Journal</a><a href="' . esc_url( home_url( '/jack-lawson/' ) ) . '">Jack Lawson</a>';
        $html   .= '<a href="' . esc_url( home_url( '/?section=research-lab' ) ) . '">Interactive research</a>';
        $html   .= '<a href="' . esc_url( home_url( '/technical-brief/' ) ) . '">Technical brief</a></div>';
        $html   .= '<div><h2>Contact</h2><a href="' . esc_url( home_url( '/partner/' ) ) . '">Partner with us</a>';
        $html   .= '<a href="' . esc_url( home_url( '/partner/?section=partner-form&inquiry=investment' ) ) . '">Investor inquiries</a>';
        $html   .= '<a href="' . esc_url( home_url( '/partner/?section=privacy' ) ) . '">Inquiry privacy</a>';
        if ( $privacy ) {
            $html .= '<a href="' . esc_url( $privacy ) . '">Privacy policy</a>';
        }
        $html .= '</div></div><div class="ee-signature">© Eden Engine <span>Evidence before scale</span></div></div></footer>';

        return $html;
    }
}

if ( ! function_exists( 'eden_engine_blog_nav' ) ) {
    function eden_engine_blog_nav(): void {
        if ( eden_engine_should_style_blog() ) {
            echo eden_engine_nav_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
    }
}
