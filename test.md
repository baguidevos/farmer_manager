---
name: landing-page-creator
description: Create stunning, high-converting company landing pages with modern design and premium interactions. Use when users ask to create a landing page, build a company website, design a startup page, create a SaaS landing, develop a portfolio site, or request any type of business landing page. Modern CSS and vanilla JS are assumed by default unless Three.js or specific tech is requested. ALWAYS deliver bug-free, production-ready code with mandatory code review before delivery.
---

# Landing Page Creator

This skill enables the creation of stunning, high-converting company landing pages with modern design, premium animations, and impeccable user experience — always delivered as a single HTML file with zero bugs.

## Operating Principles

1. **Conversion-First Design**: Every element serves a purpose — capture leads, drive signups, or showcase value.
2. **Visual Impact**: Reject generic templates. Bold typography, striking color schemes, and intentional design.
3. **Zero Bugs Policy**: Mandatory code review before any delivery.
4. **Single HTML Output**: All pages delivered as standalone HTML files with inline CSS/JS.
5. **Mobile-First Responsive**: Design for mobile, enhance for desktop.

## Workflow

### Step 1: Brand & Business Analysis

Create a detailed specification that includes:
- **Industry & Market**: Tech, fashion, food, SaaS, agency, healthcare, finance, etc.
- **Target Audience**: B2B, B2C, demographics, pain points
- **Value Proposition**: Core message, USP (Unique Selling Proposition)
- **Conversion Goal**: Sign-up, contact form, purchase, demo request
- **Brand Personality**: Minimalist, bold, playful, corporate, luxury, startup-friendly

### Step 2: Design System Setup

Define the visual foundation:
```css
:root {
  /* Core palette — never default, always intentional */
  --bg: #0a0a0f;
  --bg-elevated: #12121a;
  --fg: #f0f0f5;
  --muted: #6b6b80;
  --accent: #00ff88;
  --accent-dim: #00cc6a;
  --card: #1a1a24;
  --border: #2a2a3a;
  
  /* Typography scale */
  --font-display: 'Clash Display', system-ui, sans-serif;
  --font-body: 'Inter', system-ui, sans-serif;
  --text-xs: 0.75rem;
  --text-sm: 0.875rem;
  --text-base: 1rem;
  --text-lg: 1.125rem;
  --text-xl: 1.25rem;
  --text-2xl: 1.5rem;
  --text-4xl: 2.5rem;
  --text-6xl: 4rem;
  --text-hero: clamp(3rem, 10vw, 8rem);
  
  /* Spacing rhythm */
  --space-xs: 0.25rem;
  --space-sm: 0.5rem;
  --space-md: 1rem;
  --space-lg: 2rem;
  --space-xl: 4rem;
  --space-2xl: 8rem;
  
  /* Animation */
  --ease-out-expo: cubic-bezier(0.16, 1, 0.3, 1);
  --ease-in-out: cubic-bezier(0.65, 0, 0.35, 1);
  --duration-fast: 150ms;
  --duration-normal: 300ms;
  --duration-slow: 500ms;
}
```

### Step 3: Hero Section — The Hook

Implement a compelling hero that captures attention in under 3 seconds:
```html
<section class="hero">
  <div class="hero-content">
    <!-- Badge: urgency, social proof, or new feature -->
    <div class="hero-badge">Trusted by 10,000+ companies</div>
    
    <!-- Headline: clear value proposition -->
    <h1 class="hero-title">
      Build faster.<br>
      <span class="accent">Ship smarter.</span>
    </h1>
    
    <!-- Subheadline: expand on the promise -->
    <p class="hero-subtitle">
      The all-in-one platform that helps teams collaborate, 
      automate, and scale their operations.
    </p>
    
    <!-- CTA: single, clear action -->
    <div class="hero-cta">
      <a href="#signup" class="btn btn-primary">Start Free Trial</a>
      <a href="#demo" class="btn btn-ghost">Watch Demo</a>
    </div>
  </div>
  
  <!-- Visual anchor: product shot, illustration, or video -->
  <div class="hero-visual">
    <!-- Product mockup, dashboard preview, or abstract visual -->
  </div>
</section>
```

