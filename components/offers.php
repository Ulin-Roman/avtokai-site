<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
<!-- ГОРЯЧАЯ ЗАЯВКА -->
<section class="hot-lead" id="hot-lead">
    <div class="container">
        <div class="hot-lead-box">
            <div class="hot-lead-text">
                <span class="hot-lead-badge"><i aria-hidden="true" class="fas fa-fire"></i> Горячая заявка</span>
            <h2>На сегодня осталось выездов оценщика: <b id="slotsLeft">1</b></h2>
                <p>Оставьте заявку сейчас, и мы закрепим за вами свободное время выезда.</p>
            </div>
            <button class="btn btn-primary hot-lead-btn" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<!-- СЕКЦИЯ ВЫКУПАЕМ ЛЮБЫЕ АВТО -->
<section class="section specialization" id="specialization">
    <div class="container">
        <h2 class="section-title">
            ВЫКУПАЕМ <span>ЛЮБЫЕ АВТО</span>
        </h2>
        <p class="section-subtitle">
            Специализируемся на сложных случаях. Работаем со всеми состояниями и документами.
        </p>
        
        <div class="special-grid">
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-car"></i>
                <h3>Целые</h3>
                <p>Без повреждений, в идеальном состоянии</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-crash"></i>
                <h3>Битые / ДТП</h3>
                <p>Любые повреждения, тотальные</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-building"></i>
                <h3>Кредитные</h3>
                <p>С невыплаченным кредитом, залоговые</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-tools"></i>
                <h3>Не на ходу</h3>
                <p>Сломанные, после пожара, затопления</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-file-invoice"></i>
                <h3>С запретами</h3>
                <p>Ограничения ГИБДД, аресты</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-truck"></i>
                <h3>Коммерческие</h3>
                <p>Грузовики, автобусы, спецтехника</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-flag"></i>
                <h3>Китайские авто</h3>
                <p>Haval, Geely, Chery, Exeed</p>
            </div>
            <div class="special-card">
                <i aria-hidden="true" class="fas fa-key"></i>
                <h3>Без документов</h3>
                <p>Потерян ПТС, СТС, дубликаты</p>
            </div>
        </div>
        <div class="section-cta">
            <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
            </button>
        </div>
    </div>
</section>

<?php if ($isStationHero && $currentSlug === 'Krestovskiy_ostrov'): ?>
<section class="section" aria-labelledby="krestovsky-visit-title">
    <div class="container station-seo-content">
        <h2 id="krestovsky-visit-title">Где показать машину на Крестовском острове</h2>
        <p>Если автомобиль стоит на Морском проспекте или у Южной дороги, пришлите точку на карте и фото въезда. Уточните, с какой стороны подъехать к машине и нужен ли пропуск. Это поможет оценщику сразу найти нужную парковку.</p>
        <p>Для осмотра в паркинге укажите этаж, номер места и ограничение по высоте на въезде. Если <a href="/vykup-neispravnyh-avto/">машина не заводится</a>, сообщите, можно ли перевести коробку в нейтраль и повернуть руль. По этим данным заранее обсудим, как вывезти автомобиль.</p>
    </div>
</section>
<?php endif; ?>

<?php if ($isStationHero && $currentSlug === 'Chernyshevskaya'): ?>
<section class="section" aria-labelledby="chernyshevskaya-visit-title">
    <div class="container station-seo-content">
        <h2 id="chernyshevskaya-visit-title">Как договориться об осмотре у метро «Чернышевская»</h2>
        <p>Оценщик выезжает к месту стоянки, в том числе на Фурштатскую, Кирочную и Шпалерную улицы. Пришлите фото для предварительной оценки и укажите улицу и номер дома.</p>
        <p>Если машина не на ходу, опишите неисправность и подъезд к ней. Заранее согласуем подачу бесплатного эвакуатора.</p>
    </div>
</section>
<?php endif; ?>
