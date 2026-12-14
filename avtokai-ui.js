// ============================================
// ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ ДЛЯ МЕТРИКИ
// ============================================
function sendMetricaGoal(goalName, goalParams = {}) {
    goalParams = {...goalParams, landing_page: window.location.pathname};
    if (typeof ym !== 'undefined') {
        try {
            ym(106799647, 'reachGoal', goalName, goalParams);
            console.log('✅ Цель отправлена:', goalName, goalParams);
            
            // Также отправляем в dataLayer для Google Analytics если есть
            if (typeof dataLayer !== 'undefined') {
                dataLayer.push({
                    'event': 'ym_goal',
                    'goal_name': goalName,
                    'goal_params': goalParams
                });
            }
            return true;
        } catch(e) {
            console.error('Ошибка отправки цели:', e);
            return false;
        }
    } else {
        console.warn('⚠️ Метрика не загружена, сохраняем цель:', goalName);
        
        // Сохраняем в localStorage для повторной отправки
        try {
            const pendingGoals = JSON.parse(localStorage.getItem('pendingMetricaGoals') || '[]');
            pendingGoals.push({
                name: goalName,
                params: goalParams,
                timestamp: Date.now()
            });
            localStorage.setItem('pendingMetricaGoals', JSON.stringify(pendingGoals));
        } catch(e) {
            console.error('Ошибка сохранения цели:', e);
        }
        return false;
    }
}

// Отправка сохраненных целей
function processPendingGoals() {
    try {
        const pendingGoals = JSON.parse(localStorage.getItem('pendingMetricaGoals') || '[]');
        if (pendingGoals.length > 0 && typeof ym !== 'undefined') {
            pendingGoals.forEach(goal => {
                setTimeout(() => {
                    ym(106799647, 'reachGoal', goal.name, goal.params);
                    console.log('✅ Отправлена сохраненная цель:', goal.name);
                }, 1000);
            });
            localStorage.removeItem('pendingMetricaGoals');
        }
    } catch(e) {
        console.error('Ошибка обработки сохраненных целей:', e);
    }
}

// ============================================
// МАСКА ТЕЛЕФОНА
// ============================================
function parsePhoneDigits(value) {
    const text = value.trim();
    if (!/^(?:\+7)?[\d\s().\u2010-\u2015-]*$/.test(text)) return null;

    let digits = text.replace(/\D/g, '');
    if (text.startsWith('+7') || /^[78]\d{10}$/.test(digits)) {
        digits = digits.slice(1);
    }
    return digits.length <= 10 ? digits : null;
}

function formatPhoneNumber(digits) {
    if (!digits) return '';

    let formatted = `+7 (${digits.slice(0, 3)}`;
    if (digits.length > 3) formatted += `) ${digits.slice(3, 6)}`;
    if (digits.length > 6) formatted += `-${digits.slice(6, 8)}`;
    if (digits.length > 8) formatted += `-${digits.slice(8, 10)}`;
    return formatted;
}

function completePhoneNumber(value) {
    const digits = parsePhoneDigits(value);
    return digits?.length === 10 ? formatPhoneNumber(digits) : null;
}

document.querySelectorAll('input[type="tel"]').forEach(input => {
    input.addEventListener('input', function() {
        const digits = parsePhoneDigits(input.value);
        const undecidedPrefix = /^[78]/.test(input.value.trim()) && digits?.length === input.value.replace(/\D/g, '').length;
        if (digits && !undecidedPrefix && input.selectionEnd === input.value.length) {
            input.value = formatPhoneNumber(digits);
        }
        checkFormValidity();
        checkCallbackFormValidity();
    });

    input.addEventListener('change', () => {
        checkFormValidity();
        checkCallbackFormValidity();
    });
});

// ============================================
// МНОЖЕСТВЕННАЯ ЗАГРУЗКА ФОТО
// ============================================
const MAX_PHOTOS = 20;
const MAX_PHOTO_BYTES = 19 * 1024 * 1024;
let selectedFiles = [];
const photoPreviewUrls = new Map();

const photoInput = document.getElementById('carPhotos');
const photoGallery = document.getElementById('photoGallery');
const photoCounter = document.getElementById('photoCounter');

if (photoInput) {
    photoInput.addEventListener('change', function(e) {
        handleMultipleFiles(this.files);
    });
}

function handleMultipleFiles(files) {
    const newFiles = Array.from(files);
    
    if (selectedFiles.length + newFiles.length > MAX_PHOTOS) {
        alert(`Можно загрузить не более ${MAX_PHOTOS} фото`);
        updateFileInput();
        return;
    }
    
    const validFiles = newFiles.filter(file => {
        if (!['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
            alert(`Файл "${file.name}" не является изображением`);
            return false;
        }
        if (file.size > 20 * 1024 * 1024) {
            alert(`Файл "${file.name}" больше 20MB`);
            return false;
        }
        return true;
    });
    
    const nextFiles = [...selectedFiles, ...validFiles];
    if (nextFiles.reduce((total, file) => total + file.size, 0) > MAX_PHOTO_BYTES) {
        alert('Общий размер фотографий должен быть не больше 19 МБ.');
        updateFileInput();
        return;
    }
    selectedFiles = nextFiles;
    updateFileInput();
    renderAllThumbnails();
    checkFormValidity();
}

function updateFileInput() {
    const dataTransfer = new DataTransfer();
    selectedFiles.forEach(file => {
        dataTransfer.items.add(file);
    });
    photoInput.files = dataTransfer.files;
    
    if (selectedFiles.length > 0) {
        photoCounter.style.display = 'inline-block';
        photoCounter.textContent = `${selectedFiles.length}/${MAX_PHOTOS}`;
    } else {
        photoCounter.style.display = 'none';
    }
}

function renderAllThumbnails() {
    const activeFiles = new Set(selectedFiles);
    for (const [file, url] of photoPreviewUrls) {
        if (!activeFiles.has(file)) {
            URL.revokeObjectURL(url);
            photoPreviewUrls.delete(file);
        }
    }
    photoGallery.innerHTML = selectedFiles.map((file, index) => {
        if (!photoPreviewUrls.has(file)) photoPreviewUrls.set(file, URL.createObjectURL(file));
        return `
            <div class="photo-thumb">
                <img src="${photoPreviewUrls.get(file)}" alt="Фото ${index + 1}" width="100" height="100" loading="lazy">
                <button type="button" class="remove-photo-small" aria-label="Удалить фото ${index + 1}" onclick="removePhoto(${index})">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 4l8 8M12 4l-8 8"/></svg>
                </button>
            </div>
        `;
    }).join('');
}

function releasePhotoPreviews() {
    for (const url of photoPreviewUrls.values()) URL.revokeObjectURL(url);
    photoPreviewUrls.clear();
}

function removePhoto(index) {
    selectedFiles.splice(index, 1);
    updateFileInput();
    renderAllThumbnails();
    checkFormValidity();
}

photoInput.form.addEventListener('reset', () => {
    selectedFiles = [];
    renderAllThumbnails();
    photoCounter.style.display = 'none';
});
window.addEventListener('pagehide', releasePhotoPreviews);
window.addEventListener('pageshow', () => {
    if (selectedFiles.length > 0) {
        updateFileInput();
        renderAllThumbnails();
    }
});

// POPUP HISTORY ADAPTERS START
const popupHistoryAdapters = new Map();
// POPUP HISTORY ADAPTERS END

// Keep the native field for form submission and no-JS fallback; style its enhanced popup.
(() => {
    const select = document.querySelector('#orderForm select[name="car_condition"]');
    if (!select) return;
    const widget = document.createElement('div');
    widget.className = 'condition-select';
    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'condition-select-trigger';
    trigger.setAttribute('role', 'combobox');
    trigger.setAttribute('aria-label', 'Состояние авто');
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');
    trigger.setAttribute('aria-controls', 'carConditionOptions');
    const popup = document.createElement('div');
    popup.id = 'carConditionOptions';
    popup.className = 'condition-select-options';
    popup.setAttribute('role', 'listbox');
    popup.setAttribute('aria-label', 'Состояние авто');
    popup.hidden = true;
    const items = [...select.options].map((option, index) => {
        const item = document.createElement('div');
        item.id = 'carConditionOption-' + index;
        item.className = 'condition-select-option';
        item.setAttribute('role', 'option');
        item.textContent = option.textContent;
        item.addEventListener('click', () => commit(index));
        item.addEventListener('pointermove', event => {
            if (event.pointerType === 'mouse') activate(index);
        });
        popup.append(item);
        return item;
    });
    let active = select.selectedIndex;
    let search = '';
    let searchTimer;
    function sync() {
        trigger.textContent = select.options[select.selectedIndex]?.textContent || 'Состояние авто';
        trigger.disabled = select.disabled;
        items.forEach((item, index) => item.setAttribute('aria-selected', String(index === select.selectedIndex)));
    }
    function hide() {
        popup.hidden = true;
        trigger.setAttribute('aria-expanded', 'false');
        trigger.removeAttribute('aria-activedescendant');
        items.forEach(item => item.classList.remove('is-active'));
        search = '';
        clearTimeout(searchTimer);
    }
    function close() {
        if (!popup.hidden) closeHistoryLayer('condition');
    }
    function position() {
        if (popup.hidden) return;
        const rect = trigger.getBoundingClientRect();
        const height = document.documentElement.clientHeight;
        const width = document.documentElement.clientWidth;
        const topEdge = trigger.closest('.modal.active') ? 8 : Math.max(8, (document.getElementById('header')?.getBoundingClientRect().bottom || 0) + 8);
        if (rect.bottom <= topEdge || rect.top >= height) {
            if (modalHistorySyncing) hide();
            else close();
            return;
        }
        popup.style.width = rect.width + 'px';
        const below = Math.max(0, height - rect.bottom - 16);
        const above = Math.max(0, rect.top - topEdge - 8);
        const naturalHeight = Math.min(280, popup.scrollHeight + 2);
        const openBelow = below >= naturalHeight || below >= above;
        popup.style.maxHeight = Math.max(44, Math.min(280, openBelow ? below : above)) + 'px';
        popup.style.left = Math.max(8, Math.min(rect.left, width - rect.width - 8)) + 'px';
        popup.style.top = (openBelow ? rect.bottom + 8 : rect.top - popup.offsetHeight - 8) + 'px';
    }
    function activate(index) {
        active = Math.max(0, Math.min(items.length - 1, index));
        items.forEach((item, i) => item.classList.toggle('is-active', i === active));
        trigger.setAttribute('aria-activedescendant', items[active].id);
        const item = items[active];
        if (item.offsetTop < popup.scrollTop) popup.scrollTop = item.offsetTop;
        else if (item.offsetTop + item.offsetHeight > popup.scrollTop + popup.clientHeight) {
            popup.scrollTop = item.offsetTop + item.offsetHeight - popup.clientHeight;
        }
    }
    let openingIndex = select.selectedIndex;
    function show() {
        if (select.disabled) return;
        sync();
        popup.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
        position();
        if (!popup.hidden) activate(openingIndex);
    }
    function open(index = select.selectedIndex) {
        if (select.disabled) return;
        openingIndex = index;
        openHistoryLayer('condition');
    }
    function commit(index) {
        const previous = select.value;
        select.selectedIndex = index;
        sync();
        close();
        trigger.focus({preventScroll: true});
        if (select.value !== previous) {
            select.dispatchEvent(new Event('input', {bubbles: true}));
            select.dispatchEvent(new Event('change', {bubbles: true}));
        }
    }
    trigger.addEventListener('click', () => popup.hidden ? open() : close());
    trigger.addEventListener('focus', () => select.dispatchEvent(new Event('focus')));
    trigger.addEventListener('keydown', event => {
        const isOpen = !popup.hidden;
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            if (isOpen) activate(active + (event.key === 'ArrowDown' ? 1 : -1));
            else open();
        } else if (event.key === 'Home' || event.key === 'End') {
            event.preventDefault();
            const index = event.key === 'Home' ? 0 : items.length - 1;
            if (isOpen) activate(index); else open(index);
        } else if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            if (isOpen) commit(active); else open();
        } else if (event.key === 'Escape' && isOpen) {
            event.preventDefault(); event.stopPropagation(); close();
        } else if (event.key === 'Tab') {
            close();
        } else if (event.key.length === 1 && !event.ctrlKey && !event.metaKey && !event.altKey) {
            event.preventDefault();
            clearTimeout(searchTimer);
            search += event.key.toLocaleLowerCase('ru');
            const query = [...search].every(letter => letter === search[0]) ? search[0] : search;
            const start = isOpen ? active : select.selectedIndex;
            for (let offset = 1; offset <= items.length; offset++) {
                const index = (start + offset) % items.length;
                if (items[index].textContent.toLocaleLowerCase('ru').startsWith(query)) {
                    if (isOpen) activate(index);
                    else {
                        const typed = search;
                        commit(index);
                        search = typed;
                    }
                    break;
                }
            }
            searchTimer = setTimeout(() => { search = ''; }, 600);
        }
    });
    popup.addEventListener('mousedown', event => event.preventDefault());
    document.addEventListener('click', event => {
        if (!widget.contains(event.target) && !popup.contains(event.target)) close();
    });
    document.addEventListener('focusin', event => {
        if (!widget.contains(event.target) && !popup.contains(event.target)) close();
    });
    select.addEventListener('change', sync);
    select.form.addEventListener('reset', () => queueMicrotask(() => { sync(); close(); }));
    select.form.addEventListener('estimate-location-change', close);
    window.addEventListener('pageshow', sync);
    window.addEventListener('resize', position, {passive: true});
    window.addEventListener('scroll', position, {passive: true, capture: true});
    widget.append(trigger);
    select.after(widget);
    document.body.append(popup);
    sync();
    select.hidden = true;
    popupHistoryAdapters.set('condition', {show, hide, available: () => {
        const rect = trigger.getBoundingClientRect();
        const topEdge = trigger.closest('.modal.active') ? 8 : Math.max(8, (document.getElementById('header')?.getBoundingClientRect().bottom || 0) + 8);
        return !select.disabled && rect.bottom > topEdge && rect.top < document.documentElement.clientHeight;
    }});
})();

