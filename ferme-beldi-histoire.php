<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Notre Histoire — Ferme Beldi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&family=Amiri:ital,wght@0,400;0,700;1,400&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="./assets/css/global.css">
    <link rel="stylesheet" href="./assets/css/histoire.css">
   
</head>

<body>



    <div id="cur"></div>
    <div id="curR"></div>

    <?php include __DIR__ . '/./assets/inc/header.php'; ?>

    <!-- ════ HERO ════════════════════════════════════════════ -->
    <section class="hero">
        <div class="hero-left">
            <div class="hero-left-bg"></div>
            <div class="hero-calligraphy">بلدي</div>

            <p class="hero-eyebrow">Notre Histoire · منذ 2018</p>
            <h1 class="hero-h1">
                Une passion
                <em>qui nourrit.</em>
            </h1>
            <p class="hero-sub">
                Depuis 2018, notre famille produit des œufs et des produits laitiers 100% naturels selon les méthodes
                traditionnelles marocaines — comme le faisaient nos grands-parents, pour les familles d'aujourd'hui.
            </p>
            <div class="hero-cta-row">
                <button class="btn-terracotta"
                    onclick="document.querySelector('.timeline-section').scrollIntoView({behavior:'smooth'})">Notre
                    parcours →</button>
                <a href="ferme-beldi-products.html" class="btn-outline-light">Voir nos produits</a>
            </div>
            <div class="hero-scroll">
                <div class="scroll-line"></div>
                Découvrir
            </div>
            <div class="hero-year-stamp">2018</div>
        </div>

        <div class="hero-right">
            <!-- tall left cell -->
            <div class="hrc big bg-farm">
                <img src="./assets/images/notre_ferme.png"
                    alt="Notre ferme" onerror="this.style.display='none'">
                <div class="hrc-label">Notre ferme · Casablanca</div>
            </div>
            <!-- top right -->
            <div class="hrc bg-morning">
                <img src="./assets/images/animaux.png"
                    alt="Nos animaux" onerror="this.style.display='none'">
                <div class="hrc-label">Nos animaux</div>
            </div>
            <!-- bottom right -->
            <div class="hrc bg-hand">
                <img src="./assets/images/recolte.png"
                    alt="Récolte à la main" onerror="this.style.display='none'">
                <div class="hrc-label">Récolte à la main</div>
            </div>
        </div>
    </section>

    <!-- ════ MARQUEE ════════════════════════════════════════ -->
    <div class="marquee-bar">
        <div class="marquee-track" id="mq">
            <div class="mi">
                Ferme familiale depuis 2018 <span class="mdot"></span>
                Casablanca & Rabat <span class="mdot"></span>
                100% Naturel <span class="mdot"></span>
                Sans antibiotiques <span class="mdot"></span>
                Élevage en plein air <span class="mdot"></span>
                Récolte quotidienne à l'aube <span class="mdot"></span>
                Paiement à la livraison <span class="mdot"></span>
                من المزرعة لمائدتك <span class="mdot"></span>
                Ferme familiale depuis 2018 <span class="mdot"></span>
                Casablanca & Rabat <span class="mdot"></span>
                100% Naturel <span class="mdot"></span>
                Sans antibiotiques <span class="mdot"></span>
                Élevage en plein air <span class="mdot"></span>
                Récolte quotidienne à l'aube <span class="mdot"></span>
                Paiement à la livraison <span class="mdot"></span>
                من المزرعة لمائدتك <span class="mdot"></span>
            </div>
        </div>
    </div>

    <!-- ════ OPENING QUOTE ══════════════════════════════════ -->
    <div class="opening-quote">
        <p class="oq-label rv">Citation fondatrice</p>
        <div class="oq-content">
            <span class="oq-mark rv">❝</span>
            <p class="oq-text rv d1">
                Il était devenu impossible de trouver des œufs et du lait <em>vraiment frais</em> — comme ceux que nous
                avions grandi en dégustant chez nos grands-parents. Alors nous avons décidé de les faire nous-mêmes.
            </p>
            <p class="oq-attr rv d2">— Youssef Tazi, fondateur de Ferme Beldi</p>
        </div>
    </div>

    <!-- ════ ORIGIN STORY ═══════════════════════════════════ -->
    <section class="origin">
        <div class="origin-img rv">
            <div style="position:absolute;inset:0;background:linear-gradient(145deg,#163b26,#2c2c2c)"></div>
            <img src="./assets/images/famille.png" alt="La ferme"
                onerror="this.style.display='none'">
            <div class="origin-img-ov"></div>
        </div>
        <div class="origin-text">
            <p class="section-eyebrow rv">Pourquoi Ferme Beldi ?</p>
            <h2 class="section-title rv d1">Retourner aux <em>sources.</em></h2>
            <p class="body-text rv d2">
                Tout a commencé par un constat simple et douloureux : en 2018, notre famille cherchait des œufs frais,
                du vrai lait de vache — <strong>des produits comme ceux de notre enfance</strong>, comme ceux que nos
                grands-parents produisaient dans leur douar.
            </p>
            <p class="body-text rv d3">
                Ce que l'on trouvait en supermarché n'avait plus ni goût ni âme. Alors <strong>notre famille a décidé de
                    revenir aux sources</strong>. Nous avons acquis un terracottain aux abords de Casablanca, planté nos
                premières herbes, accueilli nos premières poules et nos premières vaches.
            </p>
            <p class="body-text rv d4">
                Ferme Beldi est née de cette conviction simple : <strong>chaque famille marocaine mérite de manger ce
                    que nos grands-parents mangeaient</strong> — frais, naturel, honnête. Livré directement à leur
                porte.
            </p>
            <div class="origin-signature rv d5">La famille Tazi</div>
            <div class="origin-since rv d5">Fondateurs · Casablanca, 2018</div>

            <div class="stat-float sf1 rv d3">
                <div class="stat-num" data-count="800" data-suffix="+">0</div>
                <div class="stat-lbl">Familles fidèles</div>
            </div>
            <div class="stat-float sf2 rv d4">
                <div class="stat-num" data-count="6" data-suffix=" ans">0</div>
                <div class="stat-lbl">D'expérience</div>
            </div>
        </div>
    </section>

    <!-- ════ STATS BAND ══════════════════════════════════════ -->
    <div class="stats-band">
        <div class="stat-item rv">
            <div class="si-number" data-count="800" data-suffix="+">0+</div>
            <div class="si-label">Familles servies</div>
            <p class="si-desc">À Casablanca et Rabat — et leur nombre grandit chaque semaine.</p>
        </div>
        <div class="stat-item rv d1">
            <div class="si-number" data-count="200" data-suffix="">0</div>
            <div class="si-label">Poules en plein air</div>
            <p class="si-desc">Sur 3 hectares de prairie. Élevées sans cage, sans stress, sans chimie.</p>
        </div>
        <div class="stat-item rv d2">
            <div class="si-number" data-count="6" data-suffix="">0</div>
            <div class="si-label">Ans d'expérience</div>
            <p class="si-desc">Depuis 2018, nous affinons notre savoir-faire jour après jour.</p>
        </div>
        <div class="stat-item rv d3">
            <div class="si-number" data-count="5" data-suffix="h00">0h00</div>
            <div class="si-label">Heure de récolte</div>
            <p class="si-desc">Chaque matin, avant le lever du soleil. La fraîcheur commence là.</p>
        </div>
    </div>

    <!-- ════ TIMELINE ════════════════════════════════════════ -->
    <section class="timeline-section">
        <div class="timeline-header">
            <div>
                <p class="section-eyebrow rv">Notre parcours</p>
                <h2 class="section-title rv d1">Six ans de <em>passion</em><br>et de travail.</h2>
            </div>
            <p class="tl-intro-text rv d2">
                Ferme Beldi n'est pas née d'un business plan. Elle est née d'une <strong>nostalgie du goût vrai</strong>
                et d'une conviction profonde que l'authenticité méritait d'être défendue, une livraison à la fois.
            </p>
        </div>

        <div class="timeline">

            <!-- 2018 -->
            <div class="tl-item rv">
                <div class="tl-text">
                    <div class="tl-milestone"
                        style="background:rgba(212,136,60,.12);color:var(--terracotta);border:1px solid rgba(212,136,60,.22)">
                        ✦ Fondation
                    </div>
                    <div class="tl-year">2018 <small>· Le début</small></div>
                    <h3 class="tl-event-title">La famille <em>plante ses racines</em></h3>
                    <p class="tl-event-desc">
                        Youssef et Fatima Tazi acquièrent 3 hectares de terracottain aux abords de Casablanca. Premières
                        poules arrivées, premiers plans de prairie plantés. La ferme n'a pas encore de nom — elle n'a
                        que de l'espoir et beaucoup de travail à fournir.
                    </p>
                    <p class="tl-event-ar">بداية الرحلة — غرسنا الجذور</p>
                </div>
                <div class="tl-center">
                    <div class="tl-dot"></div>
                </div>
                <div class="tl-visual">
                    <div class="tl-img">
                        <div style="position:absolute;inset:0;background:linear-gradient(145deg,#163b26,#2c2c2c)"></div>
                        <img src="./assets/images/debut.png"
                            alt="2018 - Les débuts" onerror="this.style.display='none'">
                        <div class="tl-img-caption">Casablanca, 2018</div>
                    </div>
                </div>
            </div>

            <!-- 2019 -->
            <div class="tl-item rv d1">
                <div class="tl-text">
                    <div class="tl-milestone"
                        style="background:rgba(61,122,85,.1);color:var(--olive-m);border:1px solid rgba(61,122,85,.2)">
                        ✦ Premières récoltes
                    </div>
                    <div class="tl-year">2019 <small>· La première année</small></div>
                    <h3 class="tl-event-title">Les premiers <em>œufs beldi</em></h3>
                    <p class="tl-event-desc">
                        Nos 50 premières poules commencent à pondre. Les premiers plateaux d'œufs beldi sont livrés à la
                        famille élargie et aux voisins. La réaction est unanime : <em>"C'est le goût de chez nous."</em>
                        La conviction se transforme en certitude.
                    </p>
                    <p class="tl-event-ar">البيض الأول — طعم الأصالة</p>
                </div>
                <div class="tl-center">
                    <div class="tl-dot"></div>
                </div>
                <div class="tl-visual">
                    <div class="tl-img">
                        <div style="position:absolute;inset:0;background:linear-gradient(145deg,#d4883c,#2c2c2c)"></div>
                        <img src="https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?w=800&q=82&fit=crop"
                            alt="2019 - Premiers oeufs" onerror="this.style.display='none'">
                        <div class="tl-img-caption">Les premières récoltes</div>
                    </div>
                </div>
            </div>

            <!-- 2020 -->
            <div class="tl-item rv d1">
                <div class="tl-text">
                    <div class="tl-milestone"
                        style="background:rgba(61,122,85,.1);color:#3d7a55;border:1px solid rgba(61,122,85,.2)">
                        ✦ Expansion
                    </div>
                    <div class="tl-year">2020 <small>· Le lait arrive</small></div>
                    <h3 class="tl-event-title">Nos premières <em>vaches laitières</em></h3>
                    <p class="tl-event-desc">
                        Malgré une année difficile pour le monde entier, Ferme Beldi accueille ses trois premières
                        vaches. Le lait frais non pasteurisé est ajouté à l'offre. Les clients parlent de "retrouver le
                        goût du lait de campagne" — exactement ce que nous voulions entendre.
                    </p>
                    <p class="tl-event-ar">الحليب الطازج — مذاق الطفولة</p>
                </div>
                <div class="tl-center">
                    <div class="tl-dot"></div>
                </div>
                <div class="tl-visual">
                    <div class="tl-img">
                        <div style="position:absolute;inset:0;background:linear-gradient(145deg,#3d7a55,#2c2c2c)"></div>
                        <img src="https://images.unsplash.com/photo-1563636619-e9143da7973b?w=800&q=82&fit=crop"
                            alt="2020 - Lait frais" onerror="this.style.display='none'">
                        <div class="tl-img-caption">Premières vaches · 2020</div>
                    </div>
                </div>
            </div>

            <!-- 2022 -->
            <div class="tl-item rv d1">
                <div class="tl-text">
                    <div class="tl-milestone"
                        style="background:rgba(176,106,40,.1);color:#b06a28;border:1px solid rgba(176,106,40,.2)">
                        ✦ Savoir-faire artisanal
                    </div>
                    <div class="tl-year">2022 <small>· L'artisanat</small></div>
                    <h3 class="tl-event-title">Fromages & yaourts <em>maison</em></h3>
                    <p class="tl-event-desc">
                        Notre production de lait nous permet d'aller plus loin. Avec les recettes de la mère de Youssef,
                        nous lançons notre fromage beldi artisanal et notre yaourt fermenté 24h. Chaque pièce de fromage
                        est façonnée à la main. Aucun raccourci industriel.
                    </p>
                    <p class="tl-event-ar">الجبن والزبادي — وصفات جدتنا</p>
                </div>
                <div class="tl-center">
                    <div class="tl-dot"></div>
                </div>
                <div class="tl-visual">
                    <div class="tl-img">
                        <div style="position:absolute;inset:0;background:linear-gradient(145deg,#5A3C18,#241808)"></div>
                        <img src="https://images.unsplash.com/photo-1452195100486-9cc805987862?w=800&q=82&fit=crop"
                            alt="2022 - Fromages" onerror="this.style.display='none'">
                        <div class="tl-img-caption">Fromage artisanal · 2022</div>
                    </div>
                </div>
            </div>

            <!-- 2024 -->
            <div class="tl-item rv d1">
                <div class="tl-text">
                    <div class="tl-milestone"
                        style="background:rgba(184,90,40,.12);color:var(--terracotta);border:1px solid rgba(184,90,40,.22)">
                        ✦ Aujourd'hui
                    </div>
                    <div class="tl-year">2024–26 <small>· Et maintenant</small></div>
                    <h3 class="tl-event-title">800+ familles, <em>une mission.</em></h3>
                    <p class="tl-event-desc">
                        Aujourd'hui, plus de 800 familles à Casablanca et Rabat reçoivent leurs produits Ferme Beldi
                        chaque semaine. 200 poules, un troupeau de vaches, une cave d'affinage et une équipe de 8
                        personnes — tous unis autour d'une seule mission : vous livrer l'authenticité.
                    </p>
                    <p class="tl-event-ar">اليوم — ٨٠٠+ عائلة تثق بنا</p>
                </div>
                <div class="tl-center">
                    <div class="tl-dot"></div>
                </div>
                <div class="tl-visual">
                    <div class="tl-img">
                        <div style="position:absolute;inset:0;background:linear-gradient(145deg,#3d7a55,#2c2c2c)"></div>
                        <img src="https://images.unsplash.com/photo-1498654896293-37aacf113fd9?w=800&q=82&fit=crop"
                            alt="2024 - Ferme Beldi aujourd'hui" onerror="this.style.display='none'">
                        <div class="tl-img-caption">Ferme Beldi · 2026</div>
                    </div>
                </div>
            </div>

        </div><!-- /timeline -->
    </section>

    <!-- ════ PULL QUOTE ══════════════════════════════════════ -->
    <div class="pull-quote">
        <div class="pq-left rv">
            <p class="pq-label">Fondatrice</p>
            <p class="pq-author-name">Fatima Tazi</p>
            <p class="pq-author-role">Co-fondatrice & Responsable qualité</p>
        </div>
        <blockquote class="pq-text rv d2">
            "Chaque matin à 5h, quand je ramasse les premiers œufs encore chauds, je pense aux familles qui vont les
            manger au petit-déjeuner. <em>C'est pour elles que nous nous levons si tôt.</em> C'est notre raison d'être."
            <span class="pq-ar">كل صباح، حين أجمع البيض الدافئ، أفكر في العائلات التي ستأكله على الإفطار</span>
        </blockquote>
    </div>

    <!-- ════ THE FARM ════════════════════════════════════════ -->
    <section class="farm-section">
        <div class="farm-header">
            <div>
                <p class="section-eyebrow rv">Notre ferme</p>
                <h2 class="section-title rv d1">3 hectares de <em>nature vraie.</em></h2>
            </div>
            <p class="farm-desc rv d2">
                Située aux abords de Casablanca, notre ferme s'étend sur plusieurs hectares de terracottain verdoyant.
                Nos poules <strong>picorent librement</strong> sous le soleil marocain. Nos vaches <strong>paissent dans
                    des prairies fraîches</strong>, loin de tout produit chimique. La nature fait le travail — nous, on
                l'accompagne avec soin.
            </p>
        </div>
        <div class="farm-mosaic">
            <div class="fm tall bg-farm rvL">
                <img src="./assets/images/hectares.png"
                    alt="La prairie" onerror="this.style.display='none'">
                <div class="fm-overlay"></div>
                <div class="fm-caption">La prairie · 3 hectares</div>
            </div>
            <div class="fm bg-morning rv">
                <img src="./assets/images/vaches.png"
                    alt="Nos animaux" onerror="this.style.display='none'">
                <div class="fm-overlay"></div>
                <div class="fm-caption">Nos vaches laitières</div>
            </div>
            <div class="fm bg-cow rv d1">
                <img src="./assets/images/poules.png"
                    alt="Nos poules" onerror="this.style.display='none'">
                <div class="fm-overlay"></div>
                <div class="fm-caption">Nos poules en plein air</div>
            </div>
            <div class="fm bg-hand rv d1">
                <img src="./assets/images/fromages.png"
                    alt="La cave" onerror="this.style.display='none'">
                <div class="fm-overlay"></div>
                <div class="fm-caption">Cave d'affinage · fromages</div>
            </div>
            <div class="fm bg-farm rv d2">
                <img src="https://images.unsplash.com/photo-1560493676-04071c5f467b?w=700&q=83&fit=crop"
                    alt="La récolte" onerror="this.style.display='none'">
                <div class="fm-overlay"></div>
                <div class="fm-caption">Les prairies verdoyantes</div>
            </div>
        </div>
    </section>

    <!-- ════ DAY IN THE LIFE ═════════════════════════════════ -->
    <section class="daylife">
        <div class="daylife-header">
            <div>
                <p class="section-eyebrow rv">5h00 → 12h00</p>
                <h2 class="section-title rv d1">Une journée à <em>la ferme.</em></h2>
            </div>
            <p class="dl-intro rv d2">
                Entre le lever du soleil et votre table, il se passe <strong>des heures de travail silencieux</strong>.
                Voici ce que nos fermiers font chaque matin pendant que vous dormez encore.
            </p>
        </div>

        <div class="dl-steps">
            <div class="dl-step rv">
                <div class="dl-icon-wrap" style="background:rgba(184,90,40,.1)">01</div>
                <div class="dl-time">5h00</div>
                <div class="dl-title">Lever & Récolte</div>
                <p class="dl-desc">Les fermiers récoltent les œufs encore chauds, un par un, à la main.</p>
            </div>
            <div class="dl-step rv d1">
                <div class="dl-icon-wrap" style="background:rgba(90,106,56,.1)">02</div>
                <div class="dl-time">6h00</div>
                <div class="dl-title">Traite des vaches</div>
                <p class="dl-desc">Traite manuelle dans le calme du petit matin. Le lait est mis en bouteille
                    immédiatement.</p>
            </div>
            <div class="dl-step rv d2">
                <div class="dl-icon-wrap" style="background:rgba(200,144,26,.1)">03</div>
                <div class="dl-time">7h00</div>
                <div class="dl-title">Inspection & tri</div>
                <p class="dl-desc">Chaque œuf est inspecté à contre-jour. Le lait est analysé. Seul le meilleur part.
                </p>
            </div>
            <div class="dl-step rv d3">
                <div class="dl-icon-wrap" style="background:rgba(184,112,48,.1)">04</div>
                <div class="dl-time">8h00</div>
                <div class="dl-title">Emballage</div>
                <p class="dl-desc">Mise en plateaux recyclables, étiquetage avec date et lot. Prêt pour la route.</p>
            </div>
            <div class="dl-step rv d4">
                <div class="dl-icon-wrap" style="background:rgba(90,106,56,.1)">05</div>
                <div class="dl-time">9h–12h</div>
                <div class="dl-title">Livraison chez vous</div>
                <p class="dl-desc">En camion isotherme à travers Casablanca et Rabat. Frais garanti à votre porte.</p>
            </div>
        </div>
    </section>

    <!-- ════ VALUES ══════════════════════════════════════════ -->
    <section class="values-section">
        <div class="values-header">
            <div>
                <p class="section-eyebrow rv">Ce en quoi nous croyons</p>
                <h2 class="section-title rv d1">Nos <em>valeurs.</em></h2>
            </div>
            <p class="values-intro rv d2">
                Ces valeurs ne sont pas des mots sur un site web. Ce sont les principes qui guident <strong>chaque
                    décision que nous prenons</strong>, chaque matin, depuis 2018.
            </p>
        </div>

        <div class="values-grid">
            <div class="val-item rv" style="--accent:#d4883c">
                <div class="val-num" style="color:var(--terracotta)">01</div>
                <div class="val-icon-circle" style="background:rgba(184,90,40,.1);color:var(--terracotta)">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 4c-5.5 0-10 4.5-10 10 0 3.3 2.7 6 6 6 5.5 0 10-4.5 10-10 0-3.3-2.7-6-6-6Z"
                            transform="translate(-2 -2)" />
                        <path d="M12 20c0-4.5 2.2-8.4 6-11" />
                        <path d="M12 20c-1.8-4.2-4.7-7.1-8.5-8.8" />
                    </svg>
                </div>
                <div>
                    <div class="val-title">100% <em>Naturel</em></div>
                    <div class="val-ar">طبيعي بالكامل</div>
                </div>
                <p class="val-desc">Aucun additif, aucun conservateur, aucun antibiotique, aucune hormone. Ce que nous
                    produisons est exactement ce que la nature donne — ni plus, ni moins. C'est notre engagement le plus
                    fondamental.</p>
                <div style="height:2px;background:rgba(184,90,40,.15);border-radius:1px;margin-top:8px">
                    <div style="height:100%;width:100%;background:var(--terracotta);border-radius:1px"></div>
                </div>
            </div>

            <div class="val-item rv d1">
                <div class="val-num" style="color:var(--olive)">02</div>
                <div class="val-icon-circle" style="background:rgba(60,73,38,.1);color:var(--olive)">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-1.5a3.5 3.5 0 0 0-2.5-3.35" />
                        <path d="M16.5 3.5a4 4 0 0 1 0 7.7" />
                    </svg>
                </div>
                <div>
                    <div class="val-title">Famille <em>d'abord</em></div>
                    <div class="val-ar">العائلة أولاً</div>
                </div>
                <p class="val-desc">Nous produisons ce que nous donnons à nos propres enfants. Si ce n'est pas assez bon
                    pour eux, ce n'est pas assez bon pour vous. C'est notre test de qualité ultime — pas un label, pas
                    un certificat.</p>
                <div style="height:2px;background:rgba(60,73,38,.15);border-radius:1px;margin-top:8px">
                    <div style="height:100%;width:80%;background:var(--olive);border-radius:1px"></div>
                </div>
            </div>

            <div class="val-item rv d2">
                <div class="val-num" style="color:#d4883c">03</div>
                <div class="val-icon-circle" style="background:rgba(200,144,26,.1);color:#d4883c">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 20V9" />
                        <path
                            d="M6 9c1.5-1.2 3.1-1.8 4.8-1.8 1.4 0 2.8.4 4.2 1.2 1.5.8 3 .8 4.5 0V19c-1.5.8-3 .8-4.5 0-1.4-.8-2.8-1.2-4.2-1.2C9.1 17.8 7.5 18.4 6 19" />
                        <path d="M6 9c-1.5.8-3 .8-4.5 0V19c1.5.8 3 .8 4.5 0" />
                    </svg>
                </div>
                <div>
                    <div class="val-title">Fièrement <em>Marocain</em></div>
                    <div class="val-ar">فخورون بأصولنا</div>
                </div>
                <p class="val-desc">Produit localement, pour les familles marocaines. Nos recettes viennent de nos
                    grand-mères, notre lait vient de nos prairies, nos livraisons couvrent nos villes. Tout ce que nous
                    faisons est ancré dans notre terre.</p>
                <div style="height:2px;background:rgba(212,136,60,.15);border-radius:1px;margin-top:8px">
                    <div style="height:100%;width:95%;background:#d4883c;border-radius:1px"></div>
                </div>
            </div>

            <div class="val-item rv d3">
                <div class="val-num" style="color:var(--olive-m)">04</div>
                <div class="val-icon-circle" style="background:rgba(90,106,56,.1);color:var(--olive-m)">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M21 12a8.5 8.5 0 0 0-14.5-6" />
                        <path d="M3 12a8.5 8.5 0 0 0 14.5 6" />
                        <path d="M6 4v4h4" />
                        <path d="M18 20v-4h-4" />
                    </svg>
                </div>
                <div>
                    <div class="val-title"><em>Durable</em> & responsable</div>
                    <div class="val-ar">مستدام ومسؤول</div>
                </div>
                <p class="val-desc">Respect de l'environnement, bien-être animal, emballages recyclables. Nous
                    construisons une ferme qui existera encore dans 50 ans — pour nos enfants et les leurs. La
                    durabilité n'est pas une option pour nous, c'est une obligation morale.</p>
                <div style="height:2px;background:rgba(90,106,56,.15);border-radius:1px;margin-top:8px">
                    <div style="height:100%;width:75%;background:var(--olive-m);border-radius:1px"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ════ PEOPLE ═══════════════════════════════════════════ -->
    <!-- <section class="people-section">
  <div class="people-header">
    <p class="section-eyebrow rv">L'équipe</p>
    <h2 class="section-title rv d1">Les visages derrière <em>chaque plateau.</em></h2>
  </div>

  <div class="people-grid">
    <div class="person-card rv">
      <div class="person-img">
        <div class="person-img-bg" style="background:linear-gradient(145deg,#d4883c,#2c2c2c)"></div>
        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=83&fit=crop&crop=face"
             alt="Youssef Tazi" onerror="this.style.display='none'">
        <div class="person-img-ov"></div>
      </div>
      <div class="person-info">
        <div class="person-name">Youssef Tazi</div>
        <div class="person-role">Co-fondateur & Directeur</div>
        <p class="person-quote">"J'ai grandi en mangeant des œufs que ma mère allait chercher chez le fermier voisin. Je veux que mes enfants aient la même chance."</p>
      </div>
    </div>

    <div class="person-card rv d1">
      <div class="person-img">
        <div class="person-img-bg" style="background:linear-gradient(145deg,#163b26,#2c2c2c)"></div>
        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=600&q=83&fit=crop&crop=face"
             alt="Fatima Tazi" onerror="this.style.display='none'">
        <div class="person-img-ov"></div>
      </div>
      <div class="person-info">
        <div class="person-name">Fatima Tazi</div>
        <div class="person-role">Co-fondatrice & Qualité</div>
        <p class="person-quote">"Chaque matin à 5h, je ramasse les œufs encore chauds. Je pense aux familles qui vont les manger. C'est ma motivation quotidienne."</p>
      </div>
    </div>

    <div class="person-card rv d2">
      <div class="person-img">
        <div class="person-img-bg" style="background:linear-gradient(145deg,#3d7a55,#2c2c2c)"></div>
        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=600&q=83&fit=crop&crop=face"
             alt="Hassan" onerror="this.style.display='none'">
        <div class="person-img-ov"></div>
      </div>
      <div class="person-info">
        <div class="person-name">Hassan El Ouafi</div>
        <div class="person-role">Maître fermier</div>
        <p class="person-quote">"Je suis éleveur depuis 20 ans. Ici, les animaux sont traités comme de la famille. Ça se voit dans ce qu'ils produisent."</p>
      </div>
    </div>
  </div>
