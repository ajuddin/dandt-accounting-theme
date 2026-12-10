<?php
/**
 * Self Assessment landing page, built for the Self Assessment Google Ads
 * campaign (Dec 2026) rather than sending paid clicks to the generic
 * /services/self-assessment-tax-returns/ page - this one leads with the
 * £149 fixed fee and the 31 January deadline, matching what the ad itself
 * promises, per the campaign's own funnel plan.
 *
 * Noindexed deliberately: it exists to convert paid traffic, not to rank -
 * a second page targeting the same keyword as the real service page would
 * only compete with it in search.
 *
 * @package dandt-theme
 */

defined( 'ABSPATH' ) || exit;

add_action(
    'wp_head',
    function () {
        echo '<meta name="robots" content="noindex,follow">' . "\n";
    }
);

$dandt           = dandt_business_details();
$whatsapp_number = ltrim( $dandt['phone_href'], '+' );

$dandt_deadline = dandt_self_assessment_deadline();

$dandt_faqs = array(
    array(
        __( 'How much does a Self Assessment tax return cost?', 'dandt-theme' ),
        __( 'A fixed fee from £149, agreed and confirmed with you before any work starts. No hourly rate, no hidden extras added later.', 'dandt-theme' ),
    ),
    array(
        __( 'How quickly can you file before the deadline?', 'dandt-theme' ),
        __( "Send us your numbers and we'll tell you exactly what you owe within 48 hours, with plenty of time to file before 31 January.", 'dandt-theme' ),
    ),
    array(
        __( "What if I've never filed a Self Assessment before?", 'dandt-theme' ),
        __( "We register you for Self Assessment with HMRC and guide you through what's needed, in plain English - no tax jargon.", 'dandt-theme' ),
    ),
    array(
        __( 'Can you help if I\'m switching from another accountant?', 'dandt-theme' ),
        __( "Yes. We handle the professional clearance directly with your current accountant - you don't need to do anything.", 'dandt-theme' ),
    ),
    array(
        __( 'Do you file Self Assessment returns for landlords?', 'dandt-theme' ),
        __( 'Yes, including rental income from Airbnb and other furnished holiday lets, alongside standard buy-to-let income.', 'dandt-theme' ),
    ),
    array(
        __( 'What do you need from me to get started?', 'dandt-theme' ),
        __( "Book a free consultation and we'll tell you exactly what to send over - most clients only need a handful of figures.", 'dandt-theme' ),
    ),
);

get_header();
?>

<section class="dandt-hero dandt-sa-hero">
    <div class="dandt-container dandt-hero-grid">
        <div class="dandt-hero-copy">
            <p class="dandt-hero-eyebrow"><?php esc_html_e( 'Self Assessment, Sorted', 'dandt-theme' ); ?></p>
            <h1 class="dandt-h1"><?php esc_html_e( 'Get Your Self Assessment Filed Before 31 January', 'dandt-theme' ); ?></h1>
            <p class="dandt-lede">
                <?php
                printf(
                    /* translators: %s: "£149" wrapped in price-tag markup */
                    esc_html__( 'A chartered accountant prepares and files your return for a fixed fee from %s - plain English, no jargon, no surprises.', 'dandt-theme' ),
                    '<span class="dandt-price-tag">£149</span>' // phpcs:ignore -- static markup, not user input.
                );
                ?>
            </p>
            <div class="dandt-hero-ctas">
                <a class="dandt-btn dandt-btn-primary" href="<?php echo esc_url( home_url( '/book-a-consultation/' ) ); ?>"><?php esc_html_e( 'Book a Free Consultation', 'dandt-theme' ); ?></a>
                <a class="dandt-btn dandt-btn-outline" href="https://wa.me/<?php echo esc_attr( $whatsapp_number ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp Us Now', 'dandt-theme' ); ?></a>
            </div>
        </div>
        <div class="dandt-hero-media">
            <?php
            dandt_hero_media(
                'receipt',
                '/assets/images/services/self-assessment-tax-returns.webp',
                __( 'Self Assessment tax return paperwork being reviewed', 'dandt-theme' ),
                '',
                'eager'
            );
            ?>
        </div>
    </div>
</section>

