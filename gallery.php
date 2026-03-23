<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery — Moonlite Hotel</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,600;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --gold: #c9a84c;
            --dark: #0e0e0e;
            --cream: #f7f3ed;
         } /*
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Jost',sans-serif; background:var(--cream); } */

        /* ── HERO ── 
        .gallery-hero {
            background: var(--dark);
            padding: 80px 0 50px;
            text-align: center;
        }*/
             /*
        .gallery-hero .tag {
            font-size:.7rem; letter-spacing:.35em;
            text-transform:uppercase; color:var(--gold);
            display:block; margin-bottom:14px;
        }
        .gallery-hero h1 {
            font-family:'Cormorant Garamond',serif;
            font-weight:300; font-size:clamp(2.4rem,5vw,4rem);
            color:#fff;
        }
        .gallery-hero h1 em { color:var(--gold); font-style:italic; }
        .gold-line { width:50px;height:1px;background:var(--gold);margin:22px auto 0; } */

        /* ── OYO GRID ── */
        .oyo-section { padding: 50px 0 70px; }

        .oyo-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr;
            grid-template-rows: 220px 220px;
            gap: 6px;
            border-radius: 12px;
            overflow: hidden;
        }
        @media(max-width:767px){
            .oyo-grid {
                grid-template-columns: 1fr 1fr;
                grid-template-rows: repeat(3, 180px);
            }
            .oyo-main { grid-row: span 1 !important; }
        }
        @media(max-width:480px){
            .oyo-grid {
                grid-template-columns: 1fr;
                grid-template-rows: repeat(6, 220px);
            }
        }

        .oyo-cell {
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }
        .oyo-main { grid-row: span 2; }

        .oyo-cell img {
            width:100%; height:100%;
            object-fit:cover;
            transition: transform .5s ease;
            display:block;
        }
        .oyo-cell:hover img { transform: scale(1.06); }

        .oyo-cell .hover-ov {
            position:absolute; inset:0;
            background:rgba(0,0,0,.25);
            opacity:0;
            transition:opacity .3s;
        }
        .oyo-cell:hover .hover-ov { opacity:1; }

        .oyo-more {
            position:absolute; inset:0;
            background:rgba(0,0,0,.52);
            display:flex; flex-direction:column;
            align-items:center; justify-content:center;
            color:#fff;
            transition: background .3s;
        }
        .oyo-more:hover { background:rgba(0,0,0,.68); }
        .oyo-more .plus-num {
            font-family:'Cormorant Garamond',serif;
            font-size:2.2rem; font-weight:300;
            line-height:1;
        }
        .oyo-more .plus-label {
            font-size:.72rem; letter-spacing:.2em;
            text-transform:uppercase;
            margin-top:6px; color:#ddd;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        /* ── LIGHTBOX ── */
        #lbOverlay {
            position:fixed; inset:0;
            background:rgba(0,0,0,.95);
            z-index:9999;
            display:none;
            flex-direction:column;
        }
        #lbOverlay.open { display:flex; }

        .lb-topbar {
            display:flex; align-items:center;
            justify-content:space-between;
            padding:14px 24px;
            border-bottom:1px solid rgba(255,255,255,.08);
            flex-shrink:0;
        }
        .lb-topbar .lb-title {
            font-family:'Cormorant Garamond',serif;
            color:#fff; font-size:1.2rem; font-weight:300;
        }
        .lb-topbar .lb-counter {
            font-size:.75rem; letter-spacing:.15em;
            color:#999; text-transform:uppercase;
        }
        .lb-topbar .lb-close-btn {
            background:none; border:none;
            color:#fff; font-size:1.4rem;
            cursor:pointer; opacity:.7;
            transition:opacity .2s; line-height:1;
        }
        .lb-topbar .lb-close-btn:hover { opacity:1; }

        .lb-filters {
            display:flex; gap:6px; flex-wrap:wrap;
            padding:12px 24px;
            border-bottom:1px solid rgba(255,255,255,.06);
            flex-shrink:0;
        }
        .lb-filters button {
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            color:#bbb; font-size:.7rem;
            letter-spacing:.15em; text-transform:uppercase;
            padding:6px 16px; border-radius:30px;
            cursor:pointer; transition:all .25s;
            font-family:'Jost',sans-serif;
        }
        .lb-filters button:hover,
        .lb-filters button.active {
            background: #c9a84c;
            border-color: #c9a84c;
            color:#000;
        }

        .lb-viewer {
            flex:1; display:flex;
            align-items:center; justify-content:center;
            position:relative; padding:10px 70px;
            overflow:hidden;
        }
        .lb-viewer img {
            max-width:100%; max-height:100%;
            object-fit:contain;
            border-radius:4px;
            animation: lbFade .3s ease;
        }
        @keyframes lbFade {
            from{opacity:0;transform:scale(.97)}
            to{opacity:1;transform:scale(1)}
        }
        .lb-nav-btn {
            position:absolute; top:50%;
            transform:translateY(-50%);
            background:rgba(255,255,255,.1);
            border:none; color:#fff;
            width:48px; height:48px;
            border-radius:50%; font-size:1.2rem;
            display:flex; align-items:center; justify-content:center;
            cursor:pointer; transition:background .2s;
        }
        .lb-nav-btn:hover { background:rgba(255,255,255,.25); }
        .lb-prev-btn { left:14px; }
        .lb-next-btn { right:14px; }

        .lb-caption {
            text-align:center; padding:12px;
            flex-shrink:0;
        }
        .lb-caption span {
            font-size:.72rem; letter-spacing:.2em;
            text-transform:uppercase; color:#888;
        }
        .lb-caption strong {
            color:#e8d49a;
            font-weight:400; display:block;
            font-family:'Cormorant Garamond',serif;
            font-size:1rem; margin-top:2px;
        }

        .lb-thumbs {
            display:flex; gap:6px; overflow-x:auto;
            padding:10px 20px 16px;
            flex-shrink:0;
            scrollbar-width:thin;
            scrollbar-color:rgba(255,255,255,.2) transparent;
        }
        .lb-thumbs::-webkit-scrollbar { height:4px; }
        .lb-thumbs::-webkit-scrollbar-thumb { background:rgba(255,255,255,.2); border-radius:2px; }

        .lb-thumb {
            flex-shrink:0; width:72px; height:52px;
            border-radius:4px; overflow:hidden;
            cursor:pointer; opacity:.5;
            transition:opacity .2s, outline .2s;
            outline:2px solid transparent;
        }
        .lb-thumb.active { opacity:1; outline-color: #c9a84c;}
        .lb-thumb img { width:100%;height:100%;object-fit:cover; }
/*         
        .gallery-footer {
            background:var(--dark); color:#555;
            text-align:center; padding:24px;
            font-size:.72rem; letter-spacing:.1em;
        }
        .gallery-footer a { color:var(--gold); text-decoration:none; } 
        */
    </style>
</head>
<body>

    <?php
    //  GALLERY DATA — apni images yahan add karo   'cat' options: exterior | rooms | dining | facilities

    $gallery = [

        ['src'=>'image/room1.avif', 'cat'=>'Hotel',   'title'=>'Hotel Photo'],
        ['src'=>'image/room2.avif','cat'=>'exterior', 'title'=>'Sunrise Terrace'],
        ['src'=>'image/room3.webp', 'cat'=>'exterior',   'title'=>'Night View'],
        ['src'=>'image/room4.jpg','cat'=>'rooms',    'title'=>'starehe'],
        ['src'=>'image/room5.webp', 'cat'=>'rooms',     'title'=>'Chief Guest Suite'],
        ['src'=>'image/room6.avif','cat'=>'rooms',    'title'=>'Deluxe King Suite'],
        ['src'=>'image/room7.avif','cat'=>'rooms',    'title'=>'Almark'],
        ['src'=>'image/room8.jpg','cat'=>'facilities',    'title'=>'Hotel Lift'],
        ['src'=>'image/room9.jpg','cat'=>'facilities',    'title'=>'Ac & Tv'],
        ['src'=>'image/room10.jpg','cat'=>'rooms',    'title'=>'Sharehe'],
        ['src'=>'image/room11.jpg','cat'=>'rooms',    'title'=>'Almark'],
        ['src'=>'image/room12.jpg','cat'=>'rooms',    'title'=>'Almark'],
        ['src'=>'image/room13.jpg','cat'=>'facilities',    'title'=>'Bathroom'],
        ['src'=>'image/room14.jpg','cat'=>'rooms',    'title'=>'Honeymoon Suite'],
        ['src'=>'image/room15.jpg','cat'=>'rooms',    'title'=>'Jammu court'],
        ['src'=>'image/room16.jpg','cat'=>'exterior', 'title'=>'Poolside Evening'],
        ['src'=>'image/room17.jpg','cat'=>'facilities',    'title'=>'Ac rooms'],
        ['src'=>'image/room18.jpg','cat'=>'facilities',    'title'=>'geyser'],  
        ['src'=>'image/room19.jpg','cat'=>'rooms',    'title'=>'City view room'],
        ['src'=>'image/room20.jpg','cat'=>'rooms',    'title'=>'Chief guest view'],
        ['src'=>'image/room21.jpg','cat'=>'exterior',    'title'=>'Day view'],
        ['src'=>'image/room22.jpg','cat'=>'dining',   'title'=>'Grand Dining Hall'],
        ['src'=>'image/room23.jpg', 'cat'=>'dining',    'title'=>'Rooftop Bar and Lounge'],
        ['src'=>'image/room24.jpg','cat'=>'rooms',    'title'=>'Garden Villa'],
        ['src'=>'image/room25.jpg','cat'=>'exterior', 'title'=>'Garden Entrance'],
        ['src'=>'image/room26.jpg','cat'=>'exterior',    'title'=>'Hotel Reception counter'],
        ['src'=>'image/room27.jpg','cat'=>'facilities',    'title'=>'Table lamp light'],
        ['src'=>'image/room28.jpg', 'cat'=>'facilities','title'=>'Luxury Spa Room'],
        ['src'=>'image/room29.jpg','cat'=>'facilities','title'=>'Car parking'],
        ['src'=>'image/room30.jpg','cat'=>'facilities','title'=>'Parking Image'],
        ['src'=>'image/room31.jpg','cat'=>'facilities','title'=>'Thai spa'],
        ['src'=>'image/room32.jpg','cat'=>'facilities','title'=>'Bike Parking'],
        ['src'=>'image/room33.jpg','cat'=>'facilities','title'=>'Couple Spa'],
        ['src'=>'image/room34.jpg','cat'=>'facilities','title'=>'Beauty spa'],
        ['src'=>'image/room35.jpg','cat'=>'rooms','title'=>'jammu court'],
        ['src'=>'image/room36.jpg','cat'=>'facilities','title'=>'Kitchen'],
        ['src'=>'image/room37.jpg','cat'=>'dining','title'=>'jammu court Kitchen'],
        ['src'=>'image/room38.jpg','cat'=>'rooms','title'=>'Kitchen Almark'],
        ['src'=>'image/room39.jpg','cat'=>'dining','title'=>'starehe Kitchen'],
        ['src'=>'image/room40.jpg','cat'=>'Hotel','title'=>'Hotel old image'],

    ];

    $total      = count($gallery);
    $show_count = 5;                      // ← sirf 6 images dikhni chahiye by default
    $extra      = $total - ($show_count - 1);       // last cell par +X number
    ?>

<!-- HERO
<div class="gallery-hero">
    <span class="tag">Moonlite Hotel</span>
    <h1>Photo <em>Gallery</em></h1>
    <div class="gold-line"></div>
</div> -->
      <!-- our gallery   -->
<div class="my-5 px-4 text-center">
  <h2 class="fw-bold text-center"
      style="font-family:'Playfair Display',serif; font-style:italic; letter-spacing:2px;">
    OUR GALLERY
  </h2>
  <div style="width:80px; height:2px; background:#2c2c2c; margin:8px auto 0;"></div>
</div>

<!-- OYO STYLE GRID -->
<section class="oyo-section">
    <div class="container-xl">
        <div class="oyo-grid">
            <?php for($i = 0; $i < $show_count; $i++):
                $img    = $gallery[$i];
                $isLast = ($i === $show_count - 1);
                $isMain = ($i === 0);
            ?>
            <div class="oyo-cell <?= $isMain ? 'oyo-main' : '' ?>"
                 onclick="openLightbox(<?= $i ?>)">

                <img src="<?= htmlspecialchars($img['src']) ?>"
                     alt="<?= htmlspecialchars($img['title']) ?>"
                     loading="<?= $i < 3 ? 'eager' : 'lazy' ?>">

                <div class="hover-ov"></div>

                <?php if($isLast): ?>
                <div class="oyo-more">
                    <span class="plus-num">+<?= $extra ?></span>
                    <span class="plus-label">photos</span>
                </div>
                <?php endif; ?>

            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- LIGHTBOX -->
<div id="lbOverlay">

    <div class="lb-topbar">
        <span class="lb-title">Hotel The Regal Ara &nbsp;&middot;&nbsp; Gallery</span>
        <span class="lb-counter" id="lbCounter">1 / <?= $total ?></span>
        <button class="lb-close-btn" onclick="closeLightbox()">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="lb-filters">
        <button class="active" onclick="filterLb('all',this)">
            All (<?= $total ?>)
        </button>
        <?php
        $cats = array_unique(array_column($gallery,'cat'));
        sort($cats);
        foreach($cats as $c):
            $cnt = count(array_filter($gallery, fn($g) => $g['cat']==$c));
        ?>
        <button onclick="filterLb('<?= $c ?>',this)">
            <?= ucfirst($c) ?> (<?= $cnt ?>)
        </button>
        <?php endforeach; ?>
    </div>

    <div class="lb-viewer">
        <button class="lb-nav-btn lb-prev-btn" onclick="lbShift(-1)">
            <i class="bi bi-chevron-left"></i>
        </button>
        <img id="lbMainImg" src="" alt="">
        <button class="lb-nav-btn lb-next-btn" onclick="lbShift(1)">
            <i class="bi bi-chevron-right"></i>
        </button>
    </div>

    <div class="lb-caption">
        <span id="lbCatLabel"></span>
        <strong id="lbTitleLabel"></strong>
    </div>

    <div class="lb-thumbs" id="lbThumbs"></div>
</div>
<!-- 
<div class="gallery-footer">
    &copy; <?= date('Y') ?> Moonlite Hotel &nbsp;&middot;&nbsp;
    <a href="index.php"><i class="bi bi-house-fill"></i> Back to Home</a>
</div> -->

     <!-- our gallery script  -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const galleryData = <?= json_encode($gallery) ?>;
let filtered  = galleryData.map((_,i) => i);
let lbCurrent = 0;

function openLightbox(idx){
    lbCurrent = idx;
    document.getElementById('lbOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
    renderThumbs();
    updateViewer();
}

function closeLightbox(){
    document.getElementById('lbOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

function lbShift(dir){
    const pos  = filtered.indexOf(lbCurrent);
    const next = (pos + dir + filtered.length) % filtered.length;
    lbCurrent  = filtered[next];
    updateViewer();
}

function updateViewer(){
    const d   = galleryData[lbCurrent];
    const img = document.getElementById('lbMainImg');
    img.style.animation = 'none';
    img.offsetHeight;
    img.style.animation = '';
    img.src = d.src;
    img.alt = d.title;

    document.getElementById('lbCatLabel').textContent   = d.cat.toUpperCase();
    document.getElementById('lbTitleLabel').textContent = d.title;

    const pos = filtered.indexOf(lbCurrent);
    document.getElementById('lbCounter').textContent = (pos+1) + ' / ' + filtered.length;

    document.querySelectorAll('.lb-thumb').forEach((t,i) => {
        t.classList.toggle('active', filtered[i] === lbCurrent);
    });
    const active = document.querySelector('.lb-thumb.active');
    if(active) active.scrollIntoView({behavior:'smooth',inline:'center',block:'nearest'});
}

function filterLb(cat, btn){
    document.querySelectorAll('.lb-filters button')
            .forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    filtered  = galleryData.map((_,i)=>i)
                            .filter(i => cat==='all' || galleryData[i].cat===cat);
    lbCurrent = filtered[0];
    renderThumbs();
    updateViewer();
}

function renderThumbs(){
    const strip = document.getElementById('lbThumbs');
    strip.innerHTML = '';
    filtered.forEach(gi => {
        const d   = galleryData[gi];
        const div = document.createElement('div');
        div.className = 'lb-thumb' + (gi===lbCurrent?' active':'');
        div.innerHTML = `<img src="${d.src}" alt="${d.title}" loading="lazy">`;
        div.onclick   = () => { lbCurrent = gi; updateViewer(); };
        strip.appendChild(div);
    });
}

document.addEventListener('keydown', e => {
    if(!document.getElementById('lbOverlay').classList.contains('open')) return;
    if(e.key==='ArrowRight') lbShift(1);
    if(e.key==='ArrowLeft')  lbShift(-1);
    if(e.key==='Escape')     closeLightbox();
});

document.getElementById('lbOverlay').addEventListener('click', function(e){
    if(e.target===this) closeLightbox();
});
</script>
</body>
</html>