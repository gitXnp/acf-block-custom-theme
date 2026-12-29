/* Rewind Studio - title animations */
(function () {
  "use strict";

  if (!window.gsap || !window.ScrollTrigger || !window.SplitText) return;

  gsap.registerPlugin(ScrollTrigger, SplitText);

  const footerTitle = document.querySelector(".rewind-footer-display");

  // Size the footer title to fill its width
  function fitFooterTitle() {
    if (!footerTitle) return;

    footerTitle.style.fontSize = "100px";

    const s = getComputedStyle(footerTitle);
    const available =
      footerTitle.clientWidth -
      parseFloat(s.paddingLeft) -
      parseFloat(s.paddingRight);

    const range = document.createRange();
    range.selectNodeContents(footerTitle);
    const textWidth = range.getBoundingClientRect().width;

    if (textWidth) {
      footerTitle.style.fontSize = (available / textWidth) * 100 + "px";
    }
  }

  function animateTitles() {
    gsap.matchMedia().add("(prefers-reduced-motion: no-preference)", () => {
      const observers = [];

      const splits = gsap.utils
        .toArray(".rewind-footer-display, .rs-title-animate")
        .map((title) => {
          const split = SplitText.create(title, {
            type: "words, chars",
            mask: "words",
            wordsClass: "rs-word",
          });

          const vars = {
            yPercent: 120,
            duration: 0.9,
            ease: "power4.out",
            stagger: 0.05,
          };

          if (title === footerTitle) {
            // Footer: plays on scroll down, reverses on scroll up
            gsap.from(split.chars, {
              ...vars,
              scrollTrigger: {
                trigger: title,
                start: "clamp(top 95%)",
                toggleActions: "play none none reverse",
              },
            });
          } else {
            // Site titles: each one plays once when it becomes visible
            const tween = gsap.from(split.chars, { ...vars, paused: true });

            const observer = new IntersectionObserver((entries) => {
              if (entries.some((entry) => entry.isIntersecting)) {
                tween.play();
                observer.disconnect();
              }
            });

            observer.observe(title);
            observers.push(observer);
          }

          return split;
        });

      return () => {
        observers.forEach((observer) => observer.disconnect());
        splits.forEach((split) => split.revert());
      };
    });

    ScrollTrigger.refresh();
  }

  document.fonts.ready.then(() => {
    fitFooterTitle();
    animateTitles();
  });

  window.addEventListener("resize", fitFooterTitle);
  window.addEventListener("load", () => ScrollTrigger.refresh());
})();

/* Rewind Studio - paragraph particle assemble */
(function () {
  "use strict";

  if (!window.gsap || !window.SplitText) return;

  gsap.registerPlugin(SplitText);

  document.fonts.ready.then(() => {
    gsap.matchMedia().add("(prefers-reduced-motion: no-preference)", () => {
      const observers = [];

      gsap.utils.toArray(".rs-text-animate").forEach((text) => {
        const split = SplitText.create(text, { type: "words, chars" });

        const tween = gsap.from(split.chars, {
          x: "random(-60, 60)",
          y: "random(-40, 40)",
          scale: 0,
          rotation: "random(-90, 90)",
          opacity: 0,
          filter: "blur(10px)", // starts blurred, sharpens as it lands
          duration: 0.8, // was 1.2
          ease: "power3.out",
          stagger: { amount: 0.4, from: "random" }, // was 0.8
          paused: true,
          onComplete: () => split.revert(),
        });

        const observer = new IntersectionObserver((entries) => {
          if (entries.some((entry) => entry.isIntersecting)) {
            tween.play();
            observer.disconnect();
          }
        });

        observer.observe(text);
        observers.push(observer);
      });

      return () => observers.forEach((observer) => observer.disconnect());
    });
  });
})();
