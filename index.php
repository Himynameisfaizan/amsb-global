<?php
include_once 'includes/header.php';

// ---- 1. Dynamic Banners (Hero Slider) ----
$banners = q("SELECT id, banner_path, title, description, link_url FROM banners WHERE status = 1 ORDER BY display_order ASC, id DESC LIMIT 5");
if (!$banners) {
    $banners = q("SELECT id, banner_path, title, description, link_url FROM banners ORDER BY display_order ASC, id DESC LIMIT 3");
}
$slides = [];
$banner_fb = ['photo-1596040033229-a9821ebd058d', 'photo-1588252303782-cb80119abd6d', 'photo-1615485500704-8e990f9900f7'];
foreach ($banners as $i => $b) {
    $slides[] = [
        'img'   => img($b['banner_path'] ?? '', 'banners', un($banner_fb[$i % 3], 1600)),
        'title' => txt($b['title'] ?? ''),
        'desc'  => txt($b['description'] ?? ''),
        'link'  => trim((string)($b['link_url'] ?? '')) ?: url('products/')
    ];
}
if (!$slides) {
    $slides[] = [
        'img'   => un('photo-1596040033229-a9821ebd058d', 1600),
        'title' => '100% Pure Red Chilli Powder & Turmeric Powder in Bulk',
        'desc'  => 'Direct wholesale supply from Wankaner, Morbi (Gujarat) with GST invoice, E-Way bill & Pan-India road transport.',
        'link'  => url('products/')
    ];
}

// ---- 2. Dynamic About Section ----
$A = q("SELECT title, content, image_url FROM about_sections ORDER BY section_order ASC, id ASC LIMIT 1")[0] ?? [];
$about_desc = txt($A['content'] ?? '');
if ($about_desc === '' || stripos($about_desc, 'Huchol') !== false) {
    $about_desc = 'AMSB GLOBAL is a reliable B2B wholesale spice trading firm headquartered in Wankaner, Morbi, Gujarat, India. Led by Mahir Bhai, we specialize in delivering 100% pure, unadulterated Red Chilli Powder and High-Curcumin Turmeric Powder to wholesalers, masala repackers, namkeen units, and HoReCa buyers across India. With a strong focus on natural colour, honest grading, and timely GST + E-Way bill dispatch, we are committed to being your trusted long-term trade partner.';
}
$about_img = img($A['image_url'] ?? '', 'about_us', un('photo-1588252303782-cb80119abd6d', 1100));

