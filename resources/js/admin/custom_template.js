import * as bootstrap from "bootstrap";
import Cropper from "cropperjs";
import "cropperjs/dist/cropper.css";
import Swal from "sweetalert2";
import "sweetalert2/dist/sweetalert2.min.css";

window.bootstrap = bootstrap;

const dialog = Swal.mixin({
    confirmButtonColor: "#f36c16",
    cancelButtonColor: "#454747",
    reverseButtons: true,
    heightAuto: false,
});

const flash = document.querySelector("[data-admin-flash]");

if (flash instanceof HTMLElement) {
    dialog.fire({
        icon: flash.dataset.adminFlash,
        title: flash.dataset.title,
        text: flash.dataset.message,
    });
}

document.querySelectorAll("[data-confirm-delete]").forEach((form) => {
    form.addEventListener("submit", (event) => {
        event.preventDefault();

        dialog.fire({
            icon: "warning",
            title: "Confirmar remoção",
            text: form.dataset.confirmDelete,
            showCancelButton: true,
            confirmButtonText: "Remover",
            cancelButtonText: "Cancelar",
        }).then((result) => {
            if (result.isConfirmed && form instanceof HTMLFormElement) {
                form.submit();
            }
        });
    });
});

const socialList = document.querySelector("[data-social-list]");
const socialTemplate = document.querySelector("#social-row-template");

const iconFor = (row) => {
    const select = row.querySelector("[data-social-type]");
    const icon = row.querySelector("[data-social-icon]");
    const selected = select?.selectedOptions?.[0];
    const className = selected?.dataset.icon || "fa-solid fa-share-nodes";

    if (icon) {
        icon.className = className;
    }
};

const bindSocialRow = (row) => {
    row.querySelector("[data-social-type]")?.addEventListener("change", () => {
        iconFor(row);
    });

    row.querySelector("[data-remove-social]")?.addEventListener("click", () => {
        dialog.fire({
            icon: "warning",
            title: "Remover esta rede?",
            text: "A linha sai da lista agora. A alteração no site só é gravada ao salvar.",
            showCancelButton: true,
            confirmButtonText: "Remover",
            cancelButtonText: "Cancelar",
        }).then((result) => {
            if (result.isConfirmed) {
                row.remove();
            }
        });
    });
};

document.querySelectorAll("[data-social-row]").forEach((row) => {
    bindSocialRow(row);
});

document.querySelector("[data-add-social]")?.addEventListener("click", () => {
    if (!socialList || !(socialTemplate instanceof HTMLTemplateElement)) {
        return;
    }

    const index = `novo-${Date.now()}`;
    const html = socialTemplate.innerHTML.replaceAll("__INDEX__", index);
    const holder = document.createElement("div");
    holder.innerHTML = html.trim();
    const row = holder.firstElementChild;

    if (!(row instanceof HTMLElement)) {
        return;
    }

    socialList.append(row);
    bindSocialRow(row);
    row.querySelector("[data-social-type]")?.focus();
});

const paragraphList = document.querySelector("[data-paragraph-list]");
const paragraphTemplate = document.querySelector("#about-paragraph-template");

const renumberParagraphs = () => {
    paragraphList?.querySelectorAll("[data-paragraph-row]").forEach((row, index) => {
        const label = row.querySelector(".form-label");
        const field = row.querySelector("textarea");

        if (label) {
            label.textContent = `Parágrafo ${index + 1}`;
        }

        if (field instanceof HTMLTextAreaElement) {
            field.id = `paragraphs_${index}`;
            label?.setAttribute("for", field.id);
        }
    });
};

const bindParagraphRow = (row) => {
    row.querySelector("[data-remove-paragraph]")?.addEventListener("click", () => {
        const rows = paragraphList?.querySelectorAll("[data-paragraph-row]") ?? [];

        if (rows.length <= 1) {
            dialog.fire({
                icon: "info",
                title: "Mantenha um parágrafo",
                text: "A página Sobre precisa de ao menos um parágrafo.",
            });

            return;
        }

        row.remove();
        renumberParagraphs();
    });
};

document.querySelectorAll("[data-paragraph-row]").forEach((row) => {
    bindParagraphRow(row);
});

document.querySelector("[data-add-paragraph]")?.addEventListener("click", () => {
    if (!paragraphList || !(paragraphTemplate instanceof HTMLTemplateElement)) {
        return;
    }

    if (paragraphList.querySelectorAll("[data-paragraph-row]").length >= 8) {
        dialog.fire({
            icon: "info",
            title: "Limite atingido",
            text: "É possível cadastrar no máximo oito parágrafos.",
        });

        return;
    }

    const holder = document.createElement("div");
    holder.innerHTML = paragraphTemplate.innerHTML.trim();
    const row = holder.firstElementChild;

    if (!(row instanceof HTMLElement)) {
        return;
    }

    paragraphList.append(row);
    bindParagraphRow(row);
    renumberParagraphs();
    row.querySelector("textarea")?.focus();
});

