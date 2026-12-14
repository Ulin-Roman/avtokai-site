<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
<!-- СЕКЦИЯ FAQ -->
<section class="section faq" id="faq">
    <div class="container">
        <?php if ($pageFaqs !== null): ?>
        <h2 class="section-title"><?= pageEscape($pageFaqTitle) ?></h2>
        <p class="section-subtitle">Коротко об оценке, осмотре и условиях выкупа.</p>
        <div class="faq-grid">
            <?php foreach ($pageFaqs as $index => $faq): ?>
            <div class="faq-item">
                <div class="faq-question" role="button" tabindex="0" aria-expanded="false" aria-controls="topic-faq-answer-<?= $index ?>">
                    <h3><?= pageEscape($faq['question']) ?></h3>
                    <i class="fas fa-chevron-down" aria-hidden="true"></i>
                </div>
                <div class="faq-answer" id="topic-faq-answer-<?= $index ?>"><p><?= pageEscape($faq['answer']) ?></p></div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <h2 class="section-title">
            ЧАСТО <span>СПРАШИВАЮТ</span>
        </h2>
        <p class="section-subtitle">
            Напишите нам в любом мессенджере — ответим за 1 минуту
        </p>
        
        <div class="faq-grid">
            <div class="faq-item">
                <div class="faq-question" role="button" tabindex="0" aria-expanded="false" aria-controls="home-faq-answer-1">
                    <h3>Можно продать автомобиль без ПТС?</h3>
                    <i aria-hidden="true" class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer" id="home-faq-answer-1">
                    <p>Да, мы выкупаем авто без ПТС. Если документ утерян — поможем восстановить. 
                    Если авто в залоге — работаем с банками. В любом случае найдем решение.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question" role="button" tabindex="0" aria-expanded="false" aria-controls="home-faq-answer-2">
                    <h3>Как происходит оценка автомобиля?</h3>
                    <i aria-hidden="true" class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer" id="home-faq-answer-2">
                    <p>Два варианта: 1) По фото в WhatsApp/Telegram или любой другой мессенджер — предварительная цена за 5 минут. 
                    2) Бесплатный выезд оценщика — точная цена на месте. Осмотр занимает 15-20 минут.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question" role="button" tabindex="0" aria-expanded="false" aria-controls="home-faq-answer-3">
                    <h3>Выкупаете кредитные авто?</h3>
                    <i aria-hidden="true" class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer" id="home-faq-answer-3">
                    <p>Да, это наша специализация. Мы сами связываемся с банком, запрашиваем сумму остатка, 
                    переводим деньги банку, остаток — вам. Никаких кредитов на вас не переоформляем.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question" role="button" tabindex="0" aria-expanded="false" aria-controls="home-faq-answer-4">
                    <h3>Какие документы нужны для сделки?</h3>
                    <i aria-hidden="true" class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer" id="home-faq-answer-4">
                    <p>Обычно для оформления нужны паспорт продавца, ПТС и СТС. Если одного из документов нет, сообщите об этом заранее — уточним порядок оформления. Если собственник не один — 
                    нужны паспорта всех собственников или доверенность. Если авто в браке — согласие супруга.</p>
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question" role="button" tabindex="0" aria-expanded="false" aria-controls="home-faq-answer-5">
                    <h3>Есть ли скрытые комиссии?</h3>
                    <i aria-hidden="true" class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer" id="home-faq-answer-5">
                    <p>Нет. Называем финальную цену и платим ровно столько. Никаких процентов за снятие с учета, 
                    эвакуатор, оформление — всё бесплатно. Вы получаете ту сумму, о которой договорились.</p>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<!-- ========== СЕКЦИЯ 6 ПРИЧИН РАБОТАТЬ С НАМИ ========== -->
<section class="section benefits" id="benefits">
    <div class="container">
        <h2 class="section-title">
            <span>6 ПРИЧИН</span> РАБОТАТЬ С НАМИ
        </h2>
        <p class="section-subtitle">
            Мы ценим ваше время и предлагаем лучшие условия на рынке автовыкупа
        </p>
        
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i aria-hidden="true" class="fas fa-money-bill-wave"></i>
                </div>
                <h3>Деньги сразу</h3>
                <p>Наличные или перевод на карту в день сделки. Без задержек и скрытых комиссий.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <svg class="benefit-tow-icon" viewBox="0 0 64 48" width="60" height="48" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M3 30h40V17h10l9 11v9h-3M3 30v7h3m14 0h26M48 21h3l6 7h-9z"/>
                        <circle cx="13" cy="37" r="5"/><circle cx="53" cy="37" r="5"/>
                        <path d="M5 23v-6h4l5-8h15l7 8h3v7h-2M5 23h2m10 1h10M12 17h21m-11-7v7"/>
                        <circle cx="12" cy="24" r="3.5"/><circle cx="32" cy="24" r="3.5"/>
                    </svg>
                </div>
                <h3>Эвакуатор бесплатно</h3>
                <p>Если авто не на ходу — привезем за наш счет. Экономия от 5000₽.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i aria-hidden="true" class="fas fa-camera"></i>
                </div>
                <h3>Онлайн-оценка</h3>
                <p>Узнайте цену за 5 минут по фото. Точность 97%.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i aria-hidden="true" class="fas fa-file-signature"></i>
                </div>
                <h3>Юридическая чистота</h3>
                <p>Оформляем по регламенту ГИБДД. Проверка на штрафы и запреты.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i aria-hidden="true" class="fas fa-clock"></i>
                </div>
                <h3>Работаем 24/7</h3>
                <p>В любое время, даже ночью и в праздники. Без выходных.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i aria-hidden="true" class="fas fa-shield-alt"></i>
                </div>
                <h3>Снимем с учета</h3>
                <p>Полное сопровождение в ГИБДД. Сохраняем номера. Работаем 24/7.</p>
            </div>
        </div>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>
