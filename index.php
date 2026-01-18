<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>ShopX — Cinematic Luxury E-commerce</title>

<!-- Tailwind (CDN) -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- GSAP + ScrollTrigger + Flip -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/Flip.min.js"></script>

<!-- VanillaTilt for 3D card tilt -->
<script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.7.2/dist/vanilla-tilt.min.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#071018;
    --card:#0f1720;
    --accent1:#ff416c;
    --accent2:#ff4b2b;
    --glass: rgba(255,255,255,0.04);
  }
  html,body{height:100%}
  body{
    font-family:Inter,system-ui,Segoe UI,Roboto,'Helvetica Neue',Arial;
    background: radial-gradient(1200px 600px at 10% 10%, rgba(255,65,108,0.06), transparent),
                radial-gradient(1000px 500px at 90% 90%, rgba(255,75,43,0.04), transparent),
                var(--bg);
    color:#e6eef6;
    -webkit-font-smoothing:antialiased;
    -moz-osx-font-smoothing:grayscale;
    overflow-x:hidden;
  }

  /* Hero decorations */
  .floating-orb{ position:absolute; border-radius:50%; filter:blur(40px); opacity:0.6; mix-blend-mode: screen; animation: floaty 8s ease-in-out infinite; }
  .floating-orb.s1{ width:420px; height:420px; left:-6%; top:6%; background:linear-gradient(135deg,var(--accent1),#8a3ff0); }
  .floating-orb.s2{ width:260px; height:260px; right:-6%; bottom:4%; background:linear-gradient(135deg,var(--accent2),#ffd24a); animation-duration:10s; }

  @keyframes floaty { from{transform: translateY(0)} 50%{transform: translateY(-32px)} to{transform: translateY(0)} }

  /* glass card */
  .glass {
    background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.02));
    border: 1px solid rgba(255,255,255,0.04);
    backdrop-filter: blur(6px);
  }

  /* product card specifics */
  .product-thumb { transform-origin: center; transition: transform .28s cubic-bezier(.2,.9,.3,1), box-shadow .28s; }
  .product-thumb:hover{ transform: translateY(-8px) scale(1.02); box-shadow: 0 30px 60px rgba(2,6,23,0.7); }

  /* subtle scrollbar hide */
  .no-scrollbar::-webkit-scrollbar { display:none }
  .no-scrollbar { -ms-overflow-style:none; scrollbar-width:none; }

  /* small UI */
  .badge-glow {
    background: linear-gradient(90deg,var(--accent1),var(--accent2));
    padding: .25rem .6rem;
    border-radius: 999px;
    color: white;
    font-weight:700;
    box-shadow: 0 6px 30px rgba(255,65,108,0.18), inset 0 -6px 20px rgba(255,75,43,0.06);
  }
  /* Fly image layer will be positioned into body */
  .fly-img{
    position:fixed; z-index:9999; pointer-events:none; border-radius:10px; width:160px; height:160px; object-fit:cover;
  }

  /* header nav blur */
  header nav a{ transition: color .18s; }
  .glass-border{ border: 1px solid rgba(255,255,255,0.04); }
  .focus-ring:focus{ outline: none; box-shadow: 0 0 0 6px rgba(255,65,108,0.06); border-color: rgba(255,65,108,0.8) }
</style>
</head>
<body>

<!-- --------------------------
  TOP NAV (with cart counter)
--------------------------->
<header class="fixed w-full z-40">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex items-center justify-between py-4">
      <div class="flex items-center gap-4">
        <div class="p-2 rounded-lg glass-border glass" style="display:flex;align-items:center;gap:.5rem">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" class="drop-shadow-lg">
            <defs><linearGradient id="g1" x1="0" x2="1"><stop offset="0" stop-color="#ff416c"/><stop offset="1" stop-color="#ff4b2b"/></linearGradient></defs>
            <rect x="2" y="2" width="20" height="20" rx="5" fill="url(#g1)"></rect>
          </svg>
          <div class="ml-2 text-white font-extrabold text-xl">ShopX</div>
        </div>
      </div>

      <nav class="hidden md:flex items-center gap-6 text-slate-300 font-medium">
        <a href="#home" class="hover:text-white">Home</a>
        <a href="#categories" class="hover:text-white">Categories</a>
        <a href="#products" class="hover:text-white">Products</a>
        <a href="#offers" class="hover:text-white">Offers</a>
        <a href="#contact" class="hover:text-white">Contact</a>
      </nav>

      <div class="flex items-center gap-4">
        <div class="relative">
          <button id="cartBtn" aria-label="Open cart" class="glass p-2 rounded-lg focus-ring">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M3 3h2l.4 2M7 13h10l4-8H7" stroke="#fff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
          <span id="cartCount" class="absolute -top-2 -right-2 badge-glow text-xs">0</span>
        </div>
        <div class="hidden md:block">
          <button id="signinBtn" class="py-2 px-4 rounded-lg glass text-sm font-semibold">Sign in</button>
        </div>

        <!-- mobile menu toggle -->
        <button id="mobileToggle" class="md:hidden glass p-2 rounded-lg">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M3 6h18M3 12h18M3 18h18" stroke="#fff" stroke-width="1.6" stroke-linecap="round"/></svg>
        </button>
      </div>
    </div>
  </div>
</header>

<!-- small mobile nav -->
<div id="mobileNav" class="fixed inset-x-4 top-20 z-30 hidden glass p-4 rounded-xl">
  <div class="flex flex-col gap-3 text-center">
    <a href="#home" class="py-2">Home</a>
    <a href="#categories" class="py-2">Categories</a>
    <a href="#products" class="py-2">Products</a>
    <a href="#offers" class="py-2">Offers</a>
  </div>
</div>

<!-- --------------------------
  HERO (parallax + product mockup)
--------------------------->
<section id="home" class="relative pt-28 overflow-hidden">
  <!-- big floating orbs -->
  <div class="floating-orb s1"></div>
  <div class="floating-orb s2"></div>

  <!-- subtle particle canvas (behind content) -->
  <canvas id="particles" class="absolute inset-0 w-full h-full -z-10"></canvas>

  <div class="max-w-7xl mx-auto px-6 lg:px-8 py-28">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <!-- left hero copy -->
      <div class="lg:col-span-6 space-y-6">
        <div class="inline-flex items-center gap-3">
          <span class="badge-glow">New • Limited</span>
          <span class="text-slate-300 text-sm">Free shipping over $75</span>
        </div>
        <h1 class="text-4xl md:text-6xl leading-tight font-extrabold">
          Cinematic <span style="background:linear-gradient(90deg,var(--accent1),var(--accent2)); -webkit-background-clip:text; color:transparent">shopping</span> for extraordinary things.
        </h1>
        <p class="text-slate-300 max-w-xl">
          Handpicked collections, immersive product previews, and fluid micro-interactions — a premium storefront crafted to convert and delight.
        </p>

        <div class="flex gap-4 items-center mt-4">
          <a href="#products" class="inline-flex items-center gap-3 px-6 py-3 rounded-xl text-sm font-semibold" style="background:linear-gradient(90deg,var(--accent1),var(--accent2)); box-shadow: 0 12px 40px rgba(255,65,108,0.14);">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 3h2l.4 2M7 13h10l4-8H7" stroke="#fff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Shop the Drop
          </a>

          <button id="previewBtn" class="glass p-3 rounded-xl text-sm focus-ring" title="Quick tour">Quick Tour</button>
        </div>

        <div class="grid grid-cols-2 gap-3 mt-8">
          <div class="glass p-4 rounded-xl">
            <div class="text-xs text-slate-300">Best Seller</div>
            <div class="font-semibold">Urban Headphones</div>
            <div class="text-pink-300 font-bold">$129</div>
          </div>
          <div class="glass p-4 rounded-xl">
            <div class="text-xs text-slate-300">Top Rated</div>
            <div class="font-semibold">Minimal Leather Bag</div>
            <div class="text-pink-300 font-bold">$189</div>
          </div>
        </div>
      </div>

      <!-- right hero product mockup -->
      <div class="lg:col-span-6 relative">
        <div id="heroMock" class="relative mx-auto w-full max-w-xl">
          <!-- glass frame -->
          <div class="glass rounded-3xl p-6 relative overflow-visible">
            <!-- 3D product poster -->
            <div class="relative">
              <div class="bg-gradient-to-tr from-black/40 via-transparent to-black/20 rounded-2xl p-6 transform translate-y-0" style="backdrop-filter: blur(6px);">
                <div class="relative">
                  <!-- product image (replace with your mockup) -->
                  <img src="1.png" alt="Hero product" id="heroProdImg" class="w-full h-[360px] object-contain rounded-xl drop-shadow-2xl" style="transform: translateY(-8px) rotate(-2deg);" />
                </div>

                <!-- floating badges -->
                <div class="absolute -top-4 -right-4">
                  <div class="badge-glow">-30%</div>
                </div>

                <div class="mt-4 flex justify-between items-end">
                  <div>
                    <div class="text-slate-300 text-sm">Limited Edition</div>
                    <div class="text-2xl font-bold">Aurora Speaker</div>
                    <div class="text-pink-300 font-extrabold text-xl">$219</div>
                  </div>
                  <div class="flex flex-col gap-2">
                    <button id="heroAdd" class="inline-flex items-center gap-3 px-4 py-2 rounded-xl" style="background:linear-gradient(90deg,var(--accent1),var(--accent2));">
                      Add to cart
                    </button>
                    <button id="heroQuick" class="glass px-4 py-2 rounded-xl">Quick view</button>
                  </div>
                </div>

              </div>
            </div>
          </div>

          <!-- decorative SVG wave -->
          <svg class="absolute left-0 -bottom-10 opacity-30" width="360" height="120" viewBox="0 0 360 120" fill="none">
            <path d="M0 60 C90 0 270 120 360 60 L360 120 L0 120 Z" fill="url(#g2)"></path>
            <defs><linearGradient id="g2" x1="0" x2="1"><stop offset="0" stop-color="#ff416c"/><stop offset="1" stop-color="#ffd24a"/></linearGradient></defs>
          </svg>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- --------------------------
  CATEGORIES (3D tilt + labels)
--------------------------->
<section id="categories" class="py-20">
  <div class="max-w-7xl mx-auto px-6 lg:px-8">
    <div class="flex items-center justify-between mb-8">
      <h3 class="text-2xl font-bold">Explore categories</h3>
      <div class="text-sm text-slate-300">Curated collections for style & tech</div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <!-- category card -->
      <div class="product-card glass p-4 rounded-2xl group" data-tilt data-tilt-max="12" data-tilt-speed="400">
        <div class="relative overflow-hidden rounded-xl">
          <img src="2.png" class="w-full h-48 object-cover rounded-lg product-thumb" alt="">
          <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
          <div class="absolute left-4 bottom-4 text-white">
            <div class="font-bold text-lg">Electronics</div>
            <div class="text-sm text-slate-300">Audio, wearables, gadgets</div>
          </div>
        </div>
      </div>

      <div class="product-card glass p-4 rounded-2xl group" data-tilt data-tilt-max="12" data-tilt-speed="400">
        <div class="relative overflow-hidden rounded-xl">
          <img src="3.png" class="w-full h-48 object-cover rounded-lg product-thumb" alt="">
          <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
          <div class="absolute left-4 bottom-4 text-white">
            <div class="font-bold text-lg">Fashion</div>
            <div class="text-sm text-slate-300">Wearables & lifestyle</div>
          </div>
        </div>
      </div>

      <div class="product-card glass p-4 rounded-2xl group" data-tilt data-tilt-max="12" data-tilt-speed="400">
        <div class="relative overflow-hidden rounded-xl">
          <img src="4.png" class="w-full h-48 object-cover rounded-lg product-thumb" alt="">
          <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
          <div class="absolute left-4 bottom-4 text-white">
            <div class="font-bold text-lg">Home</div>
            <div class="text-sm text-slate-300">Decor & essentials</div>
          </div>
        </div>
      </div>

      <div class="product-card glass p-4 rounded-2xl group" data-tilt data-tilt-max="12" data-tilt-speed="400">
        <div class="relative overflow-hidden rounded-xl">
          <img src="9.png" class="w-full h-48 object-cover rounded-lg product-thumb" alt="">
          <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
          <div class="absolute left-4 bottom-4 text-white">
            <div class="font-bold text-lg">Beauty</div>
            <div class="text-sm text-slate-300">Skincare & wellness</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- --------------------------
  FEATURED / PRODUCT GRID (fly-to-cart + quick view)
--------------------------->
<section id="products" class="py-20 bg-gradient-to-b from-transparent to-black/20">
  <div class="max-w-7xl mx-auto px-6 lg:px-8">
    <div class="flex items-center justify-between mb-8">
      <h3 class="text-2xl font-bold">Featured products</h3>
      <div class="text-sm text-slate-300">Handpicked for this season</div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      <!-- product card template (repeat) -->
      <!-- product 1 -->
      <article class="glass rounded-2xl p-4 product-card" data-id="1" data-title="Aurora Speaker" data-price="219" data-img="product1.jpg">
        <div class="relative">
          <div class="absolute top-3 left-3 badge-glow text-xs">Hot</div>
          <button class="absolute top-3 right-3 glass p-2 rounded-lg quick-heart" title="Wishlist">
            <svg width="16" height="16" viewBox="0 0 24 24"><path d="M12 21s-7.5-4.5-9.5-8A6.5 6.5 0 0 1 12 4.5 6.5 6.5 0 0 1 21.5 13c-2 3.5-9.5 8-9.5 8z" stroke="#fff" stroke-width="0.6" fill="none"/></svg>
          </button>

          <div class="rounded-lg overflow-hidden">
            <img src="1.png" class="w-full h-52 object-cover rounded-md product-thumb" alt="">
          </div>
        </div>

        <div class="mt-4">
          <div class="text-sm text-slate-300">Limited Edition</div>
          <h4 class="font-semibold text-lg">Aurora Speaker</h4>
          <div class="mt-2 flex items-center justify-between">
            <div class="font-bold text-pink-300">$219</div>
            <div class="flex gap-2">
              <button class="glass px-3 py-2 rounded-lg quick-view text-sm">Quick view</button>
              <button class="add-cart inline-flex items-center gap-2 px-3 py-2 rounded-lg" style="background:linear-gradient(90deg,var(--accent1),var(--accent2)); color:white; font-weight:700;">Add</button>
            </div>
          </div>
        </div>
      </article>

      <!-- product 2 -->
      <article class="glass rounded-2xl p-4 product-card" data-id="2" data-title="Urban Headphones" data-price="129" data-img="product2.jpg">
        <div class="relative">
          <div class="absolute top-3 left-3 badge-glow text-xs">Best</div>
          <div class="absolute top-3 right-3 glass p-2 rounded-lg">★ 4.8</div>
          <div class="rounded-lg overflow-hidden">
            <img src="6.png" class="w-full h-52 object-cover rounded-md product-thumb" alt="">
          </div>
        </div>

        <div class="mt-4">
          <div class="text-sm text-slate-300">Gadget</div>
          <h4 class="font-semibold text-lg">Urban Headphones</h4>
          <div class="mt-2 flex items-center justify-between">
            <div class="font-bold text-pink-300">$129</div>
            <div class="flex gap-2">
              <button class="glass px-3 py-2 rounded-lg quick-view text-sm">Quick view</button>
              <button class="add-cart inline-flex items-center gap-2 px-3 py-2 rounded-lg" style="background:linear-gradient(90deg,var(--accent1),var(--accent2)); color:white; font-weight:700;">Add</button>
            </div>
          </div>
        </div>
      </article>

      <!-- product 3 -->
      <article class="glass rounded-2xl p-4 product-card" data-id="3" data-title="Minimal Leather Bag" data-price="189" data-img="product3.jpg">
        <div class="relative">
          <div class="absolute top-3 left-3 badge-glow text-xs">Design</div>
          <div class="rounded-lg overflow-hidden">
            <img src="7.png" class="w-full h-52 object-cover rounded-md product-thumb" alt="">
          </div>
        </div>

        <div class="mt-4">
          <div class="text-sm text-slate-300">Lifestyle</div>
          <h4 class="font-semibold text-lg">Minimal Leather Bag</h4>
          <div class="mt-2 flex items-center justify-between">
            <div class="font-bold text-pink-300">$189</div>
            <div class="flex gap-2">
              <button class="glass px-3 py-2 rounded-lg quick-view text-sm">Quick view</button>
              <button class="add-cart inline-flex items-center gap-2 px-3 py-2 rounded-lg" style="background:linear-gradient(90deg,var(--accent1),var(--accent2)); color:white; font-weight:700;">Add</button>
            </div>
          </div>
        </div>
      </article>

      <!-- product 4 -->
      <article class="glass rounded-2xl p-4 product-card" data-id="4" data-title="Skin Ritual Set" data-price="79" data-img="product4.jpg">
        <div class="relative">
          <div class="absolute top-3 left-3 badge-glow text-xs">Beauty</div>
          <div class="rounded-lg overflow-hidden">
            <img src="8.png" class="w-full h-52 object-cover rounded-md product-thumb" alt="">
          </div>
        </div>

        <div class="mt-4">
          <div class="text-sm text-slate-300">Wellness</div>
          <h4 class="font-semibold text-lg">Skin Ritual Set</h4>
          <div class="mt-2 flex items-center justify-between">
            <div class="font-bold text-pink-300">$79</div>
            <div class="flex gap-2">
              <button class="glass px-3 py-2 rounded-lg quick-view text-sm">Quick view</button>
              <button class="add-cart inline-flex items-center gap-2 px-3 py-2 rounded-lg" style="background:linear-gradient(90deg,var(--accent1),var(--accent2)); color:white; font-weight:700;">Add</button>
            </div>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- --------------------------
  SPECIAL OFFERS (countdown + sliding)
--------------------------->
<section id="offers" class="py-20">
  <div class="max-w-7xl mx-auto px-6 lg:px-8">
    <div class="flex items-center justify-between mb-8">
      <h3 class="text-2xl font-bold">Limited-time offers</h3>
      <div class="text-sm text-slate-300">Hurry — these end soon</div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="glass p-6 rounded-2xl relative overflow-hidden">
        <div class="absolute -top-12 -right-12 opacity-30"><svg width="200" height="200"><circle cx="100" cy="100" r="80" fill="url(#g3)"/></svg></div>
        <h4 class="font-bold text-lg">50% Off Headphones</h4>
        <p class="text-slate-300">Selected models only</p>
        <div class="mt-4 text-2xl font-extrabold text-pink-300" id="cd1">...</div>
        <div class="mt-6 flex gap-3">
          <button class="glass px-4 py-2 rounded-lg">View deal</button>
          <button class="inline-flex items-center gap-2 px-4 py-2 rounded-lg" style="background:linear-gradient(90deg,var(--accent1),var(--accent2)); font-weight:700;">Shop</button>
        </div>
      </div>

      <div class="glass p-6 rounded-2xl">
        <h4 class="font-bold text-lg">Buy 1 Get 1</h4>
        <p class="text-slate-300">Selected fashion</p>
        <div class="mt-4 text-2xl font-extrabold text-pink-300" id="cd2">...</div>
        <div class="mt-6 flex gap-3">
          <button class="glass px-4 py-2 rounded-lg">View deal</button>
          <button class="inline-flex items-center gap-2 px-4 py-2 rounded-lg" style="background:linear-gradient(90deg,var(--accent1),var(--accent2)); font-weight:700;">Shop</button>
        </div>
      </div>

      <div class="glass p-6 rounded-2xl">
        <h4 class="font-bold text-lg">Free shipping $100+</h4>
        <p class="text-slate-300">Across all categories</p>
        <div class="mt-4 text-2xl font-extrabold text-pink-300" id="cd3">...</div>
        <div class="mt-6 flex gap-3">
          <button class="glass px-4 py-2 rounded-lg">View deal</button>
          <button class="inline-flex items-center gap-2 px-4 py-2 rounded-lg" style="background:linear-gradient(90deg,var(--accent1),var(--accent2)); font-weight:700;">Shop</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- --------------------------
  TESTIMONIALS + NEWSLETTER
--------------------------->
<section class="py-20 bg-gradient-to-b from-transparent to-black/10">
  <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 glass p-8 rounded-2xl">
      <h4 class="font-bold text-xl mb-4">What people say</h4>
      <div class="space-y-4">
        <blockquote class="text-slate-300 italic">“The design and attention to micro-interactions are insane — feels premium and converts.”</blockquote>
        <div class="flex items-center gap-4">
          <img class="w-12 h-12 rounded-full object-cover" src="5.png" />
          <div>
            <div class="font-semibold">A. Thompson</div>
            <div class="text-sm text-slate-300">Product Manager, NYC</div>
          </div>
        </div>
      </div>
    </div>

    <aside class="glass p-8 rounded-2xl">
      <h4 class="font-bold text-xl mb-4">Join the newsletter</h4>
      <p class="text-sm text-slate-300 mb-4">Get exclusive drops & early access</p>
      <form id="newsletterForm" class="flex gap-2">
        <input class="flex-1 p-3 rounded-lg bg-transparent border border-white/6 focus-ring" placeholder="Enter email" />
        <button class="inline-flex items-center px-4 py-3 rounded-lg" style="background:linear-gradient(90deg,var(--accent1),var(--accent2));">Subscribe</button>
      </form>
    </aside>
  </div>
</section>

<!-- --------------------------
  CART SIDEBAR (animated)
--------------------------->
<aside id="cartSidebar" class="fixed right-0 top-0 h-full w-96 z-50 transform translate-x-full glass p-6 overflow-y-auto">
  <div class="flex items-center justify-between mb-4">
    <h4 class="text-xl font-bold">Your cart</h4>
    <button id="cartClose" class="glass p-2 rounded-lg">Close</button>
  </div>

  <div id="cartList" class="space-y-4">
    <!-- injected items -->
  </div>

  <div class="mt-6 border-t border-white/6 pt-6">
    <div class="flex items-center justify-between text-slate-300 mb-3"><div>Subtotal</div><div id="cartTotal">$0</div></div>
    <div class="flex gap-3">
      <button class="flex-1 py-3 rounded-lg glass">Continue Shopping</button>
      <button id="checkout" class="flex-1 py-3 rounded-lg" style="background:linear-gradient(90deg,var(--accent1),var(--accent2));">Checkout</button>
    </div>
  </div>
</aside>

<!-- --------------------------
  QUICK VIEW / MODAL
--------------------------->
<div id="quickModal" class="fixed inset-0 z-50 hidden items-center justify-center p-6">
  <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
  <div class="relative max-w-3xl w-full glass p-6 rounded-2xl z-20">
    <div class="flex items-start gap-6">
      <img id="modalImg" src="product1.jpg" class="w-48 h-48 object-cover rounded-xl" />
      <div>
        <h3 id="modalTitle" class="text-2xl font-bold">Product</h3>
        <div id="modalPrice" class="text-pink-300 font-extrabold mt-2">$0</div>
        <p id="modalDesc" class="mt-3 text-slate-300">Product description goes here.</p>

        <div class="mt-6 flex gap-3">
          <button id="modalAdd" class="px-4 py-3 rounded-lg" style="background:linear-gradient(90deg,var(--accent1),var(--accent2));">Add to cart</button>
          <button id="modalClose" class="glass px-4 py-3 rounded-lg">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- footer -->
<footer class="py-12 mt-20">
  <div class="max-w-7xl mx-auto px-6 lg:px-8 text-slate-400 text-sm">
    <div class="flex flex-col lg:flex-row gap-4 justify-between">
      <div>© 2025 ShopX — Designed by Erudita Zilbeari</div>
      <div class="flex gap-4">Terms • Privacy • Contact</div>
    </div>
  </div>
</footer>

<!-- a hidden image used as fly-to-cart animation -->
<img id="flyImg" class="fly-img hidden" src="" alt="fly">

<!-- --------------------------
  JS: interactions & animations
--------------------------->
<script>
  // init tilt
  VanillaTilt.init(document.querySelectorAll("[data-tilt]"), {
    glare: true, "max-glare": 0.35,
    scale: 1.02,
    max: 12,
    speed: 500
  });

  // particles canvas (lightweight)
  (function initParticles(){
    const c = document.getElementById('particles'), ctx = c.getContext('2d');
    function resize(){ c.width = innerWidth; c.height = innerHeight; }
    window.addEventListener('resize', resize); resize();
    const particles = Array.from({length: Math.round((innerWidth*innerHeight)/120000)}, () => ({
      x: Math.random()*c.width, y: Math.random()*c.height, r: Math.random()*1.6+0.3, a: Math.random()*0.8+0.2, vx: (Math.random()-0.5)/6, vy: (Math.random()-0.5)/6
    }));
    function tick(){
      ctx.clearRect(0,0,c.width,c.height);
      particles.forEach(p=>{
        p.x += p.vx; p.y += p.vy;
        if(p.x < -10) p.x = c.width+10;
        if(p.x > c.width+10) p.x = -10;
        if(p.y < -10) p.y = c.height+10;
        if(p.y > c.height+10) p.y = -10;
        ctx.beginPath();
        ctx.fillStyle = 'rgba(255,255,255,'+p.a*0.05+')';
        ctx.arc(p.x, p.y, p.r, 0, Math.PI*2);
        ctx.fill();
      });
      requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  })();

  // GSAP scroll animations
  gsap.registerPlugin(ScrollTrigger, Flip);
  gsap.from("#home h1", { y:40, opacity:0, duration:1.1, ease:"power3.out" });
  gsap.from("#home p", { y:20, opacity:0, duration:1, delay:.2 });
  gsap.utils.toArray(".product-card").forEach((el,i)=>{
    gsap.from(el, { y:30, opacity:0, delay: 0.05*i, duration:0.8, scrollTrigger:{ trigger: el, start:"top 85%" }});
  });

  // countdown timers (3 offers)
  const ends = [ Date.now() + 5*24*60*60*1000, Date.now() + 3*24*60*60*1000, Date.now() + 7*24*60*60*1000 ];
  function tickCountdown(){
    const ids = ['cd1','cd2','cd3'];
    ids.forEach((id, i)=> {
      const el = document.getElementById(id);
      if(!el) return;
      let d = Math.max(0, ends[i] - Date.now());
      if(d===0){ el.innerText = "Expired"; return; }
      const days = Math.floor(d/(1000*60*60*24));
      const hours = Math.floor((d/(1000*60*60))%24);
      const minutes = Math.floor((d/(1000*60))%60);
      const seconds = Math.floor((d/1000)%60);
      el.innerText = `${days}d ${hours}h ${minutes}m ${seconds}s`;
    });
  }
  setInterval(tickCountdown,1000); tickCountdown();

  // UI state
  const cartBtn = document.getElementById('cartBtn'), cartSidebar = document.getElementById('cartSidebar');
  const cartClose = document.getElementById('cartClose'), cartCount = document.getElementById('cartCount');
  const cartList = document.getElementById('cartList'), cartTotal = document.getElementById('cartTotal');
  let cart = [];

  function updateCartUI(){
    cartList.innerHTML = '';
    let total = 0;
    cart.forEach((it, idx)=>{
      total += it.price;
      const div = document.createElement('div');
      div.className = 'flex items-center gap-4';
      div.innerHTML = `
        <img src="${it.img}" class="w-16 h-16 rounded-lg object-cover" />
        <div class="flex-1">
          <div class="font-semibold">${it.title}</div>
          <div class="text-sm text-slate-300">$${it.price}</div>
        </div>
        <div>
          <button data-idx="${idx}" class="remove text-sm glass px-3 py-2 rounded-lg">Remove</button>
        </div>
      `;
      cartList.appendChild(div);
    });
    cartTotal.innerText = `$${total.toFixed(2)}`;
    cartCount.innerText = cart.length;
    // attach remove handlers
    cartList.querySelectorAll('.remove').forEach(btn => btn.addEventListener('click', e=>{
      const i = +btn.dataset.idx; cart.splice(i,1); updateCartUI();
    }));
  }

  cartBtn.addEventListener('click', ()=> {
    gsap.to(cartSidebar, { x:0, duration:.45, ease:'expo.out' });
  });
  cartClose.addEventListener('click', ()=> {
    gsap.to(cartSidebar, { x:'100%', duration:.45, ease:'expo.in' });
  });

  // fly-to-cart animation helper
  const flyImg = document.getElementById('flyImg');
  function flyToCart(imgSrc, startRect){
    flyImg.src = imgSrc;
    flyImg.style.left = startRect.left + 'px';
    flyImg.style.top = startRect.top + 'px';
    flyImg.style.width = startRect.width + 'px';
    flyImg.style.height = startRect.height + 'px';
    flyImg.classList.remove('hidden');
    const cartRect = cartBtn.getBoundingClientRect();
    gsap.to(flyImg, { duration: 0.9, x: cartRect.left - startRect.left, y: cartRect.top - startRect.top, width:60, height:60, ease:'power3.inOut', onComplete(){
      flyImg.classList.add('hidden');
      gsap.fromTo(cartBtn, { scale:1 }, { scale:1.08, duration:.12, yoyo:true, repeat:1, ease:'power1.inOut' });
    }});
  }

  // add-cart button handlers
  document.querySelectorAll('.add-cart').forEach(btn=>{
    btn.addEventListener('click', (e)=>{
      const card = e.target.closest('.product-card');
      const title = card.dataset.title || card.querySelector('h4')?.innerText || 'Product';
      const price = Number(card.dataset.price || card.dataset.value || card.querySelector('.text-pink-300')?.innerText?.replace('$','') || 0);
      const img = card.dataset.img || card.querySelector('img')?.src || '';
      // push to cart array
      cart.push({ title, price, img });
      updateCartUI();
      // fly animation from product image
      const imgEl = card.querySelector('img');
      const r = imgEl.getBoundingClientRect();
      flyToCart(img, r);
      // open cart briefly
      gsap.to(cartSidebar, { x:0, duration:.45, ease:'expo.out' });
    });
  });

  // hero add
  document.getElementById('heroAdd').addEventListener('click', ()=>{
    const imgEl = document.getElementById('heroProdImg');
    const r = imgEl.getBoundingClientRect();
    cart.push({ title: 'Aurora Speaker', price: 219, img: imgEl.src });
    updateCartUI();
    flyToCart(imgEl.src, r);
    gsap.to(cartSidebar, { x:0, duration:.45, ease:'expo.out' });
  });

  // quick view modal
  const quickModal = document.getElementById('quickModal');
  function openModal(data){
    document.getElementById('modalImg').src = data.img;
    document.getElementById('modalTitle').innerText = data.title;
    document.getElementById('modalPrice').innerText = `$${data.price}`;
    document.getElementById('modalDesc').innerText = data.desc || 'Beautifully crafted product.';
    quickModal.classList.remove('hidden'); quickModal.style.display='flex';
    gsap.fromTo(quickModal.querySelector('.glass'), { scale:.96, y:20, opacity:0 }, { scale:1, y:0, opacity:1, duration:.5, ease:'expo.out' });
  }
  function closeModal(){ quickModal.classList.add('hidden'); quickModal.style.display='none'; }

  document.querySelectorAll('.quick-view, .quick-heart, .quick-heart, #heroQuick').forEach(btn=>{
    btn.addEventListener('click', (e)=>{
      const card = e.target.closest('.product-card');
      if(!card) return;
      const data = { title: card.dataset.title || card.querySelector('h4')?.innerText,
                     price: card.dataset.price || card.dataset.value || Number(card.dataset.price) || Number(card.querySelector('.text-pink-300')?.innerText?.replace('$','')||0),
                     img: card.dataset.img || card.querySelector('img')?.src,
                     desc: 'Premium product with attention to detail and craft.'
                   };
      openModal(data);
    });
  });

  document.getElementById('modalClose').addEventListener('click', closeModal);
  quickModal.addEventListener('click', (e)=> { if(e.target === quickModal) closeModal(); });

  // modal add to cart
  document.getElementById('modalAdd').addEventListener('click', ()=>{
    const title = document.getElementById('modalTitle').innerText;
    const price = Number(document.getElementById('modalPrice').innerText.replace('$','')) || 0;
    const img = document.getElementById('modalImg').src;
    cart.push({ title, price, img }); updateCartUI();
    const rect = document.getElementById('modalImg').getBoundingClientRect();
    flyToCart(img, rect);
    closeModal();
    gsap.to(cartSidebar, { x:0, duration:.45, ease:'expo.out' });
  });

  // mobile nav toggle
  document.getElementById('mobileToggle').addEventListener('click', ()=>{
    const el = document.getElementById('mobileNav');
    el.classList.toggle('hidden');
    gsap.fromTo(el, { y:-10, opacity:0 }, { y:0, opacity:1, duration:.25 });
  });

  // preview tour button (small animation)
  document.getElementById('previewBtn').addEventListener('click', ()=>{
    gsap.to(window, { scrollTo: "#products", duration: 1.1, ease:"power2.inOut" });
  });

  // quick checkout open (fake)
  document.getElementById('checkout').addEventListener('click', ()=>{
    alert('Checkout flow not implemented in static demo — integrate with your payment backend (Stripe/PayPal) next.');
  });

  // ensure cart sidebar initially hidden offscreen
  gsap.set(cartSidebar, { x: '100%' });

  // set initial cart UI (empty)
  updateCartUI();

  // small accessibility: keyboard ESC to close modals/menus
  window.addEventListener('keydown', (e)=>{
    if(e.key === 'Escape'){ closeModal(); gsap.to(cartSidebar, { x:'100%', duration:.45 }) }
  });

  // small responsive fix: re-init tilt on resize
  window.addEventListener('resize', ()=> {
    VanillaTilt.init(document.querySelectorAll("[data-tilt]"));
  });

</script>
</body>
</html>
