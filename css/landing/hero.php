<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
<?php if ($isPhotoHero): ?>
/* Photo-led first screen for this advertising landing only. */
.hero--vykup {
    background: #090909;
    padding: calc(var(--header-height, 90px) + 42px) 0 48px;
    min-height: 100svh;
}
.hero--vykup .hero-background {
    top: var(--header-height, 90px); height: calc(100% - var(--header-height, 90px));
    background: none; filter: none; transform: none;
}
.hero--vykup .hero-background img {
    display: block; width: 100%; height: 100%; object-fit: cover; object-position: 56% top;
}
.hero--vykup .hero-background::after {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(90deg, #070707d9 0%, #070707a6 30%, #07070700 49%),
        linear-gradient(0deg, #0707079c, #07070700 35%);
}
.hero--vykup > .container { max-width: 1640px; padding-inline: clamp(24px, 4vw, 64px); }
.hero--vykup .hero-grid { grid-template-columns: minmax(0, 38fr) minmax(0, 32fr); column-gap: 30%; }
.hero--vykup .hero-content .hero-home-title {
    font-size: clamp(2rem, 2.85vw, 3rem); line-height: 1.08; margin-bottom: 22px;
    font-weight: 800; letter-spacing: -.035em; text-shadow: 0 2px 16px #0006;
}
.hero--vykup .hero-title-service { display: block; color: #ff202e; font-size: 1.22em; }
.hero--vykup .hero-title-location { display: block; margin-top: 7px; }
.hero--vykup .hero-title-price {
    display: block; margin-top: 20px; padding-top: 18px;
    border-top: 5px solid #f31d29; font-size: .9em; line-height: 1.15;
}
.hero--vykup .hero-subtitle { font-size: 1rem; line-height: 1.65; margin-bottom: 24px; color: #f0f0f0; }
.hero--vykup .hero-features { display: flex; flex-direction: row; flex-wrap: wrap; gap: 14px 24px; margin-bottom: 28px; }
.hero--vykup .hero-feature { font-size: .88rem; gap: 8px; }
.hero--vykup .hero-feature i { color: #ff202e; animation: none; }
.hero--vykup .hero-buttons { flex-direction: row; gap: 12px; flex-wrap: nowrap; }
.hero--vykup .hero-buttons .btn { padding: 15px 21px; font-size: .9rem; white-space: nowrap; }
.hero--vykup .hero-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-top: 30px; }
.hero--vykup .hero-stat-item { text-align: left; }
.hero--vykup .hero-stat-number { color: #ff2937; font-size: clamp(1.6rem, 2.1vw, 2.1rem); }
.hero--vykup .hero-stat-label { font-size: .75rem; line-height: 1.4; color: #e0e0e0; }
.hero--vykup .hero-form .form-card { padding: 24px; border-radius: 26px; box-shadow: 0 20px 60px #0006; }
.hero--vykup .hero-form .form-title { font-size: clamp(1.15rem, 1.5vw, 1.45rem); margin-bottom: 20px; }
.hero--vykup .hero-form .form-grid { gap: 12px; }
.hero--vykup .hero-form .form-group { margin-bottom: 0; }
.hero--vykup .hero-form .form-group input,
.hero--vykup .hero-form .form-group select,
.hero--vykup .hero-form .condition-select-trigger { font-size: .85rem; min-height: 48px; padding-block: 11px; }
.hero--vykup .hero-form .photo-upload-area { padding: 16px 10px; margin: 0; }
.hero--vykup .hero-form .photo-upload-area > span:first-child { font-size: 1rem !important; }
.hero--vykup .hero-form .photo-upload-area .photo-hint { font-size: .72rem; }
.hero--vykup .hero-form #submitBtn { min-height: 50px; margin-top: 15px; padding: 12px 10px; font-size: .88rem; }
.hero--vykup .hero-form .form-consent { margin-top: 12px; font-size: .72rem; line-height: 1.5; }
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--vykup { min-height: 0; padding-top: calc(var(--header-height, 80px) + 310px); padding-bottom: 36px; }
    .hero--vykup .hero-background { height: 690px; }
    .hero--vykup .hero-background img { object-position: 54% top; }
    .hero--vykup .hero-background::after { background: linear-gradient(0deg, #090909 2%, #090909e6 35%, #09090900 77%); }
    .hero--vykup .hero-grid { grid-template-columns: minmax(0, 1fr); gap: 32px; max-width: 680px; margin-inline: auto; }
    .hero--vykup .hero-content .hero-home-title { font-size: clamp(2rem, 4.8vw, 2.75rem); }
    .hero--vykup .hero-title-price { font-size: .85em; max-width: 580px; }
    .hero--vykup .hero-form .form-title { font-size: 1.4rem; }
    .hero--vykup .hero-form .form-group input,
    .hero--vykup .hero-form .form-group select,
    .hero--vykup .hero-form .condition-select-trigger { font-size: 16px; }
}
@media (max-width: 600px) {
    .hero--vykup { padding-top: calc(var(--header-height, 80px) + 275px); padding-bottom: 28px; }
    .hero--vykup > .container { padding-inline: 18px; }
    .hero--vykup .hero-background { height: 520px; }
    .hero--vykup .hero-background::after { background: linear-gradient(0deg, #090909 0%, #090909eb 25%, #09090900 72%); }
    .hero--vykup .hero-content .hero-home-title { font-size: clamp(1.6rem, 6.5vw, 2.4rem); line-height: 1.12; margin-bottom: 20px; }
    .hero--vykup .hero-title-service { font-size: 1.32em; }
    .hero--vykup .hero-title-location { margin-top: 5px; }
    .hero--vykup .hero-title-price { margin-top: 16px; padding-top: 14px; font-size: .93em; border-top-width: 4px; }
    .hero--vykup .hero-subtitle { font-size: .9rem; line-height: 1.6; margin-bottom: 20px; }
    .hero--vykup .hero-features { gap: 12px 18px; margin-bottom: 22px; }
    .hero--vykup .hero-feature { flex: 1 1 calc(50% - 18px); font-size: .77rem; }
    .hero--vykup .hero-buttons { flex-wrap: wrap; }
    .hero--vykup .hero-buttons .btn { width: auto; flex: 1 1 145px; padding: 13px 12px; font-size: .8rem; }
    .hero--vykup .hero-stats { gap: 10px; margin-top: 25px; }
    .hero--vykup .hero-stat-number { font-size: clamp(1.1rem, 5.5vw, 1.55rem); white-space: nowrap; }
    .hero--vykup .hero-stat-label { font-size: .65rem; }
    .hero--vykup .hero-form .form-card { padding: 22px 18px; border-radius: 22px; }
    .hero--vykup .hero-form .form-title { font-size: 1.16rem; }
    .hero--vykup .hero-form .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
    .hero--vykup .hero-form .photo-upload-group { grid-column: 1 / -1; }
    .hero--vykup .hero-form .form-group:has([name="name"], [name="phone"], [name="car_brand"], [name="car_condition"]) { grid-column: 1 / -1; }
    .hero--vykup .hero-form .form-group input,
    .hero--vykup .hero-form .form-group select,
    .hero--vykup .hero-form .condition-select-trigger { padding-left: 35px; font-size: 16px; }
    .hero--vykup .hero-form .form-group > i { left: 12px; font-size: .95rem; }
    .hero--vykup .hero-form .condition-select-trigger { padding-left: 12px; padding-right: 25px; }
}
@media (max-width: 360px) {
    .hero--vykup .hero-form .form-grid { grid-template-columns: minmax(0, 1fr); }
}
<?php if ($isPhoneHero): ?>
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--vykup { padding-top: calc(var(--header-height, 80px) + 490px); }
}
@media (max-width: 600px) {
    .hero--vykup { padding-top: calc(var(--header-height, 80px) + 370px); }
}
<?php endif; ?>
<?php endif; ?>
<?php if ($isPhoneHero): ?>
/* One live form: on desktop it shares the photograph's screen coordinates. */
<?php if ($isDesktopPhotoHero): ?>        .hero--sell .hero-form {
    position: relative; width: 100%; max-width: 410px; justify-self: end;
    padding: 8px; border: 1px solid #77787d; border-radius: 43px;
    background: #121315; box-shadow: 0 24px 70px #0009, inset 0 0 0 2px #303136;
}
.hero--sell .hero-form::before {
    content: ''; position: absolute; top: 17px; left: 50%; transform: translateX(-50%);
    width: 70px; height: 18px; border-radius: 12px; background: #151619; z-index: 3; pointer-events: none;
}
.hero--sell .hero-form::after {
    content: ''; position: absolute; bottom: 15px; left: 50%; transform: translateX(-50%);
    width: 90px; height: 4px; border-radius: 3px; background: #333; z-index: 3; pointer-events: none;
}
.hero--sell .hero-form .form-card { padding: 44px 18px 28px; border-radius: 34px; transform: none; }
.hero--sell .hero-form .form-title { font-size: 1.15rem; margin-bottom: 18px; }
.hero--sell .hero-form .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
.hero--sell .hero-form .form-group:has([name="name"], [name="phone"], [name="car_brand"], [name="car_condition"]) { grid-column: 1 / -1; }
.hero--sell .hero-form .form-group input,
.hero--sell .hero-form .form-group select,
.hero--sell .hero-form .condition-select-trigger { min-height: 48px; font-size: 16px; }
.hero--sell .hero-form .form-group > i { left: 12px; }
.hero--sell .hero-form .form-group input { padding-left: 35px; }
.hero--sell .hero-form .photo-upload-group { grid-column: 1 / -1; }
.hero--sell .hero-form .photo-upload-area { padding: 14px 10px; }
.hero--sell .hero-form .photo-upload-area .photo-hint { font-size: .78rem; }
.hero--sell .hero-form .form-consent { font-size: .75rem; padding-bottom: 8px; }
@media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
    :root {
        --hero-stage-width: clamp(1458px, 82vw, 1920px);
        --site-container-width: calc(1300px + (var(--hero-stage-width) - 1458px) * .85759294266);
    }
    .container { max-width: var(--site-container-width); }
    .hero--sell {
        --hero-canvas-width: calc(var(--hero-stage-width) * 2.58034026465028);
        --hero-wing-shift: calc(var(--hero-stage-width) * .07120352867 - max(25px, (var(--hero-stage-width) - var(--site-container-width) + 50px) / 2));
        --hero-grid-inset: max(25px, calc((100% - var(--site-container-width) + 50px) / 2));
        --hero-photo-shift: calc(7.120352867% - var(--hero-grid-inset));
        min-height: 0; padding: var(--header-height, 90px) 0 0;
    }
    .hero--sell > .container { position: relative; width: 100%; max-width: var(--hero-stage-width); padding: 0; container-type: inline-size; }
    .hero--sell .hero-grid { display: block; position: relative; aspect-ratio: 1587 / 991; }
    .hero--sell .hero-background {
        top: var(--header-height, 90px); bottom: 0; left: 50%;
        width: 100%; max-width: var(--hero-stage-width); height: auto; transform: translateX(calc(-50% + var(--hero-photo-shift)));
        overflow: visible;
    }
    .hero--sell .hero-background img {
        position: relative; left: -79.017013232514%;
        width: 258.034026465028%; max-width: none; object-fit: fill; object-position: center;
    }
    .hero--sell .hero-background::after {
        left: -79.017013232514%; right: -79.017013232514%;
        background: linear-gradient(90deg, #070707b3 0%, #070707b3 30.622710622711%, #07070780 42.63663003663%, #07070740 47.741147741148%, #07070700 49.57264957265%);
    }
    /* Beyond the generated canvas, continue only its outer background wings. */
    .hero--sell::before, .hero--sell::after {
        content: ''; position: absolute; top: var(--header-height, 90px); bottom: 0;
        z-index: 0; pointer-events: none; background-repeat: no-repeat; transform: scaleX(-1);
    }
    .hero--sell::before {
        left: 0; width: max(0px, calc((100% - var(--hero-canvas-width)) / 2 + var(--hero-wing-shift) + 1px));
        background-image: linear-gradient(#070707b3, #070707b3), url('/img/optimized/hero-prodat-phone-20261116.webp?v=0141e18b9b90');
        background-size: 100% 100%, max(var(--hero-canvas-width), 326.555023923445%) 100%; background-position: left top;
    }
    .hero--sell::after {
        right: 0; width: max(0px, calc((100% - var(--hero-canvas-width)) / 2 - var(--hero-wing-shift) + 1px));
        background-image: url('/img/optimized/hero-prodat-phone-20261116.webp?v=0141e18b9b90');
        background-size: max(var(--hero-canvas-width), 326.555023923445%) 100%; background-position: right top;
    }
    .hero--sell .hero-content { position: absolute; left: var(--hero-grid-inset); top: 6.5%; width: min(44%, max(540px, calc(var(--hero-stage-width) * .37037037037))); }
    .hero--sell .hero-content .hero-home-title { font-size: clamp(1.75rem, 2.55vw, 2.6875rem); }
    .hero--sell .hero-title-price { font-size: min(.9em, 2.22rem); }
    .hero--sell .hero-subtitle { font-size: .95rem; line-height: 1.6; }
    .hero--sell .hero-form {
        position: absolute; left: calc(70.26% + var(--hero-photo-shift)); top: 11.5%; width: 20.8%; height: 68%;
        max-width: none; padding: 0; border: 0; border-radius: 0; background: transparent; box-shadow: none;
        container-type: inline-size;
    }
    .hero--sell .hero-form::before, .hero--sell .hero-form::after { content: none; }
    .hero--sell .hero-form .form-card {
        height: 100%; overflow-y: auto; overscroll-behavior: contain; scrollbar-width: thin;
        scrollbar-color: #ccc transparent; scroll-padding-block: 12px;
        padding: 0 2px 8px; border-radius: 0; background: #fff; box-shadow: none;
    }
    .hero--sell .hero-form .form-title { font-size: clamp(1rem, 7.2cqw, max(1.2rem, calc(var(--hero-stage-width) * .01316872428))); margin: 0 0 14px; }
    .hero--sell .hero-form .form-grid { grid-template-columns: minmax(0, 1fr); gap: 8px; }
    .hero--sell .hero-form .form-group input,
    .hero--sell .hero-form .form-group select,
    .hero--sell .hero-form .condition-select-trigger { min-height: 40px; height: clamp(40px, 15cqw, 64px); padding-block: 8px; font-size: clamp(1rem, 5cqw, 1.25rem); }
    .hero--sell .hero-form .photo-upload-area { padding: 12px 8px; }
    .hero--sell .hero-form .photo-upload-area > span:first-child { font-size: clamp(.92rem, 4.9cqw, 1.125rem) !important; }
    .hero--sell .hero-form .photo-upload-area .photo-hint { font-size: clamp(.7rem, 3.6cqw, .85rem); }
    .hero--sell .hero-form #submitBtn { min-height: clamp(46px, 15cqw, 60px); margin-top: 12px; padding: 10px 6px; font-size: clamp(.79rem, 4.2cqw, 1rem); }
    .hero--sell .hero-form .form-consent { margin-top: 10px; font-size: clamp(.7rem, 3.4cqw, .85rem); line-height: 1.45; }
}
/* Leave space for the consent link inside the phone before any photos are added. */
@media (width > <?= $phoneHeroMobileMaxWidth ?>px) and (max-width: 1540px) {
    .hero--sell .hero-form .form-card { padding-bottom: 0; }
    .hero--sell .hero-form .form-title { margin-bottom: 9px; }
    .hero--sell .hero-form .form-grid { gap: 6px; }
    .hero--sell .hero-form .photo-upload-area { padding-block: 8px; }
    .hero--sell .hero-form #submitBtn { margin-top: 9px; }
    .hero--sell .hero-form .form-consent { margin-top: 7px; padding-bottom: 0; }
}
@media (width > <?= $phoneHeroMobileMaxWidth ?>px) and (max-width: 1360px) {
    .hero--sell .hero-form .form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .hero--sell .hero-form .form-group:has([name="car_year"], [name="car_mileage"]) > i { display: none; }
    .hero--sell .hero-form .form-group input:is([name="car_year"], [name="car_mileage"]) { padding-inline: 8px; font-size: .88rem; }
}
<?php endif; ?>        .hero-mobile-scene, .phone-preview-trigger { display: none; }
.modal--phone-estimate.phone-zoom-closing { display: flex; pointer-events: none; }
<?php if ($isDesktopPhotoHero): ?>        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
    @container (max-width: 250px) {
        .hero--sell .hero-form .form-grid { grid-template-columns: minmax(0, 1fr); }
    }
}
<?php endif; ?>        .hero--sell .hero-background picture { display: block; width: 100%; height: 100%; }
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--sell {
        --hero-mobile-gutter: clamp(18px, 4vw, 32px);
        padding: calc(var(--header-height, 80px) + 24px) 0 32px;
        min-height: 0;
    }
    .hero--sell > .container { padding-inline: var(--hero-mobile-gutter); }
    .hero--sell .hero-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 0; max-width: 680px; }
    .hero--sell .hero-content, .hero--sell .hero-content .hero-home-title { display: contents; }
    .hero--sell .hero-title-service {
        grid-row: 1; margin: 0 0 8px; font-size: clamp(2rem, 7.6vw, 3.1rem);
        font-weight: 800; line-height: 1.06; letter-spacing: -.035em; text-transform: uppercase;
    }
    .hero--sell .hero-title-location {
        grid-row: 2; margin: 0 0 18px; font-size: clamp(1.15rem, 5.4vw, 1.8rem);
        font-weight: 800; line-height: 1.14; letter-spacing: -.035em; text-transform: uppercase;
    }
    .form-in-view .messenger-widget:has(.messenger-widget-panel[hidden]):not(:focus-within) { visibility: hidden; pointer-events: none; }
    #estimateModal.modal--phone-estimate { padding: 0; align-items: stretch; }
    #estimateModal.modal--phone-estimate .estimate-dialog {
        width: 100%; max-width: none; height: 100vh; height: 100dvh; max-height: none; margin: 0;
        border: 0; border-radius: 0; background: #fff;
        box-shadow: none; transform-origin: 0 0;
    }
    #estimateModal.modal--phone-estimate .estimate-dialog::before {
        content: none;
    }
    #estimateModal.modal--phone-estimate .estimate-modal-body {
        height: 100%; max-height: 100%; padding-top: env(safe-area-inset-top, 0px);
        padding-bottom: env(safe-area-inset-bottom, 0px); background: #fff;
    }
    #estimateModal.modal--phone-estimate .modal-close {
        top: calc(8px + env(safe-area-inset-top, 0px)); right: 8px; width: 44px; height: 44px;
        color: #555; background: #fff;
    }
    #estimateModal.modal--phone-estimate .form-card { padding: 16px 20px 24px; }
    #estimateModal.modal--phone-estimate .form-title { padding-right: 44px; font-size: 1.25rem; }
    #estimateModal.modal--phone-estimate .form-group:has([name="name"], [name="phone"], [name="car_brand"], [name="car_condition"]) { grid-column: 1 / -1; }
    #estimateModal.modal--phone-estimate .form-group input,
    #estimateModal.modal--phone-estimate .form-group select,
    #estimateModal.modal--phone-estimate .condition-select-trigger { min-height: 44px; font-size: 16px; }
    #estimateModal.modal--phone-estimate #submitBtn { min-height: 48px; font-size: .9rem; }
    .hero--sell .hero-title-price {
        grid-row: 4; position: relative; max-width: none; margin: 0; padding: 0 0 15px;
        border: 0; font-size: clamp(1.25rem, 5vw, 1.9rem); font-weight: 800; line-height: 1.15;
        letter-spacing: -.035em; text-transform: uppercase;
    }
    .hero--sell .hero-title-price::after { content: ''; position: absolute; left: 0; bottom: 0; width: 42%; height: 3px; background: #ff202e; }
    .hero--sell .hero-subtitle { grid-row: 5; margin: 16px 0 22px; font-size: clamp(.9rem, 3.6vw, 1.05rem); line-height: 1.55; }
    .hero--sell .hero-features { grid-row: 6; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px 16px; margin: 0 0 24px; }
    .hero--sell .hero-feature { flex: none; gap: 8px; font-size: clamp(.72rem, 2.8vw, .95rem); line-height: 1.35; }
    .hero--sell .hero-feature i { flex: none; font-size: clamp(1.15rem, 5vw, 1.5rem); }
    .hero--sell .hero-buttons { grid-row: 7; display: flex; flex-wrap: nowrap; gap: 10px; }
    .hero--sell .hero-buttons .btn { width: auto; min-width: 0; flex: 1 1 0; min-height: 50px; padding: 12px 8px; font-size: clamp(.7rem, 2.7vw, .95rem); }
    .hero--sell .hero-stats { grid-row: 8; grid-template-columns: repeat(3, minmax(0, 1fr)); justify-content: stretch; gap: 0; margin-top: 26px; }
    .hero--sell .hero-stat-item { text-align: center; padding-inline: 6px; }
    .hero--sell .hero-stat-item + .hero-stat-item { border-left: 1px solid #666; }
    .hero--sell .hero-stat-number { font-size: clamp(1.4rem, 6vw, 2.1rem); line-height: 1.15; }
    .hero--sell .hero-stat-label { margin-top: 6px; font-size: clamp(.6rem, 2.25vw, .78rem); line-height: 1.35; }
}
<?php endif; ?>
.hero-content > h1, .hero-copy-stage > h1 { text-align: center; }
.hero-mobile-copy { display: none; }
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--sell { background: #070707; padding-top: calc(var(--header-height, 80px) + 20px); }
    .hero--sell .hero-title-service {
        font-size: clamp(1.75rem, 10.5vw, 4.6rem); line-height: 1;
        letter-spacing: -.045em; text-wrap: balance; margin-bottom: 10px;
    }
    .hero--sell .hero-title-location { margin-bottom: 18px; text-wrap: balance; }
    .hero--sell .hero-title-price {
        grid-row: 3; margin: 0; padding: 18px 0 0;
        font-size: clamp(1.1rem, 4.8vw, 2rem); text-align: center;
    }
    .hero--sell .hero-title-price::after {
        top: 0; bottom: auto; left: 0; width: 100%; height: 2px;
        background: linear-gradient(90deg, transparent, #ff202e 35%, #ff6a70 50%, #ff202e 65%, transparent);
        box-shadow: 0 0 12px #ff202e60;
    }
    .hero--sell .hero-subtitle {
        grid-row: 4; margin: 8px 0 18px; text-align: center;
        font-size: clamp(.8rem, 3.4vw, 1.1rem); line-height: 1.45;
    }
    .hero--sell .hero-desktop-copy { display: none; }
    .hero--sell .hero-mobile-copy { display: inline; }
    .hero--sell .hero-buttons { grid-row: 6; margin: 8px 0 26px; }
    .hero--sell .hero-buttons > .btn-primary { display: none; }
    .hero--sell .hero-buttons > .btn-secondary {
        flex: 1; min-height: 58px; padding: 16px 14px; gap: 10px;
        font-size: clamp(.9rem, 4.2vw, 1.4rem); font-weight: 700; text-transform: uppercase;
        color: #fff; border: 1px solid #c62b35; border-radius: 999px;
        background: var(--button-red-bg);
        box-shadow: var(--button-red-shadow);
    }
    .hero--sell .hero-buttons > .btn-secondary::after { content: '→'; margin-left: auto; font-size: 1.35em; line-height: 1; }
    @media (hover: hover) and (pointer: fine) {
        .hero--sell .hero-buttons > .btn-secondary:hover {
            background: var(--button-red-hover);
            box-shadow: 0 10px 22px rgba(154,24,36,.32), inset 0 1px 0 rgba(255,255,255,.5), inset 0 -2px 0 rgba(105,12,24,.18);
        }
    }
    .hero--sell .hero-buttons > .btn-secondary:active {
        box-shadow: 0 3px 8px rgba(154,24,36,.22), inset 0 2px 4px rgba(105,12,24,.24);
    }
    @media (max-width: 360px) {
        .hero--sell .hero-buttons > .btn-secondary { padding-inline: 10px; gap: 8px; }
    }
    .hero--sell .hero-features { grid-row: 7; gap: 18px 14px; margin: 0; }
    .hero--sell .hero-feature { gap: 10px; font-size: clamp(.75rem, 3.25vw, 1.1rem); line-height: 1.3; }
    .hero--sell .hero-feature i {
        display: inline-flex; align-items: center; justify-content: center; flex: 0 0 auto;
        width: 36px; height: 36px; border: 1px solid #f31d29; border-radius: 50%;
        color: #ff2030; font-size: 18px; background: radial-gradient(circle, #6e001a50, transparent 75%);
    }
    .hero--sell .hero-stats { margin-top: 28px; }
}
<?php if ($isPhoneHero): ?>
<?php if ($isAutovykupPage): ?>        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
<?php endif; ?>        .hero--offer .hero-title-lead { display: block; white-space: nowrap; }
.hero--offer .hero-title-followup { display: block; color: #fff; line-height: 1.02; }
.hero--offer .hero-title-service--compact .hero-title-lead { font-size: .9em; }
.hero--offer .hero-title-service--long .hero-title-lead { font-size: .72em; }
.hero--offer .hero-title-service--catalog .hero-title-lead { font-size: .72em; }
.hero--offer .hero-title-service--service-long .hero-title-followup { font-size: .76em; }
.hero--offer .hero-feature-icon {
    display: inline-flex; align-items: center; justify-content: center; flex: 0 0 auto;
    width: 32px; height: 32px; border: 2px solid #f31d29; border-radius: 7px;
    color: #ff2030; background: #10060680;
}
.hero--offer .hero-feature-icon > svg {
    display: block; width: 100%; height: 100%; fill: none; stroke: currentColor;
    stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
}
.hero--offer .hero-feature { display: grid; grid-template-columns: auto minmax(0, 1fr); text-align: center; }
<?php if ($isAutovykupPage): ?>        }
<?php endif; ?><?php if ($isDesktopPhotoHero): ?>        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--offer .hero-content .hero-home-title {
        font-size: clamp(2.75rem, 4.3vw, 4rem); line-height: 1.01;
        text-align: left; margin-bottom: 12px; letter-spacing: -.035em;
    }
    .hero--offer .hero-title-service { font-size: 1em; }
    .hero--offer .hero-title-service--catalog .hero-title-lead { font-size: .60em; }
    .hero--offer .hero-title-location { font-size: 1em; margin-top: 0; white-space: nowrap; }
    .hero--offer .hero-title-price {
        margin-top: 8px; padding: 0; border: 0;
        font-size: clamp(1.45rem, 2.05vw, 2rem); line-height: 1.2;
    }
    .hero--offer .hero-title-price::after { content: none; }
    .hero--offer .hero-subtitle { margin-bottom: 18px; font-size: .96rem; line-height: 1.4; color: #f0f0f0; }
    .hero--offer .hero-features {
        display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px 12px; margin-bottom: 20px;
    }
    .hero--offer .hero-feature { min-width: 0; gap: 8px; font-size: .75rem; font-weight: 400; line-height: 1.3; text-align: left; }
    .hero--offer .hero-feature-icon { width: 28px; height: 28px; }
    .hero--offer .hero-buttons { gap: 12px; }
    .hero--offer .hero-buttons .btn {
        flex: 1 1 0; min-width: 0; min-height: 58px; padding: 15px 14px; gap: 10px;
        border-radius: 999px; font-size: clamp(.85rem, 1vw, .95rem);
    }
    .hero--offer .hero-buttons .btn::after { content: none; }
    .hero--offer .hero-stats { margin-top: 22px; }
}
<?php endif; ?>        @media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--offer .hero-buttons { grid-row: 5; }
    .hero--offer .hero-buttons > .btn-secondary::after { content: none; }
    .hero--offer .hero-subtitle { grid-row: 6; margin: 0 0 24px; }
}
/* Size desktop type with the actual photo stage, including short displays. */
<?php if ($isDesktopPhotoHero): ?>        @media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--offer .hero-content {
        --hero-grow: clamp(0px, calc(100cqw - 1120px), 800px);
        --desktop-title-column-width: min(44cqw, max(540px, calc(var(--hero-stage-width) * .37037037037)));
    }
    .hero--offer .hero-content .hero-home-title {
        font-size: calc(var(--desktop-title-column-width) * <?= $desktopHeroTitleScale ?>);
        margin-bottom: calc(12px + var(--hero-grow) / 68);
    }
    .hero--offer .hero-title-price {
        font-size: clamp(1.45rem, 2.5cqw, 3rem);
    }
    .hero--offer .hero-subtitle {
        font-size: clamp(.94rem, 1.28cqw, 1.5rem);
    }
    .hero--offer .hero-feature {
        font-size: clamp(.75rem, 1.03cqw, 1.25rem);
        text-shadow: 0 1px 2px #000, 0 0 4px #000;
    }
    .hero--offer .hero-feature-icon {
        width: clamp(28px, 2.4cqw, 48px);
        height: clamp(28px, 2.4cqw, 48px);
    }
    .hero--offer .hero-buttons .btn {
        min-height: clamp(54px, 4.5cqw, 86px);
        padding: 14px 12px;
        font-size: clamp(.85rem, 1.1cqw, 1.25rem);
    }
    .hero--offer .hero-stat-number { font-size: clamp(1.6rem, 2.6cqw, 3.125rem); }
    .hero--offer .hero-stat-label { font-size: clamp(.75rem, .95cqw, 1.15rem); }
}
<?php endif; ?>
<?php if ($serviceSlug === 'vykup-neispravnyh-avto'): ?>
@media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--offer .hero-title-service--service-long .hero-title-followup { font-size: calc(var(--desktop-title-column-width) * .1278); }
}
@media (width > <?= $phoneHeroMobileMaxWidth ?>px) and (max-width: 1308px) {
    .hero--offer .hero-title-service--service-long .hero-title-followup { font-size: calc(var(--desktop-title-column-width) * .0947); }
}
<?php endif; ?>        /* Mobile offer first; the existing photograph and live form follow the actions. */
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--offer { padding-top: calc(var(--header-height, 80px) + 32px); }
    .hero--offer .hero-grid { position: relative; isolation: isolate; }
    .hero--offer .hero-grid::before {
        content: ''; position: absolute; grid-area: 1 / 1 / 7 / 2;
        inset: -32px calc(var(--hero-mobile-gutter) * -1) -28px; z-index: -1;
        background: radial-gradient(ellipse at 65% 60%, #281710, #0b0808 62%, #070707 87%);
        pointer-events: none;
    }
    .hero--offer .hero-title-service { grid-row: 1; text-align: center; margin-bottom: 8px; }
    .hero--offer .hero-title-location {
        grid-row: 2; margin-bottom: 12px; text-align: center;
        font-size: clamp(2rem, 10.8vw, 4.2rem); line-height: 1.04;
    }
    .hero--offer .hero-title-price {
        grid-row: 3; padding: 0; font-size: clamp(1.05rem, 4.7vw, 1.75rem); line-height: 1.2;
    }
    .hero--offer .hero-title-price::after { content: none; }
    .hero--offer .hero-subtitle {
        grid-row: 4; margin: 14px 0 26px; font-size: clamp(.85rem, 3.55vw, 1.05rem); line-height: 1.5;
    }
    .hero--offer .hero-features {
        grid-row: 5; grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px; margin: 0 0 28px;
    }
    .hero--offer .hero-feature {
        grid-template-columns: minmax(0, 1fr); justify-items: center; align-content: center;
        gap: 6px; min-width: 0; min-height: 104px; padding: 10px 6px;
        border: 1px solid #ffffff29; border-radius: 12px; background: #050505;
        box-shadow: inset 0 1px 1px #ffffff08, 0 4px 12px #0004;
        font-size: clamp(.7rem, 3.1vw, .95rem); line-height: 1.3;
    }
    .hero--offer .hero-feature-icon {
        width: clamp(36px, 10vw, 46px); height: clamp(36px, 10vw, 46px); padding: 0;
        border: 0; border-radius: 0; background: none; box-shadow: none;
    }
    .hero--offer .hero-feature > span:last-child { width: 100%; min-height: 2.6em; }
    .hero--offer .hero-feature:nth-child(3) { grid-area: 2 / 1; }
    .hero--offer .hero-feature:nth-child(4) { grid-area: 1 / 3; }
    .hero--offer .hero-buttons { grid-row: 6; flex-direction: column; gap: 12px; margin: 0 0 28px; }
    .hero--offer .hero-buttons > .btn {
        display: inline-flex; width: 100%; flex: none; justify-content: center; align-items: center;
        min-height: 58px; padding: 15px 18px; gap: 12px; border-radius: 999px;
        font-size: clamp(1rem, 4.4vw, 1.3rem); font-weight: 700; text-transform: none;
    }
    .hero--offer .hero-buttons > .btn-secondary {
        color: #fff; border: 1px solid #c62b35;
        background: var(--button-red-bg);
        box-shadow: var(--button-red-shadow);
    }
    @media (hover: hover) and (pointer: fine) {
        .hero--offer .hero-buttons > .btn-secondary:hover {
            color: #fff; background: var(--button-red-hover);
            box-shadow: 0 9px 22px #0005, inset 0 1px 0 #fff;
        }
    }
    .hero--offer .hero-buttons > .btn-secondary:active {
        color: #fff; background: var(--button-red-hover);
        box-shadow: 0 3px 9px #0004, inset 0 2px 4px #0001;
    }
    .hero--offer .hero-buttons > .btn::after { content: none; }
    .hero--offer .hero-buttons .hero-desktop-copy { display: inline; }
    .hero--offer .hero-buttons .hero-mobile-copy { display: none; }
    .hero--offer .hero-stats { grid-row: 8; }
}
<?php if ($isPortraitHero): ?>
/* Oswald Bold: Copyright 2016 The Oswald Project Authors; SIL OFL 1.1, https://scripts.sil.org/OFL. */
@font-face { font-family: 'Avtokai Hero'; font-style: normal; font-weight: 700; font-display: swap; src: url(data:font/woff2;base64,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) format('woff2'); }
.hero-copy-stage { display: contents; }
/* Shared mobile portrait composition; keep page copy and the single live form. */
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    /* Before deferred UI runs, keep desktop-only elements out of the mobile grid. */
    .portrait-hero .hero--offer > .hero-background,
    .portrait-hero .hero--offer .hero-grid > .hero-form { display: none; }
    :root { --header-height: 83px; }
    @media (max-width: 768px) { :root { --header-height: 77px; } }
    @media (max-width: 600px) { :root { --header-height: 67px; } }
    :root:not([style*="--cookie-notice-height"]) .messenger-widget { visibility: hidden; }
    .portrait-hero .hero--offer { padding-top: calc(var(--header-height, 80px) + 16px); }
    .portrait-hero .hero-copy-stage {
        display: grid; grid-area: 1 / 1 / 5 / 2; grid-template-rows: auto auto auto 1fr;
        grid-template-columns: minmax(0, 68%) minmax(0, 1fr);
        padding-top: clamp(24px, 7vw, 32px);
        min-height: min(620px, 90vw); align-content: start;
    }
    .portrait-hero .hero-grid:has(.hero-title-followup) { --portrait-photo-y: -25px; }
    .portrait-hero .hero--offer .hero-grid::before {
        inset-block: -16px -20px;
    }
    .portrait-hero .hero-grid::after {
        content: ''; position: absolute; grid-area: 1 / 1 / 5 / 2;
        inset: -16px calc(var(--hero-mobile-gutter) * -1) -12px; z-index: -1;
        background-image: linear-gradient(90deg, #070707c7 0%, #070707b3 24%, #0707077a 46%, #07070733 62%, #07070700 76%),
            url('<?= $portraitHeroImageUrl ?>');
        background-size: 100% 100%, calc(100% + clamp(16px, 4.5vw, 28px)) auto; background-position: center, clamp(22px, 6.5vw, 32px) var(--portrait-photo-y, 0px);
        background-repeat: no-repeat; pointer-events: none;
        mask-image: linear-gradient(90deg, transparent 0, transparent clamp(22px, 6.5vw, 32px), #000 calc(clamp(22px, 6.5vw, 32px) + clamp(34px, 9.5vw, 44px))), linear-gradient(#000 0%, #000 78%, transparent 90%);
        mask-composite: intersect;
    }
    .portrait-hero .hero--offer .hero-title-service {
        display: block; font-size: clamp(2.4rem, 12vw, 5.5rem);
        grid-column: 1 / -1; width: 100%; margin-bottom: 6px; text-align: left;
        font-family: 'Avtokai Hero', var(--font-system-bold); font-weight: 700; font-synthesis: none;
        letter-spacing: .01em; line-height: 1.02; text-shadow: 0 2px 7px #0007;
    }
    .portrait-hero .hero--offer .hero-title-lead { display: block; white-space: normal; font-size: 1em; }
    .portrait-hero .hero-title-lead:has(.old-car-buy) { display: contents; }
    .portrait-hero .old-car-buy { display: block; font-size: clamp(2.8rem, 14.6vw, 6.25rem); }
    .portrait-hero .old-car-age { font-size: inherit; color: #fff; }
    .portrait-hero .hero-title-service:has(.old-car-buy) .hero-title-followup { display: inline; font-size: inherit; }
    .portrait-hero .hero--offer .hero-title-followup {
        display: block; font-size: inherit; line-height: 1.02;
    }
    .portrait-hero .hero--offer .hero-title-location {
        font-family: 'Avtokai Hero', var(--font-system-bold); font-weight: 700; font-synthesis: none;
        grid-column: 1 / -1; font-size: clamp(2.4rem, 12vw, 5.5rem); line-height: 1.02;
        text-align: left; letter-spacing: normal; margin-bottom: 8px;
    }
    .portrait-hero .hero--offer .hero-title-price {
        grid-column: 1 / -1; text-align: left; font-family: 'Avtokai Hero', var(--font-system-bold); font-weight: 700; font-synthesis: none;
        font-size: clamp(1.3rem, 5.6vw, 1.75rem); line-height: 1.22;
        letter-spacing: normal; word-spacing: .03em;
    }
    .portrait-hero .hero--offer .hero-subtitle {
        width: 100%; min-height: 0; align-self: start;
        margin: 20px 0 6px; text-align: left; text-wrap: balance;
        font-size: clamp(1rem, 4.3vw, 1.25rem); font-weight: 700; line-height: 1.25; color: #fff;
        text-shadow: 0 1px 4px #000, 0 0 8px #0008;
    }
    .portrait-hero .hero--offer .hero-mobile-scene { display: none; }
    .portrait-hero .hero--offer .hero-features { grid-template-columns: repeat(2, minmax(0, 1fr)); margin-bottom: 18px; }
    .portrait-hero .hero--offer .hero-feature {
        grid-template-columns: auto minmax(0, 1fr); justify-items: start; align-items: center;
        min-height: 78px; padding: 10px 6px; gap: 6px; text-align: left;
        border-color: #e53e3e73; background: linear-gradient(145deg, #151516f2, #050505fa);
        font-size: clamp(.72rem, 3.35vw, 1rem);
    }
    .portrait-hero .hero--offer .hero-feature-icon {
        width: clamp(36px, 11vw, 50px); height: clamp(36px, 11vw, 50px); padding: 7px;
        border-radius: 50%; background: radial-gradient(circle at 35% 25%, #ff10262b, #ff102609);
    }
    .portrait-hero .hero--offer .hero-feature > span:last-child { min-height: 0; }
    .portrait-hero .hero--offer .hero-feature:nth-child(3) { grid-area: 2 / 2; }
    .portrait-hero .hero--offer .hero-feature:nth-child(4) { grid-area: 2 / 1; }
    .portrait-hero .hero--offer .hero-buttons { gap: 10px; margin-bottom: 22px; }
    .portrait-hero .hero--offer .hero-buttons > .btn { min-height: 54px; border-radius: 18px; }
    .portrait-hero .hero--offer .hero-buttons > .btn-primary { background: var(--button-red-bg); }
    .portrait-hero .hero--offer .hero-stats { grid-row: 7; }
    .portrait-hero .mobile-header-phone .header-phone-icon { display: none; }
}
<?php endif; ?>
<?php if ($serviceSlug === 'skupka-avto'): ?>
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .portrait-hero .hero--offer .skupka-title-auto { display: block; }
    .portrait-hero .hero--offer .hero-title-service { font-size: clamp(3.2rem, 16.8vw, 7.2rem); }
}
<?php endif; ?>
<?php if ($serviceSlug === 'vykup-avto-posle-dtp'): ?>
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .portrait-hero .hero--offer .dtp-title-auto { display: block; }
    .portrait-hero .hero--offer .hero-title-lead { font-size: clamp(3.2rem, 16.8vw, 7.2rem); }
}
<?php endif; ?>
<?php if (($serviceSlug === 'vykup-avto-s-probegom') || ($serviceSlug === 'prodat-avto')): ?>
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .portrait-hero .hero--offer .hero-title-auto { display: block; }
    .portrait-hero .hero--offer .hero-title-lead { font-size: <?= $serviceSlug === 'prodat-avto' ? 'clamp(2.8rem, 14.6vw, 6.25rem)' : 'clamp(3.2rem, 16.8vw, 7.2rem)' ?>; }
}
<?php endif; ?>
<?php if ($serviceSlug === 'vykup-avto'): ?>
.hero--offer .catalog-title-auto { display: block; }
@media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--offer .hero-title-service--catalog .hero-title-lead { font-size: .87em; }
}
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .portrait-hero .hero--offer .hero-title-lead { font-size: clamp(3.2rem, 16.8vw, 7.2rem); }
    .portrait-hero .hero--offer .catalog-title-auto { font-size: .55em; }
}
<?php endif; ?>
<?php if ($isHomeHero): ?>
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .portrait-hero .hero--home .home-title-auto { display: block; }
    .portrait-hero .hero--home .hero-title-service { font-size: clamp(3.2rem, 16.8vw, 7.2rem); }
    .portrait-hero .hero--home .hero-title-location { font-size: clamp(2.4rem, 12.8vw, 5.5rem); }
    .portrait-hero .hero--home .hero-title-price { font-size: clamp(1.4rem, 6.2vw, 2rem); color: #fff; }
}
<?php endif; ?>
<?php if ($isBityhHero): ?>
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .portrait-hero .hero--offer .hero-title-lead { white-space: nowrap; }
    .portrait-hero .hero--offer .bityh-title-type { display: block; }
    .portrait-hero .hero--offer .hero-title-service,
    .portrait-hero .hero--offer .hero-title-location { font-size: clamp(2.8rem, 14.6vw, 6.25rem); }
    .portrait-hero .hero--offer .hero-title-price { font-size: clamp(1.4rem, 6.2vw, 2rem); }
    .portrait-hero .hero-title-location .bityh-location-prefix { display: none; }
    .portrait-hero .hero-grid:has(.hero-title-followup) { --portrait-photo-y: 0px; }
}
<?php endif; ?>
<?php if ($isAutovykupPage): ?>
@media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--legacy .hero-content { container-type: inline-size; }
    .hero--legacy .hero-home-title .hero-highlight { font-size: calc(100cqw * <?= $desktopHeroTitleScale ?>); }
}
.hero--legacy .legacy-mobile-features { display: none; }
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--legacy { background: #070707; }
    .hero--legacy .legacy-mobile-features { display: grid; }
    .hero--legacy .legacy-desktop-features, .hero--legacy .legacy-hero-break { display: none; }
    .hero--legacy .hero-home-title .hero-highlight { display: contents; background: none; color: inherit; }
    .hero--legacy .hero-home-title .hero-highlight::after { content: none; }
    .hero--legacy .hero-title-service { color: #ff202e; }
}
<?php endif; ?>
<?php if ($isStationHero): ?>
.hero--station .hero-title-location {
    white-space: normal; overflow-wrap: anywhere;
    font-size: clamp(1.65rem, 2.5cqw, 3.25rem); line-height: 1.12; margin-top: 6px;
}
.hero--station .hero-station-name { display: inline-block; max-width: 100%; }
@media (width > <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--station .hero-title-location { letter-spacing: calc(clamp(2.75rem, 5.2cqw, 6.25rem) * -.035); }
}
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .hero--station .hero-title-location {
        font-size: clamp(1.5rem, 6.8vw, 2.75rem); line-height: 1.12;
    }
}
<?php endif; ?>
@media (max-width: <?= $phoneHeroMobileMaxWidth ?>px) {
    .portrait-hero .hero--station .hero-title-location { max-width: 100%; font-size: clamp(2.4rem, 12vw, 5.5rem); }
}
<?php endif; ?>
<?php if ($isPhoneHero): ?>
.hero .hero-buttons > .btn-secondary {
    background: linear-gradient(180deg, #fff, #eceef2); color: #ca1726;
    border: 1px solid #ffffffb3; box-shadow: 0 7px 18px #0004, inset 0 1px 0 #fff;
}
@media (hover: hover) and (pointer: fine) {
    .hero .hero-buttons > .btn-secondary:hover { background: linear-gradient(180deg, #fff, #e0e3e9); color: #b11120; }
}
.hero .hero-buttons > .btn-secondary:active { background: linear-gradient(180deg, #e5e7eb, #fff); color: #b11120; }
<?php endif; ?>
