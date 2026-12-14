<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .container { padding: 0 20px; }
    .benefits-grid,
    .special-grid,
    .cases-grid,
    .steps-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .hero-grid {
        grid-template-columns: 1fr;
    }
    .footer-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .steps-grid:before {
        display: none;
    }
    .hero h1 {
        font-size: 2.8rem;
    }
}

@media (max-width: 1280px) {
    .burger-menu {
        display: flex;
    }
}

@media (max-width: 992px) {
    .reviews-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .hero {
        padding: 140px 0 60px;
    }
    .hero h1 {
        font-size: 2rem;
    }
    .hero-features {
        flex-direction: column;
        gap: 15px;
    }
    .hero-buttons {
        flex-direction: column;
    }
    .form-grid {
        grid-template-columns: 1fr;
    }
    .photo-upload-group {
        grid-column: span 1;
    }
    .benefits-grid,
    .special-grid,
    .cases-grid,
    .reviews-grid,
    .steps-grid,
    .contacts-grid,
    .footer-grid {
        grid-template-columns: 1fr;
    }
    .section {
        padding: 60px 0;
    }
    .section-title {
        font-size: 1.8rem;
    }
    .contacts-grid {
        gap: 30px;
    }
    .contact-item {
        align-items: flex-start;
    }
    .contact-text strong {
        font-size: 1.1rem;
    }
    .contacts-map iframe {
        height: 350px;
    }
    .footer-phone {
        font-size: 1.5rem;
    }
    .modal-content {
        padding: 30px 20px;
    }
    .modal-content h3 {
        font-size: 1.5rem;
    }
}

@media (max-width: 480px) {
    .logo-img { width: 176px; height: 44px; }
    .container {
        padding: 0 15px;
    }
    .hero h1 {
        font-size: 1.6rem;
    }
    .hero-subtitle {
        font-size: 1rem;
    }
    .hero-stats {
        flex-wrap: wrap;
        justify-content: space-between;
    }
    .hero-stat-number {
        font-size: 1.6rem;
    }
    .hero-stat-label {
        font-size: 0.8rem;
    }
    .form-card {
        padding: 25px 20px;
    }
    .photo-gallery {
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }
    .photo-thumb .remove-photo-small {
        opacity: 1;
        width: 36px;
        height: 36px;
    }
    .contacts-info h2 {
        font-size: 1.5rem;
    }
    .contact-icon {
        width: 45px;
        height: 45px;
        font-size: 1.1rem;
    }
    .contact-text {
        font-size: 0.95rem;
    }
    .contact-text strong {
        font-size: 1rem !important;
    }
    .contacts-map iframe {
        height: 300px;
        border-radius: 15px;
    }
    .footer-phone {
        font-size: 1.3rem !important;
    }
    .social-icon {
        width: 40px;
        height: 40px;
        font-size: 1.1rem;
    }
}

@media (max-width: 360px) {
    .logo-img { width: 164px; height: 41px; }
    .contacts-map iframe {
        height: 250px;
    }
    .footer-phone {
        font-size: 1.1rem !important;
    }
    .contact-text strong {
        font-size: 0.9rem !important;
    }

}

.nav-links {
    display: flex;
    align-items: center;
    gap: 20px;
}

.nav-link {
    color: white;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    position: relative;
    white-space: nowrap;
}

.header-phone {
    font-size: 1.3rem;
    font-weight: 800;
    color: white;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: .45em;
    letter-spacing: 0.5px;
    transition: color 0.3s ease, transform 0.3s ease;
    white-space: nowrap;
}

.header-phone-icon {
    flex: 0 0 1em;
    width: 1em;
    color: inherit;
    font-size: 1.1em;
    line-height: 1;
}

.phone-number {
    display: inline-block;
}

@media (max-width: 1300px) {
    .nav-links {
        gap: 15px;
    }

    .nav-link {
        font-size: 0.85rem;
    }

    .header-phone {
        font-size: 1.2rem;
    }
}

@media (max-width: 1150px) {
    .header-wrapper {
        flex-wrap: wrap;
    }

    .nav-menu {
        order: 3;
        width: 100%;
        margin-top: 15px;
        justify-content: space-between;
    }

    .nav-links {
        justify-content: flex-start;
        flex-wrap: wrap;
    }

    .header-phone-block {
        align-items: flex-end;
    }
}

