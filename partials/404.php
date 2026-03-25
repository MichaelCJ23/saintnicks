<!-- <canvas id="webgl-canvas"></canvas>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r126/three.min.js" integrity="sha512-n8IpKWzDnBOcBhRlHirMZOUvEq2bLRMuJGjuVqbzUJwtTsgwOgK5aS0c1JA647XWYfqvXve8k3PtZdzpipFjgg==" crossorigin="anonymous"></script>
<script src="https://unpkg.com/three@0.126.0/examples/js/loaders/GLTFLoader.js"></script>

<script>
            // Set up scene, camera, and renderer
            var scene = new THREE.Scene();
        var camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
        var renderer = new THREE.WebGLRenderer();
        renderer.setSize(window.innerWidth, window.innerHeight);
        document.body.appendChild(renderer.domElement);

        // Create a cube geometry
        var geometry = new THREE.BoxGeometry();
        
        // Load 3D model (replace 'path/to/your/model.glb' with your actual model path)
        var loader = new THREE.GLTFLoader();
        loader.load('https://saintnicks2022/wp-content/themes/saintnicks/3dmodels/scene.glb', function (gltf) {
            var model = gltf.scene;
            scene.add(model);
        });

        // Position the model
        // model.position.set(x, y, z);
        
        // Rotate the model (optional)
        // model.rotation.set(x, y, z);

        // Set up lights (optional)
        var ambientLight = new THREE.AmbientLight(0xffffff, 1);
        scene.add(ambientLight);
        var directionalLight = new THREE.DirectionalLight(0xffffff, 0.5);
        scene.add(directionalLight);

        // Set camera position
        camera.position.z = 5;

        // Render loop
        function animate() {
            requestAnimationFrame(animate);
            renderer.render(scene, camera);
        }
        animate();
</script> -->

<!--3D MODEL -->
<?php echo do_shortcode('[verge3d id="2660"]'); ?>

<style>
    iframe {
        height: 100vh!important;
        width: 100%!important;
    }
</style>
<!-- end: 3D MODEL -->