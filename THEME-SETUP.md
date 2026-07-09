# Fastsource Theme - Setup Guide

## Theme Installation

The Fastsource theme is located at: `wp-content/themes/fastsource/`

### Steps to Activate:

1. **Go to WordPress Dashboard** → Appearance → Themes
2. **Find "Fastsource"** theme
3. **Click "Activate"**

## Brand Identity

**Theme Colors** (from Fastsource brand guide):
- **Primary Accent**: #B11742 (Light Mode) / #E53566 (Dark Mode)
- **Background**: #FBFBF9 (Light) / #121316 (Dark)
- **Text**: #16181C (Light) / #FBFBF9 (Dark)
- **Muted**: #6B7078 (Light) / #9BA0A8 (Dark)

**Fonts**:
- **Headlines**: Manrope (800 weight)
- **Body Text**: Inter (400-600 weights)

**Logos** are located at:
- `assets/images/main-logo.png` - Brandmark
- `assets/images/logo-text.png` - Logo with text

## Required Plugins

### Advanced Custom Fields Pro (Required)

The landing page uses ACF to manage all content. Install ACF Pro and enable the fields defined in `acf-fields.php`.

1. Install Advanced Custom Fields Pro plugin
2. Import the fields from `acf-fields.php`
3. Go to Tools → ACF Field Group and import

### Recommended Additional Plugins:

- **Yoast SEO** - For SEO optimization
- **WP Rocket** - For caching/performance
- **MonsterInsights** - For analytics

## Creating the Landing Page

1. **Go to Pages** → Add New
2. **Set page title** (e.g., "Welcome to Fastsource")
3. **In the right sidebar**, select template: **"Landing Page"**
4. **Below the content editor**, you'll see ACF fields organized by section:
   - Hero Section
   - Social Proof Section
   - Problem Section
   - Solution Section
   - Products Section
   - Why Choose Us Section
   - Case Studies Section
   - Final CTA Section

5. **Fill in each section** with your content
6. **Publish** the page

## Landing Page Sections Explained

### 1. Hero Section
- Eye-catching headline
- Subtitle/description
- Two CTA buttons (primary and secondary)

### 2. Social Proof
- "Trusted by" section showing company logos
- Upload company logos to the repeater field

### 3. Problem Section
- Statement of the startup problem
- Bulleted list of pain points
- Visual representation (can be emoji or image)

### 4. Solution Section
- Solution headline
- Key features with icons and descriptions
- Visual representation

### 5. Products Section
- Showcase 4 products/features
- Each has: icon, name, description, link
- Cards with hover effects

### 6. Why Choose Us Section
- Key benefits (with emoji icons)
- Title and description for each
- Grid layout

### 7. Case Studies Section
- Customer testimonials/quotes
- Author name and company
- Key metrics (e.g., "50% faster")
- Avatar initials auto-generated

### 8. Final CTA Section
- Main call-to-action
- CTA button link

## Customizing the Theme

### Colors
Edit `style.css` CSS variables at the top:
```css
:root {
  --bg: #FBFBF9;
  --accent: #B11742;
  --text: #16181C;
  /* ... etc */
}
```

### Typography
Edit font sizes and families in `style.css`:
- `h1`, `h2`, `h3` etc. font-size values
- `body` font-family

### Layout
All layout is responsive via CSS Grid and Flexbox in `style.css`

### Adding a Custom Logo

1. Go to **Appearance → Customize → Site Identity**
2. **Upload logo** (recommended size: 40x40px)
3. Logo will appear in header automatically

## Theme Features

✓ **Minimalist Design** - Clean, whitespace-focused layout
✓ **Dark/Light Mode** - Auto-detects user preference, togglegable
✓ **Fully Responsive** - Mobile, tablet, desktop
✓ **Brand-Aligned** - All colors and fonts match Fastsource identity
✓ **Smooth Animations** - Fade-in effects on scroll
✓ **Performance Optimized** - Fast load times
✓ **SEO Ready** - Proper HTML structure

## File Structure

```
fastsource/
├── style.css                    # Main stylesheet
├── functions.php               # Theme setup & enqueue
├── header.php                  # Header template
├── footer.php                  # Footer template
├── index.php                   # Main index template
├── page.php                    # Page template
├── single.php                  # Single post template
├── acf-fields.php             # ACF field definitions
├── js/
│   └── main.js                # Main JavaScript
├── template-parts/
│   ├── content.php            # Post content template
│   └── content-none.php       # No content template
├── templates/
│   └── landing.php            # Landing page template
└── assets/
    └── images/
        ├── main-logo.png      # Brandmark
        └── logo-text.png      # Logo with text
```

## Troubleshooting

### Fields Not Showing on Landing Page
- Ensure ACF Pro is installed and activated
- Make sure the page template is set to "Landing Page"
- Clear browser cache

### Logo Not Displaying
- Check the logo size (40x40px recommended)
- Ensure image format is PNG or JPG
- Verify the image is uploaded through WordPress admin

### Styling Issues
- Clear WordPress cache
- Disable any minification plugins temporarily
- Check browser console for CSS errors

## Support & Resources

- **Brand Guide**: `/Desktop/Fastsource identity/brandGuide.html`
- **Fonts**: Google Fonts (Manrope, Inter)
- **WordPress Docs**: https://developer.wordpress.org/
- **ACF Docs**: https://www.advancedcustomfields.com/resources/

## Next Steps

1. Install Advanced Custom Fields Pro
2. Create a new page and select "Landing Page" template
3. Fill in all sections with your content
4. Set this page as the homepage (Settings → Reading → Static Page)
5. Publish and preview!
