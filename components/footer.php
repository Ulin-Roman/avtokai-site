<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
<!-- ФУТЕР -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-logo">
                    <div class="footer-logo-img">
                        <img src="/img/optimized/logo.webp?v=b841bce2" srcset="/img/optimized/logo-224w.webp 224w, /img/optimized/logo.webp?v=b841bce2 440w" sizes="auto, 220px" alt="Автокай — выкуп авто" width="440" height="247" decoding="async" loading="lazy">
                    </div>
                </div>
                <p class="footer-about">
                    Срочный выкуп автомобилей в Санкт-Петербурге и Ленинградской области. 
                    Деньги в день обращения. Бесплатный выезд оценщика. Работаем 24/7.
                </p>
            </div>
            
            <details class="footer-link-group" open>
                <summary><h2 class="footer-title">Выкуп и продажа<svg class="footer-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg></h2></summary>
                <ul class="footer-links">
                    <?php foreach ($campaignSlugs as $slug): ?>
                    <li><a href="/<?= $slug ?>/"><i class="fas fa-chevron-right" aria-hidden="true"></i> <?= pageEscape($campaignPages[$slug]['hero_title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>

            <details class="footer-link-group" open>
                <summary><h2 class="footer-title">Быстрые ссылки<svg class="footer-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg></h2></summary>
                <ul class="footer-links">
                    <li><a href="/"><i aria-hidden="true" class="fas fa-chevron-right"></i> Главная</a></li>
                    <li><a href="#form"><i aria-hidden="true" class="fas fa-chevron-right"></i> Оценка онлайн</a></li>
                    <li><a href="<?= $homeAnchorPrefix ?>#cases"><i aria-hidden="true" class="fas fa-chevron-right"></i> Кейсы</a></li>
                    <li><a href="<?= $homeAnchorPrefix ?>#reviews"><i aria-hidden="true" class="fas fa-chevron-right"></i> Отзывы</a></li>
                    <li><a href="#steps"><i aria-hidden="true" class="fas fa-chevron-right"></i> Как мы работаем</a></li>
                    <li><a href="#faq"><i aria-hidden="true" class="fas fa-chevron-right"></i> Вопросы</a></li>
                    <li><a href="#contacts"><i aria-hidden="true" class="fas fa-chevron-right"></i> Контакты</a></li>
                </ul>
            </details>
            
            <details class="footer-link-group" open>
                <summary><h2 class="footer-title">Выкуп авто<svg class="footer-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg></h2></summary>
                <ul class="footer-links">
                    <?php foreach ($serviceSlugs as $slug): ?>
                    <li><a href="/<?= $slug ?>/"><i class="fas fa-chevron-right" aria-hidden="true"></i> <?= pageEscape($servicePages[$slug]['nav']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
            
            <div>
                <h2 class="footer-title">Контакты</h2>
                <a href="tel:+7<?= substr(SITE_PHONE, 1) ?>" class="footer-phone" rel="nofollow"><?= SITE_PHONE_FORMATTED ?></a>
                <p data-ui="footer-availability">На связи 24/7</p>
                
                <p data-ui="footer-mail">
                    <i aria-hidden="true" class="fas fa-envelope" data-ui="footer-mail-icon"></i>
                    <a class="contact-link" href="mailto:<?= SITE_EMAIL ?>" data-ui="footer-mail-link"><?= SITE_EMAIL ?></a>
                </p>
                
                <p data-ui="footer-address">
                    <i aria-hidden="true" class="fas fa-map-marker-alt" data-ui="accent-icon"></i>
                    <span>СПб, м. Московская</span>
                </p>
                
                <div class="footer-social">
                    <a href="<?= SITE_TELEGRAM ?>" class="social-icon social-icon--telegram" aria-label="Написать в Telegram" title="Telegram" target="_blank" rel="noopener noreferrer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 128 128" aria-hidden="true" focusable="false">
<defs>
<linearGradient id="footer-telegram-gradient" x1="50%" x2="50%" y1="0%" y2="99.258%">
<stop offset="0%" stop-color="#2AABEE"/>
<stop offset="100%" stop-color="#229ED9"/>
</linearGradient>
</defs>
<g fill="none" fill-rule="evenodd">
<circle cx="64" cy="64" r="64" fill="url(#footer-telegram-gradient)" fill-rule="nonzero"/>
<path fill="#FFF" fill-rule="nonzero" d="M28.9700376,63.3244248 C47.6273373,55.1957357 60.0684594,49.8368063 66.2934036,47.2476366 C84.0668845,39.855031 87.7600616,38.5708563 90.1672227,38.528 C90.6966555,38.5191258 91.8804274,38.6503351 92.6472251,39.2725385 C93.294694,39.7979149 93.4728387,40.5076237 93.5580865,41.0057381 C93.6433345,41.5038525 93.7494885,42.63857 93.6651041,43.5252052 C92.7019529,53.6451182 88.5344133,78.2034783 86.4142057,89.5379542 C85.5170662,94.3339958 83.750571,95.9420841 82.0403991,96.0994568 C78.3237996,96.4414641 75.5015827,93.6432685 71.9018743,91.2836143 C66.2690414,87.5912212 63.0868492,85.2926952 57.6192095,81.6896017 C51.3004058,77.5256038 55.3966232,75.2369981 58.9976911,71.4967761 C59.9401076,70.5179421 76.3155302,55.6232293 76.6324771,54.2720454 C76.6721165,54.1030573 76.7089039,53.4731496 76.3346867,53.1405352 C75.9604695,52.8079208 75.4081573,52.921662 75.0095933,53.0121213 C74.444641,53.1403447 65.4461175,59.0880351 48.0140228,70.8551922 C45.4598218,72.6091037 43.1463059,73.4636682 41.0734751,73.4188859 C38.7883453,73.3695169 34.3926725,72.1268388 31.1249416,71.0646282 C27.1169366,69.7617838 23.931454,69.0729605 24.208838,66.8603276 C24.3533167,65.7078514 25.9403832,64.5292172 28.9700376,63.3244248 Z"/>
</g>
</svg>
                    </a>
                    <a href="<?= pageEscape($publicWhatsAppUrl) ?>" class="social-icon social-icon--whatsapp" aria-label="Написать в WhatsApp" title="WhatsApp" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    </a>
                    <a href="<?= SITE_MAXIM ?>" class="social-icon social-icon--max" aria-label="Написать в MAX" title="MAX" target="_blank" rel="noopener noreferrer">
                        <img src="/maxim.png?v=d73830b0" alt="" width="64" height="64" decoding="async">
                    </a>
                </div>
            </div>
        </div>
        
        <!-- SEO ТЕКСТ -->
        <div class="seo-text">
            <div class="container">
                <div class="seo-content" id="seoContent">
                    <?php if (!$isHomeHero): ?>
                    <h3 data-ui="footer-heading"><?= pageEscape($footerTopicTitle) ?></h3>
                    <?php foreach ($footerTopicParagraphs as $paragraph): ?><p><?= pageEscape($paragraph) ?></p><?php endforeach; ?>
                    <?php else: ?>
                    <h3 data-ui="footer-heading">Срочный выкуп авто в Санкт-Петербурге и Ленинградской области</h3>
                    <p>Компания «Автокай» — это профессиональный и быстрый выкуп автомобилей в Санкт-Петербурге и Ленинградской области. Мы работаем 24/7 без выходных и праздников. Наша специализация — срочный выкуп авто в любом состоянии: битые, кредитные, не на ходу, с пробегом, после ДТП, арестованные, с запретом на регистрацию, коммерческий транспорт и китайские автомобили.</p>
                    <p>Почему выбирают именно нас? Во-первых, мы предлагаем до 95% рыночной стоимости автомобиля. Во-вторых, деньги вы получаете в день сделки — наличными или переводом на карту. В-третьих, мы бесплатно вызываем эвакуатор, если ваше авто не на ходу, и самостоятельно снимаем его с учета в ГИБДД. Вам не нужно посещать ведомства — мы всё делаем сами.</p>
                    <p>Мы ценим ваше время: оценка по фото занимает всего 5 минут, выезд оценщика — 30–40 минут в любую точку СПб и ЛО. Оформление договора купли-продажи происходит на месте. Никаких скрытых комиссий и дополнительных платежей. Вы получаете сумму, согласованную по итогам оценки.</p>
                    <p>С нами сотрудничают частные лица, автопарки, таксопарки, лизинговые компании. Мы выкупаем как отечественные, так и импортные автомобили любых марок и годов выпуска. Работаем с залоговыми авто и кредитными обязательствами — сами погашаем остаток кредита в банке, остаток отдаем вам.</p>
                    <p>«Автокай» — это прозрачность, честность и скорость. Оставьте заявку на сайте или позвоните по номеру <a class="contact-link" href="tel:+7<?= substr(SITE_PHONE, 1) ?>"><?= SITE_PHONE_FORMATTED ?></a>, чтобы получить бесплатную оценку вашего автомобиля прямо сейчас!</p>
                    <?php endif; ?>
                </div>
                <button type="button" class="seo-toggle" id="seoToggle" aria-expanded="false" aria-controls="seoContent" onclick="toggleSeoText()">
                    <span>Читать далее</span>
                    <i aria-hidden="true" class="fas fa-chevron-down"></i>
                </button>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p><a href="https://romanulin.ru/" target="_blank" rel="noopener noreferrer">© <?= date('Y') ?> Автокай</a> — Срочный выкуп авто в СПб. Все права защищены.</p>
            <p class="footer-legal" data-ui="footer-small-print">
                <a href="#" onclick="openModal('policy'); return false;" data-ui="footer-policy">Политика конфиденциальности</a> 
                <a href="#" onclick="openModal('agreement'); return false;" data-ui="footer-policy">Пользовательское соглашение</a>
                <button type="button" class="cookie-info-link" id="cookieInfoLink" aria-controls="cookieNotice">Cookies</button>
            </p>
        </div>
    </div>
</footer>
