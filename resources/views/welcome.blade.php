
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshMart - Fresh Living, Naturally</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --forest: #174F32;
            --green: #34794D;
            --light-green: #E8EFDF;
            --cream: #FBF9F2;
            --white: #FFFFFF;
            --gold: #DDA75F;
            --text: #26382D;
            --muted: #7B877D;
            --border: #EAECE5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: var(--white);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input { font: inherit; }

        .container {
            width: min(1180px, 90%);
            margin: auto;
        }

        /* ANNOUNCEMENT */
        .announcement {
            background: var(--forest);
            color: white;
            text-align: center;
            padding: 10px 15px;
            font-size: 12px;
            letter-spacing: .4px;
        }

        .announcement i {
            color: #E5C38B;
            margin-right: 7px;
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255,255,255,.96);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-inner {
            min-height: 83px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--light-green);
            display: grid;
            place-items: center;
            color: var(--forest);
            font-size: 23px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            color: var(--forest);
            letter-spacing: -.7px;
        }

        .brand-name span { color: var(--green); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            font-size: 13px;
            font-weight: 600;
            color: #59675C;
            position: relative;
            padding: 30px 0;
            transition: color .2s;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 19px;
            height: 2px;
            border-radius: 2px;
            background: var(--green);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform .2s ease;
        }

        .nav-links a:hover,
        .nav-links a:focus-visible,
        .nav-links a.active {
            color: var(--green);
        }

        .nav-links a:hover::after,
        .nav-links a:focus-visible::after,
        .nav-links a.active::after {
            transform: scaleX(1);
        }

        .nav-search {
            height: 43px;
            width: 235px;
            border: 1px solid var(--border);
            border-radius: 30px;
            display: flex;
            align-items: center;
            padding: 0 15px;
            gap: 9px;
            background: #FAFAF7;
        }

        .nav-search:focus-within {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(52,121,77,.08);
        }

        .nav-search i { color: var(--muted); }

        .nav-search input {
            width: 100%;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            font-size: 12px;
        }

        .nav-search input::-webkit-search-cancel-button {
            cursor: pointer;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-btn {
            font-size: 13px;
            font-weight: 700;
            color: var(--forest);
            padding: 11px 15px;
        }

        .register-btn {
            background: var(--forest);
            color: white;
            padding: 12px 19px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .register-btn:hover,
        .primary-btn:hover {
            background: #246641;
            transform: translateY(-2px);
        }

        .mobile-menu {
            display: none;
            border: none;
            background: transparent;
            color: var(--forest);
            font-size: 26px;
            cursor: pointer;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-radius: 10px;
        }

        /* HERO */
        .hero {
            background: var(--cream);
            overflow: hidden;
            padding: 65px 0 75px;
        }

        .hero-content {
            display: grid;
            grid-template-columns: .92fr 1.08fr;
            align-items: center;
            gap: 45px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--green);
            background: #EAF0E3;
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .hero-label i { font-size: 14px; }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 5.2vw, 67px);
            line-height: 1.12;
            color: var(--forest);
            letter-spacing: -1.8px;
            max-width: 520px;
        }

        .hero h1 em {
            color: #8A9D66;
            font-weight: 500;
        }

        .hero-description {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
            max-width: 440px;
            margin: 23px 0 30px;
        }

        .hero-buttons {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 15px 23px;
            background: var(--forest);
            color: white;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
            transition: .25s;
        }

        .text-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--forest);
            font-size: 12px;
            font-weight: 700;
        }

        .hero-note {
            margin-top: 43px;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .avatar-stack { display: flex; }

        .avatar-stack img {
            width: 31px;
            height: 31px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--cream);
            margin-left: -8px;
        }

        .avatar-stack img:first-child { margin-left: 0; }

        .hero-note p {
            font-size: 11px;
            color: var(--muted);
            line-height: 1.5;
        }

        .hero-note strong { color: var(--forest); }

        .hero-visual {
            position: relative;
            min-height: 460px;
        }

        .hero-photo {
            width: 100%;
            height: 445px;
            object-fit: cover;
            border-radius: 48% 48% 8px 8px;
            display: block;
        }

        .hero-sticker {
            position: absolute;
            left: -28px;
            bottom: 37px;
            width: 125px;
            height: 125px;
            border-radius: 50%;
            background: var(--forest);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            transform: rotate(-10deg);
            box-shadow: 0 12px 30px rgba(23,79,50,.17);
        }

        .hero-sticker i {
            font-size: 24px;
            margin-bottom: 5px;
            color: #D7E5C9;
        }

        .hero-sticker strong {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
        }

        .hero-sticker span {
            font-size: 9px;
            letter-spacing: 1px;
            margin-top: 3px;
        }

        .hero-floating {
            position: absolute;
            right: -15px;
            top: 40px;
            background: white;
            padding: 15px 19px;
            border-radius: 8px;
            box-shadow: 0 10px 35px rgba(0,0,0,.08);
        }

        .hero-floating strong {
            display: block;
            color: var(--forest);
            font-size: 13px;
        }

        .hero-floating span {
            color: var(--muted);
            font-size: 10px;
        }

        /* TRUST STRIP */
        .trust-strip {
            border-bottom: 1px solid var(--border);
            background: white;
        }

        .trust-inner {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            padding: 25px 0;
            gap: 20px;
        }

        .trust-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .trust-item i {
            color: var(--green);
            font-size: 23px;
        }

        .trust-item strong {
            display: block;
            color: var(--forest);
            font-size: 12px;
        }

        .trust-item span {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        /* SECTION GENERAL */
        section { scroll-margin-top: 95px; }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 32px;
        }

        .eyebrow {
            display: block;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            color: var(--forest);
            font-size: clamp(29px, 3.2vw, 39px);
            font-weight: 600;
            letter-spacing: -.6px;
        }

        .section-heading p {
            font-size: 12px;
            color: var(--muted);
            margin-top: 9px;
        }

        .view-all {
            font-size: 12px;
            color: var(--green);
            font-weight: 700;
            white-space: nowrap;
        }

        .view-all i { margin-left: 5px; }

        /* CATEGORIES */
        .categories { padding: 85px 0; }

        .category-grid {
            display: flex;
            flex-wrap: nowrap;
            gap: 22px;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 8px 2px 20px;
            scroll-behavior: smooth;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: #34794D #E8EFDF;
        }

        .category-grid::-webkit-scrollbar { height: 6px; }

        .category-grid::-webkit-scrollbar-track {
            background: #E8EFDF;
            border-radius: 10px;
        }

        .category-grid::-webkit-scrollbar-thumb {
            background: #34794D;
            border-radius: 10px;
        }

        .category-card {
            flex: 0 0 210px;
            min-width: 0;
            text-align: center;
            cursor: pointer;
            scroll-snap-align: start;
        }

        .category-image {
            width: 100%;
            height: 165px;
            overflow: hidden;
            border-radius: 10px;
            background: var(--cream);
            margin-bottom: 15px;
        }

        .category-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .category-card:hover .category-image img {
            transform: scale(1.07);
        }

        .category-card h3 {
            color: var(--forest);
            font-size: 13px;
            font-weight: 700;
        }

        .category-card p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 5px;
            line-height: 1.6;
        }

        /* PRODUCTS */
        .products-section {
            background: #F8F8F2;
            padding: 85px 0;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .product-card {
            background: white;
            border: 1px solid #EFF0E9;
            border-radius: 8px;
            overflow: hidden;
            transition: .25s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(28,67,40,.08);
        }

        .product-image {
            height: 220px;
            position: relative;
            overflow: hidden;
            background: #f7f8f3;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform .4s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-tag {
            position: absolute;
            left: 12px;
            top: 12px;
            background: #E9F0E2;
            color: var(--forest);
            padding: 6px 10px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: 700;
        }

        .product-info { padding: 17px; }

        .product-category {
            font-size: 9px;
            color: #879186;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .product-info h3 {
            font-size: 14px;
            color: var(--forest);
            margin: 7px 0;
        }

        .product-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 15px;
        }

        .product-price {
            color: var(--forest);
            font-size: 14px;
            font-weight: 700;
        }

        .product-price span {
            font-size: 10px;
            color: var(--muted);
            font-weight: 400;
        }

        .add-btn {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--forest);
            color: white;
            display: grid;
            place-items: center;
            font-size: 15px;
            transition: .2s;
        }

        .add-btn:hover {
            background: var(--green);
            transform: rotate(90deg);
        }

        /* SMART RECOMMENDATION */
        .smart-section { padding: 90px 0; }

        .smart-box {
            background: var(--forest);
            border-radius: 12px;
            min-height: 350px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
        }

        .smart-content {
            padding: 55px;
            display: flex;
            justify-content: center;
            flex-direction: column;
        }

        .smart-content .eyebrow { color: #C7DAB7; }

        .smart-content h2 {
            font-family: 'Playfair Display', serif;
            color: white;
            font-size: 39px;
            line-height: 1.2;
            max-width: 430px;
        }

        .smart-content p {
            color: #D1DDCF;
            font-size: 12px;
            line-height: 1.9;
            max-width: 420px;
            margin: 18px 0 25px;
        }

        .smart-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #E9EEDC;
            color: var(--forest);
            padding: 14px 20px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            width: fit-content;
        }

        .smart-image { min-height: 350px; }

        .smart-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* PICKUP */
        .pickup-section {
            padding: 80px 0;
            background: var(--cream);
        }

        .pickup-layout {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            align-items: center;
            gap: 65px;
        }

        .pickup-image {
            height: 390px;
            position: relative;
        }

        .pickup-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

        .pickup-caption {
            position: absolute;
            bottom: 18px;
            left: 18px;
            background: white;
            padding: 13px 17px;
            border-radius: 5px;
            box-shadow: 0 5px 20px rgba(0,0,0,.08);
        }

        .pickup-caption strong {
            display: block;
            font-size: 12px;
            color: var(--forest);
        }

        .pickup-caption span {
            font-size: 10px;
            color: var(--muted);
        }

        .pickup-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 40px;
            color: var(--forest);
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .pickup-content > p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
            margin-bottom: 25px;
        }

        .pickup-step {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin: 20px 0;
        }

        .step-number {
            flex-shrink: 0;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #E7EDDF;
            color: var(--forest);
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 700;
        }

        .pickup-step h3 {
            font-size: 12px;
            color: var(--forest);
            margin-bottom: 5px;
        }

        .pickup-step p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        /* NEWSLETTER */
        .newsletter {
            padding: 75px 0;
            text-align: center;
        }

        .newsletter h2 {
            font-family: 'Playfair Display', serif;
            color: var(--forest);
            font-size: 35px;
        }

        .newsletter p {
            color: var(--muted);
            font-size: 12px;
            margin: 12px 0 23px;
        }

        .newsletter-form {
            display: flex;
            max-width: 420px;
            margin: auto;
            border: 1px solid var(--border);
            padding: 5px;
            border-radius: 5px;
        }

        .newsletter-form input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            padding: 10px;
            font-size: 12px;
        }

        .newsletter-form button {
            border: none;
            background: var(--forest);
            color: white;
            padding: 12px 18px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        /* FOOTER */
        footer {
            background: #153D29;
            color: white;
            padding: 60px 0 20px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 40px;
            padding-bottom: 45px;
        }

        .footer-brand .brand-name { color: white; }

        .footer-brand .brand-icon {
            background: #2D6545;
            color: white;
        }

        .footer-brand p {
            color: #B9C9BC;
            font-size: 11px;
            line-height: 1.9;
            max-width: 260px;
            margin-top: 18px;
        }

        .footer-column h3 {
            font-size: 12px;
            margin-bottom: 18px;
        }

        .footer-column a {
            display: block;
            color: #B9C9BC;
            font-size: 11px;
            margin: 12px 0;
            transition: .2s;
        }

        .footer-column a:hover { color: white; }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.13);
            padding-top: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            color: #B9C9BC;
            font-size: 10px;
        }

        .social-links {
            display: flex;
            gap: 17px;
            font-size: 15px;
        }

        /* RESPONSIVE */
        @media (max-width: 1050px) {
            .nav-links { gap: 15px; }
            .nav-search { width: 180px; }
            .hero-content { gap: 25px; }

            .hero-visual { min-height: 390px; }
            .hero-photo { height: 390px; }

            .product-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 800px) {
            .nav-inner {
                min-height: 72px;
                flex-wrap: wrap;
                gap: 12px;
                padding: 12px 0;
            }

            .brand { order: 1; }

            .nav-search {
                order: 2;
                flex: 1;
                width: auto;
            }

            .nav-actions {
                order: 3;
            }

            .mobile-menu {
                order: 4;
                display: flex;
                margin-left: 0;
            }

            .nav-links {
                display: none;
                width: 100%;
                order: 5;
                flex-direction: column;
                align-items: flex-start;
                gap: 0;
                padding: 8px 0;
                border-top: 1px solid var(--border);
            }

            .nav-links.active { display: flex; }

            .nav-links a {
                width: 100%;
                padding: 13px 4px;
            }

            .nav-links a::after {
                right: auto;
                bottom: 7px;
                width: 34px;
            }

            .hero-content { grid-template-columns: 1fr; }

            .hero-copy { text-align: center; }

            .hero h1,
            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons,
            .hero-note { justify-content: center; }

            .hero-visual {
                width: 90%;
                margin: 20px auto 0;
                min-height: 380px;
            }

            .hero-photo { height: 380px; }

            .trust-inner { grid-template-columns: repeat(2, 1fr); }

            .product-grid { grid-template-columns: repeat(2, 1fr); }

            .smart-box { grid-template-columns: 1fr; }

            .smart-content { padding: 40px 30px; }

            .smart-image {
                height: 280px;
                min-height: 280px;
            }

            .pickup-layout {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .pickup-image { height: 320px; }

            .footer-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 520px) {
            .announcement { font-size: 10px; }
            .brand-name { font-size: 22px; }

            .brand-icon {
                width: 36px;
                height: 36px;
                font-size: 20px;
            }

            .nav-inner {
                display: grid;
                grid-template-columns: minmax(0, 1fr) 44px;
                gap: 10px 12px;
                align-items: center;
            }

            .brand {
                grid-column: 1;
                grid-row: 1;
            }

            .mobile-menu {
                grid-column: 2;
                grid-row: 1;
                justify-self: end;
            }

            .nav-search {
                grid-column: 1 / -1;
                grid-row: 2;
                width: 100%;
                max-width: none;
            }

            .nav-actions {
                grid-column: 1 / -1;
                grid-row: 3;
                justify-content: flex-end;
                gap: 6px;
            }

            .nav-links {
                grid-column: 1 / -1;
                grid-row: 4;
            }

            .login-btn {
                padding: 9px 7px;
                font-size: 11px;
            }

            .register-btn {
                padding: 10px 12px;
                font-size: 10px;
            }

            .hero { padding: 45px 0 55px; }
            .hero h1 { font-size: 43px; }
            .hero-description { font-size: 12px; }

            .hero-visual {
                width: 94%;
                min-height: 300px;
            }

            .hero-photo { height: 300px; }

            .hero-sticker {
                width: 90px;
                height: 90px;
                left: -12px;
                bottom: 20px;
            }

            .hero-sticker strong { font-size: 14px; }
            .hero-sticker span { font-size: 7px; }

            .hero-floating {
                right: -7px;
                top: 15px;
                padding: 11px;
            }

            .hero-floating strong { font-size: 10px; }

            .trust-item { justify-content: flex-start; }
            .trust-item i { font-size: 19px; }
            .trust-item strong { font-size: 10px; }
            .trust-item span { font-size: 9px; }

            .categories,
            .products-section,
            .smart-section,
            .pickup-section {
                padding: 60px 0;
            }

            .section-heading { align-items: flex-start; }
            .section-heading h2 { font-size: 28px; }
            .section-heading p { font-size: 11px; }

            .category-card { flex-basis: 165px; }
            .category-image { height: 135px; }

            .product-grid { gap: 12px; }
            .product-image { height: 160px; }
            .product-info { padding: 12px; }
            .product-info h3 { font-size: 12px; }
            .product-price { font-size: 12px; }

            .smart-content h2,
            .pickup-content h2 {
                font-size: 31px;
            }

            .smart-content { padding: 35px 23px; }
            .pickup-image { height: 260px; }
            .newsletter { padding: 60px 0; }
            .newsletter h2 { font-size: 28px; }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 30px 18px;
            }

            .footer-brand { grid-column: 1 / -1; }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- ANNOUNCEMENT -->
    <div class="announcement">
        <i class="bi bi-leaf"></i>
        Fresh ingredients, healthier choices — every single day.
    </div>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container nav-inner">

            <a href="{{ route('home') }}" class="brand">
                <div class="brand-icon">
                    <i class="bi bi-flower1"></i>
                </div>
                <div class="brand-name">Fresh<span>Mart.</span></div>
            </a>

            <nav class="nav-links" id="navLinks">
                <a href="#home">Home</a>
                <a href="#categories">Categories</a>
                <a href="#products">Our Products</a>
                <a href="#about">About Us</a>
            </nav>

            <!-- SEARCH PRODUK -->
            <form class="nav-search" action="{{ route('pelanggan.belanja') }}" method="GET">
                <i class="bi bi-search"></i>
                <input
                    type="search"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Search fresh products..."
                    aria-label="Cari produk"
                >
            </form>

            <div class="nav-actions">
                <a href="{{ route('login') }}" class="login-btn">Login</a>
                <a href="{{ route('register') }}" class="register-btn">Join Us</a>
            </div>

            <button class="mobile-menu" id="menuButton" aria-label="Buka menu" aria-expanded="false" aria-controls="navLinks">
                <i class="bi bi-list"></i>
            </button>

        </div>
    </header>

    <!-- HERO -->
    <main>
        <section class="hero" id="home">
            <div class="container hero-content">

                <div class="hero-copy">

                    <div class="hero-label">
                        <i class="bi bi-stars"></i>
                        Naturally fresh, always better
                    </div>

                    <h1>
                        Good Food.<br>
                        Better Life.<br>
                        <em>Fresh Everyday.</em>
                    </h1>

                    <p class="hero-description">
                        Temukan bahan makanan segar pilihan untuk menemani
                        setiap momen di rumah. Pilihan lebih sehat dimulai
                        dari bahan terbaik.
                    </p>

                    <div class="hero-buttons">
                        <a href="#products" class="primary-btn">
                            Explore Products
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="#about" class="text-btn">
                            Discover FreshMart
                            <i class="bi bi-play-circle"></i>
                        </a>
                    </div>

                    <div class="hero-note">
                        <div class="avatar-stack">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100" alt="Pelanggan">
                            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100" alt="Pelanggan">
                            <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=100" alt="Pelanggan">
                        </div>

                        <p>
                            <strong>Fresh choices, happy living.</strong><br>
                            Belanja kebutuhan harian dengan lebih mudah.
                        </p>
                    </div>

                </div>

                <div class="hero-visual">
                    <img
                        class="hero-photo"
                        src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=1100"
                        alt="Aneka sayuran dan bahan makanan segar">

                    <div class="hero-sticker">
                        <i class="bi bi-leaf"></i>
                        <strong>Eat Fresh</strong>
                        <span>LIVE BETTER</span>
                    </div>

                    <div class="hero-floating">
                        <strong><i class="bi bi-check-circle-fill" style="color:#34794D"></i> Fresh Selection</strong>
                        <span>Quality you can trust</span>
                    </div>
                </div>

            </div>
        </section>

        <!-- TRUST STRIP -->
        <div class="trust-strip">
            <div class="container trust-inner">

                <div class="trust-item">
                    <i class="bi bi-flower2"></i>
                    <div>
                        <strong>Fresh Products</strong>
                        <span>Freshness in every choice</span>
                    </div>
                </div>

                <div class="trust-item">
                    <i class="bi bi-shield-check"></i>
                    <div>
                        <strong>Quality Guaranteed</strong>
                        <span>Carefully selected products</span>
                    </div>
                </div>

                <div class="trust-item">
                    <i class="bi bi-basket2"></i>
                    <div>
                        <strong>Easy Shopping</strong>
                        <span>Simple and convenient</span>
                    </div>
                </div>

                <div class="trust-item">
                    <i class="bi bi-shop"></i>
                    <div>
                        <strong>Self Pickup</strong>
                        <span>Pick up at our store</span>
                    </div>
                </div>

            </div>
        </div>

        <!-- CATEGORIES -->
        <section class="categories" id="categories">
            <div class="container">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">Explore our selection</span>
                        <h2>Shop by Category</h2>
                        <p>Temukan berbagai kebutuhan segar untuk keseharianmu.</p>
                    </div>

                    <a href="{{ route('pelanggan.belanja') }}" class="view-all">
                        View All <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>

                <div class="category-grid">

                    @forelse ($kategori as $item)

                        <a href="{{ route('pelanggan.belanja', ['kategori' => $item->id_kategori]) }}" class="category-card">

                            <div class="category-image">
                                <img
                                    src="{{ $item->gambar
                                        ? asset('storage/' . $item->gambar)
                                        : 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=500' }}"
                                    alt="{{ $item->nama_kategori }}"
                                    loading="lazy">
                            </div>

                            <h3>{{ $item->nama_kategori }}</h3>

                            <p>
                                {{ $item->deskripsi ?: 'Pilihan kebutuhan segar' }}
                            </p>

                        </a>

                    @empty
                        <p>Belum ada kategori yang tersedia.</p>
                    @endforelse

                </div>
            </div>
        </section>

        <!-- PRODUCTS -->
        <section class="products-section" id="products">
            <div class="container">

                <div class="section-heading">
                    <div>
                        <span class="eyebrow">Picked for your kitchen</span>
                        <h2>Fresh Picks of The Day</h2>
                        <p>Beberapa pilihan produk yang bisa kamu temukan di FreshMart.</p>
                    </div>

                    <a href="{{ route('pelanggan.belanja') }}" class="view-all">
                        Shop All <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>

                <div class="product-grid">

                    @forelse ($produk as $item)
                        <article class="product-card">

                            <div class="product-image">

                                <span class="product-tag">FRESH</span>

                                @if ($item->gambar)
                                    <img
                                        src="{{ asset('storage/' . $item->gambar) }}"
                                        alt="{{ $item->nama_produk }}"
                                        loading="lazy">
                                @else
                                    <img
                                        src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=600"
                                        alt="{{ $item->nama_produk }}"
                                        loading="lazy">
                                @endif

                            </div>

                            <div class="product-info">

                                <span class="product-category">
                                    {{ $item->kategori->nama_kategori ?? 'Fresh Products' }}
                                </span>

                                <h3>{{ $item->nama_produk }}</h3>

                                <div class="product-bottom">

                                    <div class="product-price">
                                        Rp{{ number_format((float) $item->harga, 0, ',', '.') }}
                                        <span>/ {{ $item->satuan }}</span>
                                    </div>

                                    <a
                                        href="{{ route('pelanggan.belanja') }}"
                                        class="add-btn"
                                        aria-label="Lihat produk">
                                        <i class="bi bi-plus"></i>
                                    </a>

                                </div>

                            </div>

                        </article>

                    @empty
                        <p>Belum ada produk yang tersedia.</p>
                    @endforelse

                </div>
            </div>
        </section>

        <!-- SMART RECOMMENDATION -->
        <section class="smart-section" id="about">
            <div class="container">

                <div class="smart-box">

                    <div class="smart-content">
                        <span class="eyebrow">A smarter way to shop</span>

                        <h2>Your Shopping, Made Smarter.</h2>

                        <p>
                            FreshMart membantu menemukan produk yang sesuai
                            dengan kebiasaan belanjamu. Dapatkan rekomendasi
                            produk berdasarkan riwayat pembelian dan pilihan
                            pelanggan lainnya.
                        </p>

                        <a href="{{ route('register') }}" class="smart-btn">
                            Discover Your Picks
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div class="smart-image">
                        <img
                            src="https://images.unsplash.com/photo-1543168256-418811576931?w=900"
                            alt="Pilihan bahan makanan segar">
                    </div>

                </div>

            </div>
        </section>

        <!-- SELF PICKUP -->
        <section class="pickup-section">
            <div class="container pickup-layout">

                <div class="pickup-image">
                    <img
                        src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=900"
                        alt="Belanja bahan makanan di toko">

                    <div class="pickup-caption">
                        <strong>Shop Online, Pick Up Easily</strong>
                        <span>Belanja praktis tanpa antre lama.</span>
                    </div>
                </div>

                <div class="pickup-content">

                    <span class="eyebrow">Simple shopping experience</span>

                    <h2>Your Groceries, Ready When You Are.</h2>

                    <p>
                        Pesan kebutuhan harian dari rumah dan ambil langsung
                        di toko FreshMart. Praktis, mudah, dan tidak perlu
                        menunggu pengantaran.
                    </p>

                    <div class="pickup-step">
                        <div class="step-number">01</div>
                        <div>
                            <h3>Choose Your Products</h3>
                            <p>Pilih produk segar yang kamu butuhkan melalui website.</p>
                        </div>
                    </div>

                    <div class="pickup-step">
                        <div class="step-number">02</div>
                        <div>
                            <h3>Complete Your Order</h3>
                            <p>Selesaikan pesanan dan pilih metode pembayaran yang tersedia.</p>
                        </div>
                    </div>

                    <div class="pickup-step">
                        <div class="step-number">03</div>
                        <div>
                            <h3>Pick Up at Our Store</h3>
                            <p>Datang ke toko dan tunjukkan kode pengambilan pesananmu.</p>
                        </div>
                    </div>

                    <a href="{{ route('pelanggan.belanja') }}" class="primary-btn">
                        Start Shopping
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>
        </section>

        <!-- NEWSLETTER -->
        <section class="newsletter">
            <div class="container">
                <span class="eyebrow">A fresher lifestyle starts here</span>
                <h2>Make Every Day a Fresh Day.</h2>
                <p>Mulai perjalanan belanja yang lebih praktis bersama FreshMart.</p>

                <form class="newsletter-form" action="{{ route('register') }}" method="GET">
                    <input type="email" placeholder="Your email address" aria-label="Email address">
                    <button type="submit">Join FreshMart</button>
                </form>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">

            <div class="footer-grid">

                <div class="footer-brand">
                    <a href="{{ route('home') }}" class="brand">
                        <div class="brand-icon">
                            <i class="bi bi-flower1"></i>
                        </div>
                        <div class="brand-name">Fresh<span>Mart.</span></div>
                    </a>

                    <p>
                        FreshMart adalah platform smart grocery shop
                        yang membantu memenuhi kebutuhan harian dengan
                        pengalaman belanja yang lebih mudah dan praktis.
                    </p>
                </div>

                <div class="footer-column">
                    <h3>Explore</h3>
                    <a href="#home">Home</a>
                    <a href="#categories">Categories</a>
                    <a href="#products">Our Products</a>
                    <a href="#about">About Us</a>
                </div>

                <div class="footer-column">
                    <h3>Customer</h3>
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Register</a>
                    <a href="#about">Smart Recommendation</a>
                    <a href="#about">Self Pickup</a>
                </div>

                <div class="footer-column">
                    <h3>Contact</h3>
                    <a href="#"><i class="bi bi-envelope"></i> info@freshmart.com</a>
                    <a href="#"><i class="bi bi-geo-alt"></i> FreshMart Store</a>
                    <a href="#"><i class="bi bi-clock"></i> Store Operating Hours</a>
                </div>

            </div>

            <div class="footer-bottom">
                <p>© {{ date('Y') }} FreshMart. All rights reserved.</p>

                <div class="social-links">
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>

        </div>
    </footer>

    <script>
        const menuButton = document.getElementById('menuButton');
        const navLinks = document.getElementById('navLinks');

        const setActiveNavLink = function () {
            const hash = window.location.hash || '#home';

            document.querySelectorAll('.nav-links a').forEach(function (item) {
                item.classList.toggle(
                    'active',
                    item.getAttribute('href') === hash
                );
            });
        };

        setActiveNavLink();
        window.addEventListener('hashchange', setActiveNavLink);

        menuButton.addEventListener('click', function () {
            navLinks.classList.toggle('active');

            menuButton.setAttribute(
                'aria-expanded',
                String(navLinks.classList.contains('active'))
            );

            menuButton.setAttribute(
                'aria-label',
                navLinks.classList.contains('active') ? 'Tutup menu' : 'Buka menu'
            );

            const icon = menuButton.querySelector('i');

            if (navLinks.classList.contains('active')) {
                icon.classList.replace('bi-list', 'bi-x-lg');
            } else {
                icon.classList.replace('bi-x-lg', 'bi-list');
            }
        });

        document.querySelectorAll('.nav-links a').forEach(function (link) {
            link.addEventListener('click', function () {
                navLinks.classList.remove('active');

                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.setAttribute('aria-label', 'Buka menu');

                document.querySelectorAll('.nav-links a').forEach(function (item) {
                    item.classList.remove('active');
                });

                link.classList.add('active');

                const icon = menuButton.querySelector('i');
                icon.classList.replace('bi-x-lg', 'bi-list');
            });
        });
    </script>

</body>
</html>
