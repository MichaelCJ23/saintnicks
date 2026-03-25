<?php $glb_model = get_sub_field( 'glb_model' ); ?>

<style>
    #renderCanvas {
        width: 100%;
        height: 500px;
        touch-action: none;
        outline: none;
        cursor: pointer;
    }
</style>


<canvas id="renderCanvas"></canvas>

<script src="https://cdn.babylonjs.com/babylon.js"></script>
<script src="https://preview.babylonjs.com/loaders/babylonjs.loaders.min.js"></script>
<!-- <script src="app.js"></script> -->

<script>

document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById("renderCanvas");
    const engine = new BABYLON.Engine(canvas, true);

    const createScene = function () {
        const scene = new BABYLON.Scene(engine);
        scene.clearColor = new BABYLON.Color4(0, 0, 0, 1); // Set the background color to grey

        const camera = new BABYLON.ArcRotateCamera("camera", Math.PI / 2.5, Math.PI / 3, 13, new BABYLON.Vector3(0, 1, 0), scene);
        camera.attachControl(canvas, true);
        camera.upperRadiusLimit = 4; // Set the upper limit for the camera's radius
        camera.lowerRadiusLimit = 4; // Set the lower limit for the camera's radius
        camera.panningSensibility = 0; // Disable panning

        // Create a parent node for the light
        const lightParent = new BABYLON.TransformNode("lightParent", scene);
        lightParent.position = new BABYLON.Vector3(0, 20, 0); // Adjust the position of the parent node as needed

        // Create a directional light
        const light = new BABYLON.DirectionalLight("dirLight", new BABYLON.Vector3(-1, -1, 0), scene);
        light.intensity = 1; // Increase the intensity value as desired
        light.parent = lightParent; // Set the light's parent to the lightParent node
        light.direction = new BABYLON.Vector3(1, 0, 0); // Adjust direction to point 90 degrees to the left

        // Load the first GLB file
        BABYLON.SceneLoader.ImportMesh("", "", "<?php echo esc_url( $glb_model['url'] ); ?>", scene, function (meshes) {
            // Position the first model
            meshes.forEach(mesh => {
                mesh.position.x -= 5; // Adjust X position as needed
            });
        });

        // Load the second GLB file
        BABYLON.SceneLoader.ImportMesh("", "", "<?php echo esc_url( $glb_model['url'] ); ?>", scene, function (meshes) {
            // Position the second model
            meshes.forEach(mesh => {
                mesh.position.x += 5; // Adjust X position as needed
            });
        });

        return scene;
    };

    const scene = createScene();

    engine.runRenderLoop(function () {
        scene.render();
    });

    window.addEventListener("resize", function () {
        engine.resize();
    });
});

</script>