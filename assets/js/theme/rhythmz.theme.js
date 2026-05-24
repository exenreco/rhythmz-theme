// Sticky header function
function headerSticky() {
  const themeHeader = document.querySelector("header.wp-block-template-part");

  if (!themeHeader) return; // Removed console.warn to avoid spamming on every scroll

  if (
    document.body.scrollTop > 50 ||
    document.documentElement.scrollTop > 50
  ) {
    themeHeader.classList.add("sticky");
  } else {
    themeHeader.classList.remove("sticky");
  }
}
// Update header progress bar function
function headerProgressBar() {
  const progressBar = document.getElementById("header-progress-container");

  if (!progressBar) return;

  const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
  const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;

  // Prevent division by zero if page is not scrollable
  const scrolled = height > 0 ? (winScroll / height) * 100 : 0;

  progressBar.style.setProperty("--header-progress-width", scrolled + "%");
}
// Update header min-height when menu is opened/closed
function updateHeader() {
  const
    header = document.querySelector('header.wp-block-template-part.sticky'),
    menu = document.querySelector('.wp-block-navigation__responsive-container'),
    updator = () => {
      (menu.classList.contains('is-menu-open'))
        ? header.style.minHeight = '100vh'
        : header.style.minHeight = '';
    };

  if (menu && menu instanceof HTMLElement) {
    menu.addEventListener('classchange', updator);
  }
}

// --- INITIALIZATION ---

// Run when the user scrolls
window.addEventListener("scroll", () => {
  headerSticky();
  headerProgressBar();
});
// Run when the page first loads/reloads
document.addEventListener("DOMContentLoaded", () => {
  headerSticky();
  headerProgressBar();
  updateHeader();
});
