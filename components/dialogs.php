<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
<section class="cookie-notice" id="cookieNotice" role="region" aria-labelledby="cookieNoticeTitle" hidden data-nosnippet>
    <div class="cookie-notice-copy">
        <h2 id="cookieNoticeTitle">Мы используем cookies</h2>
        <p>Cookies помогают сайту работать, а нам — анализировать посещаемость и обращения.
            Подробнее — в <a href="#" onclick="openModal('policy'); return false;" aria-haspopup="dialog" aria-controls="policyModal">политике конфиденциальности</a>.</p>
    </div>
    <button type="button" class="btn btn-primary" id="cookieNoticeAccept">Понятно</button>
</section>

<!-- МОДАЛКА ОЦЕНКИ: СЮДА ВРЕМЕННО ПЕРЕНОСИТСЯ ОБЩАЯ ФОРМА -->
<div class="modal<?= $isPhoneHero ? ' modal--phone-estimate' : '' ?>" id="estimateModal" role="dialog" aria-modal="true" aria-labelledby="estimateTitle">
    <div class="modal-content estimate-dialog">
        <button type="button" class="modal-close" aria-label="Закрыть оценку авто" onclick="closeModal('estimate')">&times;</button>
        <div class="estimate-modal-body" id="estimateFormHost"></div>
    </div>
</div>

<!-- МОДАЛКА ЗВОНКА -->
<div class="modal" id="callbackModal" role="dialog" aria-modal="true" aria-labelledby="callbackTitle">
    <div class="modal-content">
        <button type="button" class="modal-close" aria-label="Закрыть" onclick="closeModal('callback')">&times;</button>
        <h3 id="callbackTitle" tabindex="-1" data-modal-initial-focus>Заказать звонок</h3>
        <p class="callback-intro">Оставьте номер — мы перезвоним через 1 минуту</p>
        
        <form id="callbackForm" method="post" class="callback-form">
            <input type="hidden" name="action" value="submit_callback">
            <input type="hidden" name="submission_id" value="<?= bin2hex(random_bytes(16)) ?>">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['form_token'] ?>">
            
            <div hidden aria-hidden="true">
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </div>
            
            <div class="form-group">
                <input type="text" name="name" id="callbackName" placeholder="Ваше имя" maxlength="100" pattern="(?=.*\p{L})[\p{L}\p{M} '\u2019\u02BC\-]{1,100}" title="Буквы, пробелы, дефис или апостроф — без цифр" data-person-name required aria-label="Ваше имя" autocomplete="name">
                <i aria-hidden="true" class="fas fa-user"></i>
            </div>
            <div class="form-group">
                <input type="tel" name="phone" id="callbackPhone" placeholder="+7 (___) ___-__-__" required aria-label="Номер телефона" autocomplete="tel">
                <i aria-hidden="true" class="fas fa-phone"></i>
            </div>
            <button type="submit" id="callbackSubmitBtn" class="btn btn-primary btn-block" disabled>
                <i aria-hidden="true" class="fas fa-phone"></i> Перезвоните мне
            </button>
            
            <p class="callback-policy">
                Отправляя форму, вы соглашаетесь с 
                <a href="#" onclick="openModal('policy'); return false;" data-ui="consent-policy">политикой конфиденциальности</a>
            </p>
        </form>
    </div>
</div>

<!-- МОДАЛКА УСПЕХА -->
<div class="modal" id="successModal" role="dialog" aria-modal="true" aria-label="Заявка принята">
    <div class="modal-content" data-ui="success-panel">
        <button type="button" class="modal-close" aria-label="Закрыть" onclick="closeModal('success')">&times;</button>
        <i aria-hidden="true" class="fas fa-check-circle" data-ui="success-icon"></i>
        <h3 data-ui="success-title">Спасибо за заявку!</h3>
        <p data-ui="success-copy">
            Ваша заявка успешно отправлена!<br>Мы свяжемся с вами в ближайшее время.
        </p>
        <button class="btn btn-primary" onclick="closeModal('success')">
            Хорошо
        </button>
    </div>
</div>

