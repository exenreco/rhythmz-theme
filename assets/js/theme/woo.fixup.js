(function () {
  const theme_url = THEME_PARAMS.siteUrl ?? "/";

  /**
   * The function that actually modifies the button
   */
  function fixMiniCartButton() {
    // Target both the 'Empty Cart' and 'Return to Shop' buttons
    const selectors = [".wc-block-mini-cart__shopping-button", ".wc-backward"];

    selectors.forEach((selector) => {
      const buttons = document.querySelectorAll(selector);

      buttons.forEach((button) => {
        // Avoid infinite loops
        if (button.dataset.fixed === "true") return;

        // Update URL
        button.setAttribute("href", `${theme_url}/upcoming-events/`);

        // Update Text (handle both plain text and nested spans)
        const textSpan = button.querySelector(
          ".wc-block-components-button__text",
        );
        if (textSpan) {
          textSpan.textContent = "Go to upcoming events";
        } else {
          button.textContent = "Go to upcoming events";
        }

        // Mark as fixed
        button.dataset.fixed = "true";
      });
    });
  }

  /**
   * Use a MutationObserver because the Mini Cart is a React app
   * that injects the button only when opened.
   */
  const observer = new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
      if (mutation.addedNodes.length) {
        fixMiniCartButton();
      }
    });
  });

  // Start observing the whole body for changes
  observer.observe(document.body, {
    childList: true,
    subtree: true,
  });

  // Run once on load for safety
  window.addEventListener("load", fixMiniCartButton);
})();