<div class="dandt-trust">
    <div class="dandt-container dandt-trust-row">
        <span class="dandt-trust-item"><?php dandt_icon( 'shield-check' ); ?><?php esc_html_e( 'Chartered Accountant', 'dandt-theme' ); ?></span>
        <span class="dandt-trust-item"><?php dandt_icon( 'receipt' ); ?><?php esc_html_e( 'Fixed Fee From £149', 'dandt-theme' ); ?></span>
        <span class="dandt-trust-item"><?php dandt_icon( 'phone' ); ?><?php esc_html_e( 'No Call Queues', 'dandt-theme' ); ?></span>
        <span class="dandt-trust-item"><?php dandt_icon( 'clock' ); ?><?php esc_html_e( 'Same-Week Response', 'dandt-theme' ); ?></span>
    </div>
</div>

<section class="dandt-section-tight">
    <div class="dandt-container">
        <div class="dandt-sa-deadline dandt-reveal">
            <?php dandt_icon( 'calendar', 'dandt-sa-deadline-icon' ); ?>
            <div class="dandt-sa-deadline-copy">
                <p class="dandt-sa-deadline-label"><?php esc_html_e( '31 January deadline approaching', 'dandt-theme' ); ?></p>
                <p class="dandt-body"><?php esc_html_e( "Tell us your numbers and we'll tell you what you owe within 48 hours - plenty of time to file before the deadline, and avoid the £100 automatic penalty.", 'dandt-theme' ); ?></p>
            </div>
            <div class="dandt-sa-countdown" data-sa-countdown="<?php echo esc_attr( $dandt_deadline->format( 'c' ) ); ?>" aria-live="polite">
                <div class="dandt-sa-countdown-unit"><span data-sa-days>&nbsp;</span><small><?php esc_html_e( 'days', 'dandt-theme' ); ?></small></div>
                <div class="dandt-sa-countdown-unit"><span data-sa-hours>&nbsp;</span><small><?php esc_html_e( 'hrs', 'dandt-theme' ); ?></small></div>
                <div class="dandt-sa-countdown-unit"><span data-sa-minutes>&nbsp;</span><small><?php esc_html_e( 'min', 'dandt-theme' ); ?></small></div>
            </div>
        </div>
    </div>
</section>

<section class="dandt-section-tight">
    <div class="dandt-container">
        <div class="dandt-section-head dandt-reveal">
            <h2 class="dandt-h2"><?php esc_html_e( 'Fixed-fee pricing', 'dandt-theme' ); ?></h2>
            <p class="dandt-body"><?php esc_html_e( 'Most Self Assessments are straightforward and fall under our £149 fee. A smaller number of more complex situations fall under £299 instead.', 'dandt-theme' ); ?></p>
        </div>
        <div class="dandt-sa-pricing-grid">
            <div class="dandt-sa-price-card dandt-reveal">
                <p class="dandt-sa-price-card-badge"><?php esc_html_e( 'Most Common', 'dandt-theme' ); ?></p>
                <div class="dandt-sa-price-card-figure">
                    <span class="dandt-sa-price-card-amount">£149</span>
                    <span class="dandt-body"><?php esc_html_e( 'Standard Self Assessment', 'dandt-theme' ); ?></span>
                </div>
                <ul class="dandt-feature-list">
                    <li><?php dandt_icon( 'check' ); ?> <span><?php esc_html_e( 'One income source - employed, sole trader, or a single rental property', 'dandt-theme' ); ?></span></li>
                    <li><?php dandt_icon( 'check' ); ?> <span><?php esc_html_e( 'Self Assessment prepared and filed directly with HMRC', 'dandt-theme' ); ?></span></li>
                    <li><?php dandt_icon( 'check' ); ?> <span><?php esc_html_e( 'Direct access to your accountant - no call centres, no chasing', 'dandt-theme' ); ?></span></li>
                    <li><?php dandt_icon( 'check' ); ?> <span><?php esc_html_e( 'Plain English explanation of your return - no tax jargon', 'dandt-theme' ); ?></span></li>
                </ul>
                <a class="dandt-btn dandt-btn-primary" href="<?php echo esc_url( home_url( '/book-a-consultation/' ) ); ?>"><?php esc_html_e( 'Book a Free Consultation', 'dandt-theme' ); ?></a>
            </div>
            <div class="dandt-sa-price-card dandt-reveal">
                <p class="dandt-sa-price-card-badge"><?php esc_html_e( 'For Complex Accounts', 'dandt-theme' ); ?></p>
                <div class="dandt-sa-price-card-figure">
                    <span class="dandt-sa-price-card-amount">£299</span>
                    <span class="dandt-body"><?php esc_html_e( 'Complex Self Assessment', 'dandt-theme' ); ?></span>
                </div>
                <ul class="dandt-feature-list">
                    <li><?php dandt_icon( 'check' ); ?> <span><?php esc_html_e( 'Multiple income sources, properties, or capital gains', 'dandt-theme' ); ?></span></li>
                    <li><?php dandt_icon( 'check' ); ?> <span><?php esc_html_e( 'High-earner and dividend tax calculations included', 'dandt-theme' ); ?></span></li>
                    <li><?php dandt_icon( 'check' ); ?> <span><?php esc_html_e( 'Self Assessment prepared and filed directly with HMRC', 'dandt-theme' ); ?></span></li>
                    <li><?php dandt_icon( 'check' ); ?> <span><?php esc_html_e( 'Direct access to your accountant - no call centres, no chasing', 'dandt-theme' ); ?></span></li>
                </ul>
                <a class="dandt-btn dandt-btn-outline" href="<?php echo esc_url( home_url( '/book-a-consultation/' ) ); ?>"><?php esc_html_e( 'Book a Free Consultation', 'dandt-theme' ); ?></a>
            </div>
        </div>
        <p class="dandt-sa-price-note"><?php esc_html_e( "Which fee applies is confirmed after a free initial assessment of your situation - we'll tell you upfront before any work starts. This fixed-fee offer is available for a limited time.", 'dandt-theme' ); ?></p>
    </div>
