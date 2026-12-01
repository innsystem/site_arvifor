import * as bootstrap from "bootstrap";

const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
const compactMotion = window.matchMedia("(max-width: 991.98px)");
const revealMotions = {
    up: "fadeInUp",
    down: "fadeInDown",
    left: "fadeInLeft",
    right: "fadeInRight",
    zoom: "zoomIn",
    fade: "fadeIn",
};
const revealed = new WeakSet();

const motionFor = (element) => {
    const requested = revealMotions[element.dataset.reveal] ? element.dataset.reveal : "up";

    if (compactMotion.matches && ["left", "right", "zoom"].includes(requested)) {
        return "up";
    }

    return requested;
};

const showReveal = (element) => {
    if (revealed.has(element)) {
        return;
    }

    revealed.add(element);

    const motion = revealMotions[motionFor(element)];
    const siblings = [...element.parentElement.querySelectorAll(":scope > .reveal")];
    const index = Math.max(0, siblings.indexOf(element));
    const step = compactMotion.matches ? 55 : 100;
    const extra = Number(element.dataset.revealDelay || 0);
    const limit = compactMotion.matches ? 220 : 400;

    element.style.animationDelay = `${extra + Math.min(index * step, limit)}ms`;
    element.classList.add("animated", motion);

    const finish = (event) => {
        if (event.target !== element || event.animationName === "whatsapp-pulse") {
            return;
        }

        element.classList.add("is-shown");
        element.classList.remove("animated", motion);
        element.style.animationDelay = "";
        element.removeEventListener("animationend", finish);
    };

    element.addEventListener("animationend", finish);
};

const reveals = [...document.querySelectorAll(".reveal")];

if (reducedMotion.matches || !("IntersectionObserver" in window)) {
    reveals.forEach((element) => element.classList.add("is-shown"));
} else if (reveals.length > 0) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            const tall = entry.boundingClientRect.height > window.innerHeight * 0.7;
            const ready = entry.isIntersecting && (entry.intersectionRatio >= 0.16 || (tall && entry.intersectionRatio > 0));

            if (! ready) {
                return;
            }

            showReveal(entry.target);
            observer.unobserve(entry.target);
        });
    }, {
        threshold: [0, 0.16, 0.35],
        rootMargin: "0px 0px -6% 0px",
    });

    const fab = document.querySelector(".whatsapp-fab.reveal");
    const fabObserver = fab
        ? new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (! entry.isIntersecting) {
                    return;
                }

                showReveal(entry.target);
                fabObserver.unobserve(entry.target);
            });
        }, { threshold: 0 })
        : null;

    reveals.forEach((element) => {
        if (element === fab) {
            fabObserver.observe(element);

            return;
        }

        observer.observe(element);
    });
}

const navigation = document.getElementById("navegacao-site");

if (navigation) {
    navigation.addEventListener("click", (event) => {
        const link = event.target.closest("a");

        if (! link || ! navigation.classList.contains("show")) {
            return;
        }

        const panel = bootstrap.Offcanvas.getOrCreateInstance(navigation);
        const target = link.hash ? document.getElementById(link.hash.slice(1)) : null;

        if (target) {
            event.preventDefault();
            navigation.addEventListener("hidden.bs.offcanvas", () => {
                target.scrollIntoView();
                history.pushState(null, "", link.hash);
            }, { once: true });
        }

        panel.hide();
    });
}

const homeLink = document.querySelector(".site-header a.nav-link[aria-current='page']");
const sectionLinks = [...document.querySelectorAll(".site-header a.nav-link[href*='#']")].filter((link) => {
    const id = link.hash.replace("#", "");

    return id !== "" && document.getElementById(id);
});

if (sectionLinks.length > 0) {
    const markVisibleSection = () => {
        const line = window.innerHeight * 0.35;
        const current = sectionLinks.find((link) => {
            const section = document.getElementById(link.hash.replace("#", ""));
            const bounds = section.getBoundingClientRect();

            return bounds.top <= line && bounds.bottom > line;
        });

        sectionLinks.forEach((link) => {
            const active = link === current;

            link.classList.toggle("active", active);

            if (active) {
                link.setAttribute("aria-current", "true");
            } else {
                link.removeAttribute("aria-current");
            }
        });

        if (! homeLink) {
            return;
        }

        const atTop = current === undefined && window.scrollY < 160;

        homeLink.classList.toggle("active", atTop);

        if (atTop) {
            homeLink.setAttribute("aria-current", "page");
        } else {
            homeLink.removeAttribute("aria-current");
        }
    };

    let frame = 0;

    markVisibleSection();
    window.addEventListener("scroll", () => {
        if (frame) {
            return;
        }

        frame = window.requestAnimationFrame(() => {
            markVisibleSection();
            frame = 0;
        });
    }, { passive: true });
}

const lightbox = document.getElementById("processo-lightbox");

if (lightbox) {
    const lightboxImage = lightbox.querySelector("img");
    const lightboxCaption = lightbox.querySelector("p");

    document.querySelectorAll("[data-lightbox]").forEach((button) => {
        button.addEventListener("click", () => {
            lightboxImage.src = button.dataset.lightbox;
            lightboxImage.alt = button.dataset.lightboxAlt;
            lightboxCaption.textContent = button.dataset.lightboxCaption;
            lightbox.showModal();
        });
    });

    lightbox.querySelector("[data-lightbox-close]").addEventListener("click", () => {
        lightbox.close();
    });
}

const quoteForm = document.querySelector("[data-orcamento]");

if (quoteForm) {
    quoteForm.addEventListener("submit", (event) => {
        event.preventDefault();

        const alert = quoteForm.querySelector("[data-orcamento-erro]");
        const fields = [...quoteForm.querySelectorAll("input, select, textarea")];
        const email = quoteForm.querySelector("[name='email']");

        fields.forEach((field) => field.removeAttribute("aria-invalid"));

        const missing = fields.filter((field) => field.value.trim() === "");
        const emailInvalid = email.value.trim() !== "" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim());

        if (missing.length > 0 || emailInvalid) {
            missing.forEach((field) => field.setAttribute("aria-invalid", "true"));

            if (emailInvalid) {
                email.setAttribute("aria-invalid", "true");
            }

            alert.hidden = false;
            alert.textContent = emailInvalid && missing.length === 0
                ? "Informe um e-mail válido para abrir o WhatsApp."
                : "Preencha nome, empresa, telefone, e-mail, interesse e mensagem antes de abrir o WhatsApp.";
            (missing[0] || email).focus();

            return;
        }

        alert.hidden = true;

        const value = (name) => quoteForm.querySelector(`[name="${name}"]`).value.trim();
        const message = [
            "Olá! Vim pelo site da ARVIFOR e gostaria de solicitar um orçamento.",
            "",
            `Nome: ${value("nome")}`,
            `Empresa: ${value("empresa")}`,
            `Telefone: ${value("telefone")}`,
            `E-mail: ${value("email")}`,
            `Interesse: ${value("interesse")}`,
            `Mensagem: ${value("mensagem")}`,
        ].join("\n");

        window.open(`https://wa.me/5511910473456?text=${encodeURIComponent(message)}`, "_blank", "noopener");
    });
}