const cropModalElement = document.getElementById("admin-image-crop-modal");
const cropTarget = cropModalElement?.querySelector("[data-image-crop-target]");
const cropHint = cropModalElement?.querySelector("[data-image-crop-hint]");
const cropApplyButton = cropModalElement?.querySelector("[data-image-crop-apply]");
const cropModal = cropModalElement instanceof HTMLElement
    ? bootstrap.Modal.getOrCreateInstance(cropModalElement)
    : null;

/** @type {Cropper | null} */
let activeCropper = null;
/** @type {HTMLInputElement | null} */
let activeCropInput = null;
/** @type {HTMLElement | null} */
let activeCropField = null;
/** @type {File | null} */
let pendingSourceFile = null;
/** @type {string | null} */
let activeObjectUrl = null;
/** @type {string | null} */
let previewObjectUrl = null;
let cropApplied = false;
let cropBusy = false;

/** @type {WeakMap<HTMLInputElement, File>} */
const croppedFiles = new WeakMap();

const parseAspectRatio = (value) => {
    if (! value || value === "free") {
        return Number.NaN;
    }

    const [width, height] = value.split(":").map((part) => Number(part));

    if (! width || ! height) {
        return Number.NaN;
    }

    return width / height;
};

const ratioHint = (ratio) => {
    if (ratio === "16:9") {
        return "Proporção fixa 16:9. Ajuste o recorte e aplique para padronizar em 1920×1080.";
    }

    if (ratio === "1:1") {
        return "Proporção fixa 1:1. Ajuste o recorte e aplique para padronizar em 1200×1200.";
    }

    return "Recorte livre: mova e redimensione a área como preferir.";
};

const destroyActiveCropper = () => {
    activeCropper?.destroy();
    activeCropper = null;

    if (activeObjectUrl) {
        URL.revokeObjectURL(activeObjectUrl);
        activeObjectUrl = null;
    }

    if (cropTarget instanceof HTMLImageElement) {
        cropTarget.removeAttribute("src");
    }
};

const resetCropSession = () => {
    destroyActiveCropper();
    activeCropInput = null;
    activeCropField = null;
    pendingSourceFile = null;
    cropApplied = false;
    cropBusy = false;

    if (cropApplyButton instanceof HTMLButtonElement) {
        cropApplyButton.disabled = false;
        cropApplyButton.textContent = "Aplicar recorte";
    }
};

/**
 * @param {HTMLInputElement} input
 * @param {File} file
 */
const assignFileToInput = (input, file) => {
    const transfer = new DataTransfer();
    transfer.items.add(file);
    input.files = transfer.files;
    croppedFiles.set(input, file);
};

/**
 * @param {HTMLCanvasElement} canvas
 * @param {string} baseName
 * @returns {Promise<File>}
 */
const canvasToJpegFile = (canvas, baseName) => new Promise((resolve, reject) => {
    canvas.toBlob((blob) => {
        if (blob instanceof Blob) {
            resolve(new File([blob], `${baseName}.jpg`, {
                type: "image/jpeg",
                lastModified: Date.now(),
            }));

            return;
        }

        try {
            const dataUrl = canvas.toDataURL("image/jpeg", 0.92);
            const binary = atob(dataUrl.split(",")[1] ?? "");
            const bytes = new Uint8Array(binary.length);

            for (let index = 0; index < binary.length; index += 1) {
                bytes[index] = binary.charCodeAt(index);
            }

            resolve(new File([bytes], `${baseName}.jpg`, {
                type: "image/jpeg",
                lastModified: Date.now(),
            }));
        } catch (error) {
            reject(error);
        }
    }, "image/jpeg", 0.92);
});

const startCropper = () => {
    if (! (activeCropField instanceof HTMLElement) || ! (cropTarget instanceof HTMLImageElement) || ! (pendingSourceFile instanceof File)) {
        return;
    }

    destroyActiveCropper();
    activeObjectUrl = URL.createObjectURL(pendingSourceFile);
    cropTarget.src = activeObjectUrl;

    activeCropper = new Cropper(cropTarget, {
        aspectRatio: parseAspectRatio(activeCropField.dataset.cropRatio || "free"),
        viewMode: 1,
        autoCropArea: 1,
        responsive: true,
        background: false,
        movable: true,
        zoomable: true,
        rotatable: false,
        scalable: false,
        ready() {
            activeCropper?.resize();
        },
    });
};