</section>

<?php
/*
 * Feature-by-feature breakdown of the two tiers above. A table (not a
 * third copy of the same bullet lists) is deliberate here - it's the one
 * place a visitor comparing Standard against Complex can see both side by
 * side rather than scrolling between two separate cards.
 */
$dandt_sa_compare_rows = array(
    array( __( 'Self Assessment prepared and filed with HMRC', 'dandt-theme' ), true, true ),
    array( __( 'Direct access to your accountant - no call centres', 'dandt-theme' ), true, true ),
    array( __( 'Plain English explanation of your return', 'dandt-theme' ), true, true ),
    array( __( 'Free initial consultation', 'dandt-theme' ), true, true ),
    array( __( "We tell you what you owe within 48 hours", 'dandt-theme' ), true, true ),
    array( __( 'Single income source (employed, sole trader, or one rental property)', 'dandt-theme' ), true, false ),
    array( __( 'Multiple income sources or rental properties', 'dandt-theme' ), false, true ),
    array( __( 'Capital gains calculations', 'dandt-theme' ), false, true ),
    array( __( 'High-earner and dividend tax calculations', 'dandt-theme' ), false, true ),
);
?>
<section class="dandt-section-tight">
    <div class="dandt-container">
        <div class="dandt-section-head dandt-reveal">
            <h2 class="dandt-h2"><?php esc_html_e( "Here's everything that's included", 'dandt-theme' ); ?></h2>
            <p class="dandt-body"><?php esc_html_e( 'Both plans are prepared and filed by your dedicated chartered accountant.', 'dandt-theme' ); ?></p>
        </div>
        <div class="dandt-sa-compare-wrap dandt-reveal">
            <table class="dandt-sa-compare">
                <thead>
                    <tr>
                        <th scope="col"><span class="dandt-visually-hidden"><?php esc_html_e( 'Feature', 'dandt-theme' ); ?></span></th>
                        <th scope="col">
                            <?php esc_html_e( 'Standard', 'dandt-theme' ); ?>
                            <span class="dandt-sa-compare-price">£149</span>
                        </th>
                        <th scope="col">
                            <?php esc_html_e( 'Complex', 'dandt-theme' ); ?>
                            <span class="dandt-sa-compare-price">£299</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $dandt_sa_compare_rows as $dandt_row ) : ?>
                        <tr>
                            <th scope="row"><?php echo esc_html( $dandt_row[0] ); ?></th>
                            <?php foreach ( array( $dandt_row[1], $dandt_row[2] ) as $dandt_included ) : ?>
                                <td>
                                    <?php if ( $dandt_included ) : ?>
                                        <span class="dandt-sa-compare-check"><?php dandt_icon( 'check' ); ?></span>
                                        <span class="dandt-visually-hidden"><?php esc_html_e( 'Included', 'dandt-theme' ); ?></span>
                                    <?php else : ?>
                                        <span class="dandt-sa-compare-dash" aria-hidden="true">&ndash;</span>
                                        <span class="dandt-visually-hidden"><?php esc_html_e( 'Not included', 'dandt-theme' ); ?></span>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="dandt-sa-compare-cta">
            <a class="dandt-btn dandt-btn-primary" href="<?php echo esc_url( home_url( '/book-a-consultation/' ) ); ?>"><?php esc_html_e( 'Book a Free Consultation', 'dandt-theme' ); ?></a>
        </div>
    </div>
