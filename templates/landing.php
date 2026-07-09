<?php
/**
 * Template Name: Landing Page
 * Description: Landing page with hero, social proof, problem/solution, products, benefits, case studies, and CTA
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>

<main id="main-content">
    <!-- HERO SECTION -->
    <section class="hero" id="hero">
        <div class="container">
            <div class="hero-content">
                <?php if (get_field('hero_eyebrow')) : ?>
                    <div class="eyebrow"><?php the_field('hero_eyebrow'); ?></div>
                <?php endif; ?>

                <h1><?php the_field('hero_title'); ?></h1>

                <?php if (get_field('hero_subtitle')) : ?>
                    <p class="hero-subtitle"><?php the_field('hero_subtitle'); ?></p>
                <?php endif; ?>

                <div class="hero-cta">
                    <button class="button primary" onclick="document.getElementById('cta').scrollIntoView({behavior:'smooth'})">
                        <?php echo esc_html(get_field('hero_cta_primary') ?: 'Get Started'); ?>
                    </button>
                    <button class="button secondary" onclick="document.getElementById('demo').scrollIntoView({behavior:'smooth'})">
                        <?php echo esc_html(get_field('hero_cta_secondary') ?: 'View Demo'); ?>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- SOCIAL PROOF SECTION -->
    <?php if (get_field('show_social_proof')) : ?>
    <section class="social-proof" id="social-proof">
        <div class="container">
            <p class="social-proof-title"><?php echo esc_html(get_field('social_proof_title') ?: 'Trusted by leading companies'); ?></p>
            <div class="companies-grid">
                <?php
                if (have_rows('companies')) :
                    while (have_rows('companies')) :
                        the_row();
                        $logo = get_sub_field('logo');
                        if ($logo) :
                ?>
                    <div class="company-logo">
                        <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt']); ?>" loading="lazy">
                    </div>
                <?php
                        endif;
                    endwhile;
                endif;
                ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- PROBLEM SECTION -->
    <section class="problem-section" id="problem">
        <div class="container">
            <div class="problem-grid">
                <div>
                    <div class="eyebrow"><?php echo esc_html(get_field('problem_eyebrow') ?: 'The Challenge'); ?></div>
                    <h2><?php the_field('problem_title'); ?></h2>
                    <p><?php the_field('problem_description'); ?></p>

                    <ul class="problem-list">
                        <?php
                        if (have_rows('problem_points')) :
                            while (have_rows('problem_points')) :
                                the_row();
                        ?>
                            <li><?php the_sub_field('point'); ?></li>
                        <?php
                            endwhile;
                        endif;
                        ?>
                    </ul>
                </div>
                <div>
                    <div class="problem-visual">
                        <p><?php esc_html_e('Too many disconnected tools', 'fastsource'); ?></p>
                        <p style="font-size: 48px; margin: 20px 0;">🔧 📊 📱 💾 📧</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SOLUTION SECTION -->
    <section class="solution-section" id="solution">
        <div class="container">
            <div class="solution-grid">
                <div>
                    <div class="solution-visual">
                        <p><?php esc_html_e('One unified platform', 'fastsource'); ?></p>
                        <p style="font-size: 56px; margin: 20px 0;">✨</p>
                    </div>
                </div>
                <div>
                    <div class="eyebrow"><?php echo esc_html(get_field('solution_eyebrow') ?: 'The Solution'); ?></div>
                    <h2><?php the_field('solution_title'); ?></h2>
                    <p><?php the_field('solution_description'); ?></p>

                    <div class="solution-features">
                        <?php
                        if (have_rows('solution_features')) :
                            while (have_rows('solution_features')) :
                                the_row();
                        ?>
                            <div class="feature-item">
                                <div class="feature-icon">✓</div>
                                <div class="feature-content">
                                    <h4><?php the_sub_field('feature_title'); ?></h4>
                                    <p><?php the_sub_field('feature_description'); ?></p>
                                </div>
                            </div>
                        <?php
                            endwhile;
                        endif;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUCTS SECTION -->
    <section class="products-section" id="products">
        <div class="container">
            <div class="eyebrow"><?php echo esc_html(get_field('products_eyebrow') ?: 'Our Products'); ?></div>
            <h2><?php echo esc_html(get_field('products_title') ?: 'Everything you need'); ?></h2>
            <p class="section-subtitle"><?php echo wp_kses_post(get_field('products_subtitle')); ?></p>

            <div class="products-grid">
                <?php
                if (have_rows('products')) :
                    while (have_rows('products')) :
                        the_row();
                ?>
                    <div class="product-card">
                        <div class="product-icon">
                            <?php echo wp_kses_post(get_sub_field('icon')); ?>
                        </div>
                        <h3><?php the_sub_field('name'); ?></h3>
                        <p><?php the_sub_field('description'); ?></p>
                        <a href="<?php the_sub_field('link'); ?>" class="product-cta">
                            <?php esc_html_e('Learn more', 'fastsource'); ?> →
                        </a>
                    </div>
                <?php
                    endwhile;
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US SECTION -->
    <section class="why-section" id="why">
        <div class="container">
            <div class="eyebrow"><?php echo esc_html(get_field('why_eyebrow') ?: 'Why Companies Choose Us'); ?></div>
            <h2><?php echo esc_html(get_field('why_title') ?: 'Built for your success'); ?></h2>

            <div class="benefits-grid">
                <?php
                if (have_rows('benefits')) :
                    while (have_rows('benefits')) :
                        the_row();
                ?>
                    <div class="benefit-card">
                        <div class="benefit-icon"><?php the_sub_field('icon'); ?></div>
                        <h3><?php the_sub_field('title'); ?></h3>
                        <p><?php the_sub_field('description'); ?></p>
                    </div>
                <?php
                    endwhile;
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- CASE STUDIES SECTION -->
    <section class="case-studies-section" id="case-studies">
        <div class="container">
            <div class="eyebrow"><?php echo esc_html(get_field('cases_eyebrow') ?: 'Case Studies'); ?></div>
            <h2><?php echo esc_html(get_field('cases_title') ?: 'Real results from real customers'); ?></h2>

            <div class="case-studies-grid">
                <?php
                if (have_rows('case_studies')) :
                    while (have_rows('case_studies')) :
                        the_row();
                ?>
                    <div class="case-study-card">
                        <div class="case-study-meta">
                            <div class="case-study-avatar">
                                <?php echo esc_html(substr(get_sub_field('author_name'), 0, 1)); ?>
                            </div>
                            <div class="case-study-author">
                                <div class="case-study-author-name"><?php the_sub_field('author_name'); ?></div>
                                <div class="case-study-company"><?php the_sub_field('company'); ?></div>
                            </div>
                        </div>
                        <p class="case-study-quote">"<?php the_sub_field('quote'); ?>"</p>
                        <div class="case-study-metric">
                            <?php
                            if (have_rows('metrics')) :
                                while (have_rows('metrics')) :
                                    the_row();
                            ?>
                                <div class="metric">
                                    <div class="metric-value"><?php the_sub_field('value'); ?></div>
                                    <div class="metric-label"><?php the_sub_field('label'); ?></div>
                                </div>
                            <?php
                                endwhile;
                            endif;
                            ?>
                        </div>
                    </div>
                <?php
                    endwhile;
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- FOOTER CTA SECTION -->
    <section class="footer-cta" id="cta">
        <div class="container">
            <div class="footer-cta-content">
                <h2><?php echo esc_html(get_field('final_cta_title') ?: 'Ready to streamline your workflow?'); ?></h2>
                <p class="footer-cta-subtitle"><?php echo wp_kses_post(get_field('final_cta_subtitle')); ?></p>
                <a href="<?php echo esc_url(get_field('final_cta_link')); ?>" class="cta-button" style="background: white; color: #B11742; display: inline-block; padding: 14px 32px; font-size: 16px; font-weight: 600; border-radius: 8px;">
                    <?php echo esc_html(get_field('final_cta_text') ?: 'Get Started Today'); ?>
                </a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