@media (max-width: 1280px) {
    .nav-menu {
        position: fixed;
        top: var(--header-height, 80px);
        right: -100%;
        width: 85%;
        max-width: 260px;
        height: calc(100vh - var(--header-height, 80px));
        height: calc(100dvh - var(--header-height, 80px));
        background: #1a1a1a;
        flex-direction: column;
        align-items: flex-start;
        padding: 40px 16px;
        gap: 30px;
        transition: right 0.4s ease;
        box-shadow: -5px 0 30px rgba(0,0,0,0.3);
        z-index: 999;
        border-left: 3px solid var(--red);
        margin-top: 0;
    }

    .nav-menu.active {
        right: 0;
        animation: slideInRight 0.4s ease;
    }

    .nav-links {
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
        gap: 20px;
    }

    .nav-link {
        font-size: 1.1rem;
        white-space: normal;
        max-width: 100%;
        text-align: left;
    }

    .header-phone-block {
        align-items: flex-start;
        width: 100%;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,0.1);
    }

    .header-phone {
        font-size: 1.2rem;
        white-space: normal;
        word-break: break-word;
    }
}

@media (max-width: 480px) {
    .header-phone {
        font-size: 1.1rem;
    }

    .phone-number {
        font-size: 1.1rem;
    }
}

/* ============================================ */
/* ОБЛАКО ТЕГОВ МЕТРО */
/* ============================================ */
.metro-tags-section {
    background: linear-gradient(135deg, #0d0d0d, #1a1a1a);
    padding: 40px 0 30px;
    border-top: 3px solid #e53e3e;
    border-bottom: 1px solid #333;
}

.metro-tags-wrapper {
    text-align: center;
}

.metro-tags-title {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    min-height: 44px;
    margin-bottom: 0;
    flex-wrap: wrap;
    list-style: none;
    cursor: pointer;
}

.metro-tags-title::-webkit-details-marker {
    display: none;
}

.metro-tags-title:focus-visible {
    outline: 2px solid var(--red);
    outline-offset: 8px;
    border-radius: 4px;
}

.metro-tags-wrapper[open] .metro-tags-title {
    margin-bottom: 25px;
}

.metro-tags-title i {
    font-size: 2rem;
    color: #e53e3e;
    animation: pulse 2s infinite;
}

.metro-tags-label {
    font-size: 1.6rem;
    font-weight: 700;
    color: white;
    letter-spacing: 0.5px;
}

.metro-tags-label:after {
    content: '';
    display: block;
    width: 60px;
    height: 3px;
    background: #e53e3e;
    margin: 8px auto 0;
}

.metro-tags-toggle {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    width: 100%;
    color: #cbd5e1;
    font-size: 0.9rem;
}

.metro-tags-toggle:before {
    content: 'Показать районы';
}

.metro-tags-toggle:after {
    content: '';
    width: 8px;
    height: 8px;
    border-right: 2px solid currentColor;
    border-bottom: 2px solid currentColor;
    transform: translateY(-2px) rotate(45deg);
}

.metro-tags-wrapper[open] .metro-tags-toggle:before {
    content: 'Скрыть районы';
}

.metro-tags-wrapper[open] .metro-tags-toggle:after {
    transform: translateY(2px) rotate(225deg);
}

.metro-tags-cloud {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    gap: 10px 16px;
    padding: 10px 0;
}

.metro-tag {
    display: inline-block;
    color: #cbd5e1;
    text-decoration: none;
    font-weight: 500;
    padding: 6px 16px;
    border-radius: 25px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.06);
    transition: all 0.3s ease;
    white-space: nowrap;
    letter-spacing: 0.3px;
    font-family: 'Montserrat', sans-serif;
}

.metro-tag:hover {
    color: white;
    background: #e53e3e;
    border-color: #e53e3e;
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 8px 25px rgba(229,62,62,0.3);
}

.metro-tag.active {
    background: #e53e3e;
    color: white;
    border-color: #e53e3e;
    box-shadow: 0 8px 25px rgba(229,62,62,0.3);
}

.metro-tag.tag-sm { font-size: 0.75rem; padding: 4px 12px; }
.metro-tag.tag-md { font-size: 0.85rem; padding: 6px 16px; }
.metro-tag.tag-lg { font-size: 0.95rem; padding: 8px 20px; font-weight: 600; }
.metro-tag.tag-xl { font-size: 1.05rem; padding: 10px 24px; font-weight: 700; }

@media (max-width: 768px) {
    .metro-tags-label { font-size: 1.2rem; }
    .metro-tags-title i { font-size: 1.5rem; }
    .metro-tags-cloud { gap: 8px 12px; }
    .metro-tag { font-size: 0.7rem !important; padding: 4px 12px !important; white-space: normal; word-break: break-word; }
    .metro-tag.tag-xl { font-size: 0.8rem !important; padding: 5px 14px !important; }
    .metro-tag.tag-lg { font-size: 0.75rem !important; padding: 4px 12px !important; }
}

