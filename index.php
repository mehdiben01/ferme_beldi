<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bayt Bio — Du producteur à votre table</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&family=Amiri:ital,wght@0,400;0,700;1,400&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="./assets/css/global.css" />
    <link rel="stylesheet" href="./assets/css/index.css" />
    
  
  </head>

  <body>
    <!-- Custom cursor -->
    <!-- <div class="cursor" id="cursor"></div>
    <div class="cursor-ring" id="cursor-ring"></div> -->

    <!-- ─── NAV ──────────────────────────────────────────────── -->
<?php include __DIR__ . '/./assets/inc/header.php'; ?>

    <!-- ─── HERO ──────────────────────────────────────────────── -->
    <!-- ─── HERO — VIDEO ──────────────────────────────────────── -->
    <section class="hero">
      <!-- Image de fond -->
      <div class="hero-video-wrap">
        <img src="././assets/images/home.png" alt="Bayt Bio" />
      </div>

      <!-- Overlay dégradé -->
      <div class="hero-video-overlay"></div>

      <!-- Cercles décoratifs -->
      <div class="hero-circle hero-circle-1"></div>
      <div class="hero-circle hero-circle-2"></div>

      <!-- Contenu texte -->
      <div class="hero-content">
        <p class="hero-arabic">خيرات بلادي، توصل حتى لعندك عادي</p>
        <h1 class="hero-headline">
          <span class="word">Du</span>&nbsp;<span class="word">producteur</span
          ><br />
          <em
            ><span class="word">à</span>&nbsp;<span class="word">votre</span
            >&nbsp;<span class="word">table</span></em
          >
        </h1>
        <p class="hero-sub">
          Des produits naturels, frais et soigneusement sélectionnés pour retrouver le vrai goût du quotidien.
        </p>
        <div class="hero-ctas">
          <a href="#products" class="btn-primary">Découvrir nos produits</a>
          <a href="#story" class="btn-ghost">Commander maintenant</a>
        </div>
        <p style="margin-top:18px;font-size:.72rem;letter-spacing:.18em;text-transform:uppercase;color:rgba(250,248,245,.72);max-width:620px;line-height:1.7;">
          Œufs fermiers • Lben naturel • Beurre artisanal • Produits du quotidien
        </p>
      </div>

      <!-- Image décorative en bas -->
      <img src="./hero.png" alt="" class="hero-bottom-img" />

      <div class="hero-scroll-hint">Défiler</div>
      <div class="hero-year">2018</div>
    </section>

    <!-- ─── MARQUEE ─────────────────────────────────────────── -->
    <div class="marquee-strip">
      <div class="marquee-track" id="marquee">
        <div class="marquee-item">
          Livraison Express Casa & Rabat
          <span class="marquee-dot"></span> Produits 100% Naturels
          <span class="marquee-dot"></span> Paiement à la livraison
          <span class="marquee-dot"></span> Trait chaque matin à l'aube
          <span class="marquee-dot"></span> Satisfait ou remboursé
          <span class="marquee-dot"></span> Certifié sans antibiotiques
          <span class="marquee-dot"></span> من المزرعة لمائدتك
          <span class="marquee-dot"></span> Livraison Express Casa & Rabat
          <span class="marquee-dot"></span> Produits 100% Naturels
          <span class="marquee-dot"></span> Paiement à la livraison
          <span class="marquee-dot"></span> Trait chaque matin à l'aube
          <span class="marquee-dot"></span> Satisfait ou remboursé
          <span class="marquee-dot"></span> Certifié sans antibiotiques
          <span class="marquee-dot"></span> من المزرعة لمائدتك
          <span class="marquee-dot"></span>
        </div>
      </div>
    </div>

    <!-- ─── TRUST PILLARS ──────────────────────────────────── -->
    <div class="trust-section">
      <div style="grid-column:1 / -1;padding:0 0 28px;background:transparent;">
        <p class="section-eyebrow reveal">Nos engagements</p>
        <h2 class="section-title reveal reveal-delay-1">Pourquoi <em>Bayt Bio ?</em></h2>
      </div>
      <div class="trust-pillar reveal">
        <svg
          class="trust-icon"
          viewBox="0 0 44 44"
          fill="none"
          stroke="currentColor"
          stroke-width="1.2"
        >
          <circle cx="22" cy="22" r="20" />
          <path d="M12 22l7 7 13-13" />
        </svg>
        <div class="trust-number">6h</div>
        <div class="trust-label">Fraîcheur maîtrisée</div>
        <p class="trust-desc">
          Un circuit court pour préserver la qualité au maximum.
        </p>
      </div>
      <div class="trust-pillar reveal reveal-delay-1">
        <svg
          class="trust-icon"
          viewBox="0 0 44 44"
          fill="none"
          stroke="currentColor"
          stroke-width="1.2"
        >
          <path
            d="M22 4l4.5 9 10 1.5-7.2 7 1.7 10-9-4.7-9 4.7 1.7-10-7.2-7 10-1.5z"
          />
        </svg>
        <div class="trust-number">4.9/5</div>
        <div class="trust-label">Satisfaction client</div>
        <p class="trust-desc">
          Des clients fidèles qui reviennent pour la qualité et le goût.
        </p>
      </div>
      <div class="trust-pillar reveal reveal-delay-2">
        <svg
          class="trust-icon"
          viewBox="0 0 44 44"
          fill="none"
          stroke="currentColor"
          stroke-width="1.2"
        >
          <rect x="6" y="12" width="32" height="20" rx="2" />
          <path d="M6 18h32M14 26h4M22 26h8" />
        </svg>
        <div class="trust-number">0</div>
        <div class="trust-label">Compromis sur la qualité</div>
        <p class="trust-desc">
          Nous privilégions la naturalité, la simplicité et la confiance.
        </p>
      </div>
      <div class="trust-pillar reveal reveal-delay-3">
        <svg
          class="trust-icon"
          viewBox="0 0 44 44"
          fill="none"
          stroke="currentColor"
          stroke-width="1.2"
        >
          <path
            d="M22 6c-9 0-16 5.4-16 12 0 4.4 2.8 8.3 7 10.6L11 38l8-4c1 .2 2 .3 3 .3 9 0 16-5.4 16-12S31 6 22 6z"
          />
        </svg>
        <div class="trust-number">24h</div>
        <div class="trust-label">Commande traitée rapidement</div>
        <p class="trust-desc">
          Un service pensé pour répondre vite et bien.
        </p>
      </div>
    </div>

    <!-- ─── PRODUCTS ───────────────────────────────────────── -->
    <section class="products-section" id="products">
      <div class="products-header">
        <div>
          <p class="section-eyebrow reveal">Nos favoris</p>
          <h2 class="section-title reveal reveal-delay-1">
            Les <em>plus demandés</em>
          </h2>
          <p style="margin-top:14px;font-size:.92rem;line-height:1.8;color:var(--text-muted);max-width:720px;">
            Des produits appréciés pour leur authenticité, leur fraîcheur et leur goût généreux.
          </p>
        </div>
        <a href="#" class="see-all reveal">Voir tous nos produits</a>
      </div>

      <!-- <div class="filter-pills reveal">
        <button class="pill active">Tous</button>
        <button class="pill">Œufs Fermiers</button>
        <button class="pill">Lait Frais</button>
        <button class="pill">Fromages & Beurre</button>
        <button class="pill">Yaourts</button>
        <button class="pill">Packs Famille</button>
      </div> -->

      <div class="products-grid">
        <!-- FEATURED CARD -->
        <div
          class="product-card featured reveal-left"
          data-product="Plateau d'œufs fermiers"
          data-price="25"
        >
          <div class="product-img-wrap">
            <img src="././assets/images/oeufs.png" alt="Plateau d'œufs fermiers" class="product-img" />
          </div>
          <div class="product-overlay"></div>
          <div class="product-arabic">بيض بلدي</div>
          <div class="product-info">
            <span class="product-badge">Fraîcheur</span>
            <div class="product-name">Plateau d'œufs fermiers</div>
            <div class="product-tagline">
              Des œufs frais, naturels et riches en goût, parfaits pour la maison et la cuisine du quotidien.
            </div>
            <div class="product-footer">
              <div class="product-price">
                25 DH <span>/ plateau de 15</span>
              </div>
              <button
                class="product-add-btn"
                onclick="addToCart(this)"
                title="Ajouter"
              >
                +
              </button>
            </div>
          </div>
        </div>

        <!-- CARD 2 -->
        <div
          class="product-card reveal"
          data-product="Lait frais entier"
          data-price="12"
        >
          <div class="product-img-wrap">
            <img src="././assets/images/lait.png" alt="Lait frais entier" class="product-img" />
          </div>
          <div class="product-overlay"></div>
          <div class="product-arabic">حليب طازج</div>
          <div class="product-info">
            <span class="product-badge olive">Naturel</span>
            <div class="product-name">Lait frais entier</div>
            <div class="product-tagline">
              Un lait doux, naturel et réconfortant, idéal pour les matins en famille.
            </div>
            <div class="product-footer">
              <div class="product-price">12 DH <span>/ litre</span></div>
              <button
                class="product-add-btn"
                onclick="addToCart(this)"
                title="Ajouter"
              >
                +
              </button>
            </div>
          </div>
        </div>

        <!-- CARD 3 -->
        <div
          class="product-card reveal reveal-delay-1"
          data-product="Lben traditionnel"
          data-price="45"
        >
          <div class="product-img-wrap">
            <img src="././assets/images/fromage.png" alt="Lben traditionnel" class="product-img" />
          </div>
          <div class="product-overlay"></div>
          <div class="product-info">
            <span class="product-badge">Traditionnel</span>
            <div class="product-name">Lben traditionnel</div>
            <div class="product-tagline">
              Un lben onctueux, frais et authentique, avec la vraie touche du terroir.
            </div>
            <div class="product-footer">
              <div class="product-price">45 DH <span>/ 300g</span></div>
              <button
                class="product-add-btn"
                onclick="addToCart(this)"
                title="Ajouter"
              >
                +
              </button>
            </div>
          </div>
        </div>

        <!-- CARD 4 -->
        <div
          class="product-card reveal reveal-delay-1"
          data-product="Beurre naturel"
          data-price="18"
        >
          <div class="product-img-wrap">
            <img src="././assets/images/yaourt.png" alt="Beurre naturel" class="product-img" />
          </div>
          <div class="product-overlay"></div>
          <div class="product-info">
            <span class="product-badge olive">Artisanal</span>
            <div class="product-name">Beurre naturel</div>
            <div class="product-tagline">
              Une texture fondante, un goût simple et vrai, à tartiner ou cuisiner.
            </div>
            <div class="product-footer">
              <div class="product-price">18 DH <span>/ 500ml</span></div>
              <button
                class="product-add-btn"
                onclick="addToCart(this)"
                title="Ajouter"
              >
                +
              </button>
            </div>
          </div>
        </div>

        <!-- CARD 5 — Pack -->
        <div
          class="product-card reveal reveal-delay-2"
          data-product="Fromage frais nature"
          data-price="120"
        >
          <div class="product-img-wrap">
            <img src="././assets/images/pack2.png" alt="Fromage frais nature" class="product-img" />
          </div>
          <div class="product-overlay"></div>
          <div class="product-info">
            <span class="product-badge sand">Doux</span>
            <div class="product-name">Fromage frais nature</div>
            <div class="product-tagline">
              Une option douce et équilibrée, parfaite pour un petit-déjeuner naturel.
            </div>
            <div class="product-footer">
              <div class="product-price">120 DH <span>/ semaine</span></div>
              <button
                class="product-add-btn"
                onclick="addToCart(this)"
                title="Ajouter"
              >
                +
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="products-section" id="all-products">
      <div class="products-header">
        <div>
          <p class="section-eyebrow reveal">Sélection essentielle</p>
          <h2 class="section-title reveal reveal-delay-1">
            Nos <em>produits</em>
          </h2>
          <p style="margin-top:14px;font-size:.92rem;line-height:1.8;color:var(--text-muted);max-width:720px;">
            Une sélection essentielle, naturelle et généreuse.
          </p>
        </div>
        <a href="#" class="see-all reveal">Voir tous nos produits</a>
      </div>

      <div class="products-grid-standard">
        <div
          class="product-card reveal"
          data-product="Petit pack d'œufs"
          data-price="18"
        >
          <div class="product-img-wrap">
            <img src="././assets/images/oeufs.png" alt="Petit pack d'œufs" class="product-img" />
          </div>
          <div class="product-overlay"></div>
          <div class="product-arabic">بيض بلدي</div>
          <div class="product-info">
            <span class="product-badge olive">Essentiel</span>
            <div class="product-name">Petit pack d'œufs</div>
            <div class="product-tagline">
              La base du quotidien, avec une fraîcheur que l'on sent dès l'ouverture.
            </div>
            <div class="product-footer">
              <div class="product-price">18 DH <span>/ boîte de 6</span></div>
              <button
                class="product-add-btn"
                onclick="addToCart(this)"
                title="Ajouter"
              >
                +
              </button>
            </div>
          </div>
        </div>

        <div
          class="product-card reveal reveal-delay-1"
          data-product="Lait frais entier"
          data-price="10"
        >
          <div class="product-img-wrap">
            <img src="././assets/images/lait.png" alt="Lait frais entier" class="product-img" />
          </div>
          <div class="product-overlay"></div>
          <div class="product-arabic">حليب</div>
          <div class="product-info">
            <span class="product-badge">Doux</span>
            <div class="product-name">Lait frais entier</div>
            <div class="product-tagline">
              Un lait naturel, doux et savoureux, pensé pour la famille.
            </div>
            <div class="product-footer">
              <div class="product-price">10 DH <span>/ litre</span></div>
              <button
                class="product-add-btn"
                onclick="addToCart(this)"
                title="Ajouter"
              >
                +
              </button>
            </div>
          </div>
        </div>

        <div
          class="product-card reveal reveal-delay-2"
          data-product="Fromage frais nature"
          data-price="20"
        >
          <div class="product-img-wrap">
            <img src="././assets/images/fromage.png" alt="Fromage frais nature" class="product-img" />
          </div>
          <div class="product-overlay"></div>
          <div class="product-info">
            <span class="product-badge sand">Raffiné</span>
            <div class="product-name">Fromage frais nature</div>
            <div class="product-tagline">
              Une texture légère et un goût simple, authentique et raffiné.
            </div>
            <div class="product-footer">
              <div class="product-price">20 DH <span>/ 200g</span></div>
              <button
                class="product-add-btn"
                onclick="addToCart(this)"
                title="Ajouter"
              >
                +
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ─── STORY ───────────────────────────────────────────── -->
    <section class="story-section" id="story">
      <div class="story-img-side">
        <div class="story-img-overlay"></div>
      </div>

      <div class="story-text-side">
        <p class="section-eyebrow reveal">Notre Histoire</p>
        <h2 class="section-title reveal reveal-delay-1">
          Une <em>passion familiale</em><br />depuis 2018
        </h2>

        <p class="story-body reveal reveal-delay-2">
          Bayt Bio est né d'une idée simple : remettre le vrai goût au centre du quotidien.
          Depuis nos débuts, nous avançons avec la même exigence : proposer des produits naturels, frais et sincères, dans le respect de la terre, de la tradition et des familles qui nous font confiance.
          <br /><br />
          Nous croyons qu'un bon produit ne doit pas seulement nourrir.
          Il doit rassurer, rassembler et rappeler les choses simples qui comptent vraiment.
        </p>

        <div class="story-signature reveal reveal-delay-3">Le goût vrai. La qualité sans compromis.</div>
        <div class="story-since reveal reveal-delay-3">
          من الأصل… كنرجعو ليكم خيرات بلادنا، كيفما خاصها تكون.
        </div>

        <div style="margin-top: 48px" class="reveal reveal-delay-4">
          <a href="#" class="btn-primary">Découvrir notre histoire</a>
        </div>

        <!-- Floating stats -->
        <div class="story-stat stat-1 reveal-right">
          <div class="story-stat-num">800+</div>
          <div class="story-stat-label">Familles fidèles</div>
        </div>
        <div
          class="story-stat stat-2 reveal-right"
          style="transition-delay: 0.2s"
        >
          <div class="story-stat-num">6ans</div>
          <div class="story-stat-label">D'expérience</div>
        </div>
      </div>
    </section>

    <!-- ─── PROCESS ─────────────────────────────────────────── -->
    <section class="process-section">
      <div class="process-header">
        <div>
          <p class="section-eyebrow reveal">Comment ça fonctionne ?</p>
          <h2 class="section-title reveal reveal-delay-1">
            Comment ça<br /><em>fonctionne ?</em>
          </h2>
        </div>
        <p class="process-desc reveal reveal-delay-2">
          Un processus simple, clair et pensé pour vous livrer des produits de qualité sans effort.
        </p>
      </div>

      <div class="process-steps">
        <div class="process-step reveal">
          <div class="process-step-num">01</div>
          <div class="process-step-time">Step 01</div>
          <div class="process-step-title">Réception & tri</div>
          <p class="process-step-desc">
            Nous sélectionnons les produits avec attention dès leur arrivée.
          </p>
        </div>
        <div class="process-step reveal reveal-delay-1">
          <div class="process-step-num">02</div>
          <div class="process-step-time">Step 02</div>
          <div class="process-step-title">Contrôle qualité</div>
          <p class="process-step-desc">
            Chaque produit est vérifié pour garantir fraîcheur, aspect et conformité.
          </p>
        </div>
        <div class="process-step reveal reveal-delay-2">
          <div class="process-step-num">03</div>
          <div class="process-step-time">Step 03</div>
          <div class="process-step-title">Conditionnement</div>
          <p class="process-step-desc">
            Les produits sont préparés avec soin pour préserver leur qualité.
          </p>
        </div>
        <div class="process-step reveal reveal-delay-3">
          <div class="process-step-num">04</div>
          <div class="process-step-time">Step 04</div>
          <div class="process-step-title">Chez vous</div>
          <p class="process-step-desc">
            La commande arrive rapidement, prête à être consommée ou préparée.
          </p>
        </div>
      </div>
    </section>

    <!-- ─── TESTIMONIALS ───────────────────────────────────── -->
    <section class="testimonials-section">
      <p class="section-eyebrow reveal">Ils nous font confiance</p>
      <h2 class="section-title reveal reveal-delay-1">
        Ce que disent<br /><em>nos clients</em>
      </h2>
      <p class="reviews-subtitle reveal reveal-delay-2">
        La confiance se construit dans les petites choses : le goût, la fraîcheur et le service.
      </p>

      <div class="testimonials-grid">
        <div class="testimonial-card reveal-left">
          <div class="verified-badge">Vérifié</div>
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">
            “Les œufs et le lben ont vraiment un goût différent. On sent la qualité dès la première commande.”
          </p>
          <div class="testimonial-author">
            <div class="author-avatar">N</div>
            <div>
              <div class="author-name">Nadia A.</div>
              <div class="author-detail">Cliente vérifiée</div>
            </div>
          </div>
        </div>

        <div class="testimonial-card reveal">
          <div class="verified-badge" style="color: var(--cream)">Vérifié</div>
          <div class="testimonial-stars" style="color: var(--terra-light)">
            ★★★★★
          </div>
          <p class="testimonial-text">
            “Service rapide, produits frais et présentation très propre. Bayt Bio donne confiance.”
          </p>
          <div class="testimonial-author">
            <div class="author-avatar">Y</div>
            <div>
              <div class="author-name">Yassine M.</div>
              <div class="author-detail">Client vérifié</div>
            </div>
          </div>
        </div>

        <div class="testimonial-card reveal-right">
          <div class="verified-badge">Vérifié</div>
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">
            “J’ai aimé le côté simple, naturel et authentique. Exactement ce qu’on cherchait pour la famille.”
          </p>
          <div class="testimonial-author">
            <div class="author-avatar">S</div>
            <div>
              <div class="author-name">Salma E.</div>
              <div class="author-detail">Cliente vérifiée</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ─── CTA SECTION ────────────────────────────────────── -->
    <section class="cta-section">
      <div>
        <p class="section-eyebrow reveal">Prêt à commander ?</p>
        <h2 class="section-title reveal reveal-delay-1">
          Commandez <em>maintenant</em>,<br />livrez demain matin
        </h2>
        <p class="cta-arabic reveal reveal-delay-2">
          خيرات بلادي، توصل حتى لعندك عادي
        </p>
        <p style="margin-top:16px;font-size:1rem;line-height:1.8;color:rgba(250,248,245,.72);max-width:680px;">
          Bayt Bio vous accompagne avec des produits naturels, soigneusement préparés et livrés dans les meilleurs délais.
        </p>
      </div>
      <div class="cta-buttons reveal-right">
        <button class="btn-whatsapp">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
            <path
              d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"
            />
          </svg>
          Commander sur WhatsApp
        </button>
        <button class="btn-outline-cream">Voir nos produits</button>
      </div>
    </section>

    <!-- ─── FOOTER ─────────────────────────────────────────── -->
    <footer>
      <div class="footer-top">
        <div class="footer-brand">
          <a href="#" class="footer-logo">
            <div class="nav-logo-mark" style="width: 22px; height: 22px"></div>
            Bayt Bio | بيت بيو
          </a>
          <p class="footer-tagline">
            De la ferme à votre table. Naturellement.
          </p>
          <p class="footer-arabic">خيرات بلادي، توصل حتى لعندك عادي</p>
          <a href="#" class="footer-whatsapp">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
              <path
                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"
              />
            </svg>
            Commander sur WhatsApp
          </a>
        </div>

        <div>
          <p class="footer-col-title">Produits</p>
          <ul class="footer-links">
            <li><a href="ferme-beldi-products.php">Œufs fermiers</a></li>
            <li><a href="ferme-beldi-products.php">Lait frais</a></li>
            <li><a href="ferme-beldi-products.php">Lben naturel</a></li>
            <li><a href="ferme-beldi-products.php">Beurre naturel</a></li>
            <li><a href="ferme-beldi-products.php">Fromage frais</a></li>
          </ul>
        </div>

        <div>
          <p class="footer-col-title">Services</p>
          <ul class="footer-links">
            <li><a href="#">Commande rapide</a></li>
            <li><a href="#">Livraison locale</a></li>
            <li><a href="#">Produits frais</a></li>
            <li><a href="#">Service client</a></li>
          </ul>
        </div>

        <div>
          <p class="footer-col-title">Contact</p>
          <div class="footer-contact-item">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.5"
            >
              <path
                d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.67A2 2 0 012 1h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.91 8.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"
              />
            </svg>
            Téléphone : 06 XX XX XX XX
          </div>
          <div class="footer-contact-item">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.5"
            >
              <path
                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"
              />
              <polyline points="22,6 12,13 2,6" />
            </svg>
            WhatsApp : 06 XX XX XX XX
          </div>
          <div class="footer-contact-item">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.5"
            >
              <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
              <circle cx="12" cy="10" r="3" />
            </svg>
            Adresse : Casablanca, Maroc
          </div>
          <div class="footer-contact-item">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.5"
            >
              <circle cx="12" cy="12" r="9" />
              <path d="M12 7v5l3 2" />
            </svg>
            Horaires : Lun-Sam · 8h-20h
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <p class="footer-copy">
          © 2026 Bayt Bio. Tous droits réservés.
        </p>
        <div class="footer-socials">
          <a href="#" class="social-link">f</a>
          <a href="#" class="social-link">
            <svg
              width="13"
              height="13"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.5"
            >
              <rect x="2" y="2" width="20" height="20" rx="5" />
              <circle cx="12" cy="12" r="4" />
              <circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" />
            </svg>
          </a>
          <a href="#" class="social-link">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
              <path
                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"
              />
            </svg>
          </a>
        </div>
      </div>
    </footer>

    <!-- Floating WhatsApp -->
    <a href="https://wa.me/212600000000" class="float-wa" aria-label="WhatsApp">
      <svg width="26" height="26" viewBox="0 0 24 24" fill="white">
        <path
          d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"
        />
      </svg>
    </a>

    <!-- Toast -->
    <div class="toast" id="toast">
      <div class="toast-title">Ajouté au panier ✓</div>
      <div id="toast-msg">Produit ajouté avec succès</div>
    </div>

    <script>
      // ── Custom cursor ──
      const cursor = document.getElementById("cursor");
      const ring = document.getElementById("cursor-ring");
      let mx = 0,
        my = 0,
        rx = 0,
        ry = 0;
      document.addEventListener("mousemove", (e) => {
        mx = e.clientX;
        my = e.clientY;
        //cursor.style.transform = `translate(${mx - 5}px, ${my - 5}px)`;
      });
      function animateCursor() {
        rx += (mx - rx) * 0.12;
        ry += (my - ry) * 0.12;
        ring.style.transform = `translate(${rx - 18}px, ${ry - 18}px)`;
        requestAnimationFrame(animateCursor);
      }
      // animateCursor();

      // ── Nav scroll effect ──
      const nav = document.getElementById("main-nav");
      window.addEventListener("scroll", () => {
        nav.classList.toggle("scrolled", window.scrollY > 1);
      });

      // ── Scroll reveal ──
      const reveals = document.querySelectorAll(
        ".reveal, .reveal-left, .reveal-right, .reveal-delay-1, .reveal-delay-2, .reveal-delay-3, .reveal-delay-4",
      );
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((e) => {
            if (e.isIntersecting) {
              e.target.classList.add("visible");
              observer.unobserve(e.target);
            }
          });
        },
        { threshold: 0.1, rootMargin: "0px 0px -50px 0px" },
      );
      reveals.forEach((el) => observer.observe(el));

      // ── Cart ──
      let cartCount = 0;
      const cartEl = document.getElementById("cart-count");
      const toast = document.getElementById("toast");
      const toastMsg = document.getElementById("toast-msg");
      let toastTimer;

      function addToCart(btn) {
        const card = btn.closest(".product-card");
        const name = card.dataset.product;
        const price = card.dataset.price;
        cartCount++;
        cartEl.textContent = cartCount;
        cartEl.style.transform = "scale(1.4)";
        setTimeout(() => (cartEl.style.transform = "scale(1)"), 300);
        // Animate btn
        btn.textContent = "✓";
        btn.style.background = "var(--olive)";
        setTimeout(() => {
          btn.textContent = "+";
          btn.style.background = "";
        }, 1400);
        // Toast
        toastMsg.textContent = `${name} — ${price} DH`;
        toast.classList.add("show");
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove("show"), 3200);
      }

      // ── Filter pills ──
      document.querySelectorAll(".pill").forEach((pill) => {
        pill.addEventListener("click", function () {
          document
            .querySelectorAll(".pill")
            .forEach((p) => p.classList.remove("active"));
          this.classList.add("active");
        });
      });

      // ── Marquee clone ──
      const track = document.getElementById("marquee");
      track.innerHTML += track.innerHTML;

      // ── Parallax on hero ──
      window.addEventListener("scroll", () => {
        const y = window.scrollY;
        const heroLeft = document.querySelector(".hero-left");
        if (heroLeft && y < window.innerHeight) {
          heroLeft.style.transform = `translateY(${y * 0.18}px)`;
        }
      });
    </script>
  </body>
</html>
