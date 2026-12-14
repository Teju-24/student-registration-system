$(document).ready(function () {
    const $form = $('#registrationForm');
    const $submitBtn = $('#submitBtn');

    $('input, select, textarea')
        .on('focus', function () {
            $(this).closest('.form-group').addClass('focused');
        })
        .on('blur', function () {
            $(this).closest('.form-group').removeClass('focused');
        });

    $('input, select, textarea').on('input change', function () {
        const id = $(this).attr('id') || $(this).attr('name');
        clearError(id);
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        $('.error-msg').text('');
        $('input, select, textarea').removeClass('error');

        let isValid = true;

        function required(value, field, message) {
            if (!value) {
                showError(field, message);
                isValid = false;
            }
        }

        const fullName = $('#fullName').val().trim();
        required(fullName, 'fullName', 'Full name is required.');
        if (fullName && fullName.length < 3) {
            showError('fullName', 'Name must be at least 3 characters.');
            isValid = false;
        }

        const email = $('#email').val().trim();
        required(email, 'email', 'Email is required.');
        if (email && !isValidEmail(email)) {
            showError('email', 'Please enter a valid email address.');
            isValid = false;
        }

        const phone = $('#phone').val().trim();
        required(phone, 'phone', 'Phone number is required.');

        if (phone && !isValidPhone(phone)) {
            showError('phone', 'Enter a valid 10-digit mobile number.');
            isValid = false;
        }

        const usn = $('#usn').val().trim().toUpperCase();
        required(usn, 'usn', 'USN is required.');
        if (usn && !isValidUSN(usn)) {
            showError('usn', 'Invalid USN format (e.g. 1BI24CS001).');
            isValid = false;
        }
        required(
            $('input[name="gender"]:checked').val(),
            'gender',
            'Please select your gender.'
        );
        required(
            $('#course').val(),
            'course',
            'Please select a course.'
        );
        required(
            $('#semester').val(),
            'semester',
            'Please select a semester.'
        );

        if (!$('#terms').is(':checked')) {
            showError('terms', 'You must accept the terms and conditions.');
            isValid = false;
        }

        if (!isValid) {
            const $firstError = $('.error-msg').filter(function () {
                return $(this).text() !== '';
            }).first();

            if ($firstError.length) {
                $('html, body').animate({
                    scrollTop: $firstError.offset().top - 120
                }, 400);
            }
            return false;
        }
        $submitBtn.prop('disabled', true).text('Submitting...');

        setTimeout(function () {
            $form.off('submit');
            $form[0].submit();
        }, 350);
    });

    function showError(fieldId, message) {
        $('#' + fieldId).addClass('error');
        $('#' + fieldId + 'Error').text(message);
    }

    function clearError(fieldId) {
        $('#' + fieldId).removeClass('error');
        $('#' + fieldId + 'Error').text('');
    }

    function isValidEmail(email) {
        return /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email);
    }

    function isValidPhone(phone) {
        const cleaned = phone.replace(/[\s\-()]/g, '');
        return /^(\+91|0)?[6-9]\d{9}$/.test(cleaned);
    }

    function isValidUSN(usn) {
        return /^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/.test(usn);
    }
});
