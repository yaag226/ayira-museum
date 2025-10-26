// ========================================
// AYIRA MUSEUM - 3D ANIMATIONS
// public/js/home-3d.js
// ✅ SYSTÈME D'ÉCLAIRAGE ADAPTATIF (LIGHT/DARK THEME)
// ========================================

// ===== VARIABLES GLOBALES =====
let scene, camera, renderer, currentModel;
let mouseX = 0, mouseY = 0;
let targetRotationX = 0, targetRotationY = 0;
let breathingPhase = 0;
const container = document.getElementById('lion-canvas');

// Variables de transition
let transitionProgress = 0;
let transitionNewModel = null;
let transitionOldModel = null;

// 🎨 VARIABLES D'ÉCLAIRAGE ADAPTATIF
let lights = {
    ambient: null,
    hemi: null,
    directionals: [],
    spot: null,
    points: []
};

let currentTheme = 'dark'; // Thème par défaut

// ===== CONFIGURATION DES MODÈLES 3D AVEC LOGO EN PREMIER =====
const modelPaths = [
    { 
        path: '/images/AYIRA_LOGO_PRINCIPAL.png',
        type: 'image',
        rotation: { x: 0, y: 0, z: 0 },
        displayTime: 4000
    },
    { 
        path: '/models/lion_head.glb',
        type: '3d',
        rotation: { x: 0, y: 180, z: 0 },
        displayTime: 4000
    },
    { 
        path: '/models/Tamtam.glb',
        type: '3d',
        rotation: { x: 0, y: 180, z: 0 },
        displayTime: 4000
    },
    { 
        path: '/models/ritual_ntomo_mask.glb',
        type: '3d',
        rotation: { x: 0, y: 360, z: 0 },
        displayTime: 4000
    },
];

let currentModelIndex = 0;
let modelCache = {};
let isTransitioning = false;
const TRANSITION_DURATION = 1000;
const MODEL_TARGET_SIZE = 3;

// ===== CONFIGURATION DES THÈMES D'ÉCLAIRAGE =====
const LIGHTING_CONFIGS = {
    dark: {
        ambient: { color: 0xffffff, intensity: 1.2 },
        hemi: { skyColor: 0xffd700, groundColor: 0xf39c12, intensity: 1.5 },
        directionals: [
            { color: 0xf39c12, intensity: 2.5, pos: [3, 4, 5] },
            { color: 0xffd700, intensity: 2, pos: [-3, 2, 3] },
            { color: 0xff6b6b, intensity: 1.8, pos: [0, 3, -5] },
            { color: 0xffffff, intensity: 1.5, pos: [0, 2, 6] }
        ],
        spot: { color: 0xffd700, intensity: 3, pos: [0, 6, 4] },
        points: [
            { color: 0xf39c12, intensity: 2.5, pos: [4, 2, 3], distance: 20 },
            { color: 0xff6347, intensity: 2, pos: [-4, 2, 2], distance: 18 },
            { color: 0xffffff, intensity: 2, pos: [0, 0, 5], distance: 15 },
            { color: 0xffd700, intensity: 2.5, pos: [0, 5, 0], distance: 20 }
        ]
    },
    light: {
        ambient: { color: 0xffffff, intensity: 2.5 },
        hemi: { skyColor: 0xffffff, groundColor: 0xf5f5f5, intensity: 2 },
        directionals: [
            { color: 0xffffff, intensity: 1.8, pos: [3, 4, 5] },
            { color: 0xf39c12, intensity: 1.2, pos: [-3, 2, 3] },
            { color: 0xffffff, intensity: 1.5, pos: [0, 3, -5] },
            { color: 0xffd700, intensity: 1, pos: [0, 2, 6] }
        ],
        spot: { color: 0xffffff, intensity: 2, pos: [0, 6, 4] },
        points: [
            { color: 0xf39c12, intensity: 1.5, pos: [4, 2, 3], distance: 20 },
            { color: 0xffd700, intensity: 1.2, pos: [-4, 2, 2], distance: 18 },
            { color: 0xffffff, intensity: 1.8, pos: [0, 0, 5], distance: 15 },
            { color: 0xffffff, intensity: 1.5, pos: [0, 5, 0], distance: 20 }
        ]
    }
};

