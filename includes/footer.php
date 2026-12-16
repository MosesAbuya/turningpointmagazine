<style>
/* ---
START: Nivora + Aeline Architectural Footer
Palette: Deep Blue (#1B3B6F), Terracotta (#C84B31), African Green (#1F7A52),
         Golden Yellow (#E5A93B), Warm Cream (#FAF6EF)
--- */
:root {
    --tp-terracotta: #C84B31;
    --tp-deep-blue: #1B3B6F;
    --tp-deep-blue-dark: #12284C;
    --tp-african-green: #1F7A52;
    --tp-golden-yellow: #E5A93B;
    --tp-warm-cream: #FAF6EF;
}

footer.footer {
    padding: 16px 12px 14px;
    background: transparent;
}

.tp-footer-shell {
    position: relative;
    max-width: 1400px;
    margin: 0 auto;
    border-radius: 30px;
    overflow: hidden;
    background:
        radial-gradient(circle at 86% 14%, rgba(200, 75, 49, 0.24) 0%, rgba(200, 75, 49, 0) 42%),
        radial-gradient(circle at 12% 76%, rgba(31, 122, 82, 0.22) 0%, rgba(31, 122, 82, 0) 46%),
        linear-gradient(160deg, #1B3B6F 0%, #0E2040 100%);
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 24px 60px rgba(27, 59, 111, 0.2);
    box-sizing: border-box;
}

/* Nivora-style curved top notch banner inside footer */
.tp-footer-banner {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    padding: 40px 40px 32px;
    border-bottom: 1px solid rgba(250, 246, 239, 0.12);
    flex-wrap: wrap;
}

.tp-footer-banner-title {
    margin: 0;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: clamp(1.5rem, 2.8vw, 2.3rem);
    font-weight: 800;
    color: var(--tp-warm-cream);
    letter-spacing: -0.02em;
}

.tp-footer-banner-title em {
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-weight: 600;
    color: var(--tp-golden-yellow);
}

.tp-footer-cta {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    border-radius: 999px;
    background: var(--tp-warm-cream);
    color: var(--tp-deep-blue);
    text-decoration: none;
    font-weight: 700;
    font-size: 0.9rem;
    transition: background-color 0.2s ease, transform 0.2s ease;
}

.tp-footer-cta:hover {
    background: var(--tp-golden-yellow);
    color: var(--tp-deep-blue);
    transform: translateY(-2px);
}

/* Giant subtle background wordmark */
.tp-footer-watermark {
    position: absolute;
    left: 50%;
    bottom: 24px;
    transform: translateX(-50%);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 800;
    font-size: clamp(3.4rem, 11vw, 9.5rem);
    line-height: 0.85;
    letter-spacing: -0.04em;
    color: rgba(250, 246, 239, 0.04);
    white-space: nowrap;
    pointer-events: none;
    user-select: none;
}

/* 1. Main Footer Grid */
.footer-main {
    position: relative;
    z-index: 2;
    padding: 40px 40px 36px;
    box-sizing: border-box;
}

.footer-grid {
    display: grid;
    grid-template-columns: 1.8fr 1fr 1fr 1fr;
    gap: 32px;
    max-width: 1240px;
    margin: 0 auto;
}

.footer-column h3 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.82rem;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--tp-golden-yellow);
    margin: 0 0 16px;
}

.footer-about .logo {
    font-family: 'florania', sans-serif;
    font-size: 2.35rem;
    color: var(--tp-warm-cream);
    line-height: 1;
    margin: 0;
    text-transform: none;
    letter-spacing: 0;
}

.footer-about .punchline {
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-size: 1.15rem;
    color: var(--tp-golden-yellow);
    margin: 6px 0 12px 0;
}

.footer-about p {
    font-size: 0.88rem;
    color: rgba(250, 246, 239, 0.78);
    line-height: 1.65;
    max-width: 360px;
}

