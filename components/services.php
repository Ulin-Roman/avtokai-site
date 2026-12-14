<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
<!-- ЭВАКУАТОР -->
<section class="section evac" id="evac">
    <div class="container">
        <h2 class="section-title">НАШ <span>ЭВАКУАТОР</span></h2>
        <p class="section-subtitle">Приезжаем сами и бесплатно забираем авто, даже если оно не на ходу</p>
        <div class="evac-grid">
            <picture>
                <source type="image/webp" srcset="/img/optimized/evac1-480w.webp 480w, /img/optimized/evac1-800w.webp 800w, /img/optimized/evac1-1400w.webp 1400w" sizes="auto, (max-width: 480px) calc(100vw - 30px), (max-width: 768px) calc(100vw - 40px), (max-width: 1300px) calc(100vw - 50px), 1250px">
                <img class="evac-main" src="/img/evac1.jpg" alt="Эвакуатор Автокай с автомобилем" loading="lazy" width="1400" height="1050" decoding="async">
            </picture>
            <picture>
                <source type="image/webp" srcset="/img/optimized/evac2-400w.webp 400w, /img/optimized/evac2-900w.webp 900w" sizes="auto, (max-width: 480px) calc(50vw - 23px), (max-width: 768px) calc(50vw - 28px), (max-width: 1300px) calc(50vw - 33px), 617px">
                <img src="/img/evac2.jpg" alt="Эвакуатор Автокай" loading="lazy" width="900" height="675" decoding="async">
            </picture>
            <picture>
                <source type="image/webp" srcset="/img/optimized/evac3-400w.webp 400w, /img/optimized/evac3-900w.webp 900w" sizes="auto, (max-width: 480px) calc(50vw - 23px), (max-width: 768px) calc(50vw - 28px), (max-width: 1300px) calc(50vw - 33px), 617px">
                <img src="/img/evac3.jpg" alt="Эвакуатор Автокай" loading="lazy" width="900" height="675" decoding="async">
            </picture>
        </div>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<!-- КОМАНДА -->
<section class="section team" id="team">
    <div class="container">
        <h2 class="section-title">НАША <span>КОМАНДА</span></h2>
        <div class="team-grid">
            <div class="team-card"><img src="/img/team1.webp" alt="Евгений" loading="lazy" width="400" height="400" decoding="async"><h3>Евгений, 33 года</h3><p>Опыт в автовыкупах более 5 лет</p></div>
            <div class="team-card"><img src="/img/team2.webp" alt="Сергей" loading="lazy" width="400" height="400" decoding="async"><h3>Сергей, 35 лет</h3><p>Опыт в автобизнесе более 7 лет</p></div>
            <div class="team-card"><img src="/img/team3.webp" alt="Сергей" loading="lazy" width="400" height="400" decoding="async"><h3>Сергей, 50 лет</h3><p>Опыт в продажах более 20 лет</p></div>
            <div class="team-card"><img src="/img/team4.webp" alt="Кай" loading="lazy" width="400" height="400" decoding="async"><h3>Кай, 28 лет</h3><p>Опыт в продажах 5 лет</p></div>
        </div>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<!-- СЕКЦИЯ ЭТАПЫ -->
<section class="section steps" id="steps">
    <div class="container">
        <h2 class="section-title">
            КАК МЫ <span>РАБОТАЕМ</span>
        </h2>
        <p class="section-subtitle">
            Всего 4 шага и деньги у вас
        </p>
        
        <div class="steps-grid">
            <div class="step-item">
                <div class="step-number"><svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M41 23c0 8.3-7.6 15-17 15h-5l-10 6 3-10c-3.2-2.7-5-6.7-5-11 0-8.3 7.6-15 17-15s17 6.7 17 15Z"/><circle cx="17" cy="23" r="1.7" fill="currentColor" stroke="none"/><circle cx="24" cy="23" r="1.7" fill="currentColor" stroke="none"/><circle cx="31" cy="23" r="1.7" fill="currentColor" stroke="none"/></svg></div>
                <h3>Оставьте заявку</h3>
                <?php if ($isHomeHero): ?>
                <p>Позвоните или заполните форму на сайте.</p>
                <?php else: ?>
                <p>Позвоните или заполните форму на сайте</p>
                <?php endif; ?>
            </div>
            <div class="step-item">
                <div class="step-number"><svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 42H9a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3h24a3 3 0 0 1 3 3v11M12 11h18v7H12zM13 25h1m7 0h1m-9 6h1m7 0h1m-9 6h1"/><circle cx="34" cy="34" r="10"/><path d="m29 34 3 3 6-7"/></svg></div>
                <h3>Бесплатная оценка</h3>
                <?php if ($isHomeHero): ?>
                <p>Пришлем цену за 5 минут по фото или на осмотре.</p>
                <?php else: ?>
                <p>Пришлем цену за 5 минут по фото или на осмотре</p>
                <?php endif; ?>
            </div>
            <div class="step-item">
                <div class="step-number"><svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 21 5-12h19l5 12M6 21h23M6 21v13h12M10 34v5M10 27h5"/><circle cx="30" cy="29" r="9"/><path d="m37 36 7 7" stroke-width="4"/></svg></div>
                <h3>Осмотр авто</h3>
                <?php if ($isHomeHero): ?>
                <p>Выезд оценщика по СПб и Ленобласти</p>
                <?php else: ?>
                <p>Выезд эксперта в любую точку СПб и ЛО</p>
                <?php endif; ?>
            </div>
            <div class="step-item">
                <div class="step-number"><svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="4" y="15" width="32" height="25" rx="2"/><path d="M11 10h30v24M16 5h30v24M17 34V21h6a4 4 0 0 1 0 8h-6m-3 2h11"/></svg></div>
                <h3>Получите деньги</h3>
                <?php if ($isHomeHero): ?>
                <p>Наличные или перевод, договор, снятие с учета.</p>
                <?php else: ?>
                <p>Наличные или перевод, договор, снятие с учета</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<?php if ($showServiceDetails): ?>
<section class="section service-section specialization" id="service-details" aria-labelledby="service-details-title">
    <div class="container">
        <h2 class="section-title" id="service-details-title"><?= pageEscape($pageContext['context_h2']) ?></h2>
        <p class="section-subtitle"><?= pageEscape($pageContext['intro']) ?></p>
        <div class="special-grid special-grid--context">
            <?php foreach ($pageContext['cards'] as $card): ?>
            <div class="service-card">
                <i class="fas <?= pageEscape($card['icon']) ?>" aria-hidden="true"></i>
                <h3><?= pageEscape($card['title']) ?></h3>
                <p><?= pageEscape($card['text']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <nav class="context-links" aria-label="Связанные услуги">
            <?php foreach ($pageRelatedServices as $slug): ?>
            <a href="/<?= pageEscape($slug) ?>/"><?= pageEscape($relatedServiceTitles[$slug]) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</section>
<?php endif; ?>
