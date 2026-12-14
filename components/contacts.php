<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
<!-- СЕКЦИЯ КОНТАКТЫ -->
<section class="section contacts" id="contacts">
    <div class="container">
        <div class="contacts-grid">
            <div class="contacts-info">
                <h2><span>СВЯЖИТЕСЬ</span> С НАМИ</h2>
                <p data-ui="contacts-intro">
                    Работаем 24/7 без выходных. Приедем в любое удобное время.
                </p>
                
                <div class="contacts-list">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i aria-hidden="true" class="fas fa-phone"></i>
                        </div>
                        <div class="contact-text">
                            <strong><a class="contact-link" href="tel:+7<?= substr(SITE_PHONE, 1) ?>"><?= SITE_PHONE_FORMATTED ?></a></strong>
                            <span data-ui="contact-note">На связи 24/7</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i aria-hidden="true" class="fab fa-telegram"></i>
                        </div>
                        <div class="contact-text">
                            <strong><a class="contact-link" href="<?= SITE_TELEGRAM ?>" target="_blank" rel="noopener noreferrer">Telegram</a></strong>
                            <span data-ui="contact-note">Быстрый ответ за 1 минуту</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i aria-hidden="true" class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <strong data-ui="contact-email"><a class="contact-link" href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></strong>
                            <span data-ui="contact-note">Ответ в течение часа</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i aria-hidden="true" class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <strong>Санкт-Петербург</strong>
                            <span data-ui="contact-note">Выезд в любой район</span>
                        </div>
                    </div>
                </div>
                
                <div class="contacts-actions">
                    <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="callbackModal" onclick="openModal('callback')">
                        <i aria-hidden="true" class="fas fa-phone"></i> Заказать звонок
                    </button>
                    <button class="btn btn-primary" type="button" aria-haspopup="dialog" aria-controls="estimateModal" onclick="openModal('estimate')">
                        <i class="fas fa-calculator" aria-hidden="true"></i> Оценить авто
                    </button>
                </div>
            </div>
            
            <div class="contacts-map">
                <iframe src="https://yandex.ru/map-widget/v1/?ll=30.315868%2C59.939095&amp;z=10&amp;l=map" 
                        title="Карта Санкт-Петербурга"
                        allowfullscreen
                        loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</section>
