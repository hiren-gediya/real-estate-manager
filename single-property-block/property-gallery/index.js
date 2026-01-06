class PropertyGallery {
  constructor(element) {
    this.element = element;
    this.init();
  }

  init() {
    const visible = this.element.querySelectorAll(".popup-item.visible");
    const hidden = this.element.querySelectorAll(".popup-item.hidden");

    // Merge all images (visible first)
    const allItems = [...visible, ...hidden].map((el) => ({
      href: el.getAttribute("href"),
      type: "image",
    }));

    // Initialize lightbox (once per gallery container)
    const lightbox = GLightbox({
      elements: allItems,
      touchNavigation: true,
      loop: true,
    });

    // Click visible → open from clicked
    visible.forEach((el) => {
      el.addEventListener("click", (e) => {
        e.preventDefault();
        const clickedHref = el.getAttribute("href");
        const index = allItems.findIndex((i) => i.href === clickedHref);
        lightbox.openAt(index);
      });
    });

    // Click "+X" (open from first hidden)
    const openHiddenBtn = this.element.querySelector("#open-popup");
    if (openHiddenBtn && hidden.length) {
      openHiddenBtn.addEventListener("click", (e) => {
        e.preventDefault();
        const firstHiddenHref = hidden[0].getAttribute("href");
        const index = allItems.findIndex((i) => i.href === firstHiddenHref);
        lightbox.openAt(index);
      });
    }
  }
}

// Initialize all galleries
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("[data-property-gallery]").forEach((element) => {
    new PropertyGallery(element);
  });
});