// ---- 3. Dynamic Products ("Check Our Products" - Clean 3-Column Showcase) ----
$prod_fb = [
    'photo-1588252303782-cb80119abd6d',
    'photo-1615485500704-8e990f9900f7',
    'photo-1596040033229-a9821ebd058d',
    'photo-1532336414038-cf19250c5757'
];
$prods = [];
foreach (q("SELECT p.id, p.pro_name, p.short_desc, p.description, p.pro_img, p.slug_url, c.categories AS cat
            FROM products p
            LEFT JOIN categories c ON (c.cate_id = p.pro_cate OR c.id = p.pro_cate)
            WHERE p.is_disabled = 0
            GROUP BY p.id
            ORDER BY p.id ASC
            LIMIT 6") as $i => $r) {
    $n = txt($r['pro_name'] ?? '');
    if ($n === '') continue;
    $raw_im = preg_split('/[,|;"]+/', trim(stripslashes((string)($r['pro_img'] ?? '')), '[]" '))[0] ?? '';
    $short  = txt($r['short_desc'] ?? '', 120) ?: txt($r['description'] ?? '', 120) ?: '100% pure wholesale spice grade packed in moisture-safe 5 to 50 kg lined bags.';
    $prods[] = [
        'name'  => $n,
        'short' => $short,
        'img'   => img($raw_im, 'products', un($prod_fb[$i % 4], 700)),
        'url'   => !empty($r['slug_url']) ? url('product/' . urlencode($r['slug_url'])) : url('product-details.php?id=' . (int)$r['id'])
    ];
}

// ---- 4. Dynamic Categories (Full-Bleed Image Overlay Tiles) ----
$cat_fb = [
    'photo-1588252303782-cb80119abd6d',
    'photo-1615485500704-8e990f9900f7',
    'photo-1596040033229-a9821ebd058d',
    'photo-1532336414038-cf19250c5757'
];
$cats = [];
foreach (q("SELECT categories, slug_url, image FROM categories WHERE status = 1 ORDER BY id ASC LIMIT 8") as $i => $c) {
    $cats[] = [
        'name' => txt($c['categories']),
        'url'  => url('category/' . urlencode($c['slug_url']) . '/'),
        'img'  => img($c['image'] ?? '', 'categories', un($cat_fb[$i % 4], 800))
    ];
}

// ---- 5. Grade Chart Data (Desktop Full Table + Mobile Clean Tabbed Spec Cards) ----
$grade_groups = [
    'chilli' => [
        'label' => 'Red Chilli Powder',
        'sub'   => 'Lal Mirch',
        'tab'   => 'Red Chilli',
        'rows'  => [
            [
                'grade'    => 'Teja (S17) High-Heat',
                'hsn'      => '09042211',
                'metric_l' => 'ASTA Colour',
                'metric_v' => '45 – 65 ASTA',
                'shade_l'  => 'Heat Level',
                'shade_v'  => '75K – 95K+ SHU',
                'mesh'     => '60 – 80 Mesh',
                'moisture' => 'Max 10%',
                'packing'  => '10 / 25 / 50 KG',
                'moq'      => '200 – 500 KG'
            ],
            [
                'grade'    => 'Sannam (S4) Commercial',
                'hsn'      => '09042211',
                'metric_l' => 'ASTA Colour',
                'metric_v' => '60 – 100 ASTA',
                'shade_l'  => 'Heat Level',
                'shade_v'  => '20K – 45K SHU',
                'mesh'     => '40 – 80 Mesh',
                'moisture' => 'Max 10%',
                'packing'  => '5 / 10 / 25 / 50 KG',
                'moq'      => '200 – 500 KG'
            ],
            [
                'grade'    => 'Kashmiri / Byadgi Colour',
                'hsn'      => '09042211',
                'metric_l' => 'ASTA Colour',
                'metric_v' => '120 – 160+ ASTA',
                'shade_l'  => 'Heat Level',
                'shade_v'  => 'Below 15K SHU',
                'mesh'     => '60 Mesh',
                'moisture' => 'Max 10.5%',
                'packing'  => '5 / 10 / 25 KG',
                'moq'      => '200 – 500 KG'
            ],
        ]
    ],
    'turmeric' => [
        'label' => 'Turmeric Powder',
        'sub'   => 'Haldi',
        'tab'   => 'Turmeric',
        'rows'  => [
            [
                'grade'    => 'High-Curcumin Grade',
                'hsn'      => '09103030',
                'metric_l' => 'Curcumin',
                'metric_v' => '3.5% – 5.5%+',
                'shade_l'  => 'Natural Shade',
                'shade_v'  => 'Deep Golden',
                'mesh'     => '60 – 100 Mesh',
                'moisture' => 'Max 9.5%',
                'packing'  => '5 / 10 / 25 / 50 KG',
                'moq'      => '200 – 500 KG'
            ],
            [
                'grade'    => 'Salem / Erode Golden',
                'hsn'      => '09103030',
                'metric_l' => 'Curcumin',
                'metric_v' => '2.5% – 3.5%',
                'shade_l'  => 'Natural Shade',
                'shade_v'  => 'Bright Yellow',
                'mesh'     => '60 – 80 Mesh',
                'moisture' => 'Max 10%',
                'packing'  => '5 / 10 / 25 / 50 KG',
                'moq'      => '200 – 500 KG'
            ],
        ]
    ],
    'dispatch' => [
        'label' => 'Pan-India Dispatch',
        'sub'   => 'From Wankaner',
        'tab'   => 'Dispatch',
        'rows'  => [
            [
                'grade'    => 'Part Truck Load (PTL)',
                'hsn'      => 'GST + E-Way',
                'metric_l' => 'Delivery Time',
                'metric_v' => 'GJ: 1–2d | India: 3–5d',
                'shade_l'  => 'Mode',
                'shade_v'  => 'Daily Road Transport',
                'mesh'     => 'All India Mandis',
                'moisture' => 'Inner-Lined Bags',
                'packing'  => '200 KG – 5 MT',
                'moq'      => 'Courier Sample Ready'
            ],
            [
                'grade'    => 'Full Truck Load (FTL)',
                'hsn'      => 'GST + E-Way',
                'metric_l' => 'Verification',
                'metric_v' => 'Weighbridge + Video',
                'shade_l'  => 'Mode',
                'shade_v'  => 'Direct Factory Loading',
                'mesh'     => 'All India Mandis',
                'moisture' => 'Custom / Neutral',
                'packing'  => '10 MT – 25 MT',
                'moq'      => 'Monthly Rate Lock'
            ],
        ]
    ]
];
?>

<main id="main" class="home-apex">

    <!-- 1. FULL-WIDTH DYNAMIC HERO BANNER SLIDER -->
    <section class="ax-hero" aria-label="Featured Wholesale Spices">
        <div class="ax-slider" id="heroSlider">
            <?php foreach ($slides as $idx => $sl): ?>
            <div class="ax-slide <?= $idx === 0 ? 'active' : '' ?>">
                <img class="ax-slide-bg" src="<?= e($sl['img']) ?>" alt="<?= e($sl['title'] ?: 'AMSB GLOBAL Bulk Spices') ?>" <?= $idx === 0 ? '' : 'loading="lazy"' ?>>
                <div class="ax-slide-shade"></div>
                <?php if ($sl['title'] !== ''): ?>
                <div class="wrap ax-slide-inner">
                    <div class="ax-hero-box">
                        <span class="ax-eyebrow"><i class="fa-solid fa-certificate"></i> Wankaner, Morbi (Gujarat) &bull; B2B Spice Trade</span>
                        <?php if ($idx === 0): ?>
                        <h1><?= e($sl['title']) ?></h1>
                        <?php else: ?>
                        <h2><?= e($sl['title']) ?></h2>
                        <?php endif; ?>
                        <?php if ($sl['desc']): ?>
                        <p><?= e($sl['desc']) ?></p>
                        <?php endif; ?>
                        <div class="ax-hero-badges">
                            <span><i class="fa-solid fa-award"></i> Pure Quality</span>
                            <span><i class="fa-solid fa-ban"></i> Zero Dyes</span>
                            <span><i class="fa-solid fa-file-invoice"></i> GST &amp; E-Way</span>
                            <span><i class="fa-solid fa-truck-fast"></i> Pan-India</span>
                        </div>
                        <div class="ax-hero-btns">
                            <a href="<?= e($sl['link']) ?>" class="btn">Explore Products</a>
                            <a href="https://wa.me/<?= e($wa) ?>?text=<?= rawurlencode($brand['wa_msg']) ?>" target="_blank" rel="noopener" class="btn wa-btn"><i class="fa-brands fa-whatsapp"></i> WhatsApp <?= e($brand['founder']) ?></a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>

            <?php if (count($slides) > 1): ?>
            <div class="ax-slider-controls">
                <button type="button" class="ax-arrow ax-prev" id="heroPrev" aria-label="Previous slide"><i class="fa-solid fa-chevron-left"></i></button>
                <div class="ax-dots" id="heroDots" aria-label="Slide indicators">
                    <?php foreach ($slides as $idx => $_): ?>
                    <button type="button" class="ax-dot <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>" aria-label="Go to slide <?= $idx + 1 ?>"></button>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="ax-arrow ax-next" id="heroNext" aria-label="Next slide"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
            <?php endif; ?>
        </div>

        <!-- Bottom Spice Ticker Strip -->
        <div class="ax-hero-strip">
            <div class="wrap ax-strip-row">
                <a href="<?= e(url('category/red-chilli-powder/')) ?>"><i class="fa-solid fa-pepper-hot"></i> RED CHILLI POWDER</a>
                <a href="<?= e(url('category/turmeric-powder/')) ?>"><i class="fa-solid fa-sun"></i> TURMERIC POWDER</a>
                <a href="<?= e(url('product/teja-s17-high-heat-chilli-powder')) ?>"><i class="fa-solid fa-fire-flame-curved"></i> TEJA S17 CHILLI</a>
                <a href="<?= e(url('product/kashmiri-chilli-powder-high-colour')) ?>"><i class="fa-solid fa-droplet"></i> KASHMIRI MIRCH</a>
                <a href="<?= e(url('product/salem-grade-golden-haldi-powder')) ?>"><i class="fa-solid fa-mortar-pestle"></i> SALEM GOLDEN HALDI</a>
            </div>
        </div>
    </section>

    <!-- 2. 50/50 SPLIT DARK NAVY ABOUT BAND (Dynamic from about_sections) -->
    <section class="ax-about-split" id="about">
        <div class="ax-ab-left">
            <div class="ax-ab-inner">
                <span class="ax-ab-hi">Hi, We Are <?= e($brand['name']) ?> !</span>
                <p><?= e($about_desc) ?></p>
                <div class="ax-ab-meta">
                    <span><i class="fa-solid fa-user-tie"></i> Led by <?= e($brand['founder']) ?></span>
                    <span><i class="fa-solid fa-location-dot"></i> Wankaner, Morbi - 363621</span>
                </div>
                <a href="<?= e(url('about/')) ?>" class="btn ax-ab-btn">Read Company Profile <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="ax-ab-right">
            <?= pic($about_img, 'AMSB GLOBAL Bulk Red Chilli Powder & Turmeric Powder Trading in Wankaner, Morbi') ?>
        </div>
    </section>

    <!-- 3. CHECK OUR PRODUCTS (Clean Centered 3-Column Showcase - Dynamic) -->
    <section class="ax-sec ax-products" id="products">
        <div class="wrap">
            <div class="ax-heading">
                <h2>Check Our Products</h2>
                <div class="ax-divider"><span></span></div>
            </div>

            <div class="ax-prod-grid">
                <?php foreach ($prods as $p): ?>
                <article class="ax-pcard">
                    <a class="ax-pimg" href="<?= e($p['url']) ?>">
                        <?= pic($p['img'], $p['name']) ?>
                    </a>
                    <h3><a href="<?= e($p['url']) ?>"><?= e($p['name']) ?></a></h3>
                    <p><?= e($p['short']) ?></p>
                    <a class="ax-read-btn" href="<?= e($p['url']) ?>">READ MORE</a>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="ax-center-cta">
                <a href="<?= e(url('products/')) ?>" class="btn d">View Complete Wholesale Catalogue</a>
            </div>
        </div>
    </section>

    <!-- 4. FULL-WIDTH IMAGE OVERLAY CATEGORIES GRID (Dynamic) -->
    <?php if ($cats): ?>
    <section class="ax-cat-section" id="categories" aria-label="Spice Categories">
        <div class="ax-cat-grid">
            <?php foreach ($cats as $c): ?>
            <a class="ax-cat-tile" href="<?= e($c['url']) ?>">
                <?= pic($c['img'], $c['name']) ?>
                <div class="ax-cat-overlay">
                    <h3><?= e($c['name']) ?></h3>
                    <span>View Bulk Grades <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- 5. WHY WE'RE YOUR PERFECT CHOICE (50/50 Split + Trust Seal + AMSB Soft Cyan Panel) -->
    <section class="ax-why-wrap" id="why-us">
        <div class="ax-trust-seal" aria-label="100% Pure Wholesale Trade Verified">
            <div class="ats-ring">
                <i class="fa-solid fa-star"></i>
                <strong>100% PURE</strong>
                <small>GST VERIFIED TRADE</small>
            </div>
        </div>

        <div class="ax-why-grid">
            <div class="ax-why-left">
                <?= pic(un('photo-1588252303782-cb80119abd6d', 1000), 'Fresh Red Chillies and Pure Spices - AMSB GLOBAL') ?>
                <div class="ax-why-oval">
                    <h2>Why We’re Your<br>Perfect Choice</h2>
                </div>
            </div>

            <div class="ax-why-right">
                <div class="ax-feat-grid">
                    <div class="ax-feat">
                        <div class="ax-fico"><i class="fa-solid fa-thumbs-up"></i></div>
                        <span>Top Quality At Competitive Wholesale Prices</span>
                    </div>
                    <div class="ax-feat">
                        <div class="ax-fico"><i class="fa-solid fa-user-tie"></i></div>
                        <span>Direct Founder Trade Desk (<?= e($brand['founder']) ?>)</span>
                    </div>
                    <div class="ax-feat">
                        <div class="ax-fico"><i class="fa-solid fa-leaf"></i></div>
                        <span>Zero Artificial Colors, Sudan Dye or Starch</span>
                    </div>
                    <div class="ax-feat">
                        <div class="ax-fico"><i class="fa-solid fa-box-open"></i></div>
                        <span>Moisture-Free Inner-Lined Packing (5–50 KG)</span>
                    </div>
                    <div class="ax-feat">
                        <div class="ax-fico"><i class="fa-solid fa-truck-fast"></i></div>
                        <span>Fast Pan-India Road Transport Dispatch</span>
                    </div>
                    <div class="ax-feat">
                        <div class="ax-fico"><i class="fa-solid fa-file-invoice"></i></div>
                        <span>100% Clean GST Invoice &amp; E-Way Bill</span>
                    </div>
                    <div class="ax-feat">
                        <div class="ax-fico"><i class="fa-solid fa-vial-circle-check"></i></div>
                        <span>Courier Samples Dispatched in 24–48 Hours</span>
                    </div>
                    <div class="ax-feat">
                        <div class="ax-fico"><i class="fa-solid fa-scale-balanced"></i></div>
                        <span>Exact Net Weight &amp; Sample-Matched Lots</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. WHOLESALE SPICE GRADE & PAN-INDIA TRADE MATRIX (Desktop Table + Mobile Tabbed Spec Cards) -->
    <section class="ax-sec ax-chart-sec" id="grade-chart">
        <div class="wrap">
            <div class="ax-chart-box">
                <div class="ax-chart-head">
                    <span class="ax-chart-pill">Commercial Specifications</span>
                    <h2>AMSB GLOBAL Wholesale Trade &amp; Spice Specification Chart</h2>
                    <p>Transparent commercial parameters, HSN billing codes, bulk bag options &amp; dispatch timelines from Wankaner, Morbi (Gujarat)</p>
                </div>

                <!-- DESKTOP TABLE VIEW (> 768px) -->
                <div class="ax-table-scroll ax-desktop-chart">
                    <table class="ax-table">
                        <thead>
                            <tr>
                                <th>Product Line</th>
                                <th>Commercial Grade / Variety</th>
                                <th>HSN Code</th>
                                <th>ASTA / Curcumin</th>
                                <th>Heat / Shade</th>
                                <th>Mesh Size</th>
                                <th>Moisture</th>
                                <th>Bulk Packing</th>
                                <th>Trial MOQ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($grade_groups as $gkey => $grp): ?>
                                <?php foreach ($grp['rows'] as $ridx => $row): ?>
                                <tr>
                                    <?php if ($ridx === 0): ?>
                                    <td class="ax-tgroup" rowspan="<?= count($grp['rows']) ?>">
                                        <?= e($grp['label']) ?><br><small>(<?= e($grp['sub']) ?>)</small>
                                    </td>
                                    <?php endif; ?>
                                    <td><strong><?= e($row['grade']) ?></strong></td>
                                    <td><?= e($row['hsn']) ?></td>
                                    <td><?= e($row['metric_v']) ?></td>
                                    <td><?= e($row['shade_v']) ?></td>
                                    <td><?= e($row['mesh']) ?></td>
                                    <td><?= e($row['moisture']) ?></td>
                                    <td><?= e($row['packing']) ?></td>
                                    <td><?= e($row['moq']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- MOBILE TABBED SPEC CARDS VIEW (<= 768px — Zero Cut-off, 100% Readable) -->
                <div class="ax-mobile-chart" id="mobileGradeChart">
                    <div class="ax-mc-tabs" role="tablist" aria-label="Select Spice Specification Category">
                        <?php $firstTab = true; foreach ($grade_groups as $gkey => $grp): ?>
                        <button type="button"
                                class="ax-mc-tab <?= $firstTab ? 'active' : '' ?>"
                                role="tab"
                                aria-selected="<?= $firstTab ? 'true' : 'false' ?>"
                                data-target="mc-panel-<?= e($gkey) ?>">
                            <?= e($grp['tab']) ?>
                        </button>
                        <?php $firstTab = false; endforeach; ?>
                    </div>

                    <?php $firstPanel = true; foreach ($grade_groups as $gkey => $grp): ?>
                    <div class="ax-mc-panel <?= $firstPanel ? 'active' : '' ?>" id="mc-panel-<?= e($gkey) ?>" role="tabpanel">
                        <?php foreach ($grp['rows'] as $row): ?>
                        <div class="ax-mc-card">
                            <div class="ax-mc-head">
                                <div>
                                    <small><?= e($grp['label']) ?></small>
                                    <h3><?= e($row['grade']) ?></h3>
                                </div>
                                <span class="ax-mc-hsn"><?= e($row['hsn']) ?></span>
                            </div>
                            <div class="ax-mc-specs">
                                <div class="ax-mc-kv"><span><?= e($row['metric_l']) ?></span><strong><?= e($row['metric_v']) ?></strong></div>
                                <div class="ax-mc-kv"><span><?= e($row['shade_l']) ?></span><strong><?= e($row['shade_v']) ?></strong></div>
                                <div class="ax-mc-kv"><span>Mesh / Route</span><strong><?= e($row['mesh']) ?></strong></div>
                                <div class="ax-mc-kv"><span>Moisture / Pack</span><strong><?= e($row['moisture']) ?></strong></div>
                                <div class="ax-mc-kv"><span>Bulk Packing</span><strong><?= e($row['packing']) ?></strong></div>
                                <div class="ax-mc-kv"><span>Trial MOQ</span><strong><?= e($row['moq']) ?></strong></div>
                            </div>
                            <div class="ax-mc-foot">
                                <a href="https://wa.me/<?= e($wa) ?>?text=<?= rawurlencode('Hello Mahir Bhai (AMSB GLOBAL), please share today’s wholesale rate for ' . $row['grade'] . '.') ?>" target="_blank" rel="noopener" class="ax-mc-wa">
                                    <i class="fa-brands fa-whatsapp"></i> Get Rate for This Grade
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php $firstPanel = false; endforeach; ?>
                </div>

            </div>
        </div>
    </section>

    <!-- 7. COMPACT DIRECT WHOLESALE RATE CTA BAR -->
    <section class="ax-cta-strip">
        <div class="wrap ax-cta-flex">
            <div>
                <span class="ax-cta-tag">Direct Mill Rates &bull; Zero Middlemen</span>
                <h2>Need Today’s Wholesale Rate or Courier Sample?</h2>
                <p>Call or WhatsApp <strong><?= e($brand['founder']) ?> (<?= e($disp_phone) ?>)</strong> directly at our Wankaner, Morbi trade desk.</p>
            </div>
            <div class="ax-cta-btns">
                <a href="<?= e(url('contact/')) ?>" class="btn"><i class="fa-solid fa-file-invoice-dollar"></i> Request Bulk Quote</a>
                <a href="https://wa.me/<?= e($wa) ?>?text=<?= rawurlencode($brand['wa_msg']) ?>" target="_blank" rel="noopener" class="btn wa-btn"><i class="fa-brands fa-whatsapp"></i> WhatsApp Now</a>
            </div>
        </div>
    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Hero Banner Slider + Dot Indicators + Touch Swipe
    const slider  = document.getElementById('heroSlider');
    const slides  = document.querySelectorAll('#heroSlider .ax-slide');
    const dots    = document.querySelectorAll('#heroDots .ax-dot');
    const prevBtn = document.getElementById('heroPrev');
    const nextBtn = document.getElementById('heroNext');
    let cur = 0, timer;

    function showSlide(n) {
        if (!slides.length) return;
        slides[cur].classList.remove('active');
        if (dots[cur]) dots[cur].classList.remove('active');
        cur = (n + slides.length) % slides.length;
        slides[cur].classList.add('active');
        if (dots[cur]) dots[cur].classList.add('active');
    }
    function restartAuto() {
        clearInterval(timer);
        if (slides.length > 1) timer = setInterval(() => showSlide(cur + 1), 5500);
    }
    if (prevBtn) prevBtn.addEventListener('click', () => { showSlide(cur - 1); restartAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { showSlide(cur + 1); restartAuto(); });
    dots.forEach(d => d.addEventListener('click', () => { showSlide(Number(d.dataset.slide || 0)); restartAuto(); }));

    if (slider && slides.length > 1) {
        let sx = 0;
        slider.addEventListener('touchstart', e => { sx = e.touches[0].clientX; }, { passive: true });
        slider.addEventListener('touchend', e => {
            const dx = e.changedTouches[0].clientX - sx;
            if (Math.abs(dx) > 45) {
                showSlide(dx < 0 ? cur + 1 : cur - 1);
                restartAuto();
            }
        }, { passive: true });
    }
    restartAuto();

    // 2. Mobile Grade Chart Tab Switcher
    const mcTabs   = document.querySelectorAll('#mobileGradeChart .ax-mc-tab');
    const mcPanels = document.querySelectorAll('#mobileGradeChart .ax-mc-panel');
    mcTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const targetId = tab.getAttribute('data-target');
            mcTabs.forEach(t => { t.classList.remove('active'); t.setAttribute('aria-selected', 'false'); });
            mcPanels.forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            tab.setAttribute('aria-selected', 'true');
            const panel = document.getElementById(targetId);
            if (panel) panel.classList.add('active');
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