// Person names allow letters and common name separators, including pasted text.
function isValidPersonName(value) {
    const name = value.trim();
    return [...name].length <= 100 && /^(?=.*\p{L})[\p{L}\p{M} '\u2019\u02BC-]+$/u.test(name);
}
function normalizePersonName(input) {
    const clean = value => value.replace(/[^\p{L}\p{M} '\u2019\u02BC-]/gu, '');
    const original = input.value;
    const value = clean(original);
    if (value !== original) {
        const caret = clean(original.slice(0, input.selectionStart ?? original.length)).length;
        input.value = value;
        input.setSelectionRange(caret, caret);
    }
}
document.querySelectorAll('input[data-person-name]').forEach(input => {
    input.addEventListener('input', event => {
        if (!event.isComposing) normalizePersonName(input);
    });
    const finish = () => {
        normalizePersonName(input);
        checkFormValidity();
        checkCallbackFormValidity();
    };
    input.addEventListener('change', finish);
    input.addEventListener('compositionend', finish);
    normalizePersonName(input);
});

// Keep numeric fields bounded for typing, pasting, autofill and mobile keyboards.
function validateCarYear(input) {
    const value = input.value;
    const max = Number(input.dataset.yearMax);
    const valid = value === '' || (/^[0-9]{4}$/.test(value) && Number(value) >= 1886 && Number(value) <= max);
    input.setCustomValidity(valid ? '' : `Укажите год выпуска от 1886 до ${max}.`);
}

document.querySelectorAll('#orderForm input[data-digits-max]').forEach(input => {
    const limit = Number(input.dataset.digitsMax);
    const normalize = () => {
        const caret = input.selectionStart ?? input.value.length;
        const prefix = input.value.slice(0, caret).replace(/\D/g, '').slice(0, limit);
        const clean = input.value.replace(/\D/g, '').slice(0, limit);
        if (clean !== input.value) {
            input.value = clean;
            input.setSelectionRange(prefix.length, prefix.length);
        }
        if (input.dataset.yearMax) validateCarYear(input);
    };
    input.addEventListener('input', normalize);
    input.addEventListener('change', normalize);
    input.addEventListener('paste', event => {
        const clipboard = event.clipboardData;
        if (!clipboard) return;
        event.preventDefault();
        const start = input.selectionStart ?? input.value.length;
        const end = input.selectionEnd ?? start;
        const available = Math.max(0, limit - (input.value.length - (end - start)));
        const digits = clipboard.getData('text').replace(/\D/g, '').slice(0, available);
        input.setRangeText(digits, start, end, 'end');
        input.dispatchEvent(new Event('input', {bubbles: true}));
    });
    normalize();
});

document.getElementById('orderForm')?.addEventListener('reset', () => {
    document.querySelectorAll('#orderForm input[data-year-max]').forEach(input => input.setCustomValidity(''));
});

// ============================================
// ПРОВЕРКА ВАЛИДНОСТИ ФОРМ
// ============================================
function checkFormValidity() {
    const nameInput = document.getElementById('name');
    const phoneInput = document.getElementById('phone');
    const submitBtn = document.getElementById('submitBtn');
    
    if (document.getElementById('orderForm')?.dataset.submitting === 'true') {
        submitBtn.disabled = true;
        return;
    }
    const isNameValid = nameInput && isValidPersonName(nameInput.value);
    const isPhoneFilled = phoneInput && completePhoneNumber(phoneInput.value);
    if (isNameValid && isPhoneFilled) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('disabled');
    } else {
        submitBtn.disabled = true;
        submitBtn.classList.add('disabled');
    }
}

function checkCallbackFormValidity() {
    const nameInput = document.getElementById('callbackName');
    const phoneInput = document.getElementById('callbackPhone');
    const submitBtn = document.getElementById('callbackSubmitBtn');
    
    if (nameInput && phoneInput && submitBtn) {
        if (document.getElementById('callbackForm')?.dataset.submitting === 'true') {
            submitBtn.disabled = true;
            return;
        }
        const isNameValid = isValidPersonName(nameInput.value);
        const isPhoneFilled = completePhoneNumber(phoneInput.value);
        
        if (isNameValid && isPhoneFilled) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('disabled');
        } else {
            submitBtn.disabled = true;
            submitBtn.classList.add('disabled');
        }
    }
}

// ============================================
// ИНИЦИАЛИЗАЦИЯ
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const phoneInput = document.getElementById('phone');
    const callbackName = document.getElementById('callbackName');
    const callbackPhone = document.getElementById('callbackPhone');
    
    if (nameInput) nameInput.addEventListener('input', checkFormValidity);
    if (phoneInput) phoneInput.addEventListener('input', checkFormValidity);
    if (callbackName) callbackName.addEventListener('input', checkCallbackFormValidity);
    if (callbackPhone) callbackPhone.addEventListener('input', checkCallbackFormValidity);
    
    checkFormValidity();
    checkCallbackFormValidity();
    
    // Отправляем просмотр страницы
    sendMetricaGoal('page_view', {
        page_title: document.title,
        page_url: window.location.href
    });
    
    // Обрабатываем сохраненные цели
    setTimeout(processPendingGoals, 2000);
    
    // Анимация секций при скролле
    const sections = document.querySelectorAll('.section');
    
    let sectionObserver = null;
    try {
        if (typeof IntersectionObserver === 'function') {
            sectionObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('visible');
                    sectionObserver.unobserve(entry.target);
                    sendMetricaGoal('section_view', {
                        section_id: entry.target.id,
                        section_class: entry.target.className
                    });
                });
            }, {threshold: 0.1});
            sections.forEach(section => sectionObserver.observe(section));
        }
    } catch (_) { sectionObserver?.disconnect(); }
    // Without this optional observer the existing CSS keeps every section visible.

    // Изменение хедера при скролле
    const header = document.getElementById('header');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
});

