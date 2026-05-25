<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Œufs Fermiers Beldi — Ferme Beldi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,600&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&family=Amiri:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/global.css">
    <link rel="stylesheet" href="./assets/css/detail.css">
   
</head>

<body class="ferme-beldi-detail-page">

    <div id="cur"></div>
    <div id="curR"></div>

    <?php include __DIR__ . '/./assets/inc/header.php'; ?>

    <!-- ════ BREADCRUMB ══════════════════════════════════════ -->
    <div class="breadcrumb">
        <a href="ferme-beldi-products.php">Nos Produits</a>
        <span class="bc-sep">/</span>
        <span id="bc-cat" class="bc-sep">Œufs Fermiers</span>
        <span class="bc-sep">/</span>
        <span class="bc-current" id="bc-name">Plateau d'Œufs Fermiers Beldi</span>
    </div>

    <!-- ════ PRODUCT SWITCHER ════════════════════════════════ -->
    <div class="prod-switcher" id="prodSwitcher">
        <button class="ps-item active" data-idx="0" onclick="switchProduct(0)">01 · Œufs Fermiers</button>
        <button class="ps-item" data-idx="1" onclick="switchProduct(1)">02 · Lait Frais</button>
        <button class="ps-item" data-idx="2" onclick="switchProduct(2)">03 · Fromage Beldi</button>
        <button class="ps-item" data-idx="3" onclick="switchProduct(3)">04 · Yaourt Naturel</button>
        <button class="ps-item" data-idx="4" onclick="switchProduct(4)">05 · Pack Famille</button>
    </div>

    <!-- ════ MAIN DETAIL ════════════════════════════════════ -->
    <div class="detail-wrap">

        <!-- ── LEFT: Images ── -->
        <div class="col-imgs">
            <div class="main-img-wrap" id="mainImgWrap">
                <div class="main-img-bg bg-egg" id="mainImgBg"></div>
                <img id="mainImg"
                    src="https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?w=1200&q=85&fit=crop"
                    alt="Œufs Fermiers Beldi" onerror="this.style.opacity=0">
                <div class="img-top-bar">
                    <div class="img-badge" id="imgBadge" style="background:rgba(200,144,26,.85)">★ Le plus demandé</div>
                    <button class="img-share" onclick="showToast('Partage','Lien copié dans le presse-papier !')">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="18" cy="5" r="3" />
                            <circle cx="6" cy="12" r="3" />
                            <circle cx="18" cy="19" r="3" />
                            <line x1="8.59" y1="13.51" x2="15.42" y2="17.49" />
                            <line x1="15.41" y1="6.51" x2="8.59" y2="10.49" />
                        </svg>
                    </button>
                </div>
                <div class="img-zoom-hint">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35M11 8v6M8 11h6" />
                    </svg>
                    Survoler pour zoomer
                </div>
            </div>
            <div class="thumb-strip" id="thumbStrip">
                <!-- built by JS -->
            </div>
        </div>

        <!-- ── RIGHT: Info ── -->
        <div class="col-info">
            <div class="info-meta">
                <span class="prod-num-label" id="prodNum">01 / 05</span>
                <div class="prod-season" id="prodSeason">
                    <div class="season-dot"></div>
                    <span id="prodFresh">Ramassés ce matin à 5h</span>
                </div>
            </div>

            <p class="prod-arabic" id="prodArabic">بيض بلدي طازج</p>
            <h1 class="prod-title" id="prodTitle">
                Plateau d'Œufs<br><em>Fermiers Beldi</em>
            </h1>
            <p class="prod-unit-str" id="prodUnit">Plateau de 15 unités · Ramassés à l'aube</p>

            <div class="info-divider"></div>

            <!-- Rating -->
            <div class="rating-row">
                <div class="stars-wrap">
                    <span class="star-icon">★</span><span class="star-icon">★</span>
                    <span class="star-icon">★</span><span class="star-icon">★</span>
                    <span class="star-icon">★</span>
                </div>
                <span class="rating-score" id="prodRating">4.9</span>
                <span class="rating-count" id="prodReviews">(124 avis)</span>
                <div class="rating-divider"></div>
                <span class="verified-pill">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                    Vérifié WhatsApp
                </span>
            </div>

            <!-- Price -->
            <div class="price-block">
                <div>
                    <div class="price-main" id="prodPrice">25</div>
                    <div class="price-unit" id="prodPriceUnit">DH / plateau de 15 unités</div>
                </div>
                <div class="price-right" id="prodPriceRight">
                    <!-- savings shown for pack -->
                </div>
                <div class="freshness-chip">
                    <div class="season-dot"></div>
                    <span id="prodFresh2">En stock</span>
                </div>
            </div>

            <!-- Short description -->
            <p class="prod-description" id="prodDesc">
                Nos poules vivent en plein air sur 3 hectares de prairie. Chaque œuf est <strong>ramassé à la main à
                    5h00</strong>, inspecté à contre-jour et emballé le matin même. Le jaune d'un orange profond — signe
                indiscutable d'une alimentation saine.
            </p>

            <!-- Variants (for yaourt) -->
            <div class="variants-section" id="variantsSection" style="display:none">
                <p class="variants-label">Variante</p>
                <div class="variants-row" id="variantsRow"></div>
            </div>

            <!-- Trust grid -->
            <div class="trust-grid" id="trustGrid">
                <!-- built by JS -->
            </div>

            <!-- Order section -->
            <div class="order-section">
                <div class="qty-cart-row">
                    <div class="qty-control">
                        <button class="qty-btn" onclick="chQty(-1)">−</button>
                        <input class="qty-val" id="qtyVal" type="text" value="1" readonly>
                        <button class="qty-btn" onclick="chQty(1)">+</button>
                    </div>
                    <button class="btn-add-cart" id="btnAddCart" onclick="addFromPage()" style="background:#d4883c">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z" />
                            <line x1="3" y1="6" x2="21" y2="6" />
                            <path d="M16 10a4 4 0 01-8 0" />
                        </svg>
                        Ajouter au panier
                    </button>
                    <button class="btn-add-wishlist" id="btnWishlist" onclick="toggleWishlist(this)"
                        title="Ajouter aux favoris">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6">
                            <path
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                        </svg>
                    </button>
                </div>
                <button class="btn-wa-order">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                    </svg>
                    Commander directement par WhatsApp
                </button>
            </div>

            <!-- Delivery chips -->
            <div class="delivery-chips">
                <div class="d-chip">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <rect x="1" y="3" width="15" height="13" />
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                        <circle cx="5.5" cy="18.5" r="2.5" />
                        <circle cx="18.5" cy="18.5" r="2.5" />
                    </svg>
                    Livraison 24–48h
                </div>
                <div class="d-chip-sep"></div>
                <div class="d-chip">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <rect x="2" y="5" width="20" height="14" rx="2" />
                        <path d="M2 10h20" />
                    </svg>
                    Paiement à la livraison
                </div>
                <div class="d-chip-sep"></div>
                <div class="d-chip">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    </svg>
                    Satisfait ou remboursé
                </div>
                <div class="d-chip-sep"></div>
                <div class="d-chip">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4l3 3" />
                    </svg>
                    Commandé avant 14h → demain matin
                </div>
            </div>
        </div>
    </div>

    <!-- ════ TABS ════════════════════════════════════════════ -->
    <div class="tabs-section">
        <div class="tabs-nav">
            <button class="tab-btn active" onclick="switchTab(this,'desc')">Description</button>
            <button class="tab-btn" onclick="switchTab(this,'nutrition')">Valeurs nutritionnelles</button>
            <button class="tab-btn" onclick="switchTab(this,'reviews')">Avis clients</button>
            <button class="tab-btn" onclick="switchTab(this,'process')">Notre processus</button>
        </div>

        <!-- Description tab -->
        <div id="tab-desc" class="tab-content active">
            <div class="desc-grid">
                <div class="desc-text" id="tabDesc">
                    <p>Nos poules vivent en plein air sur 3 hectares de prairie verdoyante, loin de toute industrie.
                        Elles se nourrissent naturellement de grains biologiques, d'insectes et d'herbes fraîches selon
                        les saisons.</p>
                    <p>Chaque matin à 5h00, nos fermiers récoltent les œufs à la main, un par un. Chaque œuf est
                        <strong>inspecté à contre-jour</strong> pour détecter la moindre impureté avant d'être emballé
                        délicatement dans ses plateaux en carton recyclé.</p>
                    <p>Le jaune d'un orange profond et intense n'est pas un hasard — c'est le signe direct d'une
                        alimentation saine, riche en caroténoïdes naturels. Aucun colorant, aucun additif, aucun
                        antibiotique. Juste de la nature, du soin et du temps.</p>
                </div>
                <div class="desc-highlights" id="tabHighlights">
                    <div class="dh-item">
                        <div class="dh-icon">1</div>
                        <div>
                            <div class="dh-title">Élevage en plein air</div>
                            <div class="dh-desc">200 poules sur 3 hectares de prairie. Aucune cage, aucun stress. Des
                                animaux heureux produisent de meilleurs œufs.</div>
                        </div>
                    </div>
                    <div class="dh-item">
                        <div class="dh-icon">2</div>
                        <div>
                            <div class="dh-title">Récolte quotidienne à l'aube</div>
                            <div class="dh-desc">Chaque matin à 5h00, nos fermiers récoltent les œufs à la main. Livrés
                                le jour même ou le lendemain.</div>
                        </div>
                    </div>
                    <div class="dh-item">
                        <div class="dh-icon">3</div>
                        <div>
                            <div class="dh-title">Inspection individuelle</div>
                            <div class="dh-desc">Chaque œuf est inspecté à contre-jour avant emballage. Seul le meilleur
                                part chez vous.</div>
                        </div>
                    </div>
                    <div class="dh-item">
                        <div class="dh-icon">4</div>
                        <div>
                            <div class="dh-title">Zéro chimie, zéro compromis</div>
                            <div class="dh-desc">Aucun antibiotique, aucune hormone, aucun additif. Nos poules mangent
                                ce que la nature leur offre.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nutrition tab -->
        <div id="tab-nutrition" class="tab-content">
            <div class="nutrition-grid">
                <div>
                    <h3 class="nut-title" id="nutTitle">Valeurs nutritionnelles</h3>
                    <p class="nut-subtitle" id="nutSubtitle">Pour 100g (environ 2 œufs moyens)</p>
                    <table class="nut-table" id="nutTable">
                        <!-- built by JS -->
                    </table>
                </div>
                <div class="nut-bar-section">
                    <p class="nut-bar-title">Apports journaliers recommandés</p>
                    <div id="nutBars">
                        <!-- built by JS -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews tab -->
        <div id="tab-reviews" class="tab-content">
            <div class="reviews-header rv">
                <div class="reviews-score-big">
                    <div class="rsb-num" id="revScore">4.9</div>
                    <div class="rsb-stars">★★★★★</div>
                    <div class="rsb-count" id="revCount">124 avis vérifiés</div>
                </div>
                <div class="review-bars" id="revBars">
                    <!-- built by JS -->
                </div>
            </div>
            <div class="reviews-grid" id="revGrid">
                <!-- built by JS -->
            </div>
        </div>

        <!-- Process tab -->
        <div id="tab-process" class="tab-content">
            <div class="process-timeline" id="processSteps">
                <!-- built by JS -->
            </div>
        </div>
    </div>

    <!-- ════ MORE PRODUCTS ══════════════════════════════════ -->
    <div class="more-section">
        <div class="more-header rv">
            <h2 class="more-title">Vous aimerez <em>aussi</em></h2>
            <button class="more-link" onclick="location.href='ferme-beldi-products.php'">Tous nos produits →</button>
        </div>
        <div class="more-grid" id="moreGrid">
            <!-- built by JS -->
        </div>
    </div>

    <?php include __DIR__ . '/./assets/inc/footer.php'; ?>

    <div class="toast" id="toast">
        <div class="toast-title" id="toastTitle">Ajouté ✓</div>
        <div class="toast-body" id="toastBody"></div>
    </div>

    <script>
    /* ═══════════════════════════════
   PRODUCT DATA
═══════════════════════════════ */
    const PRODUCTS = [{
            id: 0,
            num: '01',
            name: "Plateau d'Œufs Fermiers Beldi",
            short: 'Œufs Fermiers',
            arabic: 'بيض بلدي طازج',
            unit: "Plateau de 15 unités · Ramassés à l'aube",
            price: '25',
            priceUnit: 'DH / plateau de 15 unités',
            badge: '★ Le plus demandé',
            badgeBg: 'rgba(212,136,60,.85)',
            accent: '#d4883c',
            bgClass: 'bg-egg',
            rating: '4.9',
            reviews: '124',
            fresh: "Ramassés ce matin à 5h",
            priceOld: null,
            priceSave: null,
            imgs: [
                'https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?w=1200&q=85&fit=crop',
                'https://images.unsplash.com/photo-1587486913049-53fc88980cfc?w=1200&q=85&fit=crop',
                'https://images.unsplash.com/photo-1559598467-f8b76c8155d0?w=1200&q=85&fit=crop',
            ],
            variants: null,
            trust: [{
                    ic: '🌿',
                    t: '100% sans antibiotiques ni hormones'
                },
                {
                    ic: '🐓',
                    t: "Poules élevées en plein air libre"
                },
                {
                    ic: '🕔',
                    t: "Ramassés à 5h · livrés avant midi"
                },
                {
                    ic: '✓',
                    t: 'Inspecté œuf par œuf à la main'
                },
            ],
            desc: `<p>Nos poules vivent en plein air sur 3 hectares de prairie verdoyante, loin de toute industrie. Elles se nourrissent naturellement de grains biologiques, d'insectes et d'herbes fraîches selon les saisons.</p>
<p>Chaque matin à 5h00, nos fermiers récoltent les œufs à la main, un par un. Chaque œuf est <strong>inspecté à contre-jour</strong> pour détecter la moindre impureté avant d'être emballé délicatement dans ses plateaux en carton recyclé.</p>
<p>Le jaune d'un orange profond et intense n'est pas un hasard — c'est le signe direct d'une alimentation saine, riche en caroténoïdes naturels. Aucun colorant, aucun additif, aucun antibiotique.</p>`,
            descShort: "Nos poules vivent en plein air sur 3 hectares de prairie. Chaque œuf est <strong>ramassé à la main à 5h00</strong>, inspecté à contre-jour et emballé le matin même. Le jaune d'un orange profond — signe d'une alimentation sans artifice.",
            highlights: [{
                    ic: '🐓',
                    title: 'Élevage en plein air',
                    desc: "200 poules sur 3 hectares de prairie. Aucune cage, aucun stress — des animaux heureux produisent de meilleurs œufs."
                },
                {
                    ic: '🌅',
                    title: "Récolte quotidienne à l'aube",
                    desc: "Chaque matin à 5h00, nos fermiers récoltent les œufs à la main. Livrés le jour même ou le lendemain."
                },
                {
                    ic: '🔬',
                    title: 'Inspection individuelle',
                    desc: "Chaque œuf est inspecté à contre-jour avant emballage. Seul le meilleur part chez vous."
                },
                {
                    ic: '🌿',
                    title: 'Zéro chimie, zéro compromis',
                    desc: "Aucun antibiotique, aucune hormone, aucun additif. Nos poules mangent ce que la nature leur offre."
                },
            ],
            nutrition: {
                subtitle: 'Pour 100g (environ 2 œufs moyens)',
                rows: [{
                        label: 'Énergie',
                        val: '155 kcal'
                    },
                    {
                        label: 'Protéines',
                        val: '13 g'
                    },
                    {
                        label: 'Lipides',
                        val: '11 g'
                    },
                    {
                        label: 'Glucides',
                        val: '1.1 g'
                    },
                    {
                        label: 'Calcium',
                        val: '56 mg'
                    },
                    {
                        label: 'Fer',
                        val: '1.8 mg'
                    },
                    {
                        label: 'Vitamine B12',
                        val: '1.4 µg'
                    },
                    {
                        label: 'Vitamine D',
                        val: '2.2 µg'
                    },
                ],
                bars: [{
                        label: 'Protéines',
                        pct: 26,
                        color: '#d4883c'
                    },
                    {
                        label: 'Lipides',
                        pct: 16,
                        color: '#3d7a55'
                    },
                    {
                        label: 'Vitamine D',
                        pct: 44,
                        color: '#163b26'
                    },
                    {
                        label: 'Vitamine B12',
                        pct: 58,
                        color: '#b06a28'
                    },
                ]
            },
            reviews: [{
                    name: 'Fatima Z.',
                    loc: 'Casablanca · 8 mois',
                    text: "Les meilleurs œufs que j'aie jamais goûtés. Le jaune est d'une couleur magnifique et le goût est incomparable avec ce qu'on trouve en supermarché.",
                    rating: 5
                },
                {
                    name: 'Ahmed B.',
                    loc: 'Rabat · 1 an',
                    text: "Ma famille ne peut plus s'en passer. Les enfants adorent les œufs au plat du dimanche matin. On sent vraiment la différence — comme chez nos grands-parents.",
                    rating: 5
                },
                {
                    name: 'Sara M.',
                    loc: 'Casablanca · 5 mois',
                    text: "Livraison ponctuelle, produits toujours frais. Le service WhatsApp est très réactif. Je recommande à toute ma famille.",
                    rating: 5
                },
            ],
            process: [{
                    time: '5h00',
                    title: 'Récolte à la main',
                    desc: "Nos fermiers ramassent les œufs un par un, délicatement, dans chaque nid."
                },
                {
                    time: '6h00',
                    title: 'Inspection & tri',
                    desc: "Chaque œuf est inspecté à contre-jour. Les œufs impeccables sont sélectionnés."
                },
                {
                    time: '7h00',
                    title: 'Emballage',
                    desc: "Mis en plateaux recyclables, étiquetés avec la date de récolte et le numéro du lot."
                },
                {
                    time: '8h → midi',
                    title: 'Livraison chez vous',
                    desc: "En route vers votre cuisine dans notre véhicule isotherme. Frais garanti."
                },
            ]
        },
        {
            id: 1,
            num: '02',
            name: 'Lait Frais Entier 1L',
            short: 'Lait Frais',
            arabic: 'حليب طازج كامل الدسم',
            unit: "Bouteille 1 litre · Non pasteurisé",
            price: '12',
            priceUnit: 'DH / litre',
            badge: 'Trait ce matin',
            badgeBg: 'rgba(61,122,85,.85)',
            accent: '#3d7a55',
            bgClass: 'bg-milk',
            rating: '4.8',
            reviews: '96',
            fresh: "Trait à l'aube aujourd'hui",
            priceOld: null,
            priceSave: null,
            imgs: [
                'https://images.unsplash.com/photo-1563636619-e9143da7973b?w=1200&q=85&fit=crop',
                'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=1200&q=85&fit=crop',
                'https://images.unsplash.com/photo-1471194402529-8e0f5a675de6?w=1200&q=85&fit=crop',
            ],
            variants: null,
            trust: [{
                    ic: '🐄',
                    t: "Vaches nourries à l'herbe fraîche"
                },
                {
                    ic: '🚫',
                    t: 'Non pasteurisé · Non homogénéisé'
                },
                {
                    ic: '⏱️',
                    t: "Trait à 4h · Livré avant midi"
                },
                {
                    ic: '🧪',
                    t: 'Testé chaque lot en laboratoire'
                },
            ],
            desc: `<p>Directement de nos vaches qui paissent dans les prairies aux abords de Casablanca. <strong>Trait à l'aube, mis en bouteille, sur votre table avant midi.</strong></p>
<p>Un goût que vous reconnaissiez depuis l'enfance — riche, crémeux, légèrement sucré naturellement. Aucun additif, aucun stabilisant, aucun traitement thermique qui détruirait les enzymes et vitamines naturellement présentes.</p>
<p>La crème qui remonte en surface n'est pas un défaut — c'est la preuve que votre lait est authentique et non homogénéisé. Secouez doucement, ou prélevez cette crème pour en faire du beurre maison.</p>`,
            descShort: "Directement de nos vaches paissant dans les prairies casablancaises. <strong>Trait à l'aube, mis en bouteille, sur votre table avant midi.</strong> Riche, crémeux, légèrement sucré naturellement. Aucun additif ni stabilisant.",
            highlights: [{
                    ic: '🐄',
                    title: "Vaches en pâturage libre",
                    desc: "Nos vaches paissent dans les prairies fraîches aux abords de Casablanca, nourries uniquement à l'herbe naturelle."
                },
                {
                    ic: '🌅',
                    title: "Trait à l'aube",
                    desc: "La traite a lieu chaque matin à 4h. Le lait est mis en bouteille immédiatement pour préserver toute sa fraîcheur."
                },
                {
                    ic: '🚫',
                    title: "Non pasteurisé",
                    desc: "Nous conservons toutes les enzymes, vitamines et protéines natives. Le lait est sécurisé par sa fraîcheur absolue, pas par la chaleur."
                },
                {
                    ic: '🧪',
                    title: "Testé quotidiennement",
                    desc: "Chaque lot de lait est analysé avant livraison pour garantir sa qualité microbiologique et sa fraîcheur."
                },
            ],
            nutrition: {
                subtitle: 'Pour 100ml',
                rows: [{
                        label: 'Énergie',
                        val: '64 kcal'
                    },
                    {
                        label: 'Protéines',
                        val: '3.2 g'
                    },
                    {
                        label: 'Lipides',
                        val: '3.6 g'
                    },
                    {
                        label: 'Glucides (lactose)',
                        val: '4.8 g'
                    },
                    {
                        label: 'Calcium',
                        val: '120 mg'
                    },
                    {
                        label: 'Vitamine D',
                        val: '0.1 µg'
                    },
                    {
                        label: 'Vitamine B2',
                        val: '0.18 mg'
                    },
                    {
                        label: 'Phosphore',
                        val: '93 mg'
                    },
                ],
                bars: [{
                        label: 'Calcium',
                        pct: 15,
                        color: '#3d7a55'
                    },
                    {
                        label: 'Protéines',
                        pct: 6,
                        color: '#d4883c'
                    },
                    {
                        label: 'Vitamine B2',
                        pct: 13,
                        color: '#163b26'
                    },
                    {
                        label: 'Phosphore',
                        pct: 13,
                        color: '#b06a28'
                    },
                ]
            },
            reviews: [{
                    name: 'Nadia K.',
                    loc: 'Casablanca · 6 mois',
                    text: "Un lait qui a le goût du lait de mon enfance au douar. La crème qui remonte en surface, l'odeur fraîche du matin — introuvable ailleurs à Casablanca.",
                    rating: 5
                },
                {
                    name: 'Youssef M.',
                    loc: 'Casablanca · 1 an',
                    text: "Je commande 4 litres par semaine. Mes enfants ne veulent plus boire autre chose. Le café au lait le matin est devenu un rituel sacré dans notre maison.",
                    rating: 5
                },
                {
                    name: 'Layla H.',
                    loc: 'Rabat · 4 mois',
                    text: "Le meilleur lait que j'aie bu depuis des années. Je l'utilise aussi pour faire mon propre fromage frais à la maison — résultat exceptionnel.",
                    rating: 5
                },
            ],
            process: [{
                    time: '4h00',
                    title: 'Traite matinale',
                    desc: "Nos vaches sont traites à la main dans un environnement calme et propre, dans le respect de leur bien-être."
                },
                {
                    time: '5h00',
                    title: 'Filtrage & Analyse',
                    desc: "Le lait frais est filtré et un échantillon est analysé avant toute mise en bouteille."
                },
                {
                    time: '6h00',
                    title: 'Mise en bouteille',
                    desc: "Embouteillé dans des bouteilles en verre réutilisables ou PET alimentaire sans BPA."
                },
                {
                    time: '7h → midi',
                    title: 'Livraison chez vous',
                    desc: "En camion isotherme à 4°C, directement de la ferme à votre porte."
                },
            ]
        },
        {
            id: 2,
            num: '03',
            name: 'Fromage Beldi Artisanal',
            short: 'Fromage Beldi',
            arabic: 'جبن بلدي تقليدي',
            unit: "300 grammes · Affiné 2 semaines minimum",
            price: '45',
            priceUnit: 'DH / 300g',
            badge: 'Artisanal',
            badgeBg: 'rgba(176,106,40,.85)',
            accent: '#b06a28',
            bgClass: 'bg-cheese',
            rating: '4.9',
            reviews: '67',
            fresh: "Affiné cette semaine",
            priceOld: null,
            priceSave: null,
            imgs: [
                'https://images.unsplash.com/photo-1452195100486-9cc805987862?w=1200&q=85&fit=crop',
                'https://images.unsplash.com/photo-1486297678162-eb2a19b0a32d?w=1200&q=85&fit=crop',
                'https://images.unsplash.com/photo-1505253716362-afaea1d3d1af?w=1200&q=85&fit=crop',
            ],
            variants: null,
            trust: [{
                    ic: '🧀',
                    t: 'Façonné à la main pièce par pièce'
                },
                {
                    ic: '🕰️',
                    t: 'Affiné minimum 14 jours en cave'
                },
                {
                    ic: '🥛',
                    t: 'Fabriqué avec notre propre lait'
                },
                {
                    ic: '🚫',
                    t: 'Sans présure chimique ni colorant'
                },
            ],
            desc: `<p>Fabriqué selon les recettes de nos grand-mères avec le lait frais de nos propres vaches. <strong>Affiné 14 jours minimum dans notre cave naturelle.</strong></p>
<p>Sa texture est ferme mais crémeuse, son goût légèrement salé et profond — un fromage qui a du caractère et une histoire. Chaque pièce est façonnée à la main, jamais en moule industriel.</p>
<p>Pour le servir : sortez-le du réfrigérateur 30 minutes avant. Accompagnez-le de pain chobz chaud, d'olives noires et d'un filet d'huile d'olive vierge. Ou avec du miel de thym du Moyen Atlas pour une alliance inattendue.</p>`,
            descShort: "Fabriqué avec le lait frais de nos propres vaches selon les recettes de nos grand-mères. <strong>Affiné 14 jours minimum dans notre cave naturelle.</strong> Texture ferme, goût légèrement salé — un fromage qui a du caractère.",
            highlights: [{
                    ic: '🧀',
                    title: "Façonnage à la main",
                    desc: "Chaque pièce est formée manuellement dans des moules en osier traditionnels — jamais industriellement."
                },
                {
                    ic: '🕰️',
                    title: "Affinage lent",
                    desc: "14 jours minimum dans notre cave à température constante. La patience fait la qualité."
                },
                {
                    ic: '🥛',
                    title: "Notre lait, notre fromage",
                    desc: "Le lait de nos vaches le matin, le fromage dans votre assiette la semaine suivante. Circuit ultra-court."
                },
                {
                    ic: '🧂',
                    title: "Salage à la main",
                    desc: "Chaque pièce est salée manuellement avec du sel marin non raffiné. Dosage au feeling, comme autrefois."
                },
            ],
            nutrition: {
                subtitle: 'Pour 100g',
                rows: [{
                        label: 'Énergie',
                        val: '280 kcal'
                    },
                    {
                        label: 'Protéines',
                        val: '18 g'
                    },
                    {
                        label: 'Lipides',
                        val: '22 g'
                    },
                    {
                        label: 'Glucides',
                        val: '2 g'
                    },
                    {
                        label: 'Calcium',
                        val: '450 mg'
                    },
                    {
                        label: 'Sodium',
                        val: '580 mg'
                    },
                    {
                        label: 'Vitamine A',
                        val: '220 µg'
                    },
                    {
                        label: 'Vitamine B12',
                        val: '1.2 µg'
                    },
                ],
                bars: [{
                        label: 'Calcium',
                        pct: 56,
                        color: '#b06a28'
                    },
                    {
                        label: 'Protéines',
                        pct: 36,
                        color: '#d4883c'
                    },
                    {
                        label: 'Vitamine A',
                        pct: 31,
                        color: '#163b26'
                    },
                    {
                        label: 'Vitamine B12',
                        pct: 48,
                        color: '#3d7a55'
                    },
                ]
            },
            reviews: [{
                    name: 'Hassan R.',
                    loc: 'Casablanca · 7 mois',
                    text: "Un fromage qui a enfin le goût de mon enfance à la campagne. Avec du pain maison et de l'huile d'olive — le petit-déjeuner parfait.",
                    rating: 5
                },
                {
                    name: 'Mouna T.',
                    loc: 'Marrakech · 3 mois',
                    text: "Je l'ai emmené en cadeau à ma famille à Marrakech. Tout le monde a adoré. Ils veulent que je leur en ramène à chaque visite désormais.",
                    rating: 5
                },
                {
                    name: 'Karim D.',
                    loc: 'Casablanca · 10 mois',
                    text: "La texture est exactement celle du fromage que ma grand-mère faisait. Je n'espérais plus trouver ça. Merci Ferme Beldi.",
                    rating: 5
                },
            ],
            process: [{
                    time: 'Matin',
                    title: 'Chauffage du lait',
                    desc: "Le lait frais du jour est chauffé doucement à 32°C — la température idéale pour le caillage."
                },
                {
                    time: '+ 1h',
                    title: 'Caillage naturel',
                    desc: "Ajout de la présure naturelle. Le lait caille lentement pendant 1 heure sans intervention."
                },
                {
                    time: '+ 2h',
                    title: 'Décaillage & Moulage',
                    desc: "Le caillé est découpé, égoutté dans des moules en osier et salé à la main."
                },
                {
                    time: '14 jours',
                    title: 'Affinage en cave',
                    desc: "Retourné chaque jour à la main pendant 2 semaines dans notre cave à 12°C."
                },
            ]
        },
        {
            id: 3,
            num: '04',
            name: 'Yaourt Naturel Maison',
            short: 'Yaourt Naturel',
            arabic: 'زبادي طبيعي',
            unit: "Pot 500 ml · Fermenté 24h",
            price: '18',
            priceUnit: 'DH / pot 500ml',
            badge: 'Sans additifs',
            badgeBg: 'rgba(22,59,38,.85)',
            accent: '#163b26',
            bgClass: 'bg-yogurt',
            rating: '4.8',
            reviews: '88',
            fresh: "Préparé ce matin",
            priceOld: null,
            priceSave: null,
            imgs: [
                'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=1200&q=85&fit=crop',
                'https://images.unsplash.com/photo-1505252585461-04db1eb84625?w=1200&q=85&fit=crop',
                'https://images.unsplash.com/photo-1571212515416-fef01fc43637?w=1200&q=85&fit=crop',
            ],
            variants: ['Nature', 'Miel du Moyen Atlas', 'Argan & Amande'],
            trust: [{
                    ic: '⏱️',
                    t: 'Fermenté 24h · Texture 100% naturelle'
                },
                {
                    ic: '🚫',
                    t: '0 sucre · 0 conservateur · 0 additif'
                },
                {
                    ic: '🍯',
                    t: 'Option miel du Moyen Atlas disponible'
                },
                {
                    ic: '🥛',
                    t: 'Fabriqué avec notre lait frais du jour'
                },
            ],
            desc: `<p>Fermenté lentement pendant 24 heures avec nos ferments lactiques naturels issus d'une culture maison perpétuée depuis des années.</p>
<p><strong>0 sucre ajouté, 0 conservateur, 0 épaississant artificiel.</strong> Une texture onctueuse et épaisse obtenue uniquement par le temps et la qualité exceptionnelle du lait — impossible à reproduire industriellement en quelques heures.</p>
<p>Disponible en trois versions : nature (pour cuisiner, ou avec du miel que vous aimez), avec un filet de notre miel de thym du Moyen Atlas, ou en version argan & amande pour un goût typiquement marocain.</p>`,
            descShort: "Fermenté lentement 24 heures avec nos ferments lactiques naturels. <strong>0 sucre, 0 conservateur, 0 épaississant.</strong> Texture onctueuse obtenue uniquement par le temps et la qualité du lait — impossible à reproduire industriellement.",
            highlights: [{
                    ic: '⏱️',
                    title: "Fermentation 24h",
                    desc: "Là où un yaourt industriel est fait en 4 heures, le nôtre fermente pendant 24h. La lenteur fait l'onctuosité."
                },
                {
                    ic: '🦠',
                    title: "Probiotiques vivants",
                    desc: "Lactobacillus bulgaricus et Streptococcus thermophilus actifs jusqu'à la dégustation. Bons pour votre flore intestinale."
                },
                {
                    ic: '🚫',
                    title: "Rien d'inutile",
                    desc: "0 sucre. 0 amidon. 0 gélatine. 0 pectine. 0 colorant. Seulement du lait et des ferments vivants."
                },
                {
                    ic: '🍯',
                    title: "Accords marocains",
                    desc: "Avec notre miel de thym du Moyen Atlas ou notre crème d'argan & amande, il devient un dessert d'exception."
                },
            ],
            nutrition: {
                subtitle: 'Pour 100g (nature)',
                rows: [{
                        label: 'Énergie',
                        val: '68 kcal'
                    },
                    {
                        label: 'Protéines',
                        val: '3.8 g'
                    },
                    {
                        label: 'Lipides',
                        val: '3.5 g'
                    },
                    {
                        label: 'Glucides (lactose)',
                        val: '4.6 g'
                    },
                    {
                        label: 'Calcium',
                        val: '130 mg'
                    },
                    {
                        label: 'Probiotiques',
                        val: '10⁸ UFC/g'
                    },
                    {
                        label: 'Vitamine B2',
                        val: '0.17 mg'
                    },
                    {
                        label: 'Phosphore',
                        val: '100 mg'
                    },
                ],
                bars: [{
                        label: 'Calcium',
                        pct: 16,
                        color: '#163b26'
                    },
                    {
                        label: 'Protéines',
                        pct: 8,
                        color: '#d4883c'
                    },
                    {
                        label: 'Probiotiques',
                        pct: 100,
                        color: '#3d7a55'
                    },
                    {
                        label: 'Vitamine B2',
                        pct: 12,
                        color: '#b06a28'
                    },
                ]
            },
            reviews: [{
                    name: 'Rim A.',
                    loc: 'Casablanca · 5 mois',
                    text: "Le seul yaourt que mes enfants acceptent de manger au petit-déjeuner. L'option avec le miel est absolument divine — comme un dessert à part entière.",
                    rating: 5
                },
                {
                    name: 'Tariq N.',
                    loc: 'Rabat · 8 mois',
                    text: "Je l'utilise dans mes recettes de cuisine — sauces, marinades, desserts. La qualité se voit dans le résultat final. Un yaourt qui a de la tenue.",
                    rating: 5
                },
                {
                    name: 'Aicha B.',
                    loc: 'Casablanca · 3 mois',
                    text: "Enfin un yaourt sans goût chimique. On sent vraiment le lait, l'acidité naturelle. C'est tellement différent du yaourt de supermarché.",
                    rating: 5
                },
            ],
            process: [{
                    time: 'Matin',
                    title: "Chauffage du lait",
                    desc: "Le lait frais du jour est chauffé à 85°C pour pasteuriser légèrement, puis refroidi à 42°C."
                },
                {
                    time: '+ 30min',
                    title: 'Ensemencement',
                    desc: "Nos ferments maison (culture perpétuée depuis des années) sont ajoutés délicatement."
                },
                {
                    time: '24h',
                    title: 'Fermentation lente',
                    desc: "Les pots sont placés en étuve à 42°C pendant 24 heures. La magie opère lentement."
                },
                {
                    time: 'Lendemain',
                    title: 'Réfrigération & Livraison',
                    desc: "Les yaourts sont refroidis à 4°C puis livrés dans la matinée."
                },
            ]
        },
        {
            id: 4,
            num: '05',
            name: 'Pack Famille de la Semaine',
            short: 'Pack Famille',
            arabic: 'حزمة العائلة الأسبوعية',
            unit: "Œufs + Lait × 2 + Fromage + Yaourt × 2 · Panier offert",
            price: '120',
            priceUnit: 'DH / semaine',
            badge: 'Économisez 30 DH',
            badgeBg: 'rgba(212,136,60,.85)',
            accent: '#d4883c',
            bgClass: 'bg-pack',
            rating: '5.0',
            reviews: '53',
            fresh: "Livraison hebdomadaire",
            priceOld: '150',
            priceSave: 'Économie de 30 DH',
            imgs: [
                'https://images.unsplash.com/photo-1498654896293-37aacf113fd9?w=1200&q=85&fit=crop',
                'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200&q=85&fit=crop',
                'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=1200&q=85&fit=crop',
            ],
            variants: null,
            trust: [{
                    ic: '🧺',
                    t: 'Panier isotherme réutilisable offert'
                },
                {
                    ic: '📅',
                    t: 'Abonnement hebdomadaire disponible'
                },
                {
                    ic: '💰',
                    t: "30 DH d'économie vs à l'unité"
                },
                {
                    ic: '🚚',
                    t: 'Livraison gratuite incluse'
                },
            ],
            desc: `<p>Tout ce qu'une famille marocaine a besoin pour une semaine de petits-déjeuners authentiques, soigneusement sélectionné et livré ensemble.</p>
<p>Contenu : <strong>1 plateau d'œufs (15 unités), 2 bouteilles de lait frais 1L, 1 fromage beldi 300g et 2 pots de yaourt naturel 500ml</strong> — livrés dans un panier isotherme réutilisable offert.</p>
<p>Économisez 30 DH par rapport au prix à l'unité. Activez l'abonnement hebdomadaire et ne pensez plus jamais à commander — vos produits arrivent automatiquement chaque semaine au jour de votre choix.</p>`,
            descShort: "Tout ce qu'il faut pour une semaine de petits-déjeuners authentiques. <strong>15 œufs, 2L de lait, 1 fromage beldi et 2 pots de yaourt naturel</strong> — livrés dans un panier isotherme réutilisable offert. Livraison gratuite incluse.",
            highlights: [{
                    ic: '🧺',
                    title: "Panier isotherme offert",
                    desc: "Un panier isotherme réutilisable est offert dès votre première commande. Vos produits restent frais jusqu'à la livraison."
                },
                {
                    ic: '💰',
                    title: "30 DH d'économie",
                    desc: "Par rapport aux 5 produits achetés séparément. L'économie augmente avec l'abonnement hebdomadaire."
                },
                {
                    ic: '📅',
                    title: "Abonnement sans engagement",
                    desc: "Livraison automatique chaque semaine au jour de votre choix. Pause ou arrêt possible à tout moment sur WhatsApp."
                },
                {
                    ic: '🚚',
                    title: "Livraison gratuite",
                    desc: "La livraison est offerte dans le pack. Aucun frais caché, aucune surprise au moment du paiement."
                },
            ],
            nutrition: {
                subtitle: 'Contenu du pack (par semaine)',
                rows: [{
                        label: 'Œufs fermiers',
                        val: '15 unités'
                    },
                    {
                        label: 'Lait frais entier',
                        val: '2 litres'
                    },
                    {
                        label: 'Fromage beldi',
                        val: '300g'
                    },
                    {
                        label: 'Yaourt naturel',
                        val: '2 × 500ml'
                    },
                    {
                        label: 'Valeur totale',
                        val: '150 DH'
                    },
                    {
                        label: 'Prix pack',
                        val: '120 DH'
                    },
                    {
                        label: 'Économie',
                        val: '30 DH (20%)'
                    },
                    {
                        label: 'Livraison',
                        val: 'Gratuite'
                    },
                ],
                bars: [{
                        label: 'Économie réalisée',
                        pct: 20,
                        color: '#d4883c'
                    },
                    {
                        label: 'Satisfaction clients',
                        pct: 100,
                        color: '#3d7a55'
                    },
                    {
                        label: 'Taux de renouvellement',
                        pct: 88,
                        color: '#b06a28'
                    },
                    {
                        label: 'Recommandation',
                        pct: 95,
                        color: '#8b7355'
                    },
                ]
            },
            reviews: [{
                    name: 'Khadija M.',
                    loc: 'Casablanca · 1 an',
                    text: "J'ai commencé avec un pack et je n'ai jamais arrêté. Maintenant c'est en abonnement hebdomadaire. Le samedi matin, mon panier Beldi m'attend à la porte.",
                    rating: 5
                },
                {
                    name: 'Omar F.',
                    loc: 'Casablanca · 6 mois',
                    text: "Le rapport qualité-prix est imbattable. Pour 120 DH, ma famille de 5 personnes a des petits-déjeuners dignes d'un riad tout la semaine.",
                    rating: 5
                },
                {
                    name: 'Souad L.',
                    loc: 'Rabat · 4 mois',
                    text: "J'offre ce pack à ma mère chaque semaine — c'est le plus beau cadeau que je puisse lui faire. Elle dit que c'est comme chez sa mère à la campagne.",
                    rating: 5
                },
            ],
            process: [{
                    time: 'Lundi',
                    title: "Planification",
                    desc: "Votre commande est enregistrée. Nos fermiers préparent votre pack selon vos préférences."
                },
                {
                    time: 'Matin du jour J',
                    title: 'Récolte & Préparation',
                    desc: "Tous vos produits sont récoltés et préparés le matin même de la livraison."
                },
                {
                    time: 'Assemblage',
                    title: 'Mise en panier',
                    desc: "Œufs, lait, fromage, yaourt — tout est placé dans votre panier isotherme réutilisable avec soin."
                },
                {
                    time: 'Livraison',
                    title: 'À votre porte',
                    desc: "Livré au créneau de votre choix (matin, après-midi, soir). Paiement en espèces à la réception."
                },
            ]
        }
    ];

    /* ═══════════════════════════════
       STATE
    ═══════════════════════════════ */
    let currentIdx = 0;
    let cartCount = 0;
    let wishlist = new Set();
    let toastTimer;

    /* ═══════════════════════════════
       CURSOR
    ═══════════════════════════════ */
    const cur = document.getElementById('cur');
    const curR = document.getElementById('curR');
    let mx = 0,
        my = 0,
        rx = 0,
        ry = 0;
    document.addEventListener('mousemove', e => {
        mx = e.clientX;
        my = e.clientY;
        cur.style.transform = `translate(${mx-4}px,${my-4}px)`;
        cur.style.background = window.curAccent || 'var(--terra)';
    });
    (function loop() {
        rx += (mx - rx) * .11;
        ry += (my - ry) * .11;
        curR.style.transform = `translate(${rx-18}px,${ry-18}px)`;
        requestAnimationFrame(loop);
    })();

    /* ═══════════════════════════════
       NAV
    ═══════════════════════════════ */
    const nav = document.getElementById("main-nav");
    window.addEventListener("scroll", () => {
        nav.classList.toggle("scrolled", window.scrollY > 1);
    });

    /* ═══════════════════════════════
       SCROLL REVEAL
    ═══════════════════════════════ */
    const revObs = new IntersectionObserver(es => {
        es.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('in');
                revObs.unobserve(e.target);
            }
        });
    }, {
        threshold: .08,
        rootMargin: '0px 0px -40px 0px'
    });
    document.querySelectorAll('.rv,.rvL').forEach(el => revObs.observe(el));

    /* ═══════════════════════════════
       TOAST
    ═══════════════════════════════ */
    function showToast(title, body) {
        document.getElementById('toastTitle').textContent = title;
        document.getElementById('toastBody').textContent = body;
        const t = document.getElementById('toast');
        t.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => t.classList.remove('show'), 3200);
    }

    /* ═══════════════════════════════
       CART
    ═══════════════════════════════ */
    function addToCart(qty) {
        cartCount += qty;
        const d = document.getElementById('cartNum');
        d.textContent = cartCount;
        d.classList.add('bounce');
        setTimeout(() => d.classList.remove('bounce'), 300);
    }

    function addFromPage() {
        const p = PRODUCTS[currentIdx];
        const qty = parseInt(document.getElementById('qtyVal').value) || 1;
        addToCart(qty);
        showToast('Ajouté au panier ✓', `${p.short} × ${qty} — ${parseInt(p.price)*qty} DH`);
        const btn = document.getElementById('btnAddCart');
        const orig = btn.innerHTML;
        btn.innerHTML =
            '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Ajouté !';
        setTimeout(() => btn.innerHTML = orig, 1800);
    }

    /* ═══════════════════════════════
       WISHLIST
    ═══════════════════════════════ */
    function toggleWishlist(btn) {
        btn.classList.toggle('active');
        const p = PRODUCTS[currentIdx];
        if (btn.classList.contains('active')) {
            wishlist.add(p.id);
            showToast('Ajouté aux favoris ♥', p.short);
        } else {
            wishlist.delete(p.id);
            showToast('Retiré des favoris', p.short);
        }
    }

    /* ═══════════════════════════════
       QTY
    ═══════════════════════════════ */
    function chQty(d) {
        const i = document.getElementById('qtyVal');
        i.value = Math.max(1, Math.min(20, (parseInt(i.value) || 1) + d));
    }

    /* ═══════════════════════════════
       TABS
    ═══════════════════════════════ */
    function switchTab(btn, id) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('tab-' + id).classList.add('active');
        if (id === 'reviews' || id === 'nutrition') buildTabContent(currentIdx);
    }

    /* ═══════════════════════════════
       SWITCH PRODUCT
    ═══════════════════════════════ */
    function switchProduct(idx) {
        currentIdx = idx;
        const p = PRODUCTS[idx];
        window.curAccent = p.accent;

        // switcher pills
        document.querySelectorAll('.ps-item').forEach(b => b.classList.toggle('active', parseInt(b.dataset.idx) ===
            idx));

        // breadcrumb
        document.getElementById('bc-cat').textContent = p.short;
        document.getElementById('bc-name').textContent = p.name;

        // meta
        document.getElementById('prodNum').textContent = `${p.num} / 05`;
        document.getElementById('prodFresh').textContent = p.fresh;
        document.getElementById('prodFresh2').textContent = 'En stock';
        document.getElementById('prodArabic').textContent = p.arabic;
        document.getElementById('prodTitle').innerHTML = p.name.includes('<br>') ? p.name : `<em>${p.short}</em>`;
        document.getElementById('prodUnit').textContent = p.unit;
        document.getElementById('prodRating').textContent = p.rating;
        const prodRevN = Array.isArray(p.reviews) ? p.reviews.length : (parseInt(p.reviews) || 0);
        document.getElementById('prodReviews').textContent = `(${prodRevN} avis)`;
        document.getElementById('prodPrice').textContent = p.price;
        document.getElementById('prodPriceUnit').textContent = p.priceUnit;
        document.getElementById('qtyVal').value = 1;

        // price old/save
        const pr = document.getElementById('prodPriceRight');
        if (p.priceOld) {
            pr.innerHTML = `<div class="price-old">${p.priceOld} DH</div><div class="price-save">${p.priceSave}</div>`;
        } else {
            pr.innerHTML = '<div class="freshness-chip"><div class="season-dot"></div>Produit frais</div>';
        }

        // short desc
        document.getElementById('prodDesc').innerHTML = p.descShort;

        // CTA button
        const btn = document.getElementById('btnAddCart');
        btn.style.background = p.accent;
        document.getElementById('btnWishlist').classList.toggle('active', wishlist.has(p.id));

        // main image
        const img = document.getElementById('mainImg');
        img.style.transition = 'opacity .3s';
        img.style.opacity = 0;
        document.getElementById('mainImgBg').className = 'main-img-bg ' + p.bgClass;
        document.getElementById('imgBadge').textContent = p.badge;
        document.getElementById('imgBadge').style.background = p.badgeBg;
        setTimeout(() => {
            img.src = p.imgs[0];
            img.onerror = () => img.style.opacity = 0;
            img.onload = () => img.style.opacity = 1;
            img.style.opacity = 1;
        }, 300);

        // thumbs
        const ts = document.getElementById('thumbStrip');
        ts.innerHTML = '';
        p.imgs.forEach((src, i) => {
            const d = document.createElement('div');
            d.className = 'thumb' + (i === 0 ? ' active' : '');
            d.innerHTML = `<img src="${src}" alt="" onerror="this.style.display='none'">`;
            d.onclick = () => switchImg(d, src);
            ts.appendChild(d);
        });

        // variants
        const vs = document.getElementById('variantsSection');
        const vr = document.getElementById('variantsRow');
        if (p.variants) {
            vs.style.display = 'block';
            vr.innerHTML = p.variants.map((v, i) =>
                `<button class="variant-btn${i===0?' active':''}" onclick="this.parentElement.querySelectorAll('.variant-btn').forEach(b=>b.classList.remove('active'));this.classList.add('active')">${v}</button>`
            ).join('');
        } else {
            vs.style.display = 'none';
        }

        // trust grid
        document.getElementById('trustGrid').innerHTML = p.trust.map((t, i) => `
    <div class="trust-item">
      <div class="trust-ico" style="background:${p.accent}1A;color:${p.accent}">${i+1}</div>
      <span>${t.t}</span>
    </div>`).join('');

        // tabs
        buildTabContent(idx);
        buildMoreProducts(idx);

        // page title
        document.title = `${p.name} — Ferme Beldi`;
    }

    /* ═══════════════════════════════
       SWITCH IMAGE
    ═══════════════════════════════ */
    function switchImg(el, src) {
        document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
        el.classList.add('active');
        const img = document.getElementById('mainImg');
        img.style.opacity = 0;
        setTimeout(() => {
            img.src = src;
            img.style.opacity = 1;
        }, 240);
    }

    /* ═══════════════════════════════
       BUILD TAB CONTENT
    ═══════════════════════════════ */
    function buildTabContent(idx) {
        const p = PRODUCTS[idx];

        // Description tab
        document.getElementById('tabDesc').innerHTML = p.desc;
        document.getElementById('tabHighlights').innerHTML = p.highlights.map((h, i) => `
    <div class="dh-item">
      <div class="dh-icon">${i+1}</div>
      <div><div class="dh-title">${h.title}</div><div class="dh-desc">${h.desc}</div></div>
    </div>`).join('');

        // Nutrition tab
        const n = p.nutrition;
        document.getElementById('nutTitle').textContent = 'Valeurs nutritionnelles';
        document.getElementById('nutSubtitle').textContent = n.subtitle;
        document.getElementById('nutTable').innerHTML = n.rows.map((r, i) => `
    <tr class="nut-row" style="${i===0?'border-top:1px solid var(--linen)':''}">
      <td class="nut-label">${r.label}</td>
      <td class="nut-val">${r.val}</td>
    </tr>`).join('');
        document.getElementById('nutBars').innerHTML = n.bars.map(b => `
    <div class="nut-bar-item">
      <div class="nut-bar-label">
        <span>${b.label}</span><span>${b.pct}%</span>
      </div>
      <div class="nut-bar-track">
        <div class="nut-bar-fill" style="width:0;background:${b.color}" data-w="${b.pct}%"></div>
      </div>
    </div>`).join('');
        // animate bars after paint
        setTimeout(() => {
            document.querySelectorAll('.nut-bar-fill').forEach(b => b.style.width = b.dataset.w);
        }, 80);

        // Reviews tab
        document.getElementById('revScore').textContent = p.rating;
        const revN = Array.isArray(p.reviews) ? p.reviews.length : (parseInt(p.reviews) || 0);
        document.getElementById('revCount').textContent = `${revN} avis vérifiés`;
        const starDist = [85, 10, 3, 1, 1];
        document.getElementById('revBars').innerHTML = [5, 4, 3, 2, 1].map((s, i) => `
    <div class="rb-row">
      <span class="rb-label">${s}★</span>
      <div class="rb-track"><div class="rb-fill" style="width:0;background:${p.accent}" data-w="${starDist[i]}%"></div></div>
      <span class="rb-count">${Math.round(revN*starDist[i]/100)}</span>
    </div>`).join('');
        setTimeout(() => document.querySelectorAll('.rb-fill').forEach(b => b.style.width = b.dataset.w), 80);

        document.getElementById('revGrid').innerHTML = p.reviews.map ? p.reviews.map(r => `
    <div class="review-card">
      <div class="rc-stars">${'★'.repeat(r.rating)}</div>
      <p class="rc-text">"${r.text}"</p>
      <div class="rc-author">
        <div class="rc-avatar" style="background:${p.accent}22;color:${p.accent}">${r.name[0]}</div>
        <div>
          <div class="rc-name">${r.name}</div>
          <div class="rc-detail">${r.loc}</div>
        </div>
        <span class="rc-verified">✓ Vérifié</span>
      </div>
    </div>`).join('') : '';

        // Process tab
        document.getElementById('processSteps').innerHTML = p.process.map((s, i) => `
    <div class="pt-step" style="--step-color:${p.accent}">
      <style>.pt-step:hover::before{background:${p.accent}}</style>
      <div class="pt-num">0${i+1}</div>
      <div class="pt-time" style="color:${p.accent}">${s.time}</div>
      <div class="pt-title">${s.title}</div>
      <p class="pt-desc">${s.desc}</p>
    </div>`).join('');
    }

    /* ═══════════════════════════════
       BUILD MORE PRODUCTS
    ═══════════════════════════════ */
    function buildMoreProducts(idx) {
        const others = PRODUCTS.filter(p => p.id !== idx);
        document.getElementById('moreGrid').innerHTML = others.map(p => `
    <div class="more-card" onclick="switchProduct(${p.id});window.scrollTo({top:0,behavior:'smooth'})">
      <div class="mc-bg-layer ${p.bgClass}"></div>
      <img class="mc-img" src="${p.imgs[0]}" alt="${p.short}" onerror="this.style.display='none'">
      <div class="mc-overlay"></div>
      <div class="mc-info">
        <div class="mc-badge" style="background:${p.accent}CC">${p.badge}</div>
        <div class="mc-name">${p.short}</div>
        <div class="mc-price">${p.price} DH</div>
        <button class="mc-cta">Voir le produit →</button>
      </div>
    </div>`).join('');
    }

    /* ═══════════════════════════════
       INIT
    ═══════════════════════════════ */
    switchProduct(0);
    </script>
</body>

</html>