@extends('Frontend.home.master')

@section('title', $property->title . ' | Property Detail')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
/* ===== PROPERTY DETAIL — PREMIUM REDESIGN ===== */
:root {
    --pd-primary: #3b5fe2;
    --pd-primary-light: #eef1ff;
    --pd-primary-dark: #2a47b0;
    --pd-dark: #1a1e2e;
    --pd-dark-2: #252a3a;
    --pd-text: #555e77;
    --pd-heading: #1a1e2e;
    --pd-border: #e8ecf3;
    --pd-bg: #f7f8fc;
    --pd-white: #ffffff;
    --pd-success: #10b981;
    --pd-warning: #f59e0b;
    --pd-danger: #ef4444;
    --pd-radius: 12px;
    --pd-shadow: 0 4px 25px rgba(0, 0, 0, 0.06);
    --pd-shadow-lg: 0 12px 40px rgba(0, 0, 0, 0.1);
}

/* ── HERO BANNER ── */
.pd-hero-banner {
    position: relative;
    background: linear-gradient(135deg, var(--pd-dark) 0%, var(--pd-dark-2) 100%);
    padding: 100px 0 50px;
    text-align: center;
    overflow: hidden;
}
.pd-hero-banner::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('{{ asset("assets/img/breadcrumb-bg.jpg") }}') center/cover no-repeat;
    opacity: 0.25;
}
.pd-hero-banner::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(26, 30, 46, 0.7) 0%, rgba(26, 30, 46, 0.92) 100%);
}
.pd-hero-inner {
    position: relative;
    z-index: 2;
}
.pd-hero-sub {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: rgba(255,255,255,0.6);
    font-size: 14px;
    margin-bottom: 14px;
}
.pd-hero-sub a { color: rgba(255,255,255,0.7); text-decoration: none; transition: .25s; }
.pd-hero-sub a:hover { color: var(--pd-primary); }
.pd-hero-sub .sep { color: rgba(255,255,255,0.3); }
.pd-hero-title {
    font-size: clamp(28px, 4vw, 44px);
    font-weight: 800;
    color: #fff;
    margin: 0;
    letter-spacing: -0.02em;
}

/* ── MAIN CONTAINER ── */
.pd-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* ── GALLERY ── */
.pd-gallery-section {
    margin-top: -20px;
    position: relative;
    z-index: 3;
}
.pd-gallery-wrap {
    display: grid;
    grid-template-columns: 1fr 260px;
    gap: 12px;
    border-radius: var(--pd-radius);
    overflow: hidden;
}
.pd-gallery-main {
    position: relative;
    border-radius: var(--pd-radius);
    overflow: hidden;
    aspect-ratio: 16/9;
    cursor: pointer;
}
.pd-gallery-main img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .6s ease;
}
.pd-gallery-main:hover img {
    transform: scale(1.03);
}
.pd-gallery-agent-badge {
    position: absolute;
    bottom: 18px;
    left: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(0,0,0,0.55);
    backdrop-filter: blur(12px);
    border-radius: 60px;
    padding: 6px 16px 6px 6px;
    z-index: 2;
}
.pd-gallery-agent-badge img {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(255,255,255,0.3);
}
.pd-gallery-agent-badge .info { color: #fff; }
.pd-gallery-agent-badge .info .name { font-weight: 700; font-size: 14px; display: block; }
.pd-gallery-agent-badge .info .role { font-size: 12px; color: rgba(255,255,255,0.7); }
.pd-gallery-status {
    position: absolute;
    top: 18px;
    left: 18px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    z-index: 2;
}
.pd-gallery-status.for-sale { background: var(--pd-primary); color: #fff; }
.pd-gallery-status.for-rent { background: var(--pd-success); color: #fff; }
.pd-gallery-thumbs {
    display: grid;
    grid-template-rows: repeat(3, 1fr);
    gap: 12px;
}
.pd-gallery-thumb {
    border-radius: var(--pd-radius);
    overflow: hidden;
    cursor: pointer;
    position: relative;
}
.pd-gallery-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .4s ease;
}
.pd-gallery-thumb:hover img { transform: scale(1.06); }
.pd-gallery-thumb-overlay {
    position: absolute;
    inset: 0;
    background: rgba(26, 30, 46, 0.55);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 16px;
    font-weight: 700;
}

/* ── LIGHTBOX LINKS ── */
.pd-lightbox-link {
    display: block;
    position: relative;
    text-decoration: none;
    width: 100%;
    height: 100%;
}
.pd-gallery-main .pd-lightbox-link { position: absolute; inset: 0; z-index: 1; }
.pd-zoom-icon {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0);
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: rgba(59, 95, 226, 0.85);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    transition: all .35s cubic-bezier(.4, 0, .2, 1);
    pointer-events: none;
    z-index: 3;
    backdrop-filter: blur(6px);
    box-shadow: 0 6px 24px rgba(59, 95, 226, 0.4);
}
.pd-gallery-main:hover .pd-zoom-icon,
.pd-gallery-thumb:hover .pd-zoom-icon {
    transform: translate(-50%, -50%) scale(1);
}
.pd-gallery-thumb .pd-zoom-icon {
    width: 40px;
    height: 40px;
    font-size: 15px;
}

/* ── PROPERTY HEADER ── */
.pd-prop-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
    padding: 32px 0 24px;
    border-bottom: 1px solid var(--pd-border);
}
.pd-prop-title-area { flex: 1; min-width: 280px; }
.pd-prop-title {
    font-size: clamp(24px, 3vw, 32px);
    font-weight: 800;
    color: var(--pd-heading);
    margin: 0 0 8px;
    letter-spacing: -0.02em;
}
.pd-prop-location {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--pd-text);
    font-size: 15px;
}
.pd-prop-location i { color: var(--pd-primary); font-size: 14px; }
.pd-prop-price-area { text-align: right; flex-shrink: 0; }
.pd-prop-price {
    font-size: clamp(24px, 3vw, 36px);
    font-weight: 800;
    color: var(--pd-primary);
    margin: 0 0 10px;
}
.pd-prop-actions {
    display: flex;
    gap: 10px;
}
.pd-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all .3s ease;
    text-decoration: none;
}
.pd-btn-primary {
    background: var(--pd-primary);
    color: #fff;
}
.pd-btn-primary:hover {
    background: var(--pd-primary-dark);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59, 95, 226, 0.35);
}
.pd-btn-outline {
    background: transparent;
    color: var(--pd-primary);
    border: 2px solid var(--pd-primary);
}
.pd-btn-outline:hover {
    background: var(--pd-primary);
    color: #fff;
    transform: translateY(-2px);
}
.pd-btn-success {
    background: var(--pd-success);
    color: #fff;
}
.pd-btn-success:hover {
    background: #059669;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.35);
}
.pd-btn-sm {
    padding: 9px 18px;
    font-size: 13px;
}