// ============================================
// БУРГЕР-МЕНЮ
// ============================================
// AUXILIARY LAYERS START
const burgerMenu = document.getElementById('burgerMenu');
const navMenu = document.getElementById('navMenu');
const messengerWidget = document.getElementById('messengerWidget');
const messengerWidgetToggle = document.getElementById('messengerWidgetToggle');
const messengerWidgetLinks = document.getElementById('messengerWidgetLinks');
const messengerReducedMotion = (() => {
    try { return typeof matchMedia === 'function' ? matchMedia('(prefers-reduced-motion: reduce)') : null; }
    catch (_) { return null; }
})() || {matches: false};
let messengerMotionGeneration = 0;
let messengerCloseTimer = null;
let messengerCloseCleanup = null;
function closeMessengerWidget(restoreFocus = false) {
    if (!messengerWidgetLinks || messengerWidgetToggle?.getAttribute('aria-expanded') !== 'true') return;
    closeHistoryLayer('messengers');
    if (restoreFocus) messengerWidgetToggle.focus({preventScroll: true});
}
function setMessengerWidget(open) {
    if (!messengerWidgetLinks || !messengerWidgetToggle || !messengerWidget) return;
    const generation = ++messengerMotionGeneration;
    if (messengerCloseTimer !== null) {
        clearTimeout(messengerCloseTimer);
        messengerCloseTimer = null;
    }
    messengerCloseCleanup?.();
    messengerCloseCleanup = null;
    const wasHidden = messengerWidgetLinks.hidden;
    if (open) {
        messengerWidgetLinks.hidden = false;
        // Establish the collapsed style only when returning from display:none.
        if (wasHidden) void messengerWidgetLinks.offsetWidth;
    }
    const restoreToggleFocus = !open && messengerWidget.contains(document.activeElement);
    messengerWidgetToggle.setAttribute('aria-expanded', String(open));
    messengerWidgetToggle.setAttribute('aria-label', open ? 'Закрыть выбор мессенджера' : 'Открыть выбор мессенджера');
    messengerWidgetLinks.inert = !open;
    messengerWidgetLinks.setAttribute('aria-hidden', String(!open));
    if (restoreToggleFocus) messengerWidgetToggle.focus({preventScroll: true});
    if (open || wasHidden) return;
    const finishClose = () => {
        if (generation !== messengerMotionGeneration || messengerWidgetToggle.getAttribute('aria-expanded') === 'true') return;
        if (messengerCloseTimer !== null) clearTimeout(messengerCloseTimer);
        messengerCloseTimer = null;
        messengerCloseCleanup?.();
        messengerCloseCleanup = null;
        messengerWidgetLinks.hidden = true;
    };
    const lastLink = messengerWidgetLinks.querySelector('.header-messenger:last-child');
    const onTransitionEnd = event => {
        if (event.target === lastLink && event.propertyName === 'transform') finishClose();
    };
    const onMotionChange = () => { if (messengerReducedMotion.matches) finishClose(); };
    messengerWidgetLinks.addEventListener('transitionend', onTransitionEnd);
    try { messengerReducedMotion.addEventListener?.('change', onMotionChange); } catch (_) { /* The close timer remains available. */ }
    messengerCloseCleanup = () => {
        messengerWidgetLinks.removeEventListener('transitionend', onTransitionEnd);
        try { messengerReducedMotion.removeEventListener?.('change', onMotionChange); } catch (_) { /* No visual or focus work is deferred here. */ }
    };
    if (messengerReducedMotion.matches) finishClose();
    else messengerCloseTimer = setTimeout(finishClose, 260);
}
function setNavigationMenu(open) {
    if (!burgerMenu || !navMenu) return;
    burgerMenu.classList.toggle('active', open);
    navMenu.classList.toggle('active', open);
    burgerMenu.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open || document.querySelector('.modal.active') ? 'hidden' : '';
    if (open) sendMetricaGoal('menu_open');
    else if (navMenu.contains(document.activeElement)) burgerMenu.focus({preventScroll: true});
}
popupHistoryAdapters.set('menu', {show: () => setNavigationMenu(true), hide: () => setNavigationMenu(false), available: () => !!burgerMenu && !!navMenu && window.innerWidth <= 1280});
popupHistoryAdapters.set('messengers', {show: () => setMessengerWidget(true), hide: () => setMessengerWidget(false), available: () => !!messengerWidgetLinks});
if (messengerWidget && messengerWidgetToggle && messengerWidgetLinks) {
    messengerWidgetToggle.addEventListener('click', () => {
        const shouldOpen = messengerWidgetToggle.getAttribute('aria-expanded') !== 'true';
        if (navMenu?.classList.contains('active')) closeHistoryLayer('menu');
        if (shouldOpen) openHistoryLayer('messengers');
        else closeMessengerWidget(true);
    });
    document.addEventListener('click', event => {
        if (!messengerWidget.contains(event.target)) closeMessengerWidget();
    });
    messengerWidget.addEventListener('focusout', event => {
        if (event.relatedTarget && !messengerWidget.contains(event.relatedTarget)) closeMessengerWidget();
    });
}
const pageHeader = document.getElementById('header');
const cookieNoticeElement = document.getElementById('cookieNotice');
let fixedChromeMeasureFrame = 0;
function updateFixedChromeMetrics() {
    fixedChromeMeasureFrame = 0;
    if (pageHeader) document.documentElement.style.setProperty('--header-height', pageHeader.offsetHeight + 'px');
    if (cookieNoticeElement) document.documentElement.style.setProperty('--cookie-notice-height', cookieNoticeElement.offsetHeight + 'px');
}
function requestFixedChromeMetrics() {
    if (!fixedChromeMeasureFrame) fixedChromeMeasureFrame = requestAnimationFrame(updateFixedChromeMetrics);
}
let fixedChromeObserver = null;
try {
    if (typeof ResizeObserver === 'function') {
        fixedChromeObserver = new ResizeObserver(requestFixedChromeMetrics);
        [pageHeader, cookieNoticeElement].filter(Boolean).forEach(element => fixedChromeObserver.observe(element, {box: 'border-box'}));
    }
} catch (_) {
    fixedChromeObserver?.disconnect();
    fixedChromeObserver = null;
}
updateFixedChromeMetrics();
if (!fixedChromeObserver) {
    window.addEventListener('scroll', requestFixedChromeMetrics, {passive: true});
    window.addEventListener('resize', requestFixedChromeMetrics, {passive: true});
    window.addEventListener('load', requestFixedChromeMetrics, {once: true});
}

if (burgerMenu && navMenu) {
    burgerMenu.addEventListener('click', function() {
        closeMessengerWidget();
        if (navMenu.classList.contains('active')) closeHistoryLayer('menu');
        else openHistoryLayer('menu');
    });
    
    document.addEventListener('keydown', event => {
        if (event.key !== 'Tab' || event.defaultPrevented || !navMenu.classList.contains('active')) return;
        const items = [burgerMenu, ...navMenu.querySelectorAll('a[href], button:not([disabled])')]
            .filter(item => item.tabIndex >= 0 && item.getClientRects().length && getComputedStyle(item).visibility === 'visible');
        if (!items.length) return;
        const current = items.indexOf(document.activeElement);
        const direction = event.shiftKey ? -1 : 1;
        const next = current === -1 ? (event.shiftKey ? items.length - 1 : 0)
            : (current + direction + items.length) % items.length;
        event.preventDefault();
        items[next].focus();
    });

    document.querySelectorAll('.nav-link, .header-messenger').forEach(link => {
        link.addEventListener('click', () => {
            closeMessengerWidget();
            closeHistoryLayer('menu');
        });
    });
}
// AUXILIARY LAYERS END

// Carry campaign attribution through the site's own page links, keeping canonical URLs clean.
const campaignParameters = new URLSearchParams(window.location.search);
const campaignKeys = [...new Set(campaignParameters.keys())].filter(key => /^utm_[a-z0-9_]{1,40}$/i.test(key) || key === 'yclid');
const landingPaths = new Set(['/', '/index.php', '/avtovykup-v-spb/', ...JSON.parse(document.currentScript.dataset.paths)]);
document.querySelectorAll('a[href^="/"]').forEach(link => {
    const url = new URL(link.getAttribute('href'), window.location.origin);
    if (url.origin !== window.location.origin || !landingPaths.has(url.pathname)) return;
    campaignKeys.forEach(key => {
        const value = campaignParameters.get(key);
        if (value !== null && value.length <= 2048) url.searchParams.set(key, value);
    });
    link.href = url.pathname + url.search + url.hash;
});

// ============================================
// Keep the menu from locking the desktop after device rotation.
window.addEventListener('resize', () => {
    if (window.innerWidth > 1280 && navMenu?.classList.contains('active')) {
        burgerMenu.click();
    }
});
document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const activeLayer = getTopHistoryLayer();
    if (activeLayer) { event.preventDefault(); closeHistoryLayer(activeLayer); return; }
    if (messengerWidgetToggle?.getAttribute('aria-expanded') === 'true') { closeMessengerWidget(true); return; }
    if (navMenu?.classList.contains('active')) burgerMenu.click();
});
// A key survives an uncertain response. Rotate only after acceptance, never on
// a network error, so a normal retry can return the existing saved lead.
function ensureLeadSubmissionId(form, rotate = false) {
    let input = form.querySelector('input[name="submission_id"]');
    if (!input) {
        input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'submission_id';
        form.appendChild(input);
    }
    if (rotate || !/^[a-f0-9]{32}$/.test(input.value)) {
        try {
            const bytes = new Uint8Array(16);
            crypto.getRandomValues(bytes);
            input.value = Array.from(bytes, byte => byte.toString(16).padStart(2, '0')).join('');
            input.defaultValue = input.value;
        } catch (_) { /* Existing server-rendered keys remain usable. */ }
    }
    return input.value;
}
const acknowledgedLeadGoals = new Set();
function firstLeadAcknowledgement(result, form) {
    const key = result.order_id ? 'order:' + result.order_id : form.id + ':' + ensureLeadSubmissionId(form);
    if (acknowledgedLeadGoals.has(key)) return false;
    acknowledgedLeadGoals.add(key);
    return true;
}
// ОТПРАВКА ФОРМЫ (ОСНОВНАЯ)
// ============================================
document.getElementById('orderForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    if (this.dataset.submitting === 'true' || !this.reportValidity()) return;
    const phone = completePhoneNumber(this.elements.phone.value);
    if (!phone) return;
    this.dataset.submitting = 'true';
    
    ensureLeadSubmissionId(this);
    const formData = new FormData(this);
    formData.set('phone', phone);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Отправляем цель начала заполнения формы
    sendMetricaGoal('form_start', {
        form_type: 'main_order',
        has_photos: selectedFiles.length > 0
    });
    
    submitBtn.innerHTML = '<i aria-hidden="true" class="fas fa-spinner fa-spin"></i> Отправка...';
    submitBtn.disabled = true;
    
    let acceptedResponse = false;
    try {
        const response = await fetch('', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success === true && result.accepted !== false) {
            acceptedResponse = true;
            // A completed request consumes the automatic callback for this visit.
            rememberCallbackShown();
            if (firstLeadAcknowledgement(result, this)) {
            // ✅ ОТПРАВКА ЦЕЛИ В МЕТРИКУ (ВАШ ИДЕНТИФИКАТОР 3331212)
            sendMetricaGoal('3331212', {
                form_type: 'main_order',
                car_brand: document.querySelector('input[name="car_brand"]')?.value || 'не указано',
                desired_price: document.querySelector('input[name="desired_price"]')?.value || 'не указано',
                photos_count: selectedFiles.length
            });
            
            // Также отправляем дополнительную цель для отслеживания
            sendMetricaGoal('form_success', {
                order_id: result.order_id || 'unknown'
            });
            }
            
            this.reset();
            ensureLeadSubmissionId(this, true);
            selectedFiles = [];
            renderAllThumbnails();
            photoCounter.style.display = 'none';
            
            closeModal('estimate');
            openModal('success');
        } else {
            alert(result.message || 'Ошибка отправки');
            // Отправляем цель ошибки
            sendMetricaGoal('form_error', {
                error_message: result.message
            });
        }
    } catch (error) {
        if (acceptedResponse) {
            alert('Заявка принята');
            return;
        }
        console.error('Не удалось получить подтверждение заявки');
        alert('Не удалось получить подтверждение от сайта. Заявка могла сохраниться; данные формы оставлены.');
        sendMetricaGoal('form_error', {
            error_message: 'confirmation_unavailable'
        });
    } finally {
        delete this.dataset.submitting;
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        checkFormValidity();
    }
});

