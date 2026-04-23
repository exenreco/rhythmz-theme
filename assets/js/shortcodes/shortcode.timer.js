const countDownFn = (timerEl, time, unit) => {
  let
  counter = time,
  startingVal = time,
  interval = setInterval(() => {
    counter--; // update counter

    timerEl.textContent = counter; // update element text

    if( counter <= (startingVal / 2) ) {
      timerEl.style = (() => `color: #fa286e`)();

      // when counter hit zero -> reload page
      if( counter == 0 ){
        // prevent interactions
        document.body.addEventListener('click', e => {
          e.preventDefault();
          e.stopImmediatePropagation();
        });
        clearInterval(interval); // reset interval
        window.location.reload(true); // reload location
      }
    }
  }, 1000);

  console.warn('$heading - timer: This page is timed!');
},

timerFn = () => {

  // find all timer element
  const timerEls = document.querySelectorAll('.page-timer');

  // find the timer in each timer parent
  timerEls.forEach((el, index, collection) => {

    // find timer
    const timer = el.querySelector('.timer') || undefined;

    // the timer el
    if(timer) {
      let __time, __unit,
      time = timer.dataset.time, // the defined timer time
      unit = timer.dataset.unit; // the defined timer time unit

      if( time && ! isNaN( parseInt(time, 10) ) ) {
        __time = parseInt(time, 10);
      } else {
        throw new Error(`
          Timer Shortcode:
          an invalid time amount was given, time must be a number!
        `);
      }
      if( unit && unit.toLowerCase() === 'ms' || unit.toLowerCase() === 's' ) {
        __unit = unit.toLowerCase();
      } else {
        throw new Error(`
          Timer Shortcode:
          an invalid time unit was given time unit! Time unit must be in
          'ms' or 's'
        `);
      }
      if(__unit && __time) {
        countDownFn(timer, __time, __unit);
      }
    } else {
      throw new Error(`Timer Shortcode: unable to find timer element!`);
    }
  });
};

// when the page is fully loaded
document.addEventListener('DOMContentLoaded', function() {
  // listen timer function
  timerFn();
  window.countDownFn = countDownFn;
});