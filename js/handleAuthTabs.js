document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.auth-tabs button');
    const forms = document.querySelectorAll('.auth-form');

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const targetFormId = this.getAttribute('data-target');

            tabs.forEach(t => t.classList.remove('active'));
            forms.forEach(f => f.classList.remove('active'));

            this.classList.add('active');
            document.getElementById(targetFormId).classList.add('active');
        });
    });
});
