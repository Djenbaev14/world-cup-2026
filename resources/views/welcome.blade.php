<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KITFORM — World Cup 2026 Jerseys</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600;700;900&family=Barlow+Condensed:wght@400;600;700;900&display=swap" rel="stylesheet">
<style>
  :root {
    --green: #00C853;
    --green-dark: #00952D;
    --gold: #FFD600;
    --dark: #0A0A0F;
    --dark2: #12121A;
    --dark3: #1C1C28;
    --card-bg: #181825;
    --text: #F0F0F0;
    --text-muted: #8888A0;
    --border: rgba(255,255,255,0.07);
    --radius: 16px;
  }

  * { margin:0; padding:0; box-sizing:border-box; }

  body {
    background: var(--dark);
    color: var(--text);
    font-family: 'Barlow', sans-serif;
    overflow-x: hidden;
  }

  /* ── SCROLLBAR ── */
  ::-webkit-scrollbar { width: 6px; }
  ::-webkit-scrollbar-track { background: var(--dark2); }
  ::-webkit-scrollbar-thumb { background: var(--green); border-radius: 3px; }

  /* ── NAV ── */
  nav {
    position: fixed; top:0; left:0; right:0; z-index:999;
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 5%;
    height: 68px;
    background: rgba(10,10,15,0.85);
    backdrop-filter: blur(16px);
    border-bottom: 1px solid var(--border);
  }
  .nav-logo {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 28px;
    letter-spacing: 4px;
    color: var(--text);
  }
  .nav-logo span { color: var(--green); }
  .nav-links { display:flex; gap:32px; list-style:none; }
  .nav-links a {
    text-decoration: none;
    color: var(--text-muted);
    font-weight: 500;
    font-size: 14px;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: color 0.2s;
  }
  .nav-links a:hover { color: var(--green); }
  .nav-actions { display:flex; gap:16px; align-items:center; }
  .cart-btn {
    position: relative;
    background: none; border: none; cursor: pointer;
    color: var(--text); font-size: 22px;
  }
  .cart-count {
    position: absolute; top:-6px; right:-8px;
    background: var(--green); color:#000;
    font-size:10px; font-weight:700;
    width:18px; height:18px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
  }
  .btn-primary {
    background: var(--green);
    color: #000;
    border: none;
    padding: 10px 24px;
    border-radius: 8px;
    font-family: 'Barlow', sans-serif;
    font-weight: 700;
    font-size: 13px;
    letter-spacing: 1px;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.2s;
  }
  .btn-primary:hover { background: var(--gold); transform: translateY(-1px); }

  /* ── HERO ── */
  .hero {
    min-height: 100vh;
    padding-top: 68px;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
  }
  .hero-bg {
    position: absolute; inset:0;
    background:
      radial-gradient(ellipse 60% 70% at 70% 50%, rgba(0,200,83,0.12) 0%, transparent 70%),
      radial-gradient(ellipse 40% 40% at 20% 80%, rgba(255,214,0,0.06) 0%, transparent 60%),
      var(--dark);
  }
  .hero-grid {
    position: absolute; inset:0;
    background-image:
      linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
    background-size: 60px 60px;
  }
  .hero-content {
    position: relative; z-index:2;
    padding: 0 5%;
    max-width: 680px;
  }
  .hero-badge {
    display: inline-flex; align-items: center; gap:8px;
    background: rgba(0,200,83,0.12);
    border: 1px solid rgba(0,200,83,0.3);
    border-radius: 100px;
    padding: 6px 16px;
    font-size: 12px; font-weight: 600;
    letter-spacing: 2px; text-transform: uppercase;
    color: var(--green);
    margin-bottom: 28px;
  }
  .hero-badge::before {
    content:''; width:8px; height:8px;
    background: var(--green); border-radius:50%;
    animation: pulse 2s infinite;
  }
  @keyframes pulse {
    0%,100% { opacity:1; transform:scale(1); }
    50% { opacity:0.5; transform:scale(1.4); }
  }
  .hero h1 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(56px, 10vw, 110px);
    line-height: 0.9;
    letter-spacing: 2px;
    margin-bottom: 24px;
  }
  .hero h1 em { color: var(--green); font-style:normal; }
  .hero h1 .gold { color: var(--gold); }
  .hero p {
    font-size: 18px; font-weight: 300; line-height: 1.6;
    color: var(--text-muted);
    margin-bottom: 40px;
    max-width: 480px;
  }
  .hero-ctas { display:flex; gap:16px; flex-wrap:wrap; }
  .btn-outline {
    background: none;
    color: var(--text);
    border: 1.5px solid rgba(255,255,255,0.2);
    padding: 10px 24px;
    border-radius: 8px;
    font-family: 'Barlow', sans-serif;
    font-weight: 600;
    font-size: 13px;
    letter-spacing: 1px;
    text-transform: uppercase;
    cursor: pointer;
    transition: all 0.2s;
  }
  .btn-outline:hover { border-color: var(--text); background: rgba(255,255,255,0.05); }
  .hero-stats {
    position: relative; z-index:2;
    display:flex; gap:48px;
    padding: 0 5%;
    margin-top: 60px;
  }
  .stat-item { text-align:center; }
  .stat-num {
    font-family: 'Bebas Neue', sans-serif;
    font-size: 48px; line-height:1;
    color: var(--green);
  }
  .stat-label {
    font-size: 12px; font-weight:600;
    text-transform: uppercase; letter-spacing: 1.5px;
    color: var(--text-muted);
    margin-top:4px;
  }
  .hero-visual {
    position: absolute; right:-2%; top:50%;
    transform: translateY(-50%);
    width: min(55vw, 700px);
    opacity: 0.9;
    z-index:1;
  }
  .hero-jersey-big {
    width: 100%;
    animation: float 4s ease-in-out infinite;
  }
  @keyframes float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
  }

  /* ── SECTION HEADERS ── */
  section { padding: 100px 5%; }
  .section-label {
    font-size: 11px; font-weight:700;
    text-transform: uppercase; letter-spacing: 3px;
    color: var(--green);
    margin-bottom: 12px;
  }
  .section-title {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(36px, 5vw, 64px);
    line-height: 1;
    letter-spacing: 1px;
    margin-bottom: 48px;
  }

  /* ── TICKER ── */
  .ticker-wrap {
    background: var(--green);
    padding: 14px 0;
    overflow: hidden;
  }
  .ticker {
    display: flex; gap:0;
    animation: ticker 25s linear infinite;
    width: max-content;
  }
  .ticker-item {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700; font-size: 14px;
    text-transform: uppercase; letter-spacing: 2px;
    color: #000;
    white-space: nowrap;
    padding: 0 32px;
  }
  .ticker-dot { color: rgba(0,0,0,0.4); }
  @keyframes ticker {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
  }

  /* ── FILTERS ── */
  .filters {
    display:flex; gap:10px; flex-wrap:wrap;
    margin-bottom: 48px;
  }
  .filter-btn {
    background: var(--dark3);
    border: 1px solid var(--border);
    color: var(--text-muted);
    padding: 8px 20px; border-radius: 100px;
    font-family:'Barlow',sans-serif; font-size:13px; font-weight:600;
    text-transform:uppercase; letter-spacing:1px;
    cursor:pointer; transition:all 0.2s;
  }
  .filter-btn:hover, .filter-btn.active {
    background: var(--green); color:#000;
    border-color: var(--green);
  }

  /* ── PRODUCT GRID ── */
  .products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 24px;
  }
  .product-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    cursor: pointer;
    transition: transform 0.3s, border-color 0.3s, box-shadow 0.3s;
    position: relative;
  }
  .product-card:hover {
    transform: translateY(-8px);
    border-color: rgba(0,200,83,0.3);
    box-shadow: 0 20px 60px rgba(0,200,83,0.1);
  }
  .card-img-wrap {
    position:relative;
    background: linear-gradient(135deg, #1a1a28 0%, #0f0f1a 100%);
    padding: 40px;
    display:flex; align-items:center; justify-content:center;
    height: 260px;
    overflow:hidden;
  }
  .card-img-wrap::before {
    content:'';
    position:absolute; inset:0;
    background: radial-gradient(circle at 50% 80%, rgba(0,200,83,0.08), transparent 70%);
  }
  .card-jersey {
    width: 160px; height: 180px;
    transition: transform 0.4s;
    position: relative; z-index:1;
  }
  .product-card:hover .card-jersey { transform: scale(1.08) rotate(-2deg); }
  .card-badge {
    position:absolute; top:14px; left:14px;
    background: var(--gold); color:#000;
    font-size:10px; font-weight:800;
    text-transform:uppercase; letter-spacing:1px;
    padding: 4px 10px; border-radius:6px;
  }
  .card-badge.new { background: var(--green); }
  .card-badge.sale { background: #FF4455; color:#fff; }
  .card-flag {
    position:absolute; top:14px; right:14px;
    font-size:28px;
  }
  .card-wishlist {
    position:absolute; bottom:14px; right:14px;
    background: rgba(0,0,0,0.5);
    border: 1px solid var(--border);
    border-radius:8px; width:36px; height:36px;
    display:flex; align-items:center; justify-content:center;
    font-size:16px; cursor:pointer; transition:all 0.2s;
    opacity:0;
  }
  .product-card:hover .card-wishlist { opacity:1; }
  .card-wishlist:hover { background: rgba(255,68,85,0.3); border-color:#FF4455; }
  .card-body { padding: 20px; }
  .card-country {
    font-size:11px; font-weight:700;
    text-transform:uppercase; letter-spacing:2px;
    color: var(--green);
    margin-bottom:6px;
  }
  .card-name {
    font-family: 'Barlow Condensed', sans-serif;
    font-size:22px; font-weight:700;
    letter-spacing:0.5px;
    margin-bottom:8px;
    line-height:1.1;
  }
  .card-type {
    font-size:13px; color:var(--text-muted);
    margin-bottom:16px;
  }
  .card-footer {
    display:flex; align-items:center; justify-content:space-between;
  }
  .card-price { font-family:'Barlow Condensed',sans-serif; }
  .price-current { font-size:24px; font-weight:700; color:var(--text); }
  .price-old {
    font-size:14px; color:var(--text-muted);
    text-decoration:line-through; margin-left:8px;
  }
  .add-btn {
    background: var(--green); color:#000;
    border:none; border-radius:8px;
    width:40px; height:40px;
    font-size:20px; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    font-weight:700; transition:all 0.2s;
    flex-shrink:0;
  }
  .add-btn:hover { background: var(--gold); transform:scale(1.1); }
  .card-sizes {
    display:flex; gap:6px; margin-bottom:14px;
  }
  .size-dot {
    width:28px; height:28px; border-radius:6px;
    background: var(--dark3); border:1px solid var(--border);
    display:flex; align-items:center; justify-content:center;
    font-size:10px; font-weight:700; color:var(--text-muted);
    cursor:pointer; transition:all 0.15s;
  }
  .size-dot:hover, .size-dot.active {
    background: var(--green); color:#000;
    border-color:var(--green);
  }

  /* ── FEATURED BANNER ── */
  .featured-banner {
    background: var(--dark3);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 60px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: center;
    overflow:hidden; position:relative;
    margin: 60px 0;
  }
  .featured-banner::before {
    content:'';
    position:absolute; right:-100px; top:-100px;
    width:400px; height:400px; border-radius:50%;
    background: radial-gradient(circle, rgba(255,214,0,0.08), transparent 70%);
  }
  .featured-tag {
    display:inline-block;
    background: rgba(255,214,0,0.12);
    border:1px solid rgba(255,214,0,0.3);
    color: var(--gold);
    font-size:11px; font-weight:700;
    text-transform:uppercase; letter-spacing:2px;
    padding: 6px 14px; border-radius:6px;
    margin-bottom:20px;
  }
  .featured-title {
    font-family:'Bebas Neue',sans-serif;
    font-size: clamp(40px, 6vw, 80px);
    line-height:0.9; letter-spacing:1px;
    margin-bottom:20px;
  }
  .featured-title span { color: var(--gold); }
  .featured-desc {
    font-size:16px; line-height:1.7;
    color:var(--text-muted); margin-bottom:32px;
  }
  .featured-img-wrap {
    display:flex; justify-content:center; align-items:center;
    position:relative;
  }
  .featured-jerseys {
    display:flex; gap:-20px; justify-content:center;
  }
  .featured-jersey {
    width:160px; transition:transform 0.3s;
    filter: drop-shadow(0 20px 40px rgba(255,214,0,0.2));
  }
  .featured-jersey:nth-child(2) { transform:translateY(-20px) scale(1.1); z-index:1; }
  .featured-jerseys:hover .featured-jersey { transform:translateY(-10px); }

  /* ── GROUPS ── */
  .groups-grid {
    display:grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap:16px;
  }
  .group-card {
    background: var(--dark3);
    border:1px solid var(--border);
    border-radius:12px;
    padding:20px;
    cursor:pointer;
    transition:all 0.2s;
    display:flex; align-items:center; gap:14px;
  }
  .group-card:hover {
    border-color: rgba(0,200,83,0.4);
    background: rgba(0,200,83,0.05);
    transform:translateY(-2px);
  }
  .group-letter {
    font-family:'Bebas Neue',sans-serif;
    font-size:32px; color:var(--green);
    width:40px; text-align:center; flex-shrink:0;
  }
  .group-teams { flex:1; }
  .group-name {
    font-size:12px; font-weight:700;
    text-transform:uppercase; letter-spacing:1px;
    color:var(--text-muted); margin-bottom:6px;
  }
  .group-team-list {
    display:flex; flex-direction:column; gap:3px;
  }
  .team-item {
    font-size:13px; font-weight:500;
    display:flex; align-items:center; gap:6px;
  }

  /* ── MODAL ── */
  .modal-overlay {
    position:fixed; inset:0; z-index:9999;
    background: rgba(0,0,0,0.85);
    backdrop-filter:blur(8px);
    display:none; align-items:center; justify-content:center;
    padding:20px;
  }
  .modal-overlay.open { display:flex; }
  .modal {
    background: var(--dark2);
    border:1px solid var(--border);
    border-radius:24px;
    width:100%; max-width:860px;
    max-height:90vh; overflow-y:auto;
    display:grid; grid-template-columns:1fr 1fr;
    gap:0; position:relative;
  }
  .modal-img-side {
    background: linear-gradient(135deg, #1a1a28, #0f0f1a);
    border-radius:24px 0 0 24px;
    display:flex; align-items:center; justify-content:center;
    padding:40px; position:relative;
  }
  .modal-jersey { width:220px; filter:drop-shadow(0 20px 60px rgba(0,200,83,0.2)); }
  .modal-body { padding:40px; }
  .modal-close {
    position:absolute; top:16px; right:16px; z-index:1;
    background:var(--dark3); border:1px solid var(--border);
    color:var(--text); width:36px; height:36px;
    border-radius:8px; font-size:18px; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    transition:all 0.2s;
  }
  .modal-close:hover { background:#FF4455; border-color:#FF4455; }
  .modal-country {
    font-size:11px; font-weight:700;
    text-transform:uppercase; letter-spacing:2px; color:var(--green);
    margin-bottom:8px;
  }
  .modal-name {
    font-family:'Bebas Neue',sans-serif;
    font-size:48px; letter-spacing:1px; line-height:1;
    margin-bottom:8px;
  }
  .modal-type { font-size:15px; color:var(--text-muted); margin-bottom:24px; }
  .modal-price {
    font-family:'Barlow Condensed',sans-serif;
    font-size:36px; font-weight:700;
    margin-bottom:28px;
  }
  .modal-label {
    font-size:11px; font-weight:700;
    text-transform:uppercase; letter-spacing:1.5px;
    color:var(--text-muted); margin-bottom:10px;
  }
  .modal-sizes { display:flex; gap:8px; margin-bottom:24px; flex-wrap:wrap; }
  .modal-size-btn {
    min-width:48px; height:40px; border-radius:8px; padding:0 12px;
    background:var(--dark3); border:1.5px solid var(--border);
    color:var(--text); font-family:'Barlow',sans-serif;
    font-weight:600; font-size:13px; cursor:pointer; transition:all 0.15s;
  }
  .modal-size-btn:hover, .modal-size-btn.active {
    background:var(--green); color:#000; border-color:var(--green);
  }
  .modal-qty {
    display:flex; align-items:center; gap:12px; margin-bottom:28px;
  }
  .qty-btn {
    width:40px; height:40px; border-radius:8px;
    background:var(--dark3); border:1px solid var(--border);
    color:var(--text); font-size:20px; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    transition:all 0.2s;
  }
  .qty-btn:hover { background:var(--green); color:#000; border-color:var(--green); }
  .qty-num { font-size:20px; font-weight:700; min-width:30px; text-align:center; }
  .modal-add-btn {
    width:100%; padding:16px;
    background:var(--green); color:#000;
    border:none; border-radius:12px;
    font-family:'Barlow',sans-serif; font-weight:800;
    font-size:15px; letter-spacing:1px; text-transform:uppercase;
    cursor:pointer; transition:all 0.2s;
  }
  .modal-add-btn:hover { background:var(--gold); transform:translateY(-1px); }

  /* ── CART DRAWER ── */
  .cart-overlay {
    position:fixed; inset:0; z-index:8888;
    background:rgba(0,0,0,0.6);
    display:none;
  }
  .cart-overlay.open { display:block; }
  .cart-drawer {
    position:fixed; top:0; right:0; bottom:0; z-index:8889;
    width:min(420px, 100vw);
    background:var(--dark2);
    border-left:1px solid var(--border);
    transform:translateX(100%);
    transition:transform 0.35s cubic-bezier(0.4,0,0.2,1);
    display:flex; flex-direction:column;
  }
  .cart-drawer.open { transform:translateX(0); }
  .cart-header {
    padding:24px; border-bottom:1px solid var(--border);
    display:flex; align-items:center; justify-content:space-between;
  }
  .cart-title {
    font-family:'Bebas Neue',sans-serif; font-size:28px; letter-spacing:2px;
  }
  .cart-body { flex:1; overflow-y:auto; padding:16px; }
  .cart-item {
    display:grid; grid-template-columns:64px 1fr auto;
    gap:12px; align-items:center;
    padding:16px 0; border-bottom:1px solid var(--border);
  }
  .cart-item-img {
    width:64px; height:72px; border-radius:8px;
    background:var(--dark3); display:flex; align-items:center; justify-content:center;
    font-size:32px;
  }
  .cart-item-name { font-weight:600; font-size:15px; margin-bottom:4px; }
  .cart-item-detail { font-size:13px; color:var(--text-muted); }
  .cart-item-price { font-family:'Barlow Condensed',sans-serif; font-size:20px; font-weight:700; }
  .cart-remove {
    background:none; border:none; color:var(--text-muted);
    font-size:14px; cursor:pointer; display:block; margin-top:4px;
    text-align:right; transition:color 0.2s;
  }
  .cart-remove:hover { color:#FF4455; }
  .cart-empty { text-align:center; padding:60px 20px; color:var(--text-muted); }
  .cart-empty-icon { font-size:48px; margin-bottom:16px; }
  .cart-footer { padding:24px; border-top:1px solid var(--border); }
  .cart-total {
    display:flex; justify-content:space-between; align-items:center;
    margin-bottom:20px;
  }
  .cart-total-label { font-size:14px; color:var(--text-muted); text-transform:uppercase; letter-spacing:1px; }
  .cart-total-price { font-family:'Barlow Condensed',sans-serif; font-size:32px; font-weight:700; }
  .checkout-btn {
    width:100%; padding:16px;
    background:var(--green); color:#000;
    border:none; border-radius:12px;
    font-family:'Barlow',sans-serif; font-weight:800;
    font-size:15px; letter-spacing:1px; text-transform:uppercase;
    cursor:pointer; transition:all 0.2s;
    display:flex; align-items:center; justify-content:center; gap:8px;
  }
  .checkout-btn:hover { background:var(--gold); transform:translateY(-1px); }

  /* ── TOAST ── */
  .toast {
    position:fixed; bottom:32px; left:50%; transform:translateX(-50%) translateY(100px);
    z-index:99999;
    background:var(--dark3); border:1px solid rgba(0,200,83,0.4);
    border-radius:12px; padding:14px 24px;
    display:flex; align-items:center; gap:10px;
    font-weight:600; font-size:14px;
    transition:transform 0.35s cubic-bezier(0.4,0,0.2,1);
    white-space:nowrap;
  }
  .toast.show { transform:translateX(-50%) translateY(0); }
  .toast-icon { font-size:18px; }

  /* ── FOOTER ── */
  footer {
    background:var(--dark2);
    border-top:1px solid var(--border);
    padding:60px 5% 40px;
  }
  .footer-grid {
    display:grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap:40px; margin-bottom:48px;
  }
  .footer-brand p { font-size:14px; color:var(--text-muted); line-height:1.7; margin-top:12px; max-width:280px; }
  .footer-col h4 {
    font-size:11px; font-weight:700; text-transform:uppercase;
    letter-spacing:2px; color:var(--text-muted); margin-bottom:16px;
  }
  .footer-col ul { list-style:none; }
  .footer-col li { margin-bottom:10px; }
  .footer-col a {
    color:var(--text); text-decoration:none; font-size:14px;
    transition:color 0.2s;
  }
  .footer-col a:hover { color:var(--green); }
  .footer-bottom {
    border-top:1px solid var(--border); padding-top:24px;
    display:flex; align-items:center; justify-content:space-between;
    font-size:13px; color:var(--text-muted);
  }

  /* ── PACKAGE VARIANTS ── */
  .pkg-grid {
    display:grid; grid-template-columns:1fr 1fr;
    gap:10px; margin-bottom:24px;
  }
  .pkg-card {
    background: var(--dark3);
    border: 1.5px solid var(--border);
    border-radius:12px;
    padding:14px;
    cursor:pointer;
    transition:all 0.2s;
    position:relative;
    overflow:hidden;
  }
  .pkg-card:hover { border-color:rgba(0,200,83,0.4); }
  .pkg-card.active {
    border-color: var(--green);
    background: rgba(0,200,83,0.06);
  }
  .pkg-card.active::before {
    content:'✓';
    position:absolute; top:8px; right:10px;
    width:20px; height:20px;
    background:var(--green); color:#000;
    border-radius:50%; font-size:11px; font-weight:800;
    display:flex; align-items:center; justify-content:center;
    line-height:20px; text-align:center;
  }
  .pkg-popular {
    position:absolute; top:0; left:0; right:0;
    background: var(--gold); color:#000;
    font-size:9px; font-weight:800;
    text-transform:uppercase; letter-spacing:1.5px;
    text-align:center; padding:3px 0;
  }
  .pkg-icon { font-size:22px; margin-bottom:6px; display:block; }
  .pkg-name {
    font-family:'Barlow Condensed',sans-serif;
    font-size:15px; font-weight:700;
    line-height:1.1; margin-bottom:4px;
  }
  .pkg-includes {
    font-size:11px; color:var(--text-muted);
    line-height:1.5; margin-bottom:8px;
  }
  .pkg-price {
    font-family:'Barlow Condensed',sans-serif;
    font-size:20px; font-weight:700; color:var(--green);
  }
  .pkg-price-old {
    font-size:12px; color:var(--text-muted);
    text-decoration:line-through; margin-left:4px;
  }
  .pkg-card.popular { padding-top:24px; }

  /* custom number input */
  .custom-number-input {
    display:flex; align-items:center; gap:10px;
    background:var(--dark3); border:1px solid var(--border);
    border-radius:10px; padding:6px 12px;
    width:fit-content;
  }
  .custom-number-input span {
    font-size:18px; font-weight:700; min-width:24px; text-align:center;
  }
  .custom-number-input button {
    background:none; border:none; color:var(--green);
    font-size:22px; cursor:pointer; line-height:1;
    width:28px; height:28px; border-radius:6px;
    display:flex; align-items:center; justify-content:center;
    transition:background 0.15s;
  }
  .custom-number-input button:hover { background:rgba(0,200,83,0.15); }

  /* name/number input */
  .custom-text-input {
    width:100%; padding:10px 14px;
    background:var(--dark3); border:1.5px solid var(--border);
    border-radius:10px; color:var(--text);
    font-family:'Barlow',sans-serif; font-size:14px;
    outline:none; transition:border-color 0.2s;
    margin-bottom:12px;
  }
  .custom-text-input:focus { border-color:var(--green); }
  .custom-text-input::placeholder { color:var(--text-muted); }

  .price-summary {
    background:var(--dark3); border:1px solid var(--border);
    border-radius:10px; padding:14px 16px;
    margin-bottom:20px;
  }
  .price-row {
    display:flex; justify-content:space-between;
    font-size:13px; color:var(--text-muted);
    margin-bottom:6px;
  }
  .price-row.total {
    border-top:1px solid var(--border);
    margin-top:8px; padding-top:10px;
    color:var(--text); font-weight:700; font-size:16px;
  }
  .price-row.total .val { color:var(--green); font-size:20px; font-family:'Barlow Condensed',sans-serif; }

  /* ── RESPONSIVE ── */
  @media (max-width:768px) {
    .nav-links { display:none; }
    .hero-visual { display:none; }
    .hero h1 { font-size:56px; }
    .hero-stats { gap:24px; }
    .featured-banner { grid-template-columns:1fr; padding:30px; }
    .featured-img-wrap { display:none; }
    .footer-grid { grid-template-columns:1fr 1fr; }
    .modal { grid-template-columns:1fr; }
    .modal-img-side { display:none; }
    section { padding:60px 5%; }
  }
</style>
</head>
<body>

<!-- ═══ NAV ═══ -->
<nav>
  <div class="nav-logo">KIT<span>FORM</span></div>
  <ul class="nav-links">
    <li><a href="#jerseys">Formalar</a></li>
    <li><a href="#groups">Guruhlar</a></li>
    <li><a href="#featured">Aksiya</a></li>
    <li><a href="#contact">Aloqa</a></li>
  </ul>
  <div class="nav-actions">
    <button class="cart-btn" onclick="openCart()">
      🛒
      <span class="cart-count" id="cartCount">0</span>
    </button>
    <button class="btn-primary" onclick="scrollToJerseys()">Xarid qilish</button>
  </div>
</nav>

<!-- ═══ HERO ═══ -->
<section class="hero" style="padding-left:5%; padding-right:5%; padding-bottom:0;">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>

  <div style="width:100%;">
    <div class="hero-content">
      <div class="hero-badge">World Cup 2026 — Rasmiy formalar</div>
      <h1>
        KATTA<br>
        <em>FUTBOL</em><br>
        <span class="gold">TURNIRI</span>
      </h1>
      <p>32 ta terma jamoa. Bitta chempion. Haqiqiy futbol formalarini bizdan xarid qiling — tez yetkazib berish kafolati bilan.</p>
      <div class="hero-ctas">
        <button class="btn-primary" style="padding:14px 32px; font-size:14px;" onclick="scrollToJerseys()">Formalarni ko'rish →</button>
        <button class="btn-outline" style="padding:14px 32px; font-size:14px;">Guruhlar jadvali</button>
      </div>
    </div>

    <div class="hero-stats" style="margin-top:80px;">
      <div class="stat-item">
        <div class="stat-num">32</div>
        <div class="stat-label">Terma jamoa</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">3</div>
        <div class="stat-label">Mamlakat</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">48</div>
        <div class="stat-label">O'yin soni</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">2</div>
        <div class="stat-label">Kun ichida yetkazish</div>
      </div>
    </div>

    <!-- Big hero jersey SVG -->
    <div class="hero-visual">
      <svg class="hero-jersey-big" viewBox="0 0 400 440" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="jerseyGrad" x1="0" y1="0" x2="400" y2="440" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#00C853"/>
            <stop offset="100%" stop-color="#007A30"/>
          </linearGradient>
          <linearGradient id="sleevGrad" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#00A844"/>
            <stop offset="100%" stop-color="#006528"/>
          </linearGradient>
          <filter id="glow">
            <feGaussianBlur stdDeviation="8" result="blur"/>
            <feComposite in="SourceGraphic" in2="blur" operator="over"/>
          </filter>
        </defs>
        <!-- Glow -->
        <ellipse cx="200" cy="300" rx="180" ry="120" fill="rgba(0,200,83,0.15)" filter="url(#glow)"/>
        <!-- Jersey body -->
        <path d="M100 80 L60 140 L30 300 L60 320 L80 300 L90 380 L310 380 L320 300 L340 320 L370 300 L340 140 L300 80 Z" fill="url(#jerseyGrad)"/>
        <!-- Left sleeve -->
        <path d="M100 80 L60 140 L30 220 L70 230 L90 160 L140 100 Z" fill="url(#sleevGrad)"/>
        <!-- Right sleeve -->
        <path d="M300 80 L340 140 L370 220 L330 230 L310 160 L260 100 Z" fill="url(#sleevGrad)"/>
        <!-- Collar -->
        <path d="M155 80 Q200 110 245 80 Q235 60 200 55 Q165 60 155 80Z" fill="#007A30"/>
        <!-- Chest stripe -->
        <path d="M140 100 L260 100 L270 180 L130 180 Z" fill="rgba(255,255,255,0.06)"/>
        <!-- Number -->
        <text x="200" y="280" font-family="'Bebas Neue',sans-serif" font-size="96" fill="rgba(255,255,255,0.15)" text-anchor="middle">10</text>
        <!-- Stars -->
        <text x="200" y="155" font-size="14" text-anchor="middle" fill="rgba(255,214,0,0.9)">★ ★ ★ ★</text>
        <!-- Logo placeholder -->
        <circle cx="170" cy="170" r="18" fill="rgba(255,255,255,0.1)" stroke="rgba(255,255,255,0.2)" stroke-width="1"/>
        <!-- Badge -->
        <circle cx="230" cy="170" r="18" fill="rgba(255,214,0,0.15)" stroke="rgba(255,214,0,0.3)" stroke-width="1"/>
        <text x="230" y="175" font-size="14" text-anchor="middle" fill="rgba(255,214,0,0.8)">⚽</text>
      </svg>
    </div>
  </div>
</section>

<!-- ═══ TICKER ═══ -->
<div class="ticker-wrap">
  <div class="ticker" id="ticker"></div>
</div>

<!-- ═══ JERSEYS SECTION ═══ -->
<section id="jerseys">
  <p class="section-label">⚽ Kolleksiya 2026</p>
  <h2 class="section-title">RASMIY FORMALAR</h2>

  <div class="filters" id="filters">
    <button class="filter-btn active" data-filter="all">Barchasi</button>
    <button class="filter-btn" data-filter="home">Uy formasi</button>
    <button class="filter-btn" data-filter="away">Mehmon formasi</button>
    <button class="filter-btn" data-filter="sale">Aksiya</button>
    <button class="filter-btn" data-filter="new">Yangi</button>
  </div>

  <div class="products-grid" id="productsGrid"></div>
</section>

<!-- ═══ FEATURED BANNER ═══ -->
<section id="featured" style="padding-top:0;">
  <div class="featured-banner">
    <div>
      <div class="featured-tag">🏆 Eng ko'p sotilgan</div>
      <h2 class="featured-title">
        BRAZILIYA<br>
        <span>KLASSIK</span><br>
        SARIQ FORMA
      </h2>
      <p class="featured-desc">Pele, Ronaldo, Neymar — bu forma afsonalar kiyimi. Braziliya terma jamoasining an'anaviy sariq-yashil formasini hoziroq xarid qiling.</p>
      <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <button class="btn-primary" style="padding:14px 28px;" onclick="addFeatured()">Savatchaga qo'shish</button>
        <button class="btn-outline" style="padding:14px 28px;">Batafsil →</button>
      </div>
    </div>
    <div class="featured-img-wrap">
      <div class="featured-jerseys">
        <svg class="featured-jersey" viewBox="0 0 200 220" fill="none">
          <defs>
            <linearGradient id="braz" x1="0" y1="0" x2="200" y2="220">
              <stop offset="0%" stop-color="#FFD600"/>
              <stop offset="100%" stop-color="#E6B800"/>
            </linearGradient>
          </defs>
          <path d="M50 40 L30 70 L15 150 L30 160 L40 150 L45 190 L155 190 L160 150 L170 160 L185 150 L170 70 L150 40 Z" fill="url(#braz)"/>
          <path d="M50 40 L30 70 L15 110 L35 115 L45 80 L70 50 Z" fill="#E6B800"/>
          <path d="M150 40 L170 70 L185 110 L165 115 L155 80 L130 50 Z" fill="#E6B800"/>
          <path d="M78 40 Q100 55 122 40 Q115 30 100 28 Q85 30 78 40Z" fill="#009C3B"/>
          <text x="100" y="140" font-family="serif" font-size="48" fill="rgba(0,100,0,0.2)" text-anchor="middle">10</text>
          <text x="100" y="78" font-size="8" text-anchor="middle" fill="rgba(0,100,0,0.6)">★ ★ ★ ★ ★</text>
        </svg>
        <svg class="featured-jersey" viewBox="0 0 200 220" fill="none" style="transform:translateY(-30px) scale(1.15); filter:drop-shadow(0 20px 40px rgba(255,214,0,0.4));">
          <defs>
            <linearGradient id="braz2" x1="0" y1="0" x2="200" y2="220">
              <stop offset="0%" stop-color="#FFD600"/>
              <stop offset="100%" stop-color="#FFC200"/>
            </linearGradient>
          </defs>
          <path d="M50 40 L30 70 L15 150 L30 160 L40 150 L45 190 L155 190 L160 150 L170 160 L185 150 L170 70 L150 40 Z" fill="url(#braz2)"/>
          <path d="M50 40 L30 70 L15 110 L35 115 L45 80 L70 50 Z" fill="#E6B800"/>
          <path d="M150 40 L170 70 L185 110 L165 115 L155 80 L130 50 Z" fill="#E6B800"/>
          <path d="M78 40 Q100 55 122 40 Q115 30 100 28 Q85 30 78 40Z" fill="#009C3B"/>
          <rect x="65" y="90" width="70" height="55" rx="4" fill="#009C3B" opacity="0.2"/>
          <text x="100" y="140" font-family="serif" font-size="48" fill="rgba(0,100,0,0.25)" text-anchor="middle">10</text>
          <text x="100" y="78" font-size="8" text-anchor="middle" fill="rgba(0,100,0,0.7)">★ ★ ★ ★ ★</text>
          <text x="100" y="115" font-size="7" font-weight="bold" text-anchor="middle" fill="rgba(0,100,0,0.5)">NEYMAR JR</text>
        </svg>
        <svg class="featured-jersey" viewBox="0 0 200 220" fill="none">
          <defs>
            <linearGradient id="brazaway" x1="0" y1="0" x2="200" y2="220">
              <stop offset="0%" stop-color="#009C3B"/>
              <stop offset="100%" stop-color="#006528"/>
            </linearGradient>
          </defs>
          <path d="M50 40 L30 70 L15 150 L30 160 L40 150 L45 190 L155 190 L160 150 L170 160 L185 150 L170 70 L150 40 Z" fill="url(#brazaway)"/>
          <path d="M50 40 L30 70 L15 110 L35 115 L45 80 L70 50 Z" fill="#006528"/>
          <path d="M150 40 L170 70 L185 110 L165 115 L155 80 L130 50 Z" fill="#006528"/>
          <path d="M78 40 Q100 55 122 40 Q115 30 100 28 Q85 30 78 40Z" fill="#FFD600"/>
          <text x="100" y="140" font-family="serif" font-size="48" fill="rgba(255,214,0,0.15)" text-anchor="middle">10</text>
          <text x="100" y="78" font-size="8" text-anchor="middle" fill="rgba(255,214,0,0.5)">★ ★ ★ ★ ★</text>
        </svg>
      </div>
    </div>
  </div>
</section>

<!-- ═══ GROUPS ═══ -->
<section id="groups" style="padding-top:0;">
  <p class="section-label">🌍 World Cup 2026</p>
  <h2 class="section-title">GURUHLAR JADVALI</h2>
  <div class="groups-grid" id="groupsGrid"></div>
</section>

<!-- ═══ FOOTER ═══ -->
<footer id="contact">
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="nav-logo">KIT<span>FORM</span></div>
      <p>World Cup 2026 rasmiy terma jamoa formalarini yetkazib beramiz. Tez, ishonchli va kafolatlangan sifat.</p>
    </div>
    <div class="footer-col">
      <h4>Do'kon</h4>
      <ul>
        <li><a href="#">Barcha formalar</a></li>
        <li><a href="#">Uy formalari</a></li>
        <li><a href="#">Mehmon formalari</a></li>
        <li><a href="#">Aksiyalar</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Ma'lumot</h4>
      <ul>
        <li><a href="#">Yetkazib berish</a></li>
        <li><a href="#">Qaytarish siyosati</a></li>
        <li><a href="#">O'lcham jadvali</a></li>
        <li><a href="#">Sertifikat</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Aloqa</h4>
      <ul>
        <li><a href="#">Telegram: @kitform26</a></li>
        <li><a href="#">Instagram: @kitform</a></li>
        <li><a href="#">+998 90 000 00 00</a></li>
        <li><a href="#">Toshkent, Uzbekistan</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2026 KITFORM. Barcha huquqlar himoyalangan.</span>
    <span>FIFA World Cup™ 2026 · USA · Canada · Mexico</span>
  </div>
</footer>

<!-- ═══ MODAL ═══ -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModal(event)">
  <div class="modal" id="modal">
    <div class="modal-img-side" id="modalImgSide">
      <button class="modal-close" onclick="closeModalDirect()">✕</button>
      <svg id="modalJerseySvg" class="modal-jersey" viewBox="0 0 200 220" fill="none"></svg>
    </div>
    <div class="modal-body" id="modalBody"></div>
  </div>
</div>

<!-- ═══ CART ═══ -->
<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
<div class="cart-drawer" id="cartDrawer">
  <div class="cart-header">
    <div class="cart-title">SAVATCHA</div>
    <button class="modal-close" style="position:static;" onclick="closeCart()">✕</button>
  </div>
  <div class="cart-body" id="cartBody"></div>
  <div class="cart-footer" id="cartFooter"></div>
</div>

<!-- ═══ TOAST ═══ -->
<div class="toast" id="toast">
  <span class="toast-icon">✅</span>
  <span id="toastMsg">Savatchangizga qo'shildi!</span>
</div>

<script>
// ── DATA ──
const TEAMS = [
  { id:1, name:"Braziliya", country:"Brazil", flag:"🇧🇷", type:"home", price:299000, oldPrice:380000, badge:"sale", color1:"#FFD600", color2:"#009C3B", accent:"#FFD600" },
  { id:2, name:"Argentina", country:"Argentina", flag:"🇦🇷", type:"home", price:320000, badge:"new", color1:"#74ACDF", color2:"#FFFFFF", accent:"#74ACDF" },
  { id:3, name:"Fransiya", country:"France", flag:"🇫🇷", type:"home", price:310000, color1:"#002395", color2:"#ED2939", accent:"#002395" },
  { id:4, name:"Germaniya", country:"Germany", flag:"🇩🇪", type:"away", price:280000, color1:"#1a1a1a", color2:"#DD0000", accent:"#DD0000" },
  { id:5, name:"Ispaniya", country:"Spain", flag:"🇪🇸", type:"home", price:315000, badge:"new", color1:"#c60b1e", color2:"#ffc400", accent:"#c60b1e" },
  { id:6, name:"Angliya", country:"England", flag:"🏴󠁧󠁢󠁥󠁮󠁧󠁿", type:"home", price:295000, oldPrice:340000, badge:"sale", color1:"#FFFFFF", color2:"#CF081F", accent:"#CF081F" },
  { id:7, name:"Portugaliya", country:"Portugal", flag:"🇵🇹", type:"home", price:305000, color1:"#006600", color2:"#FF0000", accent:"#006600" },
  { id:8, name:"Niderlandiya", country:"Netherlands", flag:"🇳🇱", type:"away", price:275000, badge:"new", color1:"#FF6600", color2:"#1a1a1a", accent:"#FF6600" },
  { id:9, name:"Belgiya", country:"Belgium", flag:"🇧🇪", type:"home", price:270000, color1:"#DD0000", color2:"#000000", accent:"#DD0000" },
  { id:10, name:"Uruguay", country:"Uruguay", flag:"🇺🇾", type:"away", price:260000, color1:"#72B0E5", color2:"#FFFFFF", accent:"#72B0E5" },
  { id:11, name:"Xorvatiya", country:"Croatia", flag:"🇭🇷", type:"home", price:265000, badge:"new", color1:"#e53935", color2:"#FFFFFF", accent:"#e53935" },
  { id:12, name:"Senegál", country:"Senegal", flag:"🇸🇳", type:"home", price:255000, color1:"#FFFFFF", color2:"#00853F", accent:"#00853F" },
];

const SIZES = ["XS","S","M","L","XL","XXL"];
const GROUPS = [
  { letter:"A", teams:[{n:"Qatar",f:"🇶🇦"},{n:"Ecuador",f:"🇪🇨"},{n:"Senegal",f:"🇸🇳"},{n:"Niderlandiya",f:"🇳🇱"}] },
  { letter:"B", teams:[{n:"Angliya",f:"🏴󠁧󠁢󠁥󠁮󠁧󠁿"},{n:"Iran",f:"🇮🇷"},{n:"USA",f:"🇺🇸"},{n:"Uels",f:"🏴󠁧󠁢󠁷󠁬󠁳󠁿"}] },
  { letter:"C", teams:[{n:"Argentina",f:"🇦🇷"},{n:"Saudi Arabia",f:"🇸🇦"},{n:"Meksika",f:"🇲🇽"},{n:"Polsha",f:"🇵🇱"}] },
  { letter:"D", teams:[{n:"Fransiya",f:"🇫🇷"},{n:"Avstriya",f:"🇦🇺"},{n:"Daniya",f:"🇩🇰"},{n:"Tunis",f:"🇹🇳"}] },
  { letter:"E", teams:[{n:"Ispaniya",f:"🇪🇸"},{n:"Kosta-Rika",f:"🇨🇷"},{n:"Germaniya",f:"🇩🇪"},{n:"Yaponiya",f:"🇯🇵"}] },
  { letter:"F", teams:[{n:"Belgiya",f:"🇧🇪"},{n:"Kanada",f:"🇨🇦"},{n:"Marokash",f:"🇲🇦"},{n:"Xorvatiya",f:"🇭🇷"}] },
  { letter:"G", teams:[{n:"Braziliya",f:"🇧🇷"},{n:"Serbiya",f:"🇷🇸"},{n:"Shveytsariya",f:"🇨🇭"},{n:"Kamerun",f:"🇨🇲"}] },
  { letter:"H", teams:[{n:"Portugaliya",f:"🇵🇹"},{n:"Gana",f:"🇬🇭"},{n:"Uruguay",f:"🇺🇾"},{n:"J.Koreya",f:"🇰🇷"}] },
];

// ── STATE ──
let cart = JSON.parse(localStorage.getItem('kitform_cart') || '[]');
let activeFilter = 'all';
let modalProduct = null;
let selectedSize = 'L';
let selectedQty = 1;

// ── JERSEY SVG GENERATOR ──
function jerseyPath(c1, c2, accent) {
  return `<defs>
    <linearGradient id="jg${Math.random().toString(36).substr(2,5)}" x1="0" y1="0" x2="200" y2="220">
      <stop offset="0%" stop-color="${c1}"/>
      <stop offset="100%" stop-color="${shadeColor(c1, -20)}"/>
    </linearGradient>
  </defs>
  <path d="M50 40 L30 70 L15 150 L30 160 L40 150 L45 190 L155 190 L160 150 L170 160 L185 150 L170 70 L150 40 Z" fill="${c1}"/>
  <path d="M50 40 L30 70 L15 110 L35 115 L45 80 L70 50 Z" fill="${shadeColor(c1,-15)}"/>
  <path d="M150 40 L170 70 L185 110 L165 115 L155 80 L130 50 Z" fill="${shadeColor(c1,-15)}"/>
  <path d="M78 40 Q100 55 122 40 Q115 30 100 28 Q85 30 78 40Z" fill="${c2}"/>
  <text x="100" y="140" font-family="Georgia,serif" font-size="48" fill="${hexToRgba(c2, 0.18)}" text-anchor="middle">10</text>
  <text x="100" y="78" font-size="9" text-anchor="middle" fill="${hexToRgba(accent,0.7)}">★ ★ ★</text>`;
}

function shadeColor(hex, pct) {
  try {
    let r = parseInt(hex.slice(1,3),16), g = parseInt(hex.slice(3,5),16), b = parseInt(hex.slice(5,7),16);
    r = Math.max(0,Math.min(255, r + pct)); g = Math.max(0,Math.min(255, g + pct)); b = Math.max(0,Math.min(255, b + pct));
    return '#' + [r,g,b].map(x=>x.toString(16).padStart(2,'0')).join('');
  } catch(e) { return hex; }
}
function hexToRgba(hex, a) {
  try {
    let r = parseInt(hex.slice(1,3),16), g = parseInt(hex.slice(3,5),16), b = parseInt(hex.slice(5,7),16);
    return `rgba(${r},${g},${b},${a})`;
  } catch(e) { return 'rgba(255,255,255,0.2)'; }
}

// ── RENDER PRODUCTS ──
function renderProducts() {
  const grid = document.getElementById('productsGrid');
  const filtered = activeFilter === 'all' ? TEAMS :
    activeFilter === 'sale' ? TEAMS.filter(t=>t.badge==='sale') :
    activeFilter === 'new' ? TEAMS.filter(t=>t.badge==='new') :
    TEAMS.filter(t=>t.type===activeFilter);

  grid.innerHTML = filtered.map(t => `
    <div class="product-card" onclick="openModal(${t.id})">
      <div class="card-img-wrap">
        ${t.badge ? `<div class="card-badge ${t.badge}">${t.badge==='new'?'Yangi':t.badge==='sale'?'Aksiya':'Hot'}</div>` : ''}
        <div class="card-flag">${t.flag}</div>
        <svg class="card-jersey" viewBox="0 0 200 220" fill="none">${jerseyPath(t.color1, t.color2, t.accent)}</svg>
        <button class="card-wishlist" onclick="event.stopPropagation(); wishlist(${t.id})">♡</button>
      </div>
      <div class="card-body">
        <div class="card-country">${t.flag} ${t.type === 'home' ? 'Uy formasi' : 'Mehmon formasi'}</div>
        <div class="card-name">${t.name} 2026</div>
        <div class="card-type">Rasmiy terma jamoa formasi</div>
        <div class="card-sizes">
          ${SIZES.slice(1,5).map(s=>`<div class="size-dot">${s}</div>`).join('')}
        </div>
        <div class="card-footer">
          <div class="card-price">
            <span class="price-current">${t.price.toLocaleString()} so'm</span>
            ${t.oldPrice ? `<span class="price-old">${t.oldPrice.toLocaleString()}</span>` : ''}
          </div>
          <button class="add-btn" onclick="event.stopPropagation(); quickAdd(${t.id})">+</button>
        </div>
      </div>
    </div>
  `).join('');
}

// ── GROUPS ──
function renderGroups() {
  document.getElementById('groupsGrid').innerHTML = GROUPS.map(g => `
    <div class="group-card">
      <div class="group-letter">${g.letter}</div>
      <div class="group-teams">
        <div class="group-name">Guruh ${g.letter}</div>
        <div class="group-team-list">
          ${g.teams.map(t=>`<span class="team-item">${t.f} ${t.n}</span>`).join('')}
        </div>
      </div>
    </div>
  `).join('');
}

// ── TICKER ──
function renderTicker() {
  const items = TEAMS.flatMap(t => [`${t.flag} ${t.name} · `, `${t.price.toLocaleString()} so'm · `]);
  const html = [...items,...items].map(i => `<span class="ticker-item">${i}</span>`).join('');
  document.getElementById('ticker').innerHTML = html;
}

// ── PACKAGES ──
const PACKAGES = [
  {
    id: 'jersey',
    icon: '👕',
    name: 'Faqat Futbolka',
    includes: 'Rasmiy terma jamoa futbolkasi',
    extra: 0,
    oldExtra: null,
    popular: false,
  },
  {
    id: 'number',
    icon: '🔢',
    name: 'Futbolka + Raqam',
    includes: 'Futbolka + Orqaga raqam bosiladi',
    extra: 30000,
    oldExtra: null,
    popular: false,
  },
  {
    id: 'name_number',
    icon: '✍️',
    name: 'Ism + Raqam',
    includes: 'Futbolka + Ism + Raqam bosiladi',
    extra: 55000,
    oldExtra: 70000,
    popular: true,
  },
  {
    id: 'full_kit',
    icon: '🩳',
    name: 'To\'liq Komplet',
    includes: 'Futbolka + Short + Ism + Raqam',
    extra: 120000,
    oldExtra: 150000,
    popular: false,
  },
];

// ── MODAL ──
let selectedPkg = 'jersey';
let customName = '';
let customNumber = '';

function openModal(id) {
  modalProduct = TEAMS.find(t => t.id === id);
  if (!modalProduct) return;
  selectedSize = 'L'; selectedQty = 1; selectedPkg = 'jersey';
  customName = ''; customNumber = '';

  document.getElementById('modalJerseySvg').innerHTML = jerseyPath(modalProduct.color1, modalProduct.color2, modalProduct.accent);
  document.getElementById('modalImgSide').style.background = `linear-gradient(135deg, ${hexToRgba(modalProduct.color1, 0.15)}, #0f0f1a)`;

  renderModalBody();
  document.getElementById('modalOverlay').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function renderModalBody() {
  const p = modalProduct;
  const pkg = PACKAGES.find(x => x.id === selectedPkg);
  const totalPrice = (p.price + (pkg ? pkg.extra : 0)) * selectedQty;
  const needsName = selectedPkg === 'name_number' || selectedPkg === 'full_kit';
  const needsNum = selectedPkg === 'number' || selectedPkg === 'name_number' || selectedPkg === 'full_kit';

  document.getElementById('modalBody').innerHTML = `
    <div class="modal-country">${p.flag} ${p.country}</div>
    <div class="modal-name">${p.name} 2026</div>
    <div class="modal-type" style="margin-bottom:20px;">${p.type === 'home' ? '🏠 Uy formasi' : '✈️ Mehmon formasi'} — Rasmiy terma jamoa</div>

    <div class="modal-label">Paket tanlang</div>
    <div class="pkg-grid">
      ${PACKAGES.map(pk => `
        <div class="pkg-card ${selectedPkg === pk.id ? 'active' : ''} ${pk.popular ? 'popular' : ''}"
             onclick="selectPkg('${pk.id}')">
          ${pk.popular ? '<div class="pkg-popular">Eng mashhur</div>' : ''}
          <span class="pkg-icon">${pk.icon}</span>
          <div class="pkg-name">${pk.name}</div>
          <div class="pkg-includes">${pk.includes}</div>
          <div>
            <span class="pkg-price">+${pk.extra.toLocaleString()} so'm</span>
            ${pk.oldExtra ? `<span class="pkg-price-old">+${pk.oldExtra.toLocaleString()}</span>` : ''}
          </div>
        </div>
      `).join('')}
    </div>

    ${needsNum || needsName ? `
      <div class="modal-label" style="margin-bottom:8px;">
        ${needsName && needsNum ? 'Ism va raqam kiriting' : needsNum ? 'Raqam kiriting' : 'Ism kiriting'}
      </div>
      ${needsName ? `<input class="custom-text-input" type="text" placeholder="Masalan: MESSI" maxlength="12"
        oninput="customName=this.value; updatePreview()" id="nameInput" value="${customName}"/>` : ''}
      ${needsNum ? `<input class="custom-text-input" type="number" placeholder="Raqam (1–99)" min="1" max="99"
        oninput="customNumber=this.value; updatePreview()" id="numInput" value="${customNumber}" style="margin-bottom:20px;"/>` : ''}
    ` : '<div style="height:8px;"></div>'}

    <div class="modal-label">O'lcham tanlang</div>
    <div class="modal-sizes" style="margin-bottom:20px;">
      ${SIZES.map(s=>`<button class="modal-size-btn ${s==='L'?'active':''}" onclick="selectSize('${s}')" id="msize_${s}">${s}</button>`).join('')}
    </div>

    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
      <div class="modal-label" style="margin:0;">Miqdor:</div>
      <div class="custom-number-input">
        <button onclick="changeQty(-1)">−</button>
        <span id="qtyNum">${selectedQty}</span>
        <button onclick="changeQty(1)">+</button>
      </div>
    </div>

    <div class="price-summary">
      <div class="price-row">
        <span>Forma narxi</span>
        <span>${p.price.toLocaleString()} so'm</span>
      </div>
      ${pkg && pkg.extra > 0 ? `
      <div class="price-row">
        <span>${pkg.name} qo'shimchasi</span>
        <span>+${pkg.extra.toLocaleString()} so'm</span>
      </div>` : ''}
      ${selectedQty > 1 ? `
      <div class="price-row">
        <span>Miqdor</span>
        <span>× ${selectedQty}</span>
      </div>` : ''}
      <div class="price-row total">
        <span>Jami</span>
        <span class="val">${totalPrice.toLocaleString()} so'm</span>
      </div>
    </div>

    <button class="modal-add-btn" onclick="addToCartFromModal()">🛒 Savatchaga qo'shish</button>
  `;
  // restore size selection
  document.getElementById(`msize_${selectedSize}`)?.classList.add('active');
}

function selectPkg(pkgId) {
  selectedPkg = pkgId;
  // save name/number inputs before re-render
  const ni = document.getElementById('nameInput');
  const nui = document.getElementById('numInput');
  if (ni) customName = ni.value;
  if (nui) customNumber = nui.value;
  renderModalBody();
  updatePreview();
}

function updatePreview() {
  const ni = document.getElementById('nameInput');
  const nui = document.getElementById('numInput');
  if (ni) customName = ni.value;
  if (nui) customNumber = nui.value;

  // Update jersey preview with name/number
  const svg = document.getElementById('modalJerseySvg');
  if (!svg || !modalProduct) return;
  const numText = customNumber || '10';
  const nameText = customName ? customName.toUpperCase().slice(0,12) : '';
  svg.innerHTML = jerseyPath(modalProduct.color1, modalProduct.color2, modalProduct.accent)
    + (customNumber ? `<text x="100" y="155" font-family="'Bebas Neue',Georgia,serif" font-size="52" fill="${hexToRgba(modalProduct.color2 || '#fff', 0.35)}" text-anchor="middle">${numText}</text>` : '')
    + (customName ? `<text x="100" y="105" font-family="'Barlow Condensed',sans-serif" font-size="13" font-weight="700" fill="${hexToRgba(modalProduct.color2 || '#fff', 0.5)}" text-anchor="middle">${nameText}</text>` : '');

  // update price summary live
  renderModalBody();
  // re-apply values
  setTimeout(() => {
    const ni2 = document.getElementById('nameInput');
    const nui2 = document.getElementById('numInput');
    if (ni2) ni2.value = customName;
    if (nui2) nui2.value = customNumber;
    document.getElementById(`msize_${selectedSize}`)?.classList.add('active');
  }, 0);
}

function closeModal(e) {
  if (e.target === document.getElementById('modalOverlay')) closeModalDirect();
}
function closeModalDirect() {
  document.getElementById('modalOverlay').classList.remove('open');
  document.body.style.overflow = '';
}
function selectSize(s) {
  selectedSize = s;
  document.querySelectorAll('.modal-size-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('msize_' + s)?.classList.add('active');
  renderModalBody();
  setTimeout(() => {
    document.getElementById(`msize_${selectedSize}`)?.classList.add('active');
    const ni = document.getElementById('nameInput');
    const nui = document.getElementById('numInput');
    if (ni) ni.value = customName;
    if (nui) nui.value = customNumber;
  }, 0);
}
function changeQty(d) {
  const ni = document.getElementById('nameInput');
  const nui = document.getElementById('numInput');
  if (ni) customName = ni.value;
  if (nui) customNumber = nui.value;
  selectedQty = Math.max(1, selectedQty + d);
  renderModalBody();
  setTimeout(() => {
    document.getElementById(`msize_${selectedSize}`)?.classList.add('active');
    const ni2 = document.getElementById('nameInput');
    const nui2 = document.getElementById('numInput');
    if (ni2) ni2.value = customName;
    if (nui2) nui2.value = customNumber;
  }, 0);
}
function addToCartFromModal() {
  if (!modalProduct) return;
  const ni = document.getElementById('nameInput');
  const nui = document.getElementById('numInput');
  if (ni) customName = ni.value;
  if (nui) customNumber = nui.value;
  const pkg = PACKAGES.find(x => x.id === selectedPkg);
  const finalPrice = modalProduct.price + (pkg ? pkg.extra : 0);
  const pkgLabel = pkg ? pkg.name : 'Faqat Futbolka';
  const detail = [customName && `Ism: ${customName}`, customNumber && `#${customNumber}`].filter(Boolean).join(' · ');

  addToCartCustom({
    id: modalProduct.id,
    name: modalProduct.name,
    flag: modalProduct.flag,
    price: finalPrice,
    pkg: pkgLabel,
    detail,
  }, selectedSize, selectedQty);
  closeModalDirect();
}

// ── CART ──
function addToCartCustom(item, size, qty) {
  const key = `${item.id}_${size}_${item.pkg}`;
  const existing = cart.find(i => i.key === key);
  if (existing) existing.qty += qty;
  else cart.push({ key, id: item.id, name: item.name, flag: item.flag, price: item.price, pkg: item.pkg, detail: item.detail, size, qty });
  saveCart();
  updateCartUI();
  showToast(`${item.flag} ${item.name} savatchaga qo'shildi!`);
}
function addToCart(product, size, qty) {
  addToCartCustom({ id: product.id, name: product.name, flag: product.flag, price: product.price, pkg: 'Faqat Futbolka', detail: '' }, size, qty);
}
function quickAdd(id) {
  const p = TEAMS.find(t => t.id === id);
  if (p) addToCart(p, 'L', 1);
}
function addFeatured() {
  addToCart(TEAMS[0], 'L', 1);
}
function removeFromCart(key) {
  cart = cart.filter(i => i.key !== key);
  saveCart(); updateCartUI(); renderCartDrawer();
}
function saveCart() {
  localStorage.setItem('kitform_cart', JSON.stringify(cart));
}
function updateCartUI() {
  const count = cart.reduce((a,i) => a + i.qty, 0);
  document.getElementById('cartCount').textContent = count;
}
function openCart() {
  renderCartDrawer();
  document.getElementById('cartOverlay').classList.add('open');
  document.getElementById('cartDrawer').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeCart() {
  document.getElementById('cartOverlay').classList.remove('open');
  document.getElementById('cartDrawer').classList.remove('open');
  document.body.style.overflow = '';
}
function renderCartDrawer() {
  const body = document.getElementById('cartBody');
  const footer = document.getElementById('cartFooter');
  if (cart.length === 0) {
    body.innerHTML = `<div class="cart-empty"><div class="cart-empty-icon">🛒</div><p>Savatchangiz bo'sh</p><p style="font-size:13px;margin-top:8px;color:var(--text-muted)">Forma qo'shib boshlang!</p></div>`;
    footer.innerHTML = '';
    return;
  }
  body.innerHTML = cart.map(item => `
    <div class="cart-item">
      <div class="cart-item-img">${item.flag}</div>
      <div>
        <div class="cart-item-name">${item.name} 2026</div>
        <div class="cart-item-detail">${item.pkg} · O'lcham: ${item.size} · ${item.qty} dona</div>
        ${item.detail ? `<div class="cart-item-detail" style="color:var(--green);font-size:12px;">${item.detail}</div>` : ''}
        <button class="cart-remove" onclick="removeFromCart('${item.key}')">Olib tashlash</button>
      </div>
      <div class="cart-item-price">${(item.price * item.qty).toLocaleString()}<br><span style="font-size:12px;color:var(--text-muted);">so'm</span></div>
    </div>
  `).join('');
  const total = cart.reduce((a,i) => a + i.price * i.qty, 0);
  footer.innerHTML = `
    <div class="cart-total">
      <span class="cart-total-label">Jami summa</span>
      <span class="cart-total-price">${total.toLocaleString()} <span style="font-size:16px;color:var(--text-muted);">so'm</span></span>
    </div>
    <button class="checkout-btn">Buyurtma berish →</button>
  `;
}
function wishlist(id) {
  const t = TEAMS.find(x=>x.id===id);
  if (t) showToast(`${t.flag} ${t.name} sevimlilarga qo'shildi!`);
}

// ── TOAST ──
function showToast(msg) {
  const t = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3000);
}

// ── FILTERS ──
document.getElementById('filters').addEventListener('click', e => {
  const btn = e.target.closest('.filter-btn');
  if (!btn) return;
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  activeFilter = btn.dataset.filter;
  renderProducts();
});

function scrollToJerseys() {
  document.getElementById('jerseys').scrollIntoView({behavior:'smooth'});
}

// ── INIT ──
renderTicker();
renderProducts();
renderGroups();
updateCartUI();
</script>
</body>
</html>
