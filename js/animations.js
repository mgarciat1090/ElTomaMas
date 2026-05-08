gsap.utils.toArray(".hover-img").forEach(img => {

  const tl = gsap.timeline({ paused: true });

  tl.to(img, {
    scale: 1.15,
    duration: 0.4,
    ease: "power2.out"
  });

  img.addEventListener("mouseenter", () => tl.play());
  img.addEventListener("mouseleave", () => tl.reverse());

});