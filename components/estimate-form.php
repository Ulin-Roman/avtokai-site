<?php
if (!defined('AVTOKAI_RENDER')) { http_response_code(404); exit; }
?>
            <div class="hero-form" id="form">
                <div class="form-card">
                    <h2 class="form-title" id="estimateTitle" tabindex="-1" data-modal-initial-focus>
                        <i aria-hidden="true" class="fas fa-bolt"></i> УЗНАТЬ СТОИМОСТЬ
                    </h2>
                    
                    <form id="orderForm" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="submit_order">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['form_token'] ?>">
                        <input type="hidden" name="submission_id" value="<?= bin2hex(random_bytes(16)) ?>">
                        <input type="hidden" name="form_time" value="<?= $form_time ?>">
                        
                        <div hidden aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <input type="text" name="name" id="name" placeholder="Ваше имя" maxlength="100" pattern="(?=.*\p{L})[\p{L}\p{M} '\u2019\u02BC\-]{1,100}" title="Буквы, пробелы, дефис или апостроф — без цифр" data-person-name required aria-label="Ваше имя" autocomplete="name">
                                <i aria-hidden="true" class="fas fa-user"></i>
                            </div>
                            <div class="form-group">
                                <input type="tel" name="phone" id="phone" placeholder="+7 (___) ___-__-__" required aria-label="Номер телефона" autocomplete="tel">
                                <i aria-hidden="true" class="fas fa-phone"></i>
                            </div>
                            <div class="form-group">
                                <input type="text" name="car_brand" maxlength="120" placeholder="Марка и модель" aria-label="Марка и модель">
                                <i aria-hidden="true" class="fas fa-car"></i>
                            </div>
                            <div class="form-group">
                                <input type="text" name="car_year" placeholder="Год выпуска" aria-label="Год выпуска" inputmode="numeric" maxlength="4" pattern="[0-9]{4}" data-digits-max="4" data-year-max="<?= (int)date('Y') + 1 ?>" title="Год выпуска: от 1886 до <?= (int)date('Y') + 1 ?>">
                                <i aria-hidden="true" class="fas fa-calendar"></i>
                            </div>
                            <div class="form-group">
                                <input type="text" name="car_mileage" placeholder="Пробег, км" aria-label="Пробег в километрах" inputmode="numeric" maxlength="7" pattern="[0-9]{1,7}" data-digits-max="7">
                                <i aria-hidden="true" class="fas fa-tachometer-alt"></i>
                            </div>
                            <div class="form-group">
                                <select name="car_condition" aria-label="Состояние авто">
                                    <option value="">Состояние авто</option>
                                    <option value="perfect">Отличное</option>
                                    <option value="good">Хорошее</option>
                                    <option value="accident">Битое/ДТП</option>
                                    <option value="not_driving">Не на ходу</option>
                                    <option value="credit">Кредитное</option>
                                </select>
                            </div>
                            
                            <div class="form-group" data-ui="price-wide">
                                <input type="text" name="desired_price" id="desired_price" placeholder="Желаемая цена, ₽" inputmode="numeric" maxlength="10" pattern="[0-9]{1,10}" data-digits-max="10" aria-label="Желаемая цена в рублях">
                                <i aria-hidden="true" class="fas fa-ruble-sign"></i>
                            </div>
                            
                            <div class="form-group photo-upload-group">
                                <div class="photo-upload-area" id="photoDropArea" role="button" tabindex="0" aria-label="Добавить фотографии автомобиля" onkeydown="if(event.key === 'Enter' || event.key === ' '){event.preventDefault();document.getElementById('carPhotos').click();}" onclick="document.getElementById('carPhotos').click()">
                                    <span data-ui="upload-caption">📸 Добавить фото авто</span>
                                    <span class="photo-hint">JPG, PNG, WEBP, GIF · до 20 фото, всего до 19 МБ</span>
                                    <span class="photo-counter" id="photoCounter" data-ui="initially-hidden">0/20</span>
                                    <input type="file" name="car_photos[]" id="carPhotos" accept="image/jpeg,image/png,image/webp,image/gif" multiple data-ui="initially-hidden">
                                </div>
                                
                                <div id="photoGallery" class="photo-gallery"></div>
                            </div>
                        </div>
                        
                        <button type="submit" id="submitBtn" class="btn btn-primary btn-block" disabled>
                            <i aria-hidden="true" class="fas fa-calculator"></i> ОЦЕНИТЬ АВТО — БЕСПЛАТНО
                        </button>
                        
                        <p class="form-consent">
                            <i aria-hidden="true" class="fas fa-lock" data-ui="accent-icon"></i>
                            Отправляя форму, вы соглашаетесь с 
                            <a href="#" onclick="openModal('policy'); return false;" data-ui="consent-policy">политикой конфиденциальности</a>
                        </p>
                    </form>
                </div>
            </div>
