<?php
/*
Template Name: Contact Page
*/
get_header(); ?>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const contactForm = document.getElementById("contact-form");
        if (contactForm) {
            contactForm.addEventListener("submit", async function (e) {
                e.preventDefault();

                const form = e.target;
                const data = new FormData(form);

                try {
                    console.log(data)
                    console.log("<?php echo get_template_directory_uri(); ?>/contact_form.php")
                    const res = await fetch("<?php echo get_template_directory_uri(); ?>/contact_form.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify(Object.fromEntries(data.entries()))
                    });

                    const json = await res.json();

                    if (res.ok && json.success) {
                        alert(json.message || "Mensaje enviado correctamente");
                        form.reset();
                    } else {
                        let errorMessage = json.message || "Error al enviar el mensaje.";
                        if (json.errors) {
                            errorMessage += "\n" + Object.values(json.errors).join("\n");
                        }
                        alert(errorMessage);
                    }
                } catch (err) {
                    console.error("Fetch error: ", err);
                    alert("Ocurrió un error inesperado al enviar el mensaje.");
                }
            });
        }
    });
</script>

<div class="container my-5 pt-5">
    <div class="row mb-5 text-center">
        <div class="col-lg-12">
            <h1 class="cinematic-title">Get in Touch</h1>
            <p class="sub-headline mt-3">We'd love to hear from you. Drop us a line!</p>
        </div>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0" style="border-radius: 16px;">
                <div class="card-body p-4 p-md-5">
                    <form id="contact-form" action="contact_form.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="name" class="form-label fw-bold">Name</label>
                                <input type="text" class="form-control form-control-lg" id="name" name="name"
                                    placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="email" class="form-label fw-bold">Email address</label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email"
                                    placeholder="name@example.com" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="subject" class="form-label fw-bold">Subject</label>
                            <input type="text" class="form-control form-control-lg" id="subject" name="subject"
                                placeholder="How can we help you?">
                        </div>
                        <div class="mb-4">
                            <label for="message" class="form-label fw-bold">Message</label>
                            <textarea class="form-control form-control-lg" id="message" name="message" rows="6"
                                placeholder="Your message here..." required></textarea>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-lg fw-bold text-dark"
                                style="background-color: #fcbe04; border-radius: 30px; padding: 12px;">Send
                                Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5 text-center">
        <div class="col-md-4 mb-4 mb-md-0">
            <div class="p-4 bg-light rounded-4 h-100">
                <i class="fa-solid fa-location-dot fs-1 mb-3" style="color: #fcbe04;"></i>
                <h5 class="fw-bold">Visit Us</h5>
                <p class="text-muted mb-0">📍 38507 W Mile 7 Rd Peñitas, Texas 78576</p>
                <p class="text-muted mb-0">📍 5503 W MILE 3 RD MISSION, TEXAS 78574</p>
                <p class="text-muted mb-0">📍 2115 E MAIN AVE ALTON TEXAS</p>
            </div>
        </div>
        <div class="col-md-4 mb-4 mb-md-0">
            <div class="p-4 bg-light rounded-4 h-100">
                <i class="fa-solid fa-phone fs-1 mb-3" style="color: #fcbe04;"></i>
                <h5 class="fw-bold">Call Us</h5>
                <p class="text-muted mb-0">+1 956-600-7225<br>Mon-Sun, 12:00 pm - 12:00 am</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-light rounded-4 h-100">
                <i class="fa-solid fa-envelope fs-1 mb-3" style="color: #fcbe04;"></i>
                <h5 class="fw-bold">Email Us</h5>
                <a href="mailto:contact@eltomamas.com">
                    <p class="text-muted mb-0">contact@eltomamas.com</p>
                </a>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>