// ============================================
// ОТПРАВКА ФОРМЫ ЗВОНКА (ОТДЕЛЬНО)
// ============================================
document.getElementById('callbackForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    if (this.dataset.submitting === 'true' || !this.reportValidity()) return;
    const phone = completePhoneNumber(this.elements.phone.value);
    if (!phone) return;
    this.dataset.submitting = 'true';
    
    ensureLeadSubmissionId(this);
    const formData = new FormData(this);
    formData.set('phone', phone);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Отправляем цель начала заполнения формы звонка
    sendMetricaGoal('callback_start');
    
    submitBtn.innerHTML = '<i aria-hidden="true" class="fas fa-spinner fa-spin"></i> Отправка...';
    submitBtn.disabled = true;
    
    let acceptedResponse = false;
    try {
        const response = await fetch('', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success === true && result.accepted !== false) {
            acceptedResponse = true;
            rememberCallbackShown();
            if (firstLeadAcknowledgement(result, this)) {
            // ✅ ОТПРАВКА ЦЕЛИ ЗВОНКА (тоже используем 3331212 или отдельную цель)
            sendMetricaGoal('3331212', {
                form_type: 'callback', order_id: result.order_id || 'unknown'
            });
            
            // Отдельная цель для звонков
            sendMetricaGoal('callback_success', {order_id: result.order_id || 'unknown'});
            }
            
            closeModal('callback');
            openModal('success');
            this.reset();
            ensureLeadSubmissionId(this, true);
            checkCallbackFormValidity();
        } else {
            alert(result.message || 'Ошибка отправки');
            sendMetricaGoal('callback_error', {
                error_message: result.message
            });
        }
    } catch (error) {
        if (acceptedResponse) {
            alert('Заявка принята');
            return;
        }
        console.error('Не удалось получить подтверждение заявки');
        alert('Не удалось получить подтверждение от сайта. Заявка могла сохраниться; данные формы оставлены.');
        sendMetricaGoal('callback_error', {
            error_message: 'confirmation_unavailable'
        });
    } finally {
        delete this.dataset.submitting;
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        checkCallbackFormValidity();
    }
});

// ============================================
// ОТСЛЕЖИВАНИЕ КЛИКОВ ПО КНОПКАМ
// ============================================
document.querySelectorAll('.btn-primary, .btn-secondary').forEach(btn => {
    btn.addEventListener('click', function(e) {
        const buttonText = this.innerText.trim();
        const buttonClass = this.className;
        
        sendMetricaGoal('button_click', {
            button_text: buttonText.substring(0, 50),
            button_class: buttonClass,
            button_href: this.href || 'none'
        });
    });
});

// ============================================
// ОТСЛЕЖИВАНИЕ КЛИКОВ ПО КАРТОЧКАМ КЕЙСОВ
// ============================================
document.querySelectorAll('.case-card').forEach((card, index) => {
    card.addEventListener('click', function() {
        const title = this.querySelector('.case-title')?.innerText || 'unknown';
        const price = this.querySelector('.case-price')?.innerText || '0';
        
        sendMetricaGoal('case_click', {
            case_title: title,
            case_price: price,
            case_index: index
        });
    });
});

// ============================================
// ОТСЛЕЖИВАНИЕ КЛИКОВ ПО ТЕЛЕФОНУ
// ============================================
document.querySelectorAll('a[href^="tel:"]').forEach(phoneLink => {
    phoneLink.addEventListener('click', function() {
        sendMetricaGoal('phone_click', {
            phone_number: this.href.replace('tel:', '')
        });
    });
});

// ============================================
// ОТСЛЕЖИВАНИЕ КЛИКОВ ПО МЕССЕНДЖЕРАМ
// ============================================
document.querySelectorAll('a[href*="wa.me"], a[href*="t.me"], a[href*="max.ru"]').forEach(socialLink => {
    socialLink.addEventListener('click', function() {
        const network = this.href.includes('wa.me') ? 'whatsapp'
            : this.href.includes('max.ru') ? 'max' : 'telegram';
        sendMetricaGoal('social_click', {
            network,
            url: this.href
        });
    });
});

// ============================================
// FOOTER LINK GROUPS
(() => {
    const groups = document.querySelectorAll('.footer-link-group');
    const mobile = matchMedia('(max-width: 768px)');
    function syncFooterGroups() {
        groups.forEach(group => {
            const summary = group.querySelector('summary');
            if (mobile.matches && group.contains(document.activeElement) && document.activeElement !== summary) {
                summary.focus({preventScroll: true});
            }
            group.open = !mobile.matches;
            summary.tabIndex = mobile.matches ? 0 : -1;
        });
    }
    groups.forEach(group => group.querySelector('summary').addEventListener('click', event => {
        if (!mobile.matches) event.preventDefault();
    }));
    syncFooterGroups();
    mobile.addEventListener('change', syncFooterGroups);
})();

// FAQ АККОРДЕОН
// ============================================
document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('keydown', event => {
        if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); question.click(); }
    });
    question.addEventListener('click', function() {
        const item = this.closest('.faq-item');
        const wasActive = item.classList.contains('active');
        item.classList.toggle('active');
        this.setAttribute('aria-expanded', String(item.classList.contains('active')));
        
        // Отправляем событие открытия FAQ
        if (!wasActive) {
            const questionText = this.querySelector('h3')?.innerText || 'unknown';
            sendMetricaGoal('faq_open', {
                question: questionText.substring(0, 50)
            });
        }
    });
});

// ============================================
// SEO ТЕКСТ
// ============================================
function toggleSeoText() {
    const seoContent = document.getElementById('seoContent');
    const seoToggle = document.getElementById('seoToggle');
    const toggleSpan = seoToggle.querySelector('span');
    const toggleIcon = seoToggle.querySelector('i');
    
    seoContent.classList.toggle('expanded');
    seoToggle.classList.toggle('active');
    seoToggle.setAttribute('aria-expanded', String(seoContent.classList.contains('expanded')));
    
    // Отправляем событие
    sendMetricaGoal('seo_toggle', {
        action: seoContent.classList.contains('expanded') ? 'expand' : 'collapse'
    });
    
    if (seoContent.classList.contains('expanded')) {
        toggleSpan.textContent = 'Свернуть';
        toggleIcon.classList.remove('fa-chevron-down');
        toggleIcon.classList.add('fa-chevron-up');
    } else {
        toggleSpan.textContent = 'Читать далее';
        toggleIcon.classList.remove('fa-chevron-up');
        toggleIcon.classList.add('fa-chevron-down');
    }
}

// ============================================
// МОДАЛКИ
// ============================================
document.addEventListener('keydown', event => {
    if (event.key !== 'Tab') return;
    const activeType = getTopModalType();
    const modal = activeType ? document.getElementById(activeType + 'Modal') : null;
    if (!modal) return;
    const items = [...modal.querySelectorAll('button:not([disabled]), a[href], input:not([type=hidden]):not([disabled]), select, textarea, [tabindex="0"]')].filter(el => el.offsetParent !== null);
    const first = items[0], last = items[items.length - 1];
    if (!first) return;
    if (event.shiftKey && (document.activeElement === first || !modal.contains(document.activeElement))) { event.preventDefault(); last.focus(); }
    else if (!event.shiftKey && (document.activeElement === last || !modal.contains(document.activeElement))) { event.preventDefault(); first.focus(); }
});
const modalReturnFocus = new WeakMap();
// Informational notice: acknowledgement is shared by all pages of this site.
// It does not change the existing analytics integrations or form consent.
// COOKIE HISTORY START
(() => {
    const notice = document.getElementById('cookieNotice');
    const accept = document.getElementById('cookieNoticeAccept');
    const infoLink = document.getElementById('cookieInfoLink');
    const storageKey = 'avtokai_cookie_notice_v1';
    const lifetime = 365 * 24 * 60 * 60 * 1000;
    function isAcknowledged() {
        for (const storageName of ['localStorage', 'sessionStorage']) {
            try {
                const value = JSON.parse(window[storageName].getItem(storageKey) || 'null');
                if (value?.version === 1 && Number.isFinite(value.expiresAt) && value.expiresAt > Date.now()
                    && value.expiresAt <= Date.now() + lifetime) return true;
            } catch (_) { /* Storage may be disabled; the notice still works on this page. */ }
        }
        return false;
    }
    function show() {
        notice.hidden = false;
        document.body.classList.add('cookie-notice-open');
        requestFixedChromeMetrics();
    }
    function hide() {
        notice.hidden = true;
        document.body.classList.remove('cookie-notice-open');
        requestFixedChromeMetrics();
    }
    accept.addEventListener('click', () => {
        const value = JSON.stringify({version: 1, expiresAt: Date.now() + lifetime});
        for (const storageName of ['localStorage', 'sessionStorage']) {
            try { window[storageName].setItem(storageKey, value); } catch (_) {}
        }
        const hadFocus = notice.contains(document.activeElement);
        closeHistoryLayer('cookie');
        if (hadFocus) document.querySelector('#header .logo-wrapper')?.focus({preventScroll: true});
    });
    infoLink.addEventListener('click', () => { openHistoryLayer('cookie'); accept.focus({preventScroll: true}); });
    window.addEventListener('storage', event => {
        if (event.key === storageKey && isAcknowledged() && !notice.contains(document.activeElement)) closeHistoryLayer('cookie');
    });
    popupHistoryAdapters.set('cookie', {show, hide, available: () => !!notice});
    if (!isAcknowledged()) queueMicrotask(() => {
        syncModalHistory();
        if (!modalOpenTypes.length) openHistoryLayer('cookie');
    });
})();
// COOKIE HISTORY END
const estimateForm = document.getElementById('form');
const estimateFormHost = document.getElementById('estimateFormHost');
const estimateFormPlaceholder = document.createElement('div');
estimateFormPlaceholder.setAttribute('aria-hidden', 'true');
// PHONE HERO PORTAL START
// One real form: a noninteractive full preview at home, normal controls in the dialog.
const phoneHero = document.querySelector('.hero--sell');
const phoneHeroScene = document.getElementById('heroMobileScene');
const phoneHeroBackground = phoneHero.querySelector('.hero-background');
const phoneHeroTrigger = document.getElementById('phonePreviewTrigger');
const phoneHeroReturnTrigger = phoneHero.querySelector('.hero-buttons > .btn-secondary');
const phoneHeroModal = document.getElementById('estimateModal');
const phoneHeroShell = phoneHeroModal.querySelector('.estimate-dialog');
const phoneHeroMedia = matchMedia('(max-width: ' + document.currentScript.dataset.mobileMax + 'px)');
const phoneHeroReducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
const phoneHeroBackgroundSlot = document.createComment('phone-hero-background-desktop');
const estimateDesktopSlot = document.createComment('estimate-form-desktop');
const estimateCurrentHome = document.createComment('estimate-form-current-home');
phoneHeroBackground.before(phoneHeroBackgroundSlot);
estimateForm.before(estimateDesktopSlot, estimateCurrentHome);
estimateFormPlaceholder.className = 'estimate-form-placeholder';
let phoneZoomAnimation = null;
let phoneZoomGeneration = 0;
let phoneZoomClosing = false;
let phoneZoomOrigin = null;
let phoneZoomOpeningStart = null;