</section>

<section class="dandt-section-tight">
    <div class="dandt-container">
        <div class="dandt-section-head dandt-reveal">
            <h2 class="dandt-h2"><?php esc_html_e( 'How it works', 'dandt-theme' ); ?></h2>
        </div>
        <div class="dandt-steps">
            <div class="dandt-step dandt-reveal">
                <span class="dandt-step-num">1</span>
                <h3 class="dandt-h3"><?php esc_html_e( 'Book your free consultation', 'dandt-theme' ); ?></h3>
                <p class="dandt-body"><?php esc_html_e( 'A quick call to understand your situation - no obligation, no sales pressure.', 'dandt-theme' ); ?></p>
            </div>
            <div class="dandt-step dandt-reveal">
                <span class="dandt-step-num">2</span>
                <h3 class="dandt-h3"><?php esc_html_e( 'Send us your numbers', 'dandt-theme' ); ?></h3>
                <p class="dandt-body"><?php esc_html_e( "We'll tell you exactly what we need - most clients only need a handful of figures.", 'dandt-theme' ); ?></p>
            </div>
            <div class="dandt-step dandt-reveal">
                <span class="dandt-step-num">3</span>
                <h3 class="dandt-h3"><?php esc_html_e( 'We prepare, you approve, we file', 'dandt-theme' ); ?></h3>
                <p class="dandt-body"><?php esc_html_e( "Your accountant prepares your return, walks you through it in plain English, then files it with HMRC once you're happy.", 'dandt-theme' ); ?></p>
            </div>
        </div>
    </div>
</section>

<section class="dandt-section-tight">
    <div class="dandt-container">
        <div class="dandt-section-head dandt-reveal">
            <h2 class="dandt-h2"><?php esc_html_e( 'Who we help', 'dandt-theme' ); ?></h2>
            <p class="dandt-body"><?php esc_html_e( 'Whatever your situation, there is a good chance we have filed for someone just like you.', 'dandt-theme' ); ?></p>
        </div>
        <div class="dandt-services-grid">
            <article class="dandt-service-card dandt-reveal">
                <div class="dandt-service-icon"><?php dandt_icon( 'briefcase' ); ?></div>
                <h3 class="dandt-h3"><?php esc_html_e( 'Sole traders & freelancers', 'dandt-theme' ); ?></h3>
            </article>
            <article class="dandt-service-card dandt-reveal">
                <div class="dandt-service-icon"><?php dandt_icon( 'building-bank' ); ?></div>
                <h3 class="dandt-h3"><?php esc_html_e( 'Landlords, including Airbnb hosts', 'dandt-theme' ); ?></h3>
            </article>
            <article class="dandt-service-card dandt-reveal">
                <div class="dandt-service-icon"><?php dandt_icon( 'shield-check' ); ?></div>
                <h3 class="dandt-h3"><?php esc_html_e( 'Switching from another accountant', 'dandt-theme' ); ?></h3>
            </article>
            <article class="dandt-service-card dandt-reveal">
                <div class="dandt-service-icon"><?php dandt_icon( 'user' ); ?></div>
                <h3 class="dandt-h3"><?php esc_html_e( 'First-time filers', 'dandt-theme' ); ?></h3>
            </article>
            <article class="dandt-service-card dandt-reveal">
                <div class="dandt-service-icon"><?php dandt_icon( 'receipt' ); ?></div>
                <h3 class="dandt-h3"><?php esc_html_e( 'High earners (£100k+)', 'dandt-theme' ); ?></h3>
            </article>
            <article class="dandt-service-card dandt-reveal">
                <div class="dandt-service-icon"><?php dandt_icon( 'users' ); ?></div>
                <h3 class="dandt-h3"><?php esc_html_e( 'CIS & construction workers', 'dandt-theme' ); ?></h3>
            </article>
        </div>
    </div>
</section>