// ===== FONCTION DE MISE À JOUR DE L'ÉCLAIRAGE =====
function updateLighting(theme = 'dark') {
    if (!scene) return;
    
    const config = LIGHTING_CONFIGS[theme];
    currentTheme = theme;
    
    console.log(`🎨 Mise à jour de l'éclairage: ${theme}`);
    
    // Mettre à jour la lumière ambiante
    if (lights.ambient) {
        lights.ambient.color.setHex(config.ambient.color);
        lights.ambient.intensity = config.ambient.intensity;
    }
    
    // Mettre à jour la lumière hémisphérique
    if (lights.hemi) {
        lights.hemi.color.setHex(config.hemi.skyColor);
        lights.hemi.groundColor.setHex(config.hemi.groundColor);
        lights.hemi.intensity = config.hemi.intensity;
    }
    
    // Mettre à jour les lumières directionnelles
    lights.directionals.forEach((light, i) => {
        if (config.directionals[i]) {
            light.color.setHex(config.directionals[i].color);
            light.intensity = config.directionals[i].intensity;
        }
    });
    
    // Mettre à jour le spotlight
    if (lights.spot && config.spot) {
        lights.spot.color.setHex(config.spot.color);
        lights.spot.intensity = config.spot.intensity;
    }
    
    // Mettre à jour les lumières ponctuelles
    lights.points.forEach((light, i) => {
        if (config.points[i]) {
            light.color.setHex(config.points[i].color);
            light.intensity = config.points[i].intensity;
        }
    });
    
    // Ajuster la couleur de fond du renderer
    if (theme === 'light') {
        renderer.setClearColor(0xffffff, 0);
    } else {
        renderer.setClearColor(0x000000, 0);
    }
}

// ===== OBSERVER LE CHANGEMENT DE THÈME =====
function observeThemeChanges() {
    // Vérifier le thème initial
    const initialTheme = document.body.classList.contains('light-theme') ? 'light' : 'dark';
    updateLighting(initialTheme);
    
    // Observer les changements de classe sur le body
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.attributeName === 'class') {
                const newTheme = document.body.classList.contains('light-theme') ? 'light' : 'dark';
                if (newTheme !== currentTheme) {
                    updateLighting(newTheme);
                }
            }
        });
    });
    
    observer.observe(document.body, {
        attributes: true,
        attributeFilter: ['class']
    });
    
    console.log('👁️ Observer de thème activé');
}

// ===== LION GÉOMÉTRIQUE =====
function createTemporaryLion() {
    const lionGroup = new THREE.Group();
    const goldMaterial = new THREE.MeshStandardMaterial({
        color: 0xf39c12,
        metalness: 0.8,
        roughness: 0.2,
        emissive: 0xf39c12,
        emissiveIntensity: 0.5
    });
    
    const head = new THREE.Mesh(new THREE.SphereGeometry(1, 32, 32), goldMaterial);
    head.scale.set(1, 0.9, 0.8);
    head.castShadow = true;
    lionGroup.add(head);
    
    const snout = new THREE.Mesh(new THREE.SphereGeometry(0.5, 24, 24), goldMaterial);
    snout.position.set(0, -0.2, 0.7);
    snout.scale.set(0.8, 0.6, 0.9);
    lionGroup.add(snout);
    
    const eyeMaterial = new THREE.MeshStandardMaterial({
        color: 0xffff00,
        emissive: 0xffff00,
        emissiveIntensity: 2
    });
    
    const eyeGeometry = new THREE.SphereGeometry(0.15, 16, 16);
    [-0.35, 0.35].forEach(x => {
        const eye = new THREE.Mesh(eyeGeometry, eyeMaterial);
        eye.position.set(x, 0.3, 0.6);
        lionGroup.add(eye);
    });
    
    const maneMaterial = new THREE.MeshStandardMaterial({
        color: 0xe67e22,
        metalness: 0.6,
        roughness: 0.4,
        emissive: 0xe67e22,
        emissiveIntensity: 0.5
    });
    
    for (let i = 0; i < 12; i++) {
        const angle = (i / 12) * Math.PI * 2;
        const mane = new THREE.Mesh(new THREE.SphereGeometry(0.3, 16, 16), maneMaterial);
        mane.position.set(Math.cos(angle) * 1.1, Math.sin(angle) * 0.77, -0.3);
        lionGroup.add(mane);
    }
    
    const earGeometry = new THREE.ConeGeometry(0.25, 0.4, 16);
    [-0.7, 0.7].forEach((x, i) => {
        const ear = new THREE.Mesh(earGeometry, goldMaterial);
        ear.position.set(x, 0.8, 0);
        ear.rotation.z = i === 0 ? -Math.PI / 6 : Math.PI / 6;
        lionGroup.add(ear);
    });
    
    lionGroup.userData.baseScale = lionGroup.scale.clone();
    return lionGroup;
}

