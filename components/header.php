<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
<button class="back-to-top" id="backToTop" type="button" aria-label="Вернуться наверх" title="Вернуться наверх" hidden>
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</button>

<div class="messenger-widget" id="messengerWidget">
    <button class="messenger-widget-toggle" id="messengerWidgetToggle" type="button" aria-label="Открыть выбор мессенджера" title="Написать в мессенджере" aria-expanded="false" aria-controls="messengerWidgetLinks">
        <span class="messenger-widget-icon" aria-hidden="true">
            <svg width="40" height="40" viewBox="0 0 64 60" focusable="false">
                <path class="messenger-chat-bubble" d="M32 4C17.1 4 5 14.1 5 26.5C5 33.1 8.5 39 14.4 43.1L10 55L24.3 48.1C26.8 48.7 29.4 49 32 49C46.9 49 59 38.9 59 26.5C59 14.1 46.9 4 32 4Z" fill="white"/>
                <g class="messenger-typing-dots" fill="#e53e3e"><circle class="messenger-typing-dot" cx="23" cy="26.5" r="3"/><circle class="messenger-typing-dot" cx="32" cy="26.5" r="3"/><circle class="messenger-typing-dot" cx="41" cy="26.5" r="3"/></g>
                <path class="messenger-cloud-close" d="m21 19 22 22m0-22L21 41" fill="none" stroke="white" stroke-width="3" stroke-linecap="round"/>
            </svg>
            <span class="messenger-status-dot"></span>
        </span>
    </button>
    <div class="messenger-widget-panel" id="messengerWidgetLinks" role="group" aria-label="Написать в мессенджере" hidden>
        <a class="header-messenger header-messenger--telegram" href="<?= SITE_TELEGRAM ?>" aria-label="Написать в Telegram" title="Telegram" target="_blank" rel="noopener noreferrer">
            <!-- Official Telegram logo: https://telegram.org/img/t_logo.svg -->
            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 128 128" aria-hidden="true" focusable="false">
                <defs>
                    <linearGradient id="widget-telegram-gradient" x1="50%" x2="50%" y1="0%" y2="99.258%">
                        <stop offset="0%" stop-color="#2AABEE"/>
                        <stop offset="100%" stop-color="#229ED9"/>
                    </linearGradient>
                </defs>
                <g fill="none" fill-rule="evenodd">
                    <circle cx="64" cy="64" r="64" fill="url(#widget-telegram-gradient)" fill-rule="nonzero"/>
                    <path fill="#FFF" fill-rule="nonzero" d="M28.9700376,63.3244248 C47.6273373,55.1957357 60.0684594,49.8368063 66.2934036,47.2476366 C84.0668845,39.855031 87.7600616,38.5708563 90.1672227,38.528 C90.6966555,38.5191258 91.8804274,38.6503351 92.6472251,39.2725385 C93.294694,39.7979149 93.4728387,40.5076237 93.5580865,41.0057381 C93.6433345,41.5038525 93.7494885,42.63857 93.6651041,43.5252052 C92.7019529,53.6451182 88.5344133,78.2034783 86.4142057,89.5379542 C85.5170662,94.3339958 83.750571,95.9420841 82.0403991,96.0994568 C78.3237996,96.4414641 75.5015827,93.6432685 71.9018743,91.2836143 C66.2690414,87.5912212 63.0868492,85.2926952 57.6192095,81.6896017 C51.3004058,77.5256038 55.3966232,75.2369981 58.9976911,71.4967761 C59.9401076,70.5179421 76.3155302,55.6232293 76.6324771,54.2720454 C76.6721165,54.1030573 76.7089039,53.4731496 76.3346867,53.1405352 C75.9604695,52.8079208 75.4081573,52.921662 75.0095933,53.0121213 C74.444641,53.1403447 65.4461175,59.0880351 48.0140228,70.8551922 C45.4598218,72.6091037 43.1463059,73.4636682 41.0734751,73.4188859 C38.7883453,73.3695169 34.3926725,72.1268388 31.1249416,71.0646282 C27.1169366,69.7617838 23.931454,69.0729605 24.208838,66.8603276 C24.3533167,65.7078514 25.9403832,64.5292172 28.9700376,63.3244248 Z"/>
                </g>
            </svg>
            <span class="visually-hidden">Telegram</span>
        </a>
        <a class="header-messenger header-messenger--whatsapp" href="<?= pageEscape($publicWhatsAppUrl) ?>" aria-label="Написать в WhatsApp" title="WhatsApp" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-whatsapp" aria-hidden="true"></i>
            <span class="visually-hidden">WhatsApp</span>
        </a>
        <a class="header-messenger header-messenger--max" href="<?= SITE_MAXIM ?>" aria-label="Написать в MAX" title="MAX" target="_blank" rel="noopener noreferrer">
            <img src="/maxim.png?v=d73830b0" alt="" width="64" height="64" decoding="async">
            <span class="visually-hidden">MAX</span>
        </a>
    </div>
</div>