/* ── OVERVIEW STATS ── */
.pd-overview-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 0;
    background: var(--pd-white);
    border-radius: var(--pd-radius);
    box-shadow: var(--pd-shadow);
    margin: 28px 0;
    overflow: hidden;
}
.pd-overview-stat {
    flex: 1;
    min-width: 140px;
    padding: 22px 20px;
    text-align: center;
    border-right: 1px solid var(--pd-border);
    transition: background .25s;
}
.pd-overview-stat:last-child { border-right: none; }
.pd-overview-stat:hover { background: var(--pd-primary-light); }
.pd-overview-stat .icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: var(--pd-primary-light);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: var(--pd-primary);
    font-size: 18px;
    margin-bottom: 10px;
    transition: all .3s;
}
.pd-overview-stat:hover .icon {
    background: var(--pd-primary);
    color: #fff;
    transform: scale(1.08);
}
.pd-overview-stat .label {
    display: block;
    font-size: 12px;
    color: var(--pd-text);
    text-transform: uppercase;
    letter-spacing: .06em;
    margin-bottom: 4px;
}
.pd-overview-stat .val {
    display: block;
    font-size: 20px;
    font-weight: 800;
    color: var(--pd-heading);
}

/* ── MAIN LAYOUT ── */
.pd-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 360px;
    gap: 30px;
    align-items: start;
    padding-bottom: 60px;
}

/* ── CARD (Panel) ── */
.pd-card {
    background: var(--pd-white);
    border-radius: var(--pd-radius);
    box-shadow: var(--pd-shadow);
    padding: 28px;
    margin-bottom: 24px;
    border: 1px solid var(--pd-border);
    transition: box-shadow .3s;
}
.pd-card:hover {
    box-shadow: var(--pd-shadow-lg);
}
.pd-card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 2px solid var(--pd-primary-light);
}
.pd-card-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: var(--pd-primary-light);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--pd-primary);
    font-size: 16px;
    flex-shrink: 0;
}
.pd-card-title {
    font-size: 20px;
    font-weight: 700;
    color: var(--pd-heading);
    margin: 0;
}

/* ── PROPERTY FACTS TABLE ── */
.pd-facts-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}
.pd-facts-table tr { transition: background .2s; }
.pd-facts-table tr:hover { background: var(--pd-primary-light); }
.pd-facts-table td {
    padding: 13px 16px;
    font-size: 14px;
    border-bottom: 1px solid var(--pd-border);
}
.pd-facts-table td:first-child {
    font-weight: 600;
    color: var(--pd-heading);
    width: 40%;
}
.pd-facts-table td:last-child {
    color: var(--pd-text);
}
.pd-facts-table tr:last-child td { border-bottom: none; }

/* ── TABS ── */
.pd-tabs-nav {
    display: flex;
    gap: 4px;
    margin-bottom: 22px;
    border-bottom: 2px solid var(--pd-border);
}
.pd-tab-btn {
    padding: 12px 22px;
    font-size: 14px;
    font-weight: 600;
    color: var(--pd-text);
    background: none;
    border: none;
    cursor: pointer;
    position: relative;
    transition: color .25s;
    border-bottom: 3px solid transparent;
    margin-bottom: -2px;
}
.pd-tab-btn:hover,
.pd-tab-btn.active {
    color: var(--pd-primary);
    border-bottom-color: var(--pd-primary);
}
.pd-tab-pane { display: none; animation: pdFadeIn .4s ease; }
.pd-tab-pane.active { display: block; }
@keyframes pdFadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

/* ── DESCRIPTION ── */
.pd-description {
    color: var(--pd-text);
    line-height: 1.85;
    font-size: 15px;
}
.pd-description p { margin-bottom: 16px; }

/* ── ADDRESS INFO ── */
.pd-address-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}
.pd-address-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 16px;
    border-radius: 10px;
    background: var(--pd-bg);
    transition: all .25s;
}
.pd-address-item:hover {
    background: var(--pd-primary-light);
    transform: translateX(4px);
}
.pd-address-item .icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: var(--pd-primary);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}
.pd-address-item .lbl {
    font-size: 12px;
    color: var(--pd-text);
    display: block;
}
.pd-address-item .val {
    font-size: 15px;
    font-weight: 600;
    color: var(--pd-heading);
}

