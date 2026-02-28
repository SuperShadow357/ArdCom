function handleContactSubmit(event) {
            event.preventDefault();

            var form = event.target;
            var name = encodeURIComponent(form.elements['name'].value.trim());
            var fromEmail = encodeURIComponent(form.elements['email'].value.trim());
            var message = encodeURIComponent(form.elements['message'].value.trim());

            var toEmail = 'mihail.dimitrow.2008@gmail.com';

            var subject = encodeURIComponent('Contact form message from ' + name);
            var body = encodeURIComponent('You received a new message from ' + name + ' (' + fromEmail + ').\n\n');
            body += message;

            var mailtoLink = 'https://mail.google.com/mail/?view=cm&fs=1' +
                '&to=' + toEmail +
                '&su=' + subject +
                '&body=' + body;

            window.open(mailtoLink, '_blank');
        }

        document.addEventListener('DOMContentLoaded', function() {
            var form = document.getElementById('contactForm');
            if (form) {
                form.addEventListener('submit', handleContactSubmit);
            }
        });