@media (max-width: 480px) {
    .metro-tags-section { padding: 25px 0 20px; }
    .metro-tags-label { font-size: 1rem; }
    .metro-tags-cloud { gap: 6px 10px; }
    .metro-tag { font-size: 0.6rem !important; padding: 3px 10px !important; border-radius: 20px; }
}

/* Стили для SEO-текста */
.station-seo-content {
    color: #1a1a1a;
    line-height: 1.8;
}

.station-seo-content h2 {
    font-size: 1.8rem;
    margin-bottom: 20px;
    color: #1a1a1a;
}

.station-seo-content h3 {
    font-size: 1.4rem;
    margin: 30px 0 15px;
    color: #1a1a1a;
}

.station-seo-content h4 {
    font-size: 1.1rem;
    margin: 20px 0 10px;
    color: #1a1a1a;
}

.station-seo-content p {
    margin-bottom: 15px;
    color: #4a5568;
}

.station-seo-content ul, .station-seo-content ol {
    margin: 15px 0 20px 25px;
}

.station-seo-content ul li, .station-seo-content ol li {
    margin-bottom: 8px;
    color: #4a5568;
}

.station-seo-content a {
    color: #e53e3e;
    text-decoration: none;
}

.station-seo-content a:hover {
    text-decoration: underline;
}

