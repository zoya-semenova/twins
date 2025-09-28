<!DOCTYPE html>
<html lang="ru"><head>
        <link rel="stylesheet" href="{TEMPLATE_PATH}/css/cloud.css" type="text/css" />
        <meta http-equiv="content-type" content="text/html; charset=UTF-8">
        <title>Административная панель pcgCMS {ENGINE_VERSION}</title>
        <script type="text/javascript" src="{TEMPLATE_PATH}/js/cloud/ThreeWebGL.js"></script>
        <script type="text/javascript" src="{TEMPLATE_PATH}/js/cloud/ThreeExtras.js"></script>
        <script type="text/javascript" src="{TEMPLATE_PATH}/js/cloud/RequestAnimationFrame.js"></script>
    </head>
    <body>
        
        <div class="main">
            <canvas id="mycanvas" width="200" height="50"></canvas>
            <form action="" method="post">
                <ul class="menu"><!--
                    --><li>
                        <div class="menucaption">{AD_AUTORIZATION}</div>
                    </li><!--
                    --><li>
                        <label for="login">{AD_ENTER_LOGIN}:</label>
                        <input type="text" name="login" id="login"/>
                    </li><!--
                    --><li>
                        <label for="password">{AD_ENTER_PASSWORD}:</label>
                        <input type="password" name="password" id="password" />
                    </li><!--
                    --><li>
                        <input type="submit" name="s" value="{AD_LOG_IN}"  />
                        <!-- BEGIN err -->
                        <span class="err">{err.ERR}</span>
                        <!-- END err -->
                    </li><!--
                    --></ul>
            </form>
        </div>
        <script id="vs" type="x-shader/x-vertex">

                                varying vec2 vUv;
                                void main() {

                                        vUv = uv;
                                        gl_Position = projectionMatrix * modelViewMatrix * vec4( position, 1.0 );
                                }

        </script>

        <script id="fs" type="x-shader/x-fragment">
			uniform sampler2D map;

			uniform vec3 fogColor;
			uniform float fogNear;
			uniform float fogFar;

			varying vec2 vUv;

			void main() {
				float depth = gl_FragCoord.z / gl_FragCoord.w;
				float fogFactor = smoothstep( fogNear, fogFar, depth );

				gl_FragColor = texture2D( map, vUv );
				gl_FragColor.w *= pow( gl_FragCoord.z, 20.0 );
				gl_FragColor = mix( gl_FragColor, vec4( fogColor, gl_FragColor.w ), fogFactor );

			}

        </script>

        <script type="text/javascript">

var fps = 0;
window.requestAnimFrame = (function(){
    return  window.requestAnimationFrame || 
    window.webkitRequestAnimationFrame   || 
    window.mozRequestAnimationFrame      || 
    window.oRequestAnimationFrame        || 
    window.msRequestAnimationFrame       || 
    function(callback, element){
        window.setTimeout(function(){
           
            callback(+new Date);
        }, 1000 / 60);
    };
})();

var lastRun;

