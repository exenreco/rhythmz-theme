<?php

namespace Rhythmz\Theme\Frontend\Preloader;

if( ! function_exists('add_action') ) return;

/**
 * Enqueue Frontend Preloader
 *
 * This function is used to enqueue frontend preloader for the theme
 *
 * @return void
 */
function frontend_preloader() {
    global $THEME;
    if( ! isset($THEME->uri) || empty($THEME->uri) ) return;
  ?>
    <style type="text/css" rel="stylesheet">
      @font-face {
        src: url('<?php echo "$THEME->uri/assets/webfonts/zapfino/zapfino.ttf"; ?>') format('truetype');
        font-family: 'Zapfino';
      }
      .screen-title {
        width: auto;
        margin: auto;
        padding: 5px;
        max-width: calc(100% - 10px);
        min-width: calc(20% - 10px);
        font-family: 'Zapfino', sans-serif !important;
      }
      @media screen and (max-width: 780px) {
        .screen-title {
          font-size: 2rem !important;
        }
      }
    </style>
    <div class="theme-preloader"></div>
    <!--<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>-->
    <script type="text/javascript">
      "use strict";

      function splashScreen() {
        const state = {
          progress: 0,
          isLoading: true,
          title: "Rhythmz",
        };

        let els = {};

        function createEl(tag, className = "") {
          const el = document.createElement(tag);
          if (className) el.className = className;
          return el;
        }

        function build() {
          // Added 'fixed inset-0' and high z-index to ensure it covers everything
          const wrapper = createEl(
            "div",
            "splash-screen fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-[#050505] text-white overflow-hidden font-sans transition-all duration-700 ease-in-out",
          );

          wrapper.setAttribute("data-loader", "true");

          /* Background Grid */
          const grid = createEl(
            "div",
            "absolute inset-0 opacity-30 pointer-events-none",
          );
          grid.innerHTML = `
            <div class="absolute inset-[-100%] bg-grid animate-grid"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(168,85,247,0.2)_0%,transparent_70%)]"></div>
          `;

          /* Content */
          const content = createEl(
            "div",
            "relative flex flex-col items-center gap-16",
          );
          const title = createEl(
            "h1",
            "screen-title text-8xl md:text-[4rem] font-black italic capitalized animate-neon",
          );
          title.textContent = state.title;

          /* Progress Section */
          const progressWrapper = createEl("div", "w-72 md:w-[28rem] space-y-6");
          const topRow = createEl("div", "flex justify-between items-end px-1");
          const label = createEl(
            "span",
            "text-[10px] uppercase tracking-[0.4em] font-bold text-purple-400",
          );
          label.textContent = "System Sync";
          const percent = createEl("span", "font-mono text-xl text-cyan-400");
          percent.textContent = "0%";
          topRow.append(label, percent);

          const barContainer = createEl(
            "div",
            "h-[3px] w-full bg-white/5 relative overflow-hidden rounded-full",
          );
          const bar = createEl(
            "div",
            "absolute inset-y-0 left-0 bg-gradient-to-r from-purple-600 via-cyan-400 to-purple-600 transition-all duration-300",
          );
          bar.style.width = "0%";

          barContainer.append(bar);
          progressWrapper.append(topRow, barContainer);
          content.append(title, progressWrapper);

          const bottom = createEl(
            "div",
            "absolute bottom-16 text-xs uppercase tracking-widest text-white/20",
          );
          bottom.textContent = "Party • Live • Dance";

          wrapper.append(grid, content, bottom);

          els = { wrapper, bar, percent };
          return wrapper;
        }

        function update() {
          if (els.percent) els.percent.textContent = `${Math.round(state.progress)}%`;
          if (els.bar) els.bar.style.width = `${state.progress}%`;
        }

        function animateProgress() {
          function step() {
            if (!state.isLoading) return;
            if (state.progress < 95) {
              state.progress += Math.random() * 0.5; // Slower, smoother progress
              update();
              requestAnimationFrame(step);
            }
          }
          requestAnimationFrame(step);
        }

        function finish() {
          state.isLoading = false;
          state.progress = 100;
          update();

          setTimeout(() => {
            els.wrapper.style.opacity = "0";
            els.wrapper.style.transform = "scale(1.1)";
            els.wrapper.style.filter = "blur(8px)";

            setTimeout(() => {
              els.wrapper.remove();
              window.loading = false;
            }, 700);
          }, 500); // Give user a moment to see 100%
        }

        function init(config = {}) {
          state.title = config.title || state.title;

          // FIX: Fallback to body if container doesn't exist
          const container =
          document.querySelector(".theme-preloader") || document.body;
          container.prepend(build());

          window.loading = true;
          animateProgress();

          // FIX: Check if page is already loaded
          if (document.readyState === "complete") {
            setTimeout(finish, 1000);
          } else {
            window.addEventListener("load", () => setTimeout(finish, 500));
          }
        }

        return { init, finish };
      }

      // Start as early as possible
      const loader = splashScreen();
      loader.init({ title: "Rhythmz" });

    </script>
  <?php
}

add_action('wp_body_open', __NAMESPACE__ . '\\frontend_preloader' );
