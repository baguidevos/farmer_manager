# FarmManager Landing Page - Specification

## 1. Concept & Vision

FarmManager est une plateforme SaaS de gestion d'élevage moderne qui simplifie la vie des agriculteurs. Le landing page doit transmettre **la confiance, la nature et l'innovation** - évoquant les vastes prairies, le bétail en bonne santé et l'efficacité technologique. L'expérience doit être premium, mémorable et orientée conversion.

## 2. Design Language

### Aesthetic Direction
Style **"Modern Agricultural Tech"** : fusion entre la chaleur de la terre et la précision technologique. Inspiré des grandes marques AgriTech (John Deere, CNH) mais avec une touche plus accessible et moderne.

### Color Palette
| Role | Color | Hex |
|------|-------|-----|
| Primary | Forest Green | `#2E7D32` |
| Secondary | Warm Earth | `#8D6E63` |
| Accent | Golden Harvest | `#F9A825` |
| Background Light | Cream | `#FAFAF5` |
| Background Dark | Deep Forest | `#1B3D1B` |
| Text Primary | Charcoal | `#2D2D2D` |
| Text Secondary | Warm Gray | `#6B6B6B` |
| Success | Leaf Green | `#4CAF50` |
| Warning | Amber | `#FFC107` |

### Typography
- **Headlines**: Inter Bold, 48-72px, tracking -0.02em
- **Subheadlines**: Inter SemiBold, 24-32px
- **Body**: Inter Regular, 16-18px, line-height 1.6
- **Labels/CTAs**: Inter Medium, 14-16px, uppercase for buttons

### Spatial System
- Section padding: 120px vertical desktop, 80px mobile
- Container max-width: 1200px
- Grid: 12 columns, 24px gutter
- Card border-radius: 16px
- Button border-radius: 8px

### Motion Philosophy
- Scroll animations: fade-up, 600ms ease-out, staggered 100ms
- Hover states: scale 1.02, shadow elevation, 200ms
- CTAs: subtle pulse animation on primary buttons
- Numbers: count-up animation on scroll into view

### Visual Assets
- Hero: Cinematic farm landscape video with overlay
- Icons: Custom SVG set with consistent 2px stroke
- Imagery: High-quality farm photography (cows, goats, chickens, feed)
- Decorative: Organic shapes, leaf patterns as subtle backgrounds

## 3. Layout & Structure

### Page Flow
1. **Hero** - Full viewport, video background, headline + CTA
2. **Social Proof Bar** - Logos partenaires + stats clés
3. **Pain Points** - Problèmes actuels des éleveurs
4. **Features** - 4 modules principaux avec icônes
5. **How It Works** - 3 étapes simples
6. **Pricing** - 3 plans avec comparaison
7. **Testimonials** - Témoignages authenticques
8. **FAQ** - Questions fréquentes
9. **Final CTA** - Dernière conversion
10. **Footer** - Links, legal, contact

### Responsive Strategy
- Desktop: Full layout with side-by-side content
- Tablet (768px): Stacked sections, reduced spacing
- Mobile (480px): Single column, hamburger nav, touch-optimized CTAs

## 4. Features & Interactions

### Navigation
- Sticky header on scroll with backdrop blur
- Smooth scroll to sections
- Mobile: hamburger menu with slide-in drawer

### Hero Section
- Autoplay muted video background
- Animated headline with typewriter effect on key words
- Primary CTA: "Essai Gratuit 14j" → scrolls to pricing
- Secondary CTA: "Voir la démo" → opens modal

### Pricing Section
- Toggle mensual/annuel (20% discount)
- Highlighted "Populaire" badge on Pro plan
- Hover: card elevation + border glow
- CTA buttons: trial signup

### Form Interactions
- Input focus: border color change, label float animation
- Validation: inline error messages
- Submit: loading spinner, success state

## 5. Component Inventory

### Button Primary
- Default: `#2E7D32` bg, white text, shadow-md
- Hover: `#1B5E20` bg, scale 1.02, shadow-lg
- Active: scale 0.98
- Disabled: 50% opacity

### Button Secondary
- Default: transparent, `#2E7D32` border + text
- Hover: `#2E7D32` bg, white text

### Feature Card
- White bg, 16px radius, subtle shadow
- Icon top (48px), title, description
- Hover: translate-y -4px, shadow elevation

### Pricing Card
- Default: white bg, gray border
- Featured: `#2E7D32` border, "Populaire" badge
- Hover: shadow-lg, scale 1.02

### Testimonial Card
- Avatar (64px), quote, name, role, farm type
- 5-star rating display
- Subtle quote icon decoration

## 6. Technical Approach

### Stack
- Pure HTML5, CSS3, vanilla JavaScript
- Google Fonts (Inter)
- No external JS frameworks
- CSS Custom Properties for theming
- Intersection Observer for scroll animations

### Performance
- Lazy loading images
- Preconnect to Google Fonts
- Minified inline critical CSS
- Video: WebM with MP4 fallback concept

### Accessibility
- WCAG 2.1 AA compliance
- Focus visible states
- Semantic HTML structure
- Alt text for all images
- Keyboard navigation support