const applyCroppedImage = async () => {
    if (cropBusy || ! (activeCropper instanceof Cropper) || ! (activeCropInput instanceof HTMLInputElement) || ! (activeCropField instanceof HTMLElement)) {
        return;
    }

    const input = activeCropInput;
    const field = activeCropField;
    const outputWidth = Number(field.dataset.cropWidth || 0);
    const outputHeight = Number(field.dataset.cropHeight || 0);
    /** @type {Cropper.GetCroppedCanvasOptions} */
    const canvasOptions = {
        imageSmoothingEnabled: true,
        imageSmoothingQuality: "high",
        fillColor: "#fff",
        maxWidth: 4096,
        maxHeight: 4096,
    };

    if (outputWidth > 0 && outputHeight > 0) {
        canvasOptions.width = outputWidth;
        canvasOptions.height = outputHeight;
    }

    const canvas = activeCropper.getCroppedCanvas(canvasOptions);

    if (! (canvas instanceof HTMLCanvasElement) || canvas.width < 1 || canvas.height < 1) {
        dialog.fire({
            icon: "error",
            title: "Não foi possível recortar",
            text: "Tente novamente com outra imagem.",
        });

        return;
    }

    cropBusy = true;

    if (cropApplyButton instanceof HTMLButtonElement) {
        cropApplyButton.disabled = true;
        cropApplyButton.textContent = "Aplicando...";
    }

    try {
        const sourceName = pendingSourceFile?.name || input.files?.[0]?.name || "imagem.jpg";
        const baseName = sourceName.replace(/\.[^.]+$/, "") || "imagem";
        const croppedFile = await canvasToJpegFile(canvas, baseName);

        assignFileToInput(input, croppedFile);

        const previewWrap = field.querySelector(".about-image-preview");
        const previewImage = field.querySelector("[data-about-image-preview]");

        if (previewWrap instanceof HTMLElement && previewImage instanceof HTMLImageElement) {
            if (previewObjectUrl) {
                URL.revokeObjectURL(previewObjectUrl);
            }

            previewObjectUrl = URL.createObjectURL(croppedFile);
            previewImage.src = previewObjectUrl;
            previewWrap.classList.remove("d-none");
        }

        const widthField = input.form?.querySelector("[data-crop-width-field]");
        const heightField = input.form?.querySelector("[data-crop-height-field]");

        if (widthField instanceof HTMLInputElement && outputWidth > 0) {
            widthField.value = String(outputWidth);
        }

        if (heightField instanceof HTMLInputElement && outputHeight > 0) {
            heightField.value = String(outputHeight);
        }

        cropApplied = true;
        cropModal?.hide();
    } catch (error) {
        cropBusy = false;

        if (cropApplyButton instanceof HTMLButtonElement) {
            cropApplyButton.disabled = false;
            cropApplyButton.textContent = "Aplicar recorte";
        }

        dialog.fire({
            icon: "error",
            title: "Falha ao gerar o recorte",
            text: "Não foi possível preparar a imagem. Tente outro arquivo.",
        });
    }
};

if (cropModalElement instanceof HTMLElement && cropTarget instanceof HTMLImageElement && cropApplyButton instanceof HTMLElement) {
    cropApplyButton.addEventListener("click", () => {
        applyCroppedImage();
    });

    cropModalElement.addEventListener("shown.bs.modal", () => {
        startCropper();
    });

    cropModalElement.addEventListener("hidden.bs.modal", () => {
        if (! cropApplied && activeCropInput instanceof HTMLInputElement) {
            activeCropInput.value = "";
            croppedFiles.delete(activeCropInput);
        }

        resetCropSession();
    });

    document.querySelectorAll("[data-image-crop-input]").forEach((input) => {
        if (! (input instanceof HTMLInputElement)) {
            return;
        }

        input.addEventListener("change", () => {
            if (! input.files?.[0]) {
                return;
            }

            const field = input.closest("[data-image-crop-field]");

            if (! (field instanceof HTMLElement)) {
                return;
            }

            activeCropInput = input;
            activeCropField = field;
            pendingSourceFile = input.files[0];
            cropApplied = false;
            croppedFiles.delete(input);

            if (cropHint instanceof HTMLElement) {
                cropHint.textContent = ratioHint(field.dataset.cropRatio || "free");
            }

            cropModal?.show();
        });

        input.form?.addEventListener("submit", () => {
            const cropped = croppedFiles.get(input);

            if (cropped instanceof File) {
                assignFileToInput(input, cropped);
            }
        });
    });
}