// ===== CRÉATION D'UN PLAN AVEC IMAGE =====
function createImagePlane(imagePath, callback) {
    const textureLoader = new THREE.TextureLoader();
    textureLoader.load(
        imagePath,
        function(texture) {
            console.log('✅ Image chargée:', imagePath);
            
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            canvas.width = texture.image.width;
            canvas.height = texture.image.height;
            
            ctx.drawImage(texture.image, 0, 0);
            
            const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const data = imageData.data;
            
            for (let i = 0; i < data.length; i += 4) {
                const r = data[i];
                const g = data[i + 1];
                const b = data[i + 2];
                
                if (r > 240 && g > 240 && b > 240) {
                    data[i + 3] = 0;
                }
            }
            
            ctx.putImageData(imageData, 0, 0);
            
            const newTexture = new THREE.CanvasTexture(canvas);
            
            const material = new THREE.MeshBasicMaterial({
                map: newTexture,
                transparent: true,
                side: THREE.DoubleSide,
                opacity: 1,
                alphaTest: 0.1
            });
            
            const LOGO_SIZE = 3;
            const aspectRatio = texture.image.width / texture.image.height;
            const planeWidth = LOGO_SIZE * aspectRatio;
            const planeHeight = LOGO_SIZE;
            
            const geometry = new THREE.PlaneGeometry(planeWidth, planeHeight);
            const plane = new THREE.Mesh(geometry, material);
            
            const group = new THREE.Group();
            group.add(plane);
            
            group.userData.isLogo = true;
            group.userData.baseScale = group.scale.clone();
            
            callback(group);
        },
        function(xhr) {
            console.log(`⏳ ${imagePath}: ${(xhr.loaded / xhr.total * 100).toFixed(1)}%`);
        },
        function(error) {
            console.error('❌ Erreur chargement image:', imagePath, error);
            callback(createTemporaryLion());
        }
    );
}

// ===== CHARGEMENT DE MODÈLES =====
function loadModel(modelConfig, callback) {
    const path = modelConfig.path;
    const rotation = modelConfig.rotation || { x: 0, y: 180, z: 0 };
    const type = modelConfig.type || '3d';
    
    if (modelCache[path]) {
        console.log('✅ Cache:', path);
        callback(modelCache[path].clone(), rotation);
        return;
    }
    
    if (type === 'image') {
        createImagePlane(path, function(plane) {
            modelCache[path] = plane;
            callback(plane.clone(), rotation);
        });
        return;
    }
    
    const loader = new THREE.GLTFLoader();
    loader.load(
        path,
        function(gltf) {
            console.log('✅ Chargé:', path);
            modelCache[path] = gltf.scene;
            callback(gltf.scene.clone(), rotation);
        },
        function(xhr) {
            console.log(`⏳ ${path}: ${(xhr.loaded / xhr.total * 100).toFixed(1)}%`);
        },
        function(error) {
            console.error('❌ Erreur:', path, error);
            callback(createTemporaryLion(), { x: 0, y: 180, z: 0 });
        }
    );
}

