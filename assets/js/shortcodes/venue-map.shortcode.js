/**
 * VENUE MAP SHORTCODE SCRIPT
 *
 * @Dependencies theme.js
 */

// script requirements
import * as THREE from '../../libs/threeJs/three.module.js';
import { GLTFLoader } from '../../libs/threeJs/GLTFLoader.js';
import { OrbitControls } from '../../libs/threeJs/OrbitControls.js';

const SCENE_URL = new URL('../../libs/threeJs/mapRender/scene.gltf', import.meta.url).href;

function threeSetup($canvas, $config) {
  let canvas, canvasHeight, canvasWidth,
    scene, camera, renderer, domElement, intersects,
    controls, club, highlight, directionalLight,
    light, light2, light3, light4, light5, light6;

    if($canvas) {
      canvas = $canvas;
    }

  const API = {
    init: (getCanvasWidth, getCanvasHeight) => {
      scene = new THREE.Scene();
      scene.background = new THREE.Color(0x000000);

      //camera = new THREE.PerspectiveCamera(50,window.innerWidth/window.innerHeight,1,8000);
      camera = new THREE.PerspectiveCamera(90,getCanvasWidth/getCanvasHeight,0.9,9000);
      camera.rotation.y = 45/180*Math.PI;
      camera.rotation.x = 65/180*Math.PI;
      camera.position.x = 0;
      camera.position.y = 300;
      camera.position.z = 1250;

      renderer = new THREE.WebGLRenderer({ canvas, antialias:true });
      //renderer.setSize(window.innerWidth,window.innerHeight);
      //document.body.appendChild(renderer.domElement);

      renderer.setSize(getCanvasWidth,getCanvasHeight);

      let loader = new GLTFLoader();

      // Apply inline styles (width & height in pixels)
      canvas.style.width  = `${getCanvasWidth}px`;
      canvas.style.height = `${getCanvasHeight}px`;

      // Add a CSS class
      canvas.classList.add('venRhy');

      //gets gltf sourc location
      loader.load(SCENE_URL, (gltf) => {
        //club = gltf.scene.children[0];
        //club.scale.set(0.5, 0.5,0.5);

        gltf.scene.traverse(node => {
          if (node.isMesh && node.material.map) {
            // Disable resizing and mipmaps here
            const tex = node.material.map;
            tex.minFilter       = THREE.LinearFilter;
            tex.generateMipmaps = false;
            tex.wrapS           = THREE.ClampToEdgeWrapping;
            tex.wrapT           = THREE.ClampToEdgeWrapping;
            tex.needsUpdate     = true;
          }
        });

        scene.add(gltf.scene);
        animate();
      });

      //controls = new THREE.OrbitControls(camera);
      //controls.addEventListener('change',renderer);
      controls = new OrbitControls(camera, renderer.domElement);
      controls.target.set( 0, - 0.2, - 0.2 );
      controls.update();

      window.addEventListener('resize', API.onResize(), false);
      renderer.domElement.addEventListener('change', renderer, false);

      controls.rotateSpeed = 0.3;
      controls.zoomSpeed = 0.9;

      highlight = new THREE.AmbientLight (0xffffff,0.6);
      scene.add(highlight);

      directionalLight = new THREE.DirectionalLight(0xcfcfcf,0.6);
      directionalLight.position.set(1,0,0);
      directionalLight.castShadow = true;
      scene.add(directionalLight);

      let lightGlow = 0x000000;
      light = new THREE.PointLight(0x575757,6);//pink
      light.position.set(1,300,500);
      scene.add(light);

      light2 = new THREE.PointLight(0x363636,5);//orange
      light2.position.set(500,100, 1);
      scene.add(light2);

      light3 = new THREE.PointLight(lightGlow,4);//green
      light3.position.set(100,600,1);
      scene.add(light3);

      light4 = new THREE.PointLight(lightGlow,3);//green
      light4.position.set(-500,300,1);
      scene.add(light4);

      light5 = new THREE.PointLight(0x212121,2);//blue
      light5.position.set(1,100,-500);
      scene.add(light5);

      light6 = new THREE.PointLight(lightGlow,1);//green
      light6.position.set(100,-600,1);
      scene.add(light6);

      //sets render animation
      function animate() {
        renderer.render(scene,camera);
        requestAnimationFrame(animate);
      }
    },
    view: (createRender) => {
      if(createRender == true) {
        //overlay styling => also disables html and body overflow
        const
        styleTag = document.createElement('style'),
        renderView = document.createElement('div');

        styleTag.setAttribute('type', 'text/css');
        styleTag.setAttribute('rel', 'stylesheet');
        styleTag.setAttribute('class', 'renderStyleFullScreen');
        styleTag.innerHTML = (() =>`
          html,body {
            overflow: hidden !important;
          }
          .renderWrapper {
            width: 100%;
            display: block;
            position: absolute;
            background: #111;
            top: 0em !important;
            bottom: 0em !important;
            left: 0em !important;
            right: 0em !important;
            overflow: hidden;
            margin: 0em !important;
            height: 100vh !important;
            z-index: 99999 !important;
          }
          .closeView {
            right: 1em;
            z-index: 5;
            margin: 0em;
            width: auto;
            height: 1em;
            color: #fff;
            display: block;
            cursor: pointer;
            text-align: center;
            top: 1em !important;
            font-weight: bolder;
            transition: all 0.5s;
            transform: rotate(0deg);
            -ms-transition: all 0.5s;
            -ms-transform: rotate(0deg);
            position: absolute !important;
          }
          .closeIconRender {
            font-size: 3em;
            color: #fff;
            transition: all 0.5s;
            -ms-transition: all 0.5s;
          }
          .closeIconRender:hover {
            color: red;
            transform: rotate(85deg);
            -ms-transform: rotate(85deg);
            transition: all 0.5s;
            -ms-transition: all 0.5s;
          }
          #allSiteCanvas {
            width: 100vw;
            height:100vh;
            position: relative;
            display: block;
            top: 50%;
            -ms-transform: translateY(-50%);
            transform: translateY(-50%);
          }
          #allSiteCanvas > canvas {
            cursor: -webkit-grab; cursor: grab;
            width: 90%;
            height: 90%;
            margin: auto;
            position: relative;
            display: block;
            top: 50%;
            -ms-transform: translateY(-50%);
            transform: translateY(-50%);
          }
          .movementNote {
            text-transform: uppercase;
            position: absolute;
            display: block;
            width: 100%;
            margin: 0em;
            text-align: center;
            bottom: 2em;
            background: rgba(0, 0, 0, 0.2);
            height: 2em;
          }
        `)();

        //overlay and render elements
        renderView.innerHTML += (() =>`
          <div class="renderWrapper animated bounceInDown slow">
            <div class="closeView">
              <i class="fa fa-times closeIconRender" aria-hidden="true"></i>
            </div>
            <div id="allSiteCanvas"></div>
            <div class="movementNote">CTRL + Mouse Movement Helps</div>
          </div>
        `)();

        // adding overlay styling to page
        //document.body.appendChild(styleTag);
        // appends overlay and removes animation
        //document.body.appendChild(renderView);


        canvas = canvas; //render parent => sends width and height to cavas element
        canvasWidth = canvas.offsetWidth; //collecting width to send to render
        canvasHeight = canvas.offsetHeight; //collecting height to send to render

        API.init(canvasWidth, canvasHeight); //calling render

        return canvasWidth, canvasHeight, canvas; //sending view with to render

      } else if(createRender == false) {

        /*jQuery(".renderWrapper").addClass("animated bounceOutUp slow").delay(1800).queue(function(next) {
          jQuery(".site").fadeIn().delay(200).show();
          jQuery(".renderStyleFullScreen").remove();
          jQuery(this).removeClass("animated bounceOutUp slow").remove();
          next();
        });

        location.reload();*/
        alert();
      }

    },
    onResize: (canvasWidth, canvasHeight) => {
      jQuery(window).on('resize', function() {

        var thisCanvas;

        if(jQuery(".inPageCanvas").attr("data-canvas") == "inpage" && jQuery(".inPageCanvas").is(":visible")) {

          thisCanvas = jQuery(".inPageCanvas");
          canvasWidth = thisCanvas.width();
          canvasHeight = thisCanvas.height();

          jQuery(".venRhy").addClass("pgVenRhy").removeClass("venRhy");

          jQuery(".pgVenRhy").css({
            "width":canvasWidth,
            "height":"40em",
            "margin":"auto"
          });//set new demensions to canvas

          renderer.setSize(canvasWidth,canvasHeight);
          canvas = thisCanvas;

          location.reload();

          return canvasHeight, canvasWidth, renderer;

        } else if(jQuery(".inPageCanvas").is(":hidden")) {

          thisCanvas = jQuery("#allSiteCanvas");
          canvasWidth = thisCanvas.width();
          canvasHeight = thisCanvas.height();

          jQuery(".venRhy").addClass("lgVenRhy").removeClass("venRhy");
          jQuery(".lgVenRhy").css({
            "width":canvasWidth,
            "height":"40em",
            "margin":"auto"
          });//set new demensions to canvas

          renderer.setSize(canvasWidth,canvasHeight);
          canvas = thisCanvas;

          location.reload();

          return canvasHeight, canvasWidth, renderer;

        } else {

          thisCanvas = jQuery("#allSiteCanvas");

          canvasWidth = thisCanvas.width();
          canvasHeight = thisCanvas.height();

          jQuery(".venRhy").addClass("lgVenRhy").removeClass("venRhy");

          jQuery(".lgVenRhy").css({
            "width":canvasWidth,
            "height":"40em",
            "margin":"auto"
          });//set new demensions to canvas

          renderer.setSize(canvasWidth,canvasHeight);
          canvas = thisCanvas;

          jQuery(API.onResize());

          return canvasHeight, canvasWidth, renderer;
        }
      });
    }
  };

  return API;
}