</section> -->

    <!-- ════ TESTIMONIALS ═══════════════════════════════════ -->
    <!-- <div class="trust-strip">
  <div class="ts-card rv">
    <div class="ts-stars">★★★★★</div>
    <p class="ts-text">"Depuis que je commande chez Ferme Beldi, mes enfants ne veulent plus d'autres œufs. Ils reconnaissent la différence à l'œil nu — le jaune orange, pas jaune pâle."</p>
    <div class="ts-author">
      <div class="ts-av" style="background:rgba(184,90,40,.12);color:var(--terracotta)">N</div>
      <div>
        <div class="ts-name">Nadia K.</div>
        <div class="ts-loc">Casablanca · Cliente depuis 1 an</div>
      </div>
    </div>
  </div>
  <div class="ts-card rv d1">
    <div class="ts-stars">★★★★★</div>
    <p class="ts-text">"Le lait a le goût du lait de ma mère au village. Je n'espérais plus retrouver ça à Casablanca. Merci de garder ces saveurs en vie pour nos enfants."</p>
    <div class="ts-author">
      <div class="ts-av" style="background:rgba(60,73,38,.12);color:var(--olive)">M</div>
      <div>
        <div class="ts-name">Mohamed A.</div>
        <div class="ts-loc">Casablanca · Client depuis 8 mois</div>
      </div>
    </div>
  </div>
  <div class="ts-card rv d2">
    <div class="ts-stars">★★★★★</div>
    <p class="ts-text">"Ce que j'aime chez Ferme Beldi, c'est qu'on sent que ce sont de vraies personnes qui aiment ce qu'elles font. Ça transparaît dans chaque produit."</p>
    <div class="ts-author">
      <div class="ts-av" style="background:rgba(212,136,60,.12);color:#d4883c">S</div>
      <div>
        <div class="ts-name">Soumia B.</div>
        <div class="ts-loc">Rabat · Cliente depuis 6 mois</div>
      </div>
    </div>
  </div>
