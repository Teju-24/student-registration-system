/**
 * Student Online Registration - Client-side validation & jQuery interactions
 */

$(document).ready(function () {
    const $form = $('#registrationForm');
    const $submitBtn = $('#submitBtn');

    // ===== jQuery Interaction: smooth focus highlight & button feedback =====
    $('input, select, textarea').on('focus', function () {
        $(this).closest('.form-group').addClass('focused');
    }).on('blur', function () {
        $(this).closest('.form-group').removeClass('focused');
    });

    // Clear error when user starts typing / selecting
    $('input, select, textarea').on('input change', function () {
        const id = $(this).attr('id') || $(this).attr('name');
        clearError(id);
        // special handling for radio group
        if ($(this).attr('name') === 'gender') {
            clearError('gender');
        }
        if ($(this).attr('id') === 'terms') {
            clearError('terms');
        }
    });

    // ===== Form submit handler =====
    $form.on('submit', function (e) {
        e.preventDefault();

        // Clear previous errors
        $('.error-msg').text('');
        $('input, select, textarea').removeClass('error');

        let isValid = true;

        // --- Required text fields ---
        const fullName = $('#fullName').val().trim();
        if (fullName === '') {
            showError('fullName', 'Full name is required.');
            isValid = false;
        } else if (fullName.length < 3) {
            showError('fullName', 'Name must be at least 3 characters.');
            isValid = false;
        }

        // --- Email validation ---
        const email = $('#email').val().trim();
        if (email === '') {
            showError('email', 'Email is required.');
            isValid = false;
        } else if (!isValidEmail(email)) {
            showError('email', 'Please enter a valid email address.');
            isValid = false;
        }

        // --- Phone validation (10-digit Indian mobile) ---
        const phone = $('#phone').val().trim();
        if (phone === '') {
            showError('phone', 'Phone number is required.');
            isValid = false;
        } else if (!isValidPhone(phone)) {
            showError('phone', 'Enter a valid 10-digit mobile number.');
            isValid = false;
        }

        // --- USN validation ---
        const usn = $('#usn').val().trim().toUpperCase();
        if (usn === '') {
            showError('usn', 'USN is required.');
            isValid = false;
        } else if (!isValidUSN(usn)) {
            showError('usn', 'Invalid USN format (e.g. 1BI24CS001).');
            isValid = false;
        }

        // --- Gender radio ---
        if (!$('input[name="gender"]:checked').length) {
            showError('gender', 'Please select your gender.');
            isValid = false;
        }

        // --- Course select ---
        if ($('#course').val() === '') {
            showError('course', 'Please select a course.');
            isValid = false;
        }

        // --- Semester select ---
        if ($('#semester').val() === '') {
            showError('semester', 'Please select a semester.');
            isValid = false;
        }

        // --- Terms checkbox ---
        if (!$('#terms').is(':checked')) {
            showError('terms', 'You must accept the terms and conditions.');
            isValid = false;
        }

        if (!isValid) {
            // Scroll to first error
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

        // All good → visual feedback then submit
        $submitBtn.prop('disabled', true).text('Submitting...');
        // Small delay so user sees the button change (jQuery interaction)
        setTimeout(function () {
            $form.off('submit'); // prevent re-trigger of this handler
            $form[0].submit();  // native submit
        }, 350);
    });

    // ===== Helper functions =====
    function showError(fieldId, message) {
        const $el = $('#' + fieldId);
        if ($el.length) {
            $el.addClass('error');
        }
        // for radio group the error span is genderError
        const errorId = fieldId + 'Error';
        $('#' + errorId).text(message);
    }

    function clearError(fieldId) {
        const $el = $('#' + fieldId);
        if ($el.length) {
            $el.removeClass('error');
        }
        $('#' + fieldId + 'Error').text('');
    }

    function isValidEmail(email) {
        // Practical email regex
        const re = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        return re.test(email);
    }

    function isValidPhone(phone) {
        // Accepts 10 digits, optionally starting with +91 or 0
        const cleaned = phone.replace(/[\s\-()]/g, '');
        // Indian mobile: 10 digits starting with 6-9
        return /^[6-9]\d{9}$/.test(cleaned) || /^(\+91|0)?[6-9]\d{9}$/.test(cleaned);
    }

    function isValidUSN(usn) {
        // Common VTU / Indian university format: 1XX21CS001 or similar
        // Letter/digit combinations, length 8-12
        return /^[A-Z0-9]{8,12}$/.test(usn);
    }
});
