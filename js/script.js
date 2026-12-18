$(function () {
  function setError($field, message) {
    $field.toggleClass('invalid', !!message);
    $field.siblings('.field-error').text(message || '');
  }

  function validate() {
    let valid = true;
    $('#registrationForm [required]').each(function () {
      const $field = $(this);
      let message = '';
      const value = $.trim($field.val());

      if ($field.is(':checkbox') && !$field.is(':checked')) {
        message = 'You must accept the terms and conditions.';
      } else if (!value && !$field.is(':checkbox')) {
        message = 'This field is required.';
      } else if ($field.attr('id') === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
        message = 'Enter a valid email address.';
      } else if ($field.attr('id') === 'phone' && !/^[0-9\s+\-()]{7,15}$/.test(value)) {
        message = 'Enter a valid phone number.';
      } else if ($field.attr('id') === 'password' && value.length < 6) {
        message = 'Password must be at least 6 characters.';
      } else if ($field.attr('id') === 'confirmPassword' && value !== $('#password').val()) {
        message = 'Passwords do not match.';
      } else if ($field.attr('id') === 'dob' && value && new Date(value) >= new Date()) {
        message = 'Enter a valid past date of birth.';
      }

      setError($field, message);
      if (message) valid = false;
    });

    if (!$('#terms').is(':checked')) $('.terms-error').text('You must accept the terms and conditions.');
    else $('.terms-error').text('');
    return valid;
  }

  $('#registrationForm').on('submit', function (event) {
    if (!validate()) event.preventDefault();
  });

  $('#registrationForm input, #registrationForm select, #registrationForm textarea').on('input change', function () {
    const $field = $(this);
    setError($field, '');
  });
});
