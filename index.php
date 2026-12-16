<?php
session_start();

require_once('shop/inc/Database.php');
require_once('shop/inc/dynamic_elements.php');
include('connection2.php');

// create instance of Database class
$database = new Database();

if (isset($_POST['add'])) {
    if (isset($_SESSION['cart'])) {
        if (in_array($_POST['product_id'], array_keys($_SESSION['cart']))) {
            $_SESSION['cart'][$_POST['product_id']] += 1;
            header("location: ./");
            exit;
        } else {
            $_SESSION['cart'][$_POST['product_id']] = 1;
            header("location: ./");
            exit;
        }
    } else {
        $_SESSION['cart'][$_POST['product_id']] = 1;
        header("location: ./");
        exit;
    }
}

// --- PRE-LOAD ALL DATA ---

$pdo = connect();

// 1. Fetch Editions
try {
    $stmt = $pdo->query("SELECT id, front_page_image, edition_name, price FROM editions ORDER BY id DESC");
    $editions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching editions: " . $e->getMessage());
}

// 2. Fetch Latest 3 Blogs/Events
try {
    $stmt = $pdo->query("SELECT * FROM blog ORDER BY id DESC LIMIT 3");
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching blogs: " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Turning Point Magazine - Africa's News & Culture</title>

    <meta charset="UTF-8">

    <meta name="description"
        content="Turning Point Magazine is a digital platform dedicated to amplifying grassroots voices and celebrating stories of positive change across Africa." />

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">

    <link rel="canonical" href="https://www.turningpointmagazine.africa/">


    <link rel="apple-touch-icon" sizes="180x180"
        href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32"
        href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16"
        href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>assets/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>assets/favicon/site.webmanifest">


    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Playfair+Display:ital,wght@0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">


    <link rel="stylesheet" href="includes/new-navbar.css?v=<?= @filemtime(__DIR__ . '/includes/new-navbar.css') ?: '3' ?>">

    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="sale-spotlight.css?v=<?= @filemtime(__DIR__ . '/sale-spotlight.css') ?: '3' ?>">


    <link rel="stylesheet" href="dflip/css/dflip.min.css" type="text/css">

    <link rel="stylesheet" href="dflip/css/themify-icons.min.css" type="text/css">

    <style>
        /* ---
  START: Master Style Block for index.php
  --- */

        /* --- 1. THEME FONTS & VARS (Soft Studio + African Editorial Palette) --- */
        :root {
            --tp-terracotta: #C84B31;
            --tp-terracotta-dark: #A93B24;
            --tp-deep-blue: #1B3B6F;
            --tp-deep-blue-dark: #12284C;
            --tp-african-green: #1F7A52;
            --tp-african-green-dark: #165D3E;
            --tp-golden-yellow: #E5A93B;
            --tp-warm-cream: #FAF6EF;
            --tp-ink: #18263B;
            --tp-muted: #52637A;

            /* Legacy compatibility mappings */
            --brand-red: #C84B31;
            --brand-teal: #1F7A52;
            --brand-pink: #C84B31;
            --brand-gold: #E5A93B;
            --text-dark: #18263B;
            --text-light-gray: #52637A;
            --bg-off-white: #FAF6EF;
            --border-light: rgba(27, 59, 111, 0.1);
        }

        @font-face {
            font-family: florania;
            src: url("<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>assets/fonts/florania.otf") format("opentype");
        }

        body {
            padding-top: 0 !important;
            font-family: 'Poppins', sans-serif;
            background-color: var(--tp-warm-cream);
            color: var(--tp-ink);
        }

        main.et-main {
            background-color: var(--tp-warm-cream);
            box-shadow: none;
            padding: 0;
        }

        /* --- 2. ANIMATIONS & LIGHTWEIGHT MOBILE HELPERS --- */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            opacity: 0;
            animation: fadeInUp 0.55s ease-out forwards;
        }

        /* Skip off-screen rendering cost on mobile until scrolled */
        .page-section:not(#hero),
        .page-section-full,
        .iwd-mega-section,
        footer.footer {
            content-visibility: auto;
            contain-intrinsic-size: 1px 620px;
        }

        /* Global Card Hover (GPU transform only) */
        .tp-book-card,
        .counter-card,
        .i-blog-card,
        .partner-logo-card {
            transition: transform 0.24s ease, border-color 0.24s ease;
        }

        .tp-book-card:hover,
        .counter-card:hover,
        .i-blog-card:hover,
        .partner-logo-card:hover {
            transform: translateY(-4px);
            border-color: rgba(31, 122, 82, 0.35);
        }

        /* Global Pill Button */
        .btn {
            background: var(--tp-terracotta);
            color: var(--tp-warm-cream);
            border: 1px solid transparent;
            padding: 12px 26px;
            border-radius: 999px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 10px 24px rgba(200, 75, 49, 0.22);
            transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        .btn:hover {
            background: var(--tp-african-green);
            color: #ffffff;
            transform: translateY(-2px);
        }

        .btn-text {
            font-family: 'Poppins', sans-serif;
        }

        .btn-shine {
            display: none;
        }

        /* Page Section Wrapper */
        .page-section {
            padding: 68px 24px;
            max-width: 1220px;
            margin: 0 auto;
        }

        .page-section.bg-light {
            background:
                radial-gradient(circle at 90% 12%, rgba(229, 169, 59, 0.12) 0%, rgba(229, 169, 59, 0) 42%),
                radial-gradient(circle at 8% 85%, rgba(31, 122, 82, 0.08) 0%, rgba(31, 122, 82, 0) 44%),
                #F4EFE5;
            max-width: calc(100% - 16px);
            margin: 14px auto;
            border-radius: 26px;
            border: 1px solid rgba(27, 59, 111, 0.07);
            padding: 68px 28px;
        }

        .page-section.bg-light>div {
            max-width: 1180px;
            margin: 0 auto;
        }

        /* Rounded studio containers for full-width CTAs */
        .page-section-full {
            width: calc(100% - 16px);
            max-width: 1400px;
            padding: 0;
            margin: 34px auto;
        }

        /* Standardized Section Title */
        .section-title {
            text-align: center;
            font-family: 'florania', sans-serif;
            font-size: clamp(2.1rem, 4vw, 2.9rem);
            color: var(--tp-deep-blue);
            margin: 0 0 46px;
            position: relative;
            display: block;
            letter-spacing: -0.01em;
        }

        .section-title::after {
            content: "";
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 130px;
            bottom: -14px;
            height: 14px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 20'%3E%3Cpath d='M5 15 Q 25 5 50 15 T 95 5' stroke='%23E5A93B' stroke-width='5' fill='none'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-size: 100% 100%;
        }

        /* --- 3. HERO SECTION (MODERN STUDIO STAGE) --- */
        /* Float LHS logo & RHS trigger directly inside the top of the homepage hero
           (html body specificity beats new-navbar.css loaded later in <body>) */
        html body .tp-top-logo-header {
            position: absolute;
            top: 18px;
            left: 14px;
            width: auto;
            min-height: 0;
            padding: 18px 28px;
            z-index: 1005;
        }

        html body .tp-floating-menu-btn {
            top: 32px;
            right: 32px;
        }

        .tp-hero {
            position: relative;
            margin: 4px 6px 12px;
            height: calc(100vh - 10px);
            height: calc(100svh - 10px);
            min-height: 580px;
            border-radius: 22px;
            overflow: hidden;
            background:
                radial-gradient(circle at 86% 22%, rgba(200, 75, 49, 0.16) 0%, rgba(200, 75, 49, 0) 44%),
                radial-gradient(circle at 14% 24%, rgba(27, 59, 111, 0.14) 0%, rgba(27, 59, 111, 0) 48%),
                radial-gradient(circle at 52% 88%, rgba(229, 169, 59, 0.13) 0%, rgba(229, 169, 59, 0) 44%),
                linear-gradient(180deg, #E2E6ED 0%, #EFECE6 48%, #FAF6EF 100%);
            border: 1px solid rgba(15, 23, 42, 0.07);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            padding: 108px 36px 24px;
            box-sizing: border-box;
        }

        /* Giant Layered Editorial Typography Centered Behind mock1.png */
        .tp-hero-watermark {
            position: absolute;
            top: 25%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            text-align: center;
            pointer-events: none;
            user-select: none;
            z-index: 1;
            padding: 0 20px;
            box-sizing: border-box;
        }

        .tp-hero-bg-lockup {
            position: relative;
            display: inline-block;
        }

        .tp-hero-bg-word {
            display: inline-block;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: clamp(4.2rem, 11.4vw, 10.6rem);
            line-height: 0.92;
            letter-spacing: -0.04em;
            background: linear-gradient(180deg, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0.86) 65%, rgba(255, 255, 255, 0.28) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            filter: drop-shadow(0 10px 26px rgba(15, 23, 42, 0.08));
            white-space: nowrap;
        }

        .tp-hero-bg-next {
            position: absolute;
            left: calc(100% + 14px);
            bottom: 12%;
            font-family: 'Poppins', sans-serif;
            font-size: clamp(0.95rem, 1.9vw, 1.75rem);
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: lowercase;
            color: rgba(185, 28, 28, 0.72);
            white-space: nowrap;
        }

        @media (max-width: 1380px) {
            .tp-hero-bg-next {
                left: auto;
                right: 4px;
                bottom: auto;
                top: calc(100% + 4px);
            }
        }

        /* Centerpiece Magazine Trio Stage (Large Size) */
        .tp-hero-stage {
            position: relative;
            z-index: 2;
            flex: 1 1 auto;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            margin: auto auto -22px;
            padding-top: clamp(72px, 11vh, 118px);
            width: 100%;
            max-width: 800px;
            pointer-events: none;
        }

        .tp-hero-stage img {
            width: 100%;
            max-height: 510px;
            object-fit: contain;
            display: block;
            filter: drop-shadow(0 26px 40px rgba(15, 23, 42, 0.16));
            animation: tpHeroFloat 6s ease-in-out infinite;
        }

        @keyframes tpHeroFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-7px);
            }
        }

        /* Bottom Foreground Dock: Minimalist Left Lockup | Center Cue | Single Glass Card */
        .tp-hero-bottom {
            position: absolute;
            left: 34px;
            right: 34px;
            bottom: 24px;
            z-index: 4;
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
            align-items: end;
            gap: 20px;
            pointer-events: none;
        }

        .tp-hero-bottom > * {
            pointer-events: auto;
        }

        .tp-hero-copy {
            justify-self: start;
            background: transparent;
            border: none;
            box-shadow: none;
            padding: 0;
            max-width: 420px;
        }

        .tp-hero-kicker {
            display: inline-block;
            font-family: 'florania', sans-serif;
            font-size: 1.25rem;
            color: var(--tp-terracotta);
            margin-bottom: 2px;
        }

        .tp-hero-title {
            margin: 0 0 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(1.35rem, 2.2vw, 1.95rem);
            font-weight: 800;
            line-height: 1.1;
            color: var(--tp-deep-blue);
            letter-spacing: -0.025em;
        }

        .tp-hero-title em {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 600;
            color: var(--tp-terracotta);
        }

        .tp-hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .tp-hero-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 6px 7px 6px 18px;
            border-radius: 999px;
            background: var(--tp-deep-blue);
            color: var(--tp-warm-cream);
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 600;
            box-shadow: 0 10px 24px rgba(27, 59, 111, 0.22);
            transition: transform 0.2s ease, background-color 0.2s ease;
        }

        .tp-hero-btn-primary:hover {
            background: var(--tp-terracotta);
            color: #ffffff;
            transform: translateY(-2px);
        }

        .tp-hero-btn-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--tp-terracotta);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-size: 0.76rem;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .tp-hero-btn-primary:hover .tp-hero-btn-circle {
            background: var(--tp-warm-cream);
            color: var(--tp-terracotta);
        }

        .tp-hero-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 42px;
            padding: 0 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: var(--tp-deep-blue);
            border: 1px solid rgba(27, 59, 111, 0.14);
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(27, 59, 111, 0.08);
            transition: border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }

        .tp-hero-btn-secondary:hover {
            border-color: var(--tp-african-green);
            color: var(--tp-african-green);
            transform: translateY(-2px);
        }

        /* Bottom Center Scroll Cue */
        .tp-hero-scroll {
            justify-self: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid rgba(27, 59, 111, 0.12);
            color: var(--tp-deep-blue);
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(27, 59, 111, 0.1);
            transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        .tp-hero-scroll i {
            animation: icon-move 2s infinite;
        }

        .tp-hero-scroll:hover {
            background: var(--tp-terracotta);
            color: #ffffff;
            transform: translateY(2px);
        }

        /* Bottom Right Single Frosted Card */
        .tp-hero-cards {
            justify-self: end;
            display: flex;
            align-items: flex-end;
        }

        .tp-hero-glass-card {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 20px;
            padding: 14px 18px;
            min-width: 190px;
            max-width: 220px;
            text-decoration: none;
            color: var(--tp-deep-blue);
            box-shadow: 0 12px 30px rgba(27, 59, 111, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .tp-hero-glass-card:hover {
            transform: translateY(-3px);
            border-color: rgba(31, 122, 82, 0.35);
            box-shadow: 0 18px 36px rgba(27, 59, 111, 0.12);
        }

        .tp-glass-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .tp-glass-metric {
            font-size: 1.55rem;
            font-weight: 800;
            line-height: 1;
            color: var(--tp-deep-blue);
        }

        .tp-glass-arrow {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--tp-warm-cream);
            color: var(--tp-terracotta);
            display: grid;
            place-items: center;
            font-size: 0.72rem;
            flex-shrink: 0;
        }

        .tp-glass-label {
            font-size: 0.78rem;
            font-weight: 600;
            line-height: 1.35;
            color: var(--tp-muted);
        }

        @media (max-width: 992px) {
            html body .tp-top-logo-header {
                top: 14px;
                left: 10px;
                padding: 14px 18px;
            }

            html body .tp-floating-menu-btn {
                top: 24px;
                right: 20px;
            }

            .tp-hero {
                margin: 6px 6px 14px;
                padding: 100px 18px 22px;
                height: auto;
                min-height: calc(100svh - 12px);
                justify-content: space-between;
                border-radius: 18px;
                gap: 16px;
            }

            .tp-hero-watermark {
                top: 21%;
            }

            .tp-hero-bg-lockup {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 4px;
            }

            .tp-hero-bg-next {
                position: static;
            }

            .tp-hero-stage {
                margin: 44px auto 4px;
                padding-top: 40px;
            }

            .tp-hero-stage img {
                max-height: 410px;
            }

            .tp-hero-bottom {
                position: relative;
                left: auto;
                right: auto;
                bottom: auto;
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .tp-hero-copy {
                justify-self: stretch;
                max-width: 100%;
            }

            .tp-hero-scroll {
                display: none;
            }

            .tp-hero-cards {
                justify-self: stretch;
            }

            .tp-hero-glass-card {
                max-width: none;
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .tp-hero-copy {
                padding: 16px 18px;
            }

            .tp-hero-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .tp-hero-btn-primary,
            .tp-hero-btn-secondary {
                justify-content: center;
            }

            .tp-hero-cards {
                flex-direction: column;
            }
        }

        /* New 'icon-move' for the arrow inside */
        @keyframes icon-move {

            0%,
            20%,
            80%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(5px);
            }
        }

        /* === END: HERO SECTION === */

        /* Mobile-first performance: skip heavy blur & animation on smaller viewports */
        @media (max-width: 992px) {
            .tp-hero-copy,
            .tp-hero-glass-card {
                backdrop-filter: none;
                -webkit-backdrop-filter: none;
                background: rgba(250, 246, 239, 0.94);
            }

            .tp-hero-glass-card.is-accent {
                background: linear-gradient(135deg, var(--tp-deep-blue) 0%, var(--tp-terracotta) 100%);
            }

            .tp-hero-stage img {
                animation: none;
                filter: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .fade-in-up,
            .tp-hero-stage img,
            .tp-hero-scroll i {
                animation: none !important;
                opacity: 1 !important;
            }
        }

        /* --- 4. SECTION ARCHITECTURE (BENTO, CRADLES, WATERMARKS & PILLS) --- */
        [data-reveal] {
            opacity: 0;
            transform: translate3d(0, 18px, 0);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        [data-reveal].is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        .tp-eyebrow-pill {
            display: inline-block;
            padding: 0;
            margin: 0;
            background: transparent;
            border: none;
            color: var(--tp-terracotta);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .tp-split-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 36px;
            flex-wrap: wrap;
        }

        .tp-split-header-left {
            max-width: 620px;
        }

        .tp-display-h2 {
            margin: 8px 0 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(1.9rem, 3.6vw, 2.9rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.03em;
            color: var(--tp-deep-blue);
        }

        .tp-display-h2 em {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 600;
            color: var(--tp-terracotta);
        }

        .tp-split-header-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
            max-width: 360px;
            text-align: right;
        }

        .tp-split-lead {
            margin: 0;
            font-size: 0.92rem;
            line-height: 1.6;
            color: var(--tp-muted);
        }

        /* --- LATEST PUBLICATION (Centered Flipbook Stage) --- */
        #latest {
            position: relative;
            max-width: calc(100% - 16px);
            margin: 16px auto 26px;
            padding: 52px 28px 54px;
            border-radius: 30px;
            background:
                radial-gradient(circle at 86% 14%, rgba(229, 169, 59, 0.16) 0%, rgba(229, 169, 59, 0) 42%),
                radial-gradient(circle at 12% 84%, rgba(31, 122, 82, 0.1) 0%, rgba(31, 122, 82, 0) 44%),
                #FFFFFF;
            border: 1px solid rgba(27, 59, 111, 0.08);
            box-shadow: 0 24px 56px rgba(27, 59, 111, 0.07);
            overflow: hidden;
            box-sizing: border-box;
            text-align: center;
        }

        .tp-latest-watermark {
            position: absolute;
            left: 50%;
            top: 48px;
            transform: translateX(-50%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(4.5rem, 12vw, 10.5rem);
            line-height: 0.85;
            letter-spacing: -0.05em;
            color: rgba(27, 59, 111, 0.04);
            pointer-events: none;
            user-select: none;
            white-space: nowrap;
        }

        .tp-latest-header {
            position: relative;
            z-index: 2;
            max-width: 780px;
            margin: 0 auto 24px;
        }

        .tp-latest-inline-title {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(1.5rem, 2.8vw, 2.25rem);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: var(--tp-deep-blue);
        }

        .tp-latest-inline-title em {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 600;
            color: var(--tp-terracotta);
        }

        .tp-latest-flip-hint {
            margin: 6px 0 0;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--tp-muted);
        }

        .tp-latest-stage {
            position: relative;
            z-index: 2;
            max-width: 980px;
            margin: 0 auto;
            background: linear-gradient(145deg, #F3EDE1 0%, #FAF6EF 100%);
            border-radius: 24px;
            padding: 16px;
            border: 1px solid rgba(27, 59, 111, 0.1);
            box-shadow: 0 22px 48px rgba(27, 59, 111, 0.12);
        }

        #latest ._df_book {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            border: none;
            box-shadow: none;
            border-radius: 18px;
            overflow: hidden;
            background: transparent;
        }

        /* --- 5. MAGAZINE LIBRARY (Travel / Aeline Showcase Cards + Curved Arrow Notch) --- */
        #tp-collection {
            position: relative;
            overflow: hidden;
        }

        .tp-collection-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 22px;
        }

        .tp-book-card {
            position: relative;
            background: #FFFFFF;
            border-radius: 24px;
            border: 1px solid rgba(27, 59, 111, 0.08);
            box-shadow: 0 14px 34px rgba(27, 59, 111, 0.06);
            display: flex;
            flex-direction: column;
            padding: 12px;
            transition: transform 0.24s ease, border-color 0.24s ease;
        }

        .tp-book-card:hover {
            transform: translateY(-5px);
            border-color: rgba(31, 122, 82, 0.35);
        }

        .tp-book-link {
            text-decoration: none;
            color: var(--tp-ink);
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .tp-book-cover {
            position: relative;
            width: 100%;
            height: 330px;
            padding: 18px;
            border-radius: 18px;
            background:
                radial-gradient(circle at 82% 20%, rgba(200, 75, 49, 0.1) 0%, rgba(200, 75, 49, 0) 50%),
                linear-gradient(180deg, #FBF8F3 0%, #EFEAE0 100%);
            box-sizing: border-box;
            overflow: hidden;
        }

        .tp-book-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.35s ease;
        }

        .tp-book-card:hover .tp-book-image {
            transform: scale(1.04);
        }

        /* Curved Corner Arrow Notch (Travel-inspired) */
        .tp-card-corner-arrow {
            position: absolute;
            right: 10px;
            bottom: 10px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #FFFFFF;
            color: var(--tp-deep-blue);
            display: grid;
            place-items: center;
            font-size: 0.78rem;
            box-shadow: 0 6px 16px rgba(27, 59, 111, 0.14);
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }

        .tp-book-card:hover .tp-card-corner-arrow {
            background: var(--tp-terracotta);
            color: #FFFFFF;
            transform: scale(1.08);
        }

        .tp-book-info {
            padding: 14px 8px 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            text-align: left;
            flex-grow: 1;
        }

        .tp-edition-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            color: var(--tp-deep-blue);
            margin: 0;
        }

        .tp-edition-pill {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--tp-african-green);
            background: rgba(31, 122, 82, 0.1);
            padding: 4px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .tp-book-actions {
            padding: 4px 6px 6px;
        }

        .tp-cart-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            background: var(--tp-warm-cream);
            color: var(--tp-deep-blue);
            border: 1px solid rgba(27, 59, 111, 0.14);
            padding: 10px 16px;
            border-radius: 999px;
            text-align: center;
            font-weight: 700;
            font-size: 0.84rem;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }

        .tp-cart-button:hover {
            background: var(--tp-african-green);
            border-color: var(--tp-african-green);
            color: #ffffff;
        }

        /* --- 5.5 WHO WE ARE (Skybloom Overlapping Double-Frame + Grapy 4-Pillar Strip) --- */
        .tp-about-bento {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.08fr);
            gap: 44px;
            align-items: center;
            margin-bottom: 34px;
        }

        .tp-photo-stack {
            position: relative;
            padding-bottom: 38px;
            padding-right: 28px;
        }

        .tp-photo-main {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: 26px;
            display: block;
            box-shadow: 0 22px 48px rgba(27, 59, 111, 0.14);
            border: 4px solid #FFFFFF;
        }

        .tp-photo-inset {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 48%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: 20px;
            border: 5px solid var(--tp-warm-cream);
            box-shadow: 0 18px 40px rgba(27, 59, 111, 0.18);
        }

        .tp-photo-badge {
            position: absolute;
            left: 16px;
            top: 16px;
            background: rgba(250, 246, 239, 0.94);
            color: var(--tp-deep-blue);
            box-shadow: 0 10px 22px rgba(27, 59, 111, 0.14);
        }

        .about-intro-text h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(1.9rem, 3.2vw, 2.75rem);
            font-weight: 800;
            color: var(--tp-deep-blue);
            margin: 12px 0 14px;
            line-height: 1.12;
            letter-spacing: -0.025em;
        }

        .about-intro-text h3 em {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 600;
            color: var(--tp-terracotta);
        }

        .about-intro-text p {
            color: var(--tp-muted);
            font-size: 0.98rem;
            line-height: 1.72;
            margin: 0 0 22px;
        }

        .tp-about-quote {
            margin: 0 0 24px;
            padding: 0;
            border-left: none;
            background: transparent;
            border-radius: 0;
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 1.08rem;
            line-height: 1.65;
            color: var(--tp-deep-blue);
        }

        .tp-about-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .tp-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 999px;
            background: #FFFFFF;
            border: 1px solid rgba(27, 59, 111, 0.16);
            color: var(--tp-deep-blue);
            font-weight: 600;
            font-size: 0.92rem;
            text-decoration: none;
            transition: border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }

        .tp-btn-outline:hover {
            border-color: var(--tp-african-green);
            color: var(--tp-african-green);
            transform: translateY(-2px);
        }

        /* 4-Pillar Hairline Strip (No outer card, no icons) */
        .tp-pillars-strip {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            background: transparent;
            border: none;
            border-top: 1px solid rgba(27, 59, 111, 0.12);
            border-radius: 0;
            box-shadow: none;
            padding-top: 22px;
        }

        .tp-pillar-item {
            padding: 4px 22px;
            border-right: 1px solid rgba(27, 59, 111, 0.12);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .tp-pillar-item:first-child {
            padding-left: 0;
        }

        .tp-pillar-item:last-child {
            border-right: none;
            padding-right: 0;
        }

        .tp-pillar-item h4 {
            margin: 0;
            font-size: 0.96rem;
            font-weight: 700;
            color: var(--tp-deep-blue);
        }

        .tp-pillar-item p {
            margin: 0;
            font-size: 0.8rem;
            line-height: 1.5;
            color: var(--tp-muted);
        }

        /* --- 7. SUBSCRIBE BENTO (Aeline Split + Highlighted Card + Avatars) --- */
        .tp-subscribe-bento {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
            gap: 36px;
            align-items: center;
        }

        .tp-subscribe-pitch h2 {
            margin: 12px 0 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(1.9rem, 3.3vw, 2.75rem);
            font-weight: 800;
            line-height: 1.12;
            color: var(--tp-deep-blue);
        }

        .tp-subscribe-pitch h2 em {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-weight: 600;
            color: var(--tp-african-green);
        }

        .tp-subscribe-pitch > p {
            font-size: 0.98rem;
            line-height: 1.65;
            color: var(--tp-muted);
            margin: 0 0 22px;
        }

        .tp-avatar-cluster {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            background: rgba(255, 255, 255, 0.86);
            padding: 10px 16px;
            border-radius: 999px;
            border: 1px solid rgba(27, 59, 111, 0.08);
        }

        .tp-avatar-stack {
            display: flex;
            align-items: center;
        }

        .tp-avatar-stack img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #FFFFFF;
            margin-left: -10px;
        }

        .tp-avatar-stack img:first-child {
            margin-left: 0;
        }

        .tp-avatar-text {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--tp-deep-blue);
        }

        .tp-subscribe-card {
            background:
                radial-gradient(circle at 90% 12%, rgba(200, 75, 49, 0.12) 0%, rgba(200, 75, 49, 0) 45%),
                linear-gradient(155deg, #FFF7E0 0%, #F7E1A4 100%);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 26px;
            padding: 28px;
            box-shadow: 0 20px 48px rgba(27, 59, 111, 0.1);
        }

        .tp-subscribe-card .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .form-container form {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .form-container .input,
        .form-container select {
            width: 100%;
            padding: 13px 16px;
            border: 1px solid rgba(27, 59, 111, 0.12);
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.92);
            color: var(--tp-ink);
            font-family: 'Poppins', sans-serif;
            font-size: 0.92rem;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        .form-container .input:focus,
        .form-container select:focus {
            background: #FFFFFF;
            border-color: var(--tp-african-green);
        }

        #subscribeForm select.input {
            background: rgba(255, 255, 255, 0.92) !important;
            color: var(--tp-deep-blue) !important;
            font-weight: 600;
        }

        #subscribeForm .btn {
            background: var(--tp-deep-blue);
            color: var(--tp-warm-cream);
            box-shadow: 0 10px 24px rgba(27, 59, 111, 0.22);
        }

        #subscribeForm .btn:hover {
            background: var(--tp-african-green);
        }

        p.sub-text {
            font-size: 0.78rem;
            color: var(--tp-deep-blue);
            opacity: 0.8;
            margin: 12px 0 0;
            line-height: 1.5;
        }

        p.sub-text a {
            color: var(--tp-terracotta);
            font-weight: 700;
        }

        /* --- 8. DUAL ARCHITECTURAL CTA BANDS --- */
        .tp-dual-cta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .cta-section {
            position: relative;
            padding: 64px 34px;
            min-height: 360px;
            border-radius: 28px;
            color: var(--tp-warm-cream);
            text-align: left;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            box-shadow: 0 22px 50px rgba(27, 59, 111, 0.16);
        }

        .cta-section .cta-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(160deg, rgba(27, 59, 111, 0.72) 0%, rgba(18, 40, 76, 0.92) 100%);
            z-index: 1;
        }

        .cta-section.is-terracotta .cta-overlay {
            background: linear-gradient(160deg, rgba(200, 75, 49, 0.76) 0%, rgba(27, 59, 111, 0.92) 100%);
        }

        .cta-section .cta-bg-image {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            z-index: 0;
            transition: transform 0.55s ease;
        }

        .cta-section:hover .cta-bg-image {
            transform: scale(1.05);
        }

        .cta-section .cta-tag-top {
            position: absolute;
            top: 24px;
            left: 28px;
            z-index: 2;
            background: rgba(250, 246, 239, 0.92);
            color: var(--tp-deep-blue);
        }

        .cta-section .cta-content {
            position: relative;
            z-index: 2;
            max-width: 520px;
            margin: 0;
        }

        .cta-section h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            color: var(--tp-warm-cream);
            margin: 0 0 8px 0;
            letter-spacing: -0.02em;
        }

        .cta-section p {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: clamp(1.1rem, 1.8vw, 1.35rem);
            color: var(--tp-golden-yellow);
            margin: 0 0 22px 0;
            line-height: 1.45;
        }

        .cta-section .btn {
            background: var(--tp-warm-cream);
            color: var(--tp-deep-blue);
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.22);
        }

        .cta-section .btn:hover {
            background: var(--tp-golden-yellow);
            color: var(--tp-deep-blue);
        }

        /* --- 9. LATEST EVENTS (Asymmetric 1 + 3 Editorial Showcase) --- */
        .i-blog-container {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .i-blog-card {
            position: relative;
            background: #FFFFFF;
            border-radius: 22px;
            box-shadow: 0 12px 28px rgba(27, 59, 111, 0.06);
            border: 1px solid rgba(27, 59, 111, 0.08);
            text-decoration: none;
            color: var(--tp-ink);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.24s ease, border-color 0.24s ease;
        }

        .i-blog-card:hover {
            transform: translateY(-4px);
            border-color: rgba(31, 122, 82, 0.35);
        }

        .i-blog-image {
            width: 100%;
            height: 205px;
            object-fit: cover;
        }

        .i-blog-content {
            padding: 18px 18px 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .i-blog-date {
            display: inline-block;
            align-self: flex-start;
            font-size: 0.72rem;
            color: var(--tp-african-green);
            background: rgba(31, 122, 82, 0.1);
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .i-blog-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            line-height: 1.42;
            margin: 10px 0 0 0;
            color: var(--tp-deep-blue);
        }

        .i-blog-card.tp-event-flagship {
            background: linear-gradient(155deg, var(--tp-deep-blue) 0%, #12284C 100%) !important;
            border: 1.5px solid var(--tp-golden-yellow) !important;
            box-shadow: 0 18px 38px rgba(27, 59, 111, 0.22) !important;
        }

        .i-blog-card.tp-event-flagship .i-blog-date {
            background: rgba(229, 169, 59, 0.18);
            color: var(--tp-golden-yellow) !important;
        }

        /* --- 10. OUR PARTNERS (Main Partner Crown + Infinite Marquee) --- */
        .tp-partners-crown {
            max-width: 440px;
            margin: 0 auto 32px;
            background: linear-gradient(145deg, #FFFFFF 0%, #FAF6EF 100%);
            border: 1.5px solid rgba(229, 169, 59, 0.65);
            border-radius: 24px;
            padding: 20px 26px;
            text-align: center;
            box-shadow: 0 16px 38px rgba(27, 59, 111, 0.08);
        }

        .tp-partners-crown-label {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            background: var(--tp-golden-yellow);
            color: var(--tp-deep-blue);
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .tp-marquee-shell {
            position: relative;
            overflow: hidden;
            padding: 14px 0;
            mask-image: linear-gradient(to right, transparent 0%, #000 8%, #000 92%, transparent 100%);
            -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 8%, #000 92%, transparent 100%);
        }

        .tp-marquee-track {
            display: flex;
            align-items: center;
            gap: 16px;
            width: max-content;
            animation: tpPartnerScroll 38s linear infinite;
        }

        .tp-marquee-shell:hover .tp-marquee-track {
            animation-play-state: paused;
        }

        @keyframes tpPartnerScroll {
            0% {
                transform: translate3d(0, 0, 0);
            }
            100% {
                transform: translate3d(-50%, 0, 0);
            }
        }

        .partner-logo-card {
            background: #FFFFFF;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(27, 59, 111, 0.05);
            border: 1px solid rgba(27, 59, 111, 0.08);
            padding: 14px 18px;
            flex: 0 0 165px;
        }

        .partner-logo-card a {
            display: block;
            text-decoration: none;
        }

        .partner-logo-container {
            height: 68px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .partner-logo {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .tp-partner-group-pills {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }

        .tp-partner-pill {
            font-size: 0.74rem;
            font-weight: 700;
            color: var(--tp-muted);
            background: #FFFFFF;
            border: 1px solid rgba(27, 59, 111, 0.1);
            padding: 5px 12px;
            border-radius: 999px;
        }

        /* --- 11. FEEDBACK HUB --- */
        .tp-feedback-bento {
            display: grid;
            grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
            gap: 32px;
            align-items: center;
            background: #FFFFFF;
            border: 1px solid rgba(27, 59, 111, 0.08);
            border-radius: 26px;
            padding: 32px;
            box-shadow: 0 16px 40px rgba(27, 59, 111, 0.06);
        }

        .tp-feedback-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 16px;
        }

        .tp-feedback-chip {
            border: 1px solid rgba(27, 59, 111, 0.14);
            background: var(--tp-warm-cream);
            color: var(--tp-deep-blue);
            border-radius: 999px;
            padding: 7px 13px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .tp-feedback-chip:hover {
            background: var(--tp-deep-blue);
            color: var(--tp-warm-cream);
        }

        #feedbackForm textarea {
            width: 100%;
            padding: 16px 18px;
            border: 1px solid rgba(27, 59, 111, 0.14);
            border-radius: 18px;
            background: var(--tp-warm-cream);
            color: var(--tp-ink);
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            height: 135px;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        #feedbackForm textarea:focus {
            background: #FFFFFF;
            border-color: var(--tp-african-green);
        }

        .feedback-form {
            max-width: 100%;
            margin: 0;
            text-align: left;
            background: transparent;
            border: none;
            padding: 0;
            box-shadow: none;
        }

        .feedback-form .btn-feed {
            margin-top: 12px;
            background: var(--tp-african-green);
            box-shadow: 0 10px 22px rgba(31, 122, 82, 0.22);
        }

        .feedback-form .btn-feed:hover {
            background: var(--tp-deep-blue);
        }

        /* Floating Back-to-Top Pill */
        #back-top {
            z-index: 1000;
            background: rgba(250, 246, 239, 0.92);
            border: 1px solid rgba(27, 59, 111, 0.16);
            box-shadow: 0 10px 26px rgba(27, 59, 111, 0.18);
            width: 46px;
            height: 46px;
            right: 24px;
            bottom: 24px;
            line-height: 44px;
        }

        #back-top a i {
            color: var(--tp-deep-blue);
            line-height: 44px;
        }

        #back-top:hover {
            background: var(--tp-terracotta);
        }

        #back-top:hover a i {
            color: #ffffff;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 1100px) {
            .tp-latest-grid,
            .tp-about-bento,
            .tp-subscribe-bento,
            .tp-feedback-bento,
            .tp-dual-cta-grid {
                grid-template-columns: 1fr;
            }

            .tp-split-header-right {
                align-items: flex-start;
                text-align: left;
            }

            .tp-pillars-strip {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .i-blog-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 992px) {
            .tp-hero-float-tag {
                display: none;
            }
        }

        @media (max-width: 768px) {
            html,
            body {
                overflow-x: hidden;
                max-width: 100vw;
                width: 100%;
            }

            .page-section {
                padding: 40px 14px;
                max-width: 100%;
                overflow-x: hidden;
            }

            .page-section.bg-light,
            #latest {
                max-width: calc(100% - 12px);
                margin: 10px auto;
                padding: 36px 14px;
                border-radius: 22px;
            }

            .page-section-full {
                width: calc(100% - 12px);
                margin: 14px auto;
            }

            .tp-pillars-strip,
            .i-blog-container,
            .tp-subscribe-card .form-row-2 {
                grid-template-columns: 1fr;
            }

            .tp-pillar-item {
                padding: 14px 0;
                border-right: none;
                border-bottom: 1px solid rgba(27, 59, 111, 0.12);
            }

            .tp-pillar-item:last-child {
                border-bottom: none;
            }

            .tp-subscribe-card,
            .tp-feedback-bento {
                padding: 20px;
                border-radius: 20px;
            }

            .cta-section {
                min-height: 290px;
                padding: 56px 20px 28px;
                border-radius: 22px;
            }

            .tp-photo-stack {
                padding-bottom: 24px;
                padding-right: 16px;
            }

            .tp-marquee-shell {
                overflow-x: auto;
                mask-image: none;
                -webkit-mask-image: none;
                scrollbar-width: none;
            }

            .tp-marquee-shell::-webkit-scrollbar {
                display: none;
            }

            .tp-marquee-track {
                animation: none;
            }

            .tp-marquee-dup {
                display: none;
            }

            .tp-holiday-snow span:nth-child(n+7) {
                display: none;
            }

            .tp-hero-holiday-left,
            .tp-hero-holiday-right,
            .tp-hero-holiday-mid {
                width: 40px;
                height: 40px;
            }

            .tp-hero-holiday-mid {
                top: 128px;
                right: 18px;
                bottom: auto;
            }
        }

        /* --- SEASONAL HOLIDAY DECORATIONS (Temporary — safe to remove) --- */
        .tp-holiday-lottie {
            border: none;
            background: transparent;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.45s ease;
        }

        .tp-holiday-lottie.is-ready {
            opacity: 1;
        }

        .tp-hero-holiday-left,
        .tp-hero-holiday-right,
        .tp-hero-holiday-mid {
            position: absolute;
            z-index: 3;
            width: 52px;
            height: 52px;
        }

        .tp-hero-holiday-left {
            top: 84px;
            left: 28px;
        }

        .tp-hero-holiday-right {
            top: 86px;
            right: 28px;
        }

        .tp-hero-holiday-mid {
            bottom: 126px;
            right: 34px;
        }

        .tp-section-holiday-wrap {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            vertical-align: middle;
        }

        .tp-section-holiday-lottie {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
        }

        .tp-holiday-snow {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 2;
        }

        .tp-holiday-snow span {
            position: absolute;
            top: -12px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.85);
            box-shadow: 0 0 6px rgba(255, 255, 255, 0.6);
            will-change: transform;
            animation: tpSnowFall linear infinite;
        }

        .tp-holiday-snow span.is-glitter {
            width: 5px;
            height: 5px;
            background: rgba(229, 169, 59, 0.82);
            box-shadow: 0 0 8px rgba(229, 169, 59, 0.75);
        }

        .tp-holiday-snow span:nth-child(1)  { left: 7%;  animation-duration: 9s;   animation-delay: -2s; }
        .tp-holiday-snow span:nth-child(2)  { left: 16%; animation-duration: 11s;  animation-delay: -5s; transform: scale(0.8); }
        .tp-holiday-snow span:nth-child(3)  { left: 25%; animation-duration: 8.5s; animation-delay: -1s; }
        .tp-holiday-snow span:nth-child(4)  { left: 34%; animation-duration: 12s;  animation-delay: -7s; }
        .tp-holiday-snow span:nth-child(5)  { left: 43%; animation-duration: 10s;  animation-delay: -3s; }
        .tp-holiday-snow span:nth-child(6)  { left: 53%; animation-duration: 9.5s; animation-delay: -6s; }
        .tp-holiday-snow span:nth-child(7)  { left: 62%; animation-duration: 11.5s;animation-delay: -4s; }
        .tp-holiday-snow span:nth-child(8)  { left: 71%; animation-duration: 8.8s; animation-delay: -2.5s; }
        .tp-holiday-snow span:nth-child(9)  { left: 80%; animation-duration: 10.5s;animation-delay: -8s; }
        .tp-holiday-snow span:nth-child(10) { left: 88%; animation-duration: 9.2s; animation-delay: -1.5s; }
        .tp-holiday-snow span:nth-child(11) { left: 94%; animation-duration: 12.5s;animation-delay: -5.5s; }
        .tp-holiday-snow span:nth-child(12) { left: 12%; animation-duration: 10.8s;animation-delay: -9s; }

        @keyframes tpSnowFall {
            0% {
                transform: translate3d(0, -10px, 0);
                opacity: 0;
            }
            12% {
                opacity: 0.9;
            }
            88% {
                opacity: 0.75;
            }
            100% {
                transform: translate3d(24px, 95vh, 0);
                opacity: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .tp-holiday-snow {
                display: none;
            }
        }

        /* ---
  END: Master Style Block
  --- */
    </style>

    <!-- Open Graph & Twitter Cards -->
    <meta property="og:title" content="Turning Point Magazine - Africa's News & Culture" />
    <meta property="og:description"
        content="Turning Point Magazine is a digital platform dedicated to amplifying grassroots voices and celebrating stories of positive change across Africa." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://www.turningpointmagazine.africa/" />
    <meta property="og:image" content="https://www.turningpointmagazine.africa/assets/logo.png" />
    <meta name="twitter:card" content="summary_large_image" />

    <!-- JSON-LD Organization Schema -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "Turning Point Magazine",
            "url": "https://www.turningpointmagazine.africa/",
            "logo": "https://www.turningpointmagazine.africa/assets/logo.png",
            "sameAs": [
                "https://twitter.com/turningpointmag",
                "https://www.facebook.com/turningpointmag"
            ]
        }
    </script>
</head>

<body>
    <?php include 'includes/preloader.php'; ?>

    <?php include 'includes/new-navbar.php'; ?>

    <main class="et-main">

        <section class="tp-hero fade-in-up" id="hero">
            <!-- SEASONAL HOLIDAY DECORATION (Temporary) -->
            <div class="tp-holiday-snow" aria-hidden="true">
                <span></span><span class="is-glitter"></span><span></span><span class="is-glitter"></span>
                <span></span><span class="is-glitter"></span><span></span><span class="is-glitter"></span>
                <span></span><span class="is-glitter"></span><span></span><span class="is-glitter"></span>
            </div>
            <iframe
                class="tp-holiday-lottie tp-hero-holiday-left"
                data-holiday-src="https://lottie.host/embed/10dc2c2e-04ea-46df-ac67-c94f2da4df7f/NzCueuH6UT.lottie"
                title=""
                aria-hidden="true"
                loading="lazy"
                tabindex="-1"
            ></iframe>
            <iframe
                class="tp-holiday-lottie tp-hero-holiday-right"
                data-holiday-src="https://lottie.host/embed/da0fca9a-2ddd-408c-ad21-49da21eb4175/knPvfUqQIX.lottie"
                title=""
                aria-hidden="true"
                loading="lazy"
                tabindex="-1"
            ></iframe>
            <iframe
                class="tp-holiday-lottie tp-hero-holiday-mid"
                data-holiday-src="https://lottie.host/embed/3f5785c2-7ee5-4e02-ab87-70b8a5b40e05/hft2A87bp4.lottie"
                title=""
                aria-hidden="true"
                loading="lazy"
                tabindex="-1"
            ></iframe>

            <div class="tp-hero-watermark" aria-hidden="true">
                <span class="tp-hero-bg-lockup">
                    <span class="tp-hero-bg-word">Transforming</span>
                    <span class="tp-hero-bg-next">everyday</span>
                </span>
            </div>

            <div class="tp-hero-stage">
                <img src="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>assets/mock1.png"
                    alt="Turning Point Magazine Issues — Transforming Everyday">
            </div>

            <div class="tp-hero-bottom">
                <div class="tp-hero-copy">
                    <span class="tp-hero-kicker">Turning Point</span>
                    <h2 class="tp-hero-title">Transforming <em>Everyday</em></h2>
                    <div class="tp-hero-actions">
                        <a href="#latest" class="tp-hero-btn-primary">
                            <span>Read Latest Issue</span>
                            <span class="tp-hero-btn-circle"><i class="fas fa-arrow-right"></i></span>
                        </a>
                        <a href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>shop" target="_blank" class="tp-hero-btn-secondary">
                            <i class="fas fa-shopping-bag"></i>
                            <span>Order Print</span>
                        </a>
                    </div>
                </div>

                <a href="#latest" class="tp-hero-scroll" aria-label="Scroll to latest publication">
                    <i class="fas fa-arrow-down"></i>
                </a>

                <div class="tp-hero-cards">
                    <a href="#tp-collection" class="tp-hero-glass-card">
                        <div class="tp-glass-top">
                            <span class="tp-glass-metric"><?= count($editions) ?>+</span>
                            <span class="tp-glass-arrow"><i class="fas fa-arrow-up" style="transform: rotate(45deg);"></i></span>
                        </div>
                        <span class="tp-glass-label">Print &amp; Digital Editions</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="page-section" id="latest" data-reveal>
            <div class="tp-latest-watermark" aria-hidden="true">ISSUE 03</div>
            <div class="tp-latest-header">
                <h2 class="tp-latest-inline-title">Latest Publication &mdash; <em>Issue 03</em></h2>
                <p class="tp-latest-flip-hint">Drag any page corner or use the arrows below to flip through the interactive edition</p>
            </div>

            <div class="tp-latest-stage">
                <div class="_df_book" height="500" webgl="true" backgroundcolor="transparent" source="assets/issue3.pdf"
                    id="df_manual_book"></div>
            </div>
        </section>

        <style>

        /* --- 1. MASTER LAYOUT (Deep Blue Studio Gallery Frame) --- */
        .iwd-mega-section {
            position: relative;
            width: calc(100% - 16px);
            max-width: 1400px;
            margin: 24px auto;
            height: min(760px, 92vh);
            border-radius: 26px;
            background: var(--tp-deep-blue-dark);
            color: var(--tp-warm-cream);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 24px 60px rgba(27, 59, 111, 0.22);
        }

        /* --- 2. UPPER CONTENT AREA --- */
        .iwd-split-container {
            display: flex;
            width: 100%;
            flex: 1;
            min-height: 0;
            position: relative;
        }

        /* --- LEFT: IMAGE STAGE --- */
        .iwd-stage {
            flex: 0 0 55%;
            position: relative;
            background: #0d1c38;
            overflow: hidden;
        }

        .iwd-main-img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 1;
            transform: scale(1);
            transition: opacity 0.55s ease-in-out;
            z-index: 1;
        }

        .ken-burns-active {
            animation: kenBurns 6s linear forwards;
        }

        @keyframes kenBurns {
            from {
                transform: scale(1);
            }

            to {
                transform: scale(1.07);
            }
        }

        .fade-out {
            opacity: 0;
        }

        .iwd-stage::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(18, 40, 76, 0) 0%, rgba(18, 40, 76, 1) 100%);
            pointer-events: none;
            z-index: 2;
        }

        /* --- RIGHT: NARRATIVE --- */
        .iwd-narrative {
            flex: 1;
            padding: 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background:
                radial-gradient(circle at 85% 20%, rgba(200, 75, 49, 0.22) 0%, rgba(200, 75, 49, 0) 50%),
                var(--tp-deep-blue-dark);
            z-index: 3;
            overflow-y: auto;
            scrollbar-width: none;
        }

        .iwd-narrative::-webkit-scrollbar {
            display: none;
        }

        .iwd-narrative .tag {
            color: var(--tp-golden-yellow);
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
        }

        .iwd-narrative .tag::before {
            content: '';
            width: 28px;
            height: 2px;
            background: var(--tp-golden-yellow);
            margin-right: 10px;
        }

        .iwd-narrative h2 {
            font-family: 'florania', sans-serif;
            font-size: clamp(2.1rem, 3.2vw, 3.3rem);
            line-height: 1.1;
            margin: 0 0 14px;
            color: var(--tp-warm-cream);
        }

        .iwd-narrative p {
            font-family: 'Poppins', sans-serif;
            font-size: clamp(0.88rem, 1vw, 1.02rem);
            line-height: 1.65;
            color: rgba(250, 246, 239, 0.8);
            margin-bottom: 24px;
            max-width: 520px;
        }

        .iwd-stat-row {
            display: flex;
            gap: 24px;
            margin-bottom: 26px;
            border-top: 1px solid rgba(250, 246, 239, 0.14);
            border-bottom: 1px solid rgba(250, 246, 239, 0.14);
            padding: 14px 0;
        }

        .iwd-stat h4 {
            font-family: 'florania', sans-serif;
            font-size: 1.9rem;
            color: var(--tp-golden-yellow);
            margin: 0;
        }

        .iwd-stat span {
            font-family: 'Poppins', sans-serif;
            font-size: 0.74rem;
            color: rgba(250, 246, 239, 0.7);
            text-transform: uppercase;
        }

        /* --- 3. BOTTOM STRIP --- */
        .iwd-strip-container {
            height: 112px;
            background: #0E2040;
            border-top: 1px solid rgba(250, 246, 239, 0.12);
            display: flex;
            flex-direction: column;
            justify-content: center;
            flex-shrink: 0;
            z-index: 10;
            position: relative;
        }

        .iwd-strip-title {
            text-align: center;
            color: rgba(250, 246, 239, 0.55);
            font-size: 0.72rem;
            text-transform: uppercase;
            margin: 4px 0;
            letter-spacing: 1.5px;
        }

        .iwd-gallery-track {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 0 32px;
            height: 76px;
            align-items: center;
            scroll-snap-type: none;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .iwd-gallery-track::-webkit-scrollbar {
            display: none;
        }

        .thumb-card {
            flex: 0 0 112px;
            height: 64px;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            opacity: 0.45;
            transition: transform 0.25s ease, opacity 0.25s ease, border-color 0.25s ease;
            border: 2px solid transparent;
            position: relative;
        }

        .thumb-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 0%;
            background: var(--tp-golden-yellow);
            transition: width 0s;
        }

        .thumb-card.active::after {
            width: 100%;
            transition: width 5s linear;
        }

        .thumb-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumb-card:hover {
            opacity: 0.85;
            transform: translateY(-2px);
        }

        .thumb-card.active {
            opacity: 1;
            border-color: var(--tp-golden-yellow);
        }

        /* --- RESPONSIVE MOBILE --- */
        @media (max-width: 992px) {
            .iwd-mega-section {
                width: calc(100% - 12px);
                height: auto;
                min-height: auto;
                border-radius: 20px;
            }

            .iwd-split-container {
                flex-direction: column;
            }

            .iwd-stage {
                width: 100%;
                height: 250px;
                flex: none;
            }

            .iwd-stage::after {
                background: linear-gradient(180deg, rgba(18, 40, 76, 0) 35%, rgba(18, 40, 76, 1) 100%);
            }

            .iwd-narrative {
                padding: 24px 18px;
                flex: none;
            }

            .iwd-gallery-track {
                padding: 0 16px;
            }

            .ken-burns-active {
                animation: none;
            }
        }
    </style>


    <section class="page-section bg-light" id="tp-collection" data-reveal>
        <div>
            <div class="tp-split-header">
                <div class="tp-split-header-left">
                    <span class="tp-eyebrow-pill">Archive &amp; Editions</span>
                    <h2 class="tp-display-h2">Our Magazine <em>Library</em></h2>
                </div>
                <div class="tp-split-header-right">
                    <p class="tp-split-lead">Browse digital issues or order collector print editions delivered to your doorstep.</p>
                    <a href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>shop" target="_blank" class="tp-btn-outline">
                        <span>Visit Print Shop</span>
                        <i class="fas fa-arrow-up" style="transform: rotate(45deg);"></i>
                    </a>
                </div>
            </div>

            <div class="tp-collection-grid">
                <?php foreach ($editions as $edition): ?>
                    <div class="tp-book-card">
                        <a href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>edition/<?= generate_slug($edition['edition_name']) ?>"
                            target="_blank" class="tp-book-link">
                            <div class="tp-book-cover">
                                <img loading="lazy" decoding="async" src="admin/<?= htmlspecialchars($edition['front_page_image']) ?>"
                                    alt="<?= htmlspecialchars($edition['edition_name']) ?>" class="tp-book-image">
                                <span class="tp-card-corner-arrow" aria-hidden="true">
                                    <i class="fas fa-arrow-up" style="transform: rotate(45deg);"></i>
                                </span>
                            </div>
                            <div class="tp-book-info">
                                <h3 class="tp-edition-title"><?= htmlspecialchars($edition['edition_name']) ?></h3>
                                <span class="tp-edition-pill">Read</span>
                            </div>
                        </a>
                        <div class="tp-book-actions">
                            <a href="shop/index.php?edition_id=<?= htmlspecialchars($edition['id']) ?>"
                                class="tp-cart-button">
                                <i class="fas fa-shopping-cart"></i>
                                Order Print Copy
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Leadership Dinner 2026 section moved from deprecated IWD section -->
    <section class="iwd-mega-section fade-in-up" id="iwd-2025">

        <div class="iwd-split-container">
            <div class="iwd-stage">
                <img loading="lazy" src="assets/volume3/_X3A0463.jpg" alt="Leadership Dinner 2025 Main"
                    class="iwd-main-img ken-burns-active" id="mainDisplay">
            </div>

            <div class="iwd-narrative">
                <div class="tag">Leadership Dinner 2025</div>
                <h2>Accelerating Action: <br> A Historic Event</h2>

                <p>
                    Leaders, changemakers, and industry pioneers gathered at the historic Sarova Stanley Hotel in
                    Nairobi on Friday, November 6, 2026, for the Turning Point Magazine Leadership Dinner and the
                    official unveiling of Turning Point Magazine Volume 3.
                </p>

                <div class="iwd-stat-row">
                    <div class="iwd-stat">
                        <h4>3</h4>
                        <span>Edition Launched</span>
                    </div>
                    <div class="iwd-stat">
                        <h4>10</h4>
                        <span>Awardees</span>
                    </div>
                    <div class="iwd-stat">
                        <h4>300+</h4>
                        <span>Attendees</span>
                    </div>
                </div>

                <a href="#" class="btn" style="align-self: flex-start;">
                    <span class="btn-text">Read Full Report</span>
                    <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                </a>
            </div>
        </div>

        <div class="iwd-strip-container">
            <div class="iwd-strip-title"><i class="fas fa-play-circle"></i> Gallery</div>
            <div class="iwd-gallery-track" id="thumbTrack">
                <?php
                $volume3_images = [
                    '_X3A0440.jpg',
                    '_X3A0161.jpg',
                    '_X3A0393.jpg',
                    '_X3A0148.jpg',
                    '_X3A0114.jpg',
                    '_X3A0024.jpg',
                    '_X3A0271.jpg',
                    '_X3A0103.jpg',
                    '_X3A0002.jpg',
                    '_X3A0463.jpg'
                ];
                foreach ($volume3_images as $idx => $img):
                    $i = $idx + 1;
                    ?>
                    <div class="thumb-card <?php echo ($i == 1) ? 'active' : ''; ?>"
                        onclick="manualSelect(<?php echo $i - 1; ?>)">
                        <img loading="lazy" src="assets/volume3/<?= $img ?>" alt="Leadership Dinner Moment <?= $i; ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <script>
        // --- Leadership Gallery SCRIPT ---
        const slideInterval = 5000;
        const images = [
            'assets/volume3/_X3A0440.jpg',
            'assets/volume3/_X3A0161.jpg',
            'assets/volume3/_X3A0393.jpg',
            'assets/volume3/_X3A0148.jpg',
            'assets/volume3/_X3A0114.jpg',
            'assets/volume3/_X3A0024.jpg',
            'assets/volume3/_X3A0271.jpg',
            'assets/volume3/_X3A0103.jpg',
            'assets/volume3/_X3A0002.jpg',
            'assets/volume3/_X3A0463.jpg'
        ];

        let currentIndex = 0;
        let autoPlayTimer;
        const mainImg = document.getElementById('mainDisplay');
        const thumbs = document.querySelectorAll('.thumb-card');
        const track = document.getElementById('thumbTrack');

        function updateSlide(index) {
            if (!mainImg) return;
            mainImg.classList.add('fade-out');

            setTimeout(() => {
                mainImg.src = images[index];
                mainImg.classList.remove('ken-burns-active');
                void mainImg.offsetWidth;
                mainImg.classList.add('ken-burns-active');
                mainImg.onload = () => {
                    mainImg.classList.remove('fade-out');
                };
            }, 500);

            thumbs.forEach(t => t.classList.remove('active'));
            if (thumbs[index]) {
                thumbs[index].classList.add('active');
                const thumbLeft = thumbs[index].offsetLeft;
                const thumbWidth = thumbs[index].offsetWidth;
                const trackWidth = track ? track.offsetWidth : 300;
                if (track) {
                    track.scrollTo({
                        left: thumbLeft - (trackWidth / 2) + (thumbWidth / 2),
                        behavior: 'smooth'
                    });
                }
            }
        }

        function nextSlide() {
            currentIndex = (currentIndex + 1) % images.length;
            updateSlide(currentIndex);
        }

        function startTimer() {
            if (autoPlayTimer) clearInterval(autoPlayTimer);
            autoPlayTimer = setInterval(nextSlide, slideInterval);
        }

        function manualSelect(index) {
            clearInterval(autoPlayTimer);
            currentIndex = index;
            updateSlide(currentIndex);
            startTimer();
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (mainImg) startTimer();
        });
    </script>

    <!-- Mega Flash Sale CTA Banner -->
    <section class="page-section fade-in-up" style="position: relative; z-index: 100;">
        <div class="sale-spotlight-section">
            <div class="sale-spotlight-inner">

                <!-- Left: Text -->
                <div class="sale-info-col">
                    <div class="sale-info-label">&#10022; Limited Time Only</div>
                    <h2 class="sale-info-headline">Flash<br>Sale</h2>
                    <div class="sale-info-badge">UP TO 60% OFF</div>
                    <p class="sale-info-desc">Get the latest Turning Point Magazines & exclusive Merch at unbeatable
                        prices. Don't miss out!</p>
                    <a href="shop/index.php" class="sale-info-btn">Shop All Deals &rarr;</a>
                </div>

                <!-- Right: Product spotlight slider -->
                <div class="sale-spotlight-slider">
                    <!-- Prev button â€” lives OUTSIDE so it's never clipped -->
                    <button class="sale-nav-btn sale-nav-prev" id="salePrev" aria-label="Previous product">
                        <i class="fas fa-chevron-left"></i>
                    </button>

                    <div class="sale-spotlight-viewport" style="overflow: hidden; width: 100%; border-radius: 16px;">
                        <div class="sale-spotlight-track" id="saleTrack">
                            <?php
                            $saleProducts = [];
                            try {
                                $stmt = $pdo->query("SELECT id, name, img_path, current_price, prev_price FROM products WHERE is_featured = 1 ORDER BY id DESC");
                                $saleProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                if (empty($saleProducts)) {
                                    $stmt = $pdo->query("SELECT id, name, img_path, current_price, prev_price FROM products ORDER BY id DESC LIMIT 6");
                                    $saleProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                }
                            } catch (Exception $e) {
                            }

                            foreach ($saleProducts as $prod):
                                ?>
                                <a class="sale-spotlight-slide" href="shop/product.php?id=<?= $prod['id'] ?>">
                                    <img src="admin/<?= htmlspecialchars($prod['img_path']) ?>" class="sale-spotlight-img"
                                        alt="<?= htmlspecialchars($prod['name']) ?>"
                                        onerror="this.src='shop/images/placeholder.jpg';">
                                    <div class="sale-spotlight-name"><?= htmlspecialchars($prod['name']) ?></div>
                                    <div class="sale-spotlight-price">
                                        <?php if ($prod['prev_price'] > 0): ?>
                                            <span class="sale-spotlight-was">Kes
                                                <?= number_format($prod['prev_price']) ?></span>
                                        <?php endif; ?>
                                        Kes <?= number_format($prod['current_price']) ?>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div> <!-- End viewport -->

                    <!-- Next button â€” also outside the track -->
                    <button class="sale-nav-btn sale-nav-next" id="saleNext" aria-label="Next product">
                        <i class="fas fa-chevron-right"></i>
                    </button>

                    <!-- Dot indicators -->
                    <div class="sale-dots" id="saleDots">
                        <?php foreach ($saleProducts as $i => $p): ?>
                            <button class="sale-dot <?= $i === 0 ? 'active' : '' ?>" data-index="<?= $i ?>"></button>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
        (function () {
            var track = document.getElementById('saleTrack');
            var slides = track ? track.querySelectorAll('.sale-spotlight-slide') : [];
            var dots = document.querySelectorAll('#saleDots .sale-dot');
            var current = 0;

            function goTo(index) {
                if (!slides.length) return;
                current = (index + slides.length) % slides.length;
                track.style.transform = 'translateX(-' + (current * 100) + '%)';
                dots.forEach(function (d, i) {
                    d.classList.toggle('active', i === current);
                });
            }

            var prevBtn = document.getElementById('salePrev');
            var nextBtn = document.getElementById('saleNext');
            if (prevBtn) prevBtn.addEventListener('click', function () { goTo(current - 1); });
            if (nextBtn) nextBtn.addEventListener('click', function () { goTo(current + 1); });
            dots.forEach(function (d) {
                d.addEventListener('click', function () { goTo(parseInt(this.dataset.index)); });
            });

            // Auto-advance every 4 seconds
            setInterval(function () { goTo(current + 1); }, 4000);

            // Init
            if (track) { track.style.transition = 'transform 0.5s cubic-bezier(0.25,0.46,0.45,0.94)'; }
        })();
    </script>

    <?php
    // Fetch articles for First and Second editions
    
    $target_edition_ids = [];
    $first_edition_id = null;
    $second_edition_id = null;

    // $editions is already available from the previous block (used in the Library section)
    if (isset($editions) && is_array($editions)) {
        foreach ($editions as $e) {
            $slug = generate_slug($e['edition_name']);
            if ($slug === 'first-edition' || $slug === 'second-edition') {
                $target_edition_ids[] = $e['id'];
                if ($slug === 'first-edition')
                    $first_edition_id = $e['id'];
                if ($slug === 'second-edition')
                    $second_edition_id = $e['id'];
            }
        }
    } else {
        // Fallback if $editions isn't available for some reason
        $editionsQuery = $pdo->query("SELECT id, edition_name FROM editions");
        $editions_list = $editionsQuery->fetchAll(PDO::FETCH_ASSOC);
        foreach ($editions_list as $e) {
            $slug = generate_slug($e['edition_name']);
            if ($slug === 'first-edition' || $slug === 'second-edition') {
                $target_edition_ids[] = $e['id'];
                if ($slug === 'first-edition')
                    $first_edition_id = $e['id'];
                if ($slug === 'second-edition')
                    $second_edition_id = $e['id'];
            }
        }
    }

    $featured_articles = [];
    if (!empty($target_edition_ids)) {
        $placeholders = implode(',', array_fill(0, count($target_edition_ids), '?'));
        // Fetch top 10 articles, prioritizing top story, then randomized for every reload
        $stmt = $pdo->prepare("SELECT a.id, a.title, a.writer, a.top_image, a.edition_id, e.edition_name 
                           FROM articles a 
                           JOIN editions e ON a.edition_id = e.id 
                           WHERE a.edition_id IN ($placeholders) 
                           ORDER BY a.is_top_story DESC, RAND() LIMIT 9");
        $stmt->execute($target_edition_ids);
        $featured_articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    ?>

    <?php if (!empty($featured_articles)): ?>
        <section class="page-section bg-light" id="tp-featured-editions" data-reveal>
            <div>
                <div class="tp-split-header">
                    <div class="tp-split-header-left">
                        <span class="tp-eyebrow-pill">Curated Reads</span>
                        <h2 class="tp-display-h2">Stories <em>From the Issues</em></h2>
                    </div>
                    <div class="tp-masonry-actions" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                        <button id="btn-reload-stories" class="tp-btn-secondary"
                            style="padding: 10px 20px; background-color: #FFFFFF; color: var(--tp-deep-blue); border: 1px solid rgba(27, 59, 111, 0.18); cursor: pointer; font-weight: 600; font-size: 0.86rem; border-radius: 999px; transition: transform 0.2s ease, border-color 0.2s ease; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fas fa-sync-alt" id="reload-icon" style="transition: transform 0.5s ease;"></i>
                            Shuffle
                        </button>
                        <?php if ($first_edition_id): ?>
                            <a href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>edition/first-edition"
                                class="tp-btn-primary"
                                style="display: inline-flex; align-items: center; gap: 7px; padding: 10px 20px; background-color: var(--tp-terracotta); color: var(--tp-warm-cream); text-decoration: none; font-weight: 600; font-size: 0.86rem; border-radius: 999px; transition: background-color 0.2s ease, transform 0.2s ease;">
                                1st Edition <i class="fas fa-arrow-right"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($second_edition_id): ?>
                            <a href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>edition/second-edition"
                                class="tp-btn-primary"
                                style="display: inline-flex; align-items: center; gap: 7px; padding: 10px 20px; background-color: var(--tp-deep-blue); color: var(--tp-warm-cream); text-decoration: none; font-weight: 600; font-size: 0.86rem; border-radius: 999px; transition: background-color 0.2s ease, transform 0.2s ease;">
                                2nd Edition <i class="fas fa-arrow-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="tp-masonry-wrapper" style="max-width: 1200px; margin: 0 auto;">
                    <div class="tp-masonry-grid" id="featured-masonry-grid"
                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); grid-auto-rows: 245px; gap: 18px; transition: opacity 0.25s ease;">
                        <?php include 'includes/featured_grid.php'; ?>
                    </div>
                </div>
            </div>
        </section>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const reloadBtn = document.getElementById('btn-reload-stories');
                const reloadIcon = document.getElementById('reload-icon');
                const masonryGrid = document.getElementById('featured-masonry-grid');

                if (reloadBtn) {
                    reloadBtn.addEventListener('click', function () {
                        // Add loading state
                        reloadIcon.style.transform = 'rotate(360deg)';
                        masonryGrid.style.opacity = '0.5';

                        fetch('ajax_featured_articles.php')
                            .then(response => response.text())
                            .then(html => {
                                masonryGrid.innerHTML = html;

                                // Reset animation states
                                setTimeout(() => {
                                    masonryGrid.style.opacity = '1';
                                    reloadIcon.style.transform = 'none';
                                }, 100);
                            })
                            .catch(err => {
                                console.error('Error reloading stories:', err);
                                masonryGrid.style.opacity = '1';
                                reloadIcon.style.transform = 'none';
                            });
                    });
                }
            });
        </script>

        <style>
            /* Hover effects for the masonry grid */
            .tp-masonry-item:hover .tp-masonry-bg {
                transform: scale(1.05);
            }

            .tp-masonry-item:hover .tp-masonry-overlay {
                background: linear-gradient(to top, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.3) 50%, rgba(0, 0, 0, 0.1) 100%);
            }

            .tp-masonry-title {
                transition: color 0.3s ease;
            }

            .tp-masonry-item:hover .tp-masonry-title {
                color: #F4C46A;
            }

            .tp-btn-primary:hover {
                background-color: var(--tp-african-green) !important;
                transform: translateY(-2px);
            }

            .tp-btn-secondary:hover {
                border-color: var(--tp-african-green) !important;
                color: var(--tp-african-green) !important;
                transform: translateY(-2px);
            }

            /* Responsive adjustments */
            @media (max-width: 768px) {
                .tp-masonry-grid {
                    grid-template-columns: 1fr !important;
                    grid-auto-rows: 250px !important;
                }

                .tp-masonry-large {
                    grid-column: span 1 !important;
                    grid-row: span 1 !important;
                }

                .tp-masonry-large .tp-masonry-title {
                    font-size: 1.5rem !important;
                }
            }
        </style>
    <?php endif; ?>

    <section class="page-section" id="about-intro" data-reveal>
        <div class="tp-about-bento">
            <div class="tp-photo-stack">
                <img loading="lazy" decoding="async" src="assets/about.jpg" alt="About Turning Point Magazine" class="tp-photo-main">
                <img loading="lazy" decoding="async" src="assets/african-green-tech.jpg" alt="Positive Change Across Africa" class="tp-photo-inset">
            </div>

            <div class="about-intro-text">
                <span class="tp-eyebrow-pill" style="color: var(--tp-african-green);">Who We Are</span>
                <h3>Amplifying <em>Grassroots</em> Voices Across Africa</h3>
                <p>
                    Turning Point Magazine is a digital &amp; print publication dedicated to celebrating stories of positive change, everyday leadership, and community resilience across the continent.
                </p>
                <blockquote class="tp-about-quote">
                    &ldquo;Transforming everyday moments into lasting stories of hope, courage, and shared progress.&rdquo;
                </blockquote>
                <div class="tp-about-actions">
                    <a href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>about" class="btn">
                        <span class="btn-text">Discover Our Story</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#subscribe" class="tp-btn-outline">Join Readers</a>
                </div>
            </div>
        </div>

        <div class="tp-pillars-strip">
            <div class="tp-pillar-item">
                <h4>Courageous Voices</h4>
                <p>Spotlighting grassroots changemakers shaping communities from the ground up.</p>
            </div>
            <div class="tp-pillar-item">
                <h4>Positive Change</h4>
                <p>Constructive, solutions-driven journalism that inspires everyday action.</p>
            </div>
            <div class="tp-pillar-item">
                <h4>Hope &amp; Growth</h4>
                <p>Celebrating innovation, culture, and sustainable progress across Africa.</p>
            </div>
            <div class="tp-pillar-item">
                <h4>Trusted Credibility</h4>
                <p>Licensed Data Controller &amp; authentic reporting backed by real people.</p>
            </div>
        </div>
    </section>

    <section class="page-section bg-light" id="subscribe" data-reveal>
        <div class="tp-subscribe-bento">
            <div class="tp-subscribe-pitch">
                <span class="tp-eyebrow-pill" style="color: var(--tp-african-green);">Newsletter</span>
                <h2 class="tp-section-holiday-wrap">
                    <span>Stay Inspired. <em>Stay Informed.</em></span>
                    <!-- SEASONAL HOLIDAY DECORATION (Temporary) -->
                    <iframe
                        class="tp-holiday-lottie tp-section-holiday-lottie"
                        data-holiday-src="https://lottie.host/embed/3f5785c2-7ee5-4e02-ab87-70b8a5b40e05/hft2A87bp4.lottie"
                        title=""
                        aria-hidden="true"
                        loading="lazy"
                        tabindex="-1"
                    ></iframe>
                </h2>
                <p>Subscribe for new magazine editions, exclusive spotlight interviews, and community events delivered straight to your inbox.</p>
                <div class="tp-avatar-cluster">
                    <div class="tp-avatar-stack">
                        <img loading="lazy" decoding="async" src="assets/volume3/_X3A0463.jpg" alt="Turning Point Reader">
                        <img loading="lazy" decoding="async" src="assets/volume3/_X3A0161.jpg" alt="Turning Point Community">
                        <img loading="lazy" decoding="async" src="assets/volume3/_X3A0393.jpg" alt="Turning Point Leader">
                    </div>
                    <span class="tp-avatar-text">Join our growing African readership</span>
                </div>
            </div>

            <div class="tp-subscribe-card form-container">
                <form id="subscribeForm" name="sub" method="POST">
                    <div class="form-row-2">
                        <div>
                            <label class="sr-only" for="sub-f-name" style="display:none;">First Name</label>
                            <input type="text" placeholder="First Name" id="sub-f-name" aria-label="First Name"
                                class="input" name="f-name" required>
                        </div>
                        <div>
                            <label class="sr-only" for="sub-l-name" style="display:none;">Last Name</label>
                            <input type="text" placeholder="Last Name" id="sub-l-name" aria-label="Last Name" class="input"
                                name="l-name" required>
                        </div>
                    </div>

                    <label class="sr-only" for="sub-email" style="display:none;">Email Address</label>
                    <input type="email" placeholder="Email Address" id="sub-email" aria-label="Email Address"
                        class="input" name="email" required>
                    <select class="input" name="address" required>
                        <option value="Kenya" selected>Kenya</option>
                    </select>
                    <button type="submit" class="btn">
                        <span class="btn-text">Subscribe to Updates</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    <div id="subscribe-response"></div>
                </form>
                <p class="p-s sub-text">
                    By subscribing, you agree to our <a href="terms.php">Terms</a> and <a href="privacy.php">Privacy Policy</a>.
                    We are a <a href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>about#licencing">licensed Data Controller</a>.
                </p>
            </div>
        </div>
    </section>

    <section class="page-section-full" data-reveal>
        <div class="tp-dual-cta-grid">
            <div class="cta-section">
                <div class="cta-bg-image" style="background-image: url('assets/c1.webp');"></div>
                <div class="cta-overlay"></div>
                <div class="cta-content">
                    <h2>Advertise With Us</h2>
                    <p>Showcase your brand to an engaged, purpose-driven African audience.</p>
                    <a href="contact.php" class="btn">Reach Out Now <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="cta-section is-terracotta">
                <div class="cta-bg-image" style="background-image: url('assets/c2.webp');"></div>
                <div class="cta-overlay"></div>
                <div class="cta-content">
                    <h2>Contribute Your Story</h2>
                    <p>Share your photos, essays, and changemaker insights with our community.</p>
                    <a href="story.php" class="btn">Contribute Now <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="page-section bg-light" id="latest-events" data-reveal>
        <div>
            <div class="tp-split-header">
                <div class="tp-split-header-left">
                    <span class="tp-eyebrow-pill">Happenings</span>
                    <h2 class="tp-display-h2">Latest <em>Events &amp; Stories</em></h2>
                </div>
                <div class="tp-split-header-right">
                    <a href="blog.php" class="btn">
                        <span>View All Events</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <?php
            // Sort the blogs array by the created_at timestamp (latest to oldest)
            usort($blogs, function ($a, $b) {
                return strtotime($b['created_at']) <=> strtotime($a['created_at']);
            });
            ?>

            <div class="i-blog-container">
                <!-- Flagship Event Card: The Leadership Dinner 2026 -->
                <a href="leadership-dinner-2026.php" class="i-blog-card tp-event-flagship">
                    <div style="position: relative; overflow: hidden; height: 205px;">
                        <img loading="lazy" decoding="async" src="assets/volume3/_X3A0463.jpg" alt="The Leadership Dinner 2026"
                            class="i-blog-image"
                            style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.92);">
                        <span
                            style="position: absolute; top: 12px; left: 12px; background: var(--tp-golden-yellow); color: var(--tp-deep-blue); font-size: 11px; font-weight: 800; letter-spacing: 0.8px; text-transform: uppercase; padding: 5px 12px; border-radius: 999px;">
                            Flagship Gala
                        </span>
                    </div>
                    <div class="i-blog-content" style="padding: 18px; color: var(--tp-warm-cream);">
                        <div class="i-blog-date"
                            style="font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.6px;">
                            Nov 6, 2026 &bull; Nairobi
                        </div>
                        <h3 class="i-blog-title"
                            style="color: var(--tp-warm-cream); font-family: 'Playfair Display', serif; font-size: 1.15rem; margin: 10px 0 6px;">
                            The Leadership Dinner 2026</h3>
                        <p style="font-size: 0.82rem; color: rgba(250, 246, 239, 0.78); margin: 0 0 12px; line-height: 1.45;">
                            Tamarind Tree Hotel &bull; Unveiling of Edition 3 with Hon. Harriet Chiggai &amp; Prof. Julia Ojiambo.
                        </p>
                        <span
                            style="display: inline-flex; align-items: center; gap: 6px; color: var(--tp-golden-yellow); font-size: 0.76rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; margin-top: auto;">
                            Explore Highlights <i class="fas fa-arrow-right"></i>
                        </span>
                    </div>
                </a>
                <?php foreach ($blogs as $blog):
                    // Generate the slug exactly like in blog.php
                    $slug = strtolower(preg_replace('/\s+/', '-', $blog['title']));
                    $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
                    $slug = preg_replace('/-+/', '-', $slug);
                    $slug = trim($slug, '-');
                    ?>
                    <a href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>blog/<?= $slug ?>" class="i-blog-card">
                        <img loading="lazy" decoding="async" src="admin/<?= htmlspecialchars($blog['top_photo']) ?>"
                            alt="<?= htmlspecialchars($blog['title']) ?>" class="i-blog-image">
                        <div class="i-blog-content">
                            <div class="i-blog-date">
                                <?= date('F j, Y', strtotime($blog['date'])) ?>
                            </div>
                            <h3 class="i-blog-title"><?= htmlspecialchars($blog['title']) ?></h3>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="page-section" id="partners-section" data-reveal>
        <div style="text-align: center; margin-bottom: 26px;">
            <span class="tp-eyebrow-pill" style="color: var(--tp-african-green);">Trusted Network</span>
            <h2 class="tp-display-h2 tp-section-holiday-wrap" style="margin-top: 10px;">
                <span>Our <em>Partners</em></span>
                <!-- SEASONAL HOLIDAY DECORATION (Temporary) -->
                <iframe
                    class="tp-holiday-lottie tp-section-holiday-lottie"
                    data-holiday-src="https://lottie.host/embed/da0fca9a-2ddd-408c-ad21-49da21eb4175/knPvfUqQIX.lottie"
                    title=""
                    aria-hidden="true"
                    loading="lazy"
                    tabindex="-1"
                ></iframe>
            </h2>
        </div>

        <div class="tp-partners-crown">
            <span class="tp-partners-crown-label">Main Partner</span>
            <a href="https://malshemedia.com" target="_blank" style="display: block;">
                <div class="partner-logo-container" style="height: 86px;">
                    <img loading="lazy" decoding="async" src="assets/logos/malshe-main.png" alt="Malshe Media" class="partner-logo">
                </div>
            </a>
        </div>

        <div class="tp-partner-group-pills">
            <span class="tp-partner-pill">Strategic Partners</span>
            <span class="tp-partner-pill">Regional Partners</span>
            <span class="tp-partner-pill">Media Partners</span>
            <span class="tp-partner-pill">National Partners</span>
        </div>

        <?php
        $partnerLogos = [
            ['src' => 'assets/logos/acik-strategic.png', 'alt' => 'Acik', 'href' => '#'],
            ['src' => 'assets/logos/nairobi-startegic.png', 'alt' => 'Nairobi Strategic', 'href' => '#'],
            ['src' => 'assets/logos/prestine-strategic.png', 'alt' => 'Prestine Strategic', 'href' => '#'],
            ['src' => 'assets/logos/redcross-strategic.png', 'alt' => 'Redcross', 'href' => '#'],
            ['src' => 'assets/logos/topwellness-strategic.png', 'alt' => 'Topwellness', 'href' => '#'],
            ['src' => 'assets/logos/childline-startegic.png', 'alt' => 'Childline', 'href' => '#'],
            ['src' => 'assets/logos/dayo-strategic.png', 'alt' => 'Dayo', 'href' => '#'],
            ['src' => 'assets/logos/enkare-strategic.png', 'alt' => 'Enkare', 'href' => '#'],
            ['src' => 'assets/logos/kreate-strategic.png', 'alt' => 'Kreate', 'href' => '#'],
            ['src' => 'assets/logos/jitolee-strategic.png', 'alt' => 'Jitolee', 'href' => 'https://jitoleegoodfriendsfoundation.org/'],
            ['src' => 'assets/logos/manyo-strategic.png', 'alt' => 'Manyo', 'href' => '#'],
            ['src' => 'assets/logos/affrican-regional.png', 'alt' => 'Affrican', 'href' => '#'],
            ['src' => 'assets/logos/cowlha-regional.png', 'alt' => 'Cowlha', 'href' => '#'],
            ['src' => 'assets/logos/ufel-regional.png', 'alt' => 'Ufel', 'href' => '#'],
            ['src' => 'assets/logos/wgnrr-regional.png', 'alt' => 'WGNRR', 'href' => '#'],
            ['src' => 'assets/logos/baboon-media.png', 'alt' => 'Baboon Media', 'href' => '#'],
            ['src' => 'assets/logos/bestbrand-media.png', 'alt' => 'Bestbrand Media', 'href' => '#'],
            ['src' => 'assets/logos/digitalscroll-media.png', 'alt' => 'Digitalscroll Media', 'href' => '#'],
            ['src' => 'assets/logos/getricmedia.png', 'alt' => 'Getricmedia', 'href' => '#'],
            ['src' => 'assets/logos/jawaka-media.png', 'alt' => 'Jawaka Media', 'href' => '#'],
            ['src' => 'assets/logos/thro-media.png', 'alt' => 'Thro Media', 'href' => '#'],
            ['src' => 'assets/logos/GOK-National.png', 'alt' => 'GOK', 'href' => '#'],
        ];
        ?>
        <div class="tp-marquee-shell">
            <div class="tp-marquee-track">
                <?php foreach ($partnerLogos as $p): ?>
                    <div class="partner-logo-card">
                        <a href="<?= htmlspecialchars($p['href']) ?>"<?= $p['href'] !== '#' ? ' target="_blank"' : '' ?>>
                            <div class="partner-logo-container">
                                <img loading="lazy" decoding="async" src="<?= htmlspecialchars($p['src']) ?>" alt="<?= htmlspecialchars($p['alt']) ?>" class="partner-logo">
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
                <?php foreach ($partnerLogos as $p): ?>
                    <div class="partner-logo-card tp-marquee-dup" aria-hidden="true">
                        <a href="<?= htmlspecialchars($p['href']) ?>" tabindex="-1"<?= $p['href'] !== '#' ? ' target="_blank"' : '' ?>>
                            <div class="partner-logo-container">
                                <img loading="lazy" decoding="async" src="<?= htmlspecialchars($p['src']) ?>" alt="" class="partner-logo">
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="page-section bg-light" id="feedback" data-reveal>
        <div class="tp-feedback-bento">
            <div>
                <span class="tp-eyebrow-pill" style="color: var(--tp-african-green);">Reader Feedback</span>
                <h2 class="tp-display-h2" style="margin-top: 10px;">Help Shape <em>Turning Point</em></h2>
                <p class="tp-split-lead" style="margin-top: 12px;">Have an opinion, story idea, or suggestion? Tap a topic or write directly to our editorial desk.</p>
                <div class="tp-feedback-chips">
                    <button type="button" class="tp-feedback-chip" data-topic="Story suggestion: ">Story Idea</button>
                    <button type="button" class="tp-feedback-chip" data-topic="Website experience: ">Site Experience</button>
                    <button type="button" class="tp-feedback-chip" data-topic="Print edition feedback: ">Print Edition</button>
                </div>
            </div>

            <div class="feedback-form">
                <form id="feedbackForm" name="feedback" method="POST">
                    <textarea placeholder="Share your ideas here..." name="comments" id="comments" required></textarea>
                    <button type="submit" class="btn btn-feed">
                        <span class="btn-text">Submit Feedback</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                    <div id="feedback-response" style="margin-top: 12px;"></div>
                </form>
            </div>
        </div>
    </section>

    <script>
        (function () {
            var chips = document.querySelectorAll('.tp-feedback-chip[data-topic]');
            var textarea = document.getElementById('comments');
            chips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    if (!textarea) return;
                    var prefix = this.getAttribute('data-topic') || '';
                    if (textarea.value.trim() === '') {
                        textarea.value = prefix;
                    }
                    textarea.focus();
                });
            });

            var revealEls = document.querySelectorAll('[data-reveal]');
            if ('IntersectionObserver' in window && revealEls.length) {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            io.unobserve(entry.target);
                        }
                    });
                }, { rootMargin: '0px 0px -60px 0px', threshold: 0.05 });
                revealEls.forEach(function (el) { io.observe(el); });
            } else {
                revealEls.forEach(function (el) { el.classList.add('is-visible'); });
            }

            // Lazy-load seasonal Lottie embeds only when near viewport (or idle for hero)
            function activateHolidayFrame(frame) {
                if (frame.getAttribute('src')) return;
                var src = frame.getAttribute('data-holiday-src');
                if (!src) return;
                frame.setAttribute('src', src);
                frame.addEventListener('load', function () {
                    frame.classList.add('is-ready');
                }, { once: true });
            }

            var holidayFrames = document.querySelectorAll('iframe.tp-holiday-lottie[data-holiday-src]');
            if ('IntersectionObserver' in window && holidayFrames.length) {
                var holidayIo = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            var target = entry.target;
                            holidayIo.unobserve(target);
                            if ('requestIdleCallback' in window) {
                                requestIdleCallback(function () { activateHolidayFrame(target); }, { timeout: 1500 });
                            } else {
                                setTimeout(function () { activateHolidayFrame(target); }, 250);
                            }
                        }
                    });
                }, { rootMargin: '120px 0px' });
                holidayFrames.forEach(function (f) { holidayIo.observe(f); });
            } else {
                holidayFrames.forEach(activateHolidayFrame);
            }
        })();
    </script>

    <div id="back-top">
        <a title="Go to Top" href="#latest"> <i class="fas fa-level-up-alt"></i></a>
    </div>

    </main>

    <?php include 'includes/footer.php' ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/smooth-scroll@16.1.3/dist/smooth-scroll.min.js"></script>

    <script src="dflip/js/dflip.min.js" type="text/javascript"></script>

    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function () {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/674ee80f2480f5b4f5a713d3/1ie63kv61';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>

    <script>
        $(document).ready(function () {

            // --- Smooth Scroll ---
            var scroll = new SmoothScroll('a[href*="#"]', {
                speed: 800,
                speedAsDuration: true,
                header: '.nn-navbar[data-sticky="true"]'
            });

            // --- Feedback Form AJAX ---
            $('#feedbackForm').submit(function (e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: "POST",
                    url: "feedback.php",
                    data: formData,
                    success: function (response) {
                        $('#feedback-response').html(
                            '<p style="color: green; font-weight: 500;">' + response +
                            '</p>');
                        $('#feedbackForm')[0].reset();
                    },
                    error: function () {
                        $('#feedback-response').html(
                            '<p style="color: red;">An error occurred. Please try again.</p>'
                        );
                    }
                });
            });

            // --- Subscribe Form AJAX ---
            $('#subscribeForm').submit(function (e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: "POST",
                    url: "subscribe.php",
                    data: formData,
                    success: function (response) {
                        $('#subscribe-response').html(
                            '<p style="color: green; font-weight: 500;">' + response +
                            '</p>');
                        $('#subscribeForm')[0].reset();
                    },
                    error: function () {
                        $('#subscribe-response').html(
                            '<p style="color: red;">An error occurred. Please try again.</p>'
                        );
                    }
                });
            });

            // --- Counter Animation ---
            function animateCounter() {
                $('.count').each(function () {
                    const $this = $(this);
                    const target = +$this.data('target');
                    if ($this.text() != "0") return; // Already animated

                    $({
                        current: 0
                    }).animate({
                        current: target
                    }, {
                        duration: 2000,
                        easing: 'swing',
                        step: function () {
                            $this.text(Math.ceil(this.current));
                        },
                        complete: function () {
                            $this.text(this.current + "+"); // Add '+' at the end
                        }
                    });
                });
            }

            function isInViewport(element) {
                if (!element.length) return false;
                const elementTop = $(element).offset().top;
                const elementBottom = elementTop + $(element).outerHeight();
                const viewportTop = $(window).scrollTop();
                const viewportBottom = viewportTop + $(window).height();
                return elementBottom > viewportTop && elementTop < (viewportBottom - 50); // Trigger a bit earlier
            }

            let counterAnimated = false;
            $(window).on('scroll.counter', function () {
                if (!counterAnimated && isInViewport($('.counter-grid'))) {
                    animateCounter();
                    counterAnimated = true;
                    $(window).off('scroll.counter'); // Stop listening once animated
                }
            });
            $(window).trigger('scroll.counter'); // Check on load

            // --- Country List Generator ---
            const countrySelect = document.querySelector('select[name="address"]');
            if (countrySelect) {
                const countries = new Intl.DisplayNames(['en'], {
                    type: 'region'
                });
                const countryCodes = ["AF", "AL", "DZ", "AD", "AO", "AG", "AR", "AM", "AU", "AT", "AZ", "BS", "BH",
                    "BD", "BB", "BY", "BE", "BZ", "BJ", "BT", "BO", "BA", "BW", "BR", "BN", "BG", "BF", "BI",
                    "CV", "KH", "CM", "CA", "CF", "TD", "CL", "CN", "CO", "KM", "CG", "CR", "HR", "CU", "CY",
                    "CZ", "CD", "DK", "DJ", "DM", "DO", "EC", "EG", "SV", "GQ", "ER", "EE", "SZ", "ET", "FJ",
                    "FI", "FR", "GA", "GM", "GE", "DE", "GH", "GR", "GD", "GT", "GN", "GW", "GY", "HT", "HN",
                    "HU", "IS", "IN", "ID", "IR", "IQ", "IE", "IL", "IT", "JM", "JP", "JO", "KZ", "KE", "KI",
                    "KP", "KR", "XK", "KW", "KG", "LA", "LV", "LB", "LS", "LR", "LY", "LI", "LT", "LU", "MG",
                    "MW", "MY", "MV", "ML", "MT", "MH", "MR", "MU", "MX", "FM", "MD", "MC", "MN", "ME", "MA",
                    "MZ", "MM", "NA", "NR", "NP", "NL", "NZ", "NI", "NE", "NG", "MK", "NO", "OM", "PK",
                    "PW",
                    "PS", "PA", "PG", "PY", "PE", "PH", "PL", "PT", "QA", "RO", "RU", "RW", "KN", "LC", "VC",
                    "WS", "SM", "ST", "SA", "SN", "RS", "SC", "SL", "SG", "SK", "SI", "SB", "SO", "ZA", "SS",
                    "ES", "LK", "SD", "SR", "SE", "CH", "SY", "TJ", "TZ", "TH", "TL", "TG", "TO", "TT", "TN",
                    "TR", "TM", "TV", "UG", "UA", "AE", "GB", "US", "UY", "UZ", "VU", "VA", "VE",
                    "VN", "YE",
                    "ZM", "ZW"
                ];
                countryCodes.forEach(code => {
                    const option = document.createElement('option');
                    const countryName = countries.of(code);
                    option.value = countryName;
                    option.textContent = countryName;
                    countrySelect.appendChild(option);
                });
            }
            // === START: NEW TYPING ANIMATION SCRIPT ===
            const typingTextElement = document.getElementById('tp-typing-text');
            const wordsToType = [
                "Transforming Everyday.",
                "Inspiring Africa.",
                "Amplifying Voices.",
                "Celebrating Change."
            ];
            let wordIndex = 0;
            let charIndex = 0;
            let isDeleting = false;
            const typeSpeed = 120;
            const deleteSpeed = 60;
            const delayBetweenWords = 1500;

            function type() {
                const currentWord = wordsToType[wordIndex];

                if (isDeleting) {
                    // Deleting
                    typingTextElement.textContent = currentWord.substring(0, charIndex - 1);
                    charIndex--;
                } else {
                    // Typing
                    typingTextElement.textContent = currentWord.substring(0, charIndex + 1);
                    charIndex++;
                }

                let typingDelay = isDeleting ? deleteSpeed : typeSpeed;

                if (!isDeleting && charIndex === currentWord.length) {
                    // Word fully typed
                    typingDelay = delayBetweenWords;
                    isDeleting = true;
                } else if (isDeleting && charIndex === 0) {
                    // Word fully deleted
                    isDeleting = false;
                    wordIndex = (wordIndex + 1) % wordsToType.length;
                    typingDelay = typeSpeed;
                }

                setTimeout(type, typingDelay);
            }

            if (typingTextElement) {
                setTimeout(type, 500); // Start typing after a short delay
            }
            // === END: NEW TYPING ANIMATION SCRIPT ===

        });
    </script>
    </body>

</html>