// when the page is fully loaded
document.addEventListener('DOMContentLoaded', function() {
  const venueMap = document.querySelectorAll('.venue-map');

  if( venueMap && venueMap.length >=1 ) venueMap.forEach(el => {
    const
    miniCanvas      = el.querySelector('.map-canvas'),
    controlsEl      = el.querySelector('.controls'),
    expandControl   = el.querySelector('.controls .action.expand'),
    reloadControl   = el.querySelector('.controls .action.reload');

    // mini canvas setup
    if( miniCanvas && typeof miniCanvas === 'object'){
      const miniCanvasInst = threeSetup(miniCanvas, {});
      miniCanvasInst.view(true);
    }

    const Animate = (window.ThemeAnimations && typeof window.ThemeAnimations === 'function')
    ? window.ThemeAnimations({
        delay:    0,
        speed:    200,
        duration: 150,
      })
    : null;

    // control hide and show
    if( controlsEl && typeof controlsEl === 'object') {

      // on load animate out controls
      setTimeout(() => {
        if(Animate) Animate.slideOutDown(controlsEl);
      }, 500);

      // when mouse enter
      el.addEventListener('mouseenter', e => {
        if(Animate) Animate.slideInUp(controlsEl);
      });

      // when mouse leaves
      el.addEventListener('mouseleave', e => {
        if(Animate) Animate.slideOutDown(controlsEl);
      });
    }

    // listen for expand control clicks
    if( expandControl && typeof expandControl === 'object') {

      expandControl.addEventListener('click', () => {

        const expandedCanvas  = document.createElement('canvas');

        // set expanded canvas properties
        expandedCanvas.setAttribute('class', 'expanded-canvas');

        // add a new popup window
        window.popupFn({
          title: 'Title',
          main: expandedCanvas,
          footer: 'footer',
          additionalCss:  (() =>`
            .module.popup .main {
              backdrop-filter: blur(10px);
            }
            .module.popup .main .__wrapper {
              background: transparent;
            }
            .module.popup .main .__wrapper .expanded-canvas {
              margin: auto;
              display: block;
              position: relative;
              border-radius: .4em;
              width: calc(100% - 24px);
              height: calc(100% - 12px);
            }
          `)()
        });

        const expandedCanvasInst = threeSetup(expandedCanvas, {});
        expandedCanvasInst.view(true);
      });
    }

    // listen for reload control clicks
    if( reloadControl && typeof reloadControl === 'object') {
      reloadControl.addEventListener('click', () => {
        alert();
      });
    }
  });

  // listen for front page popup
  /*if( window.popupFn ) {



    //makeRenderView(false);
  }*/
});