function syncPhoneHeroAccess() {
    const preview = phoneHeroMedia.matches && estimateForm.parentElement === phoneHeroScene;
    estimateForm.inert = preview;
    if (preview) estimateForm.setAttribute('aria-hidden', 'true');
    else estimateForm.removeAttribute('aria-hidden');
    phoneHeroTrigger.tabIndex = phoneHeroMedia.matches ? 0 : -1;
}
function syncPhoneHeroHome() {
    estimateForm.querySelector('form').dispatchEvent(new Event('estimate-location-change'));
    if (phoneHeroMedia.matches) {
        phoneHeroScene.prepend(phoneHeroBackground);
        phoneHeroScene.append(estimateCurrentHome);
    } else {
        phoneHeroBackgroundSlot.after(phoneHeroBackground);
        estimateDesktopSlot.after(estimateCurrentHome);
    }
    // Breakpoint changes move the home marker, never a form owned by the dialog.
    estimateCurrentHome.after(estimateForm.parentElement === estimateFormHost ? estimateFormPlaceholder : estimateForm);
    syncPhoneHeroAccess();
}
function capturePhoneZoomTransform() {
    if (!phoneZoomAnimation || phoneZoomAnimation.playState === 'idle' || phoneZoomAnimation.playState === 'finished'
        || !phoneHeroShell.getClientRects().length) return null;
    const transform = window.getComputedStyle(phoneHeroShell).transform;
    return transform && transform !== 'none' ? transform : null;
}
function stopPhoneZoomAnimation() {
    phoneZoomGeneration += 1;
    if (phoneZoomAnimation) {
        phoneZoomAnimation.onfinish = null;
        phoneZoomAnimation.cancel();
        phoneZoomAnimation = null;
    }
}
function phoneOriginRect() {
    if (!phoneHeroMedia.matches) return null;
    const rect = phoneHeroTrigger.getBoundingClientRect();
    return rect.width > 0 && rect.height > 0 && rect.right > 0 && rect.left < window.innerWidth
        && rect.bottom > 0 && rect.top < window.innerHeight ? rect : null;
}
function phoneZoomTransform(origin) {
    const target = phoneHeroShell.getBoundingClientRect();
    if (!origin || !target.width || !target.height) return null;
    return 'translate(' + (origin.left - target.left) + 'px,' + (origin.top - target.top) + 'px) scale('
        + (origin.width / target.width) + ',' + (origin.height / target.height) + ')';
}
function focusPhoneEstimateReturn() {
    queueMicrotask(() => {
        // A newly opened policy, success notice or reopened form owns focus.
        if (phoneZoomClosing || phoneHeroModal.classList.contains('active') || document.querySelector('.modal.active, .nav-menu.active')) return;
        let target = modalReturnFocus.get(phoneHeroModal);
        if (!target || target === document.body || !target.getClientRects().length || (estimateForm.contains(target) && estimateForm.inert)) {
            target = phoneHeroMedia.matches ? phoneHeroReturnTrigger : estimateForm.querySelector('[name="name"]');
        }
        target?.focus({preventScroll: true});
    });
}
function finishPhoneEstimateClose(generation) {
    if (generation !== phoneZoomGeneration || !phoneZoomClosing || phoneHeroModal.classList.contains('active')) return;
    stopPhoneZoomAnimation();
    phoneZoomClosing = false;
    phoneHeroModal.classList.remove('phone-zoom-closing');
    if (estimateForm.parentElement === estimateFormHost) {
        if (estimateFormPlaceholder.parentElement) estimateFormPlaceholder.replaceWith(estimateForm);
        else estimateCurrentHome.after(estimateForm);
    }
    syncPhoneHeroHome();
    document.body.style.overflow = document.querySelector('.modal.active, .nav-menu.active') ? 'hidden' : '';
    focusPhoneEstimateReturn();
}
function preparePhoneEstimate(modal) {
    // Reopening continues from the visible frame before cancelling the old exit.
    phoneZoomOpeningStart = capturePhoneZoomTransform();
    stopPhoneZoomAnimation();
    phoneZoomClosing = false;
    modal.classList.remove('phone-zoom-closing');
    modal.inert = false;
    modal.removeAttribute('aria-hidden');
    phoneZoomOrigin = phoneOriginRect();
    if (estimateForm.parentElement !== estimateFormHost) {
        estimateFormPlaceholder.style.height = estimateForm.offsetHeight + 'px';
        estimateForm.before(estimateFormPlaceholder);
        estimateFormHost.append(estimateForm);
    }
    syncPhoneHeroAccess();
}
function animatePhoneEstimateOpen() {
    const transform = phoneZoomOpeningStart || phoneZoomTransform(phoneZoomOrigin);
    phoneZoomOpeningStart = null;
    if (!transform || phoneHeroReducedMotion.matches || typeof phoneHeroShell.animate !== 'function') return;
    const generation = phoneZoomGeneration;
    try {
        phoneZoomAnimation = phoneHeroShell.animate([{transform}, {transform: 'none'}], {
            duration: 320, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'both'
        });
    } catch (_) { phoneZoomAnimation = null; return; }
    phoneZoomAnimation.finished?.catch(() => {});
    phoneZoomAnimation.onfinish = () => {
        if (generation === phoneZoomGeneration) stopPhoneZoomAnimation();
    };
}
function beginPhoneEstimateClose(modal) {
    const startTransform = capturePhoneZoomTransform() || 'none';
    stopPhoneZoomAnimation();
    phoneZoomClosing = true;
    const generation = phoneZoomGeneration;
    modal.inert = true;
    modal.setAttribute('aria-hidden', 'true');
    const origin = phoneOriginRect();
    const transform = phoneZoomTransform(origin);
    if (!transform || phoneHeroReducedMotion.matches || typeof phoneHeroShell.animate !== 'function') {
        // Finish after hideModal has removed the logical active class.
        queueMicrotask(() => finishPhoneEstimateClose(generation));
        return;
    }
    modal.classList.add('phone-zoom-closing');
    try {
        phoneZoomAnimation = phoneHeroShell.animate([{transform: startTransform}, {transform}], {
            duration: 280, easing: 'cubic-bezier(.4,0,.2,1)', fill: 'both'
        });
    } catch (_) {
        phoneZoomAnimation = null;
        queueMicrotask(() => finishPhoneEstimateClose(generation));
        return;
    }
    phoneZoomAnimation.finished?.catch(() => {});
    phoneZoomAnimation.onfinish = () => finishPhoneEstimateClose(generation);
}
function settlePhoneZoomForViewport() {
    if (phoneZoomClosing) finishPhoneEstimateClose(phoneZoomGeneration);
    else stopPhoneZoomAnimation();
    syncPhoneHeroHome();
}
phoneHeroMedia.addEventListener('change', settlePhoneZoomForViewport);
phoneHeroReducedMotion.addEventListener('change', () => {
    if (phoneHeroReducedMotion.matches) settlePhoneZoomForViewport();
});
window.addEventListener('resize', settlePhoneZoomForViewport, {passive: true});
window.visualViewport?.addEventListener('resize', settlePhoneZoomForViewport, {passive: true});
window.addEventListener('scroll', () => {
    if (phoneZoomClosing) finishPhoneEstimateClose(phoneZoomGeneration);
}, {passive: true});
syncPhoneHeroHome();
// PHONE HERO PORTAL END
// MODAL HISTORY START
// A same-URL entry lets browser/Android Back dismiss the top dialog first.
// Keep unrelated history state and let normal navigation work once dialogs close.
const modalHistoryKey = '__avtokaiModalV1';
const modalHistoryPage = window.location.pathname + window.location.search;
const modalHistoryDialogs = new Set(['estimate', 'callback', 'success', 'policy', 'agreement']);
const modalHistoryTypes = new Set([...modalHistoryDialogs, 'menu', 'messengers', 'condition', 'cookie']);
function modalHistoryState() {
    try { return window.history?.state; } catch (_) { return null; }
}
function readModalHistory(state) {
    const entry = state && typeof state === 'object' ? state[modalHistoryKey] : null;
    return entry?.version === 1 && entry.page === modalHistoryPage && typeof entry.token === 'string'
        && Array.isArray(entry.stack) && entry.stack.length > 0
        && entry.stack.every(type => modalHistoryTypes.has(type))
        && new Set(entry.stack).size === entry.stack.length ? entry : null;
}
const initialModalHistory = readModalHistory(modalHistoryState());
const modalHistoryToken = initialModalHistory?.token || Date.now().toString(36) + Math.random().toString(36).slice(2);
let modalOpenTypes = [];
let modalHistoryPending = false;
let modalHistoryEnabled = true;
let modalHistorySyncing = false;
let modalCloseWatcher = null;
const modalHistoryActions = [];

function getTopModalType() {
    return modalOpenTypes.slice().reverse().find(type => modalHistoryDialogs.has(type));
}
function getTopHistoryLayer() {
    return modalOpenTypes[modalOpenTypes.length - 1];
}

function showModal(type) {
    const adapter = popupHistoryAdapters.get(type);
    if (adapter) { if (adapter.available()) adapter.show(); return; }
    const modal = document.getElementById(type + 'Modal');
    if (modal && !modal.classList.contains('active')) {
        modalReturnFocus.set(modal, document.activeElement);
        if (type === 'estimate') {
            estimateForm.querySelector('form').dispatchEvent(new Event('estimate-location-change'));
            preparePhoneEstimate(modal);
            estimateFormHost.scrollTop = 0;
            document.body.classList.add('estimate-open');
        }
        modal.classList.add('active');
        if (type === 'callback') rememberCallbackShown();
        const initialFocus = modal.querySelector('[data-modal-initial-focus]') || modal.querySelector('input:not([type=hidden]):not([tabindex="-1"]), button, a[href]');
        initialFocus?.focus({preventScroll: true});
        document.body.style.overflow = 'hidden';
        if (type === 'estimate') animatePhoneEstimateOpen();
        
        // Отправляем событие открытия модалки
        sendMetricaGoal('modal_open', {
            modal_type: type
        });
    }
}

function hideModal(type) {
    const adapter = popupHistoryAdapters.get(type);
    if (adapter) { adapter.hide(); return; }
    const modal = document.getElementById(type + 'Modal');
    if (modal && modal.classList.contains('active')) {
        if (type === 'estimate') {
            estimateForm.querySelector('form').dispatchEvent(new Event('estimate-location-change'));
            beginPhoneEstimateClose(modal);
            document.body.classList.remove('estimate-open');
        }
        modal.classList.remove('active');
        modal.style.zIndex = '';
        document.body.style.overflow = phoneZoomClosing || document.querySelector('.modal.active, .nav-menu.active') ? 'hidden' : '';
        if (type !== 'estimate') {
            const returnFocus = modalReturnFocus.get(modal);
            if (returnFocus && (!returnFocus.getClientRects().length || (estimateForm.contains(returnFocus) && estimateForm.inert))) {
                phoneHeroReturnTrigger.focus({preventScroll: true});
            } else returnFocus?.focus({preventScroll: true});
        }
        
        // Отправляем событие закрытия модалки
        sendMetricaGoal('modal_close', {
            modal_type: type
        });
    }
}