/* ── FLOOR PLAN ── */
.pd-floor-plan-img {
    width: 100%;
    border-radius: 10px;
    background: var(--pd-bg);
    padding: 20px;
    text-align: center;
}
.pd-floor-plan-img img {
    max-width: 100%;
    height: auto;
}

/* ── VIDEO SECTION ── */
.pd-video-cover {
    position: relative;
    border-radius: var(--pd-radius);
    overflow: hidden;
    aspect-ratio: 16/9;
}
.pd-video-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.pd-video-play {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.pd-video-play-btn {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: var(--pd-primary);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    border: 4px solid rgba(255,255,255,0.4);
    cursor: pointer;
    transition: all .35s;
    animation: pdPulse 2s infinite;
}
.pd-video-play-btn:hover {
    transform: scale(1.12);
    background: var(--pd-primary-dark);
}
@keyframes pdPulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(59, 95, 226, 0.4); }
    50% { box-shadow: 0 0 0 18px rgba(59, 95, 226, 0); }
}

/* ── SIDEBAR ── */
.pd-sidebar .pd-card { position: sticky; top: 90px; }

/* Agent Card */
.pd-agent-card-top {
    text-align: center;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--pd-border);
    margin-bottom: 20px;
}
.pd-agent-avatar {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--pd-primary-light);
    margin-bottom: 12px;
    transition: transform .3s;
}
.pd-agent-avatar:hover { transform: scale(1.08); }
.pd-agent-name {
    font-size: 20px;
    font-weight: 700;
    color: var(--pd-heading);
    margin: 0 0 4px;
}
.pd-agent-role {
    font-size: 13px;
    color: var(--pd-text);
}
.pd-agent-contacts {
    display: grid;
    gap: 8px;
    margin-bottom: 18px;
}
.pd-agent-contact-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 8px;
    background: var(--pd-bg);
    color: var(--pd-heading);
    text-decoration: none;
    font-size: 14px;
    transition: all .25s;
}
.pd-agent-contact-link:hover {
    background: var(--pd-primary-light);
    color: var(--pd-primary);
    transform: translateX(4px);
}
.pd-agent-contact-link i {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: var(--pd-primary);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
}

/* Contact Form */
.pd-form-group {
    margin-bottom: 14px;
}
.pd-form-control {
    width: 100%;
    padding: 12px 16px;
    border-radius: 10px;
    border: 1.5px solid var(--pd-border);
    background: var(--pd-bg);
    font-size: 14px;
    color: var(--pd-heading);
    transition: all .25s;
    outline: none;
    font-family: inherit;
}
.pd-form-control:focus {
    border-color: var(--pd-primary);
    background: var(--pd-white);
    box-shadow: 0 0 0 4px rgba(59, 95, 226, 0.08);
}
textarea.pd-form-control {
    min-height: 100px;
    resize: vertical;
}
.pd-form-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--pd-heading);
    margin-bottom: 6px;
}

/* ── LANDMARKS ── */
.pd-landmarks-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.pd-landmarks-list li {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid var(--pd-border);
    font-size: 14px;
    color: var(--pd-text);
    transition: all .2s;
}
.pd-landmarks-list li:last-child { border-bottom: none; }
.pd-landmarks-list li:hover {
    color: var(--pd-primary);
    padding-left: 6px;
}
.pd-landmarks-list li i {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: var(--pd-primary-light);
    color: var(--pd-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
}

/* ── SIMILAR PROPERTIES ── */
.pd-similar-section {
    padding: 50px 0;
    background: var(--pd-bg);
}
.pd-similar-header {
    text-align: center;
    margin-bottom: 36px;
}
.pd-similar-header .kicker {
    display: inline-block;
    color: var(--pd-primary);
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    margin-bottom: 8px;
}
.pd-similar-header h2 {
    font-size: clamp(24px, 3vw, 34px);
    font-weight: 800;
    color: var(--pd-heading);
    margin: 0;
}
.pd-similar-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
.pd-sim-card {
    background: var(--pd-white);
    border-radius: var(--pd-radius);
    overflow: hidden;
    box-shadow: var(--pd-shadow);
    border: 1px solid var(--pd-border);
    transition: all .35s;
}
.pd-sim-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--pd-shadow-lg);
}
.pd-sim-img {
    aspect-ratio: 16/10;
    overflow: hidden;
}
.pd-sim-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s;
}
.pd-sim-card:hover .pd-sim-img img { transform: scale(1.08); }
.pd-sim-body { padding: 20px; }
.pd-sim-body h4 {
    font-size: 18px;
    font-weight: 700;
    color: var(--pd-heading);
    margin: 0 0 6px;
}
.pd-sim-body .loc {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: var(--pd-text);
    margin-bottom: 16px;
}
.pd-sim-body .loc i { color: var(--pd-primary); font-size: 12px; }
.pd-sim-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    border-top: 1px solid var(--pd-border);
}
.pd-sim-price {
    font-size: 18px;
    font-weight: 800;
    color: var(--pd-primary);
}

