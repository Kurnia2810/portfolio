let scene, camera, renderer, model;
let mouseX = 0;
let mouseY = 0;
let windowHalfX = window.innerWidth / 2;
let windowHalfY = window.innerHeight / 2;
let targetRotationX = 0;
let targetRotationY = 0;
let currentRotationX = 0;
let currentRotationY = 0;

// Initialize Three.js scene
function init() {
    // Scene setup
    scene = new THREE.Scene();
    camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setClearColor(0x000000, 0);
    document.getElementById('model-container').appendChild(renderer.domElement);

    // Lighting
    const ambientLight = new THREE.AmbientLight(0x00f3ff, 0.5);
    scene.add(ambientLight);

    const directionalLight = new THREE.DirectionalLight(0xff00ff, 0.8);
    directionalLight.position.set(0, 1, 1);
    scene.add(directionalLight);

    // Add point lights for cyberpunk effect
    const pointLight1 = new THREE.PointLight(0x00f3ff, 1, 10);
    pointLight1.position.set(2, 2, 2);
    scene.add(pointLight1);

    const pointLight2 = new THREE.PointLight(0xff00ff, 1, 10);
    pointLight2.position.set(-2, -2, 2);
    scene.add(pointLight2);

    // Create placeholder geometry
    function createPlaceholder() {
        const geometry = new THREE.SphereGeometry(1, 32, 32);
        const material = new THREE.MeshPhongMaterial({
            color: 0x00f3ff,
            emissive: 0x00f3ff,
            emissiveIntensity: 0.2,
            wireframe: true
        });
        const placeholder = new THREE.Mesh(geometry, material);
        scene.add(placeholder);
        return placeholder;
    }

    // Load 3D model from assets folder
    const loader = new THREE.GLTFLoader();
    loader.load('assets/models/head.glb', function(gltf) {
        model = gltf.scene;
        
        // Adjust scale as needed
        model.scale.set(0.5, 0.5, 0.5);
        
        // Center the model
        const box = new THREE.Box3().setFromObject(model);
        const center = box.getCenter(new THREE.Vector3());
        model.position.sub(center);
        
        scene.add(model);

        // Position camera
        camera.position.z = 5;

        // Log success
        console.log('3D model loaded successfully');
    }, 
    // Progress callback
    function (xhr) {
        if (xhr.lengthComputable) {
            const percentComplete = xhr.loaded / xhr.total * 100;
            console.log(Math.round(percentComplete) + '% loaded');
        }
    },
    // Error callback
    function (error) {
        console.error('Error loading 3D model:', error);
        console.log('Using placeholder model instead');
        model = createPlaceholder();
    });

    // Event listeners
    document.addEventListener('mousemove', onDocumentMouseMove);
    window.addEventListener('resize', onWindowResize);
}

// Handle mouse movement
function onDocumentMouseMove(event) {
    mouseX = (event.clientX - windowHalfX) / 100;
    mouseY = (event.clientY - windowHalfY) / 100;

    targetRotationX = mouseY;
    targetRotationY = mouseX;
}

// Handle window resize
function onWindowResize() {
    windowHalfX = window.innerWidth / 2;
    windowHalfY = window.innerHeight / 2;

    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();

    renderer.setSize(window.innerWidth, window.innerHeight);
}

// Animation loop
function animate() {
    requestAnimationFrame(animate);

    if (model) {
        // Smooth rotation interpolation
        currentRotationX += (targetRotationX - currentRotationX) * 0.05;
        currentRotationY += (targetRotationY - currentRotationY) * 0.05;

        if (model.traverse) {
            // For loaded GLB model
            model.traverse((node) => {
                if (node.isMesh) {
                    // Apply rotation to the entire model or specific parts
                    node.parent.rotation.x = currentRotationX * 0.3;
                    node.parent.rotation.y = currentRotationY * 0.3;
                }
            });
        } else {
            // For placeholder model
            model.rotation.x = currentRotationX * 0.3;
            model.rotation.y = currentRotationY * 0.3;
            model.rotation.z += 0.005; // Add continuous rotation for placeholder
        }
    }

    renderer.render(scene, camera);
}

// Start the application
init();
animate();