function syncModalStack(stack) {
    modalHistorySyncing = true;
    let shared = 0;
    while (shared < modalOpenTypes.length && shared < stack.length && modalOpenTypes[shared] === stack[shared]) shared += 1;
    for (let index = modalOpenTypes.length - 1; index >= shared; index -= 1) hideModal(modalOpenTypes[index]);
    for (let index = shared; index < stack.length; index += 1) showModal(stack[index]);
    // Legal dialogs and asynchronous success notices follow opening order,
    // including above the estimate form's detached dropdown (z-index 2100).
    stack.filter(type => modalHistoryDialogs.has(type)).forEach((type, index) => { document.getElementById(type + 'Modal').style.zIndex = String(2000 + index * 200); });
    modalOpenTypes = stack.slice();
    modalHistorySyncing = false;
    updateModalCloseWatcher();
    queueMicrotask(requestLeadFormVisibility);
}

function openModal(type) {
    if (!modalHistoryDialogs.has(type)) return;
    closeMessengerWidget();
    closeHistoryLayer('menu');
    closeHistoryLayer('condition');
    openHistoryLayer(type);
}
function closeModal(type) {
    closeHistoryLayer(type);
}

function openHistoryLayer(type) {
    const available = modalHistoryDialogs.has(type) ? !!document.getElementById(type + 'Modal') : popupHistoryAdapters.get(type)?.available();
    if (!modalHistoryTypes.has(type) || !available || modalHistorySyncing) return;
    if (modalHistoryPending) { modalHistoryActions.push({open: type}); return; }
    if (modalOpenTypes.includes(type)) return;
    if (type !== 'cookie' && modalOpenTypes.includes('cookie')) {
        // The banner becomes invisible under other overlays. Dismiss it without
        // acknowledgement so Back never encounters a hidden banner entry.
        closeHistoryLayer('cookie');
        if (modalHistoryPending) { modalHistoryActions.push({open: type}); return; }
    }
    if (type === 'cookie' && modalOpenTypes.length) return;
    const stack = [...modalOpenTypes, type];
    const state = modalHistoryState();
    const current = readModalHistory(state);
    const previousState = current?.token === modalHistoryToken ? current.previousState : state;
    const nextState = state && typeof state === 'object' && !Array.isArray(state) ? {...state} : {};
    nextState[modalHistoryKey] = {version: 1, page: modalHistoryPage, token: modalHistoryToken, stack, previousState};
    if (modalHistoryEnabled) {
        try {
            if (typeof window.history?.pushState !== 'function') throw new Error('History unavailable');
            window.history.pushState(nextState, '', window.location.href);
        } catch (_) {
            // Never claim multiple entries after a transient first push failure.
            modalHistoryEnabled = false;
        }
    }
    syncModalStack(stack);
}

function closeHistoryLayer(type) {
    if (modalHistorySyncing) return;
    if (modalHistoryPending) { modalHistoryActions.push({close: type}); return; }
    const index = modalOpenTypes.indexOf(type);
    if (index === -1) return;
    const current = readModalHistory(modalHistoryState());
    const ownsEntry = current?.token === modalHistoryToken
        && current.stack.length <= modalOpenTypes.length
        && current.stack.every((item, position) => item === modalOpenTypes[position]);
    const removed = ownsEntry ? Math.max(0, current.stack.length - index) : 0;
    syncModalStack(modalOpenTypes.slice(0, index));
    if (removed > 0) {
        // Traversal is asynchronous. A form's close→success transition must wait
        // before pushing its next entry, otherwise Back could remove that dialog.
        modalHistoryPending = true;
        updateModalCloseWatcher();
        try { window.history.go(-removed); }
        catch (_) {
            modalHistoryPending = false;
            // A restricted browser must not leave future opens waiting forever.
            try {
                const state = modalOpenTypes.length ? {...modalHistoryState(), [modalHistoryKey]: {...current, stack: modalOpenTypes.slice()}} : current.previousState;
                window.history.replaceState(state, '', window.location.href);
            } catch (_) {}
            updateModalCloseWatcher();
        }
    }
}

function syncModalHistory() {
    const current = readModalHistory(modalHistoryState());
    modalHistoryPending = false;
    syncModalStack(current?.token === modalHistoryToken ? current.stack : []);
    // A restored mobile menu or offscreen select may no longer be usable after
    // resizing/scrolling. Consume its own entry without displaying a dead layer.
    const unavailable = modalOpenTypes.find(type => {
        const adapter = popupHistoryAdapters.get(type);
        return adapter && !adapter.available();
    });
    if (unavailable) closeHistoryLayer(unavailable);
    while (!modalHistoryPending && modalHistoryActions.length) {
        const action = modalHistoryActions.shift();
        if (action.open) openHistoryLayer(action.open);
        else if (action.close) closeHistoryLayer(action.close);
        else action.after();
    }
}

function afterPopupHistory(callback) {
    // Native scroll restoration happens after popstate dispatch. Run section
    // navigation in the next task so dismissing the menu cannot undo the scroll.
    const after = () => setTimeout(callback, 0);
    if (modalHistoryPending) modalHistoryActions.push({after});
    else after();
}

function updateModalCloseWatcher() {
    if (!modalOpenTypes.length || modalHistoryPending) {
        modalCloseWatcher?.destroy();
        modalCloseWatcher = null;
        return;
    }
    if (modalCloseWatcher || typeof window.CloseWatcher !== 'function') return;
    try {
        // Native Android Back works even for automatically shown overlays,
        // whose unactivated pushState entries Chromium may skip.
        modalCloseWatcher = new window.CloseWatcher();
        modalCloseWatcher.addEventListener('close', () => {
            modalCloseWatcher = null;
            const top = getTopHistoryLayer();
            if (top) closeHistoryLayer(top);
        });
    } catch (_) { /* History remains the fallback on browsers without CloseWatcher. */ }
}
window.addEventListener('popstate', syncModalHistory);
// A reload on a modal entry and a restored page retain the same Back behavior.
window.addEventListener('pageshow', syncModalHistory);

function openLinkedEstimate() {
    if (window.location.hash === '#form' && estimateForm.inert && !getTopModalType()) {
        openModal('estimate');
    }
}
window.addEventListener('hashchange', openLinkedEstimate);
window.addEventListener('pageshow', event => {
    if (!event.persisted) openLinkedEstimate();
});
// MODAL HISTORY END

window.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal')) {
        const modalId = e.target.id;
        const modalType = modalId.replace('Modal', '');
        closeModal(modalType);
        
        sendMetricaGoal('modal_close', {
            modal_type: modalType,
            method: 'outside_click'
        });
    }
});

// ============================================
// ПЛАВНАЯ ПРОКРУТКА ДЛЯ ЯКОРЕЙ
// ============================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        if (targetId === '#form' && estimateForm.inert) {
            openModal('estimate');
            return;
        }
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            const headerHeight = document.getElementById('header').offsetHeight;
            const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - headerHeight - 12;
            
            afterPopupHistory(() => {
                if (e.detail === 0) {
                    const destination = targetElement.querySelector('h1, h2, h3') || targetElement;
                    if (!destination.hasAttribute('tabindex')) destination.tabIndex = -1;
                    destination.focus({preventScroll: true});
                }
                const behavior = matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth';
                window.scrollTo({top: targetPosition, behavior});
            });
            
            // Отправляем событие навигации
            sendMetricaGoal('navigation_click', {
                target: targetId,
                link_text: this.innerText.substring(0, 30)
            });
        }
    });
});

// ============================================
// AUTO CALLBACK: EXIT INTENT OR 70% SCROLL
// Keep the closed messenger clear of mobile buttons and feature text.
const heroActions = document.querySelector('.hero-buttons');
if (heroActions && messengerWidget) {
    const heroBands = [heroActions, ...document.querySelectorAll('.hero .hero-features, .hero .hero-stats')];
    let actionFrame = 0;
    function checkActions() {
        actionFrame = 0;
        let covered = false;
        if (phoneHeroMedia.matches) {
            const chat = messengerWidget.getBoundingClientRect();
            covered = heroBands.some(band => {
                const bounds = band.getBoundingClientRect();
                return bounds.width > 0 && bounds.height > 0 && bounds.bottom > chat.top - 6 && bounds.top < chat.bottom + 6
                    && bounds.right > chat.left - 6 && bounds.left < chat.right + 6;
            });
        }
        messengerWidget.classList.toggle('over-hero-actions', covered);
    }
    function scheduleActionCheck() {
        if (!actionFrame) actionFrame = requestAnimationFrame(checkActions);
    }
    window.addEventListener('scroll', scheduleActionCheck, {passive: true});
    window.addEventListener('resize', scheduleActionCheck, {passive: true});
    window.addEventListener('pageshow', scheduleActionCheck);
    window.addEventListener('load', scheduleActionCheck, {once: true});
    if (typeof ResizeObserver === 'function') {
        const sizes = new ResizeObserver(scheduleActionCheck);
        [...heroBands, cookieNoticeElement, pageHeader].filter(Boolean).forEach(el => sizes.observe(el));
    }
    new MutationObserver(scheduleActionCheck).observe(document.body, {attributes: true, attributeFilter: ['class']});
    checkActions();
}

// ============================================
// Floating controls and the cookie notice must not cover the mobile estimate form.
const visibleLeadForms = new Set();
let leadFormObserver = null;
let leadFormVisibilityFrame = 0;
function syncLeadFormVisibility() {
    leadFormVisibilityFrame = 0;
    const height = document.documentElement.clientHeight || window.innerHeight;
    const width = document.documentElement.clientWidth || window.innerWidth;
    visibleLeadForms.clear();
    document.querySelectorAll('#form').forEach(form => {
        const rect = form.getBoundingClientRect();
        if (rect.width > 0 && rect.height > 0 && rect.bottom > 0 && rect.top < height && rect.right > 0 && rect.left < width) visibleLeadForms.add(form);
    });
    document.body.classList.toggle('form-in-view', visibleLeadForms.size > 0);
}
function requestLeadFormVisibility() {
    if (!leadFormObserver && !leadFormVisibilityFrame) leadFormVisibilityFrame = requestAnimationFrame(syncLeadFormVisibility);
}
try {
    if (typeof IntersectionObserver === 'function') {
        leadFormObserver = new IntersectionObserver(entries => {
            entries.forEach(entry => entry.isIntersecting ? visibleLeadForms.add(entry.target) : visibleLeadForms.delete(entry.target));
            document.body.classList.toggle('form-in-view', visibleLeadForms.size > 0);
        }, {threshold: 0});
        document.querySelectorAll('#form').forEach(form => leadFormObserver.observe(form));
    }
} catch (_) {
    leadFormObserver?.disconnect();
    leadFormObserver = null;
}
if (!leadFormObserver) {
    syncLeadFormVisibility();
    window.addEventListener('scroll', requestLeadFormVisibility, {passive: true});
    window.addEventListener('resize', requestLeadFormVisibility, {passive: true});
    window.addEventListener('load', requestLeadFormVisibility, {once: true});
    window.addEventListener('pageshow', requestLeadFormVisibility);
    window.visualViewport?.addEventListener('resize', requestLeadFormVisibility, {passive: true});
}
// A session cookie shares one visit across pages, reloads and tabs.
const AUTO_CALLBACK_VISIT_COOKIE = 'avtokai_callback_visit_v1';
const autoCallbackPageStartedAt = Date.now();
function readAutoCallbackVisit() {
    try {
        const prefix = AUTO_CALLBACK_VISIT_COOKIE + '=';
        const entry = document.cookie.split(';').map(value => value.trim()).find(value => value.startsWith(prefix));
        if (!entry) return null;
        const visit = JSON.parse(decodeURIComponent(entry.slice(prefix.length)));
        if (!Number.isFinite(visit?.startedAt) || visit.startedAt <= 0 || visit.startedAt > Date.now()
            || typeof visit.shown !== 'boolean') return null;
        return {startedAt: visit.startedAt, shown: visit.shown};
    } catch (_) { return null; }
}
function saveAutoCallbackVisit(visit) {
    try {
        document.cookie = AUTO_CALLBACK_VISIT_COOKIE + '=' + encodeURIComponent(JSON.stringify(visit))
            + '; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
        const saved = readAutoCallbackVisit();
        return saved?.startedAt === visit.startedAt && saved.shown === visit.shown;
    } catch (_) { return false; }
}
const autoCallbackVisit = readAutoCallbackVisit();
let autoCallbackShown = autoCallbackVisit?.shown === true;
let pendingExitIntent = null;
const autoCallbackVisitReady = (async () => {
    if (autoCallbackVisit || !navigator.locks?.request) return;
    try {
        await navigator.locks.request('avtokai-auto-callback-v1', {ifAvailable: true}, lock => {
            // Another tab may already have created or consumed this visit while we waited.
            if (!lock || readAutoCallbackVisit()) return;
            saveAutoCallbackVisit({startedAt: autoCallbackPageStartedAt, shown: autoCallbackShown});
        });
    } catch (_) { /* Without shared storage, only explicit manual openings are available. */ }
})();