<header class="header" id="header">
    <div class="container">
        <div class="header-wrapper">
            <div class="header-brand">
            <button class="logo-wrapper" type="button" aria-label="Автокай — обновить текущую страницу и вернуться наверх" title="Обновить страницу и вернуться наверх" onclick="reloadCurrentPageFromTop()">
                <img class="logo-img" src="/img/optimized/logo.webp?v=b841bce2" srcset="/img/optimized/logo-224w.webp 224w, /img/optimized/logo.webp?v=b841bce2 440w" sizes="(max-width: 380px) 100px, (max-width: 600px) 112px, (max-width: 768px) 156px, 196px" alt="Автокай" width="440" height="247" decoding="async">
            </button>
            </div>
            
            <a class="mobile-header-phone header-phone" href="tel:+7<?= substr(SITE_PHONE, 1) ?>" title="Позвонить" rel="nofollow">
                <i class="fas fa-phone header-phone-icon" aria-hidden="true"></i>
                <span class="phone-number"><?= SITE_PHONE_FORMATTED ?></span>
            </a>
            <button class="burger-menu" id="burgerMenu" aria-label="Меню" aria-expanded="false" aria-controls="navMenu">
                <span class="burger-line"></span>
                <span class="burger-line"></span>
                <span class="burger-line"></span>
            </button>
            
            <nav class="nav-menu" id="navMenu" aria-label="Основная навигация">
                <div class="nav-links">
                    <a href="<?= $homeAnchorPrefix ?>#cases" class="nav-link">Кейсы</a>
                    <a href="<?= $homeAnchorPrefix ?>#reviews" class="nav-link">Отзывы</a>
                    <a href="#faq" class="nav-link">Вопросы</a>
                    <a href="#contacts" class="nav-link">Контакты</a>
                </div>
                
                <div class="header-phone-block">
                    <a href="tel:+7<?= substr(SITE_PHONE, 1) ?>" class="header-phone" rel="nofollow">
                        <i class="fas fa-phone header-phone-icon" aria-hidden="true"></i>
                        <span class="phone-number"><?= SITE_PHONE_FORMATTED ?></span>
                    </a>
                </div>
                <div class="header-messengers" role="group" aria-label="Написать в мессенджере">
                    <a class="header-messenger header-messenger--telegram" href="<?= SITE_TELEGRAM ?>" aria-label="Написать в Telegram" title="Telegram" target="_blank" rel="noopener noreferrer">
                        <!-- Official Telegram logo: https://telegram.org/img/t_logo.svg -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 128 128" aria-hidden="true" focusable="false">
                            <defs>
                                <linearGradient id="header-telegram-gradient" x1="50%" x2="50%" y1="0%" y2="99.258%">
                                    <stop offset="0%" stop-color="#2AABEE"/>
                                    <stop offset="100%" stop-color="#229ED9"/>
                                </linearGradient>
                            </defs>
                            <g fill="none" fill-rule="evenodd">
                                <circle cx="64" cy="64" r="64" fill="url(#header-telegram-gradient)" fill-rule="nonzero"/>
                                <path fill="#FFF" fill-rule="nonzero" d="M28.9700376,63.3244248 C47.6273373,55.1957357 60.0684594,49.8368063 66.2934036,47.2476366 C84.0668845,39.855031 87.7600616,38.5708563 90.1672227,38.528 C90.6966555,38.5191258 91.8804274,38.6503351 92.6472251,39.2725385 C93.294694,39.7979149 93.4728387,40.5076237 93.5580865,41.0057381 C93.6433345,41.5038525 93.7494885,42.63857 93.6651041,43.5252052 C92.7019529,53.6451182 88.5344133,78.2034783 86.4142057,89.5379542 C85.5170662,94.3339958 83.750571,95.9420841 82.0403991,96.0994568 C78.3237996,96.4414641 75.5015827,93.6432685 71.9018743,91.2836143 C66.2690414,87.5912212 63.0868492,85.2926952 57.6192095,81.6896017 C51.3004058,77.5256038 55.3966232,75.2369981 58.9976911,71.4967761 C59.9401076,70.5179421 76.3155302,55.6232293 76.6324771,54.2720454 C76.6721165,54.1030573 76.7089039,53.4731496 76.3346867,53.1405352 C75.9604695,52.8079208 75.4081573,52.921662 75.0095933,53.0121213 C74.444641,53.1403447 65.4461175,59.0880351 48.0140228,70.8551922 C45.4598218,72.6091037 43.1463059,73.4636682 41.0734751,73.4188859 C38.7883453,73.3695169 34.3926725,72.1268388 31.1249416,71.0646282 C27.1169366,69.7617838 23.931454,69.0729605 24.208838,66.8603276 C24.3533167,65.7078514 25.9403832,64.5292172 28.9700376,63.3244248 Z"/>
                            </g>
                        </svg>
                    </a>
                    <a class="header-messenger header-messenger--whatsapp" href="<?= pageEscape($publicWhatsAppUrl) ?>" aria-label="Написать в WhatsApp" title="WhatsApp" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    </a>
                    <a class="header-messenger header-messenger--max" href="<?= SITE_MAXIM ?>" aria-label="Написать в MAX" title="MAX" target="_blank" rel="noopener noreferrer">
                        <img src="/maxim.png?v=d73830b0" alt="" width="64" height="64" decoding="async">
                    </a>
                </div>
                <button class="btn btn-primary header-callback" type="button" aria-haspopup="dialog" aria-controls="callbackModal" onclick="openModal('callback')">
                    <i class="fas fa-phone" aria-hidden="true"></i> Заказать звонок
                </button>
            </nav>
        </div>
    </div>
</header>