### Step 4: Content Sections

Structure for conversion and clarity:

| Section | Purpose | Must-Have |
|---------|---------|-----------|
| **Features** | Show capabilities | Icons + benefit-focused copy |
| **Social Proof** | Build trust | Logos, testimonials, metrics |
| **How It Works** | Reduce friction | 3-4 step process visualization |
| **Pricing** | Enable decision | Clear tiers, feature comparison |
| **FAQ** | Overcome objections | Accordion with real questions |
| **CTA** | Drive action | Final conversion opportunity |

### Step 5: Premium Interactions

Add meaningful micro-interactions:
```javascript
// Scroll-triggered reveals
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const revealOnScroll = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('is-visible');
    }
  });
}, observerOptions);

// Apply to all animatable elements
document.querySelectorAll('.reveal').forEach(el => {
  revealOnScroll.observe(el);
});
```

```css
/* Staggered entrance animations */
.reveal {
  opacity: 0;
  transform: translateY(30px);
  transition: opacity var(--duration-slow) var(--ease-out-expo),
              transform var(--duration-slow) var(--ease-out-expo);
}

.reveal.is-visible {
  opacity: 1;
  transform: translateY(0);
}

.reveal:nth-child(1) { transition-delay: 0ms; }
.reveal:nth-child(2) { transition-delay: 100ms; }
.reveal:nth-child(3) { transition-delay: 200ms; }
.reveal:nth-child(4) { transition-delay: 300ms; }

/* Hover states with intent */
.btn-primary {
  position: relative;
  overflow: hidden;
  transition: transform var(--duration-fast) var(--ease-out-expo),
              box-shadow var(--duration-fast) var(--ease-out-expo);
}

.btn-primary::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,0.2) 50%, transparent 60%);
  transform: translateX(-100%);
  transition: transform var(--duration-normal) var(--ease-out-expo);
}

.btn-primary:hover::before {
  transform: translateX(100%);
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 40px -10px var(--accent);
}
```

### Step 6: Performance Optimization

Ensure lightning-fast load times:
- **Critical CSS inline**: Above-the-fold styles in `<head>`
- **Lazy loading**: Images below fold with `loading="lazy"`
- **Font loading**: `font-display: swap` with preconnect hints
- **Minimal JS**: No heavy frameworks, vanilla JS only
- **Image optimization**: WebP format, responsive `srcset`
- **No layout shifts**: Reserve space for images with aspect-ratio

### Step 7: Mandatory Code Review

Before delivery, perform systematic review:

1. **HTML Validation**: Proper nesting, semantic tags, no orphan elements
2. **CSS Audit**: No unused styles, consistent naming, responsive coverage
3. **JS Error Check**: No undefined references, proper event handling
4. **Accessibility**: ARIA labels, keyboard navigation, focus states
5. **Responsive Test**: Check 375px, 768px, 1024px, 1440px breakpoints
6. **Performance Audit**: Lighthouse score >90
7. **Console Check**: Zero errors or warnings

### Step 8: Quality Assurance

Final checks before delivery:
- All CTAs are functional and trackable
- Forms have proper validation and feedback
- Navigation works on all screen sizes
- No broken links or missing images
- Print stylesheet for key pages
- Dark/light mode if applicable

## Landing Page Templates

### Template 1: SaaS / Tech Startup
```
Hero → Features Grid → Social Proof (logos + metrics) → 
How It Works → Pricing → Testimonials → FAQ → CTA
```
**Best for**: Software products, apps, developer tools, B2B platforms

### Template 2: Agency / Creative Studio
```
Hero (bold visual) → Selected Work → Services → 
Process → Team → Client Logos → Contact Form
```
**Best for**: Design agencies, consulting firms, freelancers

