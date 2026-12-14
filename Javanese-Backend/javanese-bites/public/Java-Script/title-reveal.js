(() => {
    const headingSelector = "h1, h2";

    if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        return;
    }

    const loadScript = (src) => new Promise((resolve, reject) => {
        const script = document.createElement("script");
        script.src = src;
        script.async = true;
        script.onload = resolve;
        script.onerror = () => reject(new Error(`Gagal memuat ${src}`));
        document.head.appendChild(script);
    });

    const revealHeadings = () => {
        gsap.registerPlugin(ScrollTrigger);

        const revealHeading = (heading) => {
            if (heading.dataset.titleRevealReady === "true" || !heading.textContent.trim()) {
                return false;
            }

            const walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
            const textNodes = [];

            while (walker.nextNode()) {
                if (walker.currentNode.nodeValue.trim()) {
                    textNodes.push(walker.currentNode);
                }
            }

            const words = [];
            heading.dataset.titleRevealReady = "true";

            textNodes.forEach((textNode) => {
                const fragment = document.createDocumentFragment();
                const parts = textNode.nodeValue.match(/\s+|\S+/g) || [];

                parts.forEach((part) => {
                    if (/^\s+$/.test(part)) {
                        fragment.appendChild(document.createTextNode(part));
                        return;
                    }

                    const word = document.createElement("span");
                    word.className = "title-reveal-word";
                    word.style.display = "inline-block";
                    word.textContent = part;
                    fragment.appendChild(word);
                    words.push(word);
                });

                textNode.replaceWith(fragment);
            });

            if (!words.length) {
                return false;
            }

            gsap.fromTo(
                words,
                { opacity: 0, yPercent: 65 },
                {
                    opacity: 1,
                    yPercent: 0,
                    duration: 0.65,
                    ease: "power3.out",
                    stagger: 0.065,
                    scrollTrigger: {
                        trigger: heading,
                        start: "top 88%",
                        once: true,
                    },
                }
            );

            return true;
        };

        const scan = (root) => {
            const candidates = new Set();

            if (root.nodeType === Node.ELEMENT_NODE) {
                if (root.matches(headingSelector)) {
                    candidates.add(root);
                }
                const enclosingHeading = root.closest(headingSelector);
                if (enclosingHeading) {
                    candidates.add(enclosingHeading);
                }
                root.querySelectorAll(headingSelector).forEach((heading) => candidates.add(heading));
            } else if (root.parentElement) {
                const enclosingHeading = root.parentElement.closest(headingSelector);
                if (enclosingHeading) {
                    candidates.add(enclosingHeading);
                }
            } else if (root.querySelectorAll) {
                root.querySelectorAll(headingSelector).forEach((heading) => candidates.add(heading));
            }

            let changed = false;
            candidates.forEach((heading) => {
                changed = revealHeading(heading) || changed;
            });

            if (changed) {
                ScrollTrigger.refresh();
            }
        };

        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.type === "characterData") {
                    scan(mutation.target);
                    return;
                }

                scan(mutation.target);
                mutation.addedNodes.forEach(scan);
            });
        });

        observer.observe(document.body, {
            childList: true,
            characterData: true,
            subtree: true,
        });

        scan(document);
    };

    const loadDependencies = async () => {
        try {
            if (!window.gsap) {
                await loadScript("https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js");
            }
            if (!window.ScrollTrigger) {
                await loadScript("https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js");
            }

            if (!window.gsap || !window.ScrollTrigger) {
                throw new Error("GSAP atau ScrollTrigger tidak tersedia setelah dimuat.");
            }

            revealHeadings();
        } catch (error) {
            console.error("Animasi judul per kata tidak dapat dijalankan.", error);
        }
    };

    loadDependencies();
})();
