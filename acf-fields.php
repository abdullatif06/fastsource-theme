<?php
/**
 * ACF Fields Configuration for Landing Page
 *
 * Add this to your theme's functions.php or use ACF's field export feature
 * This defines all the fields needed for the landing page template
 */

if (function_exists('acf_add_local_field_group')) {
    acf_add_local_field_group(array(
        'key' => 'group_fastsource_landing',
        'title' => 'Landing Page Content',
        'fields' => array(
            // HERO SECTION
            array(
                'key' => 'field_hero_section',
                'label' => 'Hero Section',
                'name' => 'hero_section',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_hero_eyebrow',
                'label' => 'Hero Eyebrow',
                'name' => 'hero_eyebrow',
                'type' => 'text',
                'default_value' => 'Welcome to Fastsource',
            ),
            array(
                'key' => 'field_hero_title',
                'label' => 'Hero Title',
                'name' => 'hero_title',
                'type' => 'textarea',
                'default_value' => 'The all-in-one platform for your startup',
            ),
            array(
                'key' => 'field_hero_subtitle',
                'label' => 'Hero Subtitle',
                'name' => 'hero_subtitle',
                'type' => 'textarea',
                'default_value' => 'Consolidate all your tools into one powerful platform. Save time, reduce costs, and scale faster.',
            ),
            array(
                'key' => 'field_hero_cta_primary',
                'label' => 'Primary CTA Button Text',
                'name' => 'hero_cta_primary',
                'type' => 'text',
                'default_value' => 'Get Started',
            ),
            array(
                'key' => 'field_hero_cta_secondary',
                'label' => 'Secondary CTA Button Text',
                'name' => 'hero_cta_secondary',
                'type' => 'text',
                'default_value' => 'View Demo',
            ),

            // SOCIAL PROOF SECTION
            array(
                'key' => 'field_social_proof_section',
                'label' => 'Social Proof Section',
                'name' => 'social_proof_section',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_show_social_proof',
                'label' => 'Show Social Proof Section',
                'name' => 'show_social_proof',
                'type' => 'true_false',
                'default_value' => 1,
            ),
            array(
                'key' => 'field_social_proof_title',
                'label' => 'Social Proof Title',
                'name' => 'social_proof_title',
                'type' => 'text',
                'default_value' => 'Trusted by leading companies',
            ),
            array(
                'key' => 'field_companies',
                'label' => 'Companies',
                'name' => 'companies',
                'type' => 'repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_company_logo',
                        'label' => 'Logo',
                        'name' => 'logo',
                        'type' => 'image',
                        'return_format' => 'array',
                    ),
                ),
            ),

            // PROBLEM SECTION
            array(
                'key' => 'field_problem_section',
                'label' => 'Problem Section',
                'name' => 'problem_section',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_problem_eyebrow',
                'label' => 'Problem Eyebrow',
                'name' => 'problem_eyebrow',
                'type' => 'text',
                'default_value' => 'The Challenge',
            ),
            array(
                'key' => 'field_problem_title',
                'label' => 'Problem Title',
                'name' => 'problem_title',
                'type' => 'text',
                'default_value' => 'Too many tools, too many problems',
            ),
            array(
                'key' => 'field_problem_description',
                'label' => 'Problem Description',
                'name' => 'problem_description',
                'type' => 'textarea',
            ),
            array(
                'key' => 'field_problem_points',
                'label' => 'Problem Points',
                'name' => 'problem_points',
                'type' => 'repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_problem_point',
                        'label' => 'Point',
                        'name' => 'point',
                        'type' => 'text',
                    ),
                ),
            ),

            // SOLUTION SECTION
            array(
                'key' => 'field_solution_section',
                'label' => 'Solution Section',
                'name' => 'solution_section',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_solution_eyebrow',
                'label' => 'Solution Eyebrow',
                'name' => 'solution_eyebrow',
                'type' => 'text',
                'default_value' => 'The Solution',
            ),
            array(
                'key' => 'field_solution_title',
                'label' => 'Solution Title',
                'name' => 'solution_title',
                'type' => 'text',
                'default_value' => 'One platform. All your needs.',
            ),
            array(
                'key' => 'field_solution_description',
                'label' => 'Solution Description',
                'name' => 'solution_description',
                'type' => 'textarea',
            ),
            array(
                'key' => 'field_solution_features',
                'label' => 'Features',
                'name' => 'solution_features',
                'type' => 'repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_feature_title',
                        'label' => 'Feature Title',
                        'name' => 'feature_title',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_feature_description',
                        'label' => 'Feature Description',
                        'name' => 'feature_description',
                        'type' => 'textarea',
                    ),
                ),
            ),

            // PRODUCTS SECTION
            array(
                'key' => 'field_products_section',
                'label' => 'Products Section',
                'name' => 'products_section',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_products_eyebrow',
                'label' => 'Products Eyebrow',
                'name' => 'products_eyebrow',
                'type' => 'text',
                'default_value' => 'Our Products',
            ),
            array(
                'key' => 'field_products_title',
                'label' => 'Products Title',
                'name' => 'products_title',
                'type' => 'text',
                'default_value' => 'Everything you need',
            ),
            array(
                'key' => 'field_products_subtitle',
                'label' => 'Products Subtitle',
                'name' => 'products_subtitle',
                'type' => 'textarea',
            ),
            array(
                'key' => 'field_products',
                'label' => 'Products',
                'name' => 'products',
                'type' => 'repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_product_icon',
                        'label' => 'Icon (emoji or symbol)',
                        'name' => 'icon',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_product_name',
                        'label' => 'Product Name',
                        'name' => 'name',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_product_description',
                        'label' => 'Product Description',
                        'name' => 'description',
                        'type' => 'textarea',
                    ),
                    array(
                        'key' => 'field_product_link',
                        'label' => 'Product Link',
                        'name' => 'link',
                        'type' => 'url',
                    ),
                ),
            ),

            // WHY SECTION
            array(
                'key' => 'field_why_section',
                'label' => 'Why Choose Us Section',
                'name' => 'why_section',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_why_eyebrow',
                'label' => 'Why Eyebrow',
                'name' => 'why_eyebrow',
                'type' => 'text',
                'default_value' => 'Why Companies Choose Us',
            ),
            array(
                'key' => 'field_why_title',
                'label' => 'Why Title',
                'name' => 'why_title',
                'type' => 'text',
                'default_value' => 'Built for your success',
            ),
            array(
                'key' => 'field_benefits',
                'label' => 'Benefits',
                'name' => 'benefits',
                'type' => 'repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_benefit_icon',
                        'label' => 'Icon (emoji)',
                        'name' => 'icon',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_benefit_title',
                        'label' => 'Benefit Title',
                        'name' => 'title',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_benefit_description',
                        'label' => 'Benefit Description',
                        'name' => 'description',
                        'type' => 'textarea',
                    ),
                ),
            ),

            // CASE STUDIES SECTION
            array(
                'key' => 'field_cases_section',
                'label' => 'Case Studies Section',
                'name' => 'cases_section',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_cases_eyebrow',
                'label' => 'Case Studies Eyebrow',
                'name' => 'cases_eyebrow',
                'type' => 'text',
                'default_value' => 'Case Studies',
            ),
            array(
                'key' => 'field_cases_title',
                'label' => 'Case Studies Title',
                'name' => 'cases_title',
                'type' => 'text',
                'default_value' => 'Real results from real customers',
            ),
            array(
                'key' => 'field_case_studies',
                'label' => 'Case Studies',
                'name' => 'case_studies',
                'type' => 'repeater',
                'sub_fields' => array(
                    array(
                        'key' => 'field_author_name',
                        'label' => 'Author Name',
                        'name' => 'author_name',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_company_name',
                        'label' => 'Company',
                        'name' => 'company',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_quote',
                        'label' => 'Quote',
                        'name' => 'quote',
                        'type' => 'textarea',
                    ),
                    array(
                        'key' => 'field_metrics',
                        'label' => 'Metrics',
                        'name' => 'metrics',
                        'type' => 'repeater',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_metric_value',
                                'label' => 'Value',
                                'name' => 'value',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_metric_label',
                                'label' => 'Label',
                                'name' => 'label',
                                'type' => 'text',
                            ),
                        ),
                    ),
                ),
            ),

            // FINAL CTA SECTION
            array(
                'key' => 'field_cta_section',
                'label' => 'Final CTA Section',
                'name' => 'cta_section',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_final_cta_title',
                'label' => 'CTA Title',
                'name' => 'final_cta_title',
                'type' => 'text',
                'default_value' => 'Ready to streamline your workflow?',
            ),
            array(
                'key' => 'field_final_cta_subtitle',
                'label' => 'CTA Subtitle',
                'name' => 'final_cta_subtitle',
                'type' => 'textarea',
                'default_value' => 'Join hundreds of startups that trust Fastsource.',
            ),
            array(
                'key' => 'field_final_cta_text',
                'label' => 'CTA Button Text',
                'name' => 'final_cta_text',
                'type' => 'text',
                'default_value' => 'Get Started Today',
            ),
            array(
                'key' => 'field_final_cta_link',
                'label' => 'CTA Button Link',
                'name' => 'final_cta_link',
                'type' => 'url',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'templates/landing.php',
                ),
            ),
        ),
    ));
}