// ===== PRÉPARATION DU MODÈLE =====
function prepareModel(model, rotation) {
    if (model.userData.isLogo) {
        model.rotation.x = (rotation.x * Math.PI) / 180;
        model.rotation.y = (rotation.y * Math.PI) / 180;
        model.rotation.z = (rotation.z * Math.PI) / 180;
        
        model.userData.baseRotation = {
            x: model.rotation.x,
            y: model.rotation.y,
            z: model.rotation.z
        };
        
        console.log('🖼️ Logo préparé sans redimensionnement');
        return model;
    }
    
    const box = new THREE.Box3().setFromObject(model);
    const size = box.getSize(new THREE.Vector3());
    const center = box.getCenter(new THREE.Vector3());
    const maxDim = Math.max(size.x, size.y, size.z);
    const scale = MODEL_TARGET_SIZE / maxDim;
    
    model.scale.setScalar(scale);
    model.position.set(-center.x * scale, -center.y * scale, -center.z * scale);
    
    model.rotation.x = (rotation.x * Math.PI) / 180;
    model.rotation.y = (rotation.y * Math.PI) / 180;
    model.rotation.z = (rotation.z * Math.PI) / 180;
    
    model.userData.baseScale = model.scale.clone();
    model.userData.baseRotation = {
        x: model.rotation.x,
        y: model.rotation.y,
        z: model.rotation.z
    };
    
    model.traverse(child => {
        if (child.isMesh) {
            child.castShadow = true;
            child.receiveShadow = true;
            if (child.material && child.material.emissive) {
                child.material.emissiveIntensity = Math.max(child.material.emissiveIntensity || 0, 0.5);
            }
        }
    });
    
    console.log(`📏 Modèle: ${maxDim.toFixed(2)} → ${MODEL_TARGET_SIZE.toFixed(2)}`);
    return model;
}

// ===== TRANSITION =====
function transitionToNextModel() {
    if (isTransitioning) return;
    
    isTransitioning = true;
    currentModelIndex = (currentModelIndex + 1) % modelPaths.length;
    const modelConfig = modelPaths[currentModelIndex];
    
    console.log('🔄 Transition:', modelConfig.path);
    
    loadModel(modelConfig, function(newModel, rotation) {
        newModel = prepareModel(newModel, rotation);
        
        const meshes = [];
        newModel.traverse(child => {
            if (child.isMesh) {
                if (!child.material.userData.originalMaterial) {
                    child.material = child.material.clone();
                    child.material.transparent = true;
                    child.material.userData.originalMaterial = true;
                }
                child.material.opacity = 0;
                meshes.push(child);
            }
        });
        
        const oldMeshes = [];
        if (currentModel) {
            currentModel.traverse(child => {
                if (child.isMesh) {
                    if (!child.material.userData.originalMaterial) {
                        child.material = child.material.clone();
                        child.material.transparent = true;
                        child.material.userData.originalMaterial = true;
                    }
                    oldMeshes.push(child);
                }
            });
        }
        
        scene.add(newModel);
        transitionNewModel = { model: newModel, meshes: meshes };
        transitionOldModel = { model: currentModel, meshes: oldMeshes };
        transitionProgress = 0;
    });
}

function updateTransition(deltaTime) {
    if (!isTransitioning || !transitionNewModel) return;
    
    transitionProgress += deltaTime / TRANSITION_DURATION;
    
    if (transitionProgress <= 0.5) {
        const fadeOut = 1 - (transitionProgress * 2);
        transitionOldModel.meshes.forEach(mesh => {
            mesh.material.opacity = fadeOut;
        });
    } else if (transitionProgress <= 1) {
        const fadeIn = (transitionProgress - 0.5) * 2;
        transitionNewModel.meshes.forEach(mesh => {
            mesh.material.opacity = fadeIn;
        });
    } else {
        if (transitionOldModel.model) {
            scene.remove(transitionOldModel.model);
        }
        
        transitionNewModel.meshes.forEach(mesh => {
            mesh.material.transparent = false;
            mesh.material.opacity = 1;
        });
        
        currentModel = transitionNewModel.model;
        transitionNewModel = null;
        transitionOldModel = null;
        isTransitioning = false;
        
        const currentConfig = modelPaths[currentModelIndex];
        setTimeout(transitionToNextModel, currentConfig.displayTime || 4000);
    }
}

