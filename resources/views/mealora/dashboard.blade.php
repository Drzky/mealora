
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#17386f">
<title>MEALORA — Smart Food Experience</title>

<style>
:root {
    --navy:#17386f;
    --blue:#2878d5;
    --pale:#eaf3ff;
    --page:#f4f6fa;
    --text:#18345f;
    --muted:#71829b;
    --border:#e3e9f2;
    --shadow:0 8px 24px rgba(22,48,91,.10);
}

* {box-sizing:border-box}
html {scroll-behavior:smooth;scroll-padding-top:85px}
body {
    margin:0;
    font-family:Inter,"Segoe UI",Arial,sans-serif;
    color:var(--text);
    background:var(--page);
    overflow-x:hidden;
}
a {color:inherit;text-decoration:none}
button,input {font:inherit}
img {max-width:100%}
.container {width:min(1180px,calc(100% - 48px));margin:auto}

/* HEADER */
.top-header {
    position:sticky;
    top:0;
    z-index:50;
    color:#fff;
    background:linear-gradient(115deg,#17386f,#315b9a);
    box-shadow:0 4px 18px rgba(12,35,78,.12);
}
.header-inner {
    min-height:78px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:24px;
}
.brand {
    color:#fff;
    font-size:25px;
    font-weight:900;
    letter-spacing:-.8px;
    white-space:nowrap;
}
.brand span {color:#75c5ff}
.brand small {
    display:block;
    margin-top:2px;
    font-size:7px;
    letter-spacing:2.2px;
    font-weight:700;
    color:#d8e8ff;
}
.desktop-nav {display:flex;align-items:center;gap:25px}
.desktop-nav a {color:#e6efff;font-size:13px;font-weight:700}
.header-actions {display:flex;align-items:center;gap:9px}
.auth-link {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:36px;
    padding:0 15px;
    border-radius:22px;
    color:var(--navy);
    background:#fff;
    font-size:12px;
    font-weight:800;
}
.auth-link.primary {color:#fff;background:var(--blue)}
.logout-form {margin:0}
.logout-button {
    min-height:36px;
    padding:0 15px;
    border:0;
    border-radius:22px;
    color:#fff;
    background:#e05252;
    font-size:12px;
    font-weight:800;
    cursor:pointer;
}
.logout-button:hover {background:#c83d3d}

/* SEARCH */
.search-area {padding:20px 0 8px}
.search-box {
    display:flex;
    align-items:center;
    gap:9px;
    width:min(680px,100%);
    margin:auto;
    padding:6px 7px 6px 15px;
    background:#fff;
    border:1px solid #e5eaf2;
    border-radius:30px;
    box-shadow:0 4px 15px rgba(21,49,91,.06);
}
.search-symbol {color:#8292a8;font-size:19px}
.search-box input {
    flex:1;
    min-width:0;
    border:0;
    outline:0;
    color:var(--text);
    background:transparent;
    font-size:12px;
}
.search-box button {
    border:0;
    border-radius:22px;
    padding:9px 18px;
    color:#fff;
    background:var(--navy);
    font-size:11px;
    font-weight:800;
    cursor:pointer;
}

/* GENERAL SECTION */
main {padding-bottom:35px}
.section {padding:20px 0}
.section-heading {margin-bottom:13px}
.section-heading h2 {
    margin:0 0 4px;
    color:var(--navy);
    font-size:21px;
    line-height:1.2;
    font-weight:850;
}
.section-heading p {
    margin:0;
    color:var(--muted);
    font-size:12px;
    line-height:1.5;
}
.section-heading-row {
    display:flex;
    justify-content:space-between;
    align-items:end;
    gap:12px;
}
.small-link {color:var(--blue);font-size:11px;font-weight:800;white-space:nowrap}

/* RECOMMENDATION */
.recommendation {padding-top:12px}
.recommend-card {
    position:relative;
    display:flex;
    align-items:center;
    min-height:190px;
    overflow:hidden;
    border-radius:22px;
    padding:24px 30px;
    background:linear-gradient(110deg,#e4efff,#dce9fb 56%,#b8d4f2);
}
.recommend-copy {position:relative;z-index:2;max-width:57%}
.recommend-label {
    color:var(--blue);
    font-size:9px;
    font-weight:900;
    letter-spacing:1.7px;
    text-transform:uppercase;
}
.recommend-card h1 {
    margin:8px 0 5px;
    color:var(--navy);
    font-size:clamp(20px,3vw,29px);
    line-height:1.12;
}
.recommend-card p {
    max-width:360px;
    margin:0;
    color:#526d91;
    font-size:11px;
    line-height:1.55;
}
.recommend-button {
    display:inline-flex;
    margin-top:12px;
    padding:9px 15px;
    color:#fff;
    background:var(--navy);
    border-radius:20px;
    font-size:10px;
    font-weight:800;
}
.recommend-image {
    position:absolute;
    right:5%;
    top:50%;
    transform:translateY(-50%);
    width:34%;
    height:88%;
    display:flex;
    align-items:center;
    justify-content:center;
}
.recommend-image img {
    width:100%;
    height:100%;
    object-fit:contain;
    filter:drop-shadow(0 8px 12px rgba(25,52,93,.15));
}

/* CATEGORY */
.category-grid {
    display:grid;
    grid-template-columns:repeat(6,minmax(0,1fr));
    gap:14px;
}
.category-card {
    min-width:0;
    min-height:205px;
    padding:12px 11px 13px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:flex-start;
    gap:10px;
    border:1px solid var(--border);
    border-radius:19px;
    background:#fff;
    box-shadow:0 5px 15px rgba(24,52,95,.045);
    transition:transform .2s,box-shadow .2s;
}
.category-card:hover {
    transform:translateY(-3px);
    box-shadow:var(--shadow);
}
.category-photo {
    width:100%;
    aspect-ratio:1.18/1;
    overflow:hidden;
    border-radius:15px;
    background:#eaf3ff;
}
.category-photo img {
    width:100%;
    height:100%;
    display:block;
    object-fit:cover;
    transition:transform .25s;
}
.category-card:hover .category-photo img {transform:scale(1.04)}
.category-card strong {
    min-height:27px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:var(--navy);
    text-align:center;
    font-size:12px;
    line-height:1.2;
}

/* FEATURES */
.feature-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:12px;
}
.feature-card {
    min-width:0;
    min-height:116px;
    display:flex;
    align-items:flex-start;
    gap:12px;
    padding:15px;
    border:1px solid var(--border);
    border-radius:17px;
    background:#fff;
    box-shadow:0 3px 10px rgba(24,52,95,.035);
}
.feature-icon {
    width:43px;
    height:43px;
    flex:0 0 43px;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
    border-radius:13px;
    background:#eaf3ff;
}
.feature-icon img {
    width:100%;
    height:100%;
    display:block;
    object-fit:contain;
    padding:3px;
}
.feature-card h3 {
    margin:1px 0 5px;
    color:var(--navy);
    font-size:12px;
    line-height:1.25;
}
.feature-card p {
    margin:0;
    color:var(--muted);
    font-size:10px;
    line-height:1.45;
}
.feature-card a {
    display:inline-block;
    margin-top:7px;
    color:var(--blue);
    font-size:10px;
    font-weight:800;
}

/* PRODUCTS */
.product-grid {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:15px;
}
.product-card {
    overflow:hidden;
    border:1px solid var(--border);
    border-radius:17px;
    background:#fff;
    box-shadow:0 4px 13px rgba(24,52,95,.05);
}
.product-image {height:150px;overflow:hidden;background:#eaf3ff}
.product-image img {
    width:100%;
    height:100%;
    display:block;
    object-fit:cover;
}
.product-placeholder {
    height:100%;
    display:grid;
    place-items:center;
    font-size:42px;
}
.product-info {padding:12px}
.product-category {color:var(--blue);font-size:9px;font-weight:800}
.product-info h3 {margin:5px 0;color:var(--navy);font-size:13px}
.product-description {
    min-height:30px;
    margin:0;
    color:var(--muted);
    font-size:10px;
    line-height:1.45;
}
.product-bottom {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:8px;
    margin-top:11px;
}
.price {color:var(--navy);font-size:12px;font-weight:900}
.buy-button {
    padding:7px 13px;
    border-radius:18px;
    color:#fff;
    background:var(--blue);
    font-size:10px;
    font-weight:800;
}
.empty-state {
    grid-column:1/-1;
    padding:30px 18px;
    text-align:center;
    border:1px dashed #cbd9eb;
    border-radius:17px;
    background:#fff;
}
.empty-icon {font-size:32px}
.empty-state h3 {margin:8px 0 5px;color:var(--navy);font-size:15px}
.empty-state p {margin:0;color:var(--muted);font-size:11px}

/* MERCHANT */
.merchant-panel {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    padding:23px 26px;
    border-radius:18px;
    background:linear-gradient(110deg,#17386f,#397bc0);
    color:#fff;
}
.merchant-panel h2 {margin:7px 0;font-size:19px}
.merchant-panel p {
    max-width:570px;
    margin:0;
    color:#e1edff;
    font-size:11px;
    line-height:1.6;
}
.merchant-cta {
    flex:0 0 auto;
    padding:11px 16px;
    border-radius:22px;
    color:var(--navy);
    background:#fff;
    font-size:11px;
    font-weight:850;
}

/* FOOTER */
.footer {
    padding:24px 0 30px;
    border-top:1px solid var(--border);
    color:var(--muted);
}
.footer-inner {
    display:flex;
    justify-content:space-between;
    gap:15px;
    align-items:center;
}
.footer p {margin:4px 0 0;font-size:10px}
.footer .brand {color:var(--navy);font-size:20px}
.footer .brand span {color:var(--blue)}
.mobile-bottom-nav {display:none}

/* POPUP LOGIN / REGISTER */
.auth-modal {
    position:fixed;
    inset:0;
    z-index:9999;
    display:none;
    align-items:center;
    justify-content:center;
    padding:20px;
    background:rgba(12,28,55,.65);
    backdrop-filter:blur(5px);
}
.auth-modal.show {display:flex}
.auth-modal-content {
    position:relative;
    width:min(420px,100%);
    padding:30px 25px;
    border-radius:22px;
    background:#fff;
    text-align:center;
    box-shadow:0 15px 45px rgba(0,0,0,.2);
    animation:authPopup .2s ease;
}
@keyframes authPopup {
    from {opacity:0;transform:translateY(15px) scale(.97)}
    to {opacity:1;transform:translateY(0) scale(1)}
}
.auth-modal-icon {
    width:65px;
    height:65px;
    display:grid;
    place-items:center;
    margin:0 auto 15px;
    border-radius:50%;
    background:#eaf3ff;
    font-size:29px;
}
.auth-modal-content h2 {
    margin:0 0 9px;
    color:#17386f;
    font-size:21px;
}
.auth-modal-content p {
    margin:0 0 22px;
    color:#71829b;
    font-size:13px;
    line-height:1.6;
}
.auth-modal-buttons {display:grid;gap:10px}
.auth-modal-buttons a {
    display:block;
    padding:12px;
    border-radius:25px;
    background:#2878d5;
    color:#fff;
    font-size:13px;
    font-weight:800;
}
.auth-modal-buttons a.register {
    color:#17386f;
    background:#eaf3ff;
}
.auth-modal-close {
    position:absolute;
    top:12px;
    right:15px;
    border:0;
    background:transparent;
    color:#71829b;
    font-size:25px;
    cursor:pointer;
}

/* RESPONSIVE */
@media(max-width:900px) {
    .desktop-nav {gap:14px}
    .desktop-nav a {font-size:11px}
    .product-grid {grid-template-columns:repeat(3,minmax(0,1fr))}
    .category-grid {grid-template-columns:repeat(3,minmax(0,1fr))}
}

@media(max-width:640px) {
    html {scroll-padding-top:74px}
    body {background:#e8ebf1}
    .container {width:calc(100% - 30px)}
    .top-header {
        background:linear-gradient(155deg,#17386f 0%,#294f89 58%,#55739d 100%);
        border-radius:0 0 18px 18px;
        box-shadow:none;
    }
    .header-inner {min-height:65px;gap:8px}
    .brand {font-size:19px;letter-spacing:-.5px}
    .brand small {display:none}
    .desktop-nav {display:none}
    .header-actions {gap:7px}
    .auth-link {min-height:29px;padding:0 10px;font-size:10px}
    .logout-button {min-height:29px;padding:0 10px;font-size:10px}
    .search-area {
        padding:13px 0 5px;
        background:linear-gradient(155deg,#294f89,#55739d);
    }
    .search-box {padding:5px 6px 5px 12px;border:0;box-shadow:none}
    .search-box input {font-size:10px}
    .search-box button {padding:8px 12px;font-size:9px}
    main {padding-bottom:88px}
    .section {padding:15px 0}
    .section-heading {margin-bottom:10px}
    .section-heading h2 {font-size:16px}
    .section-heading p {font-size:9px}
    .recommendation {padding-top:13px}
    .recommend-card {
        min-height:125px;
        padding:14px 13px;
        border-radius:15px;
        background:linear-gradient(110deg,#e3ebf8,#cbd8eb);
    }
    .recommend-copy {max-width:63%}
    .recommend-label {font-size:7px;letter-spacing:1px}
    .recommend-card h1 {margin:5px 0 3px;font-size:14px;line-height:1.15}
    .recommend-card p {max-width:190px;font-size:8px;line-height:1.35}
    .recommend-button {margin-top:7px;padding:6px 10px;font-size:8px}
    .recommend-image {right:2%;width:38%;height:95%}
    .category-grid {grid-template-columns:repeat(3,minmax(0,1fr));gap:9px}
    .category-card {
        min-height:0;
        gap:6px;
        padding:8px 7px 9px;
        border-radius:14px;
    }
    .category-photo {aspect-ratio:1/1;border-radius:11px}
    .category-card strong {min-height:22px;font-size:8px}
    .feature-grid {grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
    .feature-card {min-height:94px;display:block;padding:10px;border-radius:13px}
    .feature-icon {
        width:30px;
        height:30px;
        margin-bottom:6px;
        border-radius:9px;
    }
    .feature-icon img {width:100%;height:100%;object-fit:contain;padding:2px}
    .feature-card h3 {font-size:9px;margin-bottom:3px}
    .feature-card p {font-size:8px;line-height:1.35}
    .feature-card a {margin-top:5px;font-size:8px}
    .product-grid {grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
    .product-image {height:112px}
    .product-info {padding:9px}
    .product-info h3 {font-size:11px}
    .product-description {font-size:8px;min-height:25px}
    .price {font-size:10px}
    .buy-button {padding:6px 10px;font-size:9px}
    .merchant-panel {display:block;padding:17px;border-radius:14px}
    .merchant-panel h2 {font-size:15px}
    .merchant-panel p {font-size:9px}
    .merchant-cta {display:inline-flex;margin-top:12px;font-size:9px}
    .footer {padding-bottom:20px}
    .footer-inner {display:block}
    .footer-copy {margin-top:12px!important}
    .mobile-bottom-nav {
        position:fixed;
        left:50%;
        bottom:max(13px,env(safe-area-inset-bottom));
        transform:translateX(-50%);
        z-index:100;
        display:grid;
        grid-template-columns:repeat(5,1fr);
        align-items:center;
        width:min(390px,calc(100% - 42px));
        height:62px;
        padding:6px 10px;
        border:1px solid #d6e2ef;
        border-radius:24px;
        background:rgba(255,255,255,.96);
        box-shadow:0 8px 26px rgba(28,55,91,.16);
        backdrop-filter:blur(14px);
    }
    .mobile-bottom-nav a {
        min-width:0;
        height:44px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:15px;
        color:#243b5a;
        transition:background .18s ease,color .18s ease;
    }
    .mobile-bottom-nav svg {
        width:25px;
        height:25px;
        display:block;
        fill:none;
        stroke:currentColor;
        stroke-width:2.25;
        stroke-linecap:round;
        stroke-linejoin:round;
    }
    .mobile-bottom-nav a.active {background:#eaf5ff;color:#168de2}
    .auth-modal-content {padding:27px 20px;border-radius:19px}
}

@media(max-width:360px) {
    .container {width:calc(100% - 24px)}
    .category-grid {gap:6px}
    .category-card strong {font-size:7px}
    .recommend-copy {max-width:66%}
    .recommend-image {right:0;width:35%}
}

@media(min-width:641px) {
    .recommend-card {min-height:220px}
}

/* MEALORA SKY POP 3D — visual refresh only */
:root{--navy:#173b83;--blue:#397cf5;--pale:#eaf4ff;--page:#f3f7ff;--text:#203b70;--muted:#7184a8;--border:rgba(115,157,224,.22);--shadow:0 16px 34px rgba(49,91,166,.13);--sky:#72d5ff;--lavender:#b9a8ff;--pink:#ffb9d5}
body{background:radial-gradient(ellipse at 8% 10%,rgba(116,205,255,.24),transparent 28%),radial-gradient(ellipse at 92% 30%,rgba(193,174,255,.20),transparent 30%),linear-gradient(135deg,#f5f9ff,#eef5ff 48%,#f9f3ff);background-attachment:fixed}
.page-shell{perspective:1400px}
.top-header{background:linear-gradient(112deg,#17418d,#347cf0 58%,#6d8cff);box-shadow:0 9px 28px rgba(39,91,184,.24)}
.brand{text-shadow:0 3px 0 rgba(10,38,96,.18),0 7px 18px rgba(8,30,80,.2)}.brand span{color:#9ceaff}
.search-area{padding-top:22px}
.search-box{border:1px solid rgba(255,255,255,.9);background:rgba(255,255,255,.88);box-shadow:0 9px 0 rgba(117,161,229,.12),0 15px 30px rgba(44,91,170,.12);backdrop-filter:blur(12px);transition:transform .25s,box-shadow .25s}
.search-box:focus-within{transform:translateY(-3px);box-shadow:0 12px 0 rgba(117,161,229,.10),0 20px 34px rgba(44,91,170,.17)}
.search-box button,.recommend-button,.buy-button{background:linear-gradient(135deg,#2866dc,#4a9bff 65%,#69cfff);box-shadow:0 5px 0 #2454b5,0 9px 16px rgba(47,105,215,.22);transition:transform .2s,filter .2s,box-shadow .2s}
.search-box button:hover,.recommend-button:hover,.buy-button:hover{transform:translateY(-3px);filter:saturate(1.12);box-shadow:0 7px 0 #2454b5,0 13px 20px rgba(47,105,215,.25)}
.section-heading h2{text-shadow:0 2px 0 rgba(255,255,255,.9)}
.recommend-card{isolation:isolate;border:1px solid rgba(255,255,255,.9);background:radial-gradient(circle at 82% 18%,rgba(255,255,255,.82),transparent 23%),linear-gradient(115deg,#d9edff,#dce2ff 54%,#f2dfff);box-shadow:0 9px 0 rgba(104,145,215,.13),0 18px 34px rgba(68,102,177,.16);transform:translateZ(0)}
.recommend-card:before,.recommend-card:after{content:"";position:absolute;z-index:0;border-radius:50%;pointer-events:none}
.recommend-card:before{width:170px;height:170px;right:21%;top:-100px;background:rgba(255,255,255,.34);box-shadow:0 0 0 18px rgba(255,255,255,.12)}
.recommend-card:after{width:90px;height:90px;right:4%;bottom:-55px;background:rgba(113,203,255,.22)}
.recommend-image img{filter:drop-shadow(0 17px 13px rgba(37,65,125,.24));animation:mealoraHeroFloat 4.5s ease-in-out infinite}
.recommend-label{color:#3974dc}
.category-grid,.feature-grid,.product-grid{perspective:1000px}
.category-card,.feature-card,.product-card{position:relative;border:1px solid rgba(255,255,255,.95);background:linear-gradient(150deg,rgba(255,255,255,.98),rgba(240,247,255,.96));box-shadow:0 7px 0 rgba(104,147,218,.10),0 13px 25px rgba(54,91,158,.10);transform-style:preserve-3d;will-change:transform}
.category-card{animation:mealoraCardSway 5.8s ease-in-out infinite}
.category-card:nth-child(2),.feature-card:nth-child(2),.product-card:nth-child(2){animation-delay:-.8s}
.category-card:nth-child(3),.feature-card:nth-child(3),.product-card:nth-child(3){animation-delay:-1.6s}
.category-card:nth-child(4),.feature-card:nth-child(4),.product-card:nth-child(4){animation-delay:-2.4s}
.category-card:nth-child(5){animation-delay:-3.2s}.category-card:nth-child(6){animation-delay:-4s}
.category-card:hover,.feature-card:hover,.product-card:hover{z-index:2;transform:translateY(-9px) rotateX(3deg) rotateY(-2deg) scale(1.025);box-shadow:0 11px 0 rgba(91,137,215,.12),0 23px 38px rgba(48,91,169,.19)}
.category-photo{border:1px solid rgba(255,255,255,.9);box-shadow:inset 0 3px 9px rgba(48,91,169,.10),0 5px 0 rgba(101,153,225,.10);background:linear-gradient(135deg,#dff2ff,#eee7ff)}
.category-photo img,.product-image img{transition:transform .45s cubic-bezier(.2,.8,.2,1),filter .3s}
.category-card:hover .category-photo img,.product-card:hover .product-image img{transform:scale(1.09) rotate(-1deg);filter:saturate(1.08)}
.category-card strong{text-shadow:0 1px 0 #fff}
.feature-card{animation:mealoraCardSway 6.4s ease-in-out infinite}
.feature-icon{background:linear-gradient(145deg,#dff4ff,#e9e4ff);box-shadow:0 4px 0 rgba(91,135,211,.13),0 7px 13px rgba(61,107,183,.10)}
.product-card{overflow:hidden;animation:mealoraCardSway 6.8s ease-in-out infinite}
.product-image{background:linear-gradient(135deg,#e3f4ff,#eee8ff)}.product-info{background:linear-gradient(155deg,#fff,#f6f9ff)}.product-category{color:#5b79df}.price{color:#2455ad}
.empty-state{background:linear-gradient(135deg,#fff,#f0f6ff);box-shadow:0 8px 0 rgba(104,147,218,.08),0 14px 25px rgba(54,91,158,.08)}
.merchant-panel{position:relative;overflow:hidden;border:1px solid rgba(255,255,255,.28);background:radial-gradient(circle at 90% 0%,rgba(145,225,255,.35),transparent 30%),linear-gradient(115deg,#17418d,#397ce9 58%,#8b83ed);box-shadow:0 9px 0 rgba(45,84,161,.14),0 19px 32px rgba(45,84,161,.19)}
.merchant-panel:after{content:"✦";position:absolute;right:34%;top:10%;color:rgba(255,255,255,.18);font-size:54px;animation:mealoraSparkle 4s ease-in-out infinite;pointer-events:none}
.merchant-cta{box-shadow:0 5px 0 rgba(15,48,111,.22),0 10px 20px rgba(10,35,85,.16);transition:transform .2s,box-shadow .2s}
.merchant-cta:hover{transform:translateY(-4px);box-shadow:0 8px 0 rgba(15,48,111,.18),0 15px 24px rgba(10,35,85,.2)}
.footer{border-color:rgba(116,157,220,.25)}
.mobile-bottom-nav{border:1px solid rgba(255,255,255,.95);background:rgba(255,255,255,.88);box-shadow:0 8px 0 rgba(91,134,208,.10),0 16px 34px rgba(35,69,130,.18)}
.mobile-bottom-nav a.active{background:linear-gradient(135deg,#e2f4ff,#eee8ff);color:#2878df}
.auth-modal-content{border:1px solid rgba(255,255,255,.95);background:linear-gradient(145deg,#fff,#f0f6ff);box-shadow:0 12px 0 rgba(103,145,215,.13),0 25px 60px rgba(0,0,0,.24)}
.auth-modal-icon{background:linear-gradient(135deg,#dff5ff,#eee6ff);box-shadow:0 5px 0 rgba(93,139,217,.12)}
@keyframes mealoraCardSway{0%,100%{transform:translateY(0) rotate(0)}25%{transform:translateY(-3px) rotate(.35deg)}50%{transform:translateY(-1px) rotate(0)}75%{transform:translateY(-2px) rotate(-.35deg)}}
@keyframes mealoraHeroFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-7px)}}
@keyframes mealoraSparkle{0%,100%{transform:rotate(0) scale(.9);opacity:.55}50%{transform:rotate(18deg) scale(1.08);opacity:1}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}
@media(max-width:640px){.search-area{background:linear-gradient(155deg,#397ce9,#8b83ed)}.recommend-card{background:linear-gradient(120deg,#dff1ff,#e8e5ff 70%,#f8e7f2)}.category-card,.feature-card,.product-card{box-shadow:0 5px 0 rgba(104,147,218,.10),0 9px 17px rgba(54,91,158,.09)}.category-card:hover,.feature-card:hover,.product-card:hover{transform:translateY(-5px) scale(1.015)}.merchant-panel:after{right:8%;top:5%;font-size:40px}}


/* HERO IMAGE POSITION FIX — keep the complete food photo inside the banner */
.recommend-card{overflow:hidden}
.recommend-image{
    top:50%;
    right:4%;
    width:36%;
    height:90%;
    transform:translateY(-50%);
    overflow:visible;
    display:flex;
    align-items:center;
    justify-content:center;
}
.recommend-image img{
    display:block;
    width:100%;
    height:100%;
    max-width:100%;
    max-height:100%;
    object-fit:contain;
    object-position:center;
    transform:translateY(0);
    animation:mealoraHeroFloat 4.8s ease-in-out infinite;
}
@media(max-width:640px){
    .recommend-image{right:1%;width:37%;height:88%}
    .recommend-image img{object-fit:contain}
}
@media(max-width:360px){
    .recommend-image{right:0;width:35%;height:86%}
}

</style>
</head>

<body>
<div class="page-shell">

<!-- HEADER -->
<header class="top-header">
    <div class="container header-inner">

        <a href="{{ route('home') }}" class="brand">
            MEAL<span>ORA.</span>
            <small>SMART FOOD EXPERIENCE</small>
        </a>

        <div class="header-actions">
            @guest
                <a class="auth-link" href="{{ route('login') }}">Masuk</a>
                <a class="auth-link primary" href="{{ route('register') }}">Daftar</a>
            @else
                <span class="auth-link">👤 {{ auth()->user()->name }}</span>

                <form class="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button">Logout ↗</button>
                </form>
            @endguest
        </div>

    </div>
</header>

<!-- SEARCH -->
<section class="search-area">
    <div class="container">
        <form class="search-box" action="#categories" method="GET">
            <span class="search-symbol">⌕</span>

            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari makanan, minuman, atau mitra"
                aria-label="Cari makanan"
            >

            <button type="submit">Jelajahi</button>
        </form>
    </div>
</section>

<main>

    <!-- RECOMMENDATION -->
    <section class="section recommendation">
        <div class="container">
            <div class="recommend-card">

                <div class="recommend-copy">
                    <div class="recommend-label">Rekomendasi MEALORA untuk kamu</div>

                    <h1>Rekomendasi MEALORA.<br>untuk kamu</h1>

                    <p>
                        Hai, mau coba menu pilihan MEALORA?
                        Temukan makanan yang cocok untuk harimu.
                    </p>

                    <a
                        href="{{ auth()->check() ? '#categories' : route('login') }}"
                        class="recommend-button"
                        @guest data-auth-popup @endguest
                    >
                        Pesan Sekarang →
                    </a>
                </div>

                <div class="recommend-image">
                    <img
                        src="{{ asset('images/mealora-hero-food.jpg') }}"
                        alt="Pilihan makanan segar MEALORA"
                    >
                </div>

            </div>
        </div>
    </section>

    <!-- CATEGORIES -->
    <section class="section" id="categories">
        <div class="container">

            <div class="section-heading">
                <h2>Jelajahi Kategori</h2>
                <p>Temukan pilihan kuliner sesuai keinginanmu.</p>
            </div>

            <div class="category-grid">

                <a href="{{ auth()->check() ? '#categories' : route('login') }}"
                   class="category-card" @guest data-auth-popup @endguest>
                    <div class="category-photo">
                        <img src="{{ asset('images/makananberat.png') }}" alt="Makanan berat" loading="lazy">
                    </div>
                    <strong>Makanan Berat</strong>
                </a>

                <a href="{{ auth()->check() ? '#categories' : route('login') }}"
                   class="category-card" @guest data-auth-popup @endguest>
                    <div class="category-photo">
                        <img src="{{ asset('images/midanpasta.png') }}" alt="Mi dan pasta" loading="lazy">
                    </div>
                    <strong>Mi &amp; Pasta</strong>
                </a>

                <a href="{{ auth()->check() ? '#categories' : route('login') }}"
                   class="category-card" @guest data-auth-popup @endguest>
                    <div class="category-photo">
                        <img src="{{ asset('images/fastfood.png') }}" alt="Cepat saji" loading="lazy">
                    </div>
                    <strong>Cepat Saji</strong>
                </a>

                <a href="{{ auth()->check() ? '#categories' : route('login') }}"
                   class="category-card" @guest data-auth-popup @endguest>
                    <div class="category-photo">
                        <img src="{{ asset('images/minuman.png') }}" alt="Minuman" loading="lazy">
                    </div>
                    <strong>Minuman</strong>
                </a>

                <a href="{{ auth()->check() ? '#categories' : route('login') }}"
                   class="category-card" @guest data-auth-popup @endguest>
                    <div class="category-photo">
                        <img src="{{ asset('images/dessert.png') }}" alt="Makanan penutup" loading="lazy">
                    </div>
                    <strong>Makanan Penutup</strong>
                </a>

                <a href="{{ auth()->check() ? '#categories' : route('login') }}"
                   class="category-card" @guest data-auth-popup @endguest>
                    <div class="category-photo">
                        <img src="{{ asset('images/healtyfood.png') }}" alt="Makanan sehat" loading="lazy">
                    </div>
                    <strong>Makanan Sehat</strong>
                </a>

            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="section" id="features">
        <div class="container">

            <div class="section-heading">
                <h2>Fitur Unggulan</h2>
                <p>
                    Nikmati pengalaman kuliner yang praktis dengan
                    menjelajahi berbagai fitur unggulan kami.
                </p>
            </div>

            <div class="feature-grid">

                <article class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('images/otak.png') }}" alt="Rekomendasi Menu AI" loading="lazy">
                    </div>
                    <div>
                        <h3>Rekomendasi Menu AI</h3>
                        <p>Temukan rekomendasi sesuai suasana hati dan kebutuhanmu.</p>
                        <a href="{{ route('login') }}" @guest data-auth-popup @endguest>
                            Coba sekarang →
                        </a>
                    </div>
                </article>

                <article class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('images/daun.png') }}" alt="Eco Food" loading="lazy">
                    </div>
                    <div>
                        <h3>Eco Food</h3>
                        <p>Pangan surplus hemat budget yang masih layak konsumsi.</p>
                        <a href="{{ auth()->check() ? '#categories' : route('login') }}"
                           @guest data-auth-popup @endguest>
                            Jelajahi Eco Food →
                        </a>
                    </div>
                </article>

                <article class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('images/komunitas.png') }}" alt="Komunitas" loading="lazy">
                    </div>
                    <div>
                        <h3>Komunitas</h3>
                        <p>Ikuti voting menu dan patungan pesanan bersama teman.</p>
                        <a href="{{ route('login') }}" @guest data-auth-popup @endguest>
                            Gabung komunitas →
                        </a>
                    </div>
                </article>

                <article class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('images/promo.png') }}" alt="Potongan Harga dan Promo" loading="lazy">
                    </div>
                    <div>
                        <h3>Potongan Harga &amp; Promo</h3>
                        <p>Klaim beragam diskon dan kupon makan hemat.</p>
                        <a href="{{ auth()->check() ? '#categories' : route('login') }}"
                           @guest data-auth-popup @endguest>
                            Lihat pilihan →
                        </a>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- MERCHANT -->
    <section class="section" id="merchants">
        <div class="container">

            <div class="merchant-panel">

                <div>
                    <div class="recommend-label" style="color:#b9dcff">
                        GROW WITH MEALORA
                    </div>

                    <h2>Punya usaha kuliner?</h2>

                    <p>
                        Bergabunglah menjadi merchant MEALORA dan jangkau
                        lebih banyak pelanggan melalui platform FoodTech kami.
                    </p>
                </div>

                <a href="{{ route('register') }}" class="merchant-cta">
                    Bergabung sebagai Merchant →
                </a>

            </div>
        </div>
    </section>

</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="container footer-inner">

        <div>
            <div class="brand">MEAL<span>ORA.</span></div>
            <p>Smart Food Experience. Your Food, Your Experience.</p>
        </div>

        <p class="footer-copy">
            © 2026 MEALORA FoodTech. All rights reserved.
        </p>

    </div>
</footer>

<!-- MOBILE BOTTOM NAVIGATION -->
<nav class="mobile-bottom-nav" aria-label="Navigasi bawah">

    <a href="{{ route('home') }}" class="active" aria-label="Beranda" title="Beranda">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="m3 10 9-7 9 7"/>
            <path d="M5.5 9.5V21h13V9.5"/>
            <path d="M9.5 21v-7h5v7"/>
        </svg>
    </a>

    <a href="{{ route('login') }}"
       aria-label="Keranjang"
       title="Keranjang"
       @guest data-auth-popup @endguest>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M2.5 3h2l2.2 11.2a2 2 0 0 0 2 1.6h9.5a2 2 0 0 0 1.9-1.4L22 7H5"/>
            <circle cx="9" cy="20" r="1.4"/>
            <circle cx="18" cy="20" r="1.4"/>
        </svg>
    </a>

    <a href="{{ auth()->check() ? '#categories' : route('login') }}"
       aria-label="Cari makanan"
       title="Cari makanan"
       @guest data-auth-popup @endguest>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="10.8" cy="10.8" r="7.1"/>
            <path d="m16.1 16.1 5 5"/>
        </svg>
    </a>

    <a href="{{ route('login') }}"
       aria-label="Profil"
       title="Profil"
       @guest data-auth-popup @endguest>
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="7.5" r="3.8"/>
            <path d="M4 21c.5-4.1 3.6-6.5 8-6.5s7.5 2.4 8 6.5z"/>
        </svg>
    </a>

    <a href="#features" aria-label="Lainnya" title="Lainnya">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="5" cy="12" r="1.25"/>
            <circle cx="12" cy="12" r="1.25"/>
            <circle cx="19" cy="12" r="1.25"/>
        </svg>
    </a>

</nav>

<!-- POPUP LOGIN / REGISTER: KHUSUS PENGUNJUNG -->
@guest
<div class="auth-modal" id="authModal" aria-hidden="true">

    <div class="auth-modal-content" role="dialog" aria-modal="true" aria-labelledby="authModalTitle">

        <button type="button"
                class="auth-modal-close"
                id="closeAuthModal"
                aria-label="Tutup popup">
            &times;
        </button>

        <div class="auth-modal-icon">🔐</div>

        <h2 id="authModalTitle">Gabung dengan MEALORA!</h2>

        <p>
            Untuk menikmati fitur MEALORA, silakan login terlebih dahulu
            atau buat akun baru secara gratis.
        </p>

        <div class="auth-modal-buttons">

            <a href="{{ route('login') }}">
                Login Sekarang
            </a>

            <a href="{{ route('register') }}" class="register">
                Daftar Akun Baru
            </a>

        </div>

    </div>
</div>
@endguest

</div>

<!-- JAVASCRIPT POPUP -->
@guest
<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('authModal');
    const closeButton = document.getElementById('closeAuthModal');

    if (!modal || !closeButton) {
        return;
    }

    // Membuka popup saat pengunjung mengeklik fitur yang membutuhkan akun
    document.querySelectorAll('[data-auth-popup]').forEach(function (link) {

        link.addEventListener('click', function (event) {

            event.preventDefault();

            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');

        });

    });

    // Menutup popup dengan tombol X
    closeButton.addEventListener('click', function () {

        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');

    });

    // Menutup popup jika pengunjung mengeklik area luar popup
    modal.addEventListener('click', function (event) {

        if (event.target === modal) {

            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');

        }

    });

    // Menutup popup dengan tombol Escape
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');

        }

    });

});
</script>
@endguest

</body>
</html>