.footer-links .menu {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.footer-links .menu__item {
    margin: 0;
}

.footer-links .menu__link {
    display: inline-block;
    text-decoration: none;
    color: rgba(250, 246, 239, 0.84);
    font-weight: 500;
    font-size: 0.88rem;
    transition: color 0.2s ease, transform 0.2s ease;
}

.footer-links .menu__link:hover {
    color: var(--tp-golden-yellow);
    transform: translateX(4px);
}

.footer-social .fsocial-icon {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.footer-social .social-icon__link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background-color: rgba(250, 246, 239, 0.12);
    border: 1px solid rgba(250, 246, 239, 0.22);
    color: var(--tp-warm-cream);
    font-size: 1.05rem;
    text-decoration: none;
    transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
}

.footer-social .social-icon__link:hover {
    background-color: var(--tp-terracotta);
    border-color: var(--tp-terracotta);
    color: #ffffff;
    transform: translateY(-2px);
}

/* 3. Sub-Footer (Copyright Bar) */
.footer-sub {
    position: relative;
    z-index: 2;
    background-color: rgba(9, 21, 44, 0.55);
    color: rgba(250, 246, 239, 0.72);
    padding: 18px 28px;
    text-align: center;
    font-size: 0.8rem;
    border-top: 1px solid rgba(250, 246, 239, 0.1);
    box-sizing: border-box;
}

.footer-sub p {
    margin: 4px 0;
    line-height: 1.5;
}

.footer-sub a {
    color: var(--tp-golden-yellow);
    text-decoration: none;
    font-weight: 600;
}

.footer-sub a:hover {
    color: var(--tp-warm-cream);
    text-decoration: underline;
}

@media (max-width: 992px) {
    .footer-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    footer.footer {
        padding: 8px 6px 10px;
    }

    .tp-footer-shell {
        border-radius: 22px;
    }

    .tp-footer-banner {
        padding: 28px 20px 22px;
        flex-direction: column;
        align-items: flex-start;
    }

    .footer-main {
        padding: 28px 20px 24px;
    }

    .footer-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .footer-sub {
        padding: 16px 14px;
    }
}
</style>

<footer class="footer">
    <div class="tp-footer-shell">
        <div class="tp-footer-watermark" aria-hidden="true">TURNING POINT</div>

        <div class="tp-footer-banner">
            <h2 class="tp-footer-banner-title">Read &amp; Share Stories <em>Transforming Everyday</em></h2>
            <a href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>story" class="tp-footer-cta">
                <span>Contribute a Story</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="footer-main">
            <div class="footer-grid">
                <div class="footer-column footer-about">
                    <h3 class="logo">Turning Point</h3>
                    <p class="punchline">Transforming Everyday</p>
                    <p>Amplifying grassroots voices and celebrating stories of positive change across Africa.</p>
                </div>

                <div class="footer-column footer-links">
                    <h3>Explore</h3>
                    <ul class="menu">
                        <li class="menu__item"><a class="menu__link" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>index.php">Home</a></li>
                        <li class="menu__item"><a class="menu__link" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>about.php">About</a></li>
                        <li class="menu__item"><a class="menu__link" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>spotlight">Spotlight</a></li>
                        <li class="menu__item"><a class="menu__link" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>awards">Awards</a></li>
                        <li class="menu__item"><a class="menu__link" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>directories">Directories</a></li>
                    </ul>
                </div>

                <div class="footer-column footer-links">
                    <h3>Publications &amp; Legal</h3>
                    <ul class="menu">
                        <li class="menu__item"><a class="menu__link" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>index.php#tp-collection">Magazine Library</a></li>
                        <li class="menu__item"><a class="menu__link" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>shop">Print Shop</a></li>
                        <li class="menu__item"><a class="menu__link" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>index.php#subscribe">Subscribe</a></li>
                        <li class="menu__item"><a class="menu__link" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>privacy.php">Privacy Policy</a></li>
                        <li class="menu__item"><a class="menu__link" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>terms.php">Terms &amp; Conditions</a></li>
                    </ul>
                </div>

                <div class="footer-column footer-social">
                    <h3>Follow Us</h3>
                    <ul class="fsocial-icon">
                        <li class="social-icon__item"><a class="social-icon__link" href="https://www.facebook.com/turningpointmag" target="_blank" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a></li>
                        <li class="social-icon__item"><a class="social-icon__link" href="https://twitter.com/turningpointmag" target="_blank" aria-label="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a></li>
                        <li class="social-icon__item"><a class="social-icon__link" href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>contact.php" aria-label="Contact Us">
                                <i class="fas fa-envelope"></i>
                            </a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-sub">
            <p>&copy;2024 Copyright Turningpoint &amp; Malshe Media&trade; | All Rights Reserved</p>
            <p>
                Malshe Media is a licensed Data Controller <b>(Serial No. 03323, ID: 454-5788-A9FE)</b> under Kenya's Data
                Protection laws.
                <a href="<?= defined('BASE_URL') ? BASE_URL : '/turningpoint/' ?>about#licencing">Learn More</a>
            </p>
            <p><a href="https://www.mmtechpro.co.ke" target="_blank" rel="noopener">2025&copy; Designed By MM Techpro</a></p>
        </div>
    </div>
</footer>



<!-- Hidden Google Translate Element -->
<div id="google_translate_element"></div>
<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: 'en',
    includedLanguages: 'en,fr,de,es,it,zh-CN,ar,pt,ja,ru,nl,sv,sw', // Added sw (Swahili) since it's an African magazine
    layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
    autoDisplay: false
  }, 'google_translate_element');
}
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<script type="text/javascript">
function setLanguage(langCode) {
    var domain = location.hostname;
    var rootDomain = domain.replace(/^www\./, '');
    
    // Try to cover all possible domains where Google Translate might have dropped a cookie
    var domains = [
        '', 
        '.' + domain, 
        '.' + rootDomain, 
        domain, 
        rootDomain
    ];
    
    if (langCode === 'en') { 
      // Fallback: clear cookies to reset to default English
      domains.forEach(function(d) {
          var domainStr = d ? '; domain=' + d : '';
          document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/' + domainStr;
      });
    } else {
      // Set the cookie for the selected language
      domains.forEach(function(d) {
          var domainStr = d ? '; domain=' + d : '';
          document.cookie = 'googtrans=/en/' + langCode + '; path=/' + domainStr;
      });
    }
    
    // Reload the page to apply the translation
    location.reload();
}