<!-- МОДАЛКА ПОЛИТИКИ КОНФИДЕНЦИАЛЬНОСТИ -->
<div class="modal" id="policyModal" role="dialog" aria-modal="true" aria-label="Политика конфиденциальности" data-nosnippet>
    <div class="modal-content">
        <button type="button" class="modal-close" aria-label="Закрыть" onclick="closeModal('policy')">&times;</button>
        <h3>Политика конфиденциальности</h3>
        
        <p>Настоящая Политика конфиденциальности регулирует порядок обработки и использования персональных данных пользователей сайта https://avtokai.ru/.</p>
        
        <h4 data-ui="legal-heading">1. Сбор персональных данных</h4>
        <p>Мы собираем следующие персональные данные:</p>
        <ul class="policy-list">
            <li><i aria-hidden="true" class="fas fa-check"></i> Имя и номер телефона при заполнении форм</li>
            <li><i aria-hidden="true" class="fas fa-check"></i> Данные об автомобиле (марка, год, пробег, состояние)</li>
            <li><i aria-hidden="true" class="fas fa-check"></i> Фотографии автомобиля</li>
        </ul>
        
        <h4 data-ui="legal-heading">2. Использование данных</h4>
        <p>Персональные данные используются для:</p>
        <ul class="policy-list">
            <li><i aria-hidden="true" class="fas fa-check"></i> Связи с вами для оценки автомобиля</li>
            <li><i aria-hidden="true" class="fas fa-check"></i> Оформления сделки купли-продажи</li>
            <li><i aria-hidden="true" class="fas fa-check"></i> Отправки уведомлений о статусе заявки</li>
        </ul>
        
        <h4 data-ui="legal-heading">3. Защита данных</h4>
        <p>Мы используем современные методы шифрования и защиты данных. Ваши данные не передаются третьим лицам без вашего согласия.</p>
        
        <h4 data-ui="legal-heading">4. Хранение данных</h4>
        <p>Данные хранятся на защищенных серверах в течение срока, необходимого для выполнения услуг и соблюдения законодательства РФ.</p>
        
        <h4 data-ui="legal-heading">5. Ваши права</h4>
        <p>Вы можете запросить удаление ваших персональных данных, отправив запрос на email: <a class="contact-link" href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></p>

        <h4 data-ui="legal-heading">6. Cookies и данные браузера</h4>
        <p>Сайт использует технические cookies для работы сессии и защиты форм. Для анализа посещаемости и обращений на сайте подключены Яндекс.Метрика и Callibri.</p>
        <p>Нажатие «Понятно» сохраняет отметку об ознакомлении с уведомлением в вашем браузере на один год. Повторно открыть уведомление можно по кнопке «Cookies» в подвале сайта. Эта отметка не меняет работу подключённых сервисов аналитики.</p>
        <p>Управлять cookies и сохранёнными данными сайта можно в настройках браузера. Ограничение технических cookies может повлиять на работу форм.</p>
        
        <p data-ui="legal-update">
            <i aria-hidden="true" class="fas fa-shield-alt" data-ui="accent-icon"></i>
            Последнее обновление: 21.10.2026
        </p>
        
        <button class="btn btn-primary" onclick="closeModal('policy')" data-ui="legal-confirm">
            Закрыть
        </button>
    </div>
</div>

<!-- МОДАЛКА ПОЛЬЗОВАТЕЛЬСКОГО СОГЛАШЕНИЯ -->
<div class="modal" id="agreementModal" role="dialog" aria-modal="true" aria-label="Пользовательское соглашение" data-nosnippet>
    <div class="modal-content">
        <button type="button" class="modal-close" aria-label="Закрыть" onclick="closeModal('agreement')">&times;</button>
        <h3>Пользовательское соглашение</h3>
        
        <p>Настоящее Пользовательское соглашение регулирует отношения между компанией «Автокай» и пользователем сайта https://avtokai.ru/.</p>
        
        <h4 data-ui="legal-heading">1. Общие положения</h4>
        <p>1.1. Используя сайт, вы подтверждаете свое согласие с условиями настоящего соглашения.</p>
        <p>1.2. Компания оставляет за собой право изменять условия соглашения без уведомления пользователей.</p>
        
        <h4 data-ui="legal-heading">2. Обязательства компании</h4>
        <p>2.1. Компания обязуется предоставить услуги по оценке и выкупу автомобиля в соответствии с заявкой.</p>
        <p>2.2. Компания гарантирует конфиденциальность персональных данных пользователя.</p>
        <p>2.3. Компания обязуется выплатить согласованную сумму за автомобиль в день сделки.</p>
        
        <h4 data-ui="legal-heading">3. Обязательства пользователя</h4>
        <p>3.1. Пользователь гарантирует достоверность предоставленной информации об автомобиле.</p>
        <p>3.2. Пользователь подтверждает свое право на продажу автомобиля и отсутствие ограничений.</p>
        <p>3.3. Пользователь обязуется предоставить все необходимые документы для оформления сделки.</p>
        
        <h4 data-ui="legal-heading">4. Порядок оказания услуг</h4>
        <p>4.1. Оценка автомобиля производится на основании предоставленных фото или осмотра.</p>
        <p>4.2. Окончательная цена фиксируется в договоре купли-продажи.</p>
        <p>4.3. Оплата производится наличными или переводом на банковскую карту.</p>
        
        <h4 data-ui="legal-heading">5. Ответственность сторон</h4>
        <p>5.1. Компания не несет ответственности за технические сбои в работе сайта.</p>
        <p>5.2. Пользователь несет ответственность за достоверность предоставленных документов.</p>
        
        <p data-ui="legal-update">
            <i aria-hidden="true" class="fas fa-gavel" data-ui="accent-icon"></i>
            Последнее обновление: 01.03.2025
        </p>
        
        <button class="btn btn-primary" onclick="closeModal('agreement')" data-ui="legal-confirm">
            Закрыть
        </button>
    </div>
</div>
