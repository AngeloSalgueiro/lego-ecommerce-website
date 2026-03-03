const disabledSlugInput = document.getElementById("disabled-slug");
const slugInput = document.getElementById("slug");
const nameInput = document.getElementById("name");

function getSlugFromName(name) {
    let slug = name.trim().toLowerCase();
    slug = slug.normalize("NFD").replace(/\p{Diacritic}/gu, "");
    slug = slug.replace(/[^\w\s-]/g, "");
    return slug.replace(/\s+/g, "-");
}

function setSlugValue() {
    const slug = getSlugFromName(nameInput.value);
    disabledSlugInput.value = slug;
    slugInput.value = slug;
}

document.addEventListener("DOMContentLoaded", () => {
    setSlugValue();
    nameInput.addEventListener("input", () => {
        setSlugValue();
    });
});
