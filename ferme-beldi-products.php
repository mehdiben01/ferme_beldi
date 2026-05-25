<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nos Produits — Ferme Beldi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,600&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&family=Amiri:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/global.css">
    <link rel="stylesheet" href="./assets/css/products.css">

    
</head>

<body>

    <div id="cur"></div>
    <div id="curR"></div>

    <?php include __DIR__ . '/./assets/inc/header.php'; ?>

    <!-- ══ PAGE: PRODUCTS LIST ═══════════════════════════════════ -->
    <div id="page-products" class="page">

        <header class="pl-header">
            <div class="pl-header-bg"></div>
            <p class="pl-header-label">Ferme Beldi · Casablanca</p>
            <h1 class="pl-title">Nos <em>cinq</em><br>produits.</h1>
            <p class="pl-subtitle">Cinq produits, une obsession : la qualité absolue. Pas de catalogue infini — chaque
                produit est maîtrisé de l'étable à votre porte.</p>
            <div class="pl-header-num">5</div>
        </header>

        <!-- Catalog rows -->
        <div class="products-catalog">

            <!-- ── 01 · ŒUFS FERMIERS ── -->
            <div class="prod-row layout-a rv-l" id="row-1">
                <div class="prod-img-side">
                    <img src="https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?auto=format&fit=crop&w=1400&h=900&q=82"
                        alt="Œufs Fermiers Beldi"
                        onerror="this.src='https://images.unsplash.com/photo-1484557052118-f32bd25b45b5?auto=format&fit=crop&w=1400&h=900&q=80'">
                    <div class="prod-img-overlay"></div>
                </div>
                <div class="prod-text-side">
                    <span class="prod-num" style="color:var(--egg-accent)">01</span>
                    <div class="prod-accent-line" style="background:var(--egg-accent)"></div>
                    <div class="prod-badge"
                        style="background:rgba(200,144,26,.12);color:var(--egg-accent);border:1px solid rgba(200,144,26,.25)">
                        ★ Le plus demandé
                    </div>
                    <p class="prod-arabic-name">بيض بلدي طازج</p>
                    <h2 class="prod-name">Plateau d'Œufs<br><em>Fermiers Beldi</em></h2>
                    <p class="prod-unit-tag">Plateau de 15 unités · Ramassés à l'aube</p>
                    <p class="prod-description">
                        Nos poules vivent en plein air, se nourrissent naturellement de grains et d'herbes fraîches.
                        Chaque œuf est <strong>ramassé à la main chaque matin à 5h00</strong>, inspecté, et emballé pour
                        vous. Le jaune est d'un orange profond — signe d'une alimentation saine et sans artifice.
                    </p>
                    <div class="prod-buy-row">
                        <div class="prod-price-display">
                            <span class="prod-price-main">25</span>
                            <span class="prod-price-unit">DH / plateau</span>
                        </div>
                        <button class="btn-add" style="background:var(--egg-accent);color:#fff"
                            onclick="addCart('Œufs Fermiers Beldi','25 DH')">
                            <span class="btn-add-icon">+</span> Ajouter au panier
                        </button>
                        <button class="btn-detail" onclick="showDetail(0)">Voir le détail →</button>
                    </div>
                </div>
            </div>
            <div class="prod-divider"></div>

            <!-- ── 02 · LAIT FRAIS ── -->
            <div class="prod-row layout-b rv-r" id="row-2">
                <div class="prod-text-side">
                    <span class="prod-num" style="color:var(--milk-accent)">02</span>
                    <div class="prod-accent-line" style="background:var(--milk-accent)"></div>
                    <div class="prod-badge"
                        style="background:rgba(74,104,64,.1);color:var(--cheese-accent);border:1px solid rgba(74,104,64,.22)">
                        Trait ce matin
                    </div>
                    <p class="prod-arabic-name">حليب طازج كامل الدسم</p>
                    <h2 class="prod-name">Lait Frais<br><em>Entier 1L</em></h2>
                    <p class="prod-unit-tag">Bouteille 1 litre · Non pasteurisé</p>
                    <p class="prod-description">
                        Directement de nos vaches qui paissent dans les prairies aux abords de Casablanca. <strong>Trait
                            à l'aube, sur votre table avant midi.</strong> Un goût que vous reconnaissiez depuis
                        l'enfance — riche, crémeux, authentique. Aucun additif, aucun stabilisant.
                    </p>
                    <div class="prod-buy-row">
                        <div class="prod-price-display">
                            <span class="prod-price-main">12</span>
                            <span class="prod-price-unit">DH / litre</span>
                        </div>
                        <button class="btn-add" style="background:var(--milk-accent);color:#fff"
                            onclick="addCart('Lait Frais Entier','12 DH')">
                            <span class="btn-add-icon">+</span> Ajouter au panier
                        </button>
                        <button class="btn-detail" onclick="showDetail(1)">Voir le détail →</button>
                    </div>
                </div>
                <div class="prod-img-side">
                    <img src="https://images.unsplash.com/photo-1563636619-e9143da7973b?auto=format&fit=crop&w=1400&h=900&q=82"
                        alt="Lait Frais Entier"
                        onerror="this.src='https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=1400&h=900&q=80'">
                    <div class="prod-img-overlay"></div>
                </div>
            </div>
            <div class="prod-divider"></div>

            <!-- ── 03 · FROMAGE BELDI ── -->
            <div class="prod-row layout-a rv-l" id="row-3">
                <div class="prod-img-side">
                    <img src="https://images.unsplash.com/photo-1452195100486-9cc805987862?auto=format&fit=crop&w=1400&h=900&q=82"
                        alt="Fromage Beldi Artisanal"
                        onerror="this.src='https://images.unsplash.com/photo-1486297678162-eb2a19b0a32d?auto=format&fit=crop&w=1400&h=900&q=80'">
                    <div class="prod-img-overlay"></div>
                </div>
                <div class="prod-text-side">
                    <span class="prod-num" style="color:var(--cheese-accent)">03</span>
                    <div class="prod-accent-line" style="background:var(--cheese-accent)"></div>
                    <div class="prod-badge"
                        style="background:rgba(184,112,48,.12);color:var(--cheese-accent);border:1px solid rgba(184,112,48,.25)">
                        Artisanal · Méthode traditionnelle
                    </div>
                    <p class="prod-arabic-name">جبن بلدي تقليدي</p>
                    <h2 class="prod-name">Fromage<br><em>Beldi Artisanal</em></h2>
                    <p class="prod-unit-tag">300 grammes · Affiné 2 semaines</p>
                    <p class="prod-description">
                        Fabriqué selon les recettes de nos grand-mères, avec le lait frais de nos propres vaches.
                        <strong>Affiné deux semaines minimum</strong> dans notre cave naturelle. Sa texture est ferme,
                        son goût légèrement salé et profond — un fromage qui a du caractère et une histoire.
                    </p>
                    <div class="prod-buy-row">
                        <div class="prod-price-display">
                            <span class="prod-price-main">45</span>
                            <span class="prod-price-unit">DH / 300g</span>
                        </div>
                        <button class="btn-add" style="background:var(--cheese-accent);color:#fff"
                            onclick="addCart('Fromage Beldi Artisanal','45 DH')">
                            <span class="btn-add-icon">+</span> Ajouter au panier
                        </button>
                        <button class="btn-detail" onclick="showDetail(2)">Voir le détail →</button>
                    </div>
                </div>
            </div>
            <div class="prod-divider"></div>

            <!-- ── 04 · YAOURT NATUREL ── -->
            <div class="prod-row layout-b rv-r" id="row-4">
                <div class="prod-text-side">
                    <span class="prod-num" style="color:var(--yogurt-accent)">04</span>
                    <div class="prod-accent-line" style="background:var(--yogurt-accent)"></div>
                    <div class="prod-badge"
                        style="background:rgba(74,104,64,.1);color:var(--cheese-accent);border:1px solid rgba(74,104,64,.22)">
                        Sans additifs · Fermenté 24h
                    </div>
                    <p class="prod-arabic-name">زبادي طبيعي</p>
                    <h2 class="prod-name">Yaourt<br><em>Naturel Maison</em></h2>
                    <p class="prod-unit-tag">Pot 500 ml · Nature ou avec miel du Maroc</p>
                    <p class="prod-description">
                        Fermenté lentement pendant 24 heures avec nos ferments lactiques naturels. <strong>Aucun sucre
                            ajouté, aucun conservateur, aucun épaississant.</strong> Une texture onctueuse obtenue
                        uniquement par le temps et la qualité du lait. Disponible nature ou avec un filet de miel du
                        Moyen Atlas.
                    </p>
                    <div class="prod-buy-row">
                        <div class="prod-price-display">
                            <span class="prod-price-main">18</span>
                            <span class="prod-price-unit">DH / 500ml</span>
                        </div>
                        <button class="btn-add" style="background:var(--yogurt-accent);color:#fff"
                            onclick="addCart('Yaourt Naturel Maison','18 DH')">
                            <span class="btn-add-icon">+</span> Ajouter au panier
                        </button>
                        <button class="btn-detail" onclick="showDetail(3)">Voir le détail →</button>
                    </div>
                </div>
                <div class="prod-img-side">
                    <img src="https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=1400&h=900&q=82"
                        alt="Yaourt Naturel Maison"
                        onerror="this.src='https://images.unsplash.com/photo-1505252585461-04db1eb84625?auto=format&fit=crop&w=1400&h=900&q=80'">
                    <div class="prod-img-overlay"></div>
                </div>
            </div>
            <div class="prod-divider"></div>

            <!-- ── 05 · PACK FAMILLE ── -->
            <div class="prod-row layout-pack rv" id="row-5">
                <div class="prod-img-side">
                    <img src="https://images.unsplash.com/photo-1498654896293-37aacf113fd9?auto=format&fit=crop&w=1400&h=900&q=82"
                        alt="Pack Famille Semaine"
                        onerror="this.src='https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1400&h=900&q=80'">
                    <div class="prod-img-overlay"
                        style="background:linear-gradient(120deg,transparent 50%,rgba(28,18,8,.7))"></div>
                </div>
                <div class="prod-text-side">
                    <span class="prod-num" style="color:rgba(212,114,74,.08)">05</span>
                    <div class="prod-accent-line" style="background:var(--terra-light)"></div>
                    <div class="savings-pill">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path
                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                        </svg>
                        Économisez 30 DH · Meilleure valeur
                    </div>
                    <p class="prod-arabic-name">حزمة العائلة الأسبوعية</p>
                    <h2 class="prod-name">Pack Famille<br><em>de la Semaine</em></h2>
                    <p class="prod-unit-tag">Œufs + Lait + Fromage + Yaourt · 1 semaine</p>
                    <p class="prod-description">
                        Tout ce qu'une famille marocaine a besoin pour une semaine de petits-déjeuners et de repas
                        authentiques. <strong>Un plateau d'œufs, deux litres de lait, un fromage et deux pots de
                            yaourt</strong> — livrés le même matin, dans un panier isotherme réutilisable.
                    </p>
                    <div class="prod-buy-row" style="margin-bottom:0">
                        <div class="prod-price-display">
                            <span class="prod-price-main" style="font-size:3rem">120</span>
                            <span class="prod-price-unit">DH / semaine</span>
                        </div>
                        <button class="btn-add" style="background:var(--terracotta);color:#fff"
                            onclick="addCart('Pack Famille Semaine','120 DH')">
                            <span class="btn-add-icon">+</span> Commander le pack
                        </button>
                        <button class="btn-detail" onclick="showDetail(4)">Voir le détail →</button>
                    </div>
                </div>
            </div>

        </div><!-- /catalog -->
    </div><!-- /page-products -->

    <!-- ══ PAGE: PRODUCT DETAIL ══════════════════════════════════ -->
    <div id="page-detail" class="page hidden">

        <div class="breadcrumb">
            <button class="back-btn" onclick="showProducts(event)">← Retour aux produits</button>
            <span>/</span>
            <strong id="detail-breadcrumb">Produit</strong>
        </div>

        <div class="detail-main">

            <!-- Image column -->
            <div class="detail-imgs">
                <div class="detail-main-img">
                    <img id="detail-img-main" src="" alt="">
                    <div class="detail-img-badge" id="detail-badge"></div>
                </div>
                <div class="detail-thumbs" id="detail-thumbs"></div>
            </div>

            <!-- Info column -->
            <div class="detail-info">
                <div class="detail-product-num" id="detail-num">01 / 05</div>
                <p class="detail-arabic" id="detail-arabic"></p>
                <h1 class="detail-title" id="detail-title"></h1>
                <p class="detail-unit" id="detail-unit"></p>

                <div class="detail-rating">
                    <div class="stars">★★★★★</div>
                    <span class="rating-num" id="detail-rating">4.9</span>
                    <span class="rating-count" id="detail-reviews">(84 avis)</span>
                    <span class="verified-wa">✓ Via WhatsApp</span>
                </div>

                <div class="detail-price-block">
                    <div class="detail-price" id="detail-price">25</div>
                    <div class="detail-price-unit" id="detail-price-unit">DH / plateau</div>
                    <div class="detail-freshness" id="detail-freshness">
                        <div class="freshness-dot"></div>
                        Disponible
                    </div>
                </div>

                <p class="detail-description" id="detail-desc"></p>

                <div class="detail-trust" id="detail-trust"></div>

                <div class="detail-qty-row">
                    <div class="qty-ctrl">
                        <button class="qty-btn" onclick="changeQty(-1)">−</button>
                        <input class="qty-val" id="qty-input" type="text" value="1" readonly>
                        <button class="qty-btn" onclick="changeQty(1)">+</button>
                    </div>
                    <button class="btn-cart-main" id="detail-add-btn" onclick="addCartFromDetail()">
                        Ajouter au panier
                    </button>
                </div>
                <button class="btn-whatsapp-order" onclick="orderWhatsapp()">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                    </svg>
                    Commander directement par WhatsApp
                </button>

                <!-- Accordion story sections -->
                <div class="detail-story" id="detail-story"></div>
            </div>
        </div>

        <!-- Other products -->
        <div class="other-products">
            <h2 class="op-title">Vous pourriez aussi aimer</h2>
            <p class="op-subtitle">Nos autres produits, avec le même soin</p>
            <div class="op-grid" id="other-grid"></div>
        </div>

    </div><!-- /page-detail -->

    <!-- Floating WhatsApp -->
    <a href="#" class="float-wa">
        <svg width="25" height="25" viewBox="0 0 24 24" fill="white">
            <path
                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
        </svg>
    </a>

    <!-- Toast -->
    <div class="toast" id="toast">
        <div class="toast-title" id="toast-title">Ajouté ✓</div>
        <div class="toast-body" id="toast-body"></div>
    </div>

    <!-- ══════════════════════════════════════════════════════════
     DATA + LOGIC
