/**
 * El Toma Más - Main JavaScript
 */

(function ($) {
    'use strict';

    // Document ready
    $(document).ready(function () {

        // Add smooth scrolling to all links
        $('a[href*="#"]:not([href="#"])').click(function () {
            if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '')
                && location.hostname == this.hostname) {
                var target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 100
                    }, 1000);
                    return false;
                }
            }
        });

        // Add active class to current menu item
        var url = window.location.href;
        $('.navbar-nav .nav-link').each(function () {
            if (this.href === url) {
                $(this).addClass('active');
            }
        });

        // Custom code goes here
        console.log('El Toma Más theme loaded successfully!');

        document.getElementById("contact-form").addEventListener("submit", async function (e) {
            e.preventDefault();
            fetch('contact_form.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, email, subject, message })
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        // Mostrar mensaje de éxito
                        alert("¡Mensaje enviado con éxito!" + data.message);
                    } else {
                        console.error(data.errors); // Errores de validación por campo
                    }
                });

        });

    })(jQuery)
});