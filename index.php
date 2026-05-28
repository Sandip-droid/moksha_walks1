<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moksha Walks — Walk Through Time. Experience Kashi.</title>
    <meta name="description"
        content="Experience the spiritual and heritage essence of Varanasi with Moksha Walks. Book premium guided tours, Ganga Aarti, and boat rides.">
    <link rel="icon" href="favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="favicon.svg">
    <meta name="theme-color" content="#420A0A">
    <script
        type="application/ld+json">{"@context":"https://schema.org","@type":"TouristInformationCenter","name":"Moksha Walks","description":"Sacred, Cultural & Historical Journeys in the Heart of Kashi, Varanasi","url":"https://mokshawalks.com","telephone":"+916395399175","email":"mokshawalks@gmail.com","address":{"@type":"PostalAddress","streetAddress":"Assi Ghat Area","addressLocality":"Varanasi","addressRegion":"Uttar Pradesh","postalCode":"221005","addressCountry":"IN"},"geo":{"@type":"GeoCoordinates","latitude":25.2894,"longitude":82.9995},"openingHours":"Mo-Su 05:00-21:00","priceRange":"₹₹","aggregateRating":{"@type":"AggregateRating","ratingValue":"5","reviewCount":"4"}}</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Cinzel:wght@400;500;600&family=Inter:wght@300;400;500;600&family=EB+Garamond:ital,wght@0,400;0,500;1,400&family=Cormorant+Garamond:ital,wght@0,400;1,400&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --saffron: #FF9933;
            --saffron-light: #FFB866;
            --saffron-dark: #E67E00;
            --saffron-pale: #FFF8F0;
            --maroon: #6B1A1A;
            --maroon-deep: #420A0A;
            --maroon-darkest: #220505;
            --gold: #D4AF37;
            --gold-light: #F3E5AB;
            --gold-glow: rgba(212, 175, 55, 0.4);
            --gold-pale: #FAF5E8;
            --cream: #FDFBF8;
            --parchment: #F4EBD8;
            --dark: #0A0503;
            --text: #2B1810;
            --text-muted: #7A5C4A;
            --white: #FFFFFF;
            --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.05);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
            --shadow-dark: 0 20px 50px rgba(0, 0, 0, 0.5);
            --transition: all 0.5s cubic-bezier(0.25, 1, 0.5, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            font-size: 16px;
        }

        body {
            font-family: 'EB Garamond', Georgia, serif;
            background: var(--cream);
            color: var(--text);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            cursor: none;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9999;
        }

        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--dark);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--maroon);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--saffron);
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .serif {
            font-family: 'Playfair Display', serif;
        }

        .cinzel {
            font-family: 'Cinzel', serif;
        }

        .sans {
            font-family: 'Inter', sans-serif;
        }

        /* CURSOR */
        #custom-cursor {
            position: fixed;
            width: 28px;
            height: 28px;
            pointer-events: none;
            z-index: 99999;
            transform: translate(-50%, -50%);
            transition: transform 0.1s ease;
            font-size: 20px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            filter: drop-shadow(0 0 6px rgba(255, 153, 51, 0.8));
            animation: flicker 0.8s ease-in-out infinite alternate;
        }

        #cursor-ring {
            position: fixed;
            width: 44px;
            height: 44px;
            border: 1.5px solid rgba(212, 175, 55, 0.5);
            border-radius: 50%;
            pointer-events: none;
            z-index: 99998;
            transform: translate(-50%, -50%);
            transition: all 0.18s ease;
        }

        #cursor-ring.hovered {
            width: 60px;
            height: 60px;
            border-color: var(--saffron);
            background: rgba(255, 153, 51, 0.08);
        }

        @keyframes flicker {
            0% {
                transform: translate(-50%, -50%) rotate(-3deg) scale(1);
            }

            100% {
                transform: translate(-50%, -50%) rotate(3deg) scale(1.07);
            }
        }

        @media(max-width:768px) {
            body {
                cursor: auto;
            }

            #custom-cursor,
            #cursor-ring {
                display: none;
            }
        }

        /* SCROLL PROGRESS */
        #scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--saffron), var(--gold), var(--saffron-light));
            z-index: 10000;
            width: 0%;
            transition: width 0.1s linear;
            box-shadow: 0 0 8px rgba(255, 153, 51, 0.6);
        }

        /* LOADING */
        #loading-screen {
            position: fixed;
            inset: 0;
            background: var(--maroon-darkest);
            z-index: 100000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }

        #loading-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loading-om {
            font-size: 6rem;
            color: var(--gold);
            animation: omPulse 1.5s ease-in-out infinite;
            filter: drop-shadow(0 0 20px rgba(212, 175, 55, 0.7));
        }

        .loading-text {
            font-family: 'Cinzel', serif;
            font-size: 0.85rem;
            letter-spacing: 0.4em;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
        }

        .loading-bar-wrap {
            width: 200px;
            height: 2px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            overflow: hidden;
        }

        .loading-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--saffron), var(--gold));
            width: 0%;
            animation: loadBar 2s ease forwards;
        }

        @keyframes omPulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.7;
            }
        }

        @keyframes loadBar {
            0% {
                width: 0%;
            }

            100% {
                width: 100%;
            }
        }

        /* BACK TO TOP */
        #back-to-top {
            position: fixed;
            bottom: 6rem;
            right: 2rem;
            width: 50px;
            height: 50px;
            background: var(--maroon);
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: var(--gold-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            cursor: pointer;
            z-index: 5000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: var(--transition);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.4);
        }

        #back-to-top.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        #back-to-top:hover {
            background: var(--saffron);
            color: white;
            transform: translateY(-5px);
        }

        /* WHATSAPP */
        #whatsapp-float {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 5000;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.6rem;
        }

        .wa-tooltip {
            background: var(--dark);
            color: var(--gold-light);
            font-family: 'Inter', sans-serif;
            font-size: 0.8rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            white-space: nowrap;
            border: 1px solid rgba(212, 175, 55, 0.3);
            opacity: 0;
            transform: translateX(10px);
            transition: all 0.3s ease;
            pointer-events: none;
        }

        #whatsapp-float:hover .wa-tooltip {
            opacity: 1;
            transform: translateX(0);
        }

        .wa-btn {
            width: 58px;
            height: 58px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 5px 20px rgba(37, 211, 102, 0.4);
            transition: var(--transition);
            animation: waPulse 2.5s infinite;
        }

        .wa-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 30px rgba(37, 211, 102, 0.6);
        }

        .wa-btn svg {
            width: 30px;
            height: 30px;
            fill: white;
        }

        @keyframes waPulse {

            0%,
            100% {
                box-shadow: 0 5px 20px rgba(37, 211, 102, 0.4);
            }

            50% {
                box-shadow: 0 5px 35px rgba(37, 211, 102, 0.7), 0 0 0 8px rgba(37, 211, 102, 0.1);
            }
        }

        /* LANGUAGE TOGGLE — 3 buttons */
        #lang-toggle {
            position: fixed;
            top: 50%;
            right: 0;
            transform: translateY(-50%);
            z-index: 5000;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0;
            background: var(--maroon-darkest);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-right: none;
            border-radius: 8px 0 0 8px;
            overflow: hidden;
        }

        .lang-btn {
            padding: 0.6rem 0.8rem;
            font-family: 'Cinzel', serif;
            font-size: 0.65rem;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            background: none;
            text-transform: uppercase;
        }

        .lang-btn.active {
            background: var(--saffron);
            color: white;
            font-weight: 600;
        }

        .lang-btn:hover:not(.active) {
            color: var(--gold-light);
            background: rgba(255, 255, 255, 0.05);
        }

        .lang-divider {
            width: 100%;
            height: 1px;
            background: rgba(212, 175, 55, 0.15);
        }

        .mobile-lang {
            display: none;
            flex-direction: row;
            gap: 0.5rem;
            margin-top: 0.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(212, 175, 55, 0.2);
        }

        .mobile-lang .lang-btn {
            padding: 0.55rem 1rem;
            font-size: 0.75rem;
            border: 1px solid rgba(212, 175, 55, 0.35);
            border-radius: 6px;
        }

        .mobile-lang .lang-divider {
            display: none;
        }

        /* REUSABLE */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2.5rem;
            position: relative;
            z-index: 2;
        }

        section {
            padding: 7rem 0;
            position: relative;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .section-label::before {
            content: '';
            width: 50px;
            height: 1px;
            background: var(--saffron);
        }

        .section-label span {
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            letter-spacing: 0.35em;
            text-transform: uppercase;
            color: var(--saffron);
            font-weight: 500;
        }

        .section-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            color: var(--maroon-deep);
            line-height: 1.15;
            margin-bottom: 2rem;
        }

        .section-title em {
            font-style: italic;
            color: var(--gold);
        }

        .dark-mode-text .section-title {
            color: var(--gold-pale);
        }

        .dark-mode-text .section-title em {
            color: var(--saffron-light);
        }

        .dark-mode-text .section-label span {
            color: var(--saffron-light);
        }

        .dark-mode-text .section-label::before {
            background: var(--gold);
        }

        .btn-primary {
            display: inline-block;
            padding: 1.1rem 3rem;
            background: linear-gradient(135deg, var(--saffron), var(--saffron-dark));
            color: var(--white);
            font-family: 'Cinzel', serif;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: 4px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 20px var(--gold-glow);
            transition: var(--transition);
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-primary:hover {
            box-shadow: 0 10px 30px rgba(230, 126, 0, 0.6);
            transform: translateY(-4px);
            color: var(--white);
        }

        .btn-outline {
            display: inline-block;
            padding: 1.1rem 3rem;
            background: rgba(10, 5, 3, 0.4);
            backdrop-filter: blur(8px);
            color: var(--gold);
            font-family: 'Cinzel', serif;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: 4px;
            border: 1px solid var(--gold);
            transition: var(--transition);
            cursor: pointer;
        }

        .btn-outline:hover {
            background: var(--gold);
            color: var(--dark);
            box-shadow: 0 0 25px var(--gold-glow);
            transform: translateY(-4px);
        }

        /* NAVBAR */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            transition: all 0.5s ease;
            border-bottom: 1px solid transparent;
            background: linear-gradient(180deg, rgba(10, 5, 3, 0.88) 0%, rgba(10, 5, 3, 0.45) 65%, transparent 100%);
        }

        nav.scrolled {
            background: rgba(10, 5, 3, 0.94);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.18);
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.45);
        }

        .nav-inner {
            max-width: 1360px;
            margin: 0 auto;
            padding: 0.85rem 3rem;
            display: grid;
            grid-template-columns: minmax(200px, 1fr) auto minmax(200px, 1fr);
            align-items: center;
            gap: 1.5rem;
        }

        nav.scrolled .nav-inner {
            padding: 0.65rem 3rem;
        }

        .nav-logo {
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            justify-self: start;
            min-width: 0;
        }

        .nav-logo-mark {
            flex-shrink: 0;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 1px solid rgba(212, 175, 55, 0.45);
            background: rgba(10, 5, 3, 0.55);
            color: var(--gold);
            font-size: 1.35rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 18px rgba(212, 175, 55, 0.15);
            transition: var(--transition);
        }

        .nav-logo:hover .nav-logo-mark {
            border-color: var(--saffron);
            box-shadow: 0 0 22px rgba(255, 153, 51, 0.35);
        }

        .nav-logo-text {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
            min-width: 0;
        }

        .nav-logo-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.45rem;
            font-weight: 500;
            line-height: 1.1;
            background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 55%, var(--saffron-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            white-space: nowrap;
        }

        .nav-logo-sub {
            font-family: 'Cinzel', serif;
            font-size: 0.58rem;
            letter-spacing: 0.32em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.72);
            white-space: nowrap;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
            justify-self: end;
        }

        .nav-cta-desktop {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.65rem 1.75rem;
            border-radius: 40px;
            border: 1px solid rgba(212, 175, 55, 0.55);
            color: var(--gold-light) !important;
            font-family: 'Cinzel', serif;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            text-decoration: none;
            background: rgba(10, 5, 3, 0.35);
            backdrop-filter: blur(6px);
            transition: var(--transition);
            white-space: nowrap;
        }

        .nav-cta-desktop:hover {
            background: var(--gold);
            color: var(--dark) !important;
            border-color: var(--gold);
            box-shadow: 0 0 22px var(--gold-glow);
            transform: translateY(-2px);
        }

        .mobile-menu-btn {
            display: none;
            cursor: pointer;
            z-index: 1001;
            padding: 0.25rem;
        }

        .mobile-menu-btn .bar {
            width: 25px;
            height: 2px;
            background: var(--gold);
            margin: 5px 0;
            transition: 0.4s;
        }

        .mobile-menu-btn.active .bar:nth-child(1) {
            transform: rotate(-45deg) translate(-5px, 6px);
        }

        .mobile-menu-btn.active .bar:nth-child(2) {
            opacity: 0;
        }

        .mobile-menu-btn.active .bar:nth-child(3) {
            transform: rotate(45deg) translate(-5px, -6px);
        }

        .nav-links {
            display: flex;
            gap: 1.75rem;
            list-style: none;
            align-items: center;
            justify-self: center;
            margin: 0;
            padding: 0;
        }

        .nav-links>li:not(.mobile-lang):not(.nav-cta-item) {
            flex-shrink: 0;
        }

        .nav-links a {
            text-decoration: none;
            color: rgba(255, 248, 240, 0.88);
            font-family: 'Cinzel', serif;
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            transition: color 0.35s;
            position: relative;
            white-space: nowrap;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, var(--saffron), var(--gold));
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.35s ease;
        }

        .nav-links a:hover {
            color: var(--gold-light);
        }

        .nav-links a:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .nav-cta {
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold-light) !important;
            padding: 0.7rem 2.2rem;
            border-radius: 40px;
            transition: var(--transition) !important;
        }

        .nav-cta:hover {
            background: var(--gold) !important;
            color: var(--dark) !important;
            box-shadow: 0 0 20px var(--gold-glow);
        }

        .nav-cta-item {
            display: none;
        }

        /* HERO */
        #hero {
            min-height: 100vh;
            height: 100vh;
            box-sizing: border-box;
            padding-top: 5.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
            position: relative;
        }

        .hero-slider {
            position: absolute;
            inset: 0;
            z-index: 1;
            overflow: hidden;
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
            overflow: hidden;
        }

        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.05);
            transition: transform 10s linear;
        }

        .hero-slide.active {
            opacity: 1;
            z-index: 2;
        }

        .hero-slide.active img {
            transform: scale(1.15);
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(10, 5, 3, 0.6) 0%, rgba(45, 8, 8, 0.45) 50%, rgba(10, 5, 3, 0.95) 100%);
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 3;
            max-width: 950px;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0 1.5rem;
        }

        .hero-divider {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
            margin-top: 0.5rem;
        }

        .hero-divider::before,
        .hero-divider::after {
            content: '';
            width: 80px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }

        .hero-divider span {
            color: var(--gold-light);
            font-size: 0.85rem;
            letter-spacing: 0.5em;
            text-transform: uppercase;
            font-family: 'Cinzel', serif;
        }

        .hero-title {
            font-size: clamp(3.5rem, 8vw, 7rem);
            font-weight: 400;
            color: var(--white);
            line-height: 1.05;
            margin-bottom: 2rem;
            text-shadow: 0 10px 40px rgba(0, 0, 0, 0.8);
            opacity: 0;
        }

        .hero-title em {
            font-style: italic;
            color: var(--gold);
            display: block;
            margin-top: 0.2em;
        }

        .hero-tagline {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1.4rem, 2.5vw, 1.8rem);
            color: rgba(255, 255, 255, 0.85);
            font-style: italic;
            letter-spacing: 0.08em;
            margin-bottom: 3.5rem;
            opacity: 0;
        }

        .hero-buttons {
            display: flex;
            gap: 2rem;
            opacity: 0;
        }

        .hero-scroll {
            position: absolute;
            bottom: 2.5rem;
            z-index: 3;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            opacity: 0;
        }

        .hero-scroll span {
            font-size: 0.7rem;
            letter-spacing: 0.4em;
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
            font-family: 'Inter', sans-serif;
        }

        .scroll-indicator {
            width: 1px;
            height: 70px;
            background: rgba(255, 255, 255, 0.15);
            position: relative;
            overflow: hidden;
        }

        .scroll-indicator::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 1px;
            height: 50%;
            background: var(--gold);
            animation: scrollDown 2s cubic-bezier(0.77, 0, 0.175, 1) infinite;
        }

        .hero-social-proof {
            position: absolute;
            bottom: 8rem;
            right: 3rem;
            z-index: 3;
            background: rgba(10, 5, 3, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 8px;
            padding: 1rem 1.5rem;
            text-align: center;
            animation: fadeInRight 1s ease 2s both;
        }

        .hero-social-proof .booking-count {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: var(--gold-light);
            display: block;
        }

        .hero-social-proof .booking-label {
            font-family: 'Inter', sans-serif;
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scrollDown {
            0% {
                transform: translateY(-100%);
                opacity: 1;
            }

            100% {
                transform: translateY(200%);
                opacity: 0;
            }
        }

        /* ABOUT */
        #about {
            background: var(--cream);
            overflow: hidden;
        }

        #about::before {
            content: 'ॐ';
            position: absolute;
            right: -5rem;
            top: 40%;
            font-size: 35rem;
            color: var(--parchment);
            line-height: 1;
            pointer-events: none;
            z-index: 1;
            opacity: 0.7;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6rem;
            align-items: center;
        }

        .about-image-stack {
            position: relative;
            height: 600px;
        }

        .about-img-main {
            position: absolute;
            top: 0;
            left: 0;
            width: 80%;
            height: 85%;
            overflow: hidden;
            border-radius: 4px;
            box-shadow: 25px 25px 0 var(--parchment), 28px 28px 0 var(--gold);
            z-index: 2;
        }

        .about-img-accent {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 55%;
            height: 55%;
            overflow: hidden;
            border-radius: 4px;
            border: 8px solid var(--cream);
            box-shadow: var(--shadow-hover);
            z-index: 3;
        }

        .about-badge {
            position: absolute;
            bottom: 3rem;
            left: -1.5rem;
            background: var(--maroon);
            color: var(--gold-light);
            padding: 1.5rem 2rem;
            text-align: center;
            border-radius: 4px;
            z-index: 4;
            box-shadow: var(--shadow-hover);
        }

        .about-badge strong {
            display: block;
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 400;
            color: var(--gold-light);
        }

        .about-badge span {
            font-size: 0.8rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            font-family: 'Inter', sans-serif;
        }

        .about-text p {
            font-size: 1.25rem;
            line-height: 1.9;
            color: var(--text-muted);
            margin-bottom: 1.8rem;
        }

        .about-text p:first-of-type {
            font-size: 1.4rem;
            color: var(--text);
            font-style: italic;
        }

        .about-guide {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-top: 3rem;
            padding: 2rem;
            border-left: 4px solid var(--saffron);
            background: var(--saffron-pale);
            border-radius: 0 8px 8px 0;
        }

        .guide-avatar {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            flex-shrink: 0;
            border: 3px solid var(--gold);
            overflow: hidden;
            background: var(--maroon-deep);
            box-shadow: 0 4px 18px rgba(107, 26, 26, 0.18);
        }

        .guide-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 28%;
            display: block;
        }

        .guide-info strong {
            display: block;
            font-family: 'Playfair Display', serif;
            color: var(--maroon);
            font-size: 1.3rem;
            margin-bottom: 0.35rem;
        }

        .guide-info .guide-role {
            display: block;
            font-family: 'Inter', sans-serif;
            font-size: 0.8rem;
            color: var(--saffron-dark);
            letter-spacing: 0.12em;
            text-transform: uppercase;
            font-weight: 600;
        }

        .guide-info .guide-bio {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.12rem;
            line-height: 1.6;
            color: var(--text);
            font-style: italic;
            margin: 0.75rem 0 0;
            max-width: 38rem;
            letter-spacing: 0.02em;
        }

        /* WALKS */
        #walks {
            background: var(--dark);
            position: relative;
        }

        #walks::before {
            content: '';
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(45deg, transparent, transparent 40px, rgba(255, 255, 255, 0.01) 40px, rgba(255, 255, 255, 0.01) 41px);
        }

        .walks-intro {
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.7);
            max-width: 650px;
            line-height: 1.8;
            margin-bottom: 4rem;
            font-style: italic;
        }

        .walks-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .walk-card {
            position: relative;
            overflow: hidden;
            border-radius: 6px;
            background: #000;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .walk-card.featured {
            grid-column: span 2;
        }

        .walk-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.8), 0 0 25px rgba(212, 175, 55, 0.15);
            border-color: rgba(212, 175, 55, 0.3);
        }

        .walk-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            display: block;
            transition: transform 1s var(--transition);
            filter: brightness(0.7) saturation(0.8);
        }

        .walk-card.featured .walk-img {
            height: 450px;
        }

        .walk-card:hover .walk-img {
            transform: scale(1.08);
            filter: brightness(0.9) saturation(1.1);
        }

        .walk-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(10, 5, 3, 0.95) 0%, rgba(10, 5, 3, 0.4) 50%, transparent 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 2rem;
        }

        .walk-tag {
            display: inline-block;
            background: var(--saffron);
            color: var(--white);
            font-family: 'Inter', sans-serif;
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            padding: 0.4rem 1rem;
            border-radius: 2px;
            margin-bottom: 1rem;
            align-self: flex-start;
            font-weight: 600;
        }

        .walk-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--gold-light);
            margin-bottom: 0.8rem;
            line-height: 1.3;
        }

        .walk-card.featured .walk-title {
            font-size: 2.2rem;
        }

        .walk-meta {
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 1rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .walk-price {
            display: inline-block;
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            color: var(--gold);
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.3);
            padding: 0.3rem 0.8rem;
            border-radius: 3px;
            margin-bottom: 0.8rem;
        }

        .walk-desc {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
            margin-bottom: 1.5rem;
            display: none;
        }

        .walk-card.featured .walk-desc {
            display: block;
        }

        .walk-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gold-light);
            font-family: 'Cinzel', serif;
            font-size: 0.95rem;
            letter-spacing: 0.15em;
            text-decoration: none;
            text-transform: uppercase;
            padding-bottom: 4px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.4);
            transition: var(--transition);
        }

        .walk-link:hover {
            color: var(--saffron-light);
            border-color: var(--saffron-light);
            gap: 1rem;
        }

        /* MODAL */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(10px);
            z-index: 50000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
        }

        .modal-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        .modal-box {
            background: var(--maroon-darkest);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 10px;
            max-width: 750px;
            width: 100%;
            max-height: 85vh;
            overflow-y: auto;
            transform: translateY(40px) scale(0.96);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.8);
            position: relative;
        }

        .modal-overlay.open .modal-box {
            transform: translateY(0) scale(1);
        }

        .modal-hero-img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
        }

        .modal-body {
            padding: 2.5rem;
        }

        .modal-tag {
            display: inline-block;
            background: var(--saffron);
            color: white;
            font-family: 'Inter', sans-serif;
            font-size: 0.7rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            padding: 0.3rem 0.8rem;
            border-radius: 2px;
            margin-bottom: 1rem;
        }

        .modal-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--gold-light);
            margin-bottom: 0.5rem;
        }

        .modal-meta {
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.5);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }

        .modal-desc {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.75);
            line-height: 1.85;
            margin-bottom: 1.5rem;
        }

        .modal-highlights {
            list-style: none;
            margin-bottom: 2rem;
        }

        .modal-highlights li {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            color: rgba(255, 255, 255, 0.7);
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .modal-highlights li::before {
            content: '✦';
            color: var(--saffron);
            font-size: 0.7rem;
        }

        .modal-price {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--gold-light);
            margin-bottom: 1.5rem;
        }

        .modal-price sub {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.5);
            font-family: 'Inter', sans-serif;
        }

        .modal-footer {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .modal-close {
            position: absolute;
            top: 1rem;
            right: 1.5rem;
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.5);
            font-size: 2rem;
            cursor: pointer;
            transition: color 0.3s;
            line-height: 1;
        }

        .modal-close:hover {
            color: var(--gold-light);
        }

        /* PRICING */
        #pricing {
            background: var(--parchment);
            position: relative;
            overflow: hidden;
        }

        #pricing::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.08), transparent 70%);
            pointer-events: none;
        }

        .pricing-intro {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 4rem;
            font-size: 1.15rem;
            color: var(--text-muted);
            font-style: italic;
            line-height: 1.7;
        }

        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .pricing-card {
            background: var(--white);
            border-radius: 16px;
            padding: 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(139, 0, 0, 0.05);
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .pricing-card-img {
            width: 100%;
            height: 180px;
            position: relative;
            overflow: hidden;
            background: #111;
        }

        .pricing-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .pricing-card:hover .pricing-card-img img {
            transform: scale(1.08);
        }

        .pricing-card-img::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 40%, rgba(0, 0, 0, 0.5));
            z-index: 1;
        }

        .pricing-card-body {
            padding: 2.25rem 1.75rem 2.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .pricing-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--saffron), var(--gold));
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 2;
        }

        .pricing-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(139, 0, 0, 0.08);
            border-color: rgba(255, 153, 51, 0.3);
        }

        .pricing-card:hover::before {
            transform: scaleX(1);
        }

        .pricing-card.popular {
            background: linear-gradient(135deg, #4A0000 0%, var(--maroon-deep) 100%);
            color: white;
            border: 2px solid var(--gold);
            box-shadow: 0 15px 35px rgba(74, 0, 0, 0.25);
        }

        .pricing-card.popular::before {
            display: none;
        }

        .pricing-card.popular:hover {
            box-shadow: 0 25px 50px rgba(74, 0, 0, 0.35), 0 0 20px rgba(212, 175, 55, 0.3);
            transform: translateY(-14px);
        }

        .popular-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: linear-gradient(135deg, var(--gold) 0%, #B8860B 100%);
            color: var(--maroon-deep);
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            font-size: 0.65rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            padding: 0.35rem 0.9rem;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            z-index: 2;
        }

        .pricing-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
            display: inline-block;
            opacity: 0.8;
        }

        .pricing-name {
            font-family: 'Cinzel', serif;
            font-size: 1.05rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--maroon);
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        .pricing-card.popular .pricing-name {
            color: var(--gold-light);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .pricing-amount {
            font-family: 'Playfair Display', serif;
            font-size: 3.25rem;
            font-weight: 500;
            color: var(--maroon-deep);
            line-height: 1;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: baseline;
            justify-content: center;
        }

        .pricing-amount sub {
            font-size: 1.8rem;
            bottom: 0;
            margin-right: 2px;
        }

        .pricing-card.popular .pricing-amount {
            color: var(--white);
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .pricing-per {
            font-family: 'Inter', sans-serif;
            font-size: 0.8rem;
            color: var(--text-muted);
            text-transform: lowercase;
            letter-spacing: 0.05em;
            margin-bottom: 2.25rem;
        }

        .pricing-card.popular .pricing-per {
            color: rgba(255, 255, 255, 0.6);
        }

        .pricing-features {
            list-style: none;
            text-align: left;
            margin-bottom: 2.5rem;
            flex-grow: 1;
        }

        .pricing-features li {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-family: 'Inter', sans-serif;
            font-size: 0.92rem;
            color: var(--text-dark);
            padding: 0.7rem 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
        }

        .pricing-card.popular .pricing-features li {
            color: rgba(255, 255, 255, 0.85);
            border-color: rgba(255, 255, 255, 0.08);
        }

        .pricing-features li::before {
            content: '🔸';
            font-size: 0.65rem;
            flex-shrink: 0;
        }

        .pricing-card.popular .pricing-features li::before {
            content: '🪔';
            font-size: 0.85rem;
        }

        /* Buttons styling in pricing */
        .pricing-card .btn-primary {
            display: block;
            text-align: center;
            font-size: 0.85rem;
            padding: 1rem 2rem !important;
            border-radius: 30px !important;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            transition: all 0.3s;
        }

        .pricing-card:not(.popular) .btn-primary {
            background: transparent !important;
            color: var(--maroon) !important;
            border: 2px solid var(--maroon) !important;
            box-shadow: none !important;
        }

        .pricing-card:not(.popular) .btn-primary:hover {
            background: var(--maroon) !important;
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 0, 0, 0.15) !important;
        }

        .pricing-card.popular .btn-primary {
            background: linear-gradient(135deg, var(--gold) 0%, #B8860B 100%) !important;
            color: var(--maroon-deep) !important;
            border: none !important;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3) !important;
        }

        .pricing-card.popular .btn-primary:hover {
            background: linear-gradient(135deg, #FFF 0%, var(--gold-light) 100%) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.5) !important;
        }

        .pricing-note {
            font-family: 'Inter', sans-serif;
            font-size: 0.78rem;
            color: var(--text-muted);
            font-style: italic;
            text-align: center;
            margin-top: 3rem;
        }

        /* ARATI */
        #arati {
            background: var(--maroon-deep);
            position: relative;
        }

        .arati-inner {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            min-height: 550px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow-dark);
            border: 1px solid rgba(212, 175, 55, 0.1);
        }

        .arati-visual {
            background: url('https://images.unsplash.com/photo-1616077168712-fc6c788db4af?q=80&w=1200&auto=format&fit=crop') center/cover;
            position: relative;
        }

        .arati-visual::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, transparent 50%, var(--maroon-darkest));
        }

        .arati-content {
            background: var(--maroon-darkest);
            padding: 5rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-left: 1px solid rgba(212, 175, 55, 0.1);
        }

        .arati-content p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.15rem;
            line-height: 1.85;
            margin-bottom: 1.5rem;
        }

        .arati-price {
            display: inline-flex;
            align-items: baseline;
            gap: 0.5rem;
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.3);
            padding: 1rem 2rem;
            border-radius: 4px;
            margin-bottom: 2rem;
            align-self: flex-start;
        }

        .arati-price strong {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--gold-light);
            font-weight: 500;
        }

        .arati-price span {
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        /* 3D Floating Background Elements (Temples & Boats) */
        .floating-bg-3d {
            position: absolute;
            pointer-events: none;
            user-select: none;
            z-index: 1;
            opacity: 0.28; /* perfectly visible and elegant backdrop watermark */
            will-change: transform;
            transition: opacity 0.5s;
        }

        .floating-temple-3d {
            animation: float3D 24s infinite ease-in-out;
        }

        .floating-boat-3d {
            animation: drift3D 32s infinite ease-in-out;
        }

        @keyframes float3D {
            0% {
                transform: translateY(0) rotate(0deg) scale(1);
            }
            33% {
                transform: translateY(-30px) translateX(20px) rotate(4deg) scale(1.03);
            }
            66% {
                transform: translateY(20px) translateX(-15px) rotate(-5deg) scale(0.97);
            }
            100% {
                transform: translateY(0) rotate(0deg) scale(1);
            }
        }

        @keyframes drift3D {
            0% {
                transform: translateX(-35px) translateY(0) rotate(-1deg) scale(1);
            }
            50% {
                transform: translateX(40px) translateY(-20px) rotate(3deg) scale(1.05);
            }
            100% {
                transform: translateX(-35px) translateY(0) rotate(-1deg) scale(1);
            }
        }

        /* WHY */
        #why {
            background: var(--parchment);
            position: relative;
            text-align: center;
        }

        .why-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2.5rem;
            margin-top: 5rem;
        }

        .why-card {
            text-align: left;
            padding: 0;
            background: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow-soft);
            position: relative;
            overflow: hidden;
            transition: var(--transition);
            border-bottom: 4px solid transparent;
            display: flex;
            flex-direction: column;
        }

        .why-card::before {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(to right, var(--saffron), var(--gold));
            transform: scaleX(0);
            transition: transform 0.5s var(--transition);
            z-index: 3;
        }

        .why-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
        }

        .why-card:hover::before {
            transform: scaleX(1);
        }

        .why-card-img {
            width: 100%;
            height: 220px;
            position: relative;
            overflow: hidden;
            background: #111;
        }

        .why-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .why-card:hover .why-card-img img {
            transform: scale(1.08);
        }

        .why-card-img::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 60%, rgba(0, 0, 0, 0.4));
            z-index: 1;
        }

        .why-icon-badge {
            position: absolute;
            top: 195px;
            right: 1.5rem;
            width: 50px;
            height: 50px;
            background: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
            z-index: 2;
            border: 1px solid rgba(255, 153, 51, 0.15);
            transition: var(--transition);
        }

        .why-card:hover .why-icon-badge {
            transform: scale(1.1) rotate(5deg);
            background: linear-gradient(135deg, var(--white), #fff9f2);
        }

        .why-card-body {
            padding: 2rem 1.75rem 2.25rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .why-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            color: var(--maroon);
            margin-bottom: 0.75rem;
            line-height: 1.4;
        }

        .why-card p {
            font-family: 'Inter', sans-serif;
            font-size: 0.92rem;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* GALLERY */
        #gallery {
            background: var(--white);
            padding: 8rem 0;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: 250px 250px;
            gap: 15px;
            margin-top: 3rem;
        }

        .gallery-item {
            overflow: hidden;
            position: relative;
            border-radius: 6px;
            cursor: crosshair;
        }

        .gallery-item:nth-child(1) {
            grid-column: span 2;
            grid-row: span 2;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.25, 1, 0.5, 1), filter 0.5s;
            filter: saturate(0.8) brightness(0.85);
        }

        .gallery-item:hover img {
            transform: scale(1.1);
            filter: saturate(1.1) brightness(1.1);
        }

        .gallery-item::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent 50%, rgba(10, 5, 3, 0.6));
            opacity: 0;
            transition: opacity 0.5s;
            pointer-events: none;
        }

        .gallery-item:hover::after {
            opacity: 1;
        }

        /* TESTIMONIALS */
        #testimonials {
            background: var(--cream);
            overflow: hidden;
        }

        .testimonials-outer {
            overflow: hidden;
            position: relative;
        }

        .testimonials-track {
            display: flex;
            gap: 2.5rem;
            margin-top: 4rem;
            padding-bottom: 2rem;
            padding-left: 10vw;
            width: max-content;
        }

        .testimonial-card {
            width: 450px;
            background: var(--white);
            padding: 3rem;
            border-radius: 6px;
            border-top: 4px solid var(--saffron);
            box-shadow: var(--shadow-soft);
            position: relative;
            flex-shrink: 0;
        }

        .testimonial-card::before {
            content: '\201C';
            position: absolute;
            top: 1rem;
            right: 2rem;
            font-family: 'Playfair Display', serif;
            font-size: 8rem;
            color: var(--parchment);
            line-height: 1;
            opacity: 0.5;
        }

        .testimonial-text {
            font-style: italic;
            font-size: 1.15rem;
            line-height: 1.8;
            color: var(--text);
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .author-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--gold-light);
        }

        .author-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            color: var(--maroon);
            font-weight: 600;
        }

        .author-from {
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            color: var(--text-muted);
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-top: 0.2rem;
        }

        .stars {
            color: var(--saffron);
            font-size: 1.1rem;
            margin-bottom: 1rem;
            letter-spacing: 2px;
        }

        /* MOBILE TESTIMONIALS SLIDER */
        .testi-dots {
            display: none;
            justify-content: center;
            gap: 0.6rem;
            margin-top: 1.5rem;
        }

        .testi-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.2);
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            padding: 0;
        }

        .testi-dot.active {
            background: var(--saffron);
            width: 24px;
            border-radius: 4px;
        }

        .testi-nav-btns {
            display: none;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .testi-nav-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(0, 0, 0, 0.15);
            background: var(--white);
            box-shadow: var(--shadow-soft);
            cursor: pointer;
            font-size: 1rem;
            color: var(--maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .testi-nav-btn:hover {
            background: var(--saffron);
            color: white;
            border-color: var(--saffron);
        }

        /* REVIEWS */
        #reviews {
            background: var(--dark);
            padding: 6rem 0;
        }

        .reviews-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .google-rating-summary {
            display: flex;
            align-items: center;
            gap: 2rem;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(212, 175, 55, 0.2);
            padding: 1.5rem 2.5rem;
            border-radius: 8px;
        }

        .g-logo {
            font-family: 'Cinzel', serif;
            font-size: 2rem;
            background: linear-gradient(135deg, #4285f4, #ea4335, #fbbc05, #34a853);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .g-score {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: var(--gold-light);
            line-height: 1;
        }

        .g-meta span {
            display: block;
            color: rgba(255, 255, 255, 0.5);
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
        }

        .g-meta .g-stars {
            font-size: 1.4rem;
            color: #fbbc05;
            letter-spacing: 2px;
        }

        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .review-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 8px;
            padding: 1.8rem;
            transition: var(--transition);
        }

        .review-card:hover {
            background: rgba(255, 255, 255, 0.07);
            border-color: rgba(212, 175, 55, 0.2);
            transform: translateY(-4px);
        }

        .review-stars {
            color: #fbbc05;
            font-size: 1rem;
            letter-spacing: 2px;
            margin-bottom: 0.8rem;
        }

        .review-text {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 1.2rem;
            font-style: italic;
        }

        .review-author {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .review-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--saffron);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            color: white;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .review-name {
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        .review-date {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.35);
        }

        .review-google-link {
            color: var(--saffron-light);
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 153, 51, 0.35);
        }

        .review-google-link:hover {
            color: var(--saffron);
        }

        .review-text--link {
            font-style: normal;
        }

        .review-text--link a {
            color: var(--gold-light);
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
        }

        #google-reviews-grid:empty {
            min-height: 120px;
        }

        /* INSTAGRAM */
        #instagram {
            background: var(--cream);
            padding: 6rem 0;
        }

        .insta-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2.5rem;
        }

        .insta-handle {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .insta-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: white;
        }

        .insta-name {
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            color: var(--maroon);
            letter-spacing: 0.1em;
        }

        .insta-name span {
            display: block;
            font-family: 'Inter', sans-serif;
            font-size: 0.75rem;
            color: var(--text-muted);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .insta-follow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.5rem;
            background: linear-gradient(45deg, #f09433, #dc2743, #bc1888);
            color: white;
            border-radius: 20px;
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
        }

        .insta-follow:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(220, 39, 67, 0.4);
        }

        .insta-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 8px;
        }

        .insta-post {
            aspect-ratio: 1;
            overflow: hidden;
            border-radius: 4px;
            position: relative;
            cursor: pointer;
        }

        .insta-post img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease, filter 0.5s;
            filter: saturate(0.8);
        }

        .insta-post:hover img {
            transform: scale(1.1);
            filter: saturate(1.2) brightness(0.85);
        }

        .insta-post::after {
            content: '❤';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .insta-post:hover::after {
            opacity: 1;
        }

        /* SOCIAL PROOF COUNTER */
        #social-proof {
            background: var(--maroon);
            padding: 3rem 0;
        }

        .proof-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
        }

        .proof-item {
            text-align: center;
            padding: 2rem;
        }

        .proof-number {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 400;
            color: var(--gold-light);
            display: block;
            line-height: 1;
        }

        .proof-label {
            font-family: 'Inter', sans-serif;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.55);
            text-transform: uppercase;
            letter-spacing: 0.2em;
            margin-top: 0.5rem;
        }

        /* FAQ */
        #faq {
            background: var(--white);
        }

        .faq-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 4rem;
        }

        .faq-item {
            border: 1px solid rgba(0, 0, 0, 0.07);
            border-radius: 6px;
            overflow: hidden;
            transition: var(--transition);
        }

        .faq-item:hover {
            border-color: rgba(255, 153, 51, 0.3);
            box-shadow: var(--shadow-soft);
        }

        .faq-question {
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            background: var(--cream);
            gap: 1rem;
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            color: var(--text);
            border: none;
            width: 100%;
            text-align: left;
        }

        .faq-question:hover {
            background: var(--saffron-pale);
        }

        .faq-toggle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--saffron-pale);
            border: 1px solid rgba(255, 153, 51, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.2rem;
            color: var(--saffron);
            transition: all 0.3s;
            font-family: sans-serif;
        }

        .faq-item.open .faq-toggle {
            background: var(--saffron);
            color: white;
            transform: rotate(45deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, padding 0.3s ease;
            background: white;
        }

        .faq-item.open .faq-answer {
            max-height: 300px;
        }

        .faq-answer-inner {
            padding: 1.5rem 2rem;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            color: var(--text-muted);
            line-height: 1.75;
        }

        /* CALENDAR */
        #availability {
            background: var(--parchment);
        }

        .calendar-wrapper {
            background: var(--white);
            border-radius: 10px;
            padding: 3rem;
            box-shadow: var(--shadow-soft);
            max-width: 900px;
            margin: 3rem auto 0;
            border: 1px solid rgba(0, 0, 0, 0.06);
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .cal-nav {
            background: none;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 6px;
            padding: 0.5rem 1rem;
            cursor: pointer;
            font-size: 1.2rem;
            color: var(--maroon);
            transition: all 0.3s;
        }

        .cal-nav:hover {
            background: var(--saffron);
            color: white;
            border-color: var(--saffron);
        }

        .cal-month {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--maroon-deep);
        }

        .cal-days-header {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
            margin-bottom: 8px;
        }

        .cal-day-name {
            text-align: center;
            font-family: 'Inter', sans-serif;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            padding: 0.5rem 0;
        }

        .cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
        }

        .cal-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            cursor: default;
            position: relative;
            transition: all 0.3s;
        }

        .cal-day.empty {
            background: transparent;
        }

        .cal-day.past {
            color: #ccc;
            background: #f9f9f9;
        }

        .cal-day.available {
            background: rgba(34, 197, 94, 0.1);
            color: var(--text);
            cursor: pointer;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .cal-day.available:hover {
            background: rgba(34, 197, 94, 0.2);
            transform: scale(1.08);
        }

        .cal-day.limited {
            background: rgba(255, 153, 51, 0.12);
            color: var(--saffron-dark);
            cursor: pointer;
            border: 1px solid rgba(255, 153, 51, 0.3);
        }

        .cal-day.limited:hover {
            background: rgba(255, 153, 51, 0.2);
            transform: scale(1.08);
        }

        .cal-day.full {
            background: rgba(220, 38, 38, 0.08);
            color: #dc2626;
            text-decoration: line-through;
        }

        .cal-day.today {
            font-weight: 700;
            box-shadow: 0 0 0 2px var(--gold);
            background: var(--gold-pale);
            color: var(--maroon);
        }

        .cal-legend {
            display: flex;
            gap: 2rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .cal-legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-family: 'Inter', sans-serif;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .cal-legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 3px;
        }

        .cal-selected-info {
            margin-top: 1.5rem;
            padding: 1.2rem 1.5rem;
            background: var(--saffron-pale);
            border: 1px solid rgba(255, 153, 51, 0.3);
            border-radius: 6px;
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            color: var(--maroon);
            display: none;
        }

        .cal-selected-info.show {
            display: block;
        }

        /* BOAT */
        #boat {
            background: var(--maroon);
            position: relative;
            overflow: hidden;
        }

        .boat-inner {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 6rem;
            align-items: center;
        }

        .boat-content p {
            color: rgba(255, 255, 255, 0.75);
            font-size: 1.25rem;
            line-height: 1.85;
            margin-bottom: 2rem;
            font-style: italic;
        }

        .boat-options {
            display: flex;
            gap: 1.5rem;
            margin: 2.5rem 0;
        }

        .boat-option {
            flex: 1;
            background: rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(212, 175, 55, 0.3);
            padding: 1.5rem;
            text-align: center;
            border-radius: 6px;
            transition: var(--transition);
        }

        .boat-option:hover {
            background: rgba(0, 0, 0, 0.4);
            transform: translateY(-5px);
            border-color: var(--gold);
        }

        .boat-option .icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .boat-option strong {
            display: block;
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            color: var(--gold-light);
            margin-bottom: 0.4rem;
        }

        .boat-option span {
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .boat-price-tag {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--gold-light);
            font-weight: 500;
            margin-bottom: 2rem;
        }

        .boat-price-tag sub {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.6);
            font-family: 'EB Garamond', serif;
            font-weight: 400;
            font-style: italic;
            margin-left: 0.5rem;
        }

        .boat-visual {
            height: 550px;
            border-radius: 8px;
            box-shadow: -25px 25px 0 rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .boat-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .boat-visual::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(107, 26, 26, 0.4), transparent 60%);
            border-radius: 8px;
        }

        /* BOOKING */
        #booking {
            background: var(--dark);
            position: relative;
            overflow: hidden;
        }

        #booking::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1541091523428-2d887a0bfa1e?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;
            background-attachment: fixed;
            opacity: 0.15;
            z-index: 0;
        }

        .booking-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6rem;
            align-items: start;
            position: relative;
            z-index: 2;
        }

        .booking-info p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.25rem;
            line-height: 1.8;
            margin-bottom: 2.5rem;
            font-style: italic;
        }

        .booking-features {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .booking-features li {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.05rem;
            font-family: 'Inter', sans-serif;
        }

        .booking-features li::before {
            content: '✦';
            color: var(--saffron);
            font-size: 1.2rem;
        }

        .booking-form {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(212, 175, 55, 0.2);
            padding: 3.5rem;
            border-radius: 8px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        }

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--gold-light);
            margin-bottom: 2.5rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.8rem;
        }

        .form-group label {
            display: block;
            font-family: 'Inter', sans-serif;
            font-size: 0.8rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 0.6rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: var(--white);
            padding: 1rem 1.2rem;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            border-radius: 4px;
            outline: none;
            transition: var(--transition);
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--saffron);
            box-shadow: 0 0 15px rgba(255, 153, 51, 0.3);
            background: rgba(255, 255, 255, 0.1);
        }

        .form-group select option {
            background: var(--dark);
        }

        .form-group textarea {
            resize: none;
            height: 120px;
        }

        .form-submit {
            width: 100%;
            padding: 1.2rem;
            background: linear-gradient(135deg, var(--saffron), #E67E00);
            color: var(--white);
            border: none;
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            border-radius: 4px;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 1rem;
            box-shadow: 0 5px 20px rgba(255, 153, 51, 0.4);
        }

        .form-submit:hover {
            background: var(--gold);
            color: var(--dark);
            box-shadow: 0 10px 30px var(--gold-glow);
        }

        .payment-note {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-top: 1rem;
            padding: 0.8rem 1.2rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 4px;
        }

        .payment-note span {
            font-family: 'Inter', sans-serif;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.4);
        }

        .payment-icons {
            display: flex;
            gap: 0.5rem;
        }

        .pay-badge {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 3px;
            padding: 0.2rem 0.5rem;
            font-family: 'Inter', sans-serif;
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.5);
            font-weight: 600;
        }

        /* CONTACT */
        #contact {
            background: var(--cream);
            padding: 7rem 0 5rem;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6rem;
            align-items: center;
        }

        .contact-details {
            margin-top: 3rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .contact-item {
            display: flex;
            gap: 1.5rem;
            align-items: flex-start;
        }

        .contact-icon {
            width: 50px;
            height: 50px;
            background: var(--saffron-pale);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.2rem;
            color: var(--saffron);
            border: 1px solid rgba(255, 153, 51, 0.3);
        }

        .contact-item strong {
            display: block;
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 0.4rem;
        }

        .contact-item p {
            font-size: 1.2rem;
            color: var(--text);
        }

        .map-container {
            height: 400px;
            background: var(--parchment);
            border-radius: 6px;
            overflow: hidden;
            position: relative;
            border: 1px solid rgba(0, 0, 0, 0.1);
            box-shadow: var(--shadow-soft);
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
            filter: sepia(0.4) saturate(0.8) hue-rotate(345deg);
        }

        /* FOOTER */
        footer {
            background: var(--maroon-darkest);
            padding: 5rem 0 2rem;
            position: relative;
            color: var(--white);
        }

        .footer-inner {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 5rem;
            margin-bottom: 4rem;
        }

        .footer-brand .nav-logo {
            color: var(--gold-light);
            font-size: 2.2rem;
        }

        .footer-brand p {
            color: rgba(255, 255, 255, 0.5);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-top: 1.5rem;
            max-width: 350px;
            font-style: italic;
        }

        .footer-col h4 {
            font-family: 'Cinzel', serif;
            font-size: 1.2rem;
            color: var(--gold-light);
            margin-bottom: 1.8rem;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 1rem;
        }

        .footer-col ul li a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            transition: color 0.3s;
        }

        .footer-col ul li a:hover {
            color: var(--saffron-light);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-bottom p {
            color: rgba(255, 255, 255, 0.4);
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            letter-spacing: 0.1em;
        }

        .footer-om {
            font-size: 2rem;
            color: rgba(212, 175, 55, 0.5);
        }

        .footer-social {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .social-link:hover {
            background: var(--saffron);
            border-color: var(--saffron);
            color: white;
            transform: translateY(-3px);
        }

        /* GSAP BASE */
        .gsap-reveal,
        .gsap-stagger-card {
            opacity: 0;
        }

        .walks-grid,
        .why-grid {
            min-height: 400px;
        }

        /* LANGUAGE CLASSES */
        .lang-es,
        .lang-it {
            display: none;
        }

        span.lang-es,
        span.lang-it {
            display: none;
        }

        /* Spanish */
        body.spanish .lang-en {
            display: none;
        }

        body.spanish .lang-es {
            display: block;
        }

        body.spanish span.lang-en {
            display: none;
        }

        body.spanish span.lang-es {
            display: inline;
        }

        /* Italian */
        body.italiano .lang-en {
            display: none;
        }

        body.italiano .lang-it {
            display: block;
        }

        body.italiano span.lang-en {
            display: none;
        }

        body.italiano span.lang-it {
            display: inline;
        }

        /* RESPONSIVE */
        @media(max-width:1200px) {
            .nav-inner {
                padding: 0.85rem 1.5rem;
            }

            .nav-links {
                gap: 1.1rem;
            }

            .nav-links a {
                font-size: 0.72rem;
                letter-spacing: 0.1em;
            }

            .nav-logo-name {
                font-size: 1.25rem;
            }

            .nav-cta-desktop {
                padding: 0.55rem 1.25rem;
                font-size: 0.72rem;
            }
        }

        @media(max-width:1024px) {

            .about-grid,
            .booking-grid,
            .contact-grid,
            .arati-inner,
            .boat-inner {
                grid-template-columns: 1fr;
                gap: 4rem;
            }

            .walks-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .why-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                grid-template-rows: auto;
            }

            .gallery-item:nth-child(1) {
                grid-column: span 2;
                grid-row: span 1;
            }

            .footer-inner {
                grid-template-columns: 1fr;
                gap: 3rem;
            }

            .pricing-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .reviews-grid {
                grid-template-columns: 1fr 1fr;
            }

            .faq-grid {
                grid-template-columns: 1fr;
            }

            .insta-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .proof-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:768px) {
            .container {
                padding: 0 1.2rem;
            }

            section {
                padding: 4rem 0;
            }

            .section-title {
                font-size: 2.2rem;
                margin-bottom: 1.5rem;
            }

            .nav-inner {
                padding: 0.75rem 1.2rem;
                display: flex;
                justify-content: space-between;
            }

            .nav-logo-name {
                font-size: 1.2rem;
            }

            .nav-logo-sub {
                font-size: 0.5rem;
                letter-spacing: 0.22em;
            }

            .nav-logo-mark {
                width: 40px;
                height: 40px;
                font-size: 1.15rem;
            }

            .nav-cta-desktop {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .nav-links {
                position: fixed;
                top: 0;
                right: -100%;
                width: 80%;
                height: 100vh;
                background: var(--dark);
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                gap: 1.8rem;
                transition: 0.5s var(--transition);
                z-index: 999;
                box-shadow: -10px 0 30px rgba(0, 0, 0, 0.5);
                overflow-y: auto;
                padding: 2rem;
            }

            .nav-links.active {
                right: 0;
            }

            .nav-links a {
                font-size: 1rem;
            }

            .mobile-lang {
                display: flex;
            }

            .nav-cta-item {
                display: list-item;
            }

            #whatsapp-float {
                bottom: 1.5rem;
                right: 1.2rem;
            }

            .wa-btn {
                width: 52px;
                height: 52px;
            }

            .wa-btn svg {
                width: 26px;
                height: 26px;
            }

            #back-to-top {
                bottom: 5.5rem;
                right: 1.2rem;
                width: 44px;
                height: 44px;
                font-size: 1.1rem;
            }

            #hero {
                padding-top: 4.5rem;
            }

            .hero-title {
                font-size: 2.8rem;
                line-height: 1.15;
            }

            .hero-tagline {
                font-size: 0.95rem;
                margin-bottom: 2.5rem;
            }

            .hero-buttons {
                flex-direction: column;
                width: 100%;
                gap: 1rem;
                padding: 0 1rem;
            }

            .hero-buttons .btn-primary,
            .hero-buttons .btn-outline {
                width: 100%;
                text-align: center;
                padding: 1rem 2rem;
                font-size: 0.85rem;
            }

            #about::before {
                font-size: 18rem;
                right: -2rem;
                top: 50%;
                opacity: 0.3;
            }

            .about-image-stack {
                height: 380px;
                margin-bottom: 2rem;
            }

            .about-img-main {
                width: 85%;
                height: 85%;
            }

            .about-img-accent {
                width: 50%;
                height: 50%;
                border-width: 4px;
            }

            .about-badge {
                left: 1rem;
                bottom: 1rem;
                padding: 0.8rem 1.2rem;
            }

            .about-badge strong {
                font-size: 1.8rem;
            }

            .about-badge span {
                font-size: 0.65rem;
            }

            .about-text p {
                font-size: 1.1rem;
                line-height: 1.7;
                margin-bottom: 1.2rem;
            }

            .about-guide {
                margin-top: 2rem;
                padding: 1.2rem;
                gap: 1rem;
            }

            .guide-avatar {
                width: 80px;
                height: 80px;
            }

            .walks-intro {
                font-size: 1.1rem;
                margin-bottom: 2.5rem;
            }

            .walks-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .walk-card.featured {
                grid-column: span 1;
            }

            .walk-img,
            .walk-card.featured .walk-img {
                height: 240px;
            }

            .walk-overlay {
                padding: 1.5rem;
            }

            .walk-title {
                font-size: 1.3rem;
            }

            /* MOBILE TESTIMONIALS SLIDER */
            .testimonials-outer {
                overflow: hidden;
                width: 100%;
            }

            .testimonials-track {
                display: flex !important;
                flex-direction: row !important;
                width: auto !important;
                transform: translateX(0);
                transition: transform 0.4s cubic-bezier(0.25, 1, 0.5, 1);
                padding: 0 1.2rem;
                margin-top: 2rem;
                gap: 0;
            }

            .testimonial-card {
                width: 100vw !important;
                min-width: 100vw;
                padding: 2rem 1.5rem;
                flex-shrink: 0;
                box-sizing: border-box;
            }

            .testi-dots {
                display: flex;
            }

            .testi-nav-btns {
                display: flex;
            }

            .pricing-grid {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                overflow-x: scroll !important;
                scroll-snap-type: x mandatory !important;
                gap: 1.5rem !important;
                padding: 1.5rem 0.5rem 2.5rem !important;
                scrollbar-width: none !important;
                -ms-overflow-style: none !important;
                justify-content: flex-start !important;
                -webkit-overflow-scrolling: touch;
            }

            .pricing-grid::-webkit-scrollbar {
                display: none !important;
            }

            .pricing-card {
                flex: 0 0 72% !important;
                width: 72% !important;
                scroll-snap-align: center !important;
                box-sizing: border-box !important;
                padding: 0;
                border-radius: 14px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06) !important;
            }

            .pricing-card-img {
                height: 120px;
            }

            .pricing-card-body {
                padding: 1.25rem 1rem 1.5rem;
            }

            .pricing-icon {
                font-size: 1.5rem;
                margin-bottom: 0.5rem;
            }

            .pricing-name {
                font-size: 0.85rem;
                letter-spacing: 0.1em;
                margin-bottom: 0.5rem;
            }

            .pricing-amount {
                font-size: 2.2rem;
            }

            .pricing-amount sub {
                font-size: 1.2rem;
            }

            .pricing-per {
                font-size: 0.7rem;
                margin-bottom: 1.25rem;
            }

            .pricing-features {
                margin-bottom: 1.5rem;
            }

            .pricing-features li {
                font-size: 0.82rem;
                padding: 0.5rem 0;
                gap: 0.5rem;
                line-height: 1.4;
            }

            .pricing-features li::before {
                font-size: 0.55rem;
            }

            .pricing-card.popular .pricing-features li::before {
                font-size: 0.75rem;
            }

            .pricing-card .btn-primary {
                font-size: 0.75rem !important;
                padding: 0.75rem 1.2rem !important;
                letter-spacing: 0.05em;
                border-radius: 20px !important;
            }

            .popular-badge {
                font-size: 0.55rem;
                padding: 0.25rem 0.6rem;
                top: 0.6rem;
                right: 0.6rem;
                letter-spacing: 0.1em;
            }

            .arati-visual {
                height: 250px;
            }

            .arati-content {
                padding: 2.5rem 1.2rem;
            }

            .why-grid {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                overflow-x: scroll !important;
                scroll-snap-type: x mandatory !important;
                gap: 1.5rem !important;
                padding: 1.5rem 0.5rem 2.5rem !important;
                scrollbar-width: none !important;
                -ms-overflow-style: none !important;
                justify-content: flex-start !important;
                -webkit-overflow-scrolling: touch;
            }

            .why-grid::-webkit-scrollbar {
                display: none !important;
            }

            .why-card {
                flex: 0 0 72% !important;
                width: 72% !important;
                scroll-snap-align: center !important;
                box-sizing: border-box !important;
                padding: 0;
                border-radius: 12px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06) !important;
            }

            .why-card-body {
                padding: 1.25rem 1rem 1.5rem;
            }

            .why-card-body h3 {
                font-size: 1.1rem;
                margin-bottom: 0.5rem;
            }

            .why-card-body p {
                font-size: 0.85rem;
                line-height: 1.5;
            }

            .why-card-img {
                height: 140px;
            }

            .why-icon-badge {
                top: 115px;
                right: 1rem;
                width: 42px;
                height: 42px;
                font-size: 1.25rem;
            }

            .reviews-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1.5rem;
                margin-bottom: 2.5rem;
            }

            .google-rating-summary {
                width: 100%;
                justify-content: center;
                padding: 1.2rem;
                gap: 1.5rem;
            }

            .reviews-grid {
                grid-template-columns: 1fr;
                gap: 1.2rem;
            }

            .insta-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1.5rem;
            }

            .insta-follow {
                width: 100%;
                justify-content: center;
            }

            .insta-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 5px;
            }

            .proof-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }

            .proof-item {
                padding: 1rem;
            }

            .proof-number {
                font-size: 2.5rem;
            }

            .proof-label {
                font-size: 0.7rem;
            }

            .faq-grid {
                margin-top: 2rem;
                gap: 1rem;
            }

            .faq-question {
                padding: 1.2rem;
                font-size: 0.95rem;
            }

            .faq-answer-inner {
                padding: 1.2rem;
                font-size: 0.88rem;
            }

            .calendar-wrapper {
                padding: 1.5rem 0.8rem;
                margin-top: 2rem;
            }

            .cal-month {
                font-size: 1.2rem;
            }

            .cal-day-name {
                font-size: 0.7rem;
            }

            .cal-day {
                font-size: 0.8rem;
            }

            .cal-legend {
                gap: 1rem;
            }

            .boat-inner {
                grid-template-columns: 1fr;
                gap: 3rem;
            }

            .boat-visual {
                height: 250px;
                order: -1;
                box-shadow: -15px 15px 0 rgba(0, 0, 0, 0.3);
            }

            .boat-content p {
                font-size: 1.1rem;
            }

            .boat-options {
                flex-direction: column;
                gap: 1rem;
            }

            .boat-price-tag {
                font-size: 2.2rem;
            }

            .booking-grid {
                grid-template-columns: 1fr;
                gap: 3rem;
            }

            .booking-info p {
                font-size: 1.1rem;
            }

            .booking-form {
                padding: 2rem 1.2rem;
            }

            .form-title {
                font-size: 1.6rem;
                margin-bottom: 1.8rem;
            }

            .form-group {
                margin-bottom: 1.2rem;
            }

            .form-group input,
            .form-group select,
            .form-group textarea {
                padding: 0.8rem 1rem;
            }

            .form-submit {
                font-size: 0.95rem;
                padding: 1rem;
            }

            .contact-grid {
                grid-template-columns: 1fr;
                gap: 3rem;
            }

            .map-container {
                height: 280px;
            }

            .footer-inner {
                gap: 2.5rem;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .hero-social-proof {
                display: none !important;
            }

            #lang-toggle {
                top: auto;
                bottom: 7rem;
                transform: none;
                border-radius: 8px 0 0 8px;
            }

            .modal-overlay {
                padding: 1rem 0.8rem;
            }

            .modal-box {
                max-height: 90vh;
            }

            .modal-hero-img {
                height: 180px;
            }

            .modal-body {
                padding: 1.5rem 1.2rem;
            }

            .modal-title {
                font-size: 1.6rem;
            }
        }
    </style>