══════════════════════════════════════════════════════════ -->
    <script>
    /* ─── PRODUCT DATA ─────────────────────────────────────── */
    const PRODUCTS = [{
            id: 0,
            num: '01',
            name: 'Plateau d\'Œufs Fermiers Beldi',
            nameShort: 'Œufs Fermiers',
            nameItalic: 'Fermiers Beldi',
            arabic: 'بيض بلدي طازج',
            unit: 'Plateau de 15 unités · Ramassés à l\'aube',
            price: '25',
            priceUnit: 'DH / plateau',
            badge: '★ Le plus demandé',
            badgeBg: 'rgba(212,136,60,.85)',
            accent: '#d4883c',
            rating: '4.9',
            reviews: '124 avis',
            freshness: 'Ramassés ce matin',
            images: [
                'https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?auto=format&fit=crop&w=1200&h=900&q=83',
                'https://images.unsplash.com/photo-1587486913049-53fc88980cfc?auto=format&fit=crop&w=1200&h=900&q=83',
                'https://images.unsplash.com/photo-1559598467-f8b76c8155d0?auto=format&fit=crop&w=1200&h=900&q=83',
            ],
            imgFallbacks: [
                'https://images.unsplash.com/photo-1484557052118-f32bd25b45b5?auto=format&fit=crop&w=1200&h=900&q=80',
                'https://images.unsplash.com/photo-1506976785307-8732e854ad03?auto=format&fit=crop&w=1200&h=900&q=80',
                'https://images.unsplash.com/photo-1498654896293-37aacf113fd9?auto=format&fit=crop&w=1200&h=900&q=80',
            ],
            desc: 'Nos poules vivent en plein air, se nourrissent naturellement de grains et d\'herbes fraîches. Chaque œuf est <strong>ramassé à la main chaque matin à 5h00</strong>, inspecté à contre-jour et emballé délicatement. Le jaune est d\'un orange profond — signe d\'une alimentation saine et sans aucun artifice chimique.',
            trust: [{
                    icon: '🌿',
                    text: '100% sans antibiotiques ni hormones'
                },
                {
                    icon: '🐓',
                    text: 'Poules élevées en plein air'
                },
                {
                    icon: '🕔',
                    text: 'Récoltés à 5h · livrés avant midi'
                },
                {
                    icon: '✓',
                    text: 'Inspectés œuf par œuf'
                },
            ],
            story: [{
                    q: 'Comment nos poules sont-elles élevées ?',
                    a: 'Nos 200 poules circulent librement sur 3 hectares de prairie. Elles se nourrissent de grains biologiques, d\'insectes et d\'herbes fraîches selon les saisons. Aucun cage, aucune lumière artificielle — leur rythme suit le soleil.'
                },
                {
                    q: 'Quelle est la fraîcheur garantie ?',
                    a: 'Nos œufs sont récoltés le matin et livrés le jour même ou le lendemain au plus tard. Nous n\'utilisons aucun entrepôt frigorifique — les œufs vont directement de la ferme à votre panier.'
                },
                {
                    q: 'Comment les conserver ?',
                    a: 'À température ambiante hors du réfrigérateur (comme le font nos grand-mères), ils se conservent 3 semaines. Au frais, jusqu\'à 5 semaines. La coquille naturelle les protège parfaitement.'
                },
            ]
        },
        {
            id: 1,
            num: '02',
            name: 'Lait Frais Entier 1L',
            nameShort: 'Lait Frais',
            arabic: 'حليب طازج كامل الدسم',
            unit: 'Bouteille 1 litre · Non pasteurisé',
            price: '12',
            priceUnit: 'DH / litre',
            badge: 'Trait ce matin',
            badgeBg: 'rgba(61,122,85,.85)',
            accent: '#3d7a55',
            rating: '4.8',
            reviews: '96 avis',
            freshness: 'Trait à l\'aube',
            images: [
                'https://images.unsplash.com/photo-1563636619-e9143da7973b?auto=format&fit=crop&w=1200&h=900&q=83',
                'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=1200&h=900&q=83',
                'https://images.unsplash.com/photo-1471194402529-8e0f5a675de6?auto=format&fit=crop&w=1200&h=900&q=83',
            ],
            desc: 'Directement de nos vaches qui paissent dans les prairies aux abords de Casablanca. <strong>Trait à l\'aube, mis en bouteille, sur votre table avant midi.</strong> Un goût que vous reconnaissiez depuis l\'enfance — riche, crémeux, légèrement sucré naturellement. Aucun additif, aucun stabilisant, aucun traitement thermique.',
            trust: [{
                    icon: '🐄',
                    text: 'Vaches nourries à l\'herbe fraîche'
                },
                {
                    icon: '🚫',
                    text: 'Non pasteurisé · Non homogénéisé'
                },
                {
                    icon: '⏱️',
                    text: 'Trait à 4h · Livré avant midi'
                },
                {
                    icon: '🧪',
                    text: 'Testé chaque lot en laboratoire'
                },
            ],
            story: [{
                    q: 'Pourquoi du lait non pasteurisé ?',
                    a: 'La pasteurisation détruit certes les bactéries, mais aussi les enzymes bénéfiques, les vitamines thermosensibles et les protéines natives. Notre lait provient de vaches saines, testées régulièrement. La fraîcheur est notre garantie de sécurité naturelle.'
                },
                {
                    q: 'Comment le conserver ?',
                    a: 'Au réfrigérateur, entre 2 et 4°C, jusqu\'à 5 jours. Secouez doucement avant usage — la crème remonte naturellement en surface, c\'est signe d\'authenticité, pas un défaut.'
                },
                {
                    q: 'Proposez-vous un abonnement hebdomadaire ?',
                    a: 'Oui ! Nous pouvons livrer votre commande de lait chaque semaine, avec une priorité de livraison et -10% sur le tarif. Contactez-nous sur WhatsApp pour en savoir plus.'
                },
            ]
        },
        {
            id: 2,
            num: '03',
            name: 'Fromage Beldi Artisanal',
            nameShort: 'Fromage Beldi',
            arabic: 'جبن بلدي تقليدي',
            unit: '300 grammes · Affiné 2 semaines minimum',
            price: '45',
            priceUnit: 'DH / 300g',
            badge: 'Artisanal',
            badgeBg: 'rgba(176,106,40,.85)',
            accent: '#b06a28',
            rating: '4.9',
            reviews: '67 avis',
            freshness: 'Affiné cette semaine',
            images: [
                'https://images.unsplash.com/photo-1452195100486-9cc805987862?auto=format&fit=crop&w=1200&h=900&q=83',
                'https://images.unsplash.com/photo-1486297678162-eb2a19b0a32d?auto=format&fit=crop&w=1200&h=900&q=83',
                'https://images.unsplash.com/photo-1505253716362-afaea1d3d1af?auto=format&fit=crop&w=1200&h=900&q=83',
            ],
            desc: 'Fabriqué selon les recettes de nos grand-mères, avec le lait frais de nos propres vaches. <strong>Affiné deux semaines minimum dans notre cave naturelle.</strong> Sa texture est ferme, son goût légèrement salé et profond — un fromage qui a du caractère, une histoire. Chaque pièce est façonnée à la main.',
            trust: [{
                    icon: '🧀',
                    text: 'Façonné à la main, pièce par pièce'
                },
                {
                    icon: '🕰️',
                    text: 'Affiné minimum 14 jours'
                },
                {
                    icon: '🥛',
                    text: 'Fabriqué avec notre propre lait'
                },
                {
                    icon: '🚫',
                    text: 'Sans présure chimique'
                },
            ],
            story: [{
                    q: 'Comment est-il fabriqué ?',
                    a: 'Nous chauffons le lait frais du matin, ajoutons notre présure naturelle et laissons cailler. Le caillé est découpé, égoutté dans des moules traditionnels, salé à la main puis placé en cave d\'affinage. Simple, sans raccourcis.'
                },
                {
                    q: 'Comment le servir ?',
                    a: 'À température ambiante (sortez-le 30 minutes avant de servir) avec du pain chobz chaud, des olives et un filet d\'huile d\'olive. Il se marie aussi très bien avec du miel de thym du Moyen Atlas.'
                },
            ]
        },
        {
            id: 3,
            num: '04',
            name: 'Yaourt Naturel Maison',
            nameShort: 'Yaourt Naturel',
            arabic: 'زبادي طبيعي',
            unit: 'Pot 500 ml · Fermenté 24h',
            price: '18',
            priceUnit: 'DH / 500ml',
            badge: 'Sans additifs',
            badgeBg: 'rgba(22,59,38,.85)',
            accent: '#163b26',
            rating: '4.8',
            reviews: '88 avis',
            freshness: 'Préparé ce matin',
            images: [
                'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=1200&h=900&q=83',
                'https://images.unsplash.com/photo-1505252585461-04db1eb84625?auto=format&fit=crop&w=1200&h=900&q=83',
                'https://images.unsplash.com/photo-1571212515416-fef01fc43637?auto=format&fit=crop&w=1200&h=900&q=83',
            ],
            desc: 'Fermenté lentement pendant 24 heures avec nos ferments lactiques naturels issus de notre culture maison. <strong>Aucun sucre ajouté, aucun conservateur, aucun épaississant artificiel.</strong> Une texture onctueuse obtenue uniquement par le temps et la qualité du lait. Disponible nature ou avec un filet de miel du Moyen Atlas.',
            trust: [{
                    icon: '⏱️',
                    text: 'Fermenté 24h · Texture naturelle'
                },
                {
                    icon: '🚫',
                    text: '0 sucre · 0 conservateur · 0 additif'
                },
                {
                    icon: '🍯',
                    text: 'Option miel du Moyen Atlas'
                },
                {
                    icon: '🥛',
                    text: 'Fabriqué avec notre lait frais'
                },
            ],
            story: [{
                    q: 'Qu\'est-ce qui le différencie du yaourt du supermarché ?',
                    a: 'Les yaourts industriels sont épaissis avec des amidons modifiés, de la gélatine ou des pectines. Notre texture vient uniquement d\'un lait riche en matière grasse et d\'une fermentation longue et lente. Vous sentez la différence à la première cuillère.'
                },
                {
                    q: 'Combien de temps se conserve-t-il ?',
                    a: 'Au réfrigérateur, il se conserve jusqu\'à 10 jours. Comme il ne contient aucun conservateur, nous vous recommandons de le consommer dans la première semaine pour profiter de tout son goût et de ses probiotiques actifs.'
                },
            ]
        },
        {
            id: 4,
            num: '05',
            name: 'Pack Famille de la Semaine',
            nameShort: 'Pack Famille',
            arabic: 'حزمة العائلة الأسبوعية',
            unit: 'Œufs + Lait + Fromage + Yaourt · 1 semaine',
            price: '120',
            priceUnit: 'DH / semaine',
            badge: 'Économisez 30 DH',
            badgeBg: 'rgba(212,136,60,.85)',
            accent: '#d4883c',
            rating: '5.0',
            reviews: '53 avis',
            freshness: 'Livraison hebdomadaire',
            images: [
                'https://images.unsplash.com/photo-1498654896293-37aacf113fd9?auto=format&fit=crop&w=1200&h=900&q=83',
                'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&h=900&q=83',
                'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?auto=format&fit=crop&w=1200&h=900&q=83',
            ],
            desc: 'Tout ce qu\'une famille marocaine a besoin pour une semaine de petits-déjeuners et de repas authentiques. <strong>Un plateau d\'œufs (15 unités), deux litres de lait frais, un fromage beldi et deux pots de yaourt naturel</strong> — livrés ensemble le même matin, dans un panier isotherme réutilisable offert.',
            trust: [{
                    icon: '🧺',
                    text: 'Panier isotherme réutilisable offert'
                },
                {
                    icon: '📅',
                    text: 'Abonnement hebdomadaire possible'
                },
                {
                    icon: '💰',
                    text: '30 DH d\'économie vs. à l\'unité'
                },
                {
                    icon: '🚚',
                    text: 'Livraison gratuite incluse'
                },
            ],
            story: [{
                    q: 'Que contient exactement le pack ?',
                    a: '1 plateau d\'œufs (15 pièces) + 2L de lait frais entier + 1 fromage beldi 300g + 2 pots de yaourt naturel 500ml. Le tout livré dans un panier isotherme réutilisable qui garde les produits frais pendant le transport.'
                },
                {
                    q: 'Puis-je personnaliser le pack ?',
                    a: 'Oui ! Contactez-nous sur WhatsApp et nous pouvons adapter les quantités selon la taille de votre famille. 2L de lait en plus, un fromage supplémentaire — nous nous adaptons à vos besoins chaque semaine.'
                },
                {
                    q: 'Comment fonctionne l\'abonnement hebdomadaire ?',
                    a: 'Commandez votre premier pack, puis dites-nous quel jour vous souhaitez être livré chaque semaine. Nous vous contactons le matin de la livraison pour confirmer, et vous payez à la réception. Pas d\'engagement, pause possible à tout moment.'
                },
            ]
        }
    ];

    /* ─── CURSOR ───────────────────────────────────────────── */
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
    });
    (function loop() {
        rx += (mx - rx) * .11;
        ry += (my - ry) * .11;
        curR.style.transform = `translate(${rx-16}px,${ry-16}px)`;
        requestAnimationFrame(loop);
    })();
    document.querySelectorAll('a,button').forEach(el => {
        el.addEventListener('mouseenter', () => curR.classList.add('big'));
        el.addEventListener('mouseleave', () => curR.classList.remove('big'));
    });



    /* ─── NAV SCROLL ──────────────────────────────────────── */
    const nav = document.getElementById('main-nav');

    function updateNavState() {
        nav.classList.toggle('scrolled', window.scrollY > 1);
    }
    window.addEventListener('scroll', updateNavState, {
        passive: true
    });
    updateNavState();

    /* ─── SCROLL REVEAL ───────────────────────────────────── */
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('v');
                obs.unobserve(e.target);
            }
        });
    }, {
        threshold: .08,
        rootMargin: '0px 0px -40px 0px'
    });
    document.querySelectorAll('.rv,.rv-l,.rv-r').forEach(el => obs.observe(el));

    /* ─── CART ────────────────────────────────────────────── */
    let cartCount = 0;
    const cartN = document.getElementById('cartN');
    let toastTimer;

    function showToast(title, body) {
        const t = document.getElementById('toast');
        document.getElementById('toast-title').textContent = title;
        document.getElementById('toast-body').textContent = body;
        t.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => t.classList.remove('show'), 3000);
    }

    function addCart(name, price) {
        cartCount++;
        cartN.textContent = cartCount;
        cartN.classList.add('pop');
        setTimeout(() => cartN.classList.remove('pop'), 280);
        showToast('Ajouté au panier ✓', `${name} — ${price}`);
    }

    /* ─── PAGE TRANSITIONS ────────────────────────────────── */
    function showProducts(e) {
        if (e) e.preventDefault();
        document.getElementById('page-detail').classList.add('hidden');
        document.getElementById('page-products').classList.remove('hidden');
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    function showDetail(idx) {
        const p = PRODUCTS[idx];
        // Populate
        document.getElementById('detail-breadcrumb').textContent = p.nameShort;
        document.getElementById('detail-num').textContent = `${p.num} / 05`;
        document.getElementById('detail-arabic').textContent = p.arabic;
        document.getElementById('detail-unit').textContent = p.unit;
        document.getElementById('detail-rating').textContent = p.rating;
        const detailRevN = Array.isArray(p.reviews) ? p.reviews.length : (parseInt(p.reviews) || 0);
        document.getElementById('detail-reviews').textContent = `(${detailRevN})`;
        document.getElementById('detail-price').textContent = p.price;
        document.getElementById('detail-price-unit').textContent = p.priceUnit;
        document.getElementById('detail-freshness').innerHTML = `<div class="freshness-dot"></div>${p.freshness}`;
        document.getElementById('detail-desc').innerHTML = p.desc;
        document.getElementById('qty-input').value = 1;

        // Title with italic
        const titleEl = document.getElementById('detail-title');
        titleEl.innerHTML = p.name.replace(p.nameShort, `<em>${p.nameShort}</em>`);

        // Badge
        const badge = document.getElementById('detail-badge');
        badge.textContent = p.badge;
        badge.style.background = p.badgeBg;

        // CTA button accent
        const addBtn = document.getElementById('detail-add-btn');
        addBtn.style.background = p.accent;
        addBtn.style.color = '#fff';
        addBtn.dataset.name = p.name;
        addBtn.dataset.price = p.price;

        // Main image
        const mainImg = document.getElementById('detail-img-main');
        mainImg.querySelector('img').src = p.images[0];
        mainImg.querySelector('img').onerror = function() {
            this.src = p.imgFallbacks ? p.imgFallbacks[0] : '';
        };

        // Thumbnails
        const thumbsEl = document.getElementById('detail-thumbs');
        thumbsEl.innerHTML = '';
        p.images.forEach((src, i) => {
            const fb = p.imgFallbacks ? p.imgFallbacks[i] : '';
            thumbsEl.innerHTML += `
      <div class="detail-thumb ${i===0?'active':''}" onclick="switchThumb(this,'${src}','${fb}')">
        <img src="${src}" onerror="this.src='${fb}'" alt="">
      </div>`;
        });

        // Trust items
        const trustEl = document.getElementById('detail-trust');
        trustEl.innerHTML = p.trust.map(t => `
    <div class="trust-item">
      <div class="trust-item-icon" style="background:${p.accent}22;color:${p.accent}">${t.icon}</div>
      <span>${t.text}</span>
    </div>`).join('');

        // Story accordion
        const storyEl = document.getElementById('detail-story');
        storyEl.innerHTML = p.story.map((s, i) => `
    <div class="story-block" onclick="toggleStory(this)">
      <div class="story-block-header">
        <span>${s.q}</span>
        <span class="story-block-icon">+</span>
      </div>
      <div class="story-block-body">
        <p class="story-block-text">${s.a}</p>
      </div>
    </div>`).join('');

        // Other products
        const others = PRODUCTS.filter(pr => pr.id !== idx).slice(0, 3);
        const ogEl = document.getElementById('other-grid');
        ogEl.innerHTML = others.map(pr => `
    <div class="op-card" onclick="showDetail(${pr.id})">
      <img src="${pr.images[0]}" onerror="this.src='${pr.imgFallbacks?pr.imgFallbacks[0]:''}'" alt="${pr.nameShort}">
      <div class="op-card-overlay"></div>
      <div class="op-card-info">
        <div class="op-card-name">${pr.nameShort}</div>
        <div class="op-card-price">${pr.price} DH</div>
        <button class="op-card-btn">Voir le produit →</button>
      </div>
    </div>`).join('');

        // Switch page
        document.getElementById('page-products').classList.add('hidden');
        document.getElementById('page-detail').classList.remove('hidden');
        window.scrollTo({
            top: 0,
            behavior: 'instant'
        });

        // Trigger reveal on detail elements
        setTimeout(() => {
            document.querySelectorAll('#page-detail .rv, #page-detail .rv-l, #page-detail .rv-r').forEach(
            el => {
                el.classList.add('v');
            });
        }, 80);
    }

    function switchThumb(el, src, fallback) {
        document.querySelectorAll('.detail-thumb').forEach(t => t.classList.remove('active'));
        el.classList.add('active');
        const main = document.getElementById('detail-img-main').querySelector('img');
        main.style.opacity = 0;
        setTimeout(() => {
            main.src = src;
            main.onerror = () => {
                main.src = fallback
            };
            main.style.opacity = 1;
        }, 200);
        main.style.transition = 'opacity .2s';
    }

    function changeQty(d) {
        const inp = document.getElementById('qty-input');
        let v = parseInt(inp.value) || 1;
        v = Math.max(1, Math.min(20, v + d));
        inp.value = v;
    }

    function addCartFromDetail() {
        const btn = document.getElementById('detail-add-btn');
        const qty = document.getElementById('qty-input').value;
        addCart(btn.dataset.name, `${btn.dataset.price} DH × ${qty}`);
    }

    function orderWhatsapp() {
        showToast('Redirection WhatsApp', 'Ouverture de WhatsApp…');
    }

    function toggleStory(el) {
        el.classList.toggle('open');
    }

    /* ─── FILTER PILLS (visual only on list page) ─────────── */
    // (pills are not rendered on products page in this version; kept for reference)
    </script>
    <?php include __DIR__ . '/./assets/inc/footer.php'; ?>

</body>

</html>