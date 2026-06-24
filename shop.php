<?php
$page_title = "Plugboi Wears — Official Clothing Line | DJ Yungbeat";
$whatsapp_number = "2348000000000";
$cart_wa = "2348000000000";

// ── Products ──
$categories = ['All','Tees','Hoodies','Caps & Hats','Joggers','Accessories'];

$products = [
  ["id"=>1,"name"=>"The Plug Boi Tee","cat"=>"Tees","price"=>8500,"old"=>10000,
   "img"=>"https://images.unsplash.com/photo-1620799140188-3b2a02fd9a77?w=600&q=80",
   "img2"=>"https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=600&q=80",
   "tag"=>"Bestseller","colors"=>["#111","#C0001A","#fff"],"sizes"=>["S","M","L","XL","2XL"],
   "desc"=>"The signature tee. Premium 100% cotton, oversized fit, Plug Boi graphic front print. This ain't just a tee — it's a statement."],
  ["id"=>2,"name"=>"Yungbeat Fire Hoodie","cat"=>"Hoodies","price"=>18000,"old"=>22000,
   "img"=>"https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=600&q=80",
   "img2"=>"https://images.unsplash.com/photo-1509942774463-acf339cf87d5?w=600&q=80",
   "tag"=>"New Drop","colors"=>["#111","#C0001A","#1a1a2e"],"sizes"=>["S","M","L","XL","2XL"],
   "desc"=>"Premium fleece hoodie with embroidered Yungbeat branding. Kangaroo pocket, dropped shoulder, built for the cold nights and hot sets."],
  ["id"=>3,"name"=>"Plug Boi Snapback","cat"=>"Caps & Hats","price"=>5500,"old"=>null,
   "img"=>"https://images.unsplash.com/photo-1588117305388-c2631a279f82?w=600&q=80",
   "img2"=>"https://images.unsplash.com/photo-1521369909029-2afed882baee?w=600&q=80",
   "tag"=>"Limited","colors"=>["#111","#F5A800","#C0001A"],"sizes"=>["One Size"],
   "desc"=>"6-panel snapback with flat brim and embroidered Plugboi logo on the front. Adjustable back snap, one size fits most."],
  ["id"=>4,"name"=>"Street Frequency Joggers","cat"=>"Joggers","price"=>14500,"old"=>17000,
   "img"=>"https://images.unsplash.com/photo-1552902865-b72c031ac5ea?w=600&q=80",
   "img2"=>"https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=600&q=80",
   "tag"=>"New Drop","colors"=>["#111","#333","#C0001A"],"sizes"=>["S","M","L","XL","2XL"],
   "desc"=>"Premium cotton-blend joggers with side stripe detail, deep pockets and Plugboi embroidery on the left leg. Elastic waist, tapered fit."],
  ["id"=>5,"name"=>"Lagos To The World Tee","cat"=>"Tees","price"=>9000,"old"=>null,
   "img"=>"https://images.unsplash.com/photo-1529374255404-311a2a4f1fd9?w=600&q=80",
   "img2"=>"https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=600&q=80",
   "tag"=>"New","colors"=>["#fff","#111","#C0001A"],"sizes"=>["S","M","L","XL","2XL"],
   "desc"=>"Lagos pride on your chest. Bold typography print on premium heavyweight cotton. Slightly cropped, boxy fit. A love letter to the city."],
  ["id"=>6,"name"=>"Night Frequency Zip Hoodie","cat"=>"Hoodies","price"=>21000,"old"=>25000,
   "img"=>"https://images.unsplash.com/photo-1604644401890-0bd678c83788?w=600&q=80",
   "img2"=>"https://images.unsplash.com/photo-1509942774463-acf339cf87d5?w=600&q=80",
   "tag"=>"Limited","colors"=>["#111","#222","#1a1a2e"],"sizes"=>["S","M","L","XL"],
   "desc"=>"Full zip hoodie in French terry fabric. Reflective Plugboi logo on chest. Dual zip pockets. For when the night calls and you need to look right."],
  ["id"=>7,"name"=>"Plug Boi Bucket Hat","cat"=>"Caps & Hats","price"=>6000,"old"=>null,
   "img"=>"https://images.unsplash.com/photo-1534215754734-18e55d13e346?w=600&q=80",
   "img2"=>"https://images.unsplash.com/photo-1521369909029-2afed882baee?w=600&q=80",
   "tag"=>"Trending","colors"=>["#111","#F5A800","#fff"],"sizes"=>["S/M","L/XL"],
   "desc"=>"The festival essential. All-over pattern bucket hat with Plugboi graphic print. 100% cotton, reversible design with solid colour reverse."],
  ["id"=>8,"name"=>"Fire Frequency Wristband Set","cat"=>"Accessories","price"=>2500,"old"=>null,
   "img"=>"https://images.unsplash.com/photo-1611601322175-ef8ec8c60e1d?w=600&q=80",
   "img2"=>"https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=600&q=80",
   "tag"=>"New","colors"=>["#C0001A","#F5A800","#111"],"sizes"=>["One Size"],
   "desc"=>"Set of 3 silicone wristbands — Plugboi branded. Durable, flexible, and fire. Stack them or wear one. The perfect finishing touch."],
  ["id"=>9,"name"=>"Street Plug Varsity Jacket","cat"=>"Hoodies","price"=>35000,"old"=>42000,
   "img"=>"https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&q=80",
   "img2"=>"https://images.unsplash.com/photo-1509942774463-acf339cf87d5?w=600&q=80",
   "tag"=>"Premium","colors"=>["#111","#C0001A"],"sizes"=>["S","M","L","XL","2XL"],
   "desc"=>"The crown jewel of Plugboi Wears. Varsity jacket in wool-blend body with leather sleeves. Embroidered Yungbeat crest on chest. Only 50 made."],
  ["id"=>10,"name"=>"Afrobeats Tee Vol.2","cat"=>"Tees","price"=>8000,"old"=>9500,
   "img"=>"https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80",
   "img2"=>"https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=600&q=80",
   "tag"=>"Sale","colors"=>["#fff","#111","#C0001A"],"sizes"=>["S","M","L","XL","2XL"],
   "desc"=>"Volume 2 of the Afrobeats series. Map of Africa graphic with 'AFROBEATS TAKEOVER' text. Washed cotton, vintage feel, premium print quality."],
  ["id"=>11,"name"=>"Plug Boi Phone Case","cat"=>"Accessories","price"=>3500,"old"=>null,
   "img"=>"https://images.unsplash.com/photo-1601784551446-20c9e07cdbdb?w=600&q=80",
   "img2"=>"https://images.unsplash.com/photo-1588117305388-c2631a279f82?w=600&q=80",
   "tag"=>"New","colors"=>["#111","#C0001A"],"sizes"=>["iPhone","Samsung","Techno"],
   "desc"=>"Hard-shell phone case with Plugboi graphic. Available for major iPhone and Android models. Shock-absorbent, full wrap print."],
  ["id"=>12,"name"=>"Night Run Jogger Shorts","cat"=>"Joggers","price"=>7500,"old"=>9000,
   "img"=>"https://images.unsplash.com/photo-1591195853828-11db59a44f43?w=600&q=80",
   "img2"=>"https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=600&q=80",
   "tag"=>"Sale","colors"=>["#111","#333","#C0001A"],"sizes"=>["S","M","L","XL","2XL"],
   "desc"=>"Lightweight shorts for day or night — elastic waistband, deep side pockets, Plugboi embroidered patch on left thigh."],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $page_title ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600;700&family=Barlow+Condensed:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<style>
:root{
  --crimson:#C0001A;--amber:#FF6B00;--gold:#F5A800;
  --dark:#0A0A0A;--dark2:#111;--dark3:#1A1A1A;--dark4:#222;
  --muted:#777;
  --fire:linear-gradient(135deg,#C0001A 0%,#FF6B00 50%,#F5A800 100%);
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Barlow',sans-serif;background:var(--dark);color:#fff;overflow-x:hidden}
::-webkit-scrollbar{width:4px}::-webkit-scrollbar-track{background:var(--dark)}::-webkit-scrollbar-thumb{background:var(--fire);border-radius:2px}
.df{font-family:'Bebas Neue',sans-serif;letter-spacing:2px}
.cd{font-family:'Barlow Condensed',sans-serif}
.gt{background:var(--fire);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}

/* NAVBAR */
#navbar{background:rgba(10,10,10,.97);backdrop-filter:blur(20px);border-bottom:1px solid rgba(255,107,0,.15);padding:14px 0;position:sticky;top:0;z-index:1000}
.brand-logo{height:48px}
.nav-back{font-family:'Barlow Condensed',sans-serif;font-weight:600;font-size:.85rem;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.65);text-decoration:none;transition:color .3s;display:flex;align-items:center;gap:6px}
.nav-back:hover{color:var(--gold)}
.shop-title{font-family:'Bebas Neue',sans-serif;font-size:1.6rem;letter-spacing:3px;background:var(--fire);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}

/* CART */
.cart-btn{position:relative;background:rgba(255,107,0,.1);border:1px solid rgba(255,107,0,.3);color:#fff;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.85rem;letter-spacing:1.5px;padding:10px 20px;border-radius:2px;cursor:pointer;transition:all .3s;display:flex;align-items:center;gap:8px}
.cart-btn:hover{background:var(--fire);border-color:transparent}
.cart-count{position:absolute;top:-6px;right:-6px;width:20px;height:20px;background:var(--crimson);border-radius:50%;font-size:.65rem;display:flex;align-items:center;justify-content:center;font-family:'Barlow',sans-serif;font-weight:700}

/* HERO */
#shop-hero{min-height:60vh;background:var(--dark2);position:relative;overflow:hidden;display:flex;align-items:center}
.hero-bg{position:absolute;inset:0;background:linear-gradient(135deg,rgba(192,0,26,.12) 0%,transparent 50%,rgba(245,168,0,.06) 100%)}
.hero-pattern{position:absolute;inset:0;background-image:linear-gradient(rgba(255,107,0,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,107,0,.04) 1px,transparent 1px);background-size:50px 50px}
.hero-tag{font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.7rem;letter-spacing:5px;text-transform:uppercase;color:var(--amber);display:flex;align-items:center;gap:10px;margin-bottom:12px}
.hero-tag::before{content:'';width:24px;height:2px;background:var(--fire)}
.shop-hero-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(3rem,9vw,7rem);letter-spacing:4px;line-height:.9}
.hero-badge{display:inline-block;padding:6px 16px;border-radius:2px;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.75rem;letter-spacing:2px;text-transform:uppercase;margin:4px;border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.6);background:rgba(255,255,255,.04)}
.marquee-strip{background:var(--fire);overflow:hidden;padding:10px 0}
.marquee-track{display:flex;white-space:nowrap;animation:mq 25s linear infinite}
.mq-item{font-family:'Bebas Neue',sans-serif;font-size:.95rem;letter-spacing:4px;padding:0 32px;color:rgba(255,255,255,.85)}

/* FILTERS */
#filters{background:var(--dark);padding:32px 0;border-bottom:1px solid rgba(255,255,255,.06);position:sticky;top:77px;z-index:99}
.filter-btn{font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.8rem;letter-spacing:2px;text-transform:uppercase;padding:9px 22px;border-radius:2px;border:1px solid rgba(255,255,255,.1);background:transparent;color:rgba(255,255,255,.5);cursor:pointer;transition:all .3s;white-space:nowrap}
.filter-btn.active,.filter-btn:hover{background:var(--fire);border-color:transparent;color:#fff}
.sort-sel{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1);color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:.85rem;letter-spacing:1px;padding:8px 14px;border-radius:2px;cursor:pointer}
.sort-sel option{background:var(--dark3)}

/* PRODUCTS */
#products-section{padding:60px 0 100px}
.prod-card{background:var(--dark3);border:1px solid rgba(255,255,255,.06);border-radius:4px;overflow:hidden;transition:all .4s cubic-bezier(.25,1,.5,1);height:100%}
.prod-card:hover{transform:translateY(-8px);border-color:rgba(255,107,0,.35);box-shadow:0 20px 60px rgba(0,0,0,.6),0 0 30px rgba(255,107,0,.12)}
.prod-img-wrap{position:relative;overflow:hidden;background:var(--dark4)}
.prod-img-wrap img{width:100%;height:280px;object-fit:cover;transition:all .6s;filter:brightness(.9)}
.prod-img-wrap .img-hover{position:absolute;inset:0;opacity:0;transition:opacity .4s;object-fit:cover;width:100%;height:100%}
.prod-card:hover .img-main{opacity:0}
.prod-card:hover .img-hover{opacity:1}
.prod-card:hover .prod-img-wrap img{transform:scale(1.04);filter:brightness(1)}
.prod-tag{position:absolute;top:12px;left:12px;padding:4px 10px;border-radius:2px;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.68rem;letter-spacing:2px;text-transform:uppercase;z-index:2}
.tag-new{background:#1DB954;color:#fff}
.tag-best{background:linear-gradient(135deg,#C0001A,#FF6B00);color:#fff}
.tag-lim{background:#F5A800;color:#000}
.tag-prem{background:linear-gradient(135deg,#111,#333);color:#F5A800;border:1px solid #F5A800}
.tag-sale{background:#E8001F;color:#fff}
.tag-trend{background:linear-gradient(135deg,#FF6B00,#F5A800);color:#fff}
.quick-add{position:absolute;bottom:-50px;left:0;right:0;background:var(--fire);padding:14px;text-align:center;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.85rem;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:bottom .3s cubic-bezier(.25,1,.5,1);color:#fff;border:none;width:100%}
.prod-card:hover .quick-add{bottom:0}
.wishlist-btn{position:absolute;top:12px;right:12px;width:34px;height:34px;background:rgba(0,0,0,.5);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .3s;border:none;color:rgba(255,255,255,.6);font-size:.95rem;z-index:2}
.wishlist-btn:hover,.wishlist-btn.active{background:var(--crimson);color:#fff}
.prod-body{padding:18px}
.prod-cat{font-family:'Barlow Condensed',sans-serif;font-size:.7rem;letter-spacing:3px;text-transform:uppercase;color:var(--amber);margin-bottom:4px}
.prod-name{font-family:'Bebas Neue',sans-serif;font-size:1.25rem;letter-spacing:1px;margin-bottom:8px;line-height:1.1}
.prod-colors{display:flex;gap:6px;margin-bottom:10px}
.color-dot{width:14px;height:14px;border-radius:50%;border:2px solid rgba(255,255,255,.2);cursor:pointer;transition:transform .2s}
.color-dot:hover{transform:scale(1.3)}
.prod-price{font-family:'Bebas Neue',sans-serif;font-size:1.5rem;letter-spacing:1px;background:var(--fire);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.prod-old{font-size:.82rem;color:var(--muted);text-decoration:line-through;margin-left:6px}
.prod-sizes{display:flex;gap:5px;flex-wrap:wrap;margin-top:8px}
.sz{font-family:'Barlow Condensed',sans-serif;font-size:.7rem;font-weight:700;letter-spacing:1px;padding:3px 8px;border:1px solid rgba(255,255,255,.15);border-radius:2px;color:rgba(255,255,255,.5)}

/* FEATURES */
#features{background:var(--dark2);padding:60px 0;border-top:1px solid rgba(255,255,255,.05)}
.feat-item{text-align:center;padding:30px 20px}
.feat-icon{width:64px;height:64px;background:rgba(255,107,0,.08);border:1px solid rgba(255,107,0,.2);border-radius:4px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;color:var(--amber);margin:0 auto 16px;transition:all .3s}
.feat-item:hover .feat-icon{background:var(--fire);color:#fff;border-color:transparent}

/* MODAL */
.prod-modal .modal-content{background:var(--dark3);border:1px solid rgba(255,255,255,.1);border-radius:4px}
.prod-modal .modal-header{border-bottom:1px solid rgba(255,255,255,.07);padding:20px 24px}
.prod-modal .modal-body{padding:24px}
.size-btn{font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.82rem;letter-spacing:1.5px;padding:9px 16px;border:1px solid rgba(255,255,255,.15);border-radius:2px;background:transparent;color:rgba(255,255,255,.6);cursor:pointer;transition:all .3s}
.size-btn:hover,.size-btn.active{background:var(--fire);border-color:transparent;color:#fff}
.qty-ctrl{display:flex;align-items:center;gap:0;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.12);border-radius:2px;overflow:hidden;width:fit-content}
.qty-btn{width:38px;height:42px;background:transparent;border:none;color:#fff;font-size:1.1rem;cursor:pointer;transition:background .3s;font-family:'Barlow',sans-serif;font-weight:600}
.qty-btn:hover{background:rgba(255,107,0,.2)}
.qty-val{width:44px;text-align:center;font-family:'Bebas Neue',sans-serif;font-size:1.2rem;letter-spacing:1px;color:#fff;border:none;background:transparent;pointer-events:none}

/* CART DRAWER */
#cartDrawer{position:fixed;top:0;right:-420px;width:420px;max-width:95vw;height:100vh;background:var(--dark3);border-left:1px solid rgba(255,107,0,.2);z-index:9999;transition:right .4s cubic-bezier(.25,1,.5,1);display:flex;flex-direction:column}
#cartDrawer.open{right:0}
#cartOverlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:9998;backdrop-filter:blur(4px)}
#cartOverlay.open{display:block}
.cart-head{padding:20px 24px;border-bottom:1px solid rgba(255,255,255,.07);display:flex;justify-content:space-between;align-items:center}
.cart-body{flex:1;overflow-y:auto;padding:20px 24px}
.cart-foot{padding:20px 24px;border-top:1px solid rgba(255,255,255,.07)}
.cart-item{display:flex;gap:14px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,.06)}
.cart-item img{width:72px;height:72px;object-fit:cover;border-radius:2px;flex-shrink:0}
.rm-btn{background:none;border:none;color:var(--muted);cursor:pointer;font-size:.95rem;transition:color .2s;padding:0}
.rm-btn:hover{color:var(--crimson)}
.empty-cart{text-align:center;padding:60px 20px}
.empty-cart i{font-size:3rem;color:rgba(255,255,255,.12);margin-bottom:16px;display:block}

/* BUTTONS */
.btn-fire{background:var(--fire);color:#fff!important;border:none;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.9rem;letter-spacing:2px;text-transform:uppercase;padding:14px 36px;border-radius:2px;cursor:pointer;transition:all .3s;text-decoration:none;display:inline-block;text-align:center}
.btn-fire:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(255,107,0,.5);color:#fff!important}
.btn-wa{background:#25D366;color:#fff!important;border:none;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.9rem;letter-spacing:2px;text-transform:uppercase;padding:13px 28px;border-radius:2px;cursor:pointer;transition:all .3s;display:inline-flex;align-items:center;gap:8px}
.btn-wa:hover{background:#1eaa52;transform:translateY(-2px);box-shadow:0 8px 28px rgba(37,211,102,.35);color:#fff!important}
.btn-of{background:transparent;color:var(--amber)!important;border:1px solid var(--amber);font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.9rem;letter-spacing:2px;text-transform:uppercase;padding:13px 28px;border-radius:2px;cursor:pointer;transition:all .3s;text-decoration:none;display:inline-block}
.btn-of:hover{background:var(--fire);border-color:transparent;color:#fff!important}

/* TOAST */
#toast{position:fixed;bottom:100px;left:50%;transform:translateX(-50%) translateY(80px);background:var(--dark3);border:1px solid rgba(255,107,0,.4);border-radius:4px;padding:14px 24px;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.9rem;letter-spacing:1.5px;color:#fff;z-index:10000;opacity:0;transition:all .4s;white-space:nowrap;display:flex;align-items:center;gap:10px}
#toast.show{opacity:1;transform:translateX(-50%) translateY(0)}

/* WA FLOAT */
.wa-float{position:fixed;bottom:28px;right:28px;width:58px;height:58px;background:#25D366;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#fff;text-decoration:none;z-index:9997;box-shadow:0 4px 20px rgba(37,211,102,.4);transition:all .3s cubic-bezier(.34,1.56,.64,1)}
.wa-float:hover{transform:scale(1.15);color:#fff}
.wa-float::before{content:'';position:absolute;inset:-4px;border-radius:50%;border:2px solid rgba(37,211,102,.35);animation:wap 2s ease-out infinite}
@keyframes wap{0%{transform:scale(1);opacity:.5}100%{transform:scale(1.5);opacity:0}}
@keyframes mq{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}

/* FOOTER */
footer{background:var(--dark);border-top:1px solid rgba(255,255,255,.06);padding:44px 0 26px}

@media(max-width:768px){
  #filters{top:70px;padding:20px 0}
  .prod-img-wrap img{height:220px}
  #cartDrawer{width:100%;max-width:100%;right:-100%}
  .quick-add{bottom:0}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav id="navbar">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
      <div class="d-flex align-items-center gap-4">
        <a href="index.php" class="nav-back"><i class="bi bi-arrow-left"></i>Back to Site</a>
        <div style="width:1px;height:28px;background:rgba(255,255,255,.1);"></div>
        <div class="shop-title">Plugboi Wears</div>
      </div>
      <div class="d-flex align-items-center gap-3">
        <a href="index.php" class="d-none d-md-block">
          <img src="images/logo.jpg" class="brand-logo" alt="DJ Yungbeat">
        </a>
        <button class="cart-btn" onclick="toggleCart()">
          <i class="bi bi-bag"></i>
          <span>Cart</span>
          <span class="cart-count" id="cartCount">0</span>
        </button>
      </div>
    </div>
  </div>
</nav>

<!-- HERO -->
<section id="shop-hero">
  <div class="hero-bg"></div>
  <div class="hero-pattern"></div>
  <div class="container" style="position:relative;z-index:1;">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6" data-aos="fade-right">
        <div class="hero-tag">Official Clothing Line</div>
        <h1 class="shop-hero-title mb-3">
          <span class="gt">Plugboi</span><br>Wears
        </h1>
        <p style="color:rgba(255,255,255,.7);font-size:1.05rem;line-height:1.8;max-width:500px;margin-bottom:28px;">
          Street culture. Lagos energy. Premium quality. Wear the plug — 
          every piece designed to carry the same fire DJ Yungbeat brings to the decks.
        </p>
        <div class="d-flex gap-2 flex-wrap mb-4">
          <span class="hero-badge"><i class="bi bi-shield-check me-1"></i>100% Premium Cotton</span>
          <span class="hero-badge"><i class="bi bi-truck me-1"></i>Nationwide Delivery</span>
          <span class="hero-badge"><i class="bi bi-arrow-repeat me-1"></i>Easy Returns</span>
          <span class="hero-badge"><i class="bi bi-whatsapp me-1"></i>Order via WhatsApp</span>
        </div>
        <a href="#products-section" class="btn-fire me-3"><i class="bi bi-grid me-2"></i>Shop All</a>
        <a href="index.php" class="btn-of">← Back to DJ Site</a>
      </div>
      <div class="col-lg-6 d-none d-lg-block" data-aos="fade-left">
        <div class="row g-3">
          <?php
          $hero_imgs = [
            ["https://images.unsplash.com/photo-1620799140188-3b2a02fd9a77?w=400&q=80","The Plug Boi Tee","₦8,500"],
            ["https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=400&q=80","Fire Hoodie","₦18,000"],
            ["https://images.unsplash.com/photo-1552902865-b72c031ac5ea?w=400&q=80","Street Joggers","₦14,500"],
          ];
          foreach($hero_imgs as $i=>$hi): ?>
          <div class="col-4">
            <div style="background:var(--dark3);border-radius:4px;overflow:hidden;border:1px solid rgba(255,255,255,.07);<?= $i===1?'margin-top:24px':'' ?>">
              <img src="<?=$hi[0]?>" style="width:100%;height:<?= $i===1?'180':'140' ?>px;object-fit:cover;filter:brightness(.85);">
              <div style="padding:10px 12px;">
                <div style="font-family:'Bebas Neue',sans-serif;font-size:.95rem;letter-spacing:1px;"><?=$hi[1]?></div>
                <div style="font-size:.78rem;background:var(--fire);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;font-weight:700;"><?=$hi[2]?></div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MARQUEE -->
<div class="marquee-strip">
  <div class="marquee-track">
    <?php for($i=0;$i<2;$i++): ?>
    <span class="mq-item">Plugboi Wears</span><span class="mq-item" style="color:rgba(0,0,0,.3)">✦</span>
    <span class="mq-item">New Drop</span><span class="mq-item" style="color:rgba(0,0,0,.3)">✦</span>
    <span class="mq-item">Premium Quality</span><span class="mq-item" style="color:rgba(0,0,0,.3)">✦</span>
    <span class="mq-item">Lagos Made</span><span class="mq-item" style="color:rgba(0,0,0,.3)">✦</span>
    <span class="mq-item">Wear The Plug</span><span class="mq-item" style="color:rgba(0,0,0,.3)">✦</span>
    <span class="mq-item">Street Culture</span><span class="mq-item" style="color:rgba(0,0,0,.3)">✦</span>
    <span class="mq-item">Order on WhatsApp</span><span class="mq-item" style="color:rgba(0,0,0,.3)">✦</span>
    <?php endfor; ?>
  </div>
</div>

<!-- FILTERS -->
<div id="filters">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
      <div class="d-flex gap-2 flex-wrap" id="filterBtns">
        <?php foreach($categories as $cat): ?>
        <button class="filter-btn <?= $cat==='All'?'active':'' ?>" data-filter="<?= $cat ?>"><?= $cat ?></button>
        <?php endforeach; ?>
      </div>
      <div class="d-flex align-items-center gap-10">
        <select class="sort-sel" id="sortSel" onchange="sortProducts()">
          <option value="default">Sort: Featured</option>
          <option value="low">Price: Low → High</option>
          <option value="high">Price: High → Low</option>
          <option value="new">Newest First</option>
        </select>
        <span id="prodCount" style="font-size:.78rem;color:var(--muted);letter-spacing:1px;margin-left:14px;white-space:nowrap;">12 products</span>
      </div>
    </div>
  </div>
</div>

<!-- PRODUCTS -->
<section id="products-section">
  <div class="container">
    <div class="row g-4" id="prodGrid">
      <?php foreach($products as $i=>$p):
        $tag_class = ['Bestseller'=>'tag-best','New Drop'=>'tag-new','New'=>'tag-new','Limited'=>'tag-lim','Premium'=>'tag-prem','Sale'=>'tag-sale','Trending'=>'tag-trend'][$p['tag']] ?? 'tag-new';
        $discount = $p['old'] ? round((1 - $p['price']/$p['old'])*100) : 0;
      ?>
      <div class="col-6 col-md-4 col-lg-3 prod-col" data-cat="<?= $p['cat'] ?>" data-price="<?= $p['price'] ?>" data-id="<?= $p['id'] ?>"
           data-aos="fade-up" data-aos-delay="<?= ($i%4)*70 ?>">
        <div class="prod-card" onclick="openModal(<?= $p['id'] ?>)">
          <div class="prod-img-wrap">
            <img class="img-main" src="<?= $p['img'] ?>" alt="<?= $p['name'] ?>">
            <img class="img-hover" src="<?= $p['img2'] ?>" alt="<?= $p['name'] ?> alt">
            <span class="prod-tag <?= $tag_class ?>"><?= $p['tag'] ?></span>
            <?php if($discount>0): ?>
            <span style="position:absolute;bottom:12px;left:12px;background:rgba(0,0,0,.7);color:#fff;font-size:.68rem;font-weight:700;padding:3px 8px;border-radius:2px;font-family:'Barlow Condensed',sans-serif;letter-spacing:1px;">-<?=$discount?>% OFF</span>
            <?php endif; ?>
            <button class="wishlist-btn" onclick="event.stopPropagation();toggleWish(this)" title="Wishlist">
              <i class="bi bi-heart"></i>
            </button>
            <button class="quick-add" onclick="event.stopPropagation();quickAdd(<?=$p['id']?>)">
              <i class="bi bi-bag-plus me-1"></i>Quick Add
            </button>
          </div>
          <div class="prod-body">
            <div class="prod-cat"><?= $p['cat'] ?></div>
            <div class="prod-name"><?= $p['name'] ?></div>
            <div class="prod-colors">
              <?php foreach($p['colors'] as $c): ?>
              <div class="color-dot" style="background:<?=$c?>;<?= $c==='#fff'?'border-color:rgba(255,255,255,.4)':'' ?>"></div>
              <?php endforeach; ?>
            </div>
            <div class="d-flex align-items-baseline">
              <div class="prod-price">₦<?= number_format($p['price']) ?></div>
              <?php if($p['old']): ?><span class="prod-old">₦<?= number_format($p['old']) ?></span><?php endif; ?>
            </div>
            <div class="prod-sizes">
              <?php foreach(array_slice($p['sizes'],0,4) as $sz): ?>
              <span class="sz"><?=$sz?></span>
              <?php endforeach; ?>
              <?php if(count($p['sizes'])>4): ?><span class="sz">+<?=count($p['sizes'])-4?></span><?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section id="features">
  <div class="container">
    <div class="row g-0">
      <?php
      $feats = [
        ["bi-truck","Free Delivery","Free delivery on all orders over ₦15,000 across Nigeria."],
        ["bi-shield-check","Premium Quality","Every piece is quality-checked before it leaves our hands."],
        ["bi-arrow-repeat","Easy Returns","7-day hassle-free returns on all unworn items."],
        ["bi-whatsapp","Order via WhatsApp","DM us directly on WhatsApp to place or track your order."],
      ];
      foreach($feats as $f): ?>
      <div class="col-6 col-md-3">
        <div class="feat-item" data-aos="fade-up">
          <div class="feat-icon"><i class="bi <?=$f[0]?>"></i></div>
          <div style="font-family:'Bebas Neue',sans-serif;font-size:1.15rem;letter-spacing:1.5px;margin-bottom:6px;"><?=$f[1]?></div>
          <div style="font-size:.83rem;color:var(--muted);line-height:1.6;"><?=$f[2]?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PRODUCT MODAL -->
<div class="modal fade prod-modal" id="prodModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <div style="font-size:.7rem;letter-spacing:3px;color:var(--amber);font-family:'Barlow Condensed',sans-serif;font-weight:700;text-transform:uppercase;" id="mCat">Category</div>
          <div class="df" style="font-size:1.6rem;" id="mName">Product Name</div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-4">
          <div class="col-md-5">
            <div style="position:relative;border-radius:4px;overflow:hidden;">
              <img id="mImg" src="" style="width:100%;height:340px;object-fit:cover;" alt="">
              <span id="mTag" style="position:absolute;top:12px;left:12px;padding:5px 12px;border-radius:2px;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:.72rem;letter-spacing:2px;text-transform:uppercase;"></span>
            </div>
          </div>
          <div class="col-md-7">
            <p style="color:rgba(255,255,255,.7);font-size:.9rem;line-height:1.8;margin-bottom:20px;" id="mDesc">Description</p>
            <div class="mb-4">
              <div style="font-size:.7rem;letter-spacing:3px;color:var(--muted);text-transform:uppercase;font-family:'Barlow Condensed',sans-serif;margin-bottom:10px;">Select Size</div>
              <div class="d-flex gap-2 flex-wrap" id="mSizes"></div>
            </div>
            <div class="mb-4">
              <div style="font-size:.7rem;letter-spacing:3px;color:var(--muted);text-transform:uppercase;font-family:'Barlow Condensed',sans-serif;margin-bottom:10px;">Quantity</div>
              <div class="qty-ctrl">
                <button class="qty-btn" onclick="changeQty(-1)">−</button>
                <span class="qty-val" id="mQty">1</span>
                <button class="qty-btn" onclick="changeQty(1)">+</button>
              </div>
            </div>
            <div class="d-flex align-items-baseline mb-4 gap-2">
              <div class="prod-price" id="mPrice" style="font-size:2rem;"></div>
              <span class="prod-old" id="mOld"></span>
            </div>
            <div class="d-flex gap-3 flex-wrap">
              <button class="btn-fire" onclick="addToCartFromModal()" style="flex:1;">
                <i class="bi bi-bag-plus me-2"></i>Add to Cart
              </button>
              <button class="btn-wa" id="mWaBtn" style="flex:1;">
                <i class="bi bi-whatsapp"></i>Order via WhatsApp
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- CART DRAWER -->
<div id="cartOverlay" onclick="toggleCart()"></div>
<div id="cartDrawer">
  <div class="cart-head">
    <div>
      <div class="df" style="font-size:1.5rem;">Your Cart</div>
      <div style="font-size:.75rem;color:var(--muted);letter-spacing:1px;" id="cartItemsLabel">0 items</div>
    </div>
    <button onclick="toggleCart()" style="background:none;border:none;color:rgba(255,255,255,.5);font-size:1.3rem;cursor:pointer;transition:color .2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.5)'">
      <i class="bi bi-x-lg"></i>
    </button>
  </div>
  <div class="cart-body" id="cartBody">
    <div class="empty-cart">
      <i class="bi bi-bag"></i>
      <div style="font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:2px;margin-bottom:8px;">Your Cart is Empty</div>
      <div style="font-size:.85rem;color:var(--muted);">Add some fire pieces to get started.</div>
    </div>
  </div>
  <div class="cart-foot" id="cartFoot" style="display:none;">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <span style="font-family:'Barlow Condensed',sans-serif;font-weight:600;letter-spacing:1px;font-size:.9rem;color:var(--muted);text-transform:uppercase;">Subtotal</span>
      <span class="df" style="font-size:1.6rem;background:var(--fire);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;" id="cartTotal">₦0</span>
    </div>
    <div class="d-flex flex-column gap-2">
      <button class="btn-wa w-100" onclick="checkoutWhatsApp()" style="justify-content:center;padding:14px;">
        <i class="bi bi-whatsapp"></i>Checkout via WhatsApp
      </button>
      <button class="btn-of w-100" onclick="clearCart()" style="padding:11px;font-size:.8rem;">Clear Cart</button>
    </div>
    <p style="font-size:.72rem;color:var(--muted);text-align:center;margin-top:10px;line-height:1.5;">Orders processed via WhatsApp. Our team will confirm and arrange delivery.</p>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="row gy-4 align-items-center">
      <div class="col-md-4 text-center text-md-start">
        <img src="images/logo.jpg" style="height:54px;margin-bottom:10px;" alt="DJ Yungbeat">
        <p style="font-size:.82rem;color:var(--muted);max-width:260px;line-height:1.7;">Plugboi Wears — the official clothing line of DJ Yungbeat The Plug Boi.</p>
      </div>
      <div class="col-md-4 text-center">
        <div style="font-family:'Bebas Neue',sans-serif;font-size:1.3rem;letter-spacing:4px;background:var(--fire);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:8px;">WEAR THE PLUG</div>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
          <a href="index.php" style="font-size:.78rem;color:var(--muted);text-decoration:none;">← DJ Site</a>
          <a href="index.php#booking" style="font-size:.78rem;color:var(--amber);text-decoration:none;">Book DJ</a>
          <a href="index.php#mixtapes" style="font-size:.78rem;color:var(--muted);text-decoration:none;">Mixtapes</a>
        </div>
      </div>
      <div class="col-md-4 text-center text-md-end">
        <div style="display:flex;gap:8px;justify-content:center;justify-content:flex-end;flex-wrap:wrap;">
          <?php foreach(['instagram','tiktok','youtube','twitter-x','whatsapp'] as $s): ?>
          <a href="#" style="width:42px;height:42px;background:var(--dark3);border:1px solid rgba(255,255,255,.1);border-radius:4px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.5);text-decoration:none;transition:all .3s;font-size:1rem;"
             onmouseover="this.style.background='linear-gradient(135deg,#C0001A,#FF6B00,#F5A800)';this.style.color='#fff';this.style.borderColor='transparent'"
             onmouseout="this.style.background='var(--dark3)';this.style.color='rgba(255,255,255,.5)';this.style.borderColor='rgba(255,255,255,.1)'">
            <i class="bi bi-<?=$s?>"></i>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <hr style="border-color:rgba(255,255,255,.06);margin:28px 0;">
    <div class="d-flex flex-wrap justify-content-between gap-3">
      <p style="font-size:.76rem;color:var(--muted);margin:0;">&copy; <?=date('Y')?> Plugboi Wears. A DJ Yungbeat Brand.</p>
      <p style="font-size:.76rem;color:var(--muted);margin:0;">Lagos, Nigeria 🇳🇬</p>
    </div>
  </div>
</footer>

<!-- WA FLOAT -->
<a href="https://wa.me/<?=$whatsapp_number?>?text=Hi!%20I%20want%20to%20order%20from%20Plugboi%20Wears%20🛍️" target="_blank" class="wa-float" title="Order on WhatsApp">
  <i class="bi bi-whatsapp"></i>
</a>

<!-- TOAST -->
<div id="toast"><i class="bi bi-check-circle-fill" style="color:#1DB954;"></i><span id="toastMsg">Added to cart!</span></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({duration:650,easing:'ease-out-cubic',once:true,offset:50});

// ── Product Data (JS mirror) ──
const PRODUCTS = <?= json_encode(array_map(fn($p)=>['id'=>$p['id'],'name'=>$p['name'],'cat'=>$p['cat'],'price'=>$p['price'],'old'=>$p['old'],'img'=>$p['img'],'tag'=>$p['tag'],'colors'=>$p['colors'],'sizes'=>$p['sizes'],'desc'=>$p['desc']], $products)) ?>;

// ── Cart State ──
let cart = JSON.parse(localStorage.getItem('plugboi_cart')||'[]');
let currentProduct = null, currentQty = 1, selectedSize = null;

function saveCart(){localStorage.setItem('plugboi_cart',JSON.stringify(cart));updateCartUI()}

function updateCartUI(){
  const total = cart.reduce((s,i)=>s+i.price*i.qty,0);
  const count = cart.reduce((s,i)=>s+i.qty,0);
  document.getElementById('cartCount').textContent = count;
  document.getElementById('cartItemsLabel').textContent = count+' item'+(count!==1?'s':'');
  document.getElementById('cartTotal').textContent = '₦'+total.toLocaleString();
  const body = document.getElementById('cartBody');
  const foot = document.getElementById('cartFoot');
  if(!cart.length){
    body.innerHTML = `<div class="empty-cart"><i class="bi bi-bag"></i><div style="font-family:'Bebas Neue',sans-serif;font-size:1.4rem;letter-spacing:2px;margin-bottom:8px;">Your Cart is Empty</div><div style="font-size:.85rem;color:var(--muted);">Add some fire pieces to get started.</div></div>`;
    foot.style.display='none';
  } else {
    body.innerHTML = cart.map((item,idx)=>`
      <div class="cart-item">
        <img src="${item.img}" alt="${item.name}">
        <div style="flex:1;min-width:0;">
          <div style="font-family:'Bebas Neue',sans-serif;font-size:1rem;letter-spacing:1px;margin-bottom:2px;">${item.name}</div>
          <div style="font-size:.75rem;color:var(--muted);margin-bottom:6px;">${item.size} · Qty: ${item.qty}</div>
          <div style="font-family:'Bebas Neue',sans-serif;font-size:1.1rem;background:var(--fire);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">₦${(item.price*item.qty).toLocaleString()}</div>
        </div>
        <button class="rm-btn" onclick="removeFromCart(${idx})"><i class="bi bi-trash3"></i></button>
      </div>
    `).join('');
    foot.style.display='block';
  }
}

function addToCart(id, size, qty){
  const p = PRODUCTS.find(x=>x.id===id);
  if(!p) return;
  const sz = size || p.sizes[0];
  const existing = cart.find(x=>x.id===id&&x.size===sz);
  if(existing) existing.qty+=qty;
  else cart.push({id:p.id,name:p.name,price:p.price,img:p.img,size:sz,qty:qty||1});
  saveCart();
  showToast('Added to cart — '+p.name);
}

function removeFromCart(idx){cart.splice(idx,1);saveCart()}
function clearCart(){cart=[];saveCart()}

function quickAdd(id){addToCart(id,null,1)}

function toggleCart(){
  document.getElementById('cartDrawer').classList.toggle('open');
  document.getElementById('cartOverlay').classList.toggle('open');
  document.body.style.overflow = document.getElementById('cartDrawer').classList.contains('open')?'hidden':'';
}

function checkoutWhatsApp(){
  if(!cart.length)return;
  let msg = '🛍️ *PLUGBOI WEARS ORDER*\n\n';
  cart.forEach(i=>{ msg+=`👕 *${i.name}*\n   Size: ${i.size} | Qty: ${i.qty} | ₦${(i.price*i.qty).toLocaleString()}\n\n` });
  msg += `💰 *Total: ₦${cart.reduce((s,i)=>s+i.price*i.qty,0).toLocaleString()}*\n\nPlease confirm my order and arrange delivery. Thank you!`;
  window.open(`https://wa.me/<?=$cart_wa?>?text=${encodeURIComponent(msg)}`,'_blank');
}

// ── Modal ──
function openModal(id){
  currentProduct = PRODUCTS.find(p=>p.id===id);
  if(!currentProduct) return;
  currentQty=1; selectedSize=null;
  document.getElementById('mName').textContent = currentProduct.name;
  document.getElementById('mCat').textContent = currentProduct.cat;
  document.getElementById('mImg').src = currentProduct.img;
  document.getElementById('mDesc').textContent = currentProduct.desc;
  document.getElementById('mPrice').textContent = '₦'+currentProduct.price.toLocaleString();
  document.getElementById('mOld').textContent = currentProduct.old?'₦'+currentProduct.old.toLocaleString():'';
  document.getElementById('mQty').textContent = '1';
  const tag = document.getElementById('mTag');
  tag.textContent = currentProduct.tag;
  tag.className = 'prod-tag <?php ?>';
  const tagMap={'Bestseller':'tag-best','New Drop':'tag-new','New':'tag-new','Limited':'tag-lim','Premium':'tag-prem','Sale':'tag-sale','Trending':'tag-trend'};
  tag.style.cssText = '';
  tag.className = '';
  const tc = tagMap[currentProduct.tag]||'tag-new';
  tag.setAttribute('style','position:absolute;top:12px;left:12px;padding:5px 12px;border-radius:2px;font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:.72rem;letter-spacing:2px;text-transform:uppercase;'+(tc==='tag-best'?'background:linear-gradient(135deg,#C0001A,#FF6B00);color:#fff':tc==='tag-new'?'background:#1DB954;color:#fff':tc==='tag-lim'?'background:#F5A800;color:#000':tc==='tag-prem'?'background:#111;color:#F5A800;border:1px solid #F5A800':tc==='tag-sale'?'background:#E8001F;color:#fff':'background:linear-gradient(135deg,#FF6B00,#F5A800);color:#fff'));
  tag.textContent = currentProduct.tag;
  const sizesEl = document.getElementById('mSizes');
  sizesEl.innerHTML = currentProduct.sizes.map(s=>`<button class="size-btn" onclick="selectSize(this,'${s}')">${s}</button>`).join('');
  // WA button
  document.getElementById('mWaBtn').onclick = ()=>{
    const sz = selectedSize||currentProduct.sizes[0];
    const msg = `🛍️ *PLUGBOI WEARS ORDER*\n\n👕 *${currentProduct.name}*\n   Size: ${sz} | Qty: ${currentQty} | ₦${(currentProduct.price*currentQty).toLocaleString()}\n\nPlease confirm my order!`;
    window.open(`https://wa.me/<?=$cart_wa?>?text=${encodeURIComponent(msg)}`,'_blank');
  };
  new bootstrap.Modal(document.getElementById('prodModal')).show();
}

function selectSize(btn,sz){
  document.querySelectorAll('#mSizes .size-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active'); selectedSize=sz;
}

function changeQty(d){
  currentQty=Math.max(1,currentQty+d);
  document.getElementById('mQty').textContent=currentQty;
}

function addToCartFromModal(){
  if(!currentProduct)return;
  const sz = selectedSize||currentProduct.sizes[0];
  addToCart(currentProduct.id,sz,currentQty);
  bootstrap.Modal.getInstance(document.getElementById('prodModal')).hide();
  toggleCart();
}

// ── Filter & Sort ──
const cols = document.querySelectorAll('.prod-col');

document.querySelectorAll('.filter-btn').forEach(btn=>{
  btn.addEventListener('click',function(){
    document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active'));
    this.classList.add('active');
    const f=this.dataset.filter;
    let vis=0;
    cols.forEach(c=>{
      const show = f==='All'||c.dataset.cat===f;
      c.style.display=show?'':'none';
      if(show)vis++;
    });
    document.getElementById('prodCount').textContent=vis+' product'+(vis!==1?'s':'');
  });
});

function sortProducts(){
  const v=document.getElementById('sortSel').value;
  const grid=document.getElementById('prodGrid');
  const arr=[...cols].filter(c=>c.style.display!=='none');
  arr.sort((a,b)=>{
    if(v==='low')return+a.dataset.price-+b.dataset.price;
    if(v==='high')return+b.dataset.price-+a.dataset.price;
    if(v==='new')return+b.dataset.id-+a.dataset.id;
    return+a.dataset.id-+b.dataset.id;
  });
  arr.forEach(el=>grid.appendChild(el));
}

// ── Wishlist ──
function toggleWish(btn){btn.classList.toggle('active');btn.querySelector('i').className=btn.classList.contains('active')?'bi bi-heart-fill':'bi bi-heart'}

// ── Toast ──
function showToast(msg){
  const t=document.getElementById('toast');
  document.getElementById('toastMsg').textContent=msg;
  t.classList.add('show');
  setTimeout(()=>t.classList.remove('show'),2800);
}

updateCartUI();
</script>
</body>
</html>