<?php
/**
 * Private Custom VIP Payment & Reservation Page
 * The Leadership Dinner 2026 - Turning Point Magazine Africa
 * 
 * Accessible only via direct private link for designated sponsors, partners & custom delegations.
 */

session_start();
require_once __DIR__ . '/connection2.php';
require_once __DIR__ . '/includes/event_db_helper.php';

$pdo = connect();
ensure_event_tables_exist($pdo);

$event = get_flagship_event($pdo, 'leadership-dinner-2026');
if (!$event) {
    die("Event information currently unavailable.");
}

// Retrieve or ensure custom_package tier exists
$stmtTier = $pdo->prepare("SELECT * FROM tp_ticket_tiers WHERE tier_code = 'custom_package' LIMIT 1");
$stmtTier->execute();
$customTier = $stmtTier->fetch(PDO::FETCH_ASSOC);

if (!$customTier) {
    try {
        $pdo->exec("INSERT INTO `tp_ticket_tiers` 
            (`event_id`, `tier_code`, `tier_name`, `badge_label`, `price_kes`, `seats_per_unit`, `perks_json`, `max_capacity`, `is_featured`, `is_active`, `sort_order`) 
            VALUES (1, 'custom_package', 'Custom VIP Package', 'Flexible Allocation', 0.00, 1, '[\"Custom VIP Reservation / Sponsorship Contribution\", \"Full 3-Course Gourmet Dinner at Tamarind Tree Hotel\", \"VIP Event Accreditation & Reserved Seating\", \"Complimentary Physical Copies of Turning Point Magazine 3rd Edition\"]', 100, 0, 1, 3)");
        $stmtTier->execute();
        $customTier = $stmtTier->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {}
}

$tierId = $customTier['id'] ?? 3;
$tierName = $customTier['tier_name'] ?? 'Custom VIP Package';
$prefillAmount = isset($_GET['amount']) ? max(1000, floatval($_GET['amount'])) : '';
$prefillPurpose = isset($_GET['purpose']) ? trim($_GET['purpose']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Private VIP Payment | <?= htmlspecialchars($event['title']) ?> - Turning Point Magazine</title>
    
    <meta name="robots" content="noindex, nofollow">
    <link rel="canonical" href="https://www.turningpointmagazine.africa/custom-payment.php">

    <link rel="apple-touch-icon" sizes="180x180" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>assets/favicon/favicon-16x16.png">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Paystack Inline JS (v2 for responsive popup modal on mobile & desktop) -->
    <script src="https://js.paystack.co/v2/inline.js"></script>

    <!-- Global Styles & Navbar -->
    <link rel="stylesheet" href="includes/new-navbar.css">
    <link rel="stylesheet" href="global.css">

    <style>
        @font-face {
            font-family: florania;
            src: url("assets/fonts/florania.otf") format("opentype");
        }

        :root {
            --tp-bg-page: #f8f9fa;
            --tp-card-bg: #ffffff;
            --tp-dark: #0f172a;
            --tp-text-dark: #1e293b;
            --tp-text-muted: #64748b;
            --tp-border-light: #e2e8f0;
            --tp-gold: #b45309;
            --tp-gold-bright: #d4af37;
            --tp-gold-light: #fef3c7;
            --tp-gold-border: rgba(212, 175, 55, 0.45);
            --tp-crimson: #c8102e;
            --tp-crimson-light: #fee2e2;
            --tp-green: #00a859;
            --tp-green-light: #f0fdf4;
            --tp-green-border: #bbf7d0;
        }

        html, body {
            background-color: var(--tp-bg-page) !important;
            color: var(--tp-text-dark);
            font-family: 'Poppins', sans-serif;
            margin: 0 !important;
            padding: 0 !important;
            padding-top: 0 !important;
            overflow-x: clip;
        }

        /* --- CLEAN HEADER --- */
        .checkout-page-header {
            padding: 30px 20px 20px;
            text-align: center;
            max-width: 900px;
            margin: 10px auto 25px;
            background: transparent !important;
        }

        .private-access-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #0f172a;
            color: #d4af37;
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 14px;
            border: 1px solid rgba(212, 175, 55, 0.4);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        }

        .checkout-title {
            font-family: 'florania', serif;
            font-size: 34px;
            font-weight: 700;
            color: var(--tp-dark);
            line-height: 1.2;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        .checkout-subtitle {
            font-size: 15px;
            color: var(--tp-text-muted);
            max-width: 720px;
            margin: 0 auto 18px;
            line-height: 1.6;
        }

        .checkout-meta-pills {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
            border: 1px solid var(--tp-border-light);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12.5px;
            color: #475569;
            font-weight: 500;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }

        .meta-pill i {
            color: var(--tp-gold);
        }

        /* --- MAIN WRAPPER --- */
        .checkout-main-wrap {
            max-width: 1180px;
            margin: 0 auto 60px;
            padding: 0 20px;
        }

        .checkout-card {
            background: #ffffff;
            border: 1px solid var(--tp-border-light);
            border-radius: 18px;
            padding: 28px 28px;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        .card-heading-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .card-heading-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #fffdf7;
            border: 1px solid var(--tp-gold-border);
            color: var(--tp-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .card-heading-title {
            font-family: 'florania', serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--tp-dark);
            margin: 0;
            letter-spacing: 0.5px;
        }

        .card-heading-sub {
            font-size: 12.5px;
            color: var(--tp-text-muted);
            margin: 2px 0 0;
        }

        /* --- CUSTOM AMOUNT ENTRY BOX --- */
        .custom-amount-hero-box {
            background: #fffdf7;
            border: 2px solid #d4af37;
            border-radius: 16px;
            padding: 24px 22px;
            margin-bottom: 20px;
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.12);
        }

        .custom-amount-input-group {
            display: flex;
            align-items: center;
            background: #ffffff;
            border: 2px solid #cbd5e1;
            border-radius: 12px;
            padding: 8px 16px;
            transition: all 0.2s ease;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
        }

        .custom-amount-input-group:focus-within {
            border-color: #0f172a;
            box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.1);
        }

        .custom-amount-prefix {
            font-family: 'florania', serif;
            font-size: 26px;
            font-weight: 700;
            color: #b45309;
            margin-right: 12px;
            user-select: none;
        }

        .custom-amount-input {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            font-family: 'florania', serif;
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            width: 100%;
            background: transparent;
            outline: none;
        }

        .custom-amount-input::placeholder {
            color: #94a3b8;
            font-weight: 400;
            font-size: 22px;
        }

        .custom-amount-input::-webkit-outer-spin-button,
        .custom-amount-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .preset-chips-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .preset-chip-btn {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .preset-chip-btn:hover {
            border-color: #d4af37;
            background: #fffdf7;
            color: #b45309;
            transform: translateY(-1px);
        }

        .preset-chip-btn.active {
            border-color: #d4af37;
            background: #fef3c7;
            color: #b45309;
            font-weight: 700;
        }

        /* --- FORM CONTROLS --- */
        .form-label-clean {
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control-clean {
            border: 1.5px solid var(--tp-border-light);
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 14px;
            color: #0f172a;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .form-control-clean:focus {
            border-color: #d4af37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.15);
            background: #ffffff;
            outline: none;
        }

        /* --- OPTIONAL GUEST ACCORDION --- */
        .guest-accordion-wrap {
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            margin-top: 18px;
            overflow: hidden;
        }

        .guest-accordion-header {
            padding: 14px 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            user-select: none;
            background: #f8fafc;
            transition: background 0.2s ease;
        }

        .guest-accordion-header:hover {
            background: #f1f5f9;
        }

        .guest-icon-badge {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #e2e8f0;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        .guest-header-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            display: block;
        }

        .guest-header-subtitle {
            font-size: 11.5px;
            color: #64748b;
        }

        .guest-chevron-pill {
            font-size: 12px;
            color: #64748b;
        }

        .guest-accordion-body {
            display: none;
            padding: 16px 18px 20px;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
        }

        .guest-hint-bar {
            font-size: 12px;
            color: #475569;
            background: #f1f5f9;
            padding: 8px 12px;
            border-radius: 8px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
        }

        .guest-row {
            display: grid;
            grid-template-columns: 32px 1fr 1fr 1fr;
            gap: 12px;
            align-items: center;
            margin-bottom: 12px;
        }

        .guest-num-badge {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .guest-input-label {
            font-size: 10.5px;
            text-transform: uppercase;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 3px;
            display: block;
        }

        /* --- PAYSTACK PAYMENT BOX --- */
        .paystack-option-box {
            border: 2px solid #00a859;
            background: #f0fdf4;
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 18px;
        }

        .paystack-option-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }

        .paystack-badge {
            display: inline-flex;
            align-items: center;
            background: #00a859;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 4px 10px;
            border-radius: 12px;
        }

        .paystack-brand-title {
            font-size: 15px;
            color: #0f172a;
            font-weight: 700;
        }

        .paystack-trust-badge {
            font-size: 11.5px;
            color: #15803d;
            font-weight: 600;
        }

        .paystack-desc {
            font-size: 13px;
            color: #334155;
            line-height: 1.5;
            margin-bottom: 14px;
        }

        .paystack-channels-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .paystack-channel-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
            border: 1px solid #bbf7d0;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 11.5px;
            color: #0f172a;
            font-weight: 600;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }

        .paystack-footnote {
            font-size: 11px;
            color: #64748b;
            display: flex;
            align-items: flex-start;
            line-height: 1.4;
        }

        .data-consent-box {
            background: #f8fafc;
            border: 1px solid var(--tp-border-light);
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 11.5px;
            color: #475569;
            line-height: 1.5;
        }

        /* --- RIGHT COLUMN: ORDER SUMMARY SIDEBAR --- */
        .order-summary-sidebar {
            background: #ffffff;
            border: 1px solid var(--tp-border-light);
            border-radius: 18px;
            padding: 26px 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            position: sticky;
            top: 20px;
        }

        .summary-details-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
        }

        .summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 7px 0;
            font-size: 13px;
            color: #334155;
        }

        .summary-row.bold-row {
            font-weight: 700;
            color: #0f172a;
            font-size: 14px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 10px;
            margin-bottom: 6px;
        }

        .summary-price-badge {
            font-family: 'florania', serif;
            font-size: 17px;
            color: #b45309;
            font-weight: 700;
        }

        .summary-val {
            font-weight: 600;
            color: #0f172a;
            text-align: right;
        }

        .text-gold-highlight {
            color: #b45309 !important;
            font-weight: 700;
        }

        .text-success-highlight {
            color: #15803d !important;
            font-weight: 600;
        }

        .summary-total-divider {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 0;
            border-top: 2px dashed #cbd5e1;
            margin-bottom: 20px;
        }

        .total-label-text {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .total-amount-display {
            font-family: 'florania', serif;
            font-size: 28px;
            font-weight: 700;
            color: #b45309;
        }

        .btn-submit-action {
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 15px 20px;
            font-size: 14.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
        }

        .btn-submit-action.paystack {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            border: 1px solid rgba(212, 175, 55, 0.4);
        }

        .btn-submit-action.paystack:hover:not(:disabled) {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.25);
            color: #d4af37;
        }

        .btn-submit-action:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none !important;
        }

        .summary-trust-footer {
            margin-top: 14px;
            text-align: center;
            font-size: 11px;
            color: #64748b;
        }

        /* --- MODAL --- */
        .tp-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            padding: 20px;
        }

        .tp-modal-box {
            background: #ffffff;
            border-radius: 18px;
            padding: 34px 28px;
            max-width: 440px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            border: 1px solid #e2e8f0;
        }

        .spinner-gold {
            width: 44px;
            height: 44px;
            border: 4px solid #fef3c7;
            border-top: 4px solid #b45309;
            border-radius: 50%;
            animation: spinModal 0.8s linear infinite;
            margin: 0 auto 16px;
        }

        @keyframes spinModal {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 991px) {
            .guest-row {
                grid-template-columns: 1fr !important;
                gap: 8px;
                padding-bottom: 12px;
                border-bottom: 1px dashed #e2e8f0;
            }
            .guest-num-badge {
                display: none;
            }
            .checkout-card,
            .order-summary-sidebar {
                padding: 20px 16px !important;
            }
            .checkout-title {
                font-size: 26px !important;
            }
        }
    </style>
