<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmManager - Gérez votre élevage intelligemment | Logiciel SaaS Agriculture</title>
    <meta name="description" content="FarmManager : Le logiciel de gestion d'élevage nouvelle génération. Multi-espèces, formulation alimentaire, traçabilité complète. Essayez gratuitement 14 jours.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-primary: #2E7D32;
            --color-primary-dark: #1B5E20;
            --color-secondary: #8D6E63;
            --color-accent: #F9A825;
            --color-bg-light: #FAFAF5;
            --color-bg-dark: #1B3D1B;
            --color-text: #2D2D2D;
            --color-text-secondary: #6B6B6B;
            --color-success: #4CAF50;
            --color-warning: #FFC107;
            --color-white: #FFFFFF;
            --color-gray-100: #F5F5F5;
            --color-gray-200: #E0E0E0;
            --color-gray-300: #BDBDBD;

            --font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.1);
            --shadow-lg: 0 8px 30px rgba(0,0,0,0.12);
            --shadow-xl: 0 20px 50px rgba(0,0,0,0.15);

            --radius-sm: 8px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --radius-full: 9999px;

            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-family);
            font-size: 16px;
            line-height: 1.6;
            color: var(--color-text);
            background: var(--color-bg-light);
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 16px 0;
            background: rgba(250, 250, 245, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            transition: var(--transition);
        }

        .header.scrolled {
            padding: 12px 0;
            box-shadow: var(--shadow-md);
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        /* .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--color-primary);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
        } */

        .logo-icon svg {
            width: 24px;
            height: 24px;
            fill: white;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            color: var(--color-primary);
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .nav-link {
            color: var(--color-text);
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            transition: var(--transition);
        }

        .nav-link:hover {
            color: var(--color-primary);
        }

        .nav-buttons {
            display: flex;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: var(--radius-sm);
            font-family: var(--font-family);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: var(--transition);
        }

        .btn-primary {
            background: var(--color-primary);
            color: white;
            box-shadow: var(--shadow-md);
        }

        .btn-primary:hover {
            background: var(--color-primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-secondary {
            background: transparent;
            color: var(--color-primary);
            border: 2px solid var(--color-primary);
        }

        .btn-secondary:hover {
            background: var(--color-primary);
            color: white;
        }

        .btn-accent {
            background: var(--color-accent);
            color: var(--color-text);
        }

        .btn-accent:hover {
            background: #E69500;
            transform: translateY(-2px);
        }

        .btn-lg {
            padding: 16px 32px;
            font-size: 16px;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 13px;
        }

        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
        }

        .mobile-toggle span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--color-text);
            margin: 6px 0;
            transition: var(--transition);
        }

        /* Hero Section */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 120px 0 80px;
            overflow: hidden;
        }

        .hero-video-container {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 0;
        }

        .hero-video-container video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(27, 61, 27, 0.85) 0%, rgba(46, 125, 50, 0.7) 100%);
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 700px;
            color: white;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(255,255,255,0.15);
            border-radius: var(--radius-full);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 24px;
            backdrop-filter: blur(10px);
        }

        .hero-badge-dot {
            width: 8px;
            height: 8px;
            background: var(--color-accent);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .hero h1 {
            font-size: clamp(36px, 6vw, 64px);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
            letter-spacing: -0.02em;
        }

        .hero h1 span {
            color: var(--color-accent);
        }

        .hero-description {
            font-size: 18px;
            line-height: 1.7;
            opacity: 0.9;
            margin-bottom: 40px;
            max-width: 560px;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .hero-stats {
            display: flex;
            gap: 48px;
            margin-top: 64px;
            padding-top: 48px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .hero-stat {
            text-align: left;
        }

        .hero-stat-number {
            font-size: 40px;
            font-weight: 800;
            color: var(--color-accent);
            line-height: 1;
        }

        .hero-stat-label {
            font-size: 14px;
            opacity: 0.8;
            margin-top: 4px;
        }

        .hero-image {
            position: absolute;
            right: -50px;
            bottom: 0;
            width: 55%;
            height: 80%;
            z-index: 1;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: var(--radius-lg) 0 0 0;
            mask-image: linear-gradient(to left, rgba(0,0,0,0.4) 0%, transparent 60%);
        }

        /* Social Proof Bar */
        .social-proof {
            background: white;
            padding: 48px 0;
            border-bottom: 1px solid var(--color-gray-200);
        }

        .social-proof-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 48px;
            flex-wrap: wrap;
        }

        .social-proof-stats {
            display: flex;
            gap: 64px;
        }

        .proof-stat {
            text-align: center;
        }

        .proof-stat-number {
            font-size: 32px;
            font-weight: 700;
            color: var(--color-primary);
        }

        .proof-stat-label {
            font-size: 13px;
            color: var(--color-text-secondary);
            margin-top: 4px;
        }

        .social-proof-logos {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .social-proof-logos span {
            font-size: 14px;
            color: var(--color-text-secondary);
            font-weight: 500;
        }

        .logo-item {
            font-size: 18px;
            font-weight: 700;
            color: var(--color-gray-300);
            opacity: 0.6;
        }

        /* Pain Points Section */
        .pain-points {
            padding: 120px 0;
            background: var(--color-bg-light);
        }

        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 64px;
        }

        .section-label {
            display: inline-block;
            padding: 6px 16px;
            background: rgba(46, 125, 50, 0.1);
            color: var(--color-primary);
            border-radius: var(--radius-full);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 700;
            color: var(--color-text);
            margin-bottom: 20px;
            letter-spacing: -0.02em;
        }

        .section-description {
            font-size: 18px;
            color: var(--color-text-secondary);
            line-height: 1.7;
        }

        .pain-points-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .pain-card {
            background: white;
            padding: 32px;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--color-gray-200);
            transition: var(--transition);
        }

        .pain-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: var(--color-primary);
        }

        .pain-icon {
            width: 64px;
            height: 64px;
            background: rgba(244, 67, 54, 0.1);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .pain-icon svg {
            width: 32px;
            height: 32px;
            stroke: #E53935;
        }

        .pain-card h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .pain-card p {
            color: var(--color-text-secondary);
            font-size: 15px;
            line-height: 1.6;
        }

        /* Features Section */
        .features {
            padding: 120px 0;
            background: white;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 48px;
            margin-top: 64px;
        }

        .feature-card {
            display: flex;
            gap: 24px;
            padding: 32px;
            background: var(--color-bg-light);
            border-radius: var(--radius-md);
            transition: var(--transition);
        }

        .feature-card:hover {
            background: white;
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }

        .feature-icon {
            width: 72px;
            height: 72px;
            min-width: 72px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-md);
        }

        .feature-icon svg {
            width: 36px;
            height: 36px;
            stroke: white;
            stroke-width: 2;
        }

        .feature-content h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .feature-content p {
            color: var(--color-text-secondary);
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 16px;
        }

        .feature-list {
            list-style: none;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--color-text);
            margin-bottom: 8px;
        }

        .feature-list li svg {
            width: 16px;
            height: 16px;
            stroke: var(--color-success);
            stroke-width: 3;
        }

        /* How It Works */
        .how-it-works {
            padding: 120px 0;
            background: var(--color-bg-dark);
            color: white;
        }

        .how-it-works .section-label {
            background: rgba(255,255,255,0.15);
            color: white;
        }

        .how-it-works .section-title {
            color: white;
        }

        .how-it-works .section-description {
            color: rgba(255,255,255,0.7);
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 48px;
            margin-top: 64px;
            position: relative;
        }

        .steps::before {
            content: '';
            position: absolute;
            top: 60px;
            left: 20%;
            right: 20%;
            height: 2px;
            background: linear-gradient(90deg, var(--color-accent), var(--color-primary));
            z-index: 0;
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .step-number {
            width: 80px;
            height: 80px;
            background: var(--color-accent);
            color: var(--color-text);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 800;
            margin: 0 auto 24px;
            box-shadow: var(--shadow-lg);
        }

        .step h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .step p {
            color: rgba(255,255,255,0.7);
            font-size: 15px;
            line-height: 1.6;
        }

        /* Pricing Section */
        .pricing {
            padding: 120px 0;
            background: var(--color-bg-light);
        }

        .pricing-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 48px;
        }

        .pricing-toggle span {
            font-size: 15px;
            font-weight: 500;
            color: var(--color-text-secondary);
        }

        .pricing-toggle span.active {
            color: var(--color-text);
        }

        .toggle-switch {
            width: 56px;
            height: 28px;
            background: var(--color-gray-200);
            border-radius: 14px;
            position: relative;
            cursor: pointer;
            transition: var(--transition);
        }

        .toggle-switch.active {
            background: var(--color-primary);
        }

        .toggle-switch::after {
            content: '';
            position: absolute;
            width: 22px;
            height: 22px;
            background: white;
            border-radius: 50%;
            top: 3px;
            left: 3px;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .toggle-switch.active::after {
            left: 31px;
        }

        .pricing-badge {
            display: inline-block;
            padding: 4px 12px;
            background: var(--color-accent);
            color: var(--color-text);
            border-radius: var(--radius-full);
            font-size: 12px;
            font-weight: 600;
            margin-left: 8px;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .pricing-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 40px;
            border: 2px solid var(--color-gray-200);
            position: relative;
            transition: var(--transition);
        }

        .pricing-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }

        .pricing-card.featured {
            border-color: var(--color-primary);
            transform: scale(1.05);
        }

        .pricing-card.featured:hover {
            transform: scale(1.05) translateY(-8px);
        }

        .pricing-badge-card {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            padding: 6px 20px;
            background: var(--color-primary);
            color: white;
            border-radius: var(--radius-full);
            font-size: 12px;
            font-weight: 600;
        }

        .pricing-header {
            text-align: center;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--color-gray-200);
            margin-bottom: 24px;
        }

        .pricing-name {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .pricing-description {
            font-size: 14px;
            color: var(--color-text-secondary);
            margin-bottom: 16px;
        }

        .pricing-price {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 4px;
        }

        .pricing-currency {
            font-size: 24px;
            font-weight: 600;
            color: var(--color-text);
        }

        .pricing-amount {
            font-size: 56px;
            font-weight: 800;
            color: var(--color-text);
            line-height: 1;
        }

        .pricing-period {
            font-size: 16px;
            color: var(--color-text-secondary);
        }

        .pricing-features {
            list-style: none;
            margin-bottom: 32px;
        }

        .pricing-features li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            font-size: 14px;
            color: var(--color-text);
        }

        .pricing-features li.disabled {
            color: var(--color-gray-300);
            text-decoration: line-through;
        }

        .pricing-features li svg {
            width: 20px;
            height: 20px;
            min-width: 20px;
        }

        .pricing-features li svg.check {
            stroke: var(--color-success);
        }

        .pricing-features li svg.x {
            stroke: var(--color-gray-300);
        }

        .pricing-card .btn {
            width: 100%;
        }

        /* Testimonials */
        .testimonials {
            padding: 120px 0;
            background: white;
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-top: 64px;
        }

        .testimonial-card {
            background: var(--color-bg-light);
            padding: 32px;
            border-radius: var(--radius-md);
            position: relative;
        }

        .testimonial-quote {
            position: absolute;
            top: 24px;
            right: 24px;
            opacity: 0.1;
        }

        .testimonial-quote svg {
            width: 48px;
            height: 48px;
            fill: var(--color-primary);
        }

        .testimonial-stars {
            display: flex;
            gap: 4px;
            margin-bottom: 16px;
        }

        .testimonial-stars svg {
            width: 20px;
            height: 20px;
            fill: var(--color-accent);
        }

        .testimonial-text {
            font-size: 16px;
            line-height: 1.7;
            color: var(--color-text);
            margin-bottom: 24px;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .testimonial-avatar {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            object-fit: cover;
        }

        .testimonial-info h4 {
            font-size: 16px;
            font-weight: 700;
        }

        .testimonial-info p {
            font-size: 13px;
            color: var(--color-text-secondary);
        }

        /* FAQ Section */
        .faq {
            padding: 120px 0;
            background: var(--color-bg-light);
        }

        .faq-grid {
            max-width: 800px;
            margin: 0 auto;
        }

        .faq-item {
            background: white;
            border-radius: var(--radius-md);
            margin-bottom: 16px;
            overflow: hidden;
            border: 1px solid var(--color-gray-200);
        }

        .faq-question {
            width: 100%;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: none;
            border: none;
            font-family: var(--font-family);
            font-size: 16px;
            font-weight: 600;
            color: var(--color-text);
            cursor: pointer;
            text-align: left;
        }

        .faq-question svg {
            width: 24px;
            height: 24px;
            stroke: var(--color-text-secondary);
            transition: var(--transition);
        }

        .faq-item.active .faq-question svg {
            transform: rotate(180deg);
            stroke: var(--color-primary);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .faq-item.active .faq-answer {
            max-height: 500px;
        }

        .faq-answer-content {
            padding: 0 24px 24px;
            color: var(--color-text-secondary);
            font-size: 15px;
            line-height: 1.7;
        }

        /* CTA Section */
        .cta {
            padding: 120px 0;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%);
            color: white;
            text-align: center;
        }

        .cta h2 {
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 800;
            margin-bottom: 20px;
        }

        .cta p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 40px;
        }

        .cta-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta .btn-primary {
            background: white;
            color: var(--color-primary);
        }

        .cta .btn-primary:hover {
            background: var(--color-bg-light);
        }

        .cta .btn-secondary {
            border-color: white;
            color: white;
        }

        .cta .btn-secondary:hover {
            background: white;
            color: var(--color-primary);
        }

        /* Footer */
        .footer {
            background: var(--color-bg-dark);
            color: white;
            padding: 80px 0 40px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr repeat(3, 1fr);
            gap: 64px;
            margin-bottom: 64px;
        }

        .footer-brand p {
            color: rgba(255,255,255,0.7);
            font-size: 15px;
            line-height: 1.7;
            margin-top: 16px;
        }

        .footer-column h4 {
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 20px;
            color: rgba(255,255,255,0.5);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 15px;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--color-accent);
        }

        .footer-bottom {
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .footer-bottom p {
            color: rgba(255,255,255,0.5);
            font-size: 14px;
        }

        .footer-social {
            display: flex;
            gap: 16px;
        }

        .footer-social a {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .footer-social a:hover {
            background: var(--color-accent);
        }

        .footer-social svg {
            width: 20px;
            height: 20px;
            fill: white;
        }

        /* Animations */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero-stats {
                flex-wrap: wrap;
                gap: 32px;
            }

            .pain-points-grid,
            .features-grid,
            .pricing-grid,
            .testimonials-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps {
                grid-template-columns: repeat(3, 1fr);
                gap: 32px;
            }

            .steps::before {
                display: none;
            }

            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .nav, .nav-buttons {
                display: none;
            }

            .mobile-toggle {
                display: block;
            }

            .hero {
                padding: 100px 0 60px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero-description {
                font-size: 16px;
            }

            .hero-stats {
                flex-direction: column;
                gap: 24px;
            }

            .hero-stat {
                display: flex;
                align-items: center;
                gap: 16px;
                text-align: left;
            }

            .social-proof-content {
                flex-direction: column;
                text-align: center;
            }

            .social-proof-stats {
                justify-content: center;
            }

            .pain-points-grid,
            .features-grid,
            .pricing-grid,
            .testimonials-grid,
            .steps {
                grid-template-columns: 1fr;
            }

            .pricing-card.featured {
                transform: none;
            }

            .pricing-card.featured:hover {
                transform: translateY(-8px);
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }

        /* Mobile Menu */
        .mobile-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 100%;
            max-width: 320px;
            height: 100vh;
            background: white;
            z-index: 2000;
            padding: 80px 32px 32px;
            transition: right 0.3s ease;
            box-shadow: var(--shadow-xl);
        }

        .mobile-menu.active {
            right: 0;
        }

        .mobile-menu-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
        }

        .mobile-menu-close svg {
            width: 24px;
            height: 24px;
            stroke: var(--color-text);
        }

        .mobile-nav {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .mobile-nav a {
            font-size: 18px;
            font-weight: 500;
            color: var(--color-text);
            text-decoration: none;
        }

        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1999;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }

        .mobile-menu-overlay.active {
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="#" class="logo">
                    <div class="logo-icon">
                        <img src="{{ asset('logo.png') }}" alt="Logo" width="45" height="45">
                        {{-- <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="white"/>
                            <path d="M2 17L12 22L22 17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M2 12L12 17L22 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg> --}}
                    </div>
                    <span class="logo-text">FarmManager</span>
                </a>

                <nav class="nav">
                    <a href="#features" class="nav-link">Fonctionnalités</a>
                    <a href="#pricing" class="nav-link">Tarifs</a>
                    <a href="#how-it-works" class="nav-link">Comment ça marche</a>
                    <a href="#faq" class="nav-link">FAQ</a>
                </nav>

                <div class="nav-buttons">
                    <a href="{{ route('filament.app.auth.login') }}" class="btn btn-secondary btn-sm">Connexion</a>
                    <a href="{{ route('filament.app.auth.register') }}" class="btn btn-primary btn-sm">Essai gratuit</a>
                </div>

                <button class="mobile-toggle" id="mobileToggle" aria-label="Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div class="mobile-menu-overlay" id="mobileOverlay"></div>
    <div class="mobile-menu" id="mobileMenu">
        <button class="mobile-menu-close" id="mobileClose" aria-label="Fermer">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <nav class="mobile-nav">
            <a href="#features">Fonctionnalités</a>
            <a href="#pricing">Tarifs</a>
            <a href="#how-it-works">Comment ça marche</a>
            <a href="#faq">FAQ</a>
            @auth
                <a href="{{ route('filament.app.home') }}" class="btn btn-secondary">Connexion</a>
            @else
                <a href="{{ route('filament.app.auth.login') }}" class="btn btn-secondary">Connexion</a>
            @endauth
            <a href="#pricing" class="btn btn-primary">Essai gratuit</a>
        </nav>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-video-container">
            <video autoplay muted loop playsinline poster="{{ asset('imgs/farm_silos.jpg') }}">
                <source src="{{ asset('videos/hero_farm.mp4') }}" type="video/mp4">
            </video>
            <div class="hero-overlay"></div>
        </div>

        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    Nouveau : Module formulation alimentaire IA
                </div>
                <h1>Gérez votre <span>élevage</span> intelligemment</h1>
                <p class="hero-description">
                    FarmManager est la plateforme tout-en-un pour piloter votre exploitation.
                    Multi-espèces, formulation d'aliments, traçabilité complète et distribution automatique.
                    Réduisez vos coûts et optimisez votre production.
                </p>
                <div class="hero-buttons">
                    <a href="#pricing" class="btn btn-accent btn-lg">Commencer gratuitement</a>
                    <a href="#how-it-works" class="btn btn-secondary btn-lg" style="border-color: white; color: white;">Voir la démo</a>
                </div>

                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="hero-stat-number" data-count="2500">0</div>
                        <div class="hero-stat-label">Élevages actifs</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-number" data-count="50000">0</div>
                        <div class="hero-stat-label">Animaux gérés</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-number" data-count="98">0</div>
                        <div class="hero-stat-label">% Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Proof -->
    <section class="social-proof">
        <div class="container">
            <div class="social-proof-content">
                <div class="social-proof-stats">
                    <div class="proof-stat">
                        <div class="proof-stat-number">2500+</div>
                        <div class="proof-stat-label">Élevages en France</div>
                    </div>
                    <div class="proof-stat">
                        <div class="proof-stat-number">4.9/5</div>
                        <div class="proof-stat-label">Note moyenne</div>
                    </div>
                    <div class="proof-stat">
                        <div class="proof-stat-number">50k+</div>
                        <div class="proof-stat-label">Animaux suivis</div>
                    </div>
                </div>
                <div class="social-proof-logos">
                    <span>Rejoint par :</span>
                    <span class="logo-item">Chambre d'Agriculture</span>
                    <span class="logo-item">INRAE</span>
                    <span class="logo-item">Agriculour</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Pain Points -->
    <section class="pain-points">
        <div class="container">
            <div class="section-header fade-up">
                <span class="section-label">Les défis</span>
                <h2 class="section-title">Les problèmes que nous résolvons</h2>
                <p class="section-description">
                    Gérer un élevage est complexe. Nous comprenons les défis quotidiens des éleveurs
                    et avons conçu FarmManager pour les résoudre.
                </p>
            </div>

            <div class="pain-points-grid">
                <div class="pain-card fade-up">
                    <div class="pain-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3>Gestion manuelle chronophage</h3>
                    <p>Tableurs Excel, carnets papier, perte de temps. 40% du temps consacré à l'administratif au lieu de vos animaux.</p>
                </div>

                <div class="pain-card fade-up">
                    <div class="pain-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 17H5a2 2 0 00-2 2 2 2 0 002 2h2a2 2 0 002-2zm12-2h-4a2 2 0 00-2 2 2 2 0 002 2h2a2 2 0 002-2zM5 17V7a2 2 0 012-2h10a2 2 0 012 2v10"/>
                        </svg>
                    </div>
                    <h3>Perte de traçabilité</h3>
                    <p>Difficile de retracer l'historique complet d'un animal : santé, alimentation, traitements. Risque pour la conformité.</p>
                </div>

                <div class="pain-card fade-up">
                    <div class="pain-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                        </svg>
                    </div>
                    <h3>Coûts alimentaires non maîtrisés</h3>
                    <p>Aliments mal dosés, surplus de matières premières, recettes sous-optimales. L'alimentation représente 70% des coûts.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-header fade-up">
                <span class="section-label">Fonctionnalités</span>
                <h2 class="section-title">Tout ce dont vous avez besoin</h2>
                <p class="section-description">
                    FarmManager centralise toutes les opérations de votre élevage dans une seule et même plateforme intuitive.
                </p>
            </div>

            <div class="features-grid">
                <div class="feature-card fade-up">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3>Gestion Multi-Espèces</h3>
                        <p>Caprins, volailles, bovins, ovins, porcins... Un seul outil pour tous vos animaux avec des fonctionnalités adaptées à chaque espèce.</p>
                        <ul class="feature-list">
                            <li><svg viewBox="0 0 24 24" fill="none"><polyline points="20 6 9 17 4 12"/></svg> Fiches individuelles détaillées</li>
                            <li><svg viewBox="0 0 24 24" fill="none"><polyline points="20 6 9 17 4 12"/></svg> Lots et groupes dynamiques</li>
                            <li><svg viewBox="0 0 24 24" fill="none"><polyline points="20 6 9 17 4 12"/></svg> Genealogie complète</li>
                        </ul>
                    </div>
                </div>

                <div class="feature-card fade-up">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M4 4h16v16H4z" stroke="currentColor" stroke-width="2"/>
                            <path d="M4 9h16M9 4v16" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3>Formulation Alimentaire IA</h3>
                        <p>Créez des recettes optimales basées sur vos matières premières. Notre IA calcule les apports nutritionnels идеальны.</p>
                        <ul class="feature-list">
                            <li><svg viewBox="0 0 24 24" fill="none"><polyline points="20 6 9 17 4 12"/></svg> +500 ingrédients référencés</li>
                            <li><svg viewBox="0 0 24 24" fill="none"><polyline points="20 6 9 17 4 12"/></svg> Calcul nutritionnel automatique</li>
                            <li><svg viewBox="0 0 24 24" fill="none"><polyline points="20 6 9 17 4 12"/></svg> Alertes stocks bas</li>
                        </ul>
                    </div>
                </div>

                <div class="feature-card fade-up">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3>Distribution Automatique</h3>
                        <p>Planifiez la distribution par kilo et par jour. FarmManager calcule les quantités exactes selon les besoins de chaque lot.</p>
                        <ul class="feature-list">
                            <li><svg viewBox="0 0 24 24" fill="none"><polyline points="20 6 9 17 4 12"/></svg> Planning hebdomadaire</li>
                            <li><svg viewBox="0 0 24 24" fill="none"><polyline points="20 6 9 17 4 12"/></svg> Quantités par lot</li>
                            <li><svg viewBox="0 0 24 24" fill="none"><polyline points="20 6 9 17 4 12"/></svg> Historique complet</li>
                        </ul>
                    </div>
                </div>

                <div class="feature-card fade-up">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            <path d="M9 12l2 2 4-4"/>
                        </svg>
                    </div>
                    <div class="feature-content">
                        <h3>Traçabilité Complète</h3>
                        <p>Historique médical, alimentaire et événementiel pour chaque animal. Certificats et rapports conformes réglementations.</p>
                        <ul class="feature-list">
                            <li><svg viewBox="0 0 24 24" fill="none"><polyline points="20 6 9 17 4 12"/></svg> Historique 5 ans minimum</li>
                            <li><svg viewBox="0 0 24 24" fill="none"><polyline points="20 6 9 17 4 12"/></svg> Export PDF/Excel</li>
                            <li><svg viewBox="0 0 24 24" fill="none"><polyline points="20 6 9 17 4 12"/></svg> Conformité sanitaire</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <div class="section-header fade-up">
                <span class="section-label">Comment ça marche</span>
                <h2 class="section-title">Opérationnel en 3 étapes</h2>
                <p class="section-description">
                    Commencez à utiliser FarmManager en quelques minutes. Pas besoin de formation complexe.
                </p>
            </div>

            <div class="steps">
                <div class="step fade-up">
                    <div class="step-number">1</div>
                    <h3>Créez votre compte</h3>
                    <p>Inscription en 2 minutes. Ajoutez vos animaux un par un ou importez depuis un fichier Excel.</p>
                </div>

                <div class="step fade-up">
                    <div class="step-number">2</div>
                    <h3>Configurez votre exploitation</h3>
                    <p>Définissez vos espèces, créez vos lots, ajoutez vos matières premières et vos formules alimentaires.</p>
                </div>

                <div class="step fade-up">
                    <div class="step-number">3</div>
                    <h3>Gagnez du temps</h3>
                    <p>FarmManager gère automatiquement les calculs, alertes et plannings. Concentrez-vous sur vos animaux.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section class="pricing" id="pricing">
        <div class="container">
            <div class="section-header fade-up">
                <span class="section-label">Tarifs</span>
                <h2 class="section-title">Un plan pour chaque élevage</h2>
                <p class="section-description">
                    Commencez gratuitement et évoluez selon vos besoins. Sans engagement.
                </p>
            </div>

            <div class="pricing-toggle fade-up">
                <span class="active">Mensuel</span>
                <div class="toggle-switch" id="pricingToggle"></div>
                <span>Annuel <span class="pricing-badge">-20%</span></span>
            </div>

            <div class="pricing-grid">
                <div class="pricing-card fade-up">
                    <div class="pricing-header">
                        <h3 class="pricing-name">Starter</h3>
                        <p class="pricing-description">Pour découvrir FarmManager</p>
                        <div class="pricing-price">
                            <span class="pricing-currency">€</span>
                            <span class="pricing-amount" data-monthly="0" data-yearly="0">0</span>
                            <span class="pricing-period">/mois</span>
                        </div>
                    </div>
                    <ul class="pricing-features">
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Jusqu'à 10 animaux
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            1 espèce animale
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Dashboard basique
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Historique 30 jours
                        </li>
                        <li class="disabled">
                            <svg class="x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            Gestion alimentation
                        </li>
                        <li class="disabled">
                            <svg class="x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            Traçabilité avancée
                        </li>
                    </ul>
                    <a href="#" class="btn btn-secondary">Commencer gratuitement</a>
                </div>

                <div class="pricing-card featured fade-up">
                    <span class="pricing-badge-card">Populaire</span>
                    <div class="pricing-header">
                        <h3 class="pricing-name">Pro</h3>
                        <p class="pricing-description">Pour élevages en croissance</p>
                        <div class="pricing-price">
                            <span class="pricing-currency">€</span>
                            <span class="pricing-amount" data-monthly="49" data-yearly="39">49</span>
                            <span class="pricing-period">/mois</span>
                        </div>
                    </div>
                    <ul class="pricing-features">
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Jusqu'à 50 animaux
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            3 espèces animales
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Gestion stocks & formules
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Distribution automatique
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Historique 1 an
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Support email prioritaire
                        </li>
                    </ul>
                    <a href="#" class="btn btn-primary">Essai gratuit 14 jours</a>
                </div>

                <div class="pricing-card fade-up">
                    <div class="pricing-header">
                        <h3 class="pricing-name">Business</h3>
                        <p class="pricing-description">Pour exploitations professionnelles</p>
                        <div class="pricing-price">
                            <span class="pricing-currency">€</span>
                            <span class="pricing-amount" data-monthly="149" data-yearly="119">149</span>
                            <span class="pricing-period">/mois</span>
                        </div>
                    </div>
                    <ul class="pricing-features">
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Jusqu'à 200 animaux
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Toutes espèces incluses
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Stocks & formules illimités
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Historique 5 ans
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Rapports PDF + Excel
                        </li>
                        <li>
                            <svg class="check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            API Access & SSO
                        </li>
                    </ul>
                    <a href="#" class="btn btn-secondary">Contacter commercial</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials">
        <div class="container">
            <div class="section-header fade-up">
                <span class="section-label">Témoignages</span>
                <h2 class="section-title">Ce que disent nos utilisateurs</h2>
                <p class="section-description">
                    Découvrez comment FarmManager a transformé la gestion de leurs élevages.
                </p>
            </div>

            <div class="testimonials-grid">
                <div class="testimonial-card fade-up">
                    <div class="testimonial-quote">
                        <svg viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    </div>
                    <div class="testimonial-stars">
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                    <p class="testimonial-text">"Depuis que j'utilise FarmManager, je gagne 2h par jour sur la gestion. Le module formulation m'a permis de réduire mes coûts alimentaires de 15%."</p>
                    <div class="testimonial-author">
                        <img src="./imgs/fresh_eggs.jpg" alt="Marie" class="testimonial-avatar" loading="lazy">
                        <div class="testimonial-info">
                            <h4>Marie Dupont</h4>
                            <p>Éleveuse caprine, Loire-Atlantique</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card fade-up">
                    <div class="testimonial-quote">
                        <svg viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    </div>
                    <div class="testimonial-stars">
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                    <p class="testimonial-text">"La traçabilité est devenue un vrai atout commercial. Mes clients apprécient de pouvoir retracer l'origine exacte de chaque produit. FarmManager a changé mon business."</p>
                    <div class="testimonial-author">
                        <img src="./imgs/chicken_farm.jpg" alt="Jean-Pierre" class="testimonial-avatar" loading="lazy">
                        <div class="testimonial-info">
                            <h4>Jean-Pierre Martin</h4>
                            <p>Éleveur volailles label, Bretagne</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card fade-up">
                    <div class="testimonial-quote">
                        <svg viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    </div>
                    <div class="testimonial-stars">
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                    <p class="testimonial-text">"J'ai 3 exploitations à gérer. FarmManager me permet de tout piloter depuis mon téléphone. L'investissement s'est rentabilisé en 6 mois grâce aux économies réalisées."</p>
                    <div class="testimonial-author">
                        <img src="./imgs/healthy_goat.jpg" alt="Sophie" class="testimonial-avatar" loading="lazy">
                        <div class="testimonial-info">
                            <h4>Sophie Bernard</h4>
                            <p>Poly-éleveuse, Normandie</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="faq" id="faq">
        <div class="container">
            <div class="section-header fade-up">
                <span class="section-label">FAQ</span>
                <h2 class="section-title">Questions fréquentes</h2>
                <p class="section-description">
                    Tout ce que vous devez savoir sur FarmManager.
                </p>
            </div>

            <div class="faq-grid">
                <div class="faq-item fade-up">
                    <button class="faq-question">
                        FarmManager fonctionne-t-il hors connexion ?
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            Oui ! FarmManager est une PWA (Progressive Web App) qui fonctionne hors connexion. Vos données sont synchronisées automatiquement lorsque vous retrouver une connexion internet. Idéal pour les zones rurales.
                        </div>
                    </div>
                </div>

                <div class="faq-item fade-up">
                    <button class="faq-question">
                        Puis-je importer mes données existantes ?
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            Absolument. Nous supportons l'import depuis Excel, CSV et la plupart des logiciels d'élevage. Notre équipe peut aussi vous accompagner dans la migration de vos données historiques.
                        </div>
                    </div>
                </div>

                <div class="faq-item fade-up">
                    <button class="faq-question">
                        Comment fonctionne l'essai gratuit ?
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            L'essai gratuit de 14 jours vous donne accès à toutes les fonctionnalités du plan Pro. Aucune carte bancaire requise. Vous pouvez annuler à tout moment et vos données restent accessibles 30 jours.
                        </div>
                    </div>
                </div>

                <div class="faq-item fade-up">
                    <button class="faq-question">
                        Mes données sont-elles sécurisées ?
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            Vos données sont hébergées en France sur des serveurs sécurisés (RGPD compliant). Nous utilisons le chiffrement de bout en bout, des sauvegardes quotidiennes et une équipe dédiée à la sécurité 24/7.
                        </div>
                    </div>
                </div>

                <div class="faq-item fade-up">
                    <button class="faq-question">
                        Puis-je annuler mon abonnement à tout moment ?
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            Oui, sans engagement. Vous pouvez annuler votre abonnement à tout moment depuis votre espace client. Vos données restent téléchargeables pendant 30 jours après l'annulation.
                        </div>
                    </div>
                </div>

                <div class="faq-item fade-up">
                    <button class="faq-question">
                        FarmManager intègre-t-il du matériel (balance, RFID) ?
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            Oui ! FarmManager propose des intégrations avec balances connectées, lecteurs RFID et capteurs IoT. Ces fonctionnalités sont disponibles sur les plans Pro et Business via des modules additionnels.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta">
        <div class="container">
            <h2 class="fade-up">Prêt à transformer votre élevage ?</h2>
            <p class="fade-up">Rejoignez 2500+ éleveurs qui ont déjà simplifié leur gestion quotidienne.</p>
            <div class="cta-buttons fade-up">
                <a href="#pricing" class="btn btn-primary btn-lg">Commencer gratuitement</a>
                <a href="#" class="btn btn-secondary btn-lg">Réserver une démo</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="#" class="logo">
                        <div class="logo-icon">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="white"/>
                                <path d="M2 17L12 22L22 17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M2 12L12 17L22 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span class="logo-text">FarmManager</span>
                    </a>
                    <p>FarmManager est la plateforme de gestion d'élevage nouvelle génération. Simplifiez votre quotidien et optimisez votre production.</p>
                </div>

                <div class="footer-column">
                    <h4>Produit</h4>
                    <ul class="footer-links">
                        <li><a href="#features">Fonctionnalités</a></li>
                        <li><a href="#pricing">Tarifs</a></li>
                        <li><a href="#">Intégrations</a></li>
                        <li><a href="#">Mises à jour</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Entreprise</h4>
                    <ul class="footer-links">
                        <li><a href="#">À propos</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Carrières</a></li>
                        <li><a href="#">Presse</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Support</h4>
                    <ul class="footer-links">
                        <li><a href="#">Centre d'aide</a></li>
                        <li><a href="#">Documentation</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">Statut système</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>© 2026 FarmManager. Tous droits réservés.</p>
                <div class="footer-social">
                    <a href="#" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
                    </a>
                    <a href="#" aria-label="Twitter">
                        <svg viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
                    </a>
                    <a href="#" aria-label="YouTube">
                        <svg viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Header scroll effect
        const header = document.querySelector('.header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Mobile menu
        const mobileToggle = document.getElementById('mobileToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileOverlay = document.getElementById('mobileOverlay');
        const mobileClose = document.getElementById('mobileClose');

        function openMobileMenu() {
            mobileMenu.classList.add('active');
            mobileOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            mobileMenu.classList.remove('active');
            mobileOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        mobileToggle.addEventListener('click', openMobileMenu);
        mobileClose.addEventListener('click', closeMobileMenu);
        mobileOverlay.addEventListener('click', closeMobileMenu);

        document.querySelectorAll('.mobile-nav a').forEach(link => {
            link.addEventListener('click', closeMobileMenu);
        });

        // Pricing toggle
        const pricingToggle = document.getElementById('pricingToggle');
        const pricingAmounts = document.querySelectorAll('.pricing-amount');
        let isAnnual = false;

        pricingToggle.addEventListener('click', () => {
            isAnnual = !isAnnual;
            pricingToggle.classList.toggle('active', isAnnual);
            pricingAmounts.forEach(amount => {
                amount.textContent = isAnnual ? amount.dataset.yearly : amount.dataset.monthly;
            });
        });

        // FAQ accordion
        document.querySelectorAll('.faq-question').forEach(button => {
            button.addEventListener('click', () => {
                const item = button.parentElement;
                const isActive = item.classList.contains('active');

                document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));

                if (!isActive) {
                    item.classList.add('active');
                }
            });
        });

        // Scroll animations
        const fadeElements = document.querySelectorAll('.fade-up');

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        fadeElements.forEach(el => observer.observe(el));

        // Counter animation
        function animateCounter(element, target, duration = 2000) {
            let start = 0;
            const increment = target / (duration / 16);

            function updateCounter() {
                start += increment;
                if (start < target) {
                    element.textContent = Math.floor(start).toLocaleString();
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = target.toLocaleString();
                }
            }

            updateCounter();
        }

        // Trigger counter animation when stats are visible
        const heroStats = document.querySelectorAll('.hero-stat-number');
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.dataset.count);
                    animateCounter(entry.target, target);
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        heroStats.forEach(stat => statsObserver.observe(stat));
    </script>

<script>
/**
 * Iframe 元素高亮注入脚本
 * 需要在目标网站中引入此脚本来支持跨域 iframe 高亮功能
 *
 * 使用方法：
 * 1. 将此脚本添加到目标网站的 HTML 中
 * 2. 或通过浏览器扩展、用户脚本等方式注入
 */

(function () {
  "use strict";

  // 检查是否在 iframe 中
  if (window.self === window.top) {
    return; // 不在 iframe 中，不执行
  }

  // 检查是否已经初始化过
  if (window.__iframeHighlightInitialized) {
    return;
  }
  window.__iframeHighlightInitialized = true;
  console.log("Iframe 高亮脚本已加载");

  // 创建高亮覆盖层
  var overlay = document.createElement("div");
  overlay.id = "iframe-highlight-overlay";
  overlay.style.cssText = "\n    position: fixed;\n    top: 0;\n    left: 0;\n    width: 100vw;\n    height: 100vh;\n    pointer-events: none;\n    z-index: 999999;\n    overflow: hidden;\n  ";

  // 创建悬停高亮框（虚线边框）
  var highlightBox = document.createElement("div");
  highlightBox.id = "iframe-highlight-box";
  highlightBox.style.cssText = "\n    position: absolute;\n    border: 2px dashed #007AFF;\n    background: rgba(0, 122, 255, 0.08);\n    pointer-events: none;\n    display: none;\n    transition: all 0.1s ease;\n    box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.8);\n    border-radius: 2px;\n  ";

  // 创建选中节点的常驻高亮框（实线边框）
  var selectedBox = document.createElement("div");
  selectedBox.id = "iframe-selected-box";
  selectedBox.style.cssText = "\n    position: absolute;\n    border: 2px solid #007AFF;\n    pointer-events: none;\n    display: none;\n    box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.9), 0 0 8px rgba(255, 107, 53, 0.4);\n    border-radius: 2px;\n    z-index: 1000000;\n  ";

  // 创建悬停标签显示
  var tagLabel = document.createElement("div");
  tagLabel.id = "iframe-tag-label";
  tagLabel.style.cssText = "\n    position: absolute;\n    background: #007AFF;\n    color: white;\n    padding: 2px 6px;\n    font-size: 11px;\n    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;\n    border-radius: 2px;\n    pointer-events: none;\n    display: none;\n    white-space: nowrap;\n    z-index: 1000001;\n    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);\n    font-weight: 500;\n  ";

  // 创建选中节点标签
  var selectedLabel = document.createElement("div");
  selectedLabel.id = "iframe-selected-label";
  selectedLabel.style.cssText = "\n    position: absolute;\n    background: #007AFF;\n    color: white;\n    padding: 3px 8px;\n    font-size: 11px;\n    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;\n    border-radius: 3px;\n    pointer-events: none;\n    display: none;\n    white-space: nowrap;\n    z-index: 1000002;\n    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);\n    font-weight: 600;\n  ";
  overlay.appendChild(highlightBox);
  overlay.appendChild(selectedBox);
  overlay.appendChild(tagLabel);
  overlay.appendChild(selectedLabel);
  document.body.appendChild(overlay);

  // 存储当前选中的元素
  var selectedElement = null;
  var highlightEnabled = false;

  // 更新选中元素的高亮显示
  function updateSelectedHighlight(element) {
    console.log("updateSelectedHighlight called with:", element);
    if (!element) {
      selectedBox.style.display = "none";
      selectedLabel.style.display = "none";
      selectedElement = null;
      console.log("Cleared selected highlight");
      return;
    }
    selectedElement = element;
    var rect = element.getBoundingClientRect();
    console.log("Selected element rect:", rect);

    // 更新选中高亮框位置
    selectedBox.style.display = "block";
    selectedBox.style.left = "".concat(rect.left - 2, "px");
    selectedBox.style.top = "".concat(rect.top - 2, "px");
    selectedBox.style.width = "".concat(rect.width + 4, "px");
    selectedBox.style.height = "".concat(rect.height + 4, "px");

    // 更新选中标签位置和内容
    selectedLabel.style.display = "block";
    selectedLabel.textContent = "\u2713 <".concat(element.tagName.toLowerCase(), ">");

    // 计算标签位置，确保不超出视窗
    var labelTop = rect.top - 28;
    var labelLeft = rect.left;

    // 如果标签会超出顶部，显示在元素下方
    if (labelTop < 5) {
      labelTop = rect.bottom + 5;
    }

    // 如果标签会超出右侧，向左调整
    var labelWidth = selectedLabel.offsetWidth || 100; // 预估宽度
    if (labelLeft + labelWidth > window.innerWidth - 10) {
      labelLeft = window.innerWidth - labelWidth - 10;
    }
    selectedLabel.style.left = "".concat(Math.max(5, labelLeft), "px");
    selectedLabel.style.top = "".concat(labelTop, "px");
    console.log("Selected highlight positioned at:", {
      left: selectedBox.style.left,
      top: selectedBox.style.top,
      width: selectedBox.style.width,
      height: selectedBox.style.height
    });
  }
  function getElementSelector(element) {
    if (!(element instanceof Element)) throw new Error('Argument must be a DOM element');
    var segments = [];
    var current = element;
    while (current !== document.documentElement) {
      var selector = '';
      // 优先检查唯一ID
      if (current.id && document.querySelectorAll("#".concat(current.id)).length === 1) {
        segments.unshift("#".concat(current.id));
        break; // ID唯一，无需继续向上
      }

      // 生成类名选择器（取第一个有效类名）
      var classes = Array.from(current.classList).filter(function (c) {
        return !c.startsWith('js-');
      });
      var className = classes.length > 0 ? ".".concat(classes[0]) : '';

      // 生成位置索引（nth-child）
      var tag = current.tagName.toLowerCase();
      if (!className) {
        var siblings = Array.from(current.parentNode.children);
        var index = siblings.findIndex(function (el) {
          return el === current;
        }) + 1;
        selector = "".concat(tag, ":nth-child(").concat(index, ")");
      } else {
        selector = className;
      }
      segments.unshift(selector);
      current = current.parentElement;
    }

    // 处理根元素
    if (current === document.documentElement) {
      segments.unshift('html');
    }
    return segments.join(' > ');
  }

  // 获取元素文本内容
  function getElementText(element) {
    var _element$textContent;
    if (element.tagName === "INPUT") {
      return element.value || element.placeholder || "";
    }
    if (element.tagName === "TEXTAREA") {
      return element.value || element.placeholder || "";
    }
    var text = ((_element$textContent = element.textContent) === null || _element$textContent === void 0 ? void 0 : _element$textContent.trim()) || "";
    return text.length > 50 ? text.substring(0, 50) + "..." : text;
  }

  // 获取元素属性信息
  function getElementAttributes(element) {
    var attrs = {};
    for (var i = 0; i < element.attributes.length; i++) {
      var attr = element.attributes[i];
      attrs[attr.name] = attr.value;
    }
    return attrs;
  }

  // 鼠标悬停事件处理
  function handleMouseOver(e) {
    if (!highlightEnabled) return;
    var target = e.target;
    if (!target || target === overlay || target === highlightBox || target === tagLabel || target === selectedBox || target === selectedLabel) {
      return;
    }

    // 避免高亮 html 和 body 元素
    if (target === document.documentElement || target === document.body) {
      return;
    }

    // 如果是已选中的元素，不显示悬停高亮
    if (target === selectedElement) {
      highlightBox.style.display = "none";
      tagLabel.style.display = "none";
      return;
    }
    var rect = target.getBoundingClientRect();
    var selector = getElementSelector(target);
    var text = getElementText(target);
    var attributes = getElementAttributes(target);

    // 更新悬停高亮框位置
    highlightBox.style.display = "block";
    highlightBox.style.left = "".concat(rect.left - 2, "px");
    highlightBox.style.top = "".concat(rect.top - 2, "px");
    highlightBox.style.width = "".concat(rect.width + 4, "px");
    highlightBox.style.height = "".concat(rect.height + 4, "px");

    // 更新标签位置和内容
    tagLabel.style.display = "block";
    tagLabel.textContent = "<".concat(target.tagName.toLowerCase(), ">");

    // 计算标签位置，确保不超出视窗
    var labelTop = rect.top - 22;
    var labelLeft = rect.left;

    // 如果标签会超出顶部，显示在元素下方
    if (labelTop < 0) {
      labelTop = rect.bottom + 5;
    }

    // 如果标签会超出右侧，向左调整
    if (labelLeft + tagLabel.offsetWidth > window.innerWidth) {
      labelLeft = window.innerWidth - tagLabel.offsetWidth - 5;
    }
    tagLabel.style.left = "".concat(Math.max(0, labelLeft), "px");
    tagLabel.style.top = "".concat(labelTop, "px");

    // 发送消息到父窗口
    var elementInfo = {
      tagName: target.tagName.toLowerCase(),
      rect: {
        left: rect.left,
        top: rect.top,
        right: rect.right,
        bottom: rect.bottom,
        width: rect.width,
        height: rect.height,
        x: rect.x,
        y: rect.y
      },
      selector: selector,
      text: text,
      attributes: attributes,
      url: window.location.href,
      path: window.location.pathname,
      timestamp: Date.now()
    };
    try {
      window.parent.postMessage({
        type: "iframe-element-hover",
        data: elementInfo,
        source: "iframe-highlight-injector"
      }, "*");
    } catch (error) {
      console.warn("无法发送消息到父窗口:", error);
    }
  }

  // 鼠标离开事件处理
  function handleMouseOut(e) {
    if (!highlightEnabled) return;
    var relatedTarget = e.relatedTarget;

    // 如果鼠标移动到高亮相关元素上，不隐藏高亮
    if (relatedTarget && (relatedTarget === highlightBox || relatedTarget === tagLabel || relatedTarget === overlay || relatedTarget === selectedBox || relatedTarget === selectedLabel)) {
      return;
    }
    highlightBox.style.display = "none";
    tagLabel.style.display = "none";
    try {
      window.parent.postMessage({
        type: "iframe-element-hover",
        data: null,
        source: "iframe-highlight-injector"
      }, "*");
    } catch (error) {
      console.warn("无法发送消息到父窗口:", error);
    }
  }

  // 点击事件处理
  function handleClick(e) {
    var target = e.target;
    if (!target || target === overlay || target === highlightBox || target === tagLabel || target === selectedBox || target === selectedLabel) {
      return;
    }

    // 避免处理 html 和 body 元素
    if (target === document.documentElement || target === document.body) {
      return;
    }

    // 检查是否是交互元素，这些元素需要保留默认行为
    var isInteractiveElement = ['input', 'textarea', 'select', 'button', 'a'].includes(target.tagName.toLowerCase());

    // 如果高亮功能启用，对于非交互元素阻止默认行为和事件传播
    if (highlightEnabled) {
      e.preventDefault();
      e.stopPropagation();
    }
    var rect = target.getBoundingClientRect();
    var selector = getElementSelector(target);
    var text = getElementText(target);
    var attributes = getElementAttributes(target);
    console.log("Element clicked:", {
      tagName: target.tagName,
      selector: selector,
      rect: rect
    });

    // 立即更新选中高亮
    updateSelectedHighlight(target);

    // 隐藏悬停高亮，因为现在是选中状态
    highlightBox.style.display = "none";
    tagLabel.style.display = "none";
    var elementInfo = {
      tagName: target.tagName.toLowerCase(),
      rect: {
        left: rect.left,
        top: rect.top,
        right: rect.right,
        bottom: rect.bottom,
        width: rect.width,
        height: rect.height,
        x: rect.x,
        y: rect.y
      },
      selector: selector,
      text: text,
      attributes: attributes,
      url: window.location.href,
      path: window.location.pathname,
      timestamp: Date.now()
    };
    try {
      window.parent.postMessage({
        type: "iframe-element-click",
        data: elementInfo,
        source: "iframe-highlight-injector"
      }, "*");
    } catch (error) {
      console.warn("无法发送消息到父窗口:", error);
    }
  }

  // 监听来自父窗口的消息
  function handleParentMessage(event) {
    console.log("Received message from parent:", event.data);
    if (event.data.type === "iframe-highlight-toggle") {
      var enabled = event.data.enabled;
      console.log("Highlight toggle:", enabled);
      if (enabled) {
        enableHighlight();
      } else {
        disableHighlight();
      }
    } else if (event.data.type === "enable-iframe-highlight") {
      console.log("Enable iframe highlight");
      enableHighlight();
    } else if (event.data.type === "disable-iframe-highlight") {
      console.log("Disable iframe highlight");
      disableHighlight();
    } else if (event.data.type === "toggle-iframe-highlight") {
      var _enabled = event.data.enabled !== undefined ? event.data.enabled : !highlightEnabled;
      console.log("Toggle iframe highlight to:", _enabled);
      if (_enabled) {
        enableHighlight();
      } else {
        disableHighlight();
      }
    } else if (event.data.type === "update-selected-element") {
      var selector = event.data.selector;
      console.log("Update selected element with selector:", selector);
      if (selector) {
        try {
          var element = document.querySelector(selector);
          console.log("Found element by selector:", element);
          updateSelectedHighlight(element);
        } catch (error) {
          console.warn("Failed to select element:", error);
          updateSelectedHighlight(null);
        }
      } else {
        updateSelectedHighlight(null);
      }
    } else if (event.data.type === "clear-selected-element") {
      console.log("Clear selected element");
      updateSelectedHighlight(null);
    }
  }

  // 启用高亮功能
  function enableHighlight() {
    console.log("Enabling highlight");
    document.addEventListener("mouseover", handleMouseOver, true);
    document.addEventListener("mouseout", handleMouseOut, true);
    document.addEventListener("click", handleClick, true);
    highlightEnabled = true;
    overlay.style.display = "block";
  }

  // 禁用高亮功能
  function disableHighlight() {
    console.log("Disabling highlight");
    highlightEnabled = false;
    // 保持事件监听器，但通过 highlightEnabled 变量控制行为
    // 这样可以保留选中状态的显示
    highlightBox.style.display = "none";
    tagLabel.style.display = "none";
    // 不隐藏 selectedBox 和 selectedLabel，保留选中状态
  }

  // 完全禁用高亮功能（移除所有监听器）
  function fullyDisableHighlight() {
    console.log("Fully disabling highlight");
    highlightEnabled = false;
    document.removeEventListener("mouseover", handleMouseOver, true);
    document.removeEventListener("mouseout", handleMouseOut, true);
    document.removeEventListener("click", handleClick, true);
    overlay.style.display = "none";
    highlightBox.style.display = "none";
    tagLabel.style.display = "none";
    selectedBox.style.display = "none";
    selectedLabel.style.display = "none";
  }

  // 添加事件监听
  enableHighlight();
  window.addEventListener("message", handleParentMessage);

  // 暴露全局函数供外部调用
  window.__iframeHighlightControl = {
    enable: enableHighlight,
    disable: disableHighlight,
    fullyDisable: fullyDisableHighlight,
    isEnabled: function isEnabled() {
      return highlightEnabled;
    },
    getSelectedElement: function getSelectedElement() {
      return selectedElement;
    },
    updateSelected: updateSelectedHighlight,
    // 通过消息发送开关控制
    sendToggleMessage: function sendToggleMessage(enabled) {
      window.parent.postMessage({
        type: 'iframe-highlight-status',
        enabled: enabled || highlightEnabled,
        source: 'iframe-highlight-injector'
      }, '*');
    }
  };

  // 通知父窗口脚本已加载
  try {
    window.parent.postMessage({
      type: "iframe-highlight-ready",
      data: {
        url: window.location.href,
        userAgent: navigator.userAgent,
        timestamp: Date.now()
      },
      source: "iframe-highlight-injector"
    }, "*");
  } catch (error) {
    console.warn("无法发送就绪消息到父窗口:", error);
  }

  // 清理函数
  window.__iframeHighlightCleanup = function () {
    fullyDisableHighlight();
    window.removeEventListener("message", handleParentMessage);
    if (overlay.parentElement) {
      overlay.parentElement.removeChild(overlay);
    }
    delete window.__iframeHighlightInitialized;
    delete window.__iframeHighlightCleanup;
  };
})();

</script>
</body>
</html>