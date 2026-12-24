const slides = document.querySelectorAll('.slide');
if (slides.length) {
    let current = 0;
    function show(step) {
        slides[current].hidden = true;
        current = (current + step + slides.length) % slides.length;
        slides[current].hidden = false;
    }
    document.querySelector('#prev').onclick = () => show(-1);
    document.querySelector('#next').onclick = () => show(1);
}

const calculator = document.querySelector('#calculator');
if (calculator) {
    const dance = document.querySelector('#dance');
    const count = document.querySelector('#count');
    const level = document.querySelector('#level');
    const hints = {
        beginner: 'Если вы делаете первые шаги в освоении танца. Занятия проводятся в группе.',
        basic: 'Если вы знакомы с каким-либо танцевальным направлением. Занятия проводятся в мини-группах (2-3 человека).',
        advanced: 'Для опытных танцоров, которые хотят совершенствовать навыки. Индивидуальные занятия с персональным педагогом.'
    };
    function calculate() {
        const price = dance.selectedOptions[0].dataset[level.value];
        document.querySelector('#hint').textContent = hints[level.value];
        document.querySelector('#total').textContent = price * count.value + ' руб.';
    }
    calculator.onchange = calculate;
    calculate();
}

const form = document.querySelector('#signup');
if (form) {
    const phone = form.elements.phone;
    const mask = '+7(XXX)-XXX-XX-XX';
    const slots = [3, 4, 5, 8, 9, 10, 12, 13, 15, 16, 17];
    let digits = '';
    let prefixTyped = false;
    phone.inputMode = 'numeric';
    phone.autocomplete = 'tel';
    phone.setAttribute('aria-describedby', 'phone-error');

    function drawPhone(position) {
        let i = 0;
        phone.value = mask.replace(/X/g, () => digits[i++] || 'X');
        const cursor = slots[Math.min(position, digits.length)];
        phone.setSelectionRange(cursor, cursor);
        if (digits.length === 10) {
            document.querySelector('#phone-error').textContent = '';
            phone.removeAttribute('aria-invalid');
        }
    }

    function readPhone() {
        prefixTyped = false;
        let number = phone.value.replace(/^\+7\(/, '').replace(/\D/g, '');
        if (number.length === 11 && /^[78]/.test(number)) number = number.slice(1);
        digits = number.length <= 10 ? number : '';
        drawPhone(digits.length);
    }

    function digitIndex(position) {
        return slots.slice(0, digits.length).filter(slot => slot < position).length;
    }

    function editPhone(text, action) {
        let start = digitIndex(phone.selectionStart);
        let end = digitIndex(phone.selectionEnd);
        let added = text.replace(/\D/g, '');
        if (action.startsWith('delete')) {
            prefixTyped = false;
            if (start === end && phone.selectionStart === phone.selectionEnd) {
                if (action.endsWith('Backward')) start = Math.max(0, start - 1);
                else end++;
            }
        } else {
            if (!added) return;
            if (added.length >= 10) { start = 0; end = digits.length; }
            if (start === 0 && end === digits.length) {
                if (added.length === 11 && /^[78]/.test(added)) added = added.slice(1);
                else if (added === '7' && !digits && !prefixTyped) {
                    prefixTyped = true;
                    drawPhone(0);
                    return;
                }
            }
            prefixTyped = false;
            if (digits.length === 10 && start === 10 && added.length === 1 && digits[0] === '8') {
                digits = digits.slice(1);
                start = 9;
            }
            if (digits.length - (end - start) + added.length > 10) return;
        }
        digits = digits.slice(0, start) + added + digits.slice(end);
        drawPhone(start + added.length);
    }

    phone.onbeforeinput = function(event) {
        if (!event.cancelable) return;
        if (event.inputType.startsWith('delete') || event.data != null) {
            event.preventDefault();
            editPhone(event.data || '', event.inputType);
        }
    };
    phone.onpaste = function(event) {
        event.preventDefault();
        editPhone(event.clipboardData.getData('text'), 'insertFromPaste');
    };
    phone.oninput = readPhone;
    phone.onclick = function() {
        if (phone.selectionStart === phone.selectionEnd) drawPhone(digitIndex(phone.selectionStart));
    };
    phone.onfocus = function() {
        if (phone.selectionStart === phone.selectionEnd) drawPhone(digits.length);
    };
    form.addEventListener('reset', () => setTimeout(readPhone, 0));
    readPhone();

    form.onsubmit = function(event) {
        const fields = form.elements;
        const errors = {
            full_name: !fields.full_name.value.trim() || !/^[А-Яа-яЁё ]+$/.test(fields.full_name.value)
                ? 'Введите ФИО кириллицей, используя только буквы и пробелы.' : '',
            phone: /^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/.test(fields.phone.value)
                ? '' : 'Введите телефон в формате +7(XXX)-XXX-XX-XX.',
            email: fields.email.validity.valid && /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(fields.email.value)
                ? '' : 'Проверьте адрес электронной почты.',
            direction: fields.direction.value ? '' : 'Выберите направление.',
            consent: fields.consent.checked ? '' : 'Подтвердите согласие с политикой школы.'
        };
        for (const key in errors) {
            document.getElementById(key + '-error').textContent = errors[key];
            fields[key].setAttribute('aria-invalid', Boolean(errors[key]));
        }
        const first = form.querySelector('[aria-invalid="true"]');
        if (first) {
            event.preventDefault();
            first.focus();
        }
    };
}
