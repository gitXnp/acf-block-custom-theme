document.addEventListener("DOMContentLoaded", () => {
  if (!window.gsap || !window.ScrollTrigger) return;

  gsap.registerPlugin(ScrollTrigger);

  if (window.SplitText) {
    gsap.registerPlugin(SplitText);
  }

  const mm = gsap.matchMedia();
  const selector = ".np-fade-up, .np-fade-in";

  // Get configurable numeric values.
  function getValue(el, key, fallback) {
    const value = parseFloat(el.dataset[key]);
    return Number.isFinite(value) ? value : fallback;
  }

  // Animation-specific properties.
  function getAnimationProps(el) {
    const fadeUp = el.classList.contains("np-fade-up");

    return {
      y: fadeUp ? getValue(el, "distance", 50) : 0,
      scale: fadeUp ? 1 : getValue(el, "scale", 0.9),
      opacity: 0,
    };
  }

  mm.add("(prefers-reduced-motion: no-preference)", () => {
    // =====================================
    // Individual animations
    // =====================================

    gsap.utils.toArray(selector).forEach((el) => {
      // Skip elements inside stagger groups.
      if (el.closest(".np-stagger")) return;

      gsap.from(el, {
        ...getAnimationProps(el),

        duration: getValue(el, "duration", 1),
        delay: getValue(el, "delay", 0),
        ease: el.dataset.ease || "power3.out",
        transformOrigin: "center center",

        scrollTrigger: {
          trigger: el,
          start: el.dataset.start || "top 85%",
          once: true,
        },
      });
    });

    // =====================================
    // Grouped stagger animations
    // =====================================

    gsap.utils.toArray(".np-stagger").forEach((group) => {
      const items = [...group.querySelectorAll(selector)].filter(
        (el) => el.closest(".np-stagger") === group,
      );

      if (!items.length) return;

      gsap.from(items, {
        // Different properties for each element.
        y: (index, el) => getAnimationProps(el).y,

        scale: (index, el) => getAnimationProps(el).scale,

        opacity: 0,

        duration: (index, el) =>
          getValue(el, "duration", getValue(group, "duration", 1)),

        delay: getValue(group, "delay", 0),

        stagger: getValue(group, "stagger", 0.15),

        ease: group.dataset.ease || "power3.out",

        transformOrigin: "center center",

        scrollTrigger: {
          trigger: group,
          start: group.dataset.start || "top 85%",
          once: true,
        },
      });
    });
  });
});