.station-seo-content strong {
    color: #1a1a1a;
}
.hot-lead { padding: 30px 0; background: var(--light); }
.hot-lead-box { display: flex; align-items: center; justify-content: space-between; gap: 24px; flex-wrap: wrap;
    background: #fff; border: 2px solid var(--red); border-radius: 16px; padding: 24px 30px; box-shadow: 0 8px 30px rgba(229,62,62,.15); }
.hot-lead-badge { display: inline-block; background: var(--red-dark); color: #fff; border-radius: 20px; padding: 4px 14px; font-size: .85rem; font-weight: 700; margin-bottom: 8px; }
.hot-lead-text h2 { font-size: 1.4rem; margin-bottom: 6px; }
.hot-lead-text h2 b { color: var(--red); font-size: 1.8rem; }
.hot-lead-text p { color: var(--gray); }
.vslider {
    --video-max-height: min(600px, calc(80vh - var(--header-height, 80px)));
    position: relative;
    min-width: 0;
    width: 100%;
    max-width: calc(var(--video-max-height) * 2.25 + 60px);
    margin-inline: auto;
}
@supports (height: 1svh) {
    .vslider { --video-max-height: min(600px, calc(80svh - var(--header-height, 80px))); }
}
.vslider-track { position: relative; display: flex; gap: 20px; overflow-x: auto; scroll-snap-type: x mandatory; scroll-behavior: smooth; scrollbar-width: none; }
.vslider-track::-webkit-scrollbar { display: none; }
.vslide { position: relative; flex: 0 0 calc((100% - 60px) / 4); min-width: 0; scroll-snap-align: start; border-radius: 16px; overflow: hidden; background: #000; aspect-ratio: 9/16; }
.vslide video { display: block; width: 100%; height: 100%; object-fit: contain; }
.video-loop-edge { display: none; pointer-events: none; }
.video-loop-edge img { display: block; width: 100%; height: 100%; object-fit: contain; }
.vslide video::-webkit-media-controls-overlay-play-button { display: none; }
.video-start { position: absolute; inset: 0; z-index: 1; display: block; border: 0; border-radius: inherit; background: transparent; cursor: pointer; }
.vslide video:not([controls]) + .video-start:not([hidden])::before { content: ""; position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); width: 58px; height: 58px; border: 2px solid rgba(255,255,255,.9); border-radius: 50%; background: rgba(0,0,0,.62); box-shadow: 0 4px 16px rgba(0,0,0,.28); pointer-events: none; }
.vslide video:not([controls]) + .video-start:not([hidden])::after { content: ""; position: absolute; left: 50%; top: 50%; transform: translate(-38%, -50%); border-top: 11px solid transparent; border-bottom: 11px solid transparent; border-left: 18px solid #fff; pointer-events: none; }
.video-start[hidden] { display: none; }
.video-start:focus-visible, .vslide video:focus-visible { outline: 3px solid var(--red); outline-offset: -5px; }
.vslider-controls { z-index: 3; position: absolute; inset: 0; display: flex; justify-content: space-between; align-items: center; pointer-events: none; }
.vslider-controls[hidden] { display: none; }
.vslider-arrow { pointer-events: auto; flex-shrink: 0; box-shadow: 0 4px 16px rgba(0,0,0,.2); display: inline-flex; align-items: center; justify-content: center; font-size: 30px; line-height: 1; padding: 0 0 4px; width: 48px; height: 48px; border-radius: 50%; border: 0; background: var(--red); color: #fff; cursor: pointer; }
.vslider-arrow:disabled { visibility: hidden; cursor: default; }
.vslider-arrow:focus-visible, .vslider-track:focus-visible { outline: 3px solid var(--red); outline-offset: 4px; }
.vslider-arrow.left { transform: translateX(-50%); }
.vslider-arrow.right { transform: translateX(50%); }
@media (max-width: 1300px) {
    .vslider-controls { padding: 0 8px; }
    .vslider-arrow.left, .vslider-arrow.right { transform: none; }
}
@media (max-width: 600px) { .vslider-arrow { width: 44px; height: 44px; font-size: 28px; } }
@media (max-width: 992px) {
    .vslider { max-width: calc(var(--video-max-height) * 1.2375 + 40px); }
    .vslide { flex-basis: calc((100% - 40px) / 2.2); }
}
@media (max-width: 600px) {
    .vslider { max-width: calc(var(--video-max-height) * .72115); }
    .vslider-track { gap: 12px; padding-inline: 11%; }
    .vslide { flex-basis: 100%; scroll-snap-align: center; }
    .video-loop-edge { display: block; }
}
.video-feedback[hidden] { display: none; }
.video-feedback {
    position: absolute; left: 12px; right: 12px; bottom: 64px; z-index: 2;
    padding: 8px 12px; border-radius: 8px; background: rgba(0,0,0,.85);
    color: white; font-size: .85rem; line-height: 1.4; pointer-events: none;
}
@media (max-height: 480px) {
    .vslider-controls { padding: 0; }
    .vslider-arrow.left { transform: translateX(-50%); }
    .vslider-arrow.right { transform: translateX(50%); }
}
.evac-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.evac-grid picture { display: contents; }
.evac-grid picture > source { display: none; }
.evac-grid img { width: 100%; height: 100%; object-fit: cover; border-radius: 16px; }
.evac-grid .evac-main { grid-column: span 2; max-height: 460px; }
.team-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 24px; margin-top: 40px; }
.team-card { min-width: 0; text-align: center; }
.team-card img { width: min(140px, 100%); height: auto; aspect-ratio: 1; border-radius: 50%; object-fit: cover; border: 4px solid var(--red); margin-bottom: 14px; }
.team-card h3 { font-size: 1.1rem; margin-bottom: 4px; }
.team-card p { color: var(--gray); font-size: .95rem; }
@media (max-width: 768px) {
    .team-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .hot-lead-box { padding: 20px; text-align: center; justify-content: center; }
}
.messenger-widget {
    --messenger-bottom: calc(28px + env(safe-area-inset-bottom, 0px));
    --messenger-edge: 30px;
    --messenger-size: 64px; --messenger-link-size: 52px; --messenger-icon-size: 44px;
    --messenger-radius: 104px; --messenger-rise: 104px;
    --messenger-diagonal-x: 74px; --messenger-diagonal-y: 74px;
    position: fixed; right: var(--messenger-edge); bottom: var(--messenger-bottom); z-index: 999;
    width: var(--messenger-size); height: var(--messenger-size);
}
.messenger-widget-toggle {
    position: absolute; top: 0; right: 0; z-index: 2;
    display: inline-flex; align-items: center; justify-content: center;
    width: var(--messenger-size);
    height: 100%; padding: 0; border: 0; border-radius: 50%;
    background: var(--button-red-bg);
    box-shadow: 0 7px 22px #a51b344d, inset 0 1px 0 #ffb2b259;
    color: white; font: inherit; cursor: pointer;
    transition: box-shadow .2s ease;
}
.messenger-widget-icon {
    position: relative; display: inline-flex; align-items: center; justify-content: center;
    width: var(--messenger-size); height: var(--messenger-size); flex-shrink: 0; border-radius: 50%;
    background: var(--button-red-bg);
    box-shadow: inset 0 0 0 1px #ffb2b273, -4px 0 14px #a51b3429;
}
.messenger-widget-icon svg { display: block; width: 40px; height: 40px; overflow: visible; pointer-events: none; }
.messenger-widget-toggle::after {
    content: ''; position: absolute; inset: 0; z-index: -1;
    border: 2px solid #ff5968; border-radius: inherit;
    opacity: 0; pointer-events: none;
}
.messenger-widget:has(> .messenger-widget-panel[hidden]) > .messenger-widget-toggle:not(:hover):not(:focus-visible)::after {
    animation: messenger-invite-wave 4.8s ease-out infinite;
    animation-play-state: var(--messenger-invite-play-state, running);
}
.messenger-widget:has(> .messenger-widget-panel[hidden]) > .messenger-widget-toggle:not(:hover):not(:focus-visible) .messenger-widget-icon > svg {
    transform-origin: 50% 50%;
    animation: messenger-invite-wiggle 4.8s ease-in-out infinite;
    animation-play-state: var(--messenger-invite-play-state, running);
}
body:has(.modal.active, .phone-zoom-closing, .nav-menu.active, form:focus-within) .messenger-widget {
    --messenger-invite-play-state: paused;
}
@keyframes messenger-invite-wave {
    0% { opacity: 0; transform: scale(1); }
    4% { opacity: .55; }
    25%, 100% { opacity: 0; transform: scale(1.6); }
}
@keyframes messenger-invite-wiggle {
    0%, 4%, 28%, 100% { transform: rotate(0) scale(1); }
    8% { transform: rotate(-8deg) scale(1.06); }
    12% { transform: rotate(8deg) scale(1.06); }
    16% { transform: rotate(-6deg) scale(1.04); }
    20% { transform: rotate(4deg) scale(1.02); }
    24% { transform: rotate(0) scale(1); }
}
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .form-in-view:has(.hero--sell) .messenger-widget { --messenger-invite-play-state: paused; }
}
@media (prefers-reduced-motion: reduce) {
    #messengerWidgetToggle::after,
    #messengerWidgetToggle .messenger-widget-icon > svg { animation: none !important; }
}
.messenger-widget-toggle:hover .messenger-widget-icon { filter: brightness(1.06); }
.messenger-widget-toggle:focus-visible { outline: 3px solid white; outline-offset: 4px; }
.messenger-status-dot {
    position: absolute; top: 3px; right: 3px; width: 13px; height: 13px;
    border: 2px solid white; border-radius: 50%; background: #19cb65;
    box-shadow: 0 1px 5px #06381933;
}
.messenger-typing-dot { transform-box: fill-box; transform-origin: center; animation: messenger-typing 1.5s ease-in-out infinite; }
.messenger-typing-dot:nth-child(2) { animation-delay: .18s; }
.messenger-typing-dot:nth-child(3) { animation-delay: .36s; }
.messenger-cloud-close { display: none; }
.messenger-widget-toggle[aria-expanded="true"] .messenger-status-dot,
.messenger-widget-toggle[aria-expanded="true"] .messenger-chat-bubble,
.messenger-widget-toggle[aria-expanded="true"] .messenger-typing-dots { display: none; }
.messenger-widget-toggle[aria-expanded="true"] .messenger-cloud-close { display: block; }
@keyframes messenger-typing {
    0%, 65%, 100% { opacity: .4; transform: translateY(0); }
    25% { opacity: 1; transform: translateY(-1px); }
}
.messenger-widget-panel {
    position: absolute; bottom: 0; right: 0;
    width: calc(var(--messenger-radius) + var(--messenger-size));
    height: calc(var(--messenger-rise) + var(--messenger-size));
    pointer-events: none;
}
.messenger-widget-panel[hidden] { display: none; }
.messenger-widget-panel::before {
    content: ''; position: absolute;
    right: calc(var(--messenger-size) / 2); bottom: calc(var(--messenger-size) / 2);
    width: var(--messenger-radius); height: var(--messenger-rise);
    border: 2px solid #e53e3e60; border-right: 0; border-bottom: 0;
    border-top-left-radius: 100%;
    opacity: 0; transform: scale(.35); transform-origin: bottom right;
    transition: opacity .22s cubic-bezier(.2, .75, .25, 1), transform .22s cubic-bezier(.2, .75, .25, 1);
}
.messenger-widget-panel .header-messenger {
    position: absolute;
    right: calc((var(--messenger-size) - var(--messenger-link-size)) / 2 + var(--messenger-x));
    bottom: calc((var(--messenger-size) - var(--messenger-link-size)) / 2 + var(--messenger-y));
    width: var(--messenger-link-size); height: var(--messenger-link-size);
    padding: 0; border: 0; border-radius: 50%;
    background: transparent; box-shadow: none;
    pointer-events: none; opacity: 0;
    transform: translate(var(--messenger-x), var(--messenger-y)) scale(.35);
    transition: transform .22s cubic-bezier(.2, .75, .25, 1), opacity .22s cubic-bezier(.2, .75, .25, 1);
}
.messenger-widget-toggle[aria-expanded="true"] ~ .messenger-widget-panel .header-messenger {
    pointer-events: auto; opacity: 1; transform: translate(0, 0) scale(1);
}
.messenger-widget-toggle[aria-expanded="true"] ~ .messenger-widget-panel::before {
    opacity: 1; transform: scale(1);
}
.messenger-widget-panel .header-messenger--telegram { --messenger-x: 0px; --messenger-y: var(--messenger-rise); }
.messenger-widget-panel .header-messenger--whatsapp { --messenger-x: var(--messenger-diagonal-x); --messenger-y: var(--messenger-diagonal-y); }
.messenger-widget-panel .header-messenger--max { --messenger-x: var(--messenger-radius); --messenger-y: 0px; }
.messenger-widget-panel .header-messenger i,
.messenger-widget-panel .header-messenger img,
.messenger-widget-panel .header-messenger svg { width: var(--messenger-icon-size); height: var(--messenger-icon-size); flex-shrink: 0; }
.messenger-widget-panel .header-messenger--whatsapp i { font-size: 29px; }
.messenger-widget-panel .header-messenger:hover { background: transparent; filter: brightness(1.08); }
.messenger-widget-panel .header-messenger:focus-visible { outline: 3px solid var(--red-dark); outline-offset: 3px; }
.messenger-widget:has(.messenger-widget-panel:not([hidden])) {
    bottom: min(var(--messenger-bottom), max(20px, calc(100dvh - var(--header-height, 80px) - var(--messenger-rise) - var(--messenger-size) - 12px)));
}
.messenger-widget.over-hero-actions:has(.messenger-widget-panel[hidden]):not(:focus-within) { visibility: hidden; pointer-events: none; }
body:has(.modal.active) .messenger-widget,
body:has(.nav-menu.active) .messenger-widget,
body:has(form:focus-within) .messenger-widget { visibility: hidden; pointer-events: none; }
body:has(#messengerWidgetLinks:not([hidden])) .back-to-top { visibility: hidden; pointer-events: none; }
@media (max-width: 768px) {
    .messenger-widget {
        --messenger-bottom: calc(20px + env(safe-area-inset-bottom, 0px));
        --messenger-edge: 20px;
        --messenger-size: 60px; --messenger-link-size: 48px; --messenger-icon-size: 40px;
        --messenger-radius: 96px; --messenger-rise: 96px;
        --messenger-diagonal-x: 68px; --messenger-diagonal-y: 68px;
    }
    body.cookie-notice-open:not(.form-in-view) .messenger-widget {
        --messenger-bottom: min(calc(var(--cookie-notice-height, 0px) + 24px + env(safe-area-inset-bottom, 0px)), calc(100dvh - var(--header-height, 80px) - var(--messenger-size) - 12px));
    }
}
@media (max-height: 480px) {
    body.cookie-notice-open:not(.form-in-view) .messenger-widget { z-index: 1300; }
}
@media (max-height: 280px) {
    .messenger-widget {
        --messenger-link-size: 44px; --messenger-icon-size: 36px;
        --messenger-radius: 144px; --messenger-rise: 56px;
        --messenger-diagonal-x: 84px; --messenger-diagonal-y: 40px;
    }
}
@media (prefers-reduced-motion: reduce) {
    .messenger-widget-toggle { transition: none; }
    .messenger-typing-dot { animation: none; }
    .messenger-widget-panel::before, .messenger-widget-panel .header-messenger { transition: none; }
}
.mobile-header-phone { display: none; }
@media (max-width: 1280px) {
    .mobile-header-phone {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        flex-shrink: 0;
        margin-left: auto;
        margin-right: 16px;
        font-size: 1.1rem;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: 0;
        white-space: nowrap;
        color: white;
        text-decoration: none;
    }
    .mobile-header-phone .phone-number { font-size: inherit; white-space: nowrap; }
    .mobile-header-phone:hover { color: var(--red); transform: none; }
    .mobile-header-phone:focus-visible { outline: 2px solid white; outline-offset: 3px; }
    .burger-menu { flex-shrink: 0; }
}
@media (max-width: 768px) {
    .header-brand .logo-img { width: 156px; height: 40px; }
}
@media (max-width: 600px) {
    .header { padding: 10px 0; }
    .header-brand { flex: 1; min-width: 0; }
    .header-brand .logo-wrapper { flex: none; width: 112px; max-width: 100%; min-width: 0; }
    .header-brand .logo-img { width: 100%; height: 32px; }
    .mobile-header-phone { margin-left: 8px; margin-right: 18px; font-size: clamp(.82rem, 3.65vw, 1rem); }
}
@media (max-width: 380px) {
    .header-brand .logo-wrapper { flex: none; width: 100px; max-width: 100%; }
    .header-brand .logo-img { height: 26px; }
    .mobile-header-phone { margin-right: 12px; }
    .burger-menu { width: 26px; }
}

@media (min-width: 1281px) {
    .header-wrapper { gap: 20px; }
    .logo-wrapper { flex-shrink: 0; }
    .nav-menu, .nav-links { gap: 16px; }
    .nav-links { margin-right: 24px; }
}
@media (max-width: 1280px) {
    .nav-menu { overflow-y: auto; justify-content: flex-start; }
    .header-callback { width: 100%; }
}

.hero-form #submitBtn { margin-top: 25px; }
.form-consent { margin-top: 20px; font-size: .85rem; color: #666; text-align: center; }
.hero-form .photo-upload-area .photo-hint {
    font-size: .875rem; font-weight: 400; color: var(--gray); line-height: 1.4; margin-top: 4px;
}
.hero-form .photo-gallery:empty { display: none; margin-top: 0; }
@media (min-width: <?= $phoneHeroDesktopMinWidth ?>px) {
    .hero {
        min-height: 100vh; min-height: 100svh;
        padding: calc(var(--header-height, 90px) + 24px) 0 32px;
        display: flex; align-items: center;
    }
    .hero > .container { width: 100%; }
    .hero-form .form-card { padding: 24px; }
    .hero-form .form-title { margin-bottom: 18px; line-height: 1.3; }
    .hero-form .form-grid { gap: 12px; }
    .hero-form .form-group { margin-bottom: 0; }
    .hero-form .form-group input, .hero-form .form-group select,
    .hero-form .form-group .condition-select-trigger {
        min-height: 50px; padding-block: 10px;
    }
    .hero-form .photo-upload-area { padding: 14px 16px; margin: 0; }
    .hero-form .photo-upload-area:hover { transform: none; }
    .hero-form #submitBtn { margin-top: 16px; min-height: 52px; padding: 12px 20px; }
    .hero-form .form-consent { margin-top: 12px; line-height: 1.4; }
}
@media (min-width: <?= $phoneHeroDesktopMinWidth ?>px) and (max-height: 800px) {
    .hero { padding-top: calc(var(--header-height, 90px) + 16px); padding-bottom: 24px; }
    .hero-content h1 { font-size: 2.8rem; margin-bottom: 18px; }
    .hero-subtitle { font-size: 1.125rem; margin-bottom: 24px; }
    .hero-features { margin-bottom: 24px; }
    .hero-stats { margin-top: 28px; }
    .hero-stat-number { font-size: 2rem; }
}

[id] { scroll-margin-top: calc(var(--header-height, 80px) + 12px); }
.hero-grid > *, .contacts-grid > *, .footer-grid > * { min-width: 0; }
.header-wrapper { flex-wrap: nowrap; }
.modal-content h3 { overflow-wrap: anywhere; }
.hero-buttons .btn { flex-shrink: 0; }
.faq-question { gap: 16px; }
.faq-question i { flex-shrink: 0; }
@media (max-width: 768px) {
    .footer { padding-bottom: 100px; }
}
.section { opacity: 1; transform: none; }
@media (max-width: 1280px) {
    .nav-menu { overflow-y: auto; overscroll-behavior: contain; visibility: hidden; }
    .nav-menu.active { visibility: visible; }
}
/* Shared service navigation and landing-page components. */
.hero-content h1 {
    font-size: clamp(2rem, 3.3vw, 2.8rem); line-height: 1.16;
    text-transform: none; text-wrap: balance; margin-bottom: 18px;
}
.hero-price-accent {
    color: #ff5252; font-size: clamp(1.65rem, 2.5vw, 2.2rem);
    font-weight: 800; line-height: 1.2; margin: 0 0 22px;
}
.hero-content .hero-home-title {
    font-size: clamp(2rem, 3.9vw, 3.2rem); line-height: 1.2;
    text-transform: uppercase; text-wrap: initial; margin-bottom: 30px;
}
.home-page .hero-home-title .hero-highlight { color: #f31d29; text-wrap: balance; }
@supports (background-clip: text) or (-webkit-background-clip: text) {
    .home-page .hero-home-title .hero-highlight {
        background: linear-gradient(180deg, #ff2636 0%, #f21c2c 55%, #cc1424 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
}
@media print, (forced-colors: active) {
    .home-page .hero-home-title .hero-highlight { background: none; color: #f31d29; }
}
.hero-buttons { flex-wrap: wrap; }
.hero-buttons .btn { flex-shrink: 1; }
.hero-buttons .btn-secondary {
    background: var(--button-red-bg);
    color: #fff; border-color: #c62b35;
    box-shadow: var(--button-red-shadow);
}
@media (hover: hover) and (pointer: fine) {
    .hero-buttons .btn-secondary:hover {
        background: var(--button-red-hover);
        box-shadow: 0 10px 22px rgba(0, 0, 0, .25), inset 0 1px 0 #fff, inset 0 -2px 0 rgba(91, 98, 112, .18);
    }
}
.hero-buttons .btn-secondary:active {
    box-shadow: 0 3px 8px rgba(0, 0, 0, .2), inset 0 2px 4px rgba(91, 98, 112, .2);
}
.service-section .section-title { font-size: clamp(1.65rem, 3vw, 2.35rem); line-height: 1.2; text-transform: none; text-wrap: balance; }
.service-section .section-subtitle { max-width: 830px; margin-inline: auto; font-size: 1.1rem; }
.service-card { min-width: 0; background: white; border: 1px solid #e8eaee; border-radius: 24px; padding: 26px; }
.service-card > i { color: var(--red); font-size: 1.8rem; margin-bottom: 20px; }
.service-card h3 { font-size: 1.2rem; line-height: 1.3; margin-bottom: 12px; }
.service-card p { color: #5b6471; font-size: 1rem; line-height: 1.65; }
.context-links a:focus-visible { outline: 3px solid #df2634; outline-offset: 4px; }
.special-grid.special-grid--context { grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr)); }
.special-grid--context .special-card p { line-height: 1.6; }
.context-links { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 28px; }
.context-links a { display: inline-flex; align-items: center; min-height: 44px; padding: 10px 15px; border: 1px solid #e1e6ed; border-radius: 999px; color: #b9202e; background: #fff; text-decoration: none; font-size: .9rem; }
.context-links a:hover { border-color: #d72c3b; background: #fff6f6; }
.visually-hidden { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
@media (min-width: 1281px) and (max-width: 1500px) {
    .nav-menu, .nav-links { gap: 12px; }
    .nav-link { font-size: .88rem; }
    .header-phone { font-size: 1.2rem; letter-spacing: 0; }
    .header-callback { padding-inline: 14px; }
}
@media (max-width: 768px) {
    .hero-content h1 { font-size: clamp(1.8rem, 5.7vw, 2.4rem); }
    .hero-content .hero-home-title { font-size: clamp(1.8rem, 7.7vw, 2.4rem); }
    .hero-price-accent { font-size: 1.7rem; }
    .service-section { padding-block: 55px; }
}
@media (max-width: 480px) {
    .service-card { padding: 24px; border-radius: 20px; }
    .hero-buttons .btn { width: 100%; }
}
.cookie-notice {
    position: fixed; left: 50%; bottom: calc(22px + env(safe-area-inset-bottom, 0px));
    transform: translateX(-50%); width: min(860px, calc(100% - 240px));
    max-height: calc(100dvh - var(--header-height, 80px) - 36px); overflow-y: auto;
    z-index: 1200; display: flex; align-items: center; gap: 26px;
    padding: 22px 26px; border: 1px solid #754245; border-radius: 22px;
    background: #261b1d; color: white; box-shadow: 0 12px 40px #0005;
}
.cookie-notice[hidden] { display: none; }
.cookie-notice-copy { min-width: 0; flex: 1; }
.cookie-notice h2 { font-size: 1.05rem; line-height: 1.3; margin: 0 0 7px; color: white; }
.cookie-notice p { margin: 0; font-size: .86rem; line-height: 1.55; color: #eadcdd; }
.cookie-notice a { color: #ffb1b5; text-decoration: underline; text-underline-offset: 3px; }
.cookie-notice .btn { flex-shrink: 0; min-height: 44px; padding: 12px 25px; font-size: .9rem; }
.cookie-notice a:focus-visible, .cookie-notice button:focus-visible { outline: 2px solid white; outline-offset: 4px; }
.cookie-info-link { border: 0; padding: 0; background: none; font: inherit; color: #a0aec0; text-decoration: underline; text-underline-offset: 3px; cursor: pointer; }
body:has(.modal.active) .cookie-notice,
body:has(.nav-menu.active) .cookie-notice,
body:has(#messengerWidgetToggle[aria-expanded="true"]) .cookie-notice,
body:has(form:focus-within) .cookie-notice { visibility: hidden; pointer-events: none; }
@media (max-width: 768px) {
    .cookie-notice { width: calc(100% - 24px); bottom: calc(12px + env(safe-area-inset-bottom, 0px)); padding: 18px; border-radius: 18px; gap: 14px; flex-direction: column; align-items: stretch; }
    .cookie-notice .btn { align-self: flex-end; }
    .form-in-view .cookie-notice { visibility: hidden; pointer-events: none; }
    .cookie-notice-open .back-to-top { visibility: hidden; pointer-events: none; }
}
@media (prefers-reduced-motion: reduce) {
    html, body, .vslider-track { scroll-behavior: auto; }
    *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
}
.hero .hero-stat-label { color: #cbd5e1; }