</head>

<body>

    <div id="custom-cursor">🪔</div>
    <div id="cursor-ring"></div>
    <div id="scroll-progress"></div>

    <!-- LOADING SCREEN -->
    <div id="loading-screen">
        <div class="loading-om">ॐ</div>
        <div class="loading-text">Moksha Walks · Kashi</div>
        <div class="loading-bar-wrap">
            <div class="loading-bar"></div>
        </div>
    </div>

    <div id="back-to-top" onclick="window.scrollTo({top:0,behavior:'smooth'})">↑</div>

    <!-- WHATSAPP -->
    <div id="whatsapp-float">
        <span class="wa-tooltip">Chat on WhatsApp</span>
        <a class="wa-btn"
            href="https://wa.me/916395399175?text=Namaste!%20I%20wish%20to%20book%20a%20sacred%20walk%20in%20Kashi%20(Varanasi)%20with%20Moksha%20Walks.%20Please%20share%20available%20tours%2C%20ghats%2C%20and%20timings."
            target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Moksha Walks">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
            </svg>
        </a>
    </div>

    <!-- LANGUAGE TOGGLE — 3 buttons -->
    <div id="lang-toggle">
        <button type="button" class="lang-btn lang-switch active" data-lang="en" onclick="setLanguage('en')">EN</button>
        <div class="lang-divider"></div>
        <button type="button" class="lang-btn lang-switch" data-lang="es" onclick="setLanguage('es')">ES</button>
        <div class="lang-divider"></div>
        <button type="button" class="lang-btn lang-switch" data-lang="it" onclick="setLanguage('it')">IT</button>
    </div>

    <!-- NAVBAR -->
    <?php include 'components/navbar.php'; ?>

    <!-- HERO -->
    <section id="hero">
        <div class="hero-slider gsap-hero-parallax">
            <div class="hero-slide active"><img
                    src="https://media.istockphoto.com/id/539021864/photo/dhamekh-stupa.jpg?s=1024x1024&w=is&k=20&c=6gkPK38mZ2jP-zi3u03PCBmUvVTPs2ujCuzeqTARixw="
                    alt="Dhamekh Stupa" referrerpolicy="no-referrer"></div>
            <div class="hero-slide"><img
                    src="https://media.istockphoto.com/id/538566852/photo/ghat-of-river-ganges-varanasi-india.jpg?s=1024x1024&w=is&k=20&c=Wk0kPoz_JX8buvbzGwbRn01FKWYA27F8kr-VIG8k934="
                    alt="Varanasi Ghat" referrerpolicy="no-referrer"></div>
            <div class="hero-slide"><img
                    src="https://media.istockphoto.com/id/149074846/photo/holy-indian-sadhu-wearing-an-orange-turban-with-a-red-robe.jpg?s=1024x1024&w=is&k=20&c=Q2hzTqZT6fckRwjQX34xBSaxHT6W-3AkGrz3meG5yKI="
                    alt="Holy Sadhu" referrerpolicy="no-referrer"></div>
            <div class="hero-slide"><img
                    src="https://media.istockphoto.com/id/182509446/photo/morning-landscape-view-of-a-town-on-the-banks-of-the-ganges.jpg?s=1024x1024&w=is&k=20&c=GopZFPBWjp6-mXUqX64WWOZLzn82etayjtI-Jd6HvcQ="
                    alt="Varanasi Landscape" referrerpolicy="no-referrer"></div>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-divider">
                <span>
                    <span class="lang-en">Est. in the Eternal City</span>
                    <span class="lang-es" style="display:none">Fundada en la Ciudad Eterna</span>
                    <span class="lang-it" style="display:none">Fondata nella Città Eterna</span>
                </span>
            </div>
            <h1 class="hero-title">
                <span class="lang-en">Walk Through Time.<em>Experience Moksha.</em></span>
                <span class="lang-es" style="display:none">Camina en el Tiempo.<em>Vive el Moksha.</em></span>
                <span class="lang-it" style="display:none">Cammina nel Tempo.<em>Vivi il Moksha.</em></span>
            </h1>
            <p class="hero-tagline">
                <span class="lang-en">Sacred, Cultural & Historical Journeys in the Heart of Kashi</span>
                <span class="lang-es" style="display:none">Viajes sagrados, culturales e históricos en el corazón de
                    Kashi</span>
                <span class="lang-it" style="display:none">Viaggi Sacri, Culturali e Storici nel Cuore di Kashi</span>
            </p>
            <div class="hero-buttons">
                <a href="#walks" class="btn-primary">
                    <span class="lang-en">Explore Walks</span>
                    <span class="lang-es" style="display:none">Esplora le Caminatas</span>
                    <span class="lang-it" style="display:none">Esplora le Camminate</span>
                </a>
                <a href="#booking" class="btn-outline">
                    <span class="lang-en">Book a Tour</span>
                    <span class="lang-es" style="display:none">Reservar un tour</span>
                    <span class="lang-it" style="display:none">Prenota un Tour</span>
                </a>
            </div>
        </div>
        <div class="hero-social-proof">
            <span class="booking-count" id="bookings-counter">0</span>
            <span class="booking-label">
                <span class="lang-en">Walks booked this week</span>
                <span class="lang-es" style="display:none">Caminatas prenotate questa settimana</span>
                <span class="lang-it" style="display:none">Camminate prenotate questa settimana</span>
            </span>
        </div>
        <div class="hero-scroll">
            <span>
                <span class="lang-en">Scroll</span>
                <span class="lang-es" style="display:none">Desplazar</span>
                <span class="lang-it" style="display:none">Scorri</span>
            </span>
            <div class="scroll-indicator"></div>
        </div>
    </section>

    <!-- SOCIAL PROOF COUNTERS -->
    <section id="social-proof">
        <div class="container">
            <div class="proof-grid">
                <div class="proof-item">
                    <span class="proof-number counter" data-target="1240">0</span>
                    <div class="proof-label">
                        <span class="lang-en">Happy Travelers</span>
                        <span class="lang-es" style="display:none">Viajeros felices</span>
                        <span class="lang-it" style="display:none">Viaggiatori Soddisfatti</span>
                    </div>
                </div>
                <div class="proof-item">
                    <span class="proof-number counter" data-target="7">0</span>
                    <div class="proof-label">
                        <span class="lang-en">Sacred Routes</span>
                        <span class="lang-es" style="display:none">Rutas sagradas</span>
                        <span class="lang-it" style="display:none">Percorsi Sacri</span>
                    </div>
                </div>
                <div class="proof-item">
                    <span class="proof-number counter" data-target="248">0</span>
                    <div class="proof-label">
                        <span class="lang-en">5-Star Reviews</span>
                        <span class="lang-es" style="display:none">Reseñas de 5 estrellas</span>
                        <span class="lang-it" style="display:none">Recensioni 5 Stelle</span>
                    </div>
                </div>
                <div class="proof-item">
                    <span class="proof-number counter" data-target="6">0</span>
                    <div class="proof-label">
                        <span class="lang-en">Years of Experience</span>
                        <span class="lang-es" style="display:none">Años de experiencia</span>
                        <span class="lang-it" style="display:none">Anni di Esperienza</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about">
        <div class="container">
            <div class="about-grid">
                <div class="about-image-stack gsap-reveal">
                    <div class="about-img-main">
                        <img src="https://media.istockphoto.com/id/517525274/photo/varanasi_pray_sadhu.jpg?s=1024x1024&w=is&k=20&c=n3RthmqnjS88j8Q4Zm0Tkusn3J1qJuwHONsSZCPU7i8="
                            alt="Praying Sadhu" referrerpolicy="no-referrer"
                            style="width:100%;height:100%;object-fit:cover;">
                    </div>
                    <div class="about-img-accent gsap-floating-element">
                        <img src="https://media.istockphoto.com/id/2166985958/photo/birds-flying-over-sadhu-on-boat-in-sea-against-sky.jpg?s=1024x1024&w=is&k=20&c=1RiOc5aUOL4YVTroaDXnReGURBsZfYNfZUQ3MyD8Ajs="
                            alt="Sadhu on Boat" referrerpolicy="no-referrer"
                            style="width:100%;height:100%;object-fit:cover;">
                    </div>
                    <div class="about-badge gsap-pop">
                        <strong>7+</strong>
                        <span>
                            <span class="lang-en">Sacred Routes</span>
                            <span class="lang-es" style="display:none">Rutas sagradas</span>
                            <span class="lang-it" style="display:none">Percorsi Sacri</span>
                        </span>
                    </div>
                </div>
                <div class="about-text gsap-reveal" data-delay="0.3">
                    <div class="section-label">
                        <span>
                            <span class="lang-en">Our Story</span>
                            <span class="lang-es" style="display:none">Nuestra historia</span>
                            <span class="lang-it" style="display:none">La Nostra Storia</span>
                        </span>
                    </div>
                    <h2 class="section-title">
                        <span class="lang-en">Not Just Tours —<br><em>Sacred Journeys</em></span>
                        <span class="lang-es" style="display:none">No solo tours —<br><em>viajes sagrados</em></span>
                        <span class="lang-it" style="display:none">Non Solo Tour —<br><em>Viaggi Sacri</em></span>
                    </h2>
                    <p>
                        <span class="lang-en">In the labyrinthine alleys of Kashi, where time stands still and incense
                            mingles with the rising sun, Moksha Walks invites you to take a deeper step.</span>
                        <span class="lang-es" style="display:none">En los laberínticos callejones de Kashi, donde el
                            tiempo se detiene y el incienso se mezcla con el sol naciente, Moksha Walks te invita a dar
                            un paso más profundo.</span>
                        <span class="lang-it" style="display:none">Nei labirintici vicoli di Kashi, dove il tempo si
                            ferma e l'incenso si mescola al sole nascente, Moksha Walks ti invita a fare un passo più
                            profondo.</span>
                    </p>
                    <p>
                        <span class="lang-en">We are spiritual, cultural, and historical journeys into the soul of
                            Varanasi — seamlessly blending devotion with insight, and curiosity with depth.</span>
                        <span class="lang-es" style="display:none">Somos viajes espirituales, culturales e históricos al
                            alma de Varanasi — uniendo devoción e insight, curiosidad y profundidad.</span>
                        <span class="lang-it" style="display:none">Siamo viaggi spirituali, culturali e storici
                            nell'anima di Varanasi — fondendo devozione e conoscenza, curiosità e profondità.</span>
                    </p>
                    <p>
                        <span class="lang-en">From the chants of dawn to the fires of liberation, from hidden temples to
                            the layered stories of empires, saints, and pilgrims — experience Varanasi not as a
                            destination, but as a doorway to the eternal.</span>
                        <span class="lang-es" style="display:none">Desde los cánticos del alba hasta los fuegos de la
                            liberación, desde templos ocultos hasta las historias de imperios, santos y peregrinos —
                            vive Varanasi no como un destino, sino como una puerta a lo eterno.</span>
                        <span class="lang-it" style="display:none">Dal canto dell'alba ai fuochi della liberazione, dai
                            templi nascosti alle storie stratificate di imperi, santi e pellegrini — vivi Varanasi non
                            come una destinazione, ma come una porta verso l'eterno.</span>
                    </p>
                    <div class="about-guide gsap-reveal" data-delay="0.5">
                        <div class="guide-avatar">
                            <img src="subham.png" alt="Shubham Chatterjee — Moksha Walks guide in Kashi" width="92"
                                height="92" loading="lazy" decoding="async">
                        </div>
                        <div class="guide-info">
                            <strong>Shubham Chatterjee</strong>
                            <span class="guide-role">
                                <span class="lang-en">Local Spiritual Guide · Storyteller · History Teacher</span>
                                <span class="lang-es" style="display:none">Guía espiritual local · Narrador · Profesor
                                    de historia</span>
                                <span class="lang-it" style="display:none">Guida Spirituale Locale · Narratore ·
                                    Insegnante di Storia</span>
                            </span>
                            <p class="guide-bio">
                                <span class="lang-en">Born in the lanes of Kashi, he walks beside you through ghats and
                                    galis where history, devotion, and living wisdom meet — so every step feels less
                                    like a tour and more like a sacred conversation with the eternal city.</span>
                                <span class="lang-es" style="display:none">Nacido en los callejones de Kashi, camina a
                                    tu lado por ghats y callejones donde se encuentran historia, devoción y sabiduría
                                    viva — cada paso se siente menos un tour y más una conversación sagrada con la
                                    ciudad eterna.</span>
                                <span class="lang-it" style="display:none">Nato nei vicoli di Kashi, cammina al tuo
                                    fianco tra ghats e viuzze dove storia, devozione e saggezza viva si incontrano —
                                    ogni passo sembra meno un tour e più una conversazione sacra con la città
                                    eterna.</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WALKS -->
    <section id="walks" class="dark-mode-text">
        <div class="container">
            <div class="gsap-reveal">
                <div class="section-label">
                    <span>
                        <span class="lang-en">Experiences</span>
                        <span class="lang-es" style="display:none">Esperienze</span>
                        <span class="lang-it" style="display:none">Esperienze</span>
                    </span>
                </div>
                <h2 class="section-title">
                    <span class="lang-en">Choose Your <em>Sacred Path</em></span>
                    <span class="lang-es" style="display:none">Elige tu <em>camino sagrado</em></span>
                    <span class="lang-it" style="display:none">Scegli il Tuo <em>Percorso Sacro</em></span>
                </h2>
                <p class="walks-intro">
                    <span class="lang-en">Each walk is a portal into ancient wisdom, untold stories, and the living
                        pulse of India's most mystical city. Click any card to learn more.</span>
                    <span class="lang-es" style="display:none">Cada caminata es un portal a la sabiduría antigua,
                        historias no contadas y el pulso vivo de la ciudad más mística de la India. Haz clic en una
                        tarjeta para saber más.</span>
                    <span class="lang-it" style="display:none">Ogni camminata è un portale verso l'antica saggezza,
                        storie inedite e il battito vivo della città più mistica dell'India. Clicca su una scheda per
                        saperne di più.</span>
                </p>
            </div>
            <div class="walks-grid">
                <div class="walk-card featured" onclick="openModal('morning')">
                    <img loading="lazy" class="walk-img"
                        src="https://media.istockphoto.com/id/1150785599/photo/ganga-aarti-puja.jpg?s=1024x1024&w=is&k=20&c=QcoFSFH0_4yzbvmVHFWbYXUrCvCAoYrg4aGS2054BL0="
                        alt="Morning Pilgrimage" referrerpolicy="no-referrer">
                    <div class="walk-overlay">
                        <span class="walk-tag">
                            <span class="lang-en">Morning · 5:30 AM</span>
                            <span class="lang-es" style="display:none">Mañana · 5:30</span>
                            <span class="lang-it" style="display:none">Mattina · 5:30</span>
                        </span>
                        <h3 class="walk-title">
                            <span class="lang-en">Waking the Gods: A Morning Pilgrimage</span>
                            <span class="lang-es" style="display:none">Svegliare gli Dei: Un Pellegrinaggio
                                Mattutino</span>
                            <span class="lang-it" style="display:none">Svegliare gli Dei: Un Pellegrinaggio
                                Mattutino</span>
                        </h3>
                        <div class="walk-meta"><span>⏱</span> 4–5
                            <span class="lang-en">Hours</span>
                            <span class="lang-es" style="display:none">Ore</span>
                            <span class="lang-it" style="display:none">Ore</span>
                        </div>
                        <div class="walk-price">₹1,800 /
                            <span class="lang-en">person</span>
                            <span class="lang-es" style="display:none">persona</span>
                            <span class="lang-it" style="display:none">persona</span>
                        </div>
                        <p class="walk-desc">
                            <span class="lang-en">Begin at Assi Ghat as the horizon glows — witness Subah-e-Banaras,
                                Vedic chants, sacred bathing, a mystic's 17th-century home, and Varanasi's oldest Shiva
                                temple.</span>
                            <span class="lang-es" style="display:none">Comienza en Assi Ghat cuando el horizonte brilla
                                — presencia Subah-e-Banaras, cánticos védicos, baño sagrado, la casa del siglo XVII de
                                un místico y el templo de Shiva más antiguo de Varanasi.</span>
                            <span class="lang-it" style="display:none">Inizia all'Assi Ghat mentre l'orizzonte risplende
                                — assisti al Subah-e-Banaras, canti vedici, bagni sacri, la casa seicentesca di un
                                mistico e il tempio di Shiva più antico di Varanasi.</span>
                        </p>
                        <span class="walk-link">
                            <span class="lang-en">View Details →</span>
                            <span class="lang-es" style="display:none">Detalles →</span>
                            <span class="lang-it" style="display:none">Dettagli →</span>
                        </span>
                    </div>
                </div>
                <div class="walk-card" onclick="openModal('ashes')">
                    <img loading="lazy" class="walk-img"
                        src="https://media.istockphoto.com/id/1212507455/photo/manikarnika-ghat-varanasi.jpg?s=612x612&w=0&k=20&c=asnZJ0j4e3vhRonPZlaxjvscuwn-emCEJAzlvC2dyk4="
                        alt="Ashes to Eternity" referrerpolicy="no-referrer">
                    <div class="walk-overlay">
                        <span class="walk-tag">
                            <span class="lang-en">Life & Death</span>
                            <span class="lang-es" style="display:none">Vita e Morte</span>
                            <span class="lang-it" style="display:none">Vita e Morte</span>
                        </span>
                        <h3 class="walk-title">
                            <span class="lang-en">From Ashes to Eternity</span>
                            <span class="lang-es" style="display:none">Dalle Ceneri all'Eternità</span>
                            <span class="lang-it" style="display:none">Dalle Ceneri all'Eternità</span>
                        </h3>
                        <div class="walk-meta"><span>⏱</span> 4–5 <span class="lang-en">Hours</span><span
                                class="lang-es" style="display:none">Ore</span><span class="lang-it"
                                style="display:none">Ore</span></div>
                        <div class="walk-price">₹1,800 / <span class="lang-en">person</span><span class="lang-es"
                                style="display:none">persona</span><span class="lang-it"
                                style="display:none">persona</span></div>
                        <span class="walk-link"><span class="lang-en">View Details →</span><span class="lang-es"
                                style="display:none">Detalles →</span><span class="lang-it"
                                style="display:none">Dettagli →</span></span>
                    </div>
                </div>
                <div class="walk-card" onclick="openModal('goddess')">
                    <img loading="lazy" class="walk-img"
                        src="https://media.istockphoto.com/id/1888067686/photo/sadhus-performs-his-first-shahi-snan-during-the-hindu-kumbh-mela-celebration-in-hallahabad.jpg?s=612x612&w=0&k=20&c=f5XZcnCvr96S-y8fE7_YJpmfjcuvjHL83XAB61AOQEA="
                        alt="Trail of the Goddess" referrerpolicy="no-referrer">
                    <div class="walk-overlay">
                        <span class="walk-tag"><span class="lang-en">Sacred Feminine</span><span class="lang-es"
                                style="display:none">Sacro Femminile</span><span class="lang-it"
                                style="display:none">Sacro Femminile</span></span>
                        <h3 class="walk-title"><span class="lang-en">Trail of the Goddess</span><span class="lang-es"
                                style="display:none">El sendero de la diosa</span><span class="lang-it"
                                style="display:none">Il Sentiero della Dea</span></h3>
                        <div class="walk-meta"><span>⏱</span> 4–5 <span class="lang-en">Hours</span><span
                                class="lang-es" style="display:none">Ore</span><span class="lang-it"
                                style="display:none">Ore</span></div>
                        <div class="walk-price">₹1,800 / <span class="lang-en">person</span><span class="lang-es"
                                style="display:none">persona</span><span class="lang-it"
                                style="display:none">persona</span></div>
                        <span class="walk-link"><span class="lang-en">View Details →</span><span class="lang-es"
                                style="display:none">Detalles →</span><span class="lang-it"
                                style="display:none">Dettagli →</span></span>
                    </div>
                </div>
                <div class="walk-card" onclick="openModal('labyrinth')">
                    <img loading="lazy" class="walk-img"
                        src="https://i0.wp.com/traveltwosome.com/wp-content/uploads/2015/03/var.jpg?fit=1024%2C768&ssl=1"
                        alt="Great Labyrinth" referrerpolicy="no-referrer">
                    <div class="walk-overlay">
                        <span class="walk-tag"><span class="lang-en">Old City · Afternoon</span><span class="lang-es"
                                style="display:none">Città Vecchia · Tarde</span><span class="lang-it"
                                style="display:none">Città Vecchia · Pomeriggio</span></span>
                        <h3 class="walk-title"><span class="lang-en">The Great Labyrinth of Central Kashi</span><span
                                class="lang-es" style="display:none">Il gran laberinto di Kashi Centrale</span><span
                                class="lang-it" style="display:none">Il Grande Labirinto di Kashi Centrale</span></h3>
                        <div class="walk-meta"><span>⏱</span> 4–5 <span class="lang-en">Hours</span><span
                                class="lang-es" style="display:none">Ore</span><span class="lang-it"
                                style="display:none">Ore</span></div>
                        <div class="walk-price">₹1,800 / <span class="lang-en">person</span><span class="lang-es"
                                style="display:none">persona</span><span class="lang-it"
                                style="display:none">persona</span></div>
                        <span class="walk-link"><span class="lang-en">View Details →</span><span class="lang-es"
                                style="display:none">Detalles →</span><span class="lang-it"
                                style="display:none">Dettagli →</span></span>
                    </div>
                </div>
                <div class="walk-card" onclick="openModal('offtrail')">
                    <img loading="lazy" class="walk-img"
                        src="https://media.istockphoto.com/id/1862689429/photo/varanasi-is-considered-the-spiritual-city-of-india.jpg?s=612x612&w=0&k=20&c=7lfX1un0sVsC0vOWF_UbmfVCAfM4t4Ijsj82mVT8wIE="
                        alt="Off the Trail" referrerpolicy="no-referrer">
                    <div class="walk-overlay">
                        <span class="walk-tag"><span class="lang-en">Off the Beaten Path</span><span class="lang-es"
                                style="display:none">Fuori dai Sentieri Battuti</span><span class="lang-it"
                                style="display:none">Fuori dai Sentieri Battuti</span></span>
                        <h3 class="walk-title"><span class="lang-en">Off the Trail Banaras</span><span class="lang-es"
                                style="display:none">Banaras Fuori Rotta</span><span class="lang-it"
                                style="display:none">Banaras Fuori Rotta</span></h3>
                        <div class="walk-meta"><span>⏱</span> 4.5–5.5 <span class="lang-en">Hours</span><span
                                class="lang-es" style="display:none">Ore</span><span class="lang-it"
                                style="display:none">Ore</span></div>
                        <div class="walk-price">₹2,000 / <span class="lang-en">person</span><span class="lang-es"
                                style="display:none">persona</span><span class="lang-it"
                                style="display:none">persona</span></div>
                        <span class="walk-link"><span class="lang-en">View Details →</span><span class="lang-es"
                                style="display:none">Detalles →</span><span class="lang-it"
                                style="display:none">Dettagli →</span></span>
                    </div>
                </div>
                <div class="walk-card" onclick="openModal('custom')">
                    <img loading="lazy" class="walk-img"
                        src="https://media.istockphoto.com/id/806399396/photo/indian-sadhu-in-varanasi-india.jpg?s=612x612&w=0&k=20&c=w-5nNO-6eAtnPDiJPXi4GyfPHbil2MeXT5sfNvvSpRU="
                        alt="Banaras Your Way" referrerpolicy="no-referrer">
                    <div class="walk-overlay">
                        <span class="walk-tag"><span class="lang-en">Fully Custom</span><span class="lang-es"
                                style="display:none">Completamente Personalizzato</span><span class="lang-it"
                                style="display:none">Completamente Personalizzato</span></span>
                        <h3 class="walk-title"><span class="lang-en">Banaras, Your Way</span><span class="lang-es"
                                style="display:none">Banaras a Modo Tuo</span><span class="lang-it"
                                style="display:none">Banaras a Modo Tuo</span></h3>
                        <div class="walk-meta"><span>⏱</span> <span class="lang-en">Tailored for You</span><span
                                class="lang-es" style="display:none">Su Misura per Te</span><span class="lang-it"
                                style="display:none">Su Misura per Te</span></div>
                        <div class="walk-price">₹2,500+ / <span class="lang-en">person</span><span class="lang-es"
                                style="display:none">persona</span><span class="lang-it"
                                style="display:none">persona</span></div>
                        <span class="walk-link"><span class="lang-en">View Details →</span><span class="lang-es"
                                style="display:none">Detalles →</span><span class="lang-it"
                                style="display:none">Dettagli →</span></span>
                    </div>
                </div>
            </div>
            <div style="margin-top:4rem;text-align:center;" class="gsap-reveal">
                <p style="color:rgba(255,255,255,0.6);font-style:italic;margin-bottom:1.5rem;font-size:1.1rem;">
                    <span class="lang-en">Looking for a full day? We offer combined morning + evening walk
                        packages.</span>
                    <span class="lang-es" style="display:none">Cerchi una día completo? Offriamo pacchetti combinati
                        mattina + sera.</span>
                    <span class="lang-it" style="display:none">Cerchi una giornata intera? Offriamo pacchetti combinati
                        mattina + sera.</span>
                </p>
                <a href="#booking" class="btn-primary">
                    <span class="lang-en">Full Day Heritage Tour · 8–9 Hours · ₹3,500</span>
                    <span class="lang-es" style="display:none">Tour Patrimoniale Intera Giornata · 8–9 Ore ·
                        ₹3,500</span>
                    <span class="lang-it" style="display:none">Tour Patrimoniale Intera Giornata · 8–9 Ore ·
                        ₹3,500</span>
                </a>
            </div>
        </div>
    </section>

    <!-- WALK MODAL -->
    <div class="modal-overlay" id="walk-modal" onclick="closeModalOnOverlay(event)">
        <div class="modal-box">
            <button class="modal-close" onclick="closeModal()">×</button>
            <img id="modal-img" class="modal-hero-img" src="" alt="">
            <div class="modal-body">
                <span id="modal-tag" class="modal-tag"></span>
                <h2 id="modal-title" class="modal-title"></h2>
                <div id="modal-meta" class="modal-meta"></div>
                <p id="modal-desc" class="modal-desc"></p>
                <ul id="modal-highlights" class="modal-highlights"></ul>
                <div id="modal-price" class="modal-price"></div>
                <div class="modal-footer">
                    <a href="#booking" class="btn-primary" onclick="closeModal()">
                        <span class="lang-en">Book This Walk</span>
                        <span class="lang-es" style="display:none">Reservar Questa Camminata</span>
                        <span class="lang-it" style="display:none">Prenota Questa Camminata</span>
                    </a>
                    <button onclick="closeModal()"
                        style="background:none;border:1px solid rgba(255,255,255,0.2);color:rgba(255,255,255,0.5);padding:1rem 2rem;border-radius:4px;cursor:pointer;font-family:'Inter',sans-serif;font-size:0.9rem;transition:all 0.3s;">
                        <span class="lang-en">Close</span>
                        <span class="lang-es" style="display:none">Chiudi</span>
                        <span class="lang-it" style="display:none">Chiudi</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- PRICING -->
    <section id="pricing">
        <!-- 3D Temple Background SVG -->
        <svg viewBox="0 0 100 120" class="floating-bg-3d floating-temple-3d" style="width: 130px; height: 150px; bottom: 8%; right: 5%; animation-delay: -3s;">
            <defs>
                <linearGradient id="temple-grad-left-1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="var(--saffron)" stop-opacity="0.65"/>
                    <stop offset="100%" stop-color="var(--saffron-pale)" stop-opacity="0.25"/>
                </linearGradient>
                <linearGradient id="temple-grad-right-1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="var(--gold-light)" stop-opacity="0.75"/>
                    <stop offset="100%" stop-color="var(--saffron)" stop-opacity="0.3"/>
                </linearGradient>
                <linearGradient id="temple-shadow-1" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#000" stop-opacity="0.08"/>
                    <stop offset="100%" stop-color="#000" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <ellipse cx="50" cy="110" rx="35" ry="8" fill="url(#temple-shadow-1)" />
            <path d="M50 10 L15 65 L15 100 L50 105 Z" fill="url(#temple-grad-left-1)" />
            <path d="M50 10 L85 65 L85 100 L50 105 Z" fill="url(#temple-grad-right-1)" />
            <path d="M10 100 L50 105 L90 100 L90 108 L50 114 L10 108 Z" fill="url(#temple-grad-left-1)" stroke="rgba(255, 153, 51, 0.3)" stroke-width="1" />
            <path d="M50 10 L50 2 L56 5 Z" fill="var(--saffron)" fill-opacity="0.6" />
        </svg>
        <!-- 3D Boat Background SVG -->
        <svg viewBox="0 0 140 80" class="floating-bg-3d floating-boat-3d" style="width: 150px; height: 85px; top: 12%; left: 4%; animation-delay: -10s;">
            <defs>
                <linearGradient id="boat-grad-hull-1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="var(--gold-light)" stop-opacity="0.7"/>
                    <stop offset="100%" stop-color="var(--maroon)" stop-opacity="0.3"/>
                </linearGradient>
                <linearGradient id="boat-grad-deck-1" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="var(--white)" stop-opacity="0.5"/>
                    <stop offset="100%" stop-color="var(--gold)" stop-opacity="0.2"/>
                </linearGradient>
                <linearGradient id="boat-shadow-1" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#000" stop-opacity="0"/>
                    <stop offset="50%" stop-color="#000" stop-opacity="0.08"/>
                    <stop offset="100%" stop-color="#000" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <ellipse cx="70" cy="65" rx="55" ry="6" fill="url(#boat-shadow-1)" />
            <path d="M10 35 C30 50, 110 50, 130 35 C115 58, 25 58, 10 35 Z" fill="url(#boat-grad-hull-1)" stroke="rgba(212, 175, 55, 0.3)" stroke-width="1.2" />
            <path d="M10 35 C30 46, 110 46, 130 35 C100 32, 40 32, 10 35 Z" fill="url(#boat-grad-deck-1)" />
            <path d="M45 33 Q70 12, 95 33 Q70 25, 45 33 Z" fill="url(#boat-grad-hull-1)" stroke="rgba(212, 175, 55, 0.25)" stroke-width="1" />
            <line x1="45" y1="33" x2="45" y2="40" stroke="rgba(212, 175, 55, 0.4)" stroke-width="2" />
            <line x1="95" y1="33" x2="95" y2="40" stroke="rgba(212, 175, 55, 0.4)" stroke-width="2" />
        </svg>
        <div class="container">
            <div style="text-align:center;" class="gsap-reveal">
                <div class="section-label" style="justify-content:center;">
                    <span><span class="lang-en">Transparent Pricing</span><span class="lang-es"
                            style="display:none">Precios Trasparenti</span><span class="lang-it"
                            style="display:none">Prezzi Trasparenti</span></span>
                </div>
                <h2 class="section-title">
                    <span class="lang-en">Simple, <em>Honest Prices</em></span>
                    <span class="lang-es" style="display:none">Precios Semplici e <em>Onesti</em></span>
                    <span class="lang-it" style="display:none">Prezzi Semplici e <em>Onesti</em></span>
                </h2>
            </div>
            <p class="pricing-intro">
                <span class="lang-en">No hidden fees. No surprises. Just honest prices for extraordinary experiences in
                    the world's oldest living city.</span>
                <span class="lang-es" style="display:none">Sin cargos ocultos. Sin sorpresas. Solo precios honestos para
                    experiencias extraordinarias en la ciudad viva más antigua del mundo.</span>
                <span class="lang-it" style="display:none">Nessuna tariffa nascosta. Nessuna sorpresa. Solo prezzi
                    onesti per esperienze straordinarie nella città vivente più antica del mondo.</span>
            </p>
            <div class="pricing-grid" id="pricing-grid">
                <!-- Card 1 -->
                <div class="pricing-card gsap-stagger-card">
                    <div class="pricing-card-img">
                        <img src="https://media.istockphoto.com/id/182509446/photo/morning-landscape-view-of-a-town-on-the-banks-of-the-ganges.jpg?s=1024x1024&w=is&k=20&c=GopZFPBWjp6-mXUqX64WWOZLzn82etayjtI-Jd6HvcQ="
                            alt="Single Walk" loading="lazy">
                    </div>
                    <div class="pricing-card-body">
                        <div>
                            <span class="pricing-icon">🌅</span>
                            <div class="pricing-name"><span class="lang-en">Single Walk</span><span class="lang-es"
                                    style="display:none">Caminata Individual</span><span class="lang-it"
                                    style="display:none">Camminata Singola</span></div>
                            <div class="pricing-amount"><sub>₹</sub>1,800</div>
                            <div class="pricing-per"><span class="lang-en">per person</span><span class="lang-es"
                                    style="display:none">por persona</span><span class="lang-it"
                                    style="display:none">per
                                    persona</span></div>
                            <ul class="pricing-features">
                                <li><span class="lang-en">Any one signature walk</span><span class="lang-es"
                                        style="display:none">Una caminata a elección</span><span class="lang-it"
                                        style="display:none">Una camminata a scelta</span></li>
                                <li><span class="lang-en">Expert local guide</span><span class="lang-es"
                                        style="display:none">Guía local experto</span><span class="lang-it"
                                        style="display:none">Guida locale esperta</span></li>
                                <li><span class="lang-en">4–5 hours experience</span><span class="lang-es"
                                        style="display:none">Experiencia de 4–5 horas</span><span class="lang-it"
                                        style="display:none">Esperienza di 4–5 ore</span></li>
                                <li><span class="lang-en">Small group (max 8)</span><span class="lang-es"
                                        style="display:none">Grupo pequeño (max 8)</span><span class="lang-it"
                                        style="display:none">Gruppo piccolo (max 8)</span></li>
                                <li><span class="lang-en">English & Spanish walks</span><span class="lang-es"
                                        style="display:none">Español e inglés</span><span class="lang-it"
                                        style="display:none">Passeggiate in inglese/hindi</span></li>
                            </ul>
                        </div>
                        <a href="#booking" class="btn-primary">
                            <span class="lang-en">Book Walk</span><span class="lang-es"
                                style="display:none">Reservar</span><span class="lang-it"
                                style="display:none">Prenota</span>
                        </a>
                    </div>
                </div>
                <!-- Card 2 (Most Popular) -->
                <div class="pricing-card popular gsap-stagger-card">
                    <span class="popular-badge"><span class="lang-en">Most Popular</span><span class="lang-es"
                            style="display:none">Più Popolare</span><span class="lang-it" style="display:none">Più
                            Popolare</span></span>
                    <div class="pricing-card-img">
                        <img src="https://media.istockphoto.com/id/991820516/photo/varanasi-morning-ganga-aarti-rituals-performed-by-young-priests-before-sunrise-at-the-ganges.jpg?s=1024x1024&w=is&k=20&c=dJ7CWX3dS4fslkzbweq00xxWqIeQJLGL_AmzJCm_nLo="
                            alt="Full Day Heritage" loading="lazy">
                    </div>
                    <div class="pricing-card-body">
                        <div>
                            <span class="pricing-icon">✨</span>
                            <div class="pricing-name"><span class="lang-en">Full Day Heritage</span><span
                                    class="lang-es" style="display:none">Patrimonio Completo</span><span class="lang-it"
                                    style="display:none">Patrimonio Giornata Intera</span></div>
                            <div class="pricing-amount"><sub>₹</sub>3,500</div>
                            <div class="pricing-per"><span class="lang-en">per person</span><span class="lang-es"
                                    style="display:none">por persona</span><span class="lang-it"
                                    style="display:none">per
                                    persona</span></div>
                            <ul class="pricing-features">
                                <li><span class="lang-en">Morning + Evening combo</span><span class="lang-es"
                                        style="display:none">Combo mañana + tarde</span><span class="lang-it"
                                        style="display:none">Combo mattina + sera</span></li>
                                <li><span class="lang-en">8–9 hours journey</span><span class="lang-es"
                                        style="display:none">Viaje de 8–9 horas</span><span class="lang-it"
                                        style="display:none">8–9 ore di viaggio</span></li>
                                <li><span class="lang-en">Private guide</span><span class="lang-es"
                                        style="display:none">Guía privado</span><span class="lang-it"
                                        style="display:none">Guida privata</span></li>
                                <li><span class="lang-en">Ārati ritual included</span><span class="lang-es"
                                        style="display:none">Ritual Ārati incluido</span><span class="lang-it"
                                        style="display:none">Rituale Ārati incluso</span></li>
                                <li><span class="lang-en">Ganga boat ride</span><span class="lang-es"
                                        style="display:none">Paseo en barca</span><span class="lang-it"
                                        style="display:none">Gita in barca sul Gange</span></li>
                                <li><span class="lang-en">Chai & snacks</span><span class="lang-es"
                                        style="display:none">Chai y bocadillos</span><span class="lang-it"
                                        style="display:none">Chai e snack inclusi</span></li>
                            </ul>
                        </div>
                        <a href="#booking" class="btn-primary">
                            <span class="lang-en">Book Full Day</span><span class="lang-es"
                                style="display:none">Reservar</span><span class="lang-it"
                                style="display:none">Prenota</span>
                        </a>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="pricing-card gsap-stagger-card">
                    <div class="pricing-card-img">
                        <img src="https://media.istockphoto.com/id/1164242311/photo/tourist-enjoy-boat-ride-on-the-river-ganges-near-dashashwamedh-ghat-varanasi-at-twilight.jpg?s=612x612&w=0&k=20&c=STEa51Qs2Z6rmIHh6_N8t_kNINoMZ21JI4AlUiVZ1eo="
                            alt="Custom Journey" loading="lazy">
                    </div>
                    <div class="pricing-card-body">
                        <div>
                            <span class="pricing-icon">🎋</span>
                            <div class="pricing-name"><span class="lang-en">Custom Journey</span><span class="lang-es"
                                    style="display:none">Viaggio Personalizzato</span><span class="lang-it"
                                    style="display:none">Viaggio Personalizzato</span></div>
                            <div class="pricing-amount"><sub>₹</sub>2,500<sup>+</sup></div>
                            <div class="pricing-per"><span class="lang-en">per person</span><span class="lang-es"
                                    style="display:none">por persona</span><span class="lang-it"
                                    style="display:none">per
                                    persona</span></div>
                            <ul class="pricing-features">
                                <li><span class="lang-en">Fully tailored itinerary</span><span class="lang-es"
                                        style="display:none">Itinerario a medida</span><span class="lang-it"
                                        style="display:none">Itinerario personalizzato</span></li>
                                <li><span class="lang-en">Your pace, your interests</span><span class="lang-es"
                                        style="display:none">Tu propio ritmo</span><span class="lang-it"
                                        style="display:none">Il tuo ritmo, i tuoi interessi</span></li>
                                <li><span class="lang-en">Private experience</span><span class="lang-es"
                                        style="display:none">Experiencia privada</span><span class="lang-it"
                                        style="display:none">Esperienza privata</span></li>
                                <li><span class="lang-en">Flexible timing</span><span class="lang-es"
                                        style="display:none">Horarios flexibles</span><span class="lang-it"
                                        style="display:none">Orari flessibili</span></li>
                                <li><span class="lang-en">Occasions welcome</span><span class="lang-es"
                                        style="display:none">Ocasiones especiales</span><span class="lang-it"
                                        style="display:none">Occasioni speciali benvenute</span></li>
                            </ul>
                        </div>
                        <a href="#booking" class="btn-primary">
                            <span class="lang-en">Enquire Now</span><span class="lang-es" style="display:none">Solicitar
                                Info</span><span class="lang-it" style="display:none">Richiedi Info</span>
                        </a>
                    </div>
                </div>
            </div>
        <p class="pricing-note">
            <span class="lang-en">* Group discounts available for 6+ people · Children under 10 free · Ārati
                experience ₹1,200/person add-on · Ganga boat tour ₹2,000/group (2–5 people)</span>
            <span class="lang-es" style="display:none">* Descuentos di grupo disponibles per 6+ personas · Niños
                menores de 10 anni gratis · Experiencia Ārati ₹1.200/persona aggiuntiva · Tours en barca sul Gange
                ₹2.000/grupo (2–5 personas)</span>
            <span class="lang-it" style="display:none">* Sconti di gruppo disponibili per 6+ persone · Bambini sotto
                i 10 anni gratis · Esperienza Ārati ₹1.200/persona aggiuntiva · Tour in barca sul Gange
                ₹2.000/gruppo (2–5 persone)</span>
        </p>
        </div>
    </section>

    <!-- ARATI -->
    <section id="arati" class="dark-mode-text">
        <div class="container">
            <div class="arati-inner gsap-reveal">
                <div class="arati-visual">
                    <img src="https://media.istockphoto.com/id/991820516/photo/varanasi-morning-ganga-aarti-rituals-performed-by-young-priests-before-sunrise-at-the-ganges.jpg?s=1024x1024&w=is&k=20&c=dJ7CWX3dS4fslkzbweq00xxWqIeQJLGL_AmzJCm_nLo="
                        alt="Varanasi Ganga Aarti" referrerpolicy="no-referrer"
                        style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div class="arati-content">
                    <div class="section-label">
                        <span style="color:var(--saffron-light)"><span class="lang-en">Special Offering</span><span
                                class="lang-es" style="display:none">Offerta Speciale</span><span class="lang-it"
                                style="display:none">Offerta Speciale</span></span>
                    </div>
                    <h2 class="section-title">
                        <span class="lang-en">Ārati — <em>The Flame of Devotion</em></span>
                        <span class="lang-es" style="display:none">Ārati — <em>la llama de la devoción</em></span>
                        <span class="lang-it" style="display:none">Ārati — <em>La Fiamma della Devozione</em></span>
                    </h2>
                    <p>
                        <span class="lang-en">Step beyond the spectacle and into the heart of Hindu devotion. Witness
                            and participate in Ārati — the traditional ritual of light — in an intimate, private setting
                            inside a traditional Varanasi home.</span>
                        <span class="lang-es" style="display:none">Ve más allá del espectáculo y entra en el corazón de
                            la devoción hindú. Presencia y participa en el Ārati — el ritual tradicional de la luz — en
                            un entorno íntimo y privado en una casa tradicional de Varanasi.</span>
                        <span class="lang-it" style="display:none">Vai oltre lo spettacolo ed entra nel cuore della
                            devozione indù. Assisti e partecipa all'Ārati — il rituale tradizionale della luce — in un
                            ambiente intimo e privato all'interno di una casa tradizionale di Varanasi.</span>
                    </p>
                    <p>
                        <span class="lang-en">You will learn the symbolism of Ārati, the structure of a home altar, the
                            pantheon of Hindu deities, and the intimate rhythm of devotion as it lives within a
                            family.</span>
                        <span class="lang-es" style="display:none">Aprenderás el simbolismo del Ārati, la estructura de
                            un altar doméstico, el panteón de deidades hindúes y el ritmo íntimo de la devoción en una
                            familia.</span>
                        <span class="lang-it" style="display:none">Imparerai il simbolismo dell'Ārati, la struttura di
                            un altare domestico, il pantheon delle divinità indù e il ritmo intimo della devozione che
                            vive all'interno di una famiglia.</span>
                    </p>
                    <div class="arati-price"><strong>₹1,200</strong><span>/ <span class="lang-en">per person</span><span
                                class="lang-es" style="display:none">por persona</span><span class="lang-it"
                                style="display:none">per persona</span></span></div>
                    <a href="#booking" class="btn-outline">
                        <span class="lang-en">Request This Experience</span>
                        <span class="lang-es" style="display:none">Solicitar Questa Experiencia</span>
                        <span class="lang-it" style="display:none">Richiedi Questa Esperienza</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section id="why">
        <!-- 3D Temple Background SVG -->
        <svg viewBox="0 0 100 120" class="floating-bg-3d floating-temple-3d" style="width: 140px; height: 160px; top: 12%; right: 4%;">
            <defs>
                <linearGradient id="temple-grad-left-2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="var(--saffron)" stop-opacity="0.65"/>
                    <stop offset="100%" stop-color="var(--saffron-pale)" stop-opacity="0.25"/>
                </linearGradient>
                <linearGradient id="temple-grad-right-2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="var(--gold-light)" stop-opacity="0.75"/>
                    <stop offset="100%" stop-color="var(--saffron)" stop-opacity="0.3"/>
                </linearGradient>
                <linearGradient id="temple-shadow-2" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#000" stop-opacity="0.08"/>
                    <stop offset="100%" stop-color="#000" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <ellipse cx="50" cy="110" rx="35" ry="8" fill="url(#temple-shadow-2)" />
            <path d="M50 10 L15 65 L15 100 L50 105 Z" fill="url(#temple-grad-left-2)" />
            <path d="M50 10 L85 65 L85 100 L50 105 Z" fill="url(#temple-grad-right-2)" />
            <path d="M10 100 L50 105 L90 100 L90 108 L50 114 L10 108 Z" fill="url(#temple-grad-left-2)" stroke="rgba(255, 153, 51, 0.3)" stroke-width="1" />
            <path d="M50 10 L50 2 L56 5 Z" fill="var(--saffron)" fill-opacity="0.6" />
        </svg>
        <!-- 3D Boat Background SVG -->
        <svg viewBox="0 0 140 80" class="floating-bg-3d floating-boat-3d" style="width: 160px; height: 90px; bottom: 8%; left: 4%; animation-delay: -5s;">
            <defs>
                <linearGradient id="boat-grad-hull-2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="var(--gold-light)" stop-opacity="0.7"/>
                    <stop offset="100%" stop-color="var(--maroon)" stop-opacity="0.3"/>
                </linearGradient>
                <linearGradient id="boat-grad-deck-2" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="var(--white)" stop-opacity="0.5"/>
                    <stop offset="100%" stop-color="var(--gold)" stop-opacity="0.2"/>
                </linearGradient>
                <linearGradient id="boat-shadow-2" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#000" stop-opacity="0"/>
                    <stop offset="50%" stop-color="#000" stop-opacity="0.08"/>
                    <stop offset="100%" stop-color="#000" stop-opacity="0"/>
                </linearGradient>
            </defs>
            <ellipse cx="70" cy="65" rx="55" ry="6" fill="url(#boat-shadow-2)" />
            <path d="M10 35 C30 50, 110 50, 130 35 Z" fill="url(#boat-grad-hull-2)" stroke="rgba(212, 175, 55, 0.3)" stroke-width="1.2" />
            <path d="M10 35 C30 46, 110 46, 130 35 C100 32, 40 32, 10 35 Z" fill="url(#boat-grad-deck-2)" />
            <path d="M45 33 Q70 12, 95 33 Q70 25, 45 33 Z" fill="url(#boat-grad-hull-2)" stroke="rgba(212, 175, 55, 0.25)" stroke-width="1" />
            <line x1="45" y1="33" x2="45" y2="40" stroke="rgba(212, 175, 55, 0.4)" stroke-width="2" />
            <line x1="95" y1="33" x2="95" y2="40" stroke="rgba(212, 175, 55, 0.4)" stroke-width="2" />
        </svg>
        <div class="container">
            <div style="text-align:center;" class="gsap-reveal">
                <div class="section-label" style="justify-content:center;">
                    <span><span class="lang-en">Why Moksha Walks</span><span class="lang-es" style="display:none">Por
                            qué Moksha Walks</span><span class="lang-it" style="display:none">Perché Moksha
                            Walks</span></span>
                </div>
                <h2 class="section-title">
                    <span class="lang-en">Walking With <em>Depth & Care</em></span>
                    <span class="lang-es" style="display:none">Caminar con <em>Profondità e Cura</em></span>
                    <span class="lang-it" style="display:none">Camminare con <em>Profondità e Cura</em></span>
                </h2>
            </div>
            <div class="why-grid" id="why-grid">
                <!-- Card 1 -->
                <div class="why-card gsap-stagger-card">
                    <div class="why-card-img">
                        <img src="subham.png" alt="Authentic Local Guides - Shubham Chatterjee" loading="lazy">
                    </div>
                    <div class="why-icon-badge">🏛</div>
                    <div class="why-card-body">
                        <h3><span class="lang-en">Authentic Local Guides</span><span class="lang-es"
                                style="display:none">Guías Locales Auténticos</span><span class="lang-it"
                                style="display:none">Guide Locali Autentiche</span></h3>
                        <p><span class="lang-en">Led by Shubham Chatterjee — a local spiritual guide, storyteller, and
                                history teacher deeply rooted in Kashi's tradition.</span>
                            <span class="lang-es" style="display:none">Dirigido por Shubham Chatterjee — guía espiritual
                                local, narrador y profesor de historia arraigado en la tradición de Kashi.</span><span
                                class="lang-it" style="display:none">Guidati da Shubham Chatterjee — guida spirituale
                                locale, narratore e insegnante di storia profondamente radicato nella tradizione di
                                Kashi.</span>
                        </p>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="why-card gsap-stagger-card">
                    <div class="why-card-img">
                        <img src="https://media.istockphoto.com/id/1164242311/photo/tourist-enjoy-boat-ride-on-the-river-ganges-near-dashashwamedh-ghat-varanasi-at-twilight.jpg?s=612x612&w=0&k=20&c=STEa51Qs2Z6rmIHh6_N8t_kNINoMZ21JI4AlUiVZ1eo="
                            alt="Small Group Experiences" loading="lazy">
                    </div>
                    <div class="why-icon-badge">🧘</div>
                    <div class="why-card-body">
                        <h3><span class="lang-en">Small Group Experiences</span><span class="lang-es"
                                style="display:none">Experiencias en Grupos Pequeños</span><span class="lang-it"
                                style="display:none">Esperienze in Piccoli Gruppi</span></h3>
                        <p><span class="lang-en">Intimate groups that allow genuine connection with the city's soul —
                                not
                                crowds, but quiet communion.</span>
                            <span class="lang-es" style="display:none">Grupos íntimos que permiten una conexión genuina
                                con
                                el alma de la ciudad — no multitudes, sino comunión tranquila.</span><span
                                class="lang-it" style="display:none">Gruppi intimi che permettono una vera connessione
                                con l'anima della
                                città — non folla, ma comunione silenziosa.</span>
                        </p>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="why-card gsap-stagger-card">
                    <div class="why-card-img">
                        <img src="https://media.istockphoto.com/id/538566852/photo/ghat-of-river-ganges-varanasi-india.jpg?s=1024x1024&w=is&k=20&c=Wk0kPoz_JX8buvbzGwbRn01FKWYA27F8kr-VIG8k934="
                            alt="Deep Cultural Storytelling" loading="lazy">
                    </div>
                    <div class="why-icon-badge">📜</div>
                    <div class="why-card-body">
                        <h3><span class="lang-en">Deep Cultural Storytelling</span><span class="lang-es"
                                style="display:none">Narración Cultural Profunda</span><span class="lang-it"
                                style="display:none">Narrazione Culturale Profonda</span></h3>
                        <p><span class="lang-en">Every alley has a story. Every temple holds a myth. Walk through living
                                history told by someone who has grown up inside it.</span>
                            <span class="lang-es" style="display:none">Cada callejón tiene una historia. Cada templo
                                guarda
                                un mito. Camina por la historia viva contada por quien creció en ella.</span><span
                                class="lang-it" style="display:none">Ogni vicolo ha una storia. Ogni tempio custodisce
                                un
                                mito. Cammina nella storia vivente raccontata da chi vi è cresciuto dentro.</span>
                        </p>
                    </div>
                </div>
                <!-- Card 4 -->
                <div class="why-card gsap-stagger-card">
                    <div class="why-card-img">
                        <img src="https://media.istockphoto.com/id/471474915/photo/puja-offering.jpg?s=612x612&w=0&k=20&c=vvQegx15ZjV84xUoRpvwEc0prsuSVXXiOX7ocAq79ME="
                            alt="Safe & Well-Organised" loading="lazy">
                    </div>
                    <div class="why-icon-badge">🌸</div>
                    <div class="why-card-body">
                        <h3><span class="lang-en">Safe & Well-Organised</span><span class="lang-es"
                                style="display:none">Seguro y Bien Organizado</span><span class="lang-it"
                                style="display:none">Sicuro e Ben Organizzato</span></h3>
                        <p><span class="lang-en">Thoughtfully curated routes, reliable timing, and a guide who knows the
                                city like the lines of his own palm.</span>
                            <span class="lang-es" style="display:none">Rutas cuidadosamente diseñadas, horarios fiables
                                y un
                                guía que conoce la ciudad como las líneas de su palma.</span><span class="lang-it"
                                style="display:none">Percorsi curati con attenzione, tempi affidabili e una guida che
                                conosce la città come le linee del suo palmo.</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq">
        <div class="container">
            <div style="text-align:center;" class="gsap-reveal">
                <div class="section-label" style="justify-content:center;">
                    <span><span class="lang-en">Questions</span><span class="lang-es"
                            style="display:none">Preguntas</span><span class="lang-it"
                            style="display:none">Domande</span></span>
                </div>
                <h2 class="section-title">
                    <span class="lang-en">Frequently Asked <em>Questions</em></span>
                    <span class="lang-es" style="display:none">Preguntas <em>Frequenti</em></span>
                    <span class="lang-it" style="display:none">Domande <em>Frequenti</em></span>
                </h2>
            </div>
            <div class="faq-grid">
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <span class="lang-en">What is the best time to visit Varanasi for walks?</span>
                        <span class="lang-es" style="display:none">¿Cuál es la mejor época para visitar Varanasi y hacer
                            caminatas?</span>
                        <span class="lang-it" style="display:none">Qual è il momento migliore per visitare Varanasi per
                            le passeggiate?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            <span class="lang-en">October to March is ideal — the weather is pleasant and cool. Morning
                                walks from 5:30 AM are magical year-round.</span>
                            <span class="lang-es" style="display:none">De octubre a marzo es ideal — el clima es
                                agradable y fresco. Las caminatas matutinas desde las 5:30 son mágicas todo el
                                año.</span>
                            <span class="lang-it" style="display:none">Da ottobre a marzo è ideale — il clima è
                                piacevole e fresco. Le passeggiate mattutine dalle 5:30 sono magiche tutto
                                l'anno.</span>
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <span class="lang-en">What should I wear for the walks?</span>
                        <span class="lang-es" style="display:none">¿Qué debo llevar per le caminatas?</span>
                        <span class="lang-it" style="display:none">Cosa devo indossare per le passeggiate?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            <span class="lang-en">Comfortable, modest clothing is recommended out of respect for the
                                sacred spaces. Cover shoulders and knees. Flat, comfortable shoes are a must.</span>
                            <span class="lang-es" style="display:none">Se recomienda ropa cómoda y modesta por respeto a
                                los espacios sagrados. Cubre hombros y rodillas. Calzado plano y cómodo es
                                imprescindible.</span>
                            <span class="lang-it" style="display:none">Si consigliano abiti comodi e modesti per
                                rispetto dei luoghi sacri. Coprire spalle e ginocchia. Scarpe comode e piatte sono
                                indispensabili.</span>
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <span class="lang-en">How big are the groups?</span>
                        <span class="lang-es" style="display:none">¿Qué tamaño tienen i grupos?</span>
                        <span class="lang-it" style="display:none">Quanto sono grandi i gruppi?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            <span class="lang-en">We keep groups intentionally small — maximum 8 people per walk. This
                                ensures a personal, intimate experience.</span>
                            <span class="lang-es" style="display:none">Manteniamo i grupos pequeños a propósito — máximo
                                8 personas per caminata. Questo garantisce un'experiencia personal e íntima.</span>
                            <span class="lang-it" style="display:none">Manteniamo i gruppi intenzionalmente piccoli —
                                massimo 8 persone per camminata. Questo garantisce un'esperienza personale e
                                intima.</span>
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <span class="lang-en">¿Las caminatas están disponibles en español?</span>
                        <span class="lang-es" style="display:none">¿Las caminatas están disponibles en español?</span>
                        <span class="lang-it" style="display:none">Le passeggiate sono disponibili in italiano?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            <span class="lang-en">Yes! All walks are available in both inglés y español. Menciónalo it
                                when booking.</span>
                            <span class="lang-es" style="display:none">¡Sí! Todas las caminatas están disponibles en
                                inglés y español. Menciónalo al reservar.</span>
                            <span class="lang-it" style="display:none">Sì! Tutte le passeggiate sono disponibili in
                                inglese e hindi. Basta menzionarlo al momento della prenotazione.</span>
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <span class="lang-en">Can I join if I'm not religious?</span>
                        <span class="lang-es" style="display:none">¿Puedo unirme si no soy religioso?</span>
                        <span class="lang-it" style="display:none">Posso partecipare se non sono religioso?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            <span class="lang-en">Absolutely. Our walks welcome everyone — devotees, history lovers,
                                curious travellers, photographers, and sceptics alike.</span>
                            <span class="lang-es" style="display:none">Por supuesto. Le nostre caminatas accolgono tutti
                                — devotos, amantes de la historia, viajeros curiosos, fotógrafos e escépticos.</span>
                            <span class="lang-it" style="display:none">Assolutamente. Le nostre passeggiate accolgono
                                tutti — devoti, amanti della storia, viaggiatori curiosi, fotografi e scettici.</span>
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <span class="lang-en">What payment methods do you accept?</span>
                        <span class="lang-es" style="display:none">¿Qué métodos di pago aceptan?</span>
                        <span class="lang-it" style="display:none">Quali metodi di pagamento accettate?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            <span class="lang-en">We accept UPI, bank transfer, credit/debit cards via Razorpay, and
                                cash. A 50% advance is required at the time of booking.</span>
                            <span class="lang-es" style="display:none">Aceptamos UPI, transferencia bancaria, tarjetas
                                de crédito/débito vía Razorpay y efectivo. Se requiere un 50% de anticipo al
                                reservar.</span>
                            <span class="lang-it" style="display:none">Accettiamo UPI, bonifico bancario, carte di
                                credito/debito tramite Razorpay e contanti. È richiesto un anticipo del 50% al momento
                                della prenotazione.</span>
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <span class="lang-en">What is the cancellation policy?</span>
                        <span class="lang-es" style="display:none">¿Cuál es la política de cancelación?</span>
                        <span class="lang-it" style="display:none">Qual è la politica di cancellazione?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            <span class="lang-en">Cancellations made 48+ hours before the walk receive a full refund.
                                Within 48 hours are non-refundable, but we can reschedule.</span>
                            <span class="lang-es" style="display:none">Cancelaciones con 48+ horas de antelación:
                                reembolso completo. Dentro de 48 h no son reembolsables, pero podemos
                                reprogramar.</span>
                            <span class="lang-it" style="display:none">Le cancellazioni effettuate 48+ ore prima
                                ricevono un rimborso completo. Entro 48 ore non è rimborsabile, ma possiamo
                                riprogrammare.</span>
                        </div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <span class="lang-en">Is Manikarnika Ghat included in any walk?</span>
                        <span class="lang-es" style="display:none">¿Manikarnika Ghat está incluido en alguna
                            caminata?</span>
                        <span class="lang-it" style="display:none">Il Manikarnika Ghat è incluso in qualche
                            passeggiata?</span>
                        <span class="faq-toggle">+</span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            <span class="lang-en">Yes — the "From Ashes to Eternity" walk includes a respectful, guided
                                visit near Manikarnika Ghat. Photography is not permitted at the cremation area.</span>
                            <span class="lang-es" style="display:none">Sí — la caminata "De las cenizas a la eternidad"
                                incluye una visita guiada respetuosa cerca de Manikarnika Ghat. No se permite
                                fotografiar en la zona de cremación.</span>
                            <span class="lang-it" style="display:none">Sì — la camminata "Dalle Ceneri all'Eternità"
                                include una visita guidata e rispettosa vicino al Manikarnika Ghat. La fotografia non è
                                consentita nell'area cremazione.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- AVAILABILITY CALENDAR -->
    <section id="availability">
        <div class="container">
            <div style="text-align:center;" class="gsap-reveal">
                <div class="section-label" style="justify-content:center;">
                    <span><span class="lang-en">Plan Your Visit</span><span class="lang-es"
                            style="display:none">Planifica la Tua Visita</span><span class="lang-it"
                            style="display:none">Pianifica la Tua Visita</span></span>
                </div>
                <h2 class="section-title">
                    <span class="lang-en">Check <em>Availability</em></span>
                    <span class="lang-es" style="display:none">Verifica la <em>Disponibilità</em></span>
                    <span class="lang-it" style="display:none">Verifica la <em>Disponibilità</em></span>
                </h2>
            </div>
            <div class="calendar-wrapper">
                <div class="calendar-header">
                    <button class="cal-nav" onclick="changeMonth(-1)">‹</button>
                    <div class="cal-month" id="cal-month-label"></div>
                    <button class="cal-nav" onclick="changeMonth(1)">›</button>
                </div>
                <div class="cal-days-header">
                    <div class="cal-day-name">Sun</div>
                    <div class="cal-day-name">Mon</div>
                    <div class="cal-day-name">Tue</div>
                    <div class="cal-day-name">Wed</div>
                    <div class="cal-day-name">Thu</div>
                    <div class="cal-day-name">Fri</div>
                    <div class="cal-day-name">Sat</div>
                </div>
                <div class="cal-grid" id="cal-grid"></div>
                <div class="cal-legend">
                    <div class="cal-legend-item">
                        <div class="cal-legend-dot"
                            style="background:rgba(34,197,94,0.3);border:1px solid rgba(34,197,94,0.5);"></div><span
                            class="lang-en">Available</span><span class="lang-es"
                            style="display:none">Disponible</span><span class="lang-it"
                            style="display:none">Disponibile</span>
                    </div>
                    <div class="cal-legend-item">
                        <div class="cal-legend-dot"
                            style="background:rgba(255,153,51,0.2);border:1px solid rgba(255,153,51,0.4);"></div><span
                            class="lang-en">Limited Spots</span><span class="lang-es" style="display:none">Posti
                            Limitati</span><span class="lang-it" style="display:none">Posti Limitati</span>
                    </div>
                    <div class="cal-legend-item">
                        <div class="cal-legend-dot"
                            style="background:rgba(220,38,38,0.1);border:1px solid rgba(220,38,38,0.3);"></div><span
                            class="lang-en">Fully Booked</span><span class="lang-es" style="display:none">Tutto
                            Esaurito</span><span class="lang-it" style="display:none">Tutto Esaurito</span>
                    </div>
                    <div class="cal-legend-item">
                        <div class="cal-legend-dot" style="background:var(--gold-pale);border:2px solid var(--gold);">
                        </div><span class="lang-en">Today</span><span class="lang-es"
                            style="display:none">Hoy</span><span class="lang-it" style="display:none">Oggi</span>
                    </div>
                </div>
                <div class="cal-selected-info" id="cal-info"></div>
            </div>
        </div>
    </section>

    <!-- GALLERY -->
    <section id="gallery">
        <div class="container">
            <div class="gsap-reveal">
                <div class="section-label"><span><span class="lang-en">Visual Journey</span><span class="lang-es"
                            style="display:none">Viaggio Visuale</span><span class="lang-it"
                            style="display:none">Viaggio Visuale</span></span></div>
                <h2 class="section-title"><span class="lang-en">A Glimpse of <em>Kashi</em></span><span class="lang-es"
                        style="display:none">Uno Scorcio di <em>Kashi</em></span><span class="lang-it"
                        style="display:none">Uno Scorcio di <em>Kashi</em></span></h2>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item gsap-gallery-pic"><img loading="lazy"
                        src="https://media.istockphoto.com/id/1135996589/photo/paper-pulp-made-sculpture-of-ravana-at-manikarnika-ghat-varanasi.jpg?s=612x612&w=0&k=20&c=75ue4QnvNk4moX4twBLc6PxsIyGYZD03TsvPXA9Y7AQ="
                        alt="Ravana Sculpture" referrerpolicy="no-referrer"></div>
                <div class="gallery-item gsap-gallery-pic"><img loading="lazy"
                        src="https://media.istockphoto.com/id/1354933710/photo/a-stray-dog-sleeping-on-the-streets-of-varanasi-a-holy-city-of-hinduism-in-north-india.jpg?s=612x612&w=0&k=20&c=BabAPSdhmknHbXLnthsBChNzYst3rtA-CA72QNEMGt8="
                        alt="Stray Dog" referrerpolicy="no-referrer"></div>
                <div class="gallery-item gsap-gallery-pic"><img loading="lazy"
                        src="https://media.istockphoto.com/id/2207692630/photo/huge-mass-gathering-at-manikarnika-ghat-for-masaan-holi-festival.jpg?s=612x612&w=0&k=20&c=IzIlOVrupdF4PImLSn4bqB2dPRR2hhzYHnIiUztZpBY="
                        alt="Masaan Holi" referrerpolicy="no-referrer"></div>
                <div class="gallery-item gsap-gallery-pic"><img loading="lazy"
                        src="https://media.istockphoto.com/id/471474915/photo/puja-offering.jpg?s=612x612&w=0&k=20&c=vvQegx15ZjV84xUoRpvwEc0prsuSVXXiOX7ocAq79ME="
                        alt="Puja Offering" referrerpolicy="no-referrer"></div>
                <div class="gallery-item gsap-gallery-pic"><img loading="lazy"
                        src="https://media.istockphoto.com/id/2207691484/photo/huge-mass-gathering-at-manikarnika-ghat-for-masaan-holi-festival.jpg?s=612x612&w=0&k=20&c=7MleaBO5KNS3adUybFhXCP9MvGRE7TuJaTYu7q-Dosg="
                        alt="Manikarnika Holi" referrerpolicy="no-referrer"></div>
                <div class="gallery-item gsap-gallery-pic"><img loading="lazy"
                        src="https://media.istockphoto.com/id/1135376548/photo/hindu-cremation-rituals-at-manikarnika-ghat-varanasi.jpg?s=612x612&w=0&k=20&c=BrCt3ZE7GrAPBhlU_z_amFq4E_yfF14yq_2BdZx4NdE="
                        alt="Cremation Rituals" referrerpolicy="no-referrer"></div>
                <div class="gallery-item gsap-gallery-pic"><img loading="lazy"
                        src="https://media.istockphoto.com/id/1204903449/photo/new-vishwanath-temple-or-birla-mandir-hindu-university-varanasi-benares-india.jpg?s=612x612&w=0&k=20&c=wNhHhc4w45UT_eFwwTZ4E2VXP8IaFF_HIoIDTlEPBP4="
                        alt="Vishwanath Temple" referrerpolicy="no-referrer"></div>
                <div class="gallery-item gsap-gallery-pic"><img loading="lazy"
                        src="https://media.istockphoto.com/id/904231206/photo/ganges-river-ghat-varanasi-india.jpg?s=612x612&w=0&k=20&c=jxwe-WwOMV-w_DJRD_XnRjbWXkZkqH55kxhsN0Iz778="
                        alt="Ganges River Ghat" referrerpolicy="no-referrer"></div>
            </div>
        </div>
    </section>

    <!-- INSTAGRAM FEED -->
    <section id="instagram">
        <div class="container">
            <div class="insta-header gsap-reveal">
                <div class="insta-handle">
                    <div class="insta-icon">📸</div>
                    <div>
                        <div class="insta-name">@mokshawalks
                            <span><span class="lang-en">Follow us on Instagram · Daily Stories from Kashi</span><span
                                    class="lang-es" style="display:none">Síguenos en Instagram · Historias Quotidiane da
                                    Kashi</span><span class="lang-it" style="display:none">Seguici su Instagram · Storie
                                    Quotidiane da Kashi</span></span>
                        </div>
                    </div>
                </div>
                <a href="https://instagram.com/mokshawalks" target="_blank" class="insta-follow">
                    ♥ <span class="lang-en">Follow on Instagram</span><span class="lang-es" style="display:none">Segui
                        su Instagram</span><span class="lang-it" style="display:none">Segui su Instagram</span>
                </a>
            </div>
            <div class="insta-grid gsap-reveal">
                <div class="insta-post"><img loading="lazy"
                        src="https://media.istockphoto.com/id/538566852/photo/ghat-of-river-ganges-varanasi-india.jpg?s=612x612&w=0&k=20&c=Wk0kPoz_JX8buvbzGwbRn01FKWYA27F8kr-VIG8k934="
                        alt="Ghat" referrerpolicy="no-referrer"></div>
                <div class="insta-post"><img loading="lazy"
                        src="https://media.istockphoto.com/id/1150785599/photo/ganga-aarti-puja.jpg?s=612x612&w=0&k=20&c=QcoFSFH0_4yzbvmVHFWbYXUrCvCAoYrg4aGS2054BL0="
                        alt="Aarti" referrerpolicy="no-referrer"></div>
                <div class="insta-post"><img loading="lazy"
                        src="https://media.istockphoto.com/id/806399396/photo/indian-sadhu-in-varanasi-india.jpg?s=612x612&w=0&k=20&c=w-5nNO-6eAtnPDiJPXi4GyfPHbil2MeXT5sfNvvSpRU="
                        alt="Sadhu" referrerpolicy="no-referrer"></div>
                <div class="insta-post"><img loading="lazy"
                        src="https://media.istockphoto.com/id/471474915/photo/puja-offering.jpg?s=612x612&w=0&k=20&c=vvQegx15ZjV84xUoRpvwEc0prsuSVXXiOX7ocAq79ME="
                        alt="Puja" referrerpolicy="no-referrer"></div>
                <div class="insta-post"><img loading="lazy"
                        src="https://media.istockphoto.com/id/517525274/photo/varanasi_pray_sadhu.jpg?s=612x612&w=0&k=20&c=n3RthmqnjS88j8Q4Zm0Tkusn3J1qJuwHONsSZCPU7i8="
                        alt="Pray" referrerpolicy="no-referrer"></div>
                <div class="insta-post"><img loading="lazy"
                        src="https://media.istockphoto.com/id/1204903449/photo/new-vishwanath-temple-or-birla-mandir-hindu-university-varanasi-benares-india.jpg?s=612x612&w=0&k=20&c=wNhHhc4w45UT_eFwwTZ4E2VXP8IaFF_HIoIDTlEPBP4="
                        alt="Temple" referrerpolicy="no-referrer"></div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section id="testimonials">
        <div class="container">
            <div class="gsap-reveal">
                <div class="section-label"><span><span class="lang-en">Traveler Stories</span><span class="lang-es"
                            style="display:none">Historias de viajeros</span><span class="lang-it"
                            style="display:none">Storie di Viaggiatori</span></span></div>
                <h2 class="section-title"><span class="lang-en">What Seekers <em>Say</em></span><span class="lang-es"
                        style="display:none">Lo que dicen los <em>buscadores</em></span><span class="lang-it"
                        style="display:none">Cosa Dicono i <em>Cercatori</em></span></h2>
            </div>
        </div>
        <!-- Slider outer wrapper for mobile -->
        <div class="testimonials-outer" id="testi-outer">
            <div class="testimonials-track" id="testi-scroll-track">
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p class="testimonial-text">"Shubham didn't just show us Varanasi — he unlocked it. I have been to
                        India many times, but this walk left me genuinely transformed. The Manikarnika Ghat experience
                        was unlike anything I have ever witnessed."</p>
                    <div class="testimonial-author"><img loading="lazy" class="author-avatar"
                            src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sophie B.">
                        <div>
                            <div class="author-name">Sophie Beaumont</div>
                            <div class="author-from">Paris, France</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p class="testimonial-text">"The morning pilgrimage walk starting at 5:30 AM was magical. Watching
                        the Ganga awaken, hearing the chants — I felt like I stepped back 2000 years. Shubham's
                        knowledge of history and mythology is extraordinary."</p>
                    <div class="testimonial-author"><img loading="lazy" class="author-avatar"
                            src="https://randomuser.me/api/portraits/men/32.jpg" alt="Marco E.">
                        <div>
                            <div class="author-name">Marco Esposito</div>
                            <div class="author-from">Milan, Italy</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p class="testimonial-text">"The Trail of the Goddess walk deeply moved me. The hidden Kali shrines,
                        the conversation on Shakti and Tantra — this was not tourism. This was a pilgrimage. I will
                        carry it with me forever."</p>
                    <div class="testimonial-author"><img loading="lazy" class="author-avatar"
                            src="https://randomuser.me/api/portraits/women/68.jpg" alt="Leila A.">
                        <div>
                            <div class="author-name">Leila Ahmadi</div>
                            <div class="author-from">Toronto, Canada</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p class="testimonial-text">"The private Ārati experience at a local home was the highlight of my
                        entire India trip. Sitting close, watching the ritual of light, learning the meaning behind
                        every gesture — deeply humbling and beautiful."</p>
                    <div class="testimonial-author"><img loading="lazy" class="author-avatar"
                            src="https://randomuser.me/api/portraits/men/78.jpg" alt="James C.">
                        <div>
                            <div class="author-name">James Crawford</div>
                            <div class="author-from">London, UK</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p class="testimonial-text">"We did the full day heritage tour and were completely absorbed from
                        dawn to dusk. The labyrinth walk through central Kashi, the Blue Lassi, the Mughal mosque view
                        over the Ganga — perfection."</p>
                    <div class="testimonial-author"><img loading="lazy" class="author-avatar"
                            src="https://randomuser.me/api/portraits/women/12.jpg" alt="Ana L.">
                        <div>
                            <div class="author-name">Ana Lima</div>
                            <div class="author-from">São Paulo, Brazil</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile slider controls -->
            <div class="testi-dots" id="testi-dots"></div>
            <div class="testi-nav-btns" id="testi-nav">
                <button class="testi-nav-btn" id="testi-prev" onclick="testitNav(-1)">←</button>
                <button class="testi-nav-btn" id="testi-next" onclick="testitNav(1)">→</button>
            </div>
        </div>
    </section>

    <!-- GOOGLE REVIEWS -->
    <section id="reviews" class="dark-mode-text">
        <div class="container">
            <div class="reviews-header gsap-reveal">
                <div>
                    <div class="section-label"><span><span class="lang-en">Google Reviews</span><span class="lang-es"
                                style="display:none">Reseñas de Google</span><span class="lang-it"
                                style="display:none">Recensioni Google</span></span></div>
                    <h2 class="section-title" style="margin-bottom:0;"><span class="lang-en">Verified <em>Guest
                                Reviews</em></span><span class="lang-es" style="display:none">Reseñas <em>Verificate
                                degli Ospiti</em></span><span class="lang-it" style="display:none">Recensioni
                            <em>Verificate degli Ospiti</em></span></h2>
                </div>
                <div class="google-rating-summary">
                    <div class="g-logo">G</div>
                    <div class="g-score">5.0</div>
                    <div class="g-meta">
                        <span class="g-stars">★★★★★</span>
                        <span><span id="google-review-count">4</span> <span class="lang-en">reviews</span><span
                                class="lang-es" style="display:none">reseñas</span><span class="lang-it"
                                style="display:none">recensioni</span></span>
                        <span><span class="lang-en">on Google</span><span class="lang-es" style="display:none">su
                                Google</span><span class="lang-it" style="display:none">su Google</span></span>
                    </div>
                </div>
            </div>
            <div class="reviews-grid" id="google-reviews-grid"></div>
            <div style="text-align:center;margin-top:2.5rem;">
                <a id="google-reviews-all-link"
                    href="https://www.google.com/maps/search/Moksha+walks+B.1%2F250+Assi+Varanasi" target="_blank"
                    rel="noopener noreferrer"
                    style="display:inline-flex;align-items:center;gap:0.5rem;color:rgba(255,255,255,0.5);font-family:'Inter',sans-serif;font-size:0.85rem;text-decoration:none;border-bottom:1px solid rgba(255,255,255,0.15);padding-bottom:3px;transition:all 0.3s;"
                    onmouseover="this.style.color='var(--gold-light)'"
                    onmouseout="this.style.color='rgba(255,255,255,0.5)'">
                    <span id="google-reviews-view-all-text">View all 4 reviews on Google →</span>
                </a>
            </div>
        </div>
    </section>

    <!-- BOAT TOURS -->
    <section id="boat" class="dark-mode-text">
        <div class="container">
            <div class="boat-inner gsap-reveal">
                <div class="boat-content">
                    <div class="section-label"><span><span class="lang-en">On The River</span><span class="lang-es"
                                style="display:none">Sul Fiume</span><span class="lang-it" style="display:none">Sul
                                Fiume</span></span></div>
                    <h2 class="section-title"><span class="lang-en">Ganga Boat <em>Tours</em></span><span
                            class="lang-es" style="display:none">Tour en barca <em>sul Gange</em></span><span
                            class="lang-it" style="display:none">Tour in Barca <em>sul Gange</em></span></h2>
                    <p>
                        <span class="lang-en">Experience Varanasi from her most sacred vantage point — the river. Watch
                            the city awaken with golden light, or drift as oil lamps flicker across the waters during
                            Ganga Ārati.</span>
                        <span class="lang-es" style="display:none">Vive Varanasi desde su punto más sagrado — el río.
                            Mira despertar la ciudad con luz dorada, o flota mientras las lámparas de aceite brillan en
                            el Ganga Ārati.</span>
                        <span class="lang-it" style="display:none">Vivi Varanasi dal suo punto di osservazione più sacro
                            — il fiume. Guarda la città svegliarsi con luce dorata, o galleggia mentre le lampade a olio
                            tremolano sulle acque durante la Ganga Ārati.</span>
                    </p>
                    <div class="boat-options">
                        <div class="boat-option">
                            <div class="icon">🌅</div>
                            <strong><span class="lang-en">Morning Tour</span><span class="lang-es"
                                    style="display:none">Tour Mattutino</span><span class="lang-it"
                                    style="display:none">Tour Mattutino</span></strong>
                            <span><span class="lang-en">Dawn on the Ganga</span><span class="lang-es"
                                    style="display:none">Amanecer en el Gange</span><span class="lang-it"
                                    style="display:none">Alba sul Gange</span></span>
                        </div>
                        <div class="boat-option">
                            <div class="icon">🌇</div>
                            <strong><span class="lang-en">Evening Tour</span><span class="lang-es"
                                    style="display:none">Tour Tardele</span><span class="lang-it"
                                    style="display:none">Tour Serale</span></strong>
                            <span><span class="lang-en">Ārati Spectacle</span><span class="lang-es"
                                    style="display:none">Espectáculo dell'Ārati</span><span class="lang-it"
                                    style="display:none">Spettacolo dell'Ārati</span></span>
                        </div>
                    </div>
                    <div class="boat-price-tag">₹2,000 <sub>/ <span class="lang-en">group of 2–5 · ~1.5–2
                                hrs</span><span class="lang-es" style="display:none">grupo di 2–5 · ~1,5–2
                                horas</span><span class="lang-it" style="display:none">gruppo di 2–5 · ~1,5–2
                                ore</span></sub></div>
                    <a href="#booking" class="btn-primary">
                        <span class="lang-en">Request a Boat Tour</span>
                        <span class="lang-es" style="display:none">Solicitar un Tour en barca</span>
                        <span class="lang-it" style="display:none">Richiedi un Tour in Barca</span>
                    </a>
                </div>
                <div class="boat-visual">
                    <img src="https://media.istockphoto.com/id/1164242311/photo/tourist-enjoy-boat-ride-on-the-river-ganges-near-dashashwamedh-ghat-varanasi-at-twilight.jpg?s=612x612&w=0&k=20&c=STEa51Qs2Z6rmIHh6_N8t_kNINoMZ21JI4AlUiVZ1eo="
                        alt="Ganga Boat Ride" referrerpolicy="no-referrer"
                        style="width:100%;height:100%;object-fit:cover;">
                </div>
            </div>
        </div>
    </section>

    <!-- BOOKING -->
    <section id="booking" class="dark-mode-text">
        <div class="container">
            <div class="booking-grid">
                <div class="booking-info gsap-reveal">
                    <div class="section-label"><span><span class="lang-en">Begin Your Journey</span><span
                                class="lang-es" style="display:none">Inizia il Tuo Viaggio</span><span class="lang-it"
                                style="display:none">Inizia il Tuo Viaggio</span></span></div>
                    <h2 class="section-title">
                        <span class="lang-en">Book Your<br><em>Sacred Walk</em></span>
                        <span class="lang-es" style="display:none">Reservar la Tua<br><em>Camminata Sacra</em></span>
                        <span class="lang-it" style="display:none">Prenota la Tua<br><em>Camminata Sacra</em></span>
                    </h2>
                    <p>
                        <span class="lang-en">Fill the form and we will personally reach out to craft an experience that
                            speaks to your heart.</span>
                        <span class="lang-es" style="display:none">Completa el formulario y te contactaremos
                            personalmente para crear una experiencia que hable a tu corazón.</span>
                        <span class="lang-it" style="display:none">Compila il modulo e ti contatteremo personalmente per
                            creare un'esperienza che parli al tuo cuore.</span>
                    </p>
                    <ul class="booking-features">
                        <li><span class="lang-en">Small, intimate group experiences</span><span class="lang-es"
                                style="display:none">Experiencias en grupos pequeños intimi</span><span class="lang-it"
                                style="display:none">Esperienze in piccoli gruppi intimi</span></li>
                        <li><span class="lang-en">Flexible timings upon request</span><span class="lang-es"
                                style="display:none">Horario flessibili su richiesta</span><span class="lang-it"
                                style="display:none">Orari flessibili su richiesta</span></li>
                        <li><span class="lang-en">Custom itineraries available</span><span class="lang-es"
                                style="display:none">Itinerarios personalizados disponibles</span><span class="lang-it"
                                style="display:none">Itinerari personalizzati disponibili</span></li>
                        <li><span class="lang-en">Guided by a local heritage expert</span><span class="lang-es"
                                style="display:none">Guiado por un esperto locale del patrimonio</span><span
                                class="lang-it" style="display:none">Guidato da un esperto locale del patrimonio</span>
                        </li>
                        <li><span class="lang-en">Gentle, respectful approach to sacred spaces</span><span
                                class="lang-es" style="display:none">Approccio gentile e respetoso agli espacios
                                sagrados</span><span class="lang-it" style="display:none">Approccio gentile e rispettoso
                                agli spazi sacri</span></li>
                        <li><span class="lang-en">Todas las caminatas en inglés y español</span><span class="lang-es"
                                style="display:none">Todas las caminatas en inglés y español</span><span class="lang-it"
                                style="display:none">Tutte le passeggiate in inglese e hindi</span></li>
                    </ul>
                </div>
                <div class="booking-form gsap-reveal" data-delay="0.4">
                    <h3 class="form-title">
                        <span class="lang-en">Reserve Your Walk</span>
                        <span class="lang-es" style="display:none">Riserva la Tua Camminata</span>
                        <span class="lang-it" style="display:none">Riserva la Tua Camminata</span>
                    </h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label><span class="lang-en">Your Name</span><span class="lang-es" style="display:none">Il
                                    Tuo Nome</span><span class="lang-it" style="display:none">Il Tuo Nome</span></label>
                            <input type="text" placeholder="Full name" required>
                        </div>
                        <div class="form-group">
                            <label><span class="lang-en">Email Address</span><span class="lang-es"
                                    style="display:none">Indirizzo Email</span><span class="lang-it"
                                    style="display:none">Indirizzo Email</span></label>
                            <input type="email" placeholder="your@email.com" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><span class="lang-en">Preferred Date</span><span class="lang-es"
                                    style="display:none">Data Preferita</span><span class="lang-it"
                                    style="display:none">Data Preferita</span></label>
                            <input type="date" required>
                        </div>
                        <div class="form-group">
                            <label><span class="lang-en">Number of Guests</span><span class="lang-es"
                                    style="display:none">Numero di Ospiti</span><span class="lang-it"
                                    style="display:none">Numero di Ospiti</span></label>
                            <input type="number" placeholder="e.g. 2" min="1" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><span class="lang-en">Choose Your Walk</span><span class="lang-es"
                                style="display:none">Scegli la Tua Camminata</span><span class="lang-it"
                                style="display:none">Scegli la Tua Camminata</span></label>
                        <select required>
                            <option value="" disabled selected>
                                <span class="lang-en">Select an experience...</span>
                            </option>
                            <option>Waking the Gods: Morning Pilgrimage — ₹1,800/person</option>
                            <option>From Ashes to Eternity — ₹1,800/person</option>
                            <option>Trail of the Goddess — ₹1,800/person</option>
                            <option>The Great Labyrinth of Central Kashi — ₹1,800/person</option>
                            <option>Off the Trail Banaras Walk — ₹2,000/person</option>
                            <option>Ārati – The Flame of Devotion — ₹1,200/person</option>
                            <option>Ganga Boat Tour — ₹2,000/group</option>
                            <option>Full Day Heritage Tour — ₹3,500/person</option>
                            <option>Banaras, Your Way (Custom) — from ₹2,500</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label><span class="lang-en">Anything you'd like us to know?</span><span class="lang-es"
                                style="display:none">Qualcosa che vuoi saber?</span><span class="lang-it"
                                style="display:none">Qualcosa che vuoi farci sapere?</span></label>
                        <textarea
                            placeholder="Special interests, health considerations, spiritual background..."></textarea>
                    </div>
                    <button class="form-submit" onclick="event.preventDefault(); handleBooking(this);">
                        <span class="lang-en">Send My Enquiry ✦</span>
                        <span class="lang-es" style="display:none">Invia la Mia Richiesta ✦</span>
                        <span class="lang-it" style="display:none">Invia la Mia Richiesta ✦</span>
                    </button>
                    <div class="payment-note">
                        <span><span class="lang-en">Secure payment via</span><span class="lang-es"
                                style="display:none">Pago seguro vía</span><span class="lang-it"
                                style="display:none">Pagamento sicuro tramite</span></span>
                        <div class="payment-icons">
                            <span class="pay-badge">Razorpay</span><span class="pay-badge">UPI</span><span
                                class="pay-badge">Card</span><span class="pay-badge">PayPal</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info gsap-reveal">
                    <div class="section-label"><span><span class="lang-en">Find Us</span><span class="lang-es"
                                style="display:none">Encuéntranos</span><span class="lang-it"
                                style="display:none">Trovaci</span></span></div>
                    <h2 class="section-title"><span class="lang-en">Come to <em>Kashi</em></span><span class="lang-es"
                            style="display:none">Ven a <em>Kashi</em></span><span class="lang-it"
                            style="display:none">Vieni a <em>Kashi</em></span></h2>
                    <p
                        style="font-size:1.3rem;color:var(--text-muted);line-height:1.8;font-style:italic;margin-bottom:1rem;">
                        <span class="lang-en">Varanasi doesn't wait — but we will.</span>
                        <span class="lang-es" style="display:none">Varanasi no espera — pero nosotros sí.</span>
                        <span class="lang-it" style="display:none">Varanasi non aspetta — ma noi sì.</span>
                    </p>
                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon">📍</div>
                            <div><strong><span class="lang-en">Location</span><span class="lang-es"
                                        style="display:none">Posizione</span><span class="lang-it"
                                        style="display:none">Posizione</span></strong>
                                <p>Assi Ghat Area, Varanasi, Uttar Pradesh — 221005, India</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">✉</div>
                            <div><strong><span class="lang-en">Email</span><span class="lang-es"
                                        style="display:none">Email</span><span class="lang-it"
                                        style="display:none">Email</span></strong>
                                <p>mokshawalks@gmail.com</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">📞</div>
                            <div><strong><span class="lang-en">WhatsApp / Phone</span><span class="lang-es"
                                        style="display:none">WhatsApp / Teléfono</span><span class="lang-it"
                                        style="display:none">WhatsApp / Telefono</span></strong>
                                <p><a href="https://wa.me/916395399175?text=Namaste!%20I%20wish%20to%20book%20a%20sacred%20walk%20in%20Kashi%20(Varanasi)%20with%20Moksha%20Walks.%20Please%20share%20available%20tours%2C%20ghats%2C%20and%20timings."
                                        target="_blank" rel="noopener noreferrer"
                                        style="color:inherit;text-decoration:none;">+91 63953 99175</a></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">🕐</div>
                            <div><strong><span class="lang-en">Walk Hours</span><span class="lang-es"
                                        style="display:none">Horario delle Caminatas</span><span class="lang-it"
                                        style="display:none">Orari delle Camminate</span></strong>
                                <p><span class="lang-en">Morning walks start 5:30 AM · Evening walks by dusk</span><span
                                        class="lang-es" style="display:none">Passeggiate mattutine dalle 5:30 ·
                                        Passeggiate vespertinas al atardecer</span><span class="lang-it"
                                        style="display:none">Passeggiate mattutine dalle 5:30 · Passeggiate serali al
                                        tramonto</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="map-container gsap-reveal" data-delay="0.3">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3606.456!2d82.9995!3d25.2894!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398e2df8ef9d0aa5%3A0x57ed8a4f5d0e81f8!2sAssi%20Ghat%2C%20Varanasi%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1650000000000"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        title="Varanasi Map"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <?php include 'components/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="google-reviews.js"></script>
    <script>
        // =========================================================================
        // LOADING SCREEN
        // =========================================================================
        window.addEventListener('load', () => {
            setTimeout(() => { document.getElementById('loading-screen').classList.add('hidden'); }, 2200);
        });

        // =========================================================================
        // CUSTOM CURSOR
        // =========================================================================
        const cursor = document.getElementById('custom-cursor');
        const cursorRing = document.getElementById('cursor-ring');
        let mouseX = 0, mouseY = 0, ringX = 0, ringY = 0;
        document.addEventListener('mousemove', (e) => { mouseX = e.clientX; mouseY = e.clientY; cursor.style.left = mouseX + 'px'; cursor.style.top = mouseY + 'px'; });
        function animateRing() { ringX += (mouseX - ringX) * 0.12; ringY += (mouseY - ringY) * 0.12; cursorRing.style.left = ringX + 'px'; cursorRing.style.top = ringY + 'px'; requestAnimationFrame(animateRing); }
        animateRing();
        document.querySelectorAll('a, button, .walk-card, .faq-question').forEach(el => {
            el.addEventListener('mouseenter', () => cursorRing.classList.add('hovered'));
            el.addEventListener('mouseleave', () => cursorRing.classList.remove('hovered'));
        });

        // =========================================================================
        // SCROLL
        // =========================================================================
        window.addEventListener('scroll', () => {
            const docH = document.documentElement.scrollHeight - window.innerHeight;
            document.getElementById('scroll-progress').style.width = (window.scrollY / docH * 100) + '%';
            const btn = document.getElementById('back-to-top');
            if (window.scrollY > 400) btn.classList.add('visible'); else btn.classList.remove('visible');
            if (window.scrollY > 80) document.getElementById('navbar').classList.add('scrolled');
            else document.getElementById('navbar').classList.remove('scrolled');
        });

        // =========================================================================
        // GSAP
        // =========================================================================
        gsap.registerPlugin(ScrollTrigger);
        const heroTl = gsap.timeline();
        heroTl.to(".hero-title", { y: 0, opacity: 1, duration: 1.5, ease: "power4.out", delay: 0.2 })
            .to(".hero-tagline", { y: 0, opacity: 1, duration: 1.5, ease: "power3.out" }, "-=1")
            .to(".hero-buttons", { y: 0, opacity: 1, duration: 1.2, ease: "power3.out" }, "-=1")
            .to(".hero-scroll", { y: 0, opacity: 1, duration: 1.2, ease: "power2.out" }, "-=0.5");

        const slides = document.querySelectorAll('.hero-slide');
        let curSlide = 0;
        if (slides.length > 0) {
            setInterval(() => { slides[curSlide].classList.remove('active'); curSlide = (curSlide + 1) % slides.length; slides[curSlide].classList.add('active'); }, 2000);
        }

        gsap.to(".gsap-hero-parallax", { yPercent: 15, ease: "none", scrollTrigger: { trigger: "#hero", start: "top top", end: "bottom top", scrub: 1 } });
        gsap.utils.toArray('.gsap-reveal').forEach((elem) => {
            const delay = elem.getAttribute('data-delay') || 0;
            gsap.fromTo(elem, { y: 80, opacity: 0 }, { y: 0, opacity: 1, duration: 1.2, delay: parseFloat(delay), ease: "power3.out", scrollTrigger: { trigger: elem, start: "top 85%", toggleActions: "play none none reverse" } });
        });
        gsap.from(".gsap-stagger-card", { scrollTrigger: { trigger: ".why-grid", start: "top 80%" }, y: 60, opacity: 0, duration: 1, stagger: 0.2, ease: "power3.out" });
        gsap.from(".gsap-gallery-pic", { scrollTrigger: { trigger: ".gallery-grid", start: "top 80%" }, y: 50, opacity: 0, duration: 1, stagger: 0.1, ease: "power2.out" });
        gsap.to(".gsap-floating-element", { y: -15, duration: 3, repeat: -1, yoyo: true, ease: "sine.inOut" });

        // Testimonials horizontal scroll (desktop only)
        const testiTrack = document.getElementById("testi-scroll-track");
        if (window.innerWidth > 768) {
            gsap.to(testiTrack, {
                x: () => -(testiTrack.scrollWidth - document.documentElement.clientWidth + 100) + "px",
                ease: "none",
                scrollTrigger: { trigger: "#testimonials", pin: true, scrub: 1, start: "center center", end: () => "+=" + testiTrack.scrollWidth }
            });
        }

        window.addEventListener('load', () => {
            ScrollTrigger.refresh();
            setTimeout(() => {
                document.querySelectorAll('.gsap-reveal, .gsap-stagger-card, .gsap-gallery-pic').forEach(el => {
                    if (window.getComputedStyle(el).opacity === "0") gsap.to(el, { opacity: 1, y: 0, duration: 0.5 });
                });
            }, 2500);
        });

        // =========================================================================
        // MOBILE TESTIMONIALS SLIDER
        // =========================================================================
        (function initTestitSlider() {
            if (window.innerWidth > 768) return;

            const track = document.getElementById('testi-scroll-track');
            const cards = track.querySelectorAll('.testimonial-card');
            const dotsEl = document.getElementById('testi-dots');
            let currentIndex = 0;
            let startX = 0;
            let isDragging = false;
            let dots = [];
            const AUTO_MS = 4500;
            let autoTimer = null;

            function updateSlider() {
                const cardWidth = cards[0].offsetWidth;
                track.style.transform = 'translateX(-' + (currentIndex * cardWidth) + 'px)';
                dots.forEach((d, i) => d.classList.toggle('active', i === currentIndex));
            }

            function stopAutoplay() {
                if (autoTimer) { clearInterval(autoTimer); autoTimer = null; }
            }

            function startAutoplay() {
                stopAutoplay();
                autoTimer = setInterval(() => {
                    currentIndex = (currentIndex + 1) % cards.length;
                    updateSlider();
                }, AUTO_MS);
            }

            function goToSlide(index) {
                currentIndex = ((index % cards.length) + cards.length) % cards.length;
                updateSlider();
                startAutoplay();
            }

            cards.forEach((_, i) => {
                const dot = document.createElement('button');
                dot.className = 'testi-dot' + (i === 0 ? ' active' : '');
                dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
                dot.addEventListener('click', () => goToSlide(i));
                dotsEl.appendChild(dot);
                dots.push(dot);
            });

            // Touch swipe
            track.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; isDragging = true; stopAutoplay(); }, { passive: true });
            track.addEventListener('touchend', (e) => {
                if (!isDragging) return;
                const diff = startX - e.changedTouches[0].clientX;
                if (Math.abs(diff) > 50) {
                    if (diff > 0) currentIndex = (currentIndex + 1) % cards.length;
                    else currentIndex = (currentIndex - 1 + cards.length) % cards.length;
                    updateSlider();
                }
                isDragging = false;
                startAutoplay();
            }, { passive: true });

            // Arrow buttons
            window.testitNav = function (dir) {
                goToSlide(currentIndex + dir);
            };

            // Re-calc on resize
            window.addEventListener('resize', updateSlider);

            const testiOuter = document.getElementById('testi-outer');
            const visibilityObserver = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting) startAutoplay();
                else stopAutoplay();
            }, { threshold: 0.25 });
            visibilityObserver.observe(testiOuter);

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) stopAutoplay();
                else if (window.innerWidth <= 768) startAutoplay();
            });

            updateSlider();
            startAutoplay();
        })();

        // =========================================================================
        // BOOKING COUNTER
        // =========================================================================
        let bookingTarget = 23, bookingCurrent = 17;
        const bookingEl = document.getElementById('bookings-counter');
        setTimeout(() => {
            const iv = setInterval(() => {
                if (bookingCurrent < bookingTarget) { bookingCurrent++; bookingEl.textContent = bookingCurrent; }
                else clearInterval(iv);
            }, 120);
        }, 2500);

        const counters = document.querySelectorAll('.counter');
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.getAttribute('data-target'));
                    let current = 0;
                    const increment = Math.ceil(target / 60);
                    const iv = setInterval(() => {
                        current = Math.min(current + increment, target);
                        entry.target.textContent = current.toLocaleString('en-IN');
                        if (current >= target) { entry.target.textContent = target.toLocaleString('en-IN') + '+'; clearInterval(iv); }
                    }, 30);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        counters.forEach(c => counterObserver.observe(c));

        // =========================================================================
        // WALK MODAL
        // =========================================================================
        const walkData = {
            morning: { img: "https://media.istockphoto.com/id/1150785599/photo/ganga-aarti-puja.jpg?s=1024x1024&w=is&k=20&c=QcoFSFH0_4yzbvmVHFWbYXUrCvCAoYrg4aGS2054BL0=", tag: "Morning · 5:30 AM", title: "Waking the Gods: A Morning Pilgrimage", meta: "⏱ 4–5 Hours · Max 8 people · English & Hindi", desc: "Begin at Assi Ghat as the horizon glows with dawn light. Witness Subah-e-Banaras — the morning awakening of the city — with Vedic chants, sacred bathing rituals, and Varanasi's oldest Shiva temple.", highlights: ["Sunrise at Assi Ghat with Vedic chanting", "Witness sacred ritual bathing in the Ganga", "Visit a 17th-century mystic's home", "Varanasi's oldest active Shiva temple", "Hidden lane street food & chai", "Stories of saints, sages and Mughal history"], price: "₹1,800 <sub>per person</sub>" },
            ashes: { img: "https://media.istockphoto.com/id/1212507455/photo/manikarnika-ghat-varanasi.jpg?s=612x612&w=0&k=20&c=asnZJ0j4e3vhRonPZlaxjvscuwn-emCEJAzlvC2dyk4=", tag: "Life & Death", title: "From Ashes to Eternity", meta: "⏱ 4–5 Hours · Max 8 people · Sensitive content", desc: "The most profound walk offered. An honest, compassionate exploration of life, death, and liberation in the city where moksha is believed to be granted. Walk with Shubham through the world of the Dom Raja.", highlights: ["The philosophy of death in Hindu thought", "Respectful visit near Manikarnika Ghat", "The Dom Raja community and their sacred role", "Ancient cremation poetry & ritual", "Hidden temples of Kala Bhairava", "A quiet conversation about impermanence"], price: "₹1,800 <sub>per person</sub>" },
            goddess: { img: "https://media.istockphoto.com/id/1888067686/photo/sadhus-performs-his-first-shahi-snan-during-the-hindu-kumbh-mela-celebration-in-hallahabad.jpg?s=612x612", tag: "Sacred Feminine", title: "Trail of the Goddess", meta: "⏱ 4–5 Hours · Max 8 people", desc: "Kashi is one of the most important sites of Shakti worship in India. This walk explores the sacred feminine — from ancient Kali shrines to tantric spaces, from the 64 Yoginis to the living tradition of the Devi puja.", highlights: ["Ancient hidden Kali and Durga temples", "Shakti philosophy and Tantric tradition", "The 64 Yogini tradition", "Sacred feminine in everyday Banaras life", "Devotional songs and offerings", "Devi puja participation"], price: "₹1,800 <sub>per person</sub>" },
            labyrinth: { img: "https://i0.wp.com/traveltwosome.com/wp-content/uploads/2015/03/var.jpg?fit=1024%2C768&ssl=1", tag: "Old City · Afternoon", title: "The Great Labyrinth of Central Kashi", meta: "⏱ 4–5 Hours · Max 8 people", desc: "Lose yourself — intentionally — in the oldest continuously inhabited city on earth. 3,000 years of history compress into narrow alleyways. Navigate the chaotic, sacred maze of old Varanasi and emerge transformed.", highlights: ["Vishwanath Temple corridor approach", "Mughal architecture and Aurangzeb's mosque", "Blue Lassi at Shyam Lal's original shop", "The silk weavers' quarter and Banarasi craft", "Paan and the rituals of a Banaras afternoon", "Secret temple gardens and water tanks"], price: "₹1,800 <sub>per person</sub>" },
            offtrail: { img: "https://media.istockphoto.com/id/1862689429/photo/varanasi-is-considered-the-spiritual-city-of-india.jpg?s=612x612", tag: "Off the Beaten Path", title: "Off the Trail Banaras", meta: "⏱ 4.5–5.5 Hours · Max 6 people", desc: "For the traveller who has 'done' Varanasi and wants to go deeper. This walk ventures far from the tourist circuit — into residential ghats, forgotten temples, music schools, wrestling akhadas, and the everyday magic.", highlights: ["Residential ghats untouched by tourism", "A visit to a traditional akhada (wrestling gym)", "The Banarasi classical music tradition", "Old photography studios and forgotten lanes", "A boatman's story at a quiet ghat", "Kashi's best kept food secrets"], price: "₹2,000 <sub>per person</sub>" },
            custom: { img: "https://media.istockphoto.com/id/806399396/photo/indian-sadhu-in-varanasi-india.jpg?s=612x612", tag: "Fully Custom", title: "Banaras, Your Way", meta: "⏱ Tailored duration · Private experience", desc: "Design your own journey through Kashi. Whether you're a researcher, a devotee, a photographer, celebrating an anniversary, or bringing elderly parents on a pilgrimage — Shubham will craft the perfect experience.", highlights: ["100% custom itinerary", "Private guide — just your group", "Flexible start time and pace", "Special interest focus (photography, food, music, religion)", "Accessible options for elderly/differently abled", "Multi-day options available"], price: "₹2,500+ <sub>per person</sub>" }
        };

        function openModal(key) {
            const d = walkData[key];
            document.getElementById('modal-img').src = d.img;
            document.getElementById('modal-tag').textContent = d.tag;
            document.getElementById('modal-title').textContent = d.title;
            document.getElementById('modal-meta').textContent = d.meta;
            document.getElementById('modal-desc').textContent = d.desc;
            document.getElementById('modal-price').innerHTML = d.price;
            document.getElementById('modal-highlights').innerHTML = d.highlights.map(h => `<li>${h}</li>`).join('');
            document.getElementById('walk-modal').classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeModal() { document.getElementById('walk-modal').classList.remove('open'); document.body.style.overflow = ''; }
        function closeModalOnOverlay(e) { if (e.target === document.getElementById('walk-modal')) closeModal(); }
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

        // =========================================================================
        // FAQ
        // =========================================================================
        function toggleFaq(btn) {
            const item = btn.parentElement;
            const wasOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
            if (!wasOpen) item.classList.add('open');
        }

        // =========================================================================
        // CALENDAR
        // =========================================================================
        let calYear, calMonth;
        const now = new Date();
        calYear = now.getFullYear(); calMonth = now.getMonth();
        const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        function getAvailability(y, m, d) {
            const seed = (y * 100 + m) * 31 + d;
            const r = (seed * 1664525 + 1013904223) & 0x7fffffff;
            const pct = r % 100;
            if (pct < 15) return 'full';
            if (pct < 35) return 'limited';
            return 'available';
        }
        function renderCalendar() {
            document.getElementById('cal-month-label').textContent = monthNames[calMonth] + ' ' + calYear;
            const grid = document.getElementById('cal-grid');
            grid.innerHTML = '';
            const firstDay = new Date(calYear, calMonth, 1).getDay();
            const daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();
            for (let i = 0; i < firstDay; i++) { const e = document.createElement('div'); e.className = 'cal-day empty'; grid.appendChild(e); }
            for (let d = 1; d <= daysInMonth; d++) {
                const cell = document.createElement('div');
                const isPast = new Date(calYear, calMonth, d) < new Date(now.getFullYear(), now.getMonth(), now.getDate());
                const isToday = calYear === now.getFullYear() && calMonth === now.getMonth() && d === now.getDate();
                if (isToday) { cell.className = 'cal-day today'; }
                else if (isPast) { cell.className = 'cal-day past'; }
                else { const av = getAvailability(calYear, calMonth, d); cell.className = 'cal-day ' + av; if (av !== 'full') { cell.onclick = () => showCalInfo(calYear, calMonth, d, av); } }
                cell.textContent = d;
                grid.appendChild(cell);
            }
        }
        function showCalInfo(y, m, d, av) {
            const info = document.getElementById('cal-info');
            const dateStr = `${d} ${monthNames[m]} ${y}`;
            if (av === 'available') info.innerHTML = `✦ <strong>${dateStr}</strong> — Slots available! <a href="#booking" style="color:var(--saffron);text-decoration:none;border-bottom:1px solid var(--saffron);">Book this date →</a>`;
            else info.innerHTML = `⚠ <strong>${dateStr}</strong> — Only 1–2 spots left! <a href="#booking" style="color:var(--saffron);text-decoration:none;border-bottom:1px solid var(--saffron);">Book quickly →</a>`;
            info.classList.add('show');
        }
        function changeMonth(dir) {
            calMonth += dir;
            if (calMonth > 11) { calMonth = 0; calYear++; }
            if (calMonth < 0) { calMonth = 11; calYear--; }
            renderCalendar();
            document.getElementById('cal-info').classList.remove('show');
        }
        renderCalendar();

        // =========================================================================
        // LANGUAGE TOGGLE — 3 languages
        // =========================================================================
        function setLanguage(lang) {
            const body = document.body;
            // Remove all language classes
            body.classList.remove('spanish', 'italiano');

            document.querySelectorAll('.lang-switch').forEach(btn => btn.classList.remove('active'));

            // Get all lang spans
            const enEls = document.querySelectorAll('.lang-en');
            const esEls = document.querySelectorAll('.lang-es');
            const itEls = document.querySelectorAll('.lang-it');

            if (lang === 'es') {
                body.classList.add('spanish');
                document.querySelectorAll('.lang-switch[data-lang="es"]').forEach(btn => btn.classList.add('active'));
                enEls.forEach(el => el.style.display = 'none');
                esEls.forEach(el => el.style.display = el.tagName === 'SPAN' ? 'inline' : 'block');
                itEls.forEach(el => el.style.display = 'none');
            } else if (lang === 'it') {
                body.classList.add('italiano');
                document.querySelectorAll('.lang-switch[data-lang="it"]').forEach(btn => btn.classList.add('active'));
                enEls.forEach(el => el.style.display = 'none');
                esEls.forEach(el => el.style.display = 'none');
                itEls.forEach(el => el.style.display = el.tagName === 'SPAN' ? 'inline' : 'block');
            } else {
                document.querySelectorAll('.lang-switch[data-lang="en"]').forEach(btn => btn.classList.add('active'));
                enEls.forEach(el => el.style.display = el.tagName === 'SPAN' ? 'inline' : 'block');
                esEls.forEach(el => el.style.display = 'none');
                itEls.forEach(el => el.style.display = 'none');
            }
            if (typeof renderGoogleReviews === 'function') renderGoogleReviews();
        }

        // =========================================================================
        // MOBILE MENU
        // =========================================================================
        function toggleMenu() {
            document.getElementById('nav-links').classList.toggle('active');
            document.querySelector('.mobile-menu-btn').classList.toggle('active');
        }
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('nav-links').classList.remove('active');
                document.querySelector('.mobile-menu-btn').classList.remove('active');
            });
        });

        // =========================================================================
        // BOOKING FORM
        // =========================================================================
        function handleBooking(btn) {
            btn.textContent = '✦ Enquiry Sent! We will contact you within 24hrs ✦';
            btn.style.background = 'var(--gold)';
            btn.style.color = 'var(--dark)';
            btn.style.fontSize = '0.85rem';
            setTimeout(() => {
                btn.textContent = 'Send Another Enquiry ✦';
                btn.style.background = 'linear-gradient(135deg, var(--saffron), #E67E00)';
                btn.style.color = 'white';
                btn.style.fontSize = '1.1rem';
            }, 5000);
        }

        // =========================================================================
        // MOBILE AUTO SLIDERS FOR WHY & PRICING
        // =========================================================================
        (function initMobileAutoSliders() {
            function setupAutoScroll(gridId, delay = 3500) {
                const grid = document.getElementById(gridId);
                if (!grid) return;

                let autoScrollTimer = null;
                let activeIndex = 0;
                let isUserInteracting = false;

                function getNextIndex() {
                    const cards = grid.children;
                    if (!cards.length) return 0;
                    return (activeIndex + 1) % cards.length;
                }

                function scrollStep() {
                    if (isUserInteracting || window.innerWidth > 768) return;
                    const cards = grid.children;
                    if (!cards.length) return;

                    activeIndex = getNextIndex();
                    const card = cards[activeIndex];
                    if (card) {
                        grid.scrollTo({
                            left: card.offsetLeft - grid.offsetLeft - 16,
                            behavior: 'smooth'
                        });
                    }
                }

                function start() {
                    stop();
                    autoScrollTimer = setInterval(scrollStep, delay);
                }

                function stop() {
                    if (autoScrollTimer) clearInterval(autoScrollTimer);
                }

                grid.addEventListener('touchstart', () => {
                    isUserInteracting = true;
                    stop();
                }, { passive: true });

                grid.addEventListener('touchend', () => {
                    setTimeout(() => {
                        const cards = grid.children;
                        if (cards.length) {
                            const scrollLeft = grid.scrollLeft;
                            let closestIndex = 0;
                            let minDiff = Infinity;
                            for (let i = 0; i < cards.length; i++) {
                                const diff = Math.abs(cards[i].offsetLeft - grid.offsetLeft - 16 - scrollLeft);
                                if (diff < minDiff) {
                                    minDiff = diff;
                                    closestIndex = i;
                                }
                            }
                            activeIndex = closestIndex;
                        }
                        isUserInteracting = false;
                        start();
                    }, 150);
                }, { passive: true });

                const observer = new IntersectionObserver((entries) => {
                    if (entries[0].isIntersecting) {
                        start();
                    } else {
                        stop();
                    }
                }, { threshold: 0.05 });

                observer.observe(grid);
            }

            window.addEventListener('load', () => {
                setupAutoScroll('why-grid', 3500);
                setupAutoScroll('pricing-grid', 3800);
            });
        })();
    </script>
</body>

</html>