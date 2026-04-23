const
  popupFn = ($content={}, $config = {}) => {

    if(! $content )
      throw new Error(`popup module was initialized without contents!`);

    if( ! $content['title'] )
      throw new Error(`popup module was initialized without a title!`);

    if( ! $content['main'] )
      throw new Error(`popup module was initialized without a main content!`);

    if( ! $content['footer'] )
      throw new Error(`popup module was initialized without a footer content!`);

    // additional css
    let additionalStyles = '';

    if( $content['additionalCss'] && typeof $content['additionalCss'] === 'string' ){
      additionalStyles = $content['additionalCss'];
    }

    // animation object
    let Animate = null;

    //animations
    if(window.ThemeAnimations && typeof window.ThemeAnimations === 'function') {
      Animate = window.ThemeAnimations({
        delay:    10,
        speed:    10,
        duration: 10
      });
    }

    const

    header      = document.createElement('header'),
      action    = document.createElement('div'),
      heading   = document.createElement('h2'),

    main        = document.createElement('main'),
      wrapper   = document.createElement('div'),

    footer      = document.createElement('footer'),
    module      = document.createElement('div'),
    styles      = document.createElement('style');

    styles.setAttribute('type', 'text/css');
    styles.innerHTML += (() => `
      .module.popup {
        top: 0px;
        left: 0px;
        right: 0px;
        bottom: 0px;
        width: 100vw;
        height: 100vh;
        z-index: 9999;
        position: absolute;
        background: rgba(0, 0, 0, .5);
      }
      .module.popup .header,
      .module.popup .footer {
        padding: 0;
        width: 100%;
        height: 4em;
        margin: auto;
        display: flex;
        flex: 0 0 auto;
        max-height: 4em;
        min-height: 4em;
        flex-wrap: no-wrap;
        justify-items: center;
        justify-content: center;
        align-items: flex-start;
        background-color: var(--wp--preset--color--ui-header);
      }
      .module.popup .header .__heading,
      .module.popup .header .__action {
        padding: 0;
        margin: auto;
        height: 100%;
        display: flex;
        flex 0 0 auto;
        max-height: 100%;
        min-height: 100%;
        align-items: center;
        justify-items: center;
        justify-content: center;
      }
      .module.popup .header .__heading {
        text-indent: 12px;
        justify-content: left;
        width: calc(100% - 4em);
        max-width: calc(100% - 4em);
        min-width: calc(100% - 4em);
      }
      .module.popup .header .__action {
        width: 4em;
        color: #fff;
        max-width: 4em;
        min-width: 4em;
        cursor: pointer;
        margin-right: 0;
        background: red;
      }

      .module.popup .main {
        width: 100%;
        display: block;
        background: red;
        height: calc(100% - 8em);
        backdrop-filter: blur(15px);
        background: rgba(255, 255, 255, .85);
      }
      .module.popup .main .__wrapper {
        margin: auto;
        padding: 12px;
        overflow: auto;
        margin-bottom: 12px;
        width: calc(100% - 24px);
        /*max-width: calc(1480px - 24px);
        min-width: calc(25em - 24px);*/
        height: calc(100% - 24px);
        background: var(--wp--preset--color--ui-bg);
      }

      .module.popup .footer {
        left: 0;
        right: 0;
        bottom: 0;
        position: absolute;
      }
      ${additionalStyles}
    `)();

    // popup header -> button close action
    action.setAttribute('type','button'),
    action.setAttribute('class','__action'),
    action.innerHTML += (() => `<i class="fa-solid fa-xmark"></i>`)();
    action.onclick = () => {
      if( Animate ) { Animate.slideOutDown(module); }
      setTimeout(() => {
        document.body.removeChild(styles);
        document.body.removeChild(module);
        document.body.style = (() => `
          overflow: initial;
          overflow-x: initial;
          overflow-y: initial;
        `)();
      }, 600);

      return;
    };

    // popup header -> heading h2
    heading.setAttribute('class','__heading wp-block-heading'),
    (typeof $content.title === 'object')
    ? heading.appendChild($content.title)
    : heading.innerHTML += (() => `${$content.title}`)();

    // popup header contents
    header.setAttribute('class','header'),
    header.appendChild(heading);
    header.appendChild(action);

    // popup main content wrapper
    wrapper.setAttribute('class','__wrapper'),
    (typeof $content.main === 'object')
    ? wrapper.appendChild($content.main) // when given an element
    : wrapper.innerHTML += (() => `${$content.main}`)();

    // popup main contents
    main.setAttribute('class','main'),
    main.appendChild(wrapper);

    // popup footer contents
    footer.setAttribute('class','footer'),
    (typeof $content.footer === 'object')
    ? footer.appendChild($content.footer)
    : footer.innerHTML += (() => `${$content.footer}`)();

    // popup module: holds header, main and footer
    module.setAttribute('class','module popup'),
    module.appendChild(header);
    module.appendChild(main);
    module.appendChild(footer);

    document.body.style = (() => `
      overflow: hidden;
      overflow-x: hidden;
      overflow-y: hidden;
    `)();

    window.scrollTo({ top: 0, left: 0, behavior: 'smooth' });

    document.body.appendChild(styles);
    document.body.appendChild(module);

    if (Animate) Animate.slideInUp(module);
  },

  frontPagePopup = () => {
    const
    $popupTrigger = document.querySelector(
      '#read-more-pattern #wrapper #trigger-wrapper #trigger a'
    ),
    $title = document.querySelector(
      '#read-more-pattern #wrapper #overlay-content .wp-block-heading'
    ),
    $content =  document.querySelector(
      '#read-more-pattern #wrapper #overlay-content'
    ),
    $footer = (() => `hello`)();

    if($popupTrigger){
      let __title, __content, __footer;

      __title = ($title && $title.innerHTML.length >= 1)
      ? $title.innerHTML
      : 'Undefined';

      __content = ($content && $content.innerHTML.length >= 1)
      ? $content.innerHTML
      : 'Undefined'

      __footer = ($footer && $footer.length >= 1)
      ? $footer
      : 'Undefined'

      $popupTrigger.addEventListener('click', ($el) => popupFn(
        {
          title:    __title,
          main:     __content,
          footer:   __footer,
        }, {
          main: {
            maxWidth: '100%',
            minWidth: '20em',
            darkMode: false
          }
        }
      ));
    }
  }
;

// when the page is fully loaded
document.addEventListener('DOMContentLoaded', function() {
  // listen for front page popup
  frontPagePopup();

  window.popupFn = popupFn;
});
