const AnimateAPI = ( config = { delay: 100, speed: 200, duration: 500 } ) => {

  const
  // animation cache
  _displayCache = {},

  // easing
  easeInCubic  = t => t * t * t,
  easeOutCubic = t => 1 - Math.pow(1 - t, 3),

  // normalize numeric config helper
  _parseNumber = (n, fallback) => {
    const p = parseInt(n, 10);
    return Number.isFinite(p) ? p : fallback;
  },

  // initial values from config
  _initialDelay = _parseNumber(config && config.delay, 100),
  _initialSpeed = _parseNumber(config && config.speed, 200),
  _initialDuration = _parseNumber(config && config.duration, 500),

  // API
  API = {

    // ms (or px/ms when used as speed)
    DELAY: _initialDelay,

    // px per ms (if >0 used to compute duration dynamically). Default here retains "200" from your original.
    SPEED: _initialSpeed,

    // ms fallback duration
    DURATION: _initialDuration,

    getDelay: () => API.DELAY,
    getSpeed: () => API.SPEED,
    getDuration: () => API.DURATION,

    getDefaultDisplay: (tagName = 'div') => {
      const key = tagName.toUpperCase();
      if (_displayCache[key]) return _displayCache[key];
      const test = document.createElement(tagName || 'div');
      document.body.appendChild(test);
      const d = window.getComputedStyle(test).display || 'block';
      document.body.removeChild(test);
      _displayCache[key] = d;
      return d;
    },

    getHeight: (el) => {
      return el.getBoundingClientRect().height;
    },

    setDelay: (number = 500) => {
      API.DELAY = _parseNumber(number, 500);
      return;
    },

    setSpeed: (number = 500) => {
      // semantic: SPEED is pixels per millisecond; if user expects ms/per-px they can provide 0 and set DURATION instead
      API.SPEED = _parseNumber(number, 500);
      return;
    },

    setDuration: ( number = 500) => {
      API.DURATION = _parseNumber(number, 500);
      return;
    },

    slideInUp: (el, callback = null) => {
      // preserve inline style snapshot we will later restore
      const prevInline = {
        visibility: el.style.visibility,
        transform: el.style.transform,
        willChange: el.style.willChange,
        display: el.style.display
      };

      const computed = window.getComputedStyle(el);
      const wasDisplayNone = computed.display === 'none';

      // If display:none, temporarily set a display so we can measure height
      let displayWasTemporarilySet = false;
      const desiredDisplay = el.dataset.origDisplay || prevInline.display || API.getDefaultDisplay(el.tagName);
      if (wasDisplayNone) {
        el.style.display = desiredDisplay;
        displayWasTemporarilySet = true;
        el.style.visibility = 'hidden';
      }

      // ensure a clean transform for measurement
      el.style.transform = 'none';
      el.style.willChange = 'transform';

      // measure height
      const height = API.getHeight(el);

      // prepare visible state for animation start
      el.style.visibility = prevInline.visibility === 'hidden' ? '' : (prevInline.visibility || '');

      // start off-screen
      el.style.transform = `translateY(${height}px)`;

      // force reflow so starting transform is applied
      void el.getBoundingClientRect();

      // animate from current translateY → 0
      // Pass duration = 0 so startSlideAnimation will compute from SPEED or DURATION
      API.startSlideAnimation(el, 0, 0, easeOutCubic, () => {
        // cleanup: restore will-change/transform to previous inline values (not removing layout display)
        el.style.transform = prevInline.transform || '';
        el.style.willChange = prevInline.willChange || '';

        // Ensure element is visible (use visibility, not display).
        if (prevInline.visibility && prevInline.visibility !== 'hidden') {
          el.style.visibility = prevInline.visibility;
        } else {
          el.style.visibility = '';
        }

        // display handling
        if (displayWasTemporarilySet) {
          if (prevInline.display && prevInline.display !== 'none') {
            el.style.display = prevInline.display;
          } else {
            el.style.display = desiredDisplay;
          }
        } else {
          el.style.display = prevInline.display || '';
        }

        if (typeof callback === 'function') callback(el);
      });
    },

    slideOutDown: (el, callback = null) => {
      // preserve inline style snapshot we will later restore
      const prevInline = {
        visibility: el.style.visibility,
        transform: el.style.transform,
        willChange: el.style.willChange,
        display: el.style.display
      };

      const computed = window.getComputedStyle(el);
      // if already not visible, do nothing
      if (computed.display === 'none' || computed.visibility === 'hidden') {
        if (typeof callback === 'function') callback(el);
        return;
      }

      // measure height while visible
      el.style.transform = 'none';
      el.style.willChange = 'transform';
      const height = API.getHeight(el);
      void el.getBoundingClientRect();

      // animate from current translateY -> height
      API.startSlideAnimation(el, height, 0, easeInCubic, () => {
        // end: visually hide using visibility (do NOT change display)
        el.style.visibility = 'hidden';
        el.style.transform = prevInline.transform || '';
        el.style.willChange = prevInline.willChange || '';

        if (typeof callback === 'function') callback(el);
      });
    },

    // Helpers (unchanged)
    parseTranslateY(transform) {
      if (!transform || transform === 'none') return 0;
      const m3 = transform.match(/matrix3d\(([^)]+)\)/);
      if (m3) {
        const nums = m3[1].split(',').map(n => parseFloat(n.trim()));
        return (nums[13] || 0);
      }
      const m2 = transform.match(/matrix\(([^)]+)\)/);
      if (m2) {
        const nums = m2[1].split(',').map(n => parseFloat(n.trim()));
        return (nums[5] || 0);
      }
      return 0;
    },

    getCurrentTranslateY(el) {
      const st = window.getComputedStyle(el).transform;
      const t = API.parseTranslateY(st);
      return Number.isFinite(t) ? t : 0;
    },

    /**
     * startSlideAnimation
     * - toY: final translateY in px
     * - duration: ms. If <= 0, computed from API.SPEED (pixels/ms) OR fallback to API.DURATION
     * - easing: easing function
     * - onEnd: callback
     *
     * Uses API.DELAY (ms) before starting animation. Cancels any previous pending timeout/raf.
     */
    startSlideAnimation(el, toY, duration, easing, onEnd) {
      // cancel any previous delay or raf
      if (!el.__slideAnimData) el.__slideAnimData = {};
      if (el.__slideAnimData.raf) {
        cancelAnimationFrame(el.__slideAnimData.raf);
      }
      if (el.__slideAnimData.timeout) {
        clearTimeout(el.__slideAnimData.timeout);
      }

      const fromY = API.getCurrentTranslateY(el);

      // compute effective duration
      let effectiveDuration = (typeof duration === 'number' && duration > 0) ? duration : 0;
      if (effectiveDuration <= 0) {
        // prefer SPEED if > 0 (SPEED is treated as pixels per ms)
        if (typeof API.SPEED === 'number' && API.SPEED > 0) {
          const distance = Math.abs(toY - fromY);
          // ms = px / (px/ms) -> px * ms/px
          const computed = Math.max(50, Math.round(distance / API.SPEED));
          effectiveDuration = computed;
        } else {
          effectiveDuration = (typeof API.DURATION === 'number' && API.DURATION > 0) ? API.DURATION : 300;
        }
      }

      const start = () => {
        const startTime = performance.now();

        // store metadata
        el.__slideAnimData = { raf: null, fromY, toY, startTime, duration: effectiveDuration };

        function frame(now) {
          const elapsed = now - startTime;
          const rawT = Math.min(elapsed / effectiveDuration, 1);
          const t = (typeof easing === 'function') ? easing(rawT) : rawT;
          const curY = fromY + (toY - fromY) * t;
          el.style.transform = `translateY(${curY}px)`;

          if (rawT >= 1) {
            // done
            if (onEnd) onEnd();
            // cleanup handle
            delete el.__slideAnimData;
          } else {
            el.__slideAnimData.raf = requestAnimationFrame(frame);
          }
        }

        el.__slideAnimData.raf = requestAnimationFrame(frame);
      };

      // if there's a configured delay, use it
      const delayMs = (typeof API.DELAY === 'number' && API.DELAY > 0) ? API.DELAY : 0;

      if (delayMs > 0) {
        el.__slideAnimData.timeout = setTimeout(() => {
          el.__slideAnimData.timeout = null;
          start();
        }, delayMs);
      } else {
        start();
      }
    }

  };

  if( ! config ) console.warn(`
    The animation API is not configured, therefore
    default configurations will be applied!
  `);

  if(typeof config !== 'object' ) console.warn(`
    The animation API expected config to be of type object but a type of
    ${typeof config} was given
  `);

  // allow passing config keys case-insensitively (delay, speed, duration)
  Object.entries(config || {}).forEach(([key, value]) => {
    let __key;
    if(key && typeof key === 'string') __key = key.toLowerCase();
    if( __key ) {
      if( __key === 'delay') API.setDelay(value);
      if( __key === 'speed') API.setSpeed(value);
      if( __key === 'duration') API.setDuration(value);
    }
  });

  return API;
}

// on ready bind animations to window;
document.addEventListener('DOMContentLoaded',
  () => window.ThemeAnimations = AnimateAPI || undefined
);