(function(window, document){

    var canvas       = document.getElementById("mycanvas"),
        context      = canvas.getContext("2d"),
        width        = canvas.width,
        height       = canvas.height,
        game_running = true,
        show_fps     = true;
        testFps = [];

    function showFPS(){
        context.fillStyle = "Black";
        context.font      = "normal 16pt Arial";

        context.fillText(fps.toFixed(3) + " fps", 10, 26);
    }
    function gameLoop(){
        if(!lastRun) {
            lastRun = new Date().getTime();
            requestAnimFrame(gameLoop);
            return;
        }
        var delta = (new Date().getTime() - lastRun)/1000;
        lastRun = new Date().getTime();
        fps = 1/delta;
        //Clear screen
        context.clearRect(0, 0, width, height);
        if (show_fps) showFPS();
        testFps.push(fps.toFixed(3))

        if (game_running) requestAnimFrame(gameLoop);

    }
    
    gameLoop();

}(this, this.document))

            function getRandomInt(min, max) {

                return Math.floor(Math.random() * (max - min + 1)) + min;

            }

            // Bg gradient
            var canvas = document.createElement('canvas');
            canvas.width = 1000;
            canvas.height = window.innerHeight;
            var context = canvas.getContext('2d');

            var gradient = context.createLinearGradient(0, 0, 0, canvas.height);

            var now = new Date();
            var night = false;
            var disable = false;
            if (now.getHours() > 18 || now.getHours() < 9){night = true;}

            if (night) {
                gradient.addColorStop(0, "#010620");
                gradient.addColorStop(0.5, "#02092f");
            }
            else
            {
                gradient.addColorStop(0, "#1e4877");
                gradient.addColorStop(0.5, "#4584b4");
            }

            context.fillStyle = gradient;
            context.fillRect(0, 0, canvas.width, canvas.height);


            if (night) {
                for (i = 0; i < 50; i++) {
                    context.beginPath();
                    context.strokeStyle = "black";
                    var opacity = 0.2 + getRandomInt(1, 8) / 8;
                    context.fillStyle = "rgba(255, 255, 255, " + opacity + ")";
                    var weight1 = getRandomInt(1, 2);
                    var weight2 = getRandomInt(1, 2);
                    var weight;
                    if (weight2 > weight1){weight = weight1;}
                    else{weight = weight2;}
                    context.arc(getRandomInt(5, 950), getRandomInt(5, 500), weight, 0, 2 * Math.PI, true);
                    context.stroke();
                    context.closePath();
                    context.fill();
                }

                for (i = 0; i < 50; i++) {
                    context.beginPath();
                    context.strokeStyle = "black";
                    var opacity = 0.2 + getRandomInt(1, 8) / 8;
                    context.fillStyle = "rgba(255, 255, 255, " + opacity + ")";
                    var weight = 1;
                    if (weight2 > weight1){weight = weight1;}
                    else{weight = weight2;}
                    context.arc(getRandomInt(5, 950), getRandomInt(5, 500), weight, 0, 2 * Math.PI, true);
                    context.stroke();
                    context.closePath();
                    context.fill();
                }
            }

            document.body.style.background = 'url(' + canvas.toDataURL('image/png') + ')';

            // Clouds
            var container;
            var camera, scene, renderer, sky, mesh, geometry, material,
                    i, h, color, colors = [], sprite, size, x, y, z;

            var mouseX = 0, mouseY = 0;
            var start_time = new Date().getTime();

            var windowHalfX = window.innerWidth / 2;
            var windowHalfY = window.innerHeight / 2;

            init();
            animate();
            function chekFps(){
                var total = 0;
                
                for(var i = 0; i < testFps.length; i++) {
                    total += +testFps[i];
                }
                var avg = total / testFps.length;
                if(avg < 20){
                  disable = true
                }
            }
            setTimeout(chekFps, 1000);

            
            function init() {
                container = document.createElement('div');
                document.body.appendChild(container);

                camera = new THREE.Camera(30, window.innerWidth / window.innerHeight, 1, 3000);
                camera.position.z = 6000;
                scene = new THREE.Scene();
                geometry = new THREE.Geometry();

                var path = '';
                if (night) {
                    path = '{TEMPLATE_PATH}/images/cloud/cloud11.png';
                }
                else {
                   path = '{TEMPLATE_PATH}/images/cloud/cloud10.png';
                }

                var texture = THREE.ImageUtils.loadTexture(path);
                texture.magFilter = THREE.LinearMipMapLinearFilter;
                texture.minFilter = THREE.LinearMipMapLinearFilter;

                var fog = new THREE.Fog(0x4584b4, -100, 3000);

                material = new THREE.MeshShaderMaterial({
                    uniforms: {
                        "map": {type: "t", value: 2, texture: texture},
                        "fogColor": {type: "c", value: fog.color},
                        "fogNear": {type: "f", value: fog.near},
                        "fogFar": {type: "f", value: fog.far},
                    },
                    vertexShader: document.getElementById('vs').textContent,
                    fragmentShader: document.getElementById('fs').textContent,
                    depthTest: false

                });

                var plane = new THREE.Mesh(new THREE.Plane(64, 64));
                for (i = 0; i < 8000; i++) {
                    plane.position.x = Math.random() * 1000 - 500;
                    plane.position.y = -Math.random() * Math.random() * 200 - 15;
                    plane.position.z = i;
                    plane.rotation.z = Math.random() * Math.PI;
                    plane.scale.x = plane.scale.y = Math.random() * Math.random() * 1.5 + 0.5;
                    GeometryUtils.merge(geometry, plane);

                }

                mesh = new THREE.Mesh(geometry, material);
                scene.addObject(mesh);

                mesh = new THREE.Mesh(geometry, material);
                mesh.position.z = -8000;
                scene.addObject(mesh);
                renderer = new THREE.WebGLRenderer({antialias: false});
                renderer.setSize(window.innerWidth, window.innerHeight);
                container.appendChild(renderer.domElement);

                document.addEventListener('mousemove', onDocumentMouseMove, false);
                window.addEventListener('resize', onWindowResize, false);
            }

            function onDocumentMouseMove(event) {
                mouseX = (event.clientX - windowHalfX) * 0.25;
                mouseY = (event.clientY - windowHalfY) * 0.15;
            }

            function onWindowResize(event) {
                camera.aspect = window.innerWidth / window.innerHeight;
                camera.updateProjectionMatrix();
                renderer.setSize(window.innerWidth, window.innerHeight);
            }
            
            function animate() {
                if (!disable) {
                    requestAnimationFrame(animate);
                }
                render();
            }

            function render() {
                position = ((new Date().getTime() - start_time) * 0.03) % 8000;

                camera.position.x += (mouseX - camera.target.position.x) * 0.015;
                camera.position.y += (-mouseY - camera.target.position.y) * 0.015;
                camera.position.z = -position + 8000;


                camera.target.position.x = camera.position.x;
                camera.target.position.y = camera.position.y;
                camera.target.position.z = camera.position.z - 1000;

                renderer.render(scene, camera);

            }
        </script>
    </body>
</html>