document.addEventListener('DOMContentLoaded', function() {
  var cookieMatch = document.cookie.match(/googtrans=\/en\/([a-z\-]+)/);
  if (cookieMatch && cookieMatch[1]) {
    var activeLang = cookieMatch[1];
    
    // Sync all language dropdowns on the page
    var selects = document.querySelectorAll('.custom-lang-select');
    selects.forEach(function(selectElement) {
        selectElement.value = activeLang;
    });
  }
});
</script>


<!-- Unified Search Modal -->
<div id="tp-search-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:999999; align-items:center; justify-content:center; flex-direction:column;">
    <div style="width:90%; max-width:600px; position:relative;">
        <input type="text" id="tp-modal-search-input" placeholder="Search..." style="width:100%; padding:15px 20px; font-size:18px; border-radius:30px; border:none; outline:none; box-shadow:0 4px 15px rgba(0,0,0,0.2);">
        <button onclick="document.getElementById('tp-search-modal').style.display='none'" style="position:absolute; right:15px; top:12px; background:none; border:none; font-size:24px; color:#555; cursor:pointer;">&times;</button>
        <div id="tp-modal-search-results" class="tp-search-results-dropdown" style="width:100%; top:60px; position:absolute; background:white; z-index:1000; border-radius:10px; overflow:hidden;"></div>
    </div>
</div>


<script type="text/javascript">
document.addEventListener("DOMContentLoaded", function() {
    // --- AJAX Search Function ---
    function initSearch(inputId, resultsId) {
        const searchInput = document.getElementById(inputId);
        const searchResultsContainer = document.getElementById(resultsId);
        if (!searchInput) return;
        
        // Use BASE_URL correctly for AJAX requests
        const basePath = typeof BASE_URL !== "undefined" ? BASE_URL : "/turningpoint/";

        searchInput.addEventListener("input", function() {
            const searchTerm = this.value.trim();
            if (searchTerm.length > 0) {
                fetchSearchResults(searchTerm, searchResultsContainer, basePath);
            } else {
                searchResultsContainer.innerHTML = "";
                searchResultsContainer.style.display = "none";
            }
        });
        document.addEventListener("click", function(e) {
            if (searchResultsContainer) {
                const isClickInside = searchInput.contains(e.target) || searchResultsContainer.contains(e.target);
                if (!isClickInside) {
                    searchResultsContainer.style.display = "none";
                }
            }
        });
    }

    function fetchSearchResults(searchTerm, resultsContainer, basePath) {
        const xhr = new XMLHttpRequest();
        xhr.open("GET", basePath + "search.php?query=" + encodeURIComponent(searchTerm), true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                try {
                    const results = JSON.parse(xhr.responseText);
                    displaySearchResults(results, resultsContainer, basePath);
                } catch (e) {
                    console.error("Error parsing search results:", e, xhr.responseText);
                }
            } else {
                console.error("Error with AJAX request:", xhr.status);
            }
        };
        xhr.send();
    }

    function displaySearchResults(results, resultsContainer, basePath) {
        resultsContainer.innerHTML = "";
        const limitedResults = results.slice(0, 10);
        if (limitedResults.length > 0) {
            resultsContainer.style.display = "block";
            limitedResults.forEach(result => {
                const div = document.createElement("div");
                div.classList.add("tp-search-item");
                div.style.padding = "10px";
                div.style.borderBottom = "1px solid #eee";
                div.style.cursor = "pointer";
                div.style.color = "#333";
                
                if (result.name) {
                    div.classList.add("tp-search-cat-result");
                    div.innerHTML = `<strong>Category:</strong> ${result.name}`;
                    div.addEventListener("click", () => window.location.href = basePath + `category/` + result.name.toLowerCase().replace(/ /g, "-"));
                } else {
                    div.classList.add("tp-search-art-result");
                    div.innerHTML = result.title;
                    div.addEventListener("click", () => window.location.href = basePath + `issue.php?id=${result.id}&edition_id=${result.edition_id}`);
                }
                
                div.addEventListener("mouseenter", () => div.style.backgroundColor = "#f9f9f9");
                div.addEventListener("mouseleave", () => div.style.backgroundColor = "transparent");
                
                resultsContainer.appendChild(div);
            });
        } else {
            resultsContainer.style.display = "none";
        }
    }
    
    initSearch("tp-modal-search-input", "tp-modal-search-results");
});
</script>


<style type="text/css">
/* Guaranteed override for Google Translate Banner */
iframe.goog-te-banner-frame { display: none !important; }
iframe.skiptranslate { display: none !important; visibility: hidden !important; }
.goog-te-balloon-frame { display: none !important; }
body { top: 0px !important; position: static !important; min-height: 100vh !important; }
.VIpgJd-ZVi9od-ORHb-OEVmcd, .VIpgJd-ZVi9od-aZ2wEe-wOHMyf { display: none !important; }
</style>