### Template 3: Product / E-commerce
```
Hero (product focus) → Features → Gallery → 
Specifications → Reviews → Pricing/Buy → Guarantee
```
**Best for**: Physical products, gadgets, consumer goods

### Template 4: Corporate / Enterprise
```
Hero (trust focus) → Value Props → Solutions → 
Case Studies → Statistics → Leadership → Contact
```
**Best for**: B2B services, financial, healthcare, legal

### Template 5: Mobile App
```
Hero (phone mockup) → Features → App Screenshots → 
User Reviews → Download CTA → Footer
```
**Best for**: iOS/Android apps, digital products

### Template 6: Event / Webinar
```
Hero (date + CTA) → Speakers → Schedule → 
What You'll Learn → Testimonials → Register Form
```
**Best for**: Conferences, workshops, online events

## Visual Quality Checklist

Ensure these elements for premium feel:

- [ ] **Non-generic typography**: Distinctive headline font, readable body font
- [ ] **Intentional color palette**: Not random, serves the brand story
- [ ] **Visual hierarchy**: Clear size/weight contrast between elements
- [ ] **Breathing room**: Generous whitespace, no cramping
- [ ] **Background depth**: Gradients, patterns, or subtle texture (never flat)
- [ ] **Consistent iconography**: Single style, matching weight
- [ ] **Micro-interactions**: Hover, focus, and click states
- [ ] **Motion design**: Scroll reveals, entrance animations
- [ ] **Image quality**: High-res, properly cropped, consistent style
- [ ] **Social proof elements**: Logos, testimonials, metrics
- [ ] **Trust signals**: Security badges, guarantees, certifications
- [ ] **Clear CTAs**: Action-oriented copy, contrasting color

## Anti-Patterns to Avoid

| Avoid | Instead |
|-------|---------|
| Generic "Welcome to our website" | Value-driven headline |
| Stock photos of handshakes | Custom illustrations or authentic images |
| Walls of text | Scannable bullets and short paragraphs |
| Confusing navigation | 4-6 max menu items, logical grouping |
| Autoplay videos with sound | Click-to-play or muted autoplay |
| Dark patterns | Clear, honest communication |
| Generic AI landing page look | Distinctive, brand-specific design |

## Code Quality Rules

1. **Semantic HTML**: Use `<header>`, `<main>`, `<section>`, `<article>`, `<footer>`
2. **BEM naming**: `.block__element--modifier` for predictable styling
3. **CSS variables**: Centralize design tokens
4. **Progressive enhancement**: Works without JS, enhanced with JS
5. **Accessibility first**: Skip links, focus trap, proper headings
6. **Mobile-first media queries**: Start small, add breakpoints up

## Output Format

All pages delivered as:
- Single `landing.html` file
- Inline CSS in `<style>` tag (or `<link>` if critical CSS extracted)
- Inline JavaScript in `<script>` tag
- CDN fonts (Google Fonts or self-hosted)
- No build step required — open and run

## Delivery Checklist

| Check | Description |
|-------|-------------|
| Responsive | Tested at 4+ breakpoints |
| Accessible | Keyboard nav, screen reader friendly |
| Performance | Lighthouse Performance >90 |
| SEO Ready | Meta tags, Open Graph, structured data |
| Forms | Validation, submission handling |
| Analytics Ready | Data attributes for tracking |
| Browser Tested | Chrome, Firefox, Safari, Edge |

## File Delivery

When landing page is complete:
1. Save as `landing.html` or requested filename
2. Provide summary of implemented features
3. Include any customization notes
4. List of easy-to-modify elements (colors, copy, images)

---

## Quick Start Prompts

Use these to jumpstart creation:

- **"Create a landing page for a SaaS startup that helps teams manage projects"**
- **"Build a luxury fashion brand landing page with dark mode aesthetic"**
- **"Design a landing page for a new fintech app targeting Gen Z"**
- **"Create a corporate landing page for a law firm"**
- **"Build a product landing page for a new smartwatch"**