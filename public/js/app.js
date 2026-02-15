// Validation AJAX pour l'inscription
$(document).ready(function() {
    $('#email').on('blur', function() {
        const email = $(this).val();
        
        $.post('/api/validate/register', {
            field: 'email',
            value: email
        }, function(response) {
            if (!response.valid) {
                $('#email').addClass('is-invalid');
                $('#email-error').text(response.errors.email);
            } else {
                $('#email').removeClass('is-invalid');
                $('#email-error').text('');
            }
        });
    });
});