<?php
$dandt_reviews = dandt_google_reviews();
if ( $dandt_reviews ) :
    ?>
    <section class="dandt-section-tight">
        <div class="dandt-container">
            <div class="dandt-section-head dandt-reveal">
                <p class="dandt-hero-eyebrow"><?php esc_html_e( 'Client Experiences', 'dandt-theme' ); ?></p>
                <h2 class="dandt-h2"><?php esc_html_e( 'What Our Clients Say', 'dandt-theme' ); ?></h2>
            </div>
            <div class="dandt-testimonial-grid">
                <?php foreach ( $dandt_reviews as $review ) :
                    $initials = '';
                    foreach ( preg_split( '/\s+/', trim( $review['name'] ) ) as $part ) {
                        $initials .= mb_substr( $part, 0, 1 );
                    }
                    $initials = mb_substr( strtoupper( $initials ), 0, 2 );
                    ?>
                    <article class="dandt-testimonial-card dandt-reveal">
                        <?php dandt_render_stars( $review['rating'] ); ?>
                        <p class="dandt-body dandt-testimonial-text">&ldquo;<?php echo esc_html( $review['text'] ); ?>&rdquo;</p>
                        <div class="dandt-testimonial-author">
                            <span class="dandt-testimonial-avatar" aria-hidden="true"><?php echo esc_html( $initials ); ?></span>
                            <div>
                                <p class="dandt-testimonial-name"><?php echo esc_html( $review['name'] ); ?></p>
                                <?php if ( ! empty( $review['meta'] ) || ! empty( $review['date'] ) ) : ?>
                                    <p class="dandt-testimonial-date">
                                        <?php
                                        echo esc_html(
                                            implode(
                                                ' · ',
                                                array_filter( array( $review['meta'] ?? '', $review['date'] ?? '' ) )
                                            )
                                        );
                                        ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="dandt-testimonial-footer">
                            <span class="dandt-testimonial-source"><?php dandt_google_g_icon( 'dandt-testimonial-g' ); ?> <?php esc_html_e( 'Posted on Google', 'dandt-theme' ); ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="dandt-section-tight">
    <div class="dandt-container">
        <div class="dandt-section-head dandt-reveal">
            <h2 class="dandt-h2"><?php esc_html_e( 'Still got questions?', 'dandt-theme' ); ?></h2>
        </div>
        <div class="dandt-sa-faq">
            <?php foreach ( $dandt_faqs as $faq ) : ?>
                <details class="dandt-sa-faq-item dandt-reveal">
                    <summary><?php echo esc_html( $faq[0] ); ?></summary>
                    <p class="dandt-body"><?php echo esc_html( $faq[1] ); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script type="application/ld+json">
<?php
echo wp_json_encode(
    array(
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(
            function ( $faq ) {
                return array(
                    '@type'          => 'Question',
                    'name'           => $faq[0],
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text'  => $faq[1],
                    ),
                );
            },
            $dandt_faqs
        ),
    )
);
?>
</script>

<section class="dandt-section-tight">
    <div class="dandt-container">
        <div class="dandt-cta-band dandt-reveal">
            <div>
                <h2 class="dandt-h2"><?php esc_html_e( "Don't risk the £100 penalty", 'dandt-theme' ); ?></h2>
                <p class="dandt-body"><?php esc_html_e( 'Book your free consultation today and get your Self Assessment sorted before 31 January.', 'dandt-theme' ); ?></p>
            </div>
            <a class="dandt-btn dandt-btn-primary" href="<?php echo esc_url( home_url( '/book-a-consultation/' ) ); ?>"><?php esc_html_e( 'Book a Free Consultation', 'dandt-theme' ); ?></a>
        </div>
    </div>
</section>

<script>
    /*
     * Countdown to the 31 January deadline, computed server-side above so
     * it rolls to next year automatically rather than needing a manual
     * edit - this script only renders the ticking display.
     */
    (function () {
        var el = document.querySelector('[data-sa-countdown]');
        if (!el) return;

        var deadline = new Date(el.getAttribute('data-sa-countdown')).getTime();
        var daysEl = el.querySelector('[data-sa-days]');
        var hoursEl = el.querySelector('[data-sa-hours]');
        var minutesEl = el.querySelector('[data-sa-minutes]');

        function tick() {
            var remaining = deadline - Date.now();
            if (remaining <= 0) {
                daysEl.textContent = '0';
                hoursEl.textContent = '0';
                minutesEl.textContent = '0';
                clearInterval(timer);
                return;
            }
            var totalMinutes = Math.floor(remaining / 60000);
            daysEl.textContent = Math.floor(totalMinutes / 1440);
            hoursEl.textContent = Math.floor((totalMinutes % 1440) / 60);
            minutesEl.textContent = totalMinutes % 60;
        }

        tick();
        var timer = setInterval(tick, 30000);
    })();
</script>

<?php get_footer(); ?>