</div> -->

    <!-- ════ CTA ══════════════════════════════════════════════ -->
    <div class="cta-section">
        <div>
            <p class="cs-eyebrow rv">Prêt à goûter la différence ?</p>
            <h2 class="cs-title rv d1">
                L'histoire continue
                <em>dans votre cuisine.</em>
            </h2>
            <p class="cs-ar rv d2">القصة تستمر على مائدتكم</p>
        </div>
        <div class="cta-btns rv d2">
            <a href="ferme-beldi-products.html" class="btn-white">Découvrir nos produits →</a>
            <button class="btn-wa-cta">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                </svg>
                Commander par WhatsApp
            </button>
        </div>
    </div>



    <a href="#" class="fwa"><svg width="24" height="24" viewBox="0 0 24 24" fill="white">
            <path
                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
        </svg></a>

    <script>
    /* ── CURSOR ──────────────────── */
    const cur = document.getElementById('cur'),
        curR = document.getElementById('curR');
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
        curR.style.transform = `translate(${rx-18}px,${ry-18}px)`;
        requestAnimationFrame(loop);
    })();
    document.querySelectorAll('a,button').forEach(el => {
        el.addEventListener('mouseenter', () => curR.classList.add('h'));
        el.addEventListener('mouseleave', () => curR.classList.remove('h'));
    });

    /* ── NAV ─────────────────────── */
    const nav = document.getElementById('main-nav');

    function updateNavState() {
        nav.classList.toggle('scrolled', scrollY > 1);
    }
    window.addEventListener('scroll', updateNavState, {
        passive: true
    });
    updateNavState();

    /* ── MARQUEE ─────────────────── */
    const mq = document.getElementById('mq');
    mq.innerHTML += mq.innerHTML;

    /* ── SCROLL REVEAL ───────────── */
    const ro = new IntersectionObserver(es =>
        es.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('in');
                ro.unobserve(e.target);
            }
        }), {
            threshold: .07,
            rootMargin: '0px 0px -40px 0px'
        });
    document.querySelectorAll('.rv,.rvL,.rvR,.rvS').forEach(el => ro.observe(el));

    /* ── COUNTER ANIMATION ───────── */
    function animateCounter(el) {
        const target = parseInt(el.dataset.count) || 0;
        const suffix = el.dataset.suffix || '';
        const duration = 1800;
        const start = performance.now();

        function update(now) {
            const pct = Math.min((now - start) / duration, 1);
            // ease out cubic
            const ease = 1 - Math.pow(1 - pct, 3);
            const val = Math.floor(ease * target);
            el.textContent = val + suffix;
            if (pct < 1) requestAnimationFrame(update);
        }
        requestAnimationFrame(update);
    }
    const counterObs = new IntersectionObserver(es =>
        es.forEach(e => {
            if (e.isIntersecting) {
                animateCounter(e.target);
                counterObs.unobserve(e.target);
            }
        }), {
            threshold: .3
        });
    document.querySelectorAll('[data-count]').forEach(el => counterObs.observe(el));

    /* ── PARALLAX HERO ───────────── */
    window.addEventListener('scroll', () => {
        const y = scrollY;
        const hl = document.querySelector('.hero-left');
        if (hl && y < window.innerHeight) {
            hl.style.transform = `translateY(${y*.15}px)`;
        }
    });
    </script>
    <?php include __DIR__ . '/./assets/inc/footer.php'; ?>
</body>

</html>