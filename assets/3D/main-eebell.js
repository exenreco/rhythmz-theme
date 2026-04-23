/**
 * Rhythmz Plugin 3D Main
 *
 * @link https://rhythmz-lounge.com
 *
 * @package WordPress
 * @subpackage rhythmz-plugin
 * @since Rhthmz Plugin 1.0.0
 */

 

//dependent scripts

import * as THREE from './three.module.js';



import { OrbitControls } from './OrbitControls.js';

import { GLTFLoader } from './GLTFLoader.js';







	/* ----------------------------------------------------------------------------------------------------------------------

	   --------------------------------------------------- render function --------------------------------------------------

	   ---------------------------------------------------------------------------------------------------------------------- */

function __makeVenuRender()

{

	var canvas;

	var canvasWidth;

	var canvasheight;



	let scene, camera, renderer, domElement, intersects, controls, club, hlight, directionalLight, light, light2, light3, light4, light5, light6;



	function init(getCanvasWidth, getCanvasheight)

	{

		scene = new THREE.Scene();

		scene.background = new THREE.Color(0x000000);



		//camera = new THREE.PerspectiveCamera(50,window.innerWidth/window.innerHeight,1,8000);

		camera = new THREE.PerspectiveCamera(90,getCanvasWidth/getCanvasheight,0.9,9000);

		camera.rotation.y = 45/180*Math.PI;

		camera.rotation.x = 65/180*Math.PI;

		camera.position.x = 0;

		camera.position.y = 300;

		camera.position.z = 1250;



		renderer = new THREE.WebGLRenderer({antialias:true});

		//renderer.setSize(window.innerWidth,window.innerHeight);

		//document.body.appendChild(renderer.domElement);



		renderer.setSize(getCanvasWidth,getCanvasheight);

		var generatedRender = jQuery(renderer.domElement);

		generatedRender.css(

		{

			"width":getCanvasWidth,

			"height":getCanvasheight

		}).addClass("venRhy");

		canvas.append(generatedRender);



		let loader = new GLTFLoader();

		loader.load('/wp-content/themes/rhythmz/assets/3D/mapRender/scene.gltf', function(gltf)//gets gltf sourc location

		{

			//club = gltf.scene.children[0];

			//club.scale.set(0.5, 0.5,0.5);

			scene.add(gltf.scene);

			animate();

		});









		//controls = new THREE.OrbitControls(camera);

		//controls.addEventListener('change',renderer);

		controls = new OrbitControls(camera, renderer.domElement);

		controls.target.set( 0, - 0.2, - 0.2 );

		controls.update();



		window.addEventListener( 'resize', onWindowResize, false);

		renderer.domElement.addEventListener('change', renderer, false);







		controls.rotateSpeed = 0.3;

		controls.zoomSpeed = 0.9;





		hlight = new THREE.AmbientLight (0xffffff,0.6);

		scene.add(hlight);



		directionalLight = new THREE.DirectionalLight(0xcfcfcf,0.6);

		directionalLight.position.set(1,0,0);

		directionalLight.castShadow = true;

		scene.add(directionalLight);







		var lightGlow = 0x000000;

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





		function animate()//sets render animation

		{

			renderer.render(scene,camera);

			requestAnimationFrame(animate);

		}





		//clear errors in console

		function __cleanConsole()

		{

			jQuery(document).on("click", function()

				{

					console.clear(); // clears console errors on document click

				});

			jQuery(canvas).bind('mousewheel', function(e)

				{

					console.clear();// clears console errors on scroll

				});

		}jQuery(__cleanConsole());



	}

	/* ----------------------------------------------------------------------------------------------------------------------

	   ------------------------------------------------- End render function ------------------------------------------------

	   ---------------------------------------------------------------------------------------------------------------------- */









	/* ----------------------------------------------------------------------------------------------------------------------

	   ----------------------------------------------------- all page render ------------------------------------------------

	   ---------------------------------------------------------------------------------------------------------------------- */

	function makeRenderView(createRender)

	{

		if(createRender == true)

		{

			//overlay styling => also disables html and body overflow

			var renderViewStyle = "<style class='renderStyleFullScreen' type='text/css'>"

			+ "html,body"

			+ "{"

			+ "overflow: hidden !important;"

			+ "}"

			+ ".renderWrapper"

			+ "{"

			+ "height: 100vh !important;"

			+ "width: 100%;"

			+ "display: block;"

			+ "position: absolute;"

			+ "z-index: 99999 !important;"

			+ "margin: 0em !important;"

			+ "background: #111;"

			+ "top: 0em !important;"

			+ "bottom: 0em !important;"

			+ "left: 0em !important;"

			+ "right: 0em !important;"

			+ "overflow: hidden;"

			+ "}"



			+ ".closeView"

			+ "{"

			+ "width: auto"

			+ "height: 1em;"

			+ "position: absolute !important;"

			+ "display: block;"

			+ "font-weight: bolder;"

			+ "color: #fff;"

			+ "top: 1em !important;"

			+ "margin: 0em;"

			+ "right: 1em;"

			+ "text-align: center;"

			+ "cursor: pointer;"

			+ "z-index: 5;"

			+ "transform: rotate(0deg);"

			+ "-ms-transform: rotate(0deg);"

			+ "transition: all 0.5s;"

			+ "-ms-transition: all 0.5s;"

			+ "}"



			+ ".closeIconRender"

			+ "{"

			+ "font-size: 3em;"

			+ "color: #fff;"

			+ "transition: all 0.5s;"

			+ "-ms-transition: all 0.5s;"

			+ "}"





			+ ".closeIconRender:hover"

			+ "{"

			+ "color: red;"

			+ "transform: rotate(85deg);"

			+ "-ms-transform: rotate(85deg);"

			+ "transition: all 0.5s;"

			+ "-ms-transition: all 0.5s;"

			+ "}"





			+ "#allSiteCanvas"

			+ "{"

			+ "width: 100vw;"

			+ "height:100vh;"

			+ "position: relative;"

			+ "display: block;"

			+ "top: 50%;"

			+ "-ms-transform: translateY(-50%);"

			+ "transform: translateY(-50%);"

			+ "}"



			+ "#allSiteCanvas > canvas"

			+ "{"

			+ "cursor: -webkit-grab; cursor: grab;"

			+ "width: 90%;"

			+ "height: 90%;"

			+ "margin: auto;"

			+ "position: relative;"

			+ "display: block;"

			+ "top: 50%;"

			+ "-ms-transform: translateY(-50%);"

			+ "transform: translateY(-50%);"

			+ "}"





			+ ".movementNote"

			+ "{"

			+ "text-transform: uppercase;"

			+ "position: absolute;"

			+ "display: block;"

			+ "width: 100%;"

			+ "margin: 0em;"

			+ "text-align: center;"

			+ "bottom: 2em;"

			+ "background: rgba(0, 0, 0, 0.2);"

			+ "height: 2em;"

			+ "}"

			+ "</style>";



			//overlay and render elements

			var renderWrapper = jQuery('<div class="renderWrapper animated bounceInDown slow">'

			+ '<div class="closeView">'

			+ '<i class="fa fa-times closeIconRender" aria-hidden="true"></i></div>'

			+ '<div id="allSiteCanvas"></div>'

			+ '<div class="movementNote">'

			+ 'CTRL + Mouse Movement Helps'

			+ '</div>'

			+ '</div>');





			jQuery("body").append(renderWrapper).delay(1800).queue(function(next)

			{

				jQuery(".renderWrapper").removeClass("animated bounceInDown slow");

				next();

			}); // appends overlay and removes animation



			jQuery(renderWrapper).before(renderViewStyle);// addiing overlay styling to page

			jQuery(".site").fadeOut().delay(200).hide();//hiding page content to prevent overflow





			canvas = jQuery("#allSiteCanvas"); //render parent => sends width and height to cavas element

			canvasWidth = canvas.width(); //collecting width to send to render

			canvasheight = canvas.height(); //collecting height to send to render



			jQuery(init(canvasWidth, canvasheight)); //calling render



			return canvasWidth, canvasheight, canvas; //sending view with to render

		}

		else if(createRender == false)

		{

			jQuery(".renderWrapper").addClass("animated bounceOutUp slow").delay(1800).queue(function(next)

			{

				jQuery(".site").fadeIn().delay(200).show();

				jQuery(".renderStyleFullScreen").remove();

				jQuery(this).removeClass("animated bounceOutUp slow").remove();

				next();

			});

			location.reload();

		}

	}



	jQuery(".venueRender").on("click", function()

	{

		makeRenderView(true);// calls overlay functionality when venue button clicked

	});



	//removes render and goback to page <==

	jQuery(document).on("click", ".closeView", function()

		{

			makeRenderView(false);

		});





	/* ----------------------------------------------------------------------------------------------------------------------

	   -------------------------------------------------- End all page render -----------------------------------------------

	   ---------------------------------------------------------------------------------------------------------------------- */





	//mobile fix

	function onWindowResize(canvasWidth, canvasHeight)

		{

			jQuery(window).on('resize', function()

			{

			var thisCanvas;



			if(jQuery(".inPageCanvas").attr("data-canvas") == "inpage" && jQuery(".inPageCanvas").is(":visible"))

			{

				thisCanvas = jQuery(".inPageCanvas");



				canvasWidth = thisCanvas.width();

				canvasHeight = thisCanvas.height();



				jQuery(".venRhy").addClass("pgVenRhy").removeClass("venRhy");

				jQuery(".pgVenRhy").css(

				{

					"width":canvasWidth,

					"height":"40em",

					"margin":"auto"

				});//set new demensions to canvas





				renderer.setSize(canvasWidth,canvasHeight);

				canvas = thisCanvas;



				location.reload();

				return canvasheight, canvasWidth, renderer;

			}

			else if(jQuery(".inPageCanvas").is(":hidden"))

			{

				thisCanvas = jQuery("#allSiteCanvas");



				canvasWidth = thisCanvas.width();

				canvasHeight = thisCanvas.height();



				jQuery(".venRhy").addClass("lgVenRhy").removeClass("venRhy");

				jQuery(".lgVenRhy").css(

				{

					"width":canvasWidth,

					"height":"40em",

					"margin":"auto"

				});//set new demensions to canvas





				renderer.setSize(canvasWidth,canvasHeight);

				canvas = thisCanvas;



				location.reload();

				return canvasheight, canvasWidth, renderer;

			}

			else

			{

				thisCanvas = jQuery("#allSiteCanvas");



				canvasWidth = thisCanvas.width();

				canvasHeight = thisCanvas.height();



				jQuery(".venRhy").addClass("lgVenRhy").removeClass("venRhy");

				jQuery(".lgVenRhy").css(

				{

					"width":canvasWidth,

					"height":"40em",

					"margin":"auto"

				});//set new demensions to canvas





				renderer.setSize(canvasWidth,canvasHeight);

				canvas = thisCanvas;



				jQuery(onWindowResize());

				return canvasheight, canvasWidth, renderer;

			}

			});

		}















	/* ----------------------------------------------------------------------------------------------------------------------

	   ----------------------------------------------------- in page render -------------------------------------------------

	   ---------------------------------------------------------------------------------------------------------------------- */

	function __inpageRenderer()

	{

		if(jQuery(".inPageCanvas").attr("data-canvas") == "inpage")

		{

			var inPageCanvas = jQuery(".inPageCanvas");

			canvasWidth= inPageCanvas.width();

			canvasheight= inPageCanvas.height();

			canvas = inPageCanvas;





			inPageCanvas.ready(function()

				{

					jQuery(init(canvasWidth, canvasheight)); //calling render

				});

				jQuery(onWindowResize());

			return canvasWidth, canvasheight, canvas; //sending view with to render

		}

	}jQuery(__inpageRenderer());



	/* ----------------------------------------------------------------------------------------------------------------------

	   ---------------------------------------------------- End page render -------------------------------------------------

	   ---------------------------------------------------------------------------------------------------------------------- */







}jQuery(window, document, jQuery).ready(function(){__makeVenuRender();});