function cancelPendingExitIntent() {
    if (pendingExitIntent !== null) {
        clearTimeout(pendingExitIntent);
        pendingExitIntent = null;
    }
}

function rememberCallbackShown() {
    autoCallbackShown = true;
    cancelPendingExitIntent();
    const visit = readAutoCallbackVisit() || {startedAt: autoCallbackPageStartedAt, shown: false};
    return saveAutoCallbackVisit({...visit, shown: true});
}

function autoCallbackBlocked() {
    return document.visibilityState !== 'visible'
        || document.querySelector('.modal.active, .nav-menu.active, #messengerWidgetToggle[aria-expanded="true"], form[data-submitting="true"]')
        || document.activeElement?.closest('form');
}

async function showAutoCallback(trigger) {
    await autoCallbackVisitReady;
    const modal = document.getElementById('callbackModal');
    if (autoCallbackShown || autoCallbackBlocked() || !modal || !navigator.locks?.request) return;
    try {
        // Claim the shared visit before opening, including across simultaneous tabs.
        await navigator.locks.request('avtokai-auto-callback-v1', {ifAvailable: true}, lock => {
            if (!lock || autoCallbackShown || autoCallbackBlocked()) return;
            const visit = readAutoCallbackVisit();
            if (!visit || visit.shown || (trigger === 'exit' && Date.now() - visit.startedAt < 5000)) return;
            if (!rememberCallbackShown()) return;
            openModal('callback');
            if (modal.classList.contains('active') && trigger === 'exit') sendMetricaGoal('exit_intent');
        });
    } catch (_) { /* Manual buttons still work when shared visit storage is unavailable. */ }
}

document.addEventListener('mouseleave', function(e) {
    const visit = readAutoCallbackVisit();
    if (e.clientY > 0 || !visit || visit.shown || Date.now() - visit.startedAt < 5000
        || autoCallbackShown || pendingExitIntent !== null
        || !matchMedia('(hover: hover)').matches || autoCallbackBlocked()) return;
    pendingExitIntent = setTimeout(() => {
        pendingExitIntent = null;
        showAutoCallback('exit');
    }, 500);
});
document.addEventListener('mouseenter', cancelPendingExitIntent);
document.addEventListener('mousemove', cancelPendingExitIntent, {passive: true});
document.addEventListener('visibilitychange', () => {
    if (document.visibilityState !== 'visible') cancelPendingExitIntent();
});
window.addEventListener('pagehide', cancelPendingExitIntent);

// ============================================
// ОТСЛЕЖИВАНИЕ ВРЕМЕНИ НА САЙТЕ
// ============================================
let timeOnSite = 0;
const timeOnSiteInterval = setInterval(() => {
    timeOnSite += 1;
    if (timeOnSite === 30) { // 30 секунд
        sendMetricaGoal('time_30s');
    } else if (timeOnSite === 60) { // 1 минута
        sendMetricaGoal('time_1m');
    } else if (timeOnSite === 120) { // 2 минуты
        sendMetricaGoal('time_2m');
    } else if (timeOnSite === 300) { // 5 минут
        sendMetricaGoal('time_5m');
    }
    if (timeOnSite >= 300) clearInterval(timeOnSiteInterval);
}, 1000);

// ============================================
// ОТСЛЕЖИВАНИЕ ГЛУБИНЫ ПРОКРУТКИ
// ============================================
let scrollDepth = {
    '25%': false,
    '50%': false,
    '75%': false,
    '100%': false
};

window.addEventListener('scroll', function() {
    const windowHeight = window.innerHeight;
    const documentHeight = document.documentElement.scrollHeight - windowHeight;
    const scrollTop = window.scrollY;
    const scrollPercentage = (scrollTop / documentHeight) * 100;

    if (documentHeight > 0 && scrollPercentage >= 70) showAutoCallback('scroll');
    
    if (scrollPercentage >= 25 && !scrollDepth['25%']) {
        scrollDepth['25%'] = true;
        sendMetricaGoal('scroll_25');
    }
    if (scrollPercentage >= 50 && !scrollDepth['50%']) {
        scrollDepth['50%'] = true;
        sendMetricaGoal('scroll_50');
    }
    if (scrollPercentage >= 75 && !scrollDepth['75%']) {
        scrollDepth['75%'] = true;
        sendMetricaGoal('scroll_75');
    }
    if (scrollPercentage >= 99 && !scrollDepth['100%']) {
        scrollDepth['100%'] = true;
        sendMetricaGoal('scroll_100');
    }
});

// ============================================
// ОТСЛЕЖИВАНИЕ ФОКУСА НА ПОЛЯХ ФОРМЫ
// ============================================
document.querySelectorAll('#orderForm input, #orderForm select').forEach(field => {
    field.addEventListener('focus', function() {
        const fieldName = this.name || this.id || 'unknown';
        sendMetricaGoal('form_field_focus', {
            field_name: fieldName
        });
    });
});