/* ── CTA BANNER ── */
.pd-cta-banner {
    background: linear-gradient(135deg, var(--pd-primary) 0%, var(--pd-primary-dark) 100%);
    padding: 50px 0;
    position: relative;
    overflow: hidden;
}
.pd-cta-banner::before {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    border-radius: 50%;
    background: rgba(255,255,255,0.06);
    right: -100px;
    top: -200px;
}
.pd-cta-banner::after {
    content: '';
    position: absolute;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,0.04);
    left: 10%;
    bottom: -80px;
}
.pd-cta-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    position: relative;
    z-index: 2;
}
.pd-cta-text h3 {
    font-size: clamp(20px, 2.5vw, 28px);
    font-weight: 800;
    color: #fff;
    margin: 0 0 8px;
    text-transform: uppercase;
}
.pd-cta-text p {
    color: rgba(255,255,255,0.8);
    margin: 0;
    font-size: 15px;
}
.pd-btn-white {
    background: #fff;
    color: var(--pd-primary);
    font-weight: 700;
    padding: 14px 32px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    transition: all .3s;
    border: none;
    font-size: 15px;
    cursor: pointer;
    flex-shrink: 0;
}
.pd-btn-white:hover {
    background: var(--pd-dark);
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.3);
}

/* ── SCHEDULE & ORDER FORMS ── */
.pd-action-forms .pd-card { border-left: 4px solid var(--pd-primary); }

/* ── ALERT ── */
.pd-alert {
    border-radius: 10px;
    padding: 16px 20px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
    font-weight: 500;
    animation: pdFadeIn .5s ease;
}
.pd-alert-success {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}
.pd-alert-danger {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
}
.pd-alert i { font-size: 18px; }

