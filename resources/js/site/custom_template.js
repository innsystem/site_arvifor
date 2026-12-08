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
const sectionLinks = [...document.querySelectorAll(".site-header a.nav-link[data-section]")].filter((link) => {
    const id = link.dataset.section ?? "";

    return id !== "" && document.getElementById(id);
});

if (sectionLinks.length > 0) {
    const markVisibleSection = () => {
        const line = window.innerHeight * 0.35;
        const current = sectionLinks.find((link) => {
            const section = document.getElementById(link.dataset.section ?? "");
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

const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

const maskPhone = (value) => {
    const digits = value.replace(/\D/g, "").slice(0, 11);

    if (digits.length === 0) {
        return "";
    }

    if (digits.length <= 2) {
        return `(${digits}`;
    }

    if (digits.length <= 6) {
        return `(${digits.slice(0, 2)}) ${digits.slice(2)}`;
    }

    if (digits.length <= 10) {
        return `(${digits.slice(0, 2)}) ${digits.slice(2, 6)}-${digits.slice(6)}`;
    }

    return `(${digits.slice(0, 2)}) ${digits.slice(2, 7)}-${digits.slice(7)}`;
};

document.querySelectorAll("[data-orcamento]").forEach((quoteForm) => {
    const alert = quoteForm.querySelector("[data-orcamento-erro]");
    const success = quoteForm.querySelector("[data-orcamento-ok]");
    const fields = [...quoteForm.querySelectorAll("input, select, textarea")];
    const phone = quoteForm.querySelector("[name='telefone']");
    const email = quoteForm.querySelector("[name='email']");
    const emailButton = quoteForm.querySelector("[type='submit']");
    const value = (name) => quoteForm.querySelector(`[name="${name}"]`).value.trim();

    const showError = (message, field) => {
        success.hidden = true;
        alert.hidden = false;
        alert.textContent = message;
        field.focus();
    };

    const validate = () => {
        phone.value = maskPhone(phone.value);
        fields.forEach((field) => field.removeAttribute("aria-invalid"));

        const missing = fields.filter((field) => field.value.trim() === "");
        const phoneDigits = phone.value.replace(/\D/g, "");
        const phoneInvalid = phone.value.trim() !== "" && phoneDigits.length < 10;
        const emailInvalid = email.value.trim() !== "" && !emailPattern.test(email.value.trim());

        if (missing.length === 0 && !phoneInvalid && !emailInvalid) {
            alert.hidden = true;

            return true;
        }

        missing.forEach((field) => field.setAttribute("aria-invalid", "true"));

        if (phoneInvalid) {
            phone.setAttribute("aria-invalid", "true");
        }

        if (emailInvalid) {
            email.setAttribute("aria-invalid", "true");
        }

        showError(
            missing.length > 0
                ? "Preencha todas as informações antes de continuar."
                : (phoneInvalid ? "Informe um telefone válido com DDD." : "Informe um e-mail válido."),
            missing[0] || (phoneInvalid ? phone : email),
        );

        return false;
    };

    phone.addEventListener("input", () => {
        phone.value = maskPhone(phone.value);
    });

    quoteForm.addEventListener("submit", async (event) => {
        event.preventDefault();

        if (!validate()) {
            return;
        }

        emailButton.disabled = true;

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            const response = await fetch(quoteForm.action, {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": token,
                },
                body: JSON.stringify({
                    nome: value("nome"),
                    empresa: value("empresa"),
                    telefone: value("telefone"),
                    email: value("email"),
                    interesse: value("interesse"),
                    mensagem: value("mensagem"),
                }),
            });
            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
                const validationMessage = payload.errors
                    ? Object.values(payload.errors).flat()[0]
                    : null;

                showError(validationMessage || payload.message || "Não foi possível enviar o e-mail.", emailButton);

                return;
            }

            alert.hidden = true;
            success.hidden = false;
            success.textContent = payload.message;
            quoteForm.reset();
        } catch {
            showError("Não foi possível enviar o e-mail. Tente novamente ou use o WhatsApp.", emailButton);
        } finally {
            emailButton.disabled = false;
        }
    });

    quoteForm.querySelector("[data-orcamento-whatsapp]").addEventListener("click", () => {
        if (!validate()) {
            return;
        }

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

        const whatsapp = (quoteForm.dataset.whatsapp || "").replace(/\D/g, "");

        if (whatsapp !== "") {
            window.open(`https://wa.me/${whatsapp}?text=${encodeURIComponent(message)}`, "_blank", "noopener");
        }
    });
});