// ===== INITIALISATION =====
function init3DScene() {
    console.log('🎬 Init 3D...');
    
    scene = new THREE.Scene();
    camera = new THREE.PerspectiveCamera(45, container.clientWidth / container.clientHeight, 0.1, 1000);
    camera.position.set(0, 0, 5);
    
    renderer = new THREE.WebGLRenderer({ 
        canvas: container,
        alpha: true,
        antialias: true 
    });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    
    // Créer toutes les lumières avec la config dark par défaut
    const config = LIGHTING_CONFIGS.dark;
    
    // Lumière ambiante
    lights.ambient = new THREE.AmbientLight(config.ambient.color, config.ambient.intensity);
    scene.add(lights.ambient);
    
    // Lumière hémisphérique
    lights.hemi = new THREE.HemisphereLight(
        config.hemi.skyColor, 
        config.hemi.groundColor, 
        config.hemi.intensity
    );
    lights.hemi.position.set(0, 10, 0);
    scene.add(lights.hemi);
    
    // Lumières directionnelles
    config.directionals.forEach(lightConfig => {
        const dirLight = new THREE.DirectionalLight(lightConfig.color, lightConfig.intensity);
        dirLight.position.set(...lightConfig.pos);
        dirLight.castShadow = true;
        lights.directionals.push(dirLight);
        scene.add(dirLight);
    });
    
    // Spotlight
    lights.spot = new THREE.SpotLight(config.spot.color, config.spot.intensity);
    lights.spot.position.set(...config.spot.pos);
    lights.spot.angle = Math.PI / 5;
    lights.spot.penumbra = 0.2;
    lights.spot.castShadow = true;
    scene.add(lights.spot);
    
    // Lumières ponctuelles
    config.points.forEach(lightConfig => {
        const pointLight = new THREE.PointLight(
            lightConfig.color, 
            lightConfig.intensity, 
            lightConfig.distance
        );
        pointLight.position.set(...lightConfig.pos);
        lights.points.push(pointLight);
        scene.add(pointLight);
    });
    
    // Initialiser l'observer de thème
    observeThemeChanges();
    
    loadModel(modelPaths[0], function(model, rotation) {
        currentModel = prepareModel(model, rotation);
        scene.add(currentModel);
        
        setTimeout(() => container.classList.add('loaded'), 100);
        console.log('✅ Logo AYIRA affiché');
        
        requestAnimationFrame(animate);
        setTimeout(transitionToNextModel, modelPaths[0].displayTime);
    });
}

// ===== ANIMATION =====
let lastTime = 0;

function animate(currentTime) {
    requestAnimationFrame(animate);
    
    const deltaTime = lastTime ? (currentTime - lastTime) : 16;
    lastTime = currentTime;
    
    updateTransition(deltaTime);
    
    const maxRotation = 0.9;
    targetRotationX = (mouseY / window.innerHeight - 0.5) * maxRotation;
    targetRotationY = (mouseX / window.innerWidth - 0.5) * maxRotation;
    
    breathingPhase += 0.01;
    const breathScale = 1 + Math.sin(breathingPhase) * 0.008;
    
    if (currentModel) {
        const baseRot = currentModel.userData.baseRotation || { x: 0, y: Math.PI, z: 0 };
        currentModel.rotation.x += (baseRot.x + targetRotationX - currentModel.rotation.x) * 0.08;
        currentModel.rotation.y += (baseRot.y + targetRotationY - currentModel.rotation.y) * 0.08;
        
        const baseScale = currentModel.userData.baseScale;
        if (baseScale) {
            currentModel.scale.copy(baseScale).multiplyScalar(breathScale);
        }
    }
    
    if (isTransitioning && transitionNewModel && transitionNewModel.model) {
        const newModel = transitionNewModel.model;
        const baseRot = newModel.userData.baseRotation || { x: 0, y: Math.PI, z: 0 };
        newModel.rotation.x += (baseRot.x + targetRotationX - newModel.rotation.x) * 0.08;
        newModel.rotation.y += (baseRot.y + targetRotationY - newModel.rotation.y) * 0.08;
        
        const baseScale = newModel.userData.baseScale;
        if (baseScale) {
            newModel.scale.copy(baseScale).multiplyScalar(breathScale);
        }
    }
    
    renderer.render(scene, camera);
}

// ===== EVENTS =====
function onDocumentMouseMove(event) {
    mouseX = event.clientX;
    mouseY = event.clientY;
}

function onWindowResize() {
    if (container && camera && renderer) {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    init3DScene();
    document.addEventListener('mousemove', onDocumentMouseMove);
    window.addEventListener('resize', onWindowResize);
});