</head>
<body>

    <!-- Global Navigation -->
    <?php include 'includes/new-navbar.php'; ?>

    <!-- PAGE HEADER -->
    <header class="checkout-page-header">
        <div class="private-access-badge">
            <i class="fas fa-lock"></i>
            <span>Private VIP Checkout Link</span>
        </div>

        <h1 class="checkout-title">
            <?= htmlspecialchars($event['title']) ?>
        </h1>

        <p class="checkout-subtitle">
            Dedicated custom contribution and reservation portal for esteemed partners, corporate delegations, and invited dignitaries.
        </p>

        <div class="checkout-meta-pills">
            <div class="meta-pill">
                <i class="fas fa-calendar-alt"></i>
                <span>Friday, <?= date('j F Y', strtotime($event['event_date'])) ?></span>
            </div>
            <div class="meta-pill">
                <i class="fas fa-clock"></i>
                <span><?= htmlspecialchars($event['event_time']) ?></span>
            </div>
            <div class="meta-pill">
                <i class="fas fa-map-marker-alt"></i>
                <span><?= htmlspecialchars($event['venue']) ?></span>
            </div>
        </div>
    </header>

    <!-- MAIN CHECKOUT CONTENT -->
    <main class="checkout-main-wrap">
        <form id="customBookingForm">
            <input type="hidden" name="tier_id" value="<?= $tierId ?>">
            <input type="hidden" name="tier_code" value="custom_package">
            <input type="hidden" name="payment_method" value="paystack">
            <input type="hidden" name="quantity" value="1">

            <div class="row">
                <!-- Left Column: Custom Entry Form -->
                <div class="col-lg-8">
                    
                    <!-- 1. CUSTOM CONTRIBUTION AMOUNT -->
                    <div class="checkout-card">
                        <div class="card-heading-wrap">
                            <div class="card-heading-icon"><i class="fas fa-coins"></i></div>
                            <div>
                                <h3 class="card-heading-title">1. Enter Custom Contribution Amount</h3>
                                <p class="card-heading-sub">Type the agreed sponsorship, table contribution, or delegate package amount</p>
                            </div>
                        </div>

                        <div class="custom-amount-hero-box">
                            <label class="form-label-clean" style="color:#b45309;">
                                Total Amount to Pay (KES) <span class="text-danger">*</span>
                            </label>
                            
                            <div class="custom-amount-input-group">
                                <span class="custom-amount-prefix">KES</span>
                                <input type="number" 
                                       name="custom_amount" 
                                       id="customAmountInput" 
                                       class="custom-amount-input" 
                                       placeholder="e.g. 50,000" 
                                       min="1000" 
                                       step="500" 
                                       value="<?= $prefillAmount ? htmlspecialchars($prefillAmount) : '' ?>"
                                       required 
                                       autofocus>
                            </div>

                            <div class="preset-chips-row">
                                <span style="font-size:11.5px; color:#64748b; font-weight:600; margin-right:4px;">Quick Select:</span>
                                <button type="button" class="preset-chip-btn" onclick="applyPreset(25000)">KES 25,000</button>
                                <button type="button" class="preset-chip-btn" onclick="applyPreset(50000)">KES 50,000</button>
                                <button type="button" class="preset-chip-btn" onclick="applyPreset(100000)">KES 100,000</button>
                                <button type="button" class="preset-chip-btn" onclick="applyPreset(200000)">KES 200,000</button>
                                <button type="button" class="preset-chip-btn" onclick="applyPreset(500000)">KES 500,000</button>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label-clean">
                                    Contribution Purpose / Package Title <small style="text-transform:none; color:var(--tp-text-muted); font-weight:normal;">(Optional)</small>
                                </label>
                                <input type="text" 
                                       name="custom_purpose" 
                                       id="customPurposeInput" 
                                       class="form-control form-control-clean" 
                                       placeholder="e.g. Corporate Table Delegation / Gala Sponsorship / Executive Pass"
                                       value="<?= htmlspecialchars($prefillPurpose) ?>">
                                <small style="font-size:11.5px; color:#64748b;">Printed on your digital ticket pass & corporate acknowledgement receipt.</small>
                            </div>
                        </div>
                    </div>

                    <!-- 2. CONTACT & DELEGATION DETAILS -->
                    <div class="checkout-card">
                        <div class="card-heading-wrap">
                            <div class="card-heading-icon"><i class="fas fa-id-card"></i></div>
                            <div>
                                <h3 class="card-heading-title">2. Organization & Contact Details</h3>
                                <p class="card-heading-sub">Primary contact or delegation coordinator receiving passes & accreditation</p>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label-clean">
                                    Organization / Company Name <small style="text-transform:none; color:var(--tp-text-muted); font-weight:normal;">(Optional)</small>
                                </label>
                                <input type="text" name="organization_name" id="orgNameInput" class="form-control form-control-clean" placeholder="e.g. NCBA Bank / UN Women / Safaricom Plc">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label-clean">Primary Contact Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="contact_name" id="contactNameInput" class="form-control form-control-clean" placeholder="e.g. Amb. Amina Mohamed" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label-clean">Official Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="contact_email" id="contactEmailInput" class="form-control form-control-clean" placeholder="contact@organization.org" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label-clean">Primary Contact Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" name="contact_phone" id="contactPhoneInput" class="form-control form-control-clean" placeholder="e.g. 0712345678 or 254712345678" required>
                                <small style="font-size:12px; color:#64748b;">Used for instant payment SMS alerts and VIP accreditation notices.</small>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label-clean">Dietary or Special Seating Notes <small style="text-transform:none; color:#64748b; font-weight:normal;">(Optional)</small></label>
                                <textarea name="dietary_notes" rows="2" class="form-control form-control-clean" placeholder="e.g. Halal, Vegetarian, accessibility or preferred seating requirements."></textarea>
                            </div>
                        </div>

                        <!-- Optional Guest Delegation Accordion -->
                        <div class="guest-accordion-wrap">
                            <div class="guest-accordion-header" onclick="toggleGuestAccordion()">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="guest-icon-badge">
                                        <i class="fas fa-users-cog"></i>
                                    </div>
                                    <div>
                                        <strong class="guest-header-title">Assign Delegation Guest Names</strong>
                                        <small class="guest-header-subtitle">Optional — provide attendee names now or submit closer to the event</small>
                                    </div>
                                </div>
                                <div class="guest-chevron-pill">
                                    <i class="fas fa-chevron-down" id="guestChevron"></i>
                                </div>
                            </div>
                            <div class="guest-accordion-body" id="guestAccordionBody">
                                <div class="guest-hint-bar">
                                    <i class="fas fa-info-circle text-primary me-2"></i>
                                    <span>Enter attendee details for customized table seating cards:</span>
                                </div>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                <div class="guest-row">
                                    <div class="guest-num-badge"><?= $i ?></div>
                                    <div>
                                        <label class="guest-input-label">Guest <?= $i ?> Full Name</label>
                                        <input type="text" name="guest_names[]" class="form-control form-control-clean form-control-sm" placeholder="e.g. Jane Doe">
                                    </div>
                                    <div>
                                        <label class="guest-input-label">Email Address</label>
                                        <input type="email" name="guest_emails[]" class="form-control form-control-clean form-control-sm" placeholder="jane@company.com">
                                    </div>
                                    <div>
                                        <label class="guest-input-label">Dietary / Notes</label>
                                        <input type="text" name="guest_dietary[]" class="form-control form-control-clean form-control-sm" placeholder="e.g. Vegetarian">
                                    </div>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                    </div>

                    <!-- 3. PAYMENT METHOD (PAYSTACK) -->
                    <div class="checkout-card">
                        <div class="card-heading-wrap">
                            <div class="card-heading-icon"><i class="fas fa-credit-card"></i></div>
                            <div>
                                <h3 class="card-heading-title">3. Payment Method</h3>
                                <p class="card-heading-sub">Secure online payment via official Paystack Payment Gateway</p>
                            </div>
                        </div>

                        <div class="paystack-option-box">
                            <div class="paystack-option-header">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="paystack-badge"><i class="fas fa-bolt me-1"></i> Instant Gateway</span>
                                    <strong class="paystack-brand-title">Multiple Secure Payment Options</strong>
                                </div>
                                <div class="paystack-trust-badge">
                                    <i class="fas fa-lock text-success me-1"></i> 256-bit SSL Encrypted
                                </div>
                            </div>

                            <p class="paystack-desc">
                                Clicking <strong>"Proceed to Pay"</strong> will launch the secure Paystack checkout popup, where you can complete your custom payment with any supported method:
                            </p>

                            <div class="paystack-channels-row">
                                <div class="paystack-channel-pill"><i class="fas fa-mobile-alt text-success"></i><span>M-Pesa Express</span></div>
                                <div class="paystack-channel-pill"><i class="fab fa-cc-visa text-primary"></i><span>Visa Card</span></div>
                                <div class="paystack-channel-pill"><i class="fab fa-cc-mastercard text-danger"></i><span>Mastercard</span></div>
                                <div class="paystack-channel-pill"><i class="fab fa-cc-amex text-info"></i><span>American Express</span></div>
                                <div class="paystack-channel-pill"><i class="fas fa-university text-warning"></i><span>Bank Transfer</span></div>
                                <div class="paystack-channel-pill"><i class="fab fa-apple text-dark"></i><span>Apple Pay</span></div>
                            </div>

                            <div class="paystack-footnote">
                                <i class="fas fa-shield-alt text-success mt-1 me-2 flex-shrink-0"></i>
                                <span>Official Malshe Media Paystack merchant. Your transaction is settled in Kenyan Shillings (KES) and your authenticated digital VIP ticket pass is issued immediately.</span>
                            </div>
                        </div>

                        <div class="data-consent-box">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="data_consent" id="dataConsentCheck" value="1" required checked>
                                <label class="form-check-label" for="dataConsentCheck">
                                    I consent to data processing for event accreditation by Malshe Media (Licensed Data Controller Serial No. 03323, Registration ID: 454-5788-A9FE under Kenya's Data Protection Act).
                                </label>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- Right Column: Live Order Summary -->
                <div class="col-lg-4">
                    <div class="order-summary-sidebar">
                        <div class="card-heading-wrap">
                            <div class="card-heading-icon"><i class="fas fa-receipt"></i></div>
                            <div>
                                <h3 class="card-heading-title">Reservation Summary</h3>
                                <p class="card-heading-sub">Live custom allocation breakdown</p>
                            </div>
                        </div>

                        <div class="summary-details-box">
                            <div class="summary-row bold-row">
                                <span id="sumTierName"><?= htmlspecialchars($tierName) ?></span>
                                <span id="sumUnitPrice" class="summary-price-badge">KES 0</span>
                            </div>

                            <div class="summary-row">
                                <span class="summary-label"><i class="fas fa-tag text-muted me-2"></i>Designation:</span>
                                <span id="sumPurposeText" class="summary-val text-gold-highlight">Custom VIP Package</span>
                            </div>

                            <div class="summary-row">
                                <span class="summary-label"><i class="fas fa-chair text-muted me-2"></i>VIP Accreditation:</span>
                                <span class="summary-val text-success-highlight"><i class="fas fa-check-circle me-1"></i> Included</span>
                            </div>

                            <div class="summary-row">
                                <span class="summary-label"><i class="fas fa-book-open text-muted me-2"></i>3rd Edition Magazine:</span>
                                <span class="summary-val">Collector Copies Included</span>
                            </div>

                            <div class="summary-row">
                                <span class="summary-label"><i class="fas fa-utensils text-muted me-2"></i>3-Course Gourmet Dinner:</span>
                                <span class="summary-val text-success-highlight"><i class="fas fa-check-circle me-1"></i> Included</span>
                            </div>
                        </div>

                        <div class="summary-total-divider">
                            <span class="total-label-text">Total Payable</span>
                            <span class="total-amount-display" id="sumTotalAmount">KES 0</span>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn-submit-action paystack" id="submitOrderBtn">
                            <i class="fas fa-lock"></i>
                            <span id="submitBtnText">Enter Amount to Proceed</span>
                        </button>

                        <div class="summary-trust-footer">
                            <i class="fas fa-shield-alt text-success me-1"></i> Official Turning Point Magazine Africa Portal
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </main>

    <!-- STATUS WAITING MODAL -->
    <div class="tp-modal-overlay" id="statusModal">
        <div class="tp-modal-box">
            <div class="spinner-gold" id="modalSpinner"></div>
            <h3 style="font-family:'florania',serif; font-size: 22px; color: #0f172a; margin-bottom: 8px;" id="modalTitle">
                Confirming Payment...
            </h3>
            <p style="font-size: 13.5px; color: #475569; line-height: 1.5; margin-bottom: 18px;" id="modalBody">
                Paystack has authorized your transaction. Finalizing ticket confirmation and dispatching your VIP pass...
            </p>
            <div style="font-family: monospace; font-size: 15px; color: #b45309; font-weight: 700; margin-bottom: 18px;" id="modalRefDisplay"></div>
            
            <button type="button" class="btn btn-sm btn-outline-secondary" id="modalActionBtn" style="display:none; border-radius:20px; padding: 6px 18px; font-size:12px;">
                <i class="fas fa-ticket-alt me-1"></i> View Ticket Pass
            </button>
        </div>
    </div>

    <!-- Global Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Client-side Logic Script -->
    <script>
        const amountInput = document.getElementById('customAmountInput');
        const purposeInput = document.getElementById('customPurposeInput');

        function applyPreset(val) {
            amountInput.value = val;
            document.querySelectorAll('.preset-chip-btn').forEach(b => {
                b.classList.remove('active');
            });
            event.target.classList.add('active');
            updateCalculations();
        }

        function updateCalculations() {
            const val = parseFloat(amountInput.value.replace(/[^0-9.]/g, '')) || 0;
            const purposeVal = purposeInput.value.trim() || 'Custom VIP Package';

            document.getElementById('sumPurposeText').innerText = purposeVal;

            if (val > 0) {
                document.getElementById('sumUnitPrice').innerText = `KES ${val.toLocaleString()}`;
                document.getElementById('sumTotalAmount').innerText = `KES ${val.toLocaleString()}`;
                document.getElementById('submitBtnText').innerText = `Proceed to Pay KES ${val.toLocaleString()} via Paystack`;
            } else {
                document.getElementById('sumUnitPrice').innerText = 'KES 0';
                document.getElementById('sumTotalAmount').innerText = 'KES 0';
                document.getElementById('submitBtnText').innerText = 'Enter Amount to Proceed';
            }
        }

        amountInput.addEventListener('input', updateCalculations);
        purposeInput.addEventListener('input', updateCalculations);

        function toggleGuestAccordion() {
            const body = document.getElementById('guestAccordionBody');
            const chevron = document.getElementById('guestChevron');
            if (body.style.display === 'block') {
                body.style.display = 'none';
                chevron.className = 'fas fa-chevron-down';
            } else {
                body.style.display = 'block';
                chevron.className = 'fas fa-chevron-up';
            }
        }

        // Initialize calculations
        updateCalculations();

        // Form Submit
        document.getElementById('customBookingForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = e.target;
            const submitBtn = document.getElementById('submitOrderBtn');
            const originalBtnHtml = submitBtn.innerHTML;

            const amount = parseFloat(amountInput.value.replace(/[^0-9.]/g, '')) || 0;
            if (amount < 1000) {
                alert('Please enter a valid amount of at least KES 1,000.');
                amountInput.focus();
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Preparing Payment Portal...';

            const formData = new FormData(form);

            try {
                const response = await fetch('api/event_initiate_booking.php', {
                    method: 'POST',
                    body: formData
                });

                const res = await response.json();

                if (res.status === 'success') {
                    const handleSuccess = function(ref) {
                        document.getElementById('modalSpinner').style.display = 'block';
                        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-spinner fa-spin text-warning"></i> Confirming Payment...';
                        document.getElementById('modalBody').innerText = 'Paystack has confirmed your transaction. Generating your official VIP pass and dispatching your confirmation email...';
                        document.getElementById('modalRefDisplay').innerText = `Ref: ${ref || res.booking_reference}`;
                        document.getElementById('statusModal').style.display = 'flex';

                        verifyPaystackTransaction(ref || res.booking_reference, res.booking_reference, res.qr_token);
                    };

                    const handleCancel = function() {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnHtml;
                    };

                    const customFields = [
                        { display_name: "Booking Reference", variable_name: "booking_reference", value: res.booking_reference },
                        { display_name: "Attendee Name", variable_name: "attendee_name", value: res.contact_name },
                        { display_name: "Tier", variable_name: "tier_name", value: res.tier_name },
                        { display_name: "Phone Number", variable_name: "phone_number", value: res.contact_phone }
                    ];

                    let openedV2 = false;
                    try {
                        if (typeof PaystackPop !== 'undefined') {
                            const paystack = new PaystackPop();
                            if (typeof paystack.newTransaction === 'function') {
                                paystack.newTransaction({
                                    key: res.public_key,
                                    email: res.email,
                                    amount: res.amount_subunits,
                                    currency: res.currency || 'KES',
                                    ref: res.booking_reference,
                                    metadata: { custom_fields: customFields },
                                    onSuccess: function(transaction) {
                                        handleSuccess(transaction.reference || res.booking_reference);
                                    },
                                    onCancel: handleCancel
                                });
                                openedV2 = true;
                            }
                        }
                    } catch (e) {
                        console.warn("Paystack v2 modal error:", e);
                    }

                    if (!openedV2) {
                        const handler = PaystackPop.setup({
                            key: res.public_key,
                            email: res.email,
                            amount: res.amount_subunits,
                            currency: res.currency || 'KES',
                            ref: res.booking_reference,
                            metadata: { custom_fields: customFields },
                            callback: function(paymentResponse) {
                                handleSuccess(paymentResponse.reference || res.booking_reference);
                            },
                            onClose: handleCancel
                        });
                        handler.openIframe();
                    }
                } else {
                    alert(res.message || 'Error initiating booking. Please try again.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                }
            } catch (err) {
                console.error(err);
                alert('Connection error occurred while processing booking. Please try again.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        });

        async function verifyPaystackTransaction(reference, bookingRef, token) {
            try {
                const response = await fetch('api/verify_paystack_payment.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        reference: reference,
                        booking_reference: bookingRef,
                        token: token
                    })
                });

                const data = await response.json();

                if (data.status === 'success') {
                    document.getElementById('modalSpinner').style.display = 'none';
                    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-check-circle text-success"></i> Payment Confirmed!';
                    document.getElementById('modalBody').innerText = 'Thank you! Your payment was successful. Redirecting to your official event pass...';
                    setTimeout(() => {
                        window.location.href = data.redirect_url;
                    }, 1200);
                } else {
                    document.getElementById('modalSpinner').style.display = 'none';
                    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-exclamation-triangle text-warning"></i> Verification Processing';
                    document.getElementById('modalBody').innerText = data.message || 'Payment received! Finalizing ticket confirmation...';
                    const actionBtn = document.getElementById('modalActionBtn');
                    actionBtn.style.display = 'inline-block';
                    actionBtn.innerText = 'View Ticket Pass';
                    actionBtn.onclick = function() {
                        window.location.href = `ticket-pass.php?ref=${encodeURIComponent(bookingRef)}&token=${encodeURIComponent(token)}`;
                    };
                }
            } catch (err) {
                console.error(err);
                document.getElementById('modalSpinner').style.display = 'none';
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-info-circle text-primary"></i> Processing Complete';
                document.getElementById('modalBody').innerText = 'Your payment was processed by Paystack. Click below to view your digital ticket pass.';
                const actionBtn = document.getElementById('modalActionBtn');
                actionBtn.style.display = 'inline-block';
                actionBtn.innerText = 'Open My Ticket Pass';
                actionBtn.onclick = function() {
                    window.location.href = `ticket-pass.php?ref=${encodeURIComponent(bookingRef)}&token=${encodeURIComponent(token)}`;
                };
            }
        }
    </script>
</body>
</html>
