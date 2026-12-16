<?php
include_once('connection2.php');

$baseUrl = defined('BASE_URL') ? BASE_URL : '/turningpoint/';

$pdo_nav = connect();
$categories_nav = [];
$subcategories_by_cat = [];
$latest_edition = null;

try {
    $categoriesStmt = $pdo_nav->query("SELECT id, name FROM categories ORDER BY id ASC");
    $categories_nav = $categoriesStmt->fetchAll(PDO::FETCH_ASSOC);

    $subStmt = $pdo_nav->query("SELECT id, category_id, name FROM sub_category ORDER BY id ASC");
    foreach ($subStmt->fetchAll(PDO::FETCH_ASSOC) as $sub) {
        $subcategories_by_cat[$sub['category_id']][] = $sub;
    }
} catch (PDOException $e) {
    // Fail gracefully if categories table is unavailable
}

try {
    $edStmt = $pdo_nav->query("SELECT id, front_page_image, edition_name, price FROM editions ORDER BY id DESC LIMIT 1");
    $latest_edition = $edStmt->fetch(PDO::FETCH_ASSOC) ?: null;
} catch (PDOException $e) {
    $latest_edition = null;
}

closeConnection($pdo_nav);
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<link rel="stylesheet" href="<?= $baseUrl ?>includes/new-navbar.css?v=<?= @filemtime(__DIR__ . '/new-navbar.css') ?: '2' ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Non-sticky LHS Logo Header (scrolls away naturally) -->
<header class="tp-top-logo-header" id="tp-top-logo-header">
    <div class="tp-nav-logo">
        <a href="<?= $baseUrl ?>" aria-label="Turning Point Home">
            <h1 class="tp-logo-text">Turning Point</h1>
        </a>
        <!-- SEASONAL HOLIDAY DECORATION (Temporary) -->
        <iframe
            class="tp-nav-holiday-lottie"
            data-holiday-src="https://lottie.host/embed/19ef49ab-dac6-4d0e-b306-fea9de85de4f/68lD3c0YHO.lottie"
            title=""
            aria-hidden="true"
            loading="lazy"
            tabindex="-1"
        ></iframe>
    </div>
</header>

<!-- Sticky Floating RHS Mega Menu Trigger -->
<button
    type="button"
    class="tp-floating-menu-btn"
    id="tp-mega-toggle-btn"
    aria-label="Open navigation menu"
    aria-expanded="false"
    aria-controls="tp-mega-menu"
>
    <span class="tp-btn-bars" aria-hidden="true">
        <span></span>
        <span></span>
        <span></span>
    </span>
    <span class="tp-btn-label">Menu</span>
</button>

<!-- Mega Menu Backdrop -->
<div class="tp-mega-backdrop" id="tp-mega-backdrop" aria-hidden="true"></div>

