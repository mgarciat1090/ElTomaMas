document.addEventListener("DOMContentLoaded", () => {
    const tl = gsap.timeline();
    const $ = (s) => document.querySelector(s);
    const $$ = (s) => gsap.utils.toArray(s);
    gsap.registerPlugin(ScrollTrigger);

    tl.to(".preloader-inner", {
        opacity: 0,
        y: -40,
        duration: 0.6
    })
        .to("#preloader", {
            y: "-100%",
            duration: 1.2,
            ease: "expo.inOut",
            onComplete: () => {
                document.getElementById("preloader").remove();

                // refresh ScrollTrigger positions after layout shift
                if (typeof ScrollTrigger !== "undefined") {
                    ScrollTrigger.refresh();
                }
            }
        });

    window.onpageshow = function () {
        window.scrollTo(0, 0);
    }



    // browser scroll restoration
    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }

    // Force scroll top immediately
    window.scrollTo(0, 0);

    function splitWords(selector) {
        const el = document.querySelector(selector);
        const words = el.textContent.split(" ");
        el.innerHTML = words
            .map(w => `<span style="display:inline-block">${w}&nbsp;</span>`)
            .join("");
    }
    function splitText(selector) {
        const el = document.querySelector(selector);
        if (!el) return;
        const text = el.textContent.trim();
        el.innerHTML = "";

        [...text].forEach(char => {
            const span = document.createElement("span");
            span.textContent = char === " " ? "\u00A0" : char;
            el.appendChild(span);
        });
    }
    const el = document.querySelector(".cinematic-title");
    const el2 = document.querySelector(".sub-headline");

    if (el && el.textContent.trim().length > 0) {
        splitText(".cinematic-title");
        gsap.from(".cinematic-title span", {
            scrollTrigger: {
                trigger: ".cinematic-title",
                start: "top 80%",   // when title hits 80% of viewport
                toggleActions: "play none none none",
            },
            y: 140,
            opacity: 0,
            scale: 1.6,
            filter: "blur(18px)",
            duration: 2,
            ease: "expo.out",
            stagger: 0.07
        });
    }

    if (el2 && el2.textContent.trim().length > 0) {
        splitWords(".sub-headline");
        gsap.from(".sub-headline span", {
            y: 20,
            opacity: 0,
            duration: 1,
            ease: "power2.out",
            stagger: 0.06,
            scrollTrigger: {
                trigger: ".sub-headline",
                start: "top 85%",
                once: true
            }
        });
    }


    function burstSparkles(count, originX, originY) {
        const container = document.querySelector(".assembly-section"); // parent

        for (let i = 0; i < count; i++) {
            const dot = document.createElement("div");
            dot.classList.add("sparkle");
            container.appendChild(dot);

            // random angle & distance
            const angle = Math.random() * Math.PI * 2;
            const distance = 80 + Math.random() * 120;

            const x = Math.cos(angle) * distance;
            const y = Math.sin(angle) * distance;

            gsap.set(dot, {
                x: originX,
                y: originY,
                scale: 0.6 + Math.random(),
                opacity: 1
            });

            gsap.to(dot, {
                x: originX + x,
                y: originY + y,
                opacity: 0,
                scale: 0.2,
                duration: 0.8 + Math.random() * 0.6,
                ease: "power2.out",
                onComplete: () => dot.remove()
            });
        }
    }

    function playAssembly() {
        const scene = $(".assembly-scene");
        if (!scene) return;

        const base2 = $$(".base2-class");
        const base = $$(".base-class");
        const topPart = $$(".topPart-class");
        const glow = $$(".glow");
        const tagline = $$(".sub-headline");

        gsap.set([base2, base, topPart, tagline, glow], { clearProps: 'all' });
        gsap.set(tagline, { opacity: 0 });

        gsap.set(base2, { y: 300, opacity: 0, scale: 0.7 });
        gsap.set(base, { y: 280, opacity: 0, scale: 0.7 });
        gsap.set(topPart, { y: -300, opacity: 0, scale: 0.7, rotation: -15 });
        gsap.set(glow, { opacity: 0 });

        const tl = gsap.timeline({
            defaults: { ease: 'back.out(1.4)' },
            scrollTrigger: {
                trigger: ".assembly-section",
                start: "top 25%",
                once: true,
            }
        });

        tl.to(base2, { y: 220, opacity: 1, scale: 1, duration: 0.4 }, 0.3)
            .to(base, { y: 220, opacity: 1, scale: 1, duration: 0.4 }, 0.65)
            .to(topPart, { y: 220, opacity: 1, scale: 1, rotation: 0, duration: 0.4, ease: 'elastic.out(1, 0.6)' }, 1.0)
            .to(scene, { x: -6, duration: 0.05 }, 1.65)
            .to(scene, { x: 6, duration: 0.05 }, 1.70)
            .to(scene, { x: -4, duration: 0.05 }, 1.75)
            .to(scene, { x: 0, duration: 0.05 }, 1.80)
            .to(glow, { opacity: 1, duration: 0.4 }, 1.65)
            .add(() => burstSparkles(22, 410, 240), 1.65)
            .add(() => burstSparkles(22, 40, 240), 1.65)
            .add(() => {
                gsap.to([base2, base, topPart], {
                    y: '-=10',
                    duration: 1.8,
                    ease: 'sine.inOut',
                    yoyo: true,
                    repeat: -1
                });
            }, 2.2)
            .to(tagline, { opacity: 1, y: 0, duration: 0.6 }, 2.0);
    }
    playAssembly();


    // ── Canvas frame-sequence with reactive orientation switching ──

    const LANDSCAPE_FRAME_COUNT = 75;
    const PORTRAIT_FRAME_COUNT = 40;

    const canvas = $("#hero-canvas");
    if (!canvas) return;
    const ctx = canvas.getContext("2d");

    const container = $(".assembly-section");
    if (!container) return;

    // Build the URL for a given frame index and orientation
    function frameSrc(index, landscape) {
        const base = landscape
            ? themeVars.imagesUrlLandscape
            : themeVars.imagesUrl;
        return base + `ezgif-frame-${String(index).padStart(3, "0")}.jpg`;
    }

    // Pre-load BOTH sets so orientation switches are instant
    const landscapeImages = [];
    const portraitImages = [];

    if (landscapeImages)
        for (let i = 0; i < LANDSCAPE_FRAME_COUNT; i++) {
            const img = new Image();
            img.src = frameSrc(i, true);
            landscapeImages.push(img);
        }
    if (portraitImages)
        for (let i = 0; i < PORTRAIT_FRAME_COUNT; i++) {
            const img = new Image();
            img.src = frameSrc(i, false);
            portraitImages.push(img);
        }

    // Track which set is active
    const orientationMql = window.matchMedia("(orientation: landscape)");
    let activeImages = orientationMql.matches ? landscapeImages : portraitImages;
    let frameCount = orientationMql.matches ? LANDSCAPE_FRAME_COUNT : PORTRAIT_FRAME_COUNT;

    const imageSeq = { frame: 0 };

    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }

    function drawFrame(index) {
        const img = activeImages[index];
        if (!img) return;
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
    }

    // Create (or recreate) the scroll-driven tween
    let scrollTween = null;
    function createScrollTween() {
        // Kill previous tween + its ScrollTrigger if it exists
        if (scrollTween) {
            scrollTween.scrollTrigger?.kill();
            scrollTween.kill();
        }
        imageSeq.frame = 0;

        scrollTween = gsap.to(imageSeq, {
            frame: frameCount - 1,
            snap: "frame",
            ease: "none",
            scrollTrigger: {
                trigger: ".scroll-anim",
                start: "top top",
                end: "bottom bottom",
                scrub: true,
            },
            onUpdate: () => drawFrame(imageSeq.frame),
        });
    }

    // Initial sizing + first frame
    resizeCanvas();
    landscapeImages[0].onload = () => drawFrame(0);
    portraitImages[0].onload = () => drawFrame(0);
    createScrollTween();

    // React to orientation changes — swap image set + re-render
    orientationMql.addEventListener("change", (e) => {
        activeImages = e.matches ? landscapeImages : portraitImages;
        frameCount = e.matches ? LANDSCAPE_FRAME_COUNT : PORTRAIT_FRAME_COUNT;
        resizeCanvas();
        createScrollTween();
        drawFrame(imageSeq.frame);
        ScrollTrigger.refresh();
    });

    // Also handle general resize (e.g. desktop window dragging)
    window.addEventListener("resize", () => {
        resizeCanvas();
        drawFrame(imageSeq.frame);
    });

    // GSAP floating animation for product image
    const floatingProduct = document.getElementById('floating-product');
    if (floatingProduct) {
        gsap.to(floatingProduct, {
            y: -20,
            rotation: 5,
            duration: 3,
            ease: "sine.inOut",
            repeat: -1,
            yoyo: true
        });
    }

    // Geometric shape overlay hover effect
    const geomWrappers = document.querySelectorAll('.hover-geom-wrapper');
    geomWrappers.forEach(wrapper => {
        // Create overlay container dynamically
        const overlay = document.createElement('div');
        overlay.classList.add('geom-overlay');

        const circle1 = document.createElement('div');
        circle1.classList.add('geom-shape', 'circle-1');

        const circle2 = document.createElement('div');
        circle2.classList.add('geom-shape', 'circle-2');

        const rect1 = document.createElement('div');
        rect1.classList.add('geom-shape', 'rect-1');

        overlay.appendChild(circle1);
        overlay.appendChild(circle2);
        overlay.appendChild(rect1);
        wrapper.appendChild(overlay);

        const img = wrapper.querySelector('img');

        // Initial state
        gsap.set(circle1, { xPercent: -50, yPercent: -50, scale: 0, opacity: 0 });
        gsap.set(circle2, { xPercent: -50, yPercent: -50, scale: 0, opacity: 0 });
        gsap.set(rect1, { xPercent: -50, yPercent: -50, scale: 0.5, opacity: 0, rotation: 45 });
        if (img) gsap.set(img, { scale: 1 });

        const hoverTl = gsap.timeline({ paused: true });

        if (img) {
            hoverTl.to(img, { scale: 1.1, duration: 0.6, ease: "power2.out" }, 0);
        }
        hoverTl.to(circle1, { scale: 1, opacity: 1, duration: 0.5, ease: "power2.out" }, 0)
            .to(circle2, { scale: 1, opacity: 1, duration: 0.5, ease: "power2.out" }, 0.1)
            .to(rect1, { scale: 1, opacity: 1, rotation: 0, duration: 0.5, ease: "back.out(1.5)" }, 0.2);

        wrapper.addEventListener('mouseenter', () => hoverTl.play());
        wrapper.addEventListener('mouseleave', () => hoverTl.reverse());
    });

});