const backToTop = document.getElementById('backToTop');
if (backToTop) {
    const topLogo = document.querySelector('#header .logo-wrapper');
    function updateBackToTop() {
        const hide = window.scrollY <= 600;
        if (hide && document.activeElement === backToTop) topLogo?.focus({preventScroll: true});
        if (backToTop.hidden !== hide) backToTop.hidden = hide;
    }
    backToTop.addEventListener('click', () => {
        if (window.location.hash) {
            window.history.replaceState(window.history.state, '', window.location.pathname + window.location.search);
        }
        topLogo?.focus({preventScroll: true});
        window.scrollTo({top: 0, left: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'});
    });
    window.addEventListener('scroll', updateBackToTop, {passive: true});
    window.addEventListener('pageshow', updateBackToTop);
    updateBackToTop();
}

// VIDEO CAROUSEL START
const videoTrack = document.getElementById('vsliderTrack');
const videoPrevious = document.querySelector('.vslider-arrow.left');
const videoNext = document.querySelector('.vslider-arrow.right');
const videoControls = document.querySelector('#video-reviews .vslider-controls');
const videoSlides = videoTrack ? [...videoTrack.querySelectorAll('.vslide')] : [];
const reviewVideos = videoSlides.map(slide => slide.querySelector('video'));
const reviewVideoStates = new Map();
const videoMobile = matchMedia('(max-width: 600px)');
const videoReducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
let activeVideoIndex = 0;
let centeredVideoLayout = null;
let videoLoopTimer;
let videoTouching = false;
let videoNavigation = null;
let videoNavigationTimer;
let videoFirstEdge = null;
let videoLastEdge = null;
function videoPosition(card, centered) {
    return card.offsetLeft + (centered ? (card.offsetWidth - videoTrack.clientWidth) / 2 : 0);
}
function videoMetrics() {
    const cards = videoSlides;
    const step = cards.length > 1 ? cards[1].offsetLeft - cards[0].offsetLeft : videoTrack.clientWidth;
    const centered = videoMobile.matches;
    const start = videoPosition(cards[0], centered);
    const visible = centered ? 1 : Math.max(1, Math.round((videoTrack.clientWidth + 20) / step));
    return {step, start, centered, visible, count: cards.length, first: Math.round((videoTrack.scrollLeft - start) / step)};
}
function updateVideoControls() {
    const fits = videoTrack.scrollWidth <= videoTrack.clientWidth + 2;
    if (fits && videoControls.contains(document.activeElement)) videoTrack.focus({preventScroll: true});
    videoControls.hidden = fits;
    videoPrevious.disabled = !videoMobile.matches && activeVideoIndex <= 0;
    videoNext.disabled = !videoMobile.matches && activeVideoIndex >= videoSlides.length - 1;
}
function cancelVideoNavigation() {
    clearTimeout(videoNavigationTimer);
    videoNavigation = null;
}
function finishVideoNavigation() {
    const navigation = videoNavigation;
    if (!navigation || Math.abs(videoTrack.scrollLeft - navigation.left) > 2) return false;
    if (navigation.loop) videoTrack.scrollTo({left: navigation.realLeft, behavior: 'instant'});
    cancelVideoNavigation();
    checkReviewVisibility();
    updateVideoControls();
    return true;
}
function focusReviewVideo(video, direction = 0) {
    cancelVideoNavigation();
    clearTimeout(videoLoopTimer);
    const index = reviewVideos.indexOf(video);
    const centered = videoMobile.matches;
    const realLeft = videoPosition(videoSlides[index], centered);
    let card = videoSlides[index];
    if (centered && !videoReducedMotion.matches) {
        if (direction > 0 && activeVideoIndex === videoSlides.length - 1 && index === 0) card = videoLastEdge;
        else if (direction < 0 && activeVideoIndex === 0 && index === videoSlides.length - 1) card = videoFirstEdge;
    }
    card ||= videoSlides[index];
    const left = Math.max(0, Math.min(videoPosition(card, centered), videoTrack.scrollWidth - videoTrack.clientWidth));
    const animated = !videoReducedMotion.matches && Math.abs(videoTrack.scrollLeft - left) > 2;
    activeVideoIndex = index;
    if (animated) {
        const navigation = {video, left, realLeft, loop: card !== videoSlides[index]};
        videoNavigation = navigation;
        videoNavigationTimer = setTimeout(() => {
            if (videoNavigation !== navigation || finishVideoNavigation()) return;
            cancelVideoNavigation();
            checkReviewVisibility();
        }, 1200);
    }
    videoTrack.scrollTo({left, behavior: animated ? 'smooth' : 'instant'});
}
function slideVideos(direction) {
    if (!videoTrack || !reviewVideos.length) return;
    const count = reviewVideos.length;
    const next = activeVideoIndex + direction;
    const target = videoMobile.matches ? ((next % count) + count) % count : Math.min(Math.max(0, next), count - 1);
    // Keep play() in the original gesture while the selected real card moves into view.
    startReviewVideo(reviewVideos[target], direction);
    updateVideoControls();
}
function reviewVideoVisible(video) {
    if (document.hidden) return false;
    if (document.fullscreenElement?.contains(video) || video.webkitDisplayingFullscreen) return true;
    const bounds = video.getBoundingClientRect();
    const trackBounds = videoTrack.getBoundingClientRect();
    if (bounds.width <= 0 || bounds.height <= 0 || trackBounds.width <= 0) return false;
    const height = window.innerHeight || document.documentElement.clientHeight;
    const width = window.innerWidth || document.documentElement.clientWidth;
    const headerBottom = document.getElementById('header')?.getBoundingClientRect().bottom || 0;
    const visibleHeight = Math.max(0, Math.min(bounds.bottom, height) - Math.max(bounds.top, Math.min(headerBottom, height), 0));
    const visibleWidth = Math.max(0, Math.min(bounds.right, trackBounds.right, width) - Math.max(bounds.left, trackBounds.left, 0));
    return visibleHeight >= Math.min(bounds.height, height) * .25
        && (visibleWidth >= Math.min(bounds.width, trackBounds.width) * .5 || videoNavigation?.video === video);
}
function updateReviewVideo(video) {
    const state = reviewVideoStates.get(video);
    if (!state) return;
    // The invisible picture target stays available; native seek/volume/fullscreen keep their lower strip.
    state.start.hidden = false;
    state.start.style.bottom = video.controls ? '64px' : '0';
    state.start.setAttribute('aria-label', `${state.wanted ? 'Приостановить' : 'Смотреть'} видеоотзыв клиента ${reviewVideos.indexOf(video) + 1}`);
    if (state.starting) state.start.setAttribute('aria-busy', 'true');
    else state.start.removeAttribute('aria-busy');
}
function pauseReviewVideo(video) {
    const state = reviewVideoStates.get(video);
    if (!state) return;
    if (videoNavigation?.video === video) cancelVideoNavigation();
    state.wanted = false;
    state.starting = false;
    state.generation++;
    video.pause();
    updateReviewVideo(video);
}
function pauseReviewVideos(except = null) {
    reviewVideos.forEach(video => { if (video !== except) pauseReviewVideo(video); });
}
function checkReviewVisibility() {
    reviewVideos.forEach(video => {
        const state = reviewVideoStates.get(video);
        if (state && (state.wanted || !video.paused) && !reviewVideoVisible(video)) pauseReviewVideo(video);
    });
}
function showReviewVideoError(video) {
    const state = reviewVideoStates.get(video);
    if (!state) return;
    pauseReviewVideo(video);
    video.controls = false;
    video.tabIndex = -1;
    state.feedback.textContent = 'Не удалось запустить видео. Попробуйте ещё раз.';
    state.feedback.hidden = false;
    updateReviewVideo(video);
    if (document.activeElement === video) state.start.focus({preventScroll: true});
}
function startReviewVideo(video, direction = 0) {
    const state = reviewVideoStates.get(video);
    if (!state || document.hidden) return;
    pauseReviewVideos(video);
    state.wanted = true;
    state.starting = true;
    const generation = ++state.generation;
    state.feedback.hidden = true;
    focusReviewVideo(video, direction);
    updateReviewVideo(video);
    try {
        if (video.error) video.load();
        const request = video.play();
        request?.then(() => {
            if (state.generation !== generation) return;
            state.starting = false;
            if (!state.wanted || !reviewVideoVisible(video)) pauseReviewVideo(video);
            else updateReviewVideo(video);
        }).catch(error => {
            if (state.generation !== generation || !state.wanted) return;
            if (error.name === 'AbortError') pauseReviewVideo(video);
            else showReviewVideoError(video);
        });
    } catch (error) {
        if (state.generation === generation) showReviewVideoError(video);
    }
}
function settleVideoLoop() {
    clearTimeout(videoLoopTimer);
    if (videoTouching) return;
    if (videoNavigation) { finishVideoNavigation(); return; }
    const m = videoMetrics();
    if (!m.centered || (m.first >= 0 && m.first < m.count)) return;
    activeVideoIndex = m.first < 0 ? m.count - 1 : 0;
    videoTrack.scrollTo({left: videoPosition(videoSlides[activeVideoIndex], true), behavior: 'instant'});
}
function layoutVideoCarousel() {
    cancelVideoNavigation();
    clearTimeout(videoLoopTimer);
    const m = videoMetrics();
    centeredVideoLayout = m.centered;
    const target = m.centered ? activeVideoIndex : Math.min(activeVideoIndex, Math.max(0, m.count - m.visible));
    videoTrack.scrollTo({left: videoPosition(videoSlides[target], m.centered), behavior: 'instant'});
    updateVideoControls();
}
if (videoTrack && videoPrevious && videoNext && videoControls) {
function videoEdgePoster(slide) {
    const edge = document.createElement('div');
    edge.className = 'vslide video-loop-edge';
    edge.setAttribute('aria-hidden', 'true');
    const poster = document.createElement('img');
    poster.src = slide.querySelector('video').poster;
    poster.alt = '';
    poster.width = 288;
    poster.height = 512;
    poster.loading = 'lazy';
    poster.decoding = 'async';
    edge.append(poster);
    return edge;
}
videoFirstEdge = videoEdgePoster(videoSlides[videoSlides.length - 1]);
videoLastEdge = videoEdgePoster(videoSlides[0]);
videoTrack.prepend(videoFirstEdge);
videoTrack.append(videoLastEdge);
videoTrack.addEventListener('scroll', () => {
    const m = videoMetrics();
    if (m.centered !== centeredVideoLayout) return;
    if (videoNavigation) finishVideoNavigation();
    if (!videoNavigation) {
        if (m.centered) activeVideoIndex = ((m.first % m.count) + m.count) % m.count;
        else if (videoTrack.scrollWidth > videoTrack.clientWidth + 2 && !reviewVideoStates.get(reviewVideos[activeVideoIndex])?.wanted) activeVideoIndex = Math.min(Math.max(0, m.first), m.count - 1);
    }
    checkReviewVisibility();
    updateVideoControls();
    clearTimeout(videoLoopTimer);
    if (m.centered) videoLoopTimer = setTimeout(settleVideoLoop, 160);
}, {passive: true});
videoTrack.addEventListener('scrollend', settleVideoLoop);
videoTrack.addEventListener('touchstart', () => {
    videoTouching = true;
    cancelVideoNavigation();
    checkReviewVisibility();
    clearTimeout(videoLoopTimer);
}, {passive: true});
function finishVideoTouch(event) {
    videoTouching = event.touches.length > 0;
    if (!videoTouching) videoLoopTimer = setTimeout(settleVideoLoop, 160);
}
videoTrack.addEventListener('touchend', finishVideoTouch, {passive: true});
videoTrack.addEventListener('touchcancel', finishVideoTouch, {passive: true});
videoTrack.addEventListener('keydown', event => {
    if (event.target !== videoTrack) return;
    if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
        event.preventDefault(); slideVideos(event.key === 'ArrowRight' ? 1 : -1);
    }
});
let videoLayoutObserver = null;
try {
    if (typeof ResizeObserver === 'function') {
        videoLayoutObserver = new ResizeObserver(layoutVideoCarousel);
        videoLayoutObserver.observe(videoTrack);
    }
} catch (_) {
    videoLayoutObserver?.disconnect();
    videoLayoutObserver = null;
}
if (!videoLayoutObserver) window.addEventListener('resize', layoutVideoCarousel, {passive: true});
videoMobile.addEventListener('change', layoutVideoCarousel);
layoutVideoCarousel();
reviewVideos.forEach(video => {
    const slide = video.closest('.vslide');
    const feedback = slide.querySelector('.video-feedback');
    const start = slide.querySelector('.video-start');
    const state = {start, feedback, wanted: false, starting: false, generation: 0};
    reviewVideoStates.set(video, state);
    start.setAttribute('role', 'button');
    function toggleVideo() {
        if (state.wanted || !video.paused) pauseReviewVideo(video);
        else startReviewVideo(video);
    }
    start.addEventListener('click', event => {
        event.preventDefault();
        toggleVideo();
    });
    start.addEventListener('keydown', event => {
        if (event.key === ' ') {
            event.preventDefault();
            if (!event.repeat) toggleVideo();
        }
    });
    video.addEventListener('play', () => {
        if (video.paused) return; // A queued play event may arrive after an intentional pause.
        if (!reviewVideoVisible(video)) { pauseReviewVideo(video); return; }
        pauseReviewVideos(video);
        state.wanted = true;
        activeVideoIndex = reviewVideos.indexOf(video);
        if (videoMobile.matches && videoNavigation?.video !== video) focusReviewVideo(video);
        video.controls = true;
        video.tabIndex = 0;
        updateReviewVideo(video);
        feedback.hidden = true;
    });
    video.addEventListener('playing', () => {
        if (!state.wanted || !reviewVideoVisible(video)) { pauseReviewVideo(video); return; }
        state.starting = false;
        updateReviewVideo(video);
    });
    video.addEventListener('pause', () => {
        // Ignore an obsolete queued pause if the user has already resumed this video.
        if (!video.paused) return;
        state.wanted = false;
        state.starting = false;
        state.generation++;
        updateReviewVideo(video);
    });
    video.addEventListener('ended', () => {
        pauseReviewVideo(video);
        video.controls = false;
        video.tabIndex = -1;
        updateReviewVideo(video);
        if (document.activeElement === video) start.focus({preventScroll: true});
    });
    video.addEventListener('error', () => showReviewVideoError(video));
    updateReviewVideo(video);
});
let videoVisibilityFrame = 0;
function scheduleReviewVisibility() {
    if (videoVisibilityFrame) return;
    videoVisibilityFrame = requestAnimationFrame(() => {
        videoVisibilityFrame = 0;
        checkReviewVisibility();
    });
}
window.addEventListener('scroll', scheduleReviewVisibility, {passive: true});
window.addEventListener('resize', scheduleReviewVisibility, {passive: true});
window.addEventListener('pagehide', () => pauseReviewVideos());
document.addEventListener('visibilitychange', () => { if (document.hidden) pauseReviewVideos(); });
let reviewVisibilityObserver = null;
try {
    if (typeof IntersectionObserver === 'function') {
        reviewVisibilityObserver = new IntersectionObserver(checkReviewVisibility, {threshold: [0, .25, .5]});
        reviewVideos.forEach(video => reviewVisibilityObserver.observe(video));
    }
} catch (_) { reviewVisibilityObserver?.disconnect(); }
}
// VIDEO CAROUSEL END