<!-- Mega Menu Panel -->
<nav class="tp-mega-menu" id="tp-mega-menu" aria-label="Primary Navigation" aria-hidden="true">
    <!-- Top Utility Strip -->
    <div class="tp-mega-utility">
        <div class="tp-mega-utility-left">
            <!-- SEASONAL HOLIDAY DECORATION (Temporary) -->
            <iframe
                class="tp-mega-holiday-lottie"
                data-holiday-src="https://lottie.host/embed/3f5785c2-7ee5-4e02-ab87-70b8a5b40e05/hft2A87bp4.lottie"
                title=""
                aria-hidden="true"
                loading="lazy"
                tabindex="-1"
            ></iframe>
            <span>Africa's News &amp; Culture &middot; Amplifying Grassroots Voices</span>
        </div>
        <div class="tp-mega-utility-links">
            <a href="<?= $baseUrl ?>directories">Directories</a>
            <a href="<?= $baseUrl ?>spotlight">Spotlight</a>
            <a href="<?= $baseUrl ?>awards">Awards</a>
            <a href="<?= $baseUrl ?>contact">Contact</a>
            <a href="<?= $baseUrl ?>#subscribe" class="tp-mega-close-trigger">Subscribe</a>
        </div>
    </div>

    <!-- Header Row: Logo + Search + Actions -->
    <div class="tp-mega-header">
        <a href="<?= $baseUrl ?>" class="tp-mega-brand" aria-label="Turning Point Home">
            <span class="tp-logo-text tp-mega-logo-text">Turning Point</span>
        </a>

        <form class="tp-mega-search-form" id="tp-mega-search-form" onsubmit="return false;">
            <input
                type="search"
                id="tp-mega-search-input"
                class="tp-mega-search-input"
                placeholder="Search articles, categories, stories..."
                aria-label="Search Turning Point"
                autocomplete="off"
            >
            <button type="submit" class="tp-mega-search-submit" aria-label="Open search">
                <i class="fas fa-search"></i>
            </button>
        </form>

        <div class="tp-mega-actions">
            <select
                class="custom-lang-select tp-mega-lang-select"
                onchange="setLanguage(this.value)"
                title="Translate Website"
                aria-label="Select language"
            >
                <option value="en">🇬🇧 EN</option>
                <option value="fr">🇫🇷 FR</option>
                <option value="de">🇩🇪 DE</option>
                <option value="es">🇪🇸 ES</option>
                <option value="pt">🇵🇹 PT</option>
                <option value="zh-CN">🇨🇳 ZH</option>
                <option value="ar">🇸🇦 AR</option>
                <option value="sw">🇰🇪 SW</option>
            </select>

            <a href="<?= $baseUrl ?>shop" target="_blank" class="tp-mega-icon-link" title="Shop" aria-label="Turning Point Shop">
                <i class="fas fa-shopping-bag"></i>
                <span>Shop</span>
            </a>
        </div>
    </div>

    <!-- Tab Bar (Longacres-inspired underline tabs) -->
    <div class="tp-mega-tabs" role="tablist" aria-label="Menu sections">
        <button type="button" class="tp-mega-tab is-active" data-tab="all" role="tab" aria-selected="true">All Menu</button>
        <button type="button" class="tp-mega-tab" data-tab="categories" role="tab" aria-selected="false">Categories</button>
        <button type="button" class="tp-mega-tab" data-tab="explore" role="tab" aria-selected="false">Magazine &amp; Events</button>
        <button type="button" class="tp-mega-tab" data-tab="community" role="tab" aria-selected="false">Community</button>
        <a href="<?= $baseUrl ?>leadership-dinner-2026.php" class="tp-mega-tab tp-mega-tab-accent">Dinner 2026</a>
        <a href="<?= $baseUrl ?>shop" target="_blank" class="tp-mega-tab tp-mega-tab-accent">Shop</a>
    </div>

    <!-- Mega Menu Content Grid -->
    <div class="tp-mega-body">
        <div class="tp-mega-left">
            <div class="tp-mega-primary-row">
                <!-- Core Pages -->
                <div class="tp-mega-group tp-mega-group-compact" data-group="explore community">
                    <h3 class="tp-mega-group-title">Explore</h3>
                    <ul class="tp-mega-links tp-mega-links-2col">
                        <li><a href="<?= $baseUrl ?>">Home</a></li>
                        <li><a id="dinner2026" href="<?= $baseUrl ?>leadership-dinner-2026.php">Dinner 2026</a></li>
                        <li><a id="directories" href="<?= $baseUrl ?>directories">Directories</a></li>
                        <li><a id="spotlight" href="<?= $baseUrl ?>spotlight">Spotlight</a></li>
                        <li><a id="awards" href="<?= $baseUrl ?>awards">Awards</a></li>
                    </ul>
                </div>

                <!-- Community & Actions -->
                <div class="tp-mega-group tp-mega-group-compact" data-group="community">
                    <h3 class="tp-mega-group-title">Turning Point</h3>
                    <ul class="tp-mega-links tp-mega-links-2col">
                        <li><a id="about" href="<?= $baseUrl ?>about">About</a></li>
                        <li><a id="story" href="<?= $baseUrl ?>story">Contribute</a></li>
                        <li><a id="subscribe" href="<?= $baseUrl ?>#subscribe" class="tp-mega-close-trigger">Subscribe</a></li>
                        <li><a id="contact" href="<?= $baseUrl ?>contact">Contact</a></li>
                        <li><a id="shop" href="<?= $baseUrl ?>shop" target="_blank">Shop <i class="fas fa-external-link-alt tp-ext-icon"></i></a></li>
                    </ul>
                </div>
            </div>

            <!-- Dynamic Categories (Collapsed by Default: 2 Subcategories + View All on Open) -->
            <?php if (!empty($categories_nav)): ?>
                <div class="tp-mega-columns">
                    <?php foreach ($categories_nav as $cat): ?>
                        <?php
                        $subs = $subcategories_by_cat[$cat['id']] ?? [];
                        $previewSubs = array_slice($subs, 0, 2);
                        $catUrl = $baseUrl . 'category/' . generate_slug($cat['name']);
                        ?>
                        <div class="tp-mega-group tp-mega-collapsible" data-group="categories">
                            <button type="button" class="tp-cat-toggle" aria-expanded="false">
                                <span class="tp-cat-name"><?= htmlspecialchars($cat['name']) ?></span>
                                <i class="fas fa-chevron-down tp-cat-chevron" aria-hidden="true"></i>
                            </button>
                            <div class="tp-cat-panel" hidden>
                                <ul class="tp-mega-links">
                                    <?php foreach ($previewSubs as $sub): ?>
                                        <li>
                                            <a href="<?= $catUrl ?>?sub_category_id=<?= htmlspecialchars($sub['id']) ?>">
                                                <?= htmlspecialchars($sub['name']) ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                    <li class="tp-cat-view-all">
                                        <a href="<?= $catUrl ?>">
                                            View all <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right-hand Featured Promo Card (matches inspiration) -->
        <aside class="tp-mega-featured">
            <?php if ($latest_edition): ?>
                <div class="tp-featured-card">
                    <div class="tp-featured-media">
                        <span class="tp-featured-badge">LATEST ISSUE</span>
                        <a href="<?= $baseUrl ?>edition/<?= generate_slug($latest_edition['edition_name']) ?>" target="_blank">
                            <img
                                loading="lazy"
                                src="<?= $baseUrl ?>admin/<?= htmlspecialchars($latest_edition['front_page_image']) ?>"
                                alt="<?= htmlspecialchars($latest_edition['edition_name']) ?>"
                            >
                        </a>
                    </div>
                    <div class="tp-featured-info">
                        <p class="tp-featured-title"><?= htmlspecialchars($latest_edition['edition_name']) ?></p>
                        <?php if (!empty($latest_edition['price'])): ?>
                            <p class="tp-featured-meta">KES <?= htmlspecialchars(number_format((float)$latest_edition['price'])) ?></p>
                        <?php endif; ?>
                        <a
                            href="<?= $baseUrl ?>shop/index.php?edition_id=<?= htmlspecialchars($latest_edition['id']) ?>"
                            class="tp-featured-cta"
                        >
                            <i class="fas fa-shopping-cart"></i> Order Print Copy
                        </a>
                        <a
                            href="<?= $baseUrl ?>edition/<?= generate_slug($latest_edition['edition_name']) ?>"
                            target="_blank"
                            class="tp-featured-secondary"
                        >
                            Read Digital Edition <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="tp-featured-card">
                    <div class="tp-featured-info">
                        <span class="tp-featured-badge tp-featured-badge-inline">FEATURED EVENT</span>
                        <p class="tp-featured-title">Leadership Dinner 2026</p>
                        <p class="tp-featured-meta">Join changemakers, leaders &amp; storytellers across Africa.</p>
                        <a href="<?= $baseUrl ?>leadership-dinner-2026.php" class="tp-featured-cta">
                            Explore Event <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</nav>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const toggleBtn = document.getElementById("tp-mega-toggle-btn");
    const megaMenu = document.getElementById("tp-mega-menu");
    const backdrop = document.getElementById("tp-mega-backdrop");
    const btnLabel = toggleBtn ? toggleBtn.querySelector(".tp-btn-label") : null;
    const tabs = document.querySelectorAll(".tp-mega-tab[data-tab]");
    const groups = document.querySelectorAll(".tp-mega-group[data-group]");
    const searchForm = document.getElementById("tp-mega-search-form");
    const searchInput = document.getElementById("tp-mega-search-input");

    if (!toggleBtn || !megaMenu || !backdrop) return;

    function loadHolidayLotties(scope) {
        scope.querySelectorAll("iframe[data-holiday-src]").forEach(function(frame) {
            if (!frame.getAttribute("src")) {
                frame.setAttribute("src", frame.getAttribute("data-holiday-src"));
                frame.addEventListener("load", function() {
                    frame.classList.add("is-ready");
                }, { once: true });
            }
        });
    }

    function setMenuOpen(isOpen) {
        megaMenu.classList.toggle("is-open", isOpen);
        backdrop.classList.toggle("is-open", isOpen);
        toggleBtn.classList.toggle("is-open", isOpen);
        toggleBtn.setAttribute("aria-expanded", String(isOpen));
        toggleBtn.setAttribute("aria-label", isOpen ? "Close navigation menu" : "Open navigation menu");
        megaMenu.setAttribute("aria-hidden", String(!isOpen));
        if (btnLabel) btnLabel.textContent = isOpen ? "Close" : "Menu";
        document.body.classList.toggle("tp-mega-open", isOpen);
        if (isOpen) loadHolidayLotties(megaMenu);
    }

    // Lazy-load navbar seasonal badge once browser is idle
    const navHeader = document.getElementById("tp-top-logo-header");
    if (navHeader) {
        const scheduleNavLottie = function() { loadHolidayLotties(navHeader); };
        if ("requestIdleCallback" in window) {
            requestIdleCallback(scheduleNavLottie, { timeout: 1800 });
        } else {
            setTimeout(scheduleNavLottie, 600);
        }
    }

    toggleBtn.addEventListener("click", function() {
        setMenuOpen(!megaMenu.classList.contains("is-open"));
    });

    backdrop.addEventListener("click", function() {
        setMenuOpen(false);
    });

    document.addEventListener("keydown", function(e) {
        if (e.key === "Escape" && megaMenu.classList.contains("is-open")) {
            setMenuOpen(false);
            toggleBtn.focus();
        }
    });

    // Close menu on same-page anchor links (e.g. #subscribe)
    megaMenu.querySelectorAll(".tp-mega-close-trigger").forEach(function(link) {
        link.addEventListener("click", function() {
            setMenuOpen(false);
        });
    });

    // Tab filtering
    tabs.forEach(function(tab) {
        tab.addEventListener("click", function() {
            const target = this.getAttribute("data-tab");
            tabs.forEach(function(t) {
                t.classList.remove("is-active");
                t.setAttribute("aria-selected", "false");
            });
            this.classList.add("is-active");
            this.setAttribute("aria-selected", "true");

            groups.forEach(function(group) {
                const groupKeys = (group.getAttribute("data-group") || "").split(" ");
                if (target === "all" || groupKeys.includes(target)) {
                    group.classList.remove("is-hidden");
                } else {
                    group.classList.add("is-hidden");
                }
            });

            if (primaryRow) {
                const visiblePrimary = primaryRow.querySelectorAll(".tp-mega-group:not(.is-hidden)").length;
                primaryRow.classList.toggle("is-hidden", visiblePrimary === 0);
            }
        });
    });

    const primaryRow = megaMenu.querySelector(".tp-mega-primary-row");

    // Collapsible category cards (accordion: keeps mega menu compact)
    const collapsibles = megaMenu.querySelectorAll(".tp-mega-collapsible");
    collapsibles.forEach(function(card) {
        const btn = card.querySelector(".tp-cat-toggle");
        const panel = card.querySelector(".tp-cat-panel");
        if (!btn || !panel) return;

        btn.addEventListener("click", function() {
            const willOpen = !card.classList.contains("is-open");

            collapsibles.forEach(function(other) {
                if (other !== card) {
                    other.classList.remove("is-open");
                    const ob = other.querySelector(".tp-cat-toggle");
                    const op = other.querySelector(".tp-cat-panel");
                    if (ob) ob.setAttribute("aria-expanded", "false");
                    if (op) op.hidden = true;
                }
            });

            card.classList.toggle("is-open", willOpen);
            btn.setAttribute("aria-expanded", String(willOpen));
            panel.hidden = !willOpen;
        });
    });

    // Highlight active page link
    const currentPath = window.location.pathname.split("/").pop();
    if (currentPath && currentPath !== "index.php") {
        megaMenu.querySelectorAll(".tp-mega-links a, .tp-mega-utility-links a").forEach(function(link) {
            const href = link.getAttribute("href") || "";
            const linkPath = href.split("/").pop().split("#")[0].split("?")[0];
            if (linkPath && linkPath === currentPath) {
                link.classList.add("tp-active-link");
            }
        });
    }

    // Bridge mega menu search bar to unified search modal in footer.php
    function launchSearchModal() {
        const modal = document.getElementById("tp-search-modal");
        const modalInput = document.getElementById("tp-modal-search-input");
        if (!modal || !modalInput) return;
        const val = searchInput ? searchInput.value.trim() : "";
        setMenuOpen(false);
        modal.style.display = "flex";
        modalInput.value = val;
        modalInput.focus();
        if (val.length > 0) {
            modalInput.dispatchEvent(new Event("input", { bubbles: true }));
        }
    }

    if (searchForm) {
        searchForm.addEventListener("submit", function(e) {
            e.preventDefault();
            launchSearchModal();
        });
    }
    if (searchInput) {
        searchInput.addEventListener("focus", launchSearchModal);
    }
});
</script>