/* ── SHARE ICONS ── */
.pd-share-links {
    display: flex;
    gap: 8px;
}
.pd-share-link {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: var(--pd-primary-light);
    color: var(--pd-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    transition: all .25s;
    text-decoration: none;
}
.pd-share-link:hover {
    background: var(--pd-primary);
    color: #fff;
    transform: translateY(-3px);
}

/* ── RESPONSIVE ── */
@media (max-width: 991px) {
    .pd-layout { grid-template-columns: 1fr; }
    .pd-gallery-wrap { grid-template-columns: 1fr; }
    .pd-gallery-thumbs { grid-template-columns: repeat(3, 1fr); grid-template-rows: auto; }
    .pd-similar-grid { grid-template-columns: repeat(2, 1fr); }
    .pd-cta-inner { flex-direction: column; text-align: center; }
}
@media (max-width: 575px) {
    .pd-gallery-thumbs { grid-template-columns: repeat(2, 1fr); }
    .pd-similar-grid { grid-template-columns: 1fr; }
    .pd-prop-header { flex-direction: column; }
    .pd-prop-price-area { text-align: left; }
    .pd-overview-stat { min-width: 50%; }
    .pd-address-grid { grid-template-columns: 1fr; }
}
/* ── LOCATION MAP ── */
.pd-map-container {
    width: 100%;
    height: 400px;
    border-radius: var(--pd-radius);
    overflow: hidden;
    position: relative;
    z-index: 1;
}
.pd-map-container .leaflet-control-zoom a {
    background: var(--pd-white);
    color: var(--pd-heading);
    border-color: var(--pd-border);
    width: 36px;
    height: 36px;
    line-height: 36px;
    font-size: 16px;
    border-radius: 8px;
    transition: all .2s;
}
.pd-map-container .leaflet-control-zoom a:hover {
    background: var(--pd-primary);
    color: #fff;
    border-color: var(--pd-primary);
}
.pd-map-container .leaflet-control-zoom {
    border: none;
    box-shadow: var(--pd-shadow);
    border-radius: 10px;
    overflow: hidden;
}
.pd-map-loading {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: var(--pd-bg);
    z-index: 1000;
    gap: 14px;
    transition: opacity .4s;
}
.pd-map-loading.hidden {
    opacity: 0;
    pointer-events: none;
}
.pd-map-spinner {
    width: 40px;
    height: 40px;
    border: 4px solid var(--pd-border);
    border-top-color: var(--pd-primary);
    border-radius: 50%;
    animation: pdSpin 0.8s linear infinite;
}
@keyframes pdSpin {
    to { transform: rotate(360deg); }
}
.pd-map-loading span {
    font-size: 14px;
    color: var(--pd-text);
    font-weight: 500;
}
.pd-map-address-bar {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    margin-top: 14px;
    border-radius: 10px;
    background: var(--pd-bg);
    border: 1px solid var(--pd-border);
}
.pd-map-address-bar i {
    color: var(--pd-primary);
    font-size: 16px;
    flex-shrink: 0;
}
.pd-map-address-bar span {
    font-size: 14px;
    color: var(--pd-text);
    line-height: 1.5;
}
.pd-map-address-bar a {
    margin-left: auto;
    color: var(--pd-primary);
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: all .2s;
}
.pd-map-address-bar a:hover {
    color: var(--pd-primary-dark);
}
</style>
@endsection

@section('content')
<main>
    {{-- ── HERO BANNER ── --}}
    <section class="pd-hero-banner">
        <div class="pd-hero-inner">
            <div class="pd-hero-sub">
                <a href="{{ route('home.index') }}">Home</a>
                <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                <a href="{{ route('properties.index') }}">Properties</a>
                <span class="sep"><i class="fa-solid fa-chevron-right"></i></span>
                <span style="color: rgba(255,255,255,.9)">{{ $property->title }}</span>
            </div>
            <h1 class="pd-hero-title">{{ $property->title }}</h1>
        </div>
    </section>

    <div class="pd-container">

        {{-- ── ALERTS ── --}}
        @if(session('success'))
            <div class="pd-alert pd-alert-success" style="margin-top:20px;">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="pd-alert pd-alert-danger" style="margin-top:20px;">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ── GALLERY ── --}}
        @php
            $allImages = $property->images;
            $coverImage = $allImages->first()?->image_path ?? $property->photo ?? 'assets/img/project-1.jpg';
            $thumbImages = $allImages->count() > 1 ? $allImages->slice(1) : collect();
        @endphp
        <section class="pd-gallery-section">
            <div class="pd-gallery-wrap">
                <div class="pd-gallery-main">
                    <img src="{{ asset($coverImage) }}" alt="{{ $property->title }}">
                    <a href="{{ asset($coverImage) }}" data-fslightbox="property-gallery" class="pd-lightbox-link">
                        <div class="pd-zoom-icon"><i class="fa-solid fa-expand"></i></div>
                    </a>
                    <div class="pd-gallery-status {{ strtolower($property->type) === 'rent' ? 'for-rent' : 'for-sale' }}">
                        <i class="fa-solid fa-tag"></i>
                        {{ ucfirst($property->type ?: 'Sale') }}
                    </div>
                    @if($allImages->count() > 0)
                        <div style="position:absolute; bottom:12px; left:12px; background:rgba(0,0,0,0.6); color:#fff; padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600;">
                            <i class="fa-solid fa-images" style="margin-right:4px;"></i> {{ $allImages->count() }} Photo{{ $allImages->count() > 1 ? 's' : '' }}
                        </div>
                    @endif
                    <div class="pd-gallery-agent-badge">
                        <img src="{{ asset(optional($property->agent)->avatar ?: 'assets/img/reviewer-img-3.png') }}" alt="Agent">
                        <div class="info">
                            <span class="name">{{ optional($property->agent)->name ?: 'Listing Agent' }}</span>
                            <span class="role">Property Agent</span>
                        </div>
                    </div>
                </div>
                <div class="pd-gallery-thumbs">
                    @if($thumbImages->count() > 0)
                        @foreach($thumbImages->take(3) as $thumb)
                            <div class="pd-gallery-thumb">
                                <a href="{{ asset($thumb->image_path) }}" data-fslightbox="property-gallery" class="pd-lightbox-link">
                                    <img src="{{ asset($thumb->image_path) }}" alt="Property Photo">
                                    <div class="pd-zoom-icon"><i class="fa-solid fa-expand"></i></div>
                                    @if($loop->last && $allImages->count() > 4)
                                        <div class="pd-gallery-thumb-overlay">
                                            <i class="fa-solid fa-images" style="margin-right:6px;"></i> View All ({{ $allImages->count() }})
                                        </div>
                                    @endif
                                </a>
                            </div>
                        @endforeach
                    @else
                        {{-- Fallback placeholder thumbnails when no extra images --}}
                        <div class="pd-gallery-thumb">
                            <a href="{{ asset($coverImage) }}" data-fslightbox="property-gallery" class="pd-lightbox-link">
                                <img src="{{ asset($coverImage) }}" alt="Thumbnail">
                                <div class="pd-zoom-icon"><i class="fa-solid fa-expand"></i></div>
                            </a>
                        </div>
                    @endif
                </div>
                {{-- Hidden lightbox links for images beyond the visible 4 --}}
                @foreach($allImages->slice(4) as $hidden)
                    <a href="{{ asset($hidden->image_path) }}" data-fslightbox="property-gallery" style="display:none;"></a>
                @endforeach
            </div>
        </section>

        {{-- ── PROPERTY HEADER ── --}}
        <div class="pd-prop-header">
            <div class="pd-prop-title-area">
                <h2 class="pd-prop-title">{{ $property->title }}</h2>
                <div class="pd-prop-location">
                    <i class="fa-solid fa-location-dot"></i>
                    {{ $property->location ?: 'Location unavailable' }}
                </div>
            </div>
            <div class="pd-prop-price-area">
                <div class="pd-prop-price">${{ number_format($property->price, 2) }}</div>
                <div class="pd-prop-actions">
                    @auth
                        @if(auth()->user()->role === 'user')
                            <form action="{{ route('properties.favorite.toggle', $property) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="pd-btn {{ $isFavorited ? 'pd-btn-outline' : 'pd-btn-primary' }} pd-btn-sm">
                                    <i class="fa-{{ $isFavorited ? 'solid' : 'regular' }} fa-heart"></i>
                                    {{ $isFavorited ? 'Saved' : 'Save' }}
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('customer.login') }}" class="pd-btn pd-btn-outline pd-btn-sm">
                            <i class="fa-regular fa-heart"></i> Save
                        </a>
                    @endauth
                    <div class="pd-share-links">
                        <a href="#" class="pd-share-link"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="pd-share-link"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="pd-share-link"><i class="fa-solid fa-share-nodes"></i></a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── OVERVIEW BAR ── --}}
        <div class="pd-overview-bar wow animate__fadeInUp">
            <div class="pd-overview-stat">
                <div class="icon"><i class="fa-solid fa-bed"></i></div>
                <span class="label">Bedrooms</span>
                <span class="val">{{ $property->bedrooms ?: 'N/A' }}</span>
            </div>
            <div class="pd-overview-stat">
                <div class="icon"><i class="fa-solid fa-bath"></i></div>
                <span class="label">Bathrooms</span>
                <span class="val">{{ $property->bathrooms ?: 'N/A' }}</span>
            </div>
            <div class="pd-overview-stat">
                <div class="icon"><i class="fa-solid fa-vector-square"></i></div>
                <span class="label">Area</span>
                <span class="val">{{ $property->area ?: 'N/A' }} Sqft</span>
            </div>
            <div class="pd-overview-stat">
                <div class="icon"><i class="fa-solid fa-home"></i></div>
                <span class="label">Type</span>
                <span class="val">{{ ucfirst($property->type ?: 'N/A') }}</span>
            </div>
            <div class="pd-overview-stat">
                <div class="icon"><i class="fa-solid fa-calendar-check"></i></div>
                <span class="label">Status</span>
                <span class="val">{{ ucfirst($property->status ?: 'N/A') }}</span>
            </div>
        </div>

        {{-- ── MAIN LAYOUT ── --}}
        <div class="pd-layout">

            {{-- LEFT COLUMN --}}
            <div class="pd-main-col">

                {{-- Property Facts / Address Tabs --}}
                <div class="pd-card wow animate__fadeInUp">
                    <div class="pd-tabs-nav">
                        <button class="pd-tab-btn active" onclick="pdSwitchTab(event, 'tab-facts')">
                            <i class="fa-solid fa-list-ul" style="margin-right:6px;"></i> Property Facts
                        </button>
                        <button class="pd-tab-btn" onclick="pdSwitchTab(event, 'tab-address')">
                            <i class="fa-solid fa-location-dot" style="margin-right:6px;"></i> Address
                        </button>
                    </div>

                    {{-- Facts Tab --}}
                    <div class="pd-tab-pane active" id="tab-facts">
                        <table class="pd-facts-table">
                            <tr>
                                <td><i class="fa-solid fa-tag" style="margin-right:8px; color:var(--pd-primary);"></i> Property ID</td>
                                <td>#{{ $property->id }}</td>
                            </tr>
                            <tr>
                                <td><i class="fa-solid fa-home" style="margin-right:8px; color:var(--pd-primary);"></i> Property Type</td>
                                <td>{{ ucfirst($property->type ?: 'N/A') }}</td>
                            </tr>

                            <tr>
                                <td><i class="fa-solid fa-dollar-sign" style="margin-right:8px; color:var(--pd-primary);"></i> Price</td>
                                <td>${{ number_format($property->price, 2) }}</td>
                            </tr>
                            <tr>
                                <td><i class="fa-solid fa-bed" style="margin-right:8px; color:var(--pd-primary);"></i> Bedrooms</td>
                                <td>{{ $property->bedrooms ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><i class="fa-solid fa-bath" style="margin-right:8px; color:var(--pd-primary);"></i> Bathrooms</td>
                                <td>{{ $property->bathrooms ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><i class="fa-solid fa-vector-square" style="margin-right:8px; color:var(--pd-primary);"></i> Area (Sqft)</td>
                                <td>{{ $property->area ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><i class="fa-solid fa-location-dot" style="margin-right:8px; color:var(--pd-primary);"></i> Location</td>
                                <td>{{ $property->location ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><i class="fa-solid fa-circle-info" style="margin-right:8px; color:var(--pd-primary);"></i> Status</td>
                                <td>
                                    <span style="display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700;
                                        background:{{ $property->status === 'approved' ? '#ecfdf5' : ($property->status === 'pending' ? '#fffbeb' : '#fef2f2') }};
                                        color:{{ $property->status === 'approved' ? '#065f46' : ($property->status === 'pending' ? '#92400e' : '#991b1b') }};">
                                        <i class="fa-solid fa-circle" style="font-size:6px;"></i>
                                        {{ ucfirst($property->status ?: 'N/A') }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>

                    {{-- Address Tab --}}
                    <div class="pd-tab-pane" id="tab-address">
                        <div class="pd-address-grid">
                            <div class="pd-address-item">
                                <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
                                <div>
                                    <span class="lbl">Location</span>
                                    <span class="val">{{ $property->location ?: 'N/A' }}</span>
                                </div>
                            </div>
                            @if($property->latitude && $property->longitude)
                            <div class="pd-address-item">
                                <div class="icon"><i class="fa-solid fa-map-pin"></i></div>
                                <div>
                                    <span class="lbl">Coordinates</span>
                                    <span class="val">{{ $property->latitude }}, {{ $property->longitude }}</span>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Property Video --}}
                @if($property->video_link)
                @php
                    $embedUrl = null;
                    if (preg_match('/[\?\&]v=([^\?\&]+)/', $property->video_link, $matches)) {
                        $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                    } elseif (preg_match('/youtu\.be\/([^\?\&]+)/', $property->video_link, $matches)) {
                        $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                    } else {
                        $embedUrl = str_replace('watch?v=', 'embed/', $property->video_link);
                    }
                @endphp
                <div class="pd-card wow animate__fadeInUp">
                    <div class="pd-card-header">
                        <div class="pd-card-icon"><i class="fa-brands fa-youtube" style="color: #ff0000;"></i></div>
                        <h3 class="pd-card-title">Property Video</h3>
                    </div>
                    <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 12px;">
                        <iframe src="{{ $embedUrl }}" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;" allowfullscreen></iframe>
                    </div>
                </div>
                @endif

                {{-- Floor Plan --}}
                <div class="pd-card wow animate__fadeInUp">
                    <div class="pd-card-header">
                        <div class="pd-card-icon"><i class="fa-solid fa-ruler-combined"></i></div>
                        <h3 class="pd-card-title">Floor Plan</h3>
                    </div>
                    <div class="pd-floor-plan-img">
                        <img src="{{ asset('assets/img/floor-plan-img.png') }}" alt="Floor Plan">
                    </div>
                </div>

                {{-- Description --}}
                <div class="pd-card wow animate__fadeInUp">
                    <div class="pd-card-header">
                        <div class="pd-card-icon"><i class="fa-solid fa-file-lines"></i></div>
                        <h3 class="pd-card-title">Description</h3>
                    </div>
                    <div class="pd-description">
                        @if($property->description)
                            <p>{{ $property->description }}</p>
                        @else
                            <p>
                                {{ $property->title }} is listed for
                                {{ strtolower($property->type ?: 'listing') }}. It includes {{ $property->bedrooms ?: 'N/A' }} bedrooms,
                                {{ $property->bathrooms ?: 'N/A' }} bathrooms, and approximately {{ $property->area ?: 'N/A' }} square feet
                                of space. The property is located in {{ $property->location ?: 'an unspecified area' }} and is managed by
                                {{ optional($property->agent)->name ?: 'an assigned agent' }}.
                            </p>
                            <p>
                                This property offers a perfect blend of comfort and convenience.
                                With {{ $property->bedrooms ?: 'multiple' }} spacious bedrooms
                                and {{ $property->bathrooms ?: 'multiple' }} modern bathrooms, every detail has been carefully designed
                                to provide the ultimate living experience.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Location Map --}}
                <div class="pd-card wow animate__fadeInUp">
                    <div class="pd-card-header">
                        <div class="pd-card-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                        <h3 class="pd-card-title">Location Map</h3>
                    </div>
                    <div class="pd-map-container" id="propertyMap">
                        <div class="pd-map-loading" id="mapLoading">
                            <div class="pd-map-spinner"></div>
                            <span>Loading map...</span>
                        </div>
                    </div>
                    <div class="pd-map-address-bar">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>{{ $property->location ?: 'Address not available' }}</span>
                        <a href="https://www.google.com/maps/search/{{ urlencode($property->location ?: '') }}" target="_blank" rel="noopener">
                            Open in Google Maps <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:11px;"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- ── RIGHT SIDEBAR ── --}}
            <aside class="pd-sidebar">

                {{-- Inquiry Form --}}
                <div class="pd-card wow animate__fadeInUp">
                    <div class="pd-card-header" style="border-bottom-color: var(--pd-primary); flex-direction: column; text-align: center;">
                        <span style="color: var(--pd-primary); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em;">Inquire About</span>
                        <h3 class="pd-card-title" style="font-size: 18px;">{{ $property->title }}</h3>
                    </div>

                    <form action="{{ route('properties.inquiry.store', $property) }}" method="POST">
                        @csrf
                        <div class="pd-form-group">
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="Full Name" required class="pd-form-control">
                        </div>
                        <div class="pd-form-group">
                            <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="Phone Number" class="pd-form-control">
                        </div>
                        <div class="pd-form-group">
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="Email Address" required class="pd-form-control">
                        </div>
                        <div class="pd-form-group">
                            <textarea name="message" placeholder="I am interested in this property..." required class="pd-form-control">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="pd-btn pd-btn-primary" style="width:100%;">
                            <i class="fa-solid fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>

                {{-- Agent Card --}}
                <div class="pd-card wow animate__fadeInUp">
                    <div class="pd-agent-card-top">
                        <img src="{{ asset(optional($property->agent)->avatar ?: 'assets/img/reviewer-img-3.png') }}" alt="Agent" class="pd-agent-avatar">
                        <h4 class="pd-agent-name">{{ optional($property->agent)->name ?: 'Listing Agent' }}</h4>
                        <div class="pd-agent-role">Property Agent</div>
                    </div>

                    <div class="pd-agent-contacts">
                        @if(optional($property->agent)->phone)
                            <a href="tel:{{ optional($property->agent)->phone }}" class="pd-agent-contact-link">
                                <i class="fa-solid fa-phone"></i>
                                {{ optional($property->agent)->phone }}
                            </a>
                        @endif
                        @if(optional($property->agent)->email)
                            <a href="mailto:{{ optional($property->agent)->email }}" class="pd-agent-contact-link">
                                <i class="fa-solid fa-envelope"></i>
                                {{ optional($property->agent)->email }}
                            </a>
                        @endif
                    </div>

                    @if($property->agent_id)
                        <a href="{{ route('agent.show', $property->agent_id) }}" class="pd-btn pd-btn-outline" style="width:100%;">
                            <i class="fa-solid fa-user"></i> View Profile
                        </a>
                    @endif
                </div>

                {{-- Property Landmarks --}}
                <div class="pd-card wow animate__fadeInUp">
                    <div class="pd-card-header">
                        <div class="pd-card-icon"><i class="fa-solid fa-map-pin"></i></div>
                        <h3 class="pd-card-title">Nearby Landmarks</h3>
                    </div>
                    <ul class="pd-landmarks-list">
                        <li>
                            <i class="fa-solid fa-graduation-cap"></i>
                            <div>
                                <strong>Schools</strong>
                                <div style="font-size:12px;">2 within 1 mile</div>
                            </div>
                        </li>
                        <li>
                            <i class="fa-solid fa-hospital"></i>
                            <div>
                                <strong>Hospital</strong>
                                <div style="font-size:12px;">0.5 miles away</div>
                            </div>
                        </li>
                        <li>
                            <i class="fa-solid fa-cart-shopping"></i>
                            <div>
                                <strong>Shopping Mall</strong>
                                <div style="font-size:12px;">0.8 miles away</div>
                            </div>
                        </li>
                        <li>
                            <i class="fa-solid fa-train"></i>
                            <div>
                                <strong>Metro Station</strong>
                                <div style="font-size:12px;">0.3 miles away</div>
                            </div>
                        </li>
                        <li>
                            <i class="fa-solid fa-tree"></i>
                            <div>
                                <strong>Park & Recreation</strong>
                                <div style="font-size:12px;">0.2 miles away</div>
                            </div>
                        </li>
                    </ul>
                </div>

            </aside>
        </div>
    </div>

    {{-- ── SIMILAR PROPERTIES ── --}}
    @if($similarProperties->isNotEmpty())
        <section class="pd-similar-section">
            <div class="pd-container">
                <div class="pd-similar-header wow animate__fadeInUp">
                    <span class="kicker">Similar Listings</span>
                    <h2>Related Properties</h2>
                </div>
                <div class="pd-similar-grid">
                    @foreach($similarProperties as $sim)
                        <article class="pd-sim-card wow animate__fadeInUp">
                            <div class="pd-sim-img">
                                <img src="{{ asset($sim->photo ? $sim->photo : 'assets/img/project-1.jpg') }}" alt="{{ $sim->title }}">
                            </div>
                            <div class="pd-sim-body">
                                <h4>{{ $sim->title }}</h4>
                                <div class="loc">
                                    <i class="fa-solid fa-location-dot"></i>
                                    {{ $sim->location ?: 'N/A' }}
                                </div>
                            </div>
                            <div class="pd-sim-footer">
                                <span class="pd-sim-price">${{ number_format($sim->price, 2) }}</span>
                                <a href="{{ route('properties.detail', $sim) }}" class="pd-btn pd-btn-primary pd-btn-sm">
                                    View Details <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ── CTA BANNER ── --}}
    <section class="pd-cta-banner">
        <div class="pd-container">
            <div class="pd-cta-inner">
                <div class="pd-cta-text">
                    <h3>Looking To Sell Or Rent Your Property?</h3>
                    <p>We help you reach over 100,000+ potential buyers and tenants every month.</p>
                </div>
                <a href="{{ route('contact.index') }}" class="pd-btn-white">
                    Contact Us <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>


</main>
@endsection

@section('scripts')
<script>
    // Tab Switching
    function pdSwitchTab(e, tabId) {
        document.querySelectorAll('.pd-tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.pd-tab-pane').forEach(pane => pane.classList.remove('active'));
        e.currentTarget.classList.add('active');
        document.getElementById(tabId).classList.add('active');
    }

    // Refresh fslightbox after DOM is ready (it's loaded in master layout)
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof refreshFsLightbox === 'function') {
            refreshFsLightbox();
        }
    });
    // ── LEAFLET MAP ──
    document.addEventListener('DOMContentLoaded', function() {
        @php
            $mapAddress = $property->location;
            $mapName = $property->title;
        @endphp
        const address = {!! json_encode($mapAddress) !!};
        const propertyName = {!! json_encode($mapName) !!};
        const mapEl = document.getElementById('propertyMap');
        const loadingEl = document.getElementById('mapLoading');

        if (!mapEl || !address) {
            if (loadingEl) {
                loadingEl.innerHTML = '<i class="fa-solid fa-map-location-dot" style="font-size:32px;color:var(--pd-border);"></i><span>Location not available</span>';
            }
            return;
        }

        // Load Leaflet JS dynamically
        const script = document.createElement('script');
        script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
        script.onload = function() {
            // Geocode the address using Nominatim (free)
            fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(address) + '&limit=1')
                .then(r => r.json())
                .then(data => {
                    let lat, lng;

                    if (data && data.length > 0) {
                        lat = parseFloat(data[0].lat);
                        lng = parseFloat(data[0].lon);
                    } else {
                        // Default: center of the world if geocoding fails
                        lat = 11.5564;
                        lng = 104.9282;
                    }

                    // Hide loading
                    if (loadingEl) loadingEl.classList.add('hidden');

                    // Initialize map
                    const map = L.map('propertyMap', {
                        scrollWheelZoom: false
                    }).setView([lat, lng], 15);

                    // Add tile layer
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                        maxZoom: 19
                    }).addTo(map);

                    // Custom marker icon
                    const markerIcon = L.divIcon({
                        className: 'pd-custom-marker',
                        html: '<div style="width:44px;height:44px;border-radius:50%;background:var(--pd-primary);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;box-shadow:0 4px 16px rgba(59,95,226,0.45);border:3px solid #fff;"><i class="fa-solid fa-home"></i></div>',
                        iconSize: [44, 44],
                        iconAnchor: [22, 44],
                        popupAnchor: [0, -48]
                    });

                    // Add marker
                    L.marker([lat, lng], { icon: markerIcon })
                        .addTo(map)
                        .bindPopup('<div style="text-align:center;padding:6px;"><strong style="font-size:15px;">' + propertyName + '</strong><br><span style="font-size:12px;color:#666;">' + address + '</span></div>')
                        .openPopup();

                    // Fix map tiles not loading properly
                    setTimeout(() => map.invalidateSize(), 300);
                })
                .catch(() => {
                    if (loadingEl) {
                        loadingEl.innerHTML = '<i class="fa-solid fa-triangle-exclamation" style="font-size:28px;color:var(--pd-warning);"></i><span>Could not load map</span>';
                    }
                });
        };
        document.head.appendChild(script);
    });
</script>
@endsection
