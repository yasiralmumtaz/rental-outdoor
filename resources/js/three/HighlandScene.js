import * as THREE from 'three';
import { createGeodesicTent } from './GearModels.js';
import { initWebGLGuard, isMobileViewport, pixelRatioCap, cloudDensity, prefersReducedMotion } from './WebGLGuard.js';

const SKY_ZENITH = 0x040c10;
const SKY_MID = 0x0b2226;
const SKY_HORIZON = 0x3a3029;
const SUN_GOLDEN = 0xf5c78e;
const LANTERN_AMBER = 0xe8832a;

const SUN_GLOW_DIRECTION = new THREE.Vector3(-0.72, 0.05, -0.69).normalize();
const SUN_TERRAIN_DIRECTION = new THREE.Vector3(-0.62, 0.34, -0.71).normalize();
const AMBIENT_SKY = 0x3c5866;
const AMBIENT_GROUND = 0x0b1311;

function mulberry32(seed) {
    let a = seed;
    return function random() {
        a |= 0;
        a = (a + 0x6d2b79f5) | 0;
        let t = Math.imul(a ^ (a >>> 15), 1 | a);
        t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
        return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
}

function makeNoise2D(seed) {
    const random = mulberry32(seed);
    const size = 64;
    const grid = new Float32Array(size * size);
    for (let i = 0; i < grid.length; i += 1) grid[i] = random();

    return function noise(x, y) {
        const xi = Math.floor(x);
        const yi = Math.floor(y);
        const xf = x - xi;
        const yf = y - yi;
        const u = xf * xf * (3 - 2 * xf);
        const v = yf * yf * (3 - 2 * yf);
        const at = (gx, gy) => grid[((gy & 63) * size) + (gx & 63)];
        const a = at(xi, yi);
        const b = at(xi + 1, yi);
        const c = at(xi, yi + 1);
        const d = at(xi + 1, yi + 1);

        return a + (b - a) * u + (c - a) * v + (a - b - c + d) * u * v;
    };
}

function fbm2(noise, x, y, octaves = 5) {
    let value = 0;
    let amp = 0.5;
    let freq = 1;
    for (let i = 0; i < octaves; i += 1) {
        value += noise(x * freq, y * freq) * amp;
        freq *= 2.03;
        amp *= 0.5;
    }
    return value;
}

function createMistTexture(seed = 1, size = 192) {
    const noise = makeNoise2D(seed * 733 + 19);
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');
    const image = ctx.createImageData(size, size);

    for (let y = 0; y < size; y += 1) {
        for (let x = 0; x < size; x += 1) {
            const nx = (x / size) * 4.2 + seed * 10.3;
            const ny = (y / size) * 3.0 + seed * 5.7;
            let n = fbm2(noise, nx, ny, 5);
            n = Math.max(0, n - 0.26) / 0.74;

            const dx = ((x + 0.5) / size) * 2 - 1;
            const dy = ((y + 0.5) / size) * 2 - 1;
            const radial = Math.max(0, 1 - Math.sqrt(dx * dx + dy * dy * 1.12));
            const falloff = radial * radial * (3 - 2 * radial);
            const alpha = Math.min(1, Math.pow(n, 1.35) * falloff * 1.3);

            const i = (y * size + x) * 4;
            image.data[i] = 255;
            image.data[i + 1] = 255;
            image.data[i + 2] = 255;
            image.data[i + 3] = Math.round(alpha * 255);
        }
    }

    ctx.putImageData(image, 0, 0);

    const texture = new THREE.CanvasTexture(canvas);
    texture.colorSpace = THREE.SRGBColorSpace;
    texture.minFilter = THREE.LinearFilter;
    texture.magFilter = THREE.LinearFilter;
    texture.generateMipmaps = false;

    return texture;
}

function createRadialSpriteTexture(size = 64, inner = 'rgba(255,255,255,0.95)') {
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');

    const gradient = ctx.createRadialGradient(size / 2, size / 2, 0, size / 2, size / 2, size / 2);
    gradient.addColorStop(0, inner);
    gradient.addColorStop(0.35, 'rgba(255,255,255,0.45)');
    gradient.addColorStop(1, 'rgba(255,255,255,0)');

    ctx.fillStyle = gradient;
    ctx.fillRect(0, 0, size, size);

    const texture = new THREE.CanvasTexture(canvas);
    texture.colorSpace = THREE.SRGBColorSpace;

    return texture;
}

const NOISE_GLSL = `
    float hash21(vec2 p) {
        p = fract(p * vec2(127.1, 311.7));
        p += dot(p, p + 34.23);
        return fract(p.x * p.y);
    }

    float vnoise(vec2 p) {
        vec2 i = floor(p);
        vec2 f = fract(p);
        vec2 u = f * f * (3.0 - 2.0 * f);
        return mix(
            mix(hash21(i), hash21(i + vec2(1.0, 0.0)), u.x),
            mix(hash21(i + vec2(0.0, 1.0)), hash21(i + vec2(1.0, 1.0)), u.x),
            u.y
        );
    }
`;

const TERRAIN_VERTEX = `
    uniform float uSeed;
    uniform float uAmplitude;
    uniform float uScale;
    uniform float uRidgePower;
    uniform float uFlattenRadius;
    uniform vec2 uFlatCenter;

    varying vec3 vWorldPos;
    varying vec3 vNormalW;
    varying float vHeight;

    ${NOISE_GLSL}

    float ridgeFbm(vec2 p) {
        float sum = 0.0;
        float amp = 0.55;
        float freq = 1.0;
        for (int i = 0; i < 5; i++) {
            float n = vnoise(p * freq + uSeed * (float(i) + 1.0) * 0.37);
            n = 1.0 - abs(n * 2.0 - 1.0);
            sum += n * n * amp;
            freq *= 2.03;
            amp *= 0.5;
        }
        return sum;
    }

    float terrainHeight(vec2 p) {
        float raw = pow(max(ridgeFbm(p * uScale), 0.0), uRidgePower) * uAmplitude;
        float flattenFactor = 1.0;
        if (uFlattenRadius > 0.0) {
            float d = distance(p, uFlatCenter);
            flattenFactor = smoothstep(2.4, uFlattenRadius, d);
        }
        return raw * flattenFactor;
    }

    void main() {
        vec3 pos = position;
        vec2 p = pos.xz;
        pos.y += terrainHeight(p);

        float eps = 0.55;
        float hL = terrainHeight(p + vec2(-eps, 0.0));
        float hR = terrainHeight(p + vec2(eps, 0.0));
        float hD = terrainHeight(p + vec2(0.0, -eps));
        float hU = terrainHeight(p + vec2(0.0, eps));
        vec3 n = normalize(vec3(hL - hR, 2.0 * eps, hD - hU));

        vec4 world = modelMatrix * vec4(pos, 1.0);
        vWorldPos = world.xyz;
        vNormalW = normalize(mat3(modelMatrix) * n);
        vHeight = world.y;

        gl_Position = projectionMatrix * viewMatrix * world;
    }
`;

const TERRAIN_FRAGMENT = `
    uniform float uTime;
    uniform vec3 uRockColor;
    uniform vec3 uSnowColor;
    uniform vec3 uFogColor;
    uniform vec3 uSunColor;
    uniform vec3 uSunDir;
    uniform float uFogDensity;
    uniform float uSnowLine;
    uniform float uSnowAmount;
    uniform vec3 uLanternColor;
    uniform vec3 uLanternPos;
    uniform float uLanternPower;

    varying vec3 vWorldPos;
    varying vec3 vNormalW;
    varying float vHeight;

    ${NOISE_GLSL}

    float fbmDetail(vec2 p) {
        float s = 0.0;
        float a = 0.5;
        for (int i = 0; i < 4; i++) {
            s += vnoise(p) * a;
            p *= 2.02;
            a *= 0.5;
        }
        return s;
    }

    void main() {
        vec3 N = normalize(vNormalW);
        vec3 L = normalize(uSunDir);
        float ndl = max(dot(N, L), 0.0);

        float detail = fbmDetail(vWorldPos.xz * 1.6 + 11.0);
        float snowPatch = smoothstep(0.48, 0.88, detail + (N.y - 0.55) * 0.7);
        float snow = smoothstep(uSnowLine - 0.8, uSnowLine + 1.4, vHeight) * snowPatch * uSnowAmount;

        vec3 rock = uRockColor * (0.6 + detail * 0.85);
        vec3 albedo = mix(rock, uSnowColor, clamp(snow, 0.0, 1.0));

        vec3 ambient = vec3(0.24, 0.33, 0.40) * (0.55 + 0.45 * max(N.y, 0.0));
        vec3 light = ambient + uSunColor * (0.06 + ndl * 1.3);
        vec3 col = albedo * light;

        float rim = pow(1.0 - max(N.y, 0.0), 3.2) * pow(ndl, 1.2);
        col += uSunColor * rim * 0.32;

        vec3 toLantern = uLanternPos - vWorldPos;
        float dL = length(toLantern);
        float att = uLanternPower / (1.0 + dL * dL * 0.9);
        col += uLanternColor * att * max(dot(N, normalize(toLantern)), 0.0) * 0.55;

        float dist = length(vWorldPos - cameraPosition);
        float fogAmt = 1.0 - exp(-pow(dist * uFogDensity, 1.6));
        fogAmt += sin(vWorldPos.x * 0.07 + uTime * 0.12 + vWorldPos.z * 0.05) * 0.025;
        fogAmt = clamp(fogAmt, 0.0, 1.0);
        vec3 fogged = mix(col, uFogColor, fogAmt);

        gl_FragColor = vec4(fogged, 1.0);
        #include <tonemapping_fragment>
        #include <colorspace_fragment>
    }
`;

const SKY_VERTEX = `
    varying vec3 vDirection;

    void main() {
        vec4 world = modelMatrix * vec4(position, 1.0);
        vDirection = normalize(world.xyz - cameraPosition);
        gl_Position = projectionMatrix * viewMatrix * world;
    }
`;

const SKY_FRAGMENT = `
    uniform vec3 uZenith;
    uniform vec3 uMid;
    uniform vec3 uHorizon;
    uniform vec3 uSunColor;
    uniform vec3 uSunDir;
    uniform float uTime;

    varying vec3 vDirection;

    float hash21(vec2 p) {
        p = fract(p * vec2(123.34, 456.21));
        p += dot(p, p + 45.32);
        return fract(p.x * p.y);
    }

    void main() {
        vec3 dir = normalize(vDirection);
        float h = dir.y;
        vec3 col;

        if (h < 0.0) {
            col = uHorizon * mix(1.0, 0.28, clamp(-h * 2.4, 0.0, 1.0));
        } else {
            float t1 = smoothstep(0.0, 0.28, h);
            float t2 = smoothstep(0.2, 0.86, h);
            col = mix(uHorizon, uMid, t1);
            col = mix(col, uZenith, t2);
        }

        vec3 sun = normalize(uSunDir);
        float sunAmt = max(dot(dir, sun), 0.0);
        float horizonBand = exp(-abs(h) * 6.0);
        col += uSunColor * (pow(sunAmt, 14.0) * 0.28 + pow(sunAmt, 80.0) * 1.05) * (0.16 + horizonBand * 1.15);

        vec2 starCell = dir.xz / (abs(dir.y) + 0.35) * 96.0;
        vec2 starLocal = fract(starCell) - 0.5;
        float starField = hash21(floor(starCell));
        float star = smoothstep(0.16, 0.0, length(starLocal)) * step(0.992, starField);
        float twinkle = 0.6 + 0.4 * sin(uTime * 1.6 + starField * 120.0);
        col += vec3(0.8, 0.88, 1.0) * star * twinkle * smoothstep(0.1, 0.45, h) * 0.9;

        float grain = (hash21(gl_FragCoord.xy + fract(uTime) * 17.0) - 0.5) * 0.006;
        col += grain;

        gl_FragColor = vec4(col, 1.0);
        #include <tonemapping_fragment>
        #include <colorspace_fragment>
    }
`;

export class HighlandScene {
    constructor(container, options = {}) {
        this.container = container;
        this.options = options;
        this.scrollProgress = 0;
        this.pointer = { x: 0, y: 0 };
        this.startTime = performance.now();
        this.lastElapsed = 0;
        this.rafId = null;
        this.visible = true;
        this.reducedMotion = prefersReducedMotion();
        this.mobile = isMobileViewport();
        this.guards = null;
        this.disposed = false;
        this.terrainMaterials = [];

        this.tentBase = new THREE.Vector3(this.mobile ? 1.0 : 2.45, -1.42, this.mobile ? -0.6 : -1.5);
        this.lanternWorld = new THREE.Vector3(
            this.tentBase.x,
            this.tentBase.y + 0.46,
            this.tentBase.z + 0.15
        );

        this.init();
    }

    init() {
        this.container.innerHTML = '';
        this.canvas = document.createElement('canvas');
        this.canvas.className = 'block h-full w-full';
        this.container.appendChild(this.canvas);

        this.guards = initWebGLGuard(this.container);
        if (!this.guards.ok) {
            this.options.onAltitude?.(2480);
            return;
        }

        try {
            this.renderer = new THREE.WebGLRenderer({
                canvas: this.canvas,
                antialias: !this.mobile,
                alpha: true,
                powerPreference: 'high-performance',
            });
        } catch {
            this.guards.ok = false;
            this.guards.cleanup?.();
            this.options.onAltitude?.(2480);
            return;
        }

        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, pixelRatioCap()));
        this.renderer.setSize(this.container.clientWidth, this.container.clientHeight, false);
        this.renderer.outputColorSpace = THREE.SRGBColorSpace;
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.05;

        this.scene = new THREE.Scene();
        this.scene.background = new THREE.Color(SKY_ZENITH);

        this.camera = new THREE.PerspectiveCamera(
            38,
            this.container.clientWidth / Math.max(1, this.container.clientHeight),
            0.1,
            320
        );
        this.camera.position.set(0, 2.65, this.mobile ? 14.8 : 11.6);
        this.lookTarget = new THREE.Vector3(this.mobile ? 0.35 : 0.9, 1.15, 0);
        this.camera.lookAt(this.lookTarget);

        this.buildSky();
        this.buildLights();
        this.buildTerrain();
        this.buildClouds();
        this.buildMist();
        this.buildEmbers();
        this.buildTent();

        this.resizeHandler = () => this.resize();
        window.addEventListener('resize', this.resizeHandler);

        this.observer = new IntersectionObserver(
            ([entry]) => {
                this.visible = entry.isIntersecting;
                if (this.visible) this.startLoop();
            },
            { threshold: 0.04 }
        );
        this.observer.observe(this.container);

        this.pointerHandler = (event) => {
            const rect = this.container.getBoundingClientRect();
            this.pointer.x = ((event.clientX - rect.left) / Math.max(1, rect.width)) * 2 - 1;
            this.pointer.y = -(((event.clientY - rect.top) / Math.max(1, rect.height)) * 2 - 1);
        };
        if (!this.mobile) {
            window.addEventListener('pointermove', this.pointerHandler, { passive: true });
        }

        this.options.onAltitude?.(2480);
        this.startLoop();
    }

    buildSky() {
        const uniforms = {
            uZenith: { value: new THREE.Color(SKY_ZENITH) },
            uMid: { value: new THREE.Color(SKY_MID) },
            uHorizon: { value: new THREE.Color(SKY_HORIZON) },
            uSunColor: { value: new THREE.Color(SUN_GOLDEN) },
            uSunDir: { value: SUN_GLOW_DIRECTION.clone() },
            uTime: { value: 0 },
        };

        const material = new THREE.ShaderMaterial({
            uniforms,
            vertexShader: SKY_VERTEX,
            fragmentShader: SKY_FRAGMENT,
            side: THREE.BackSide,
            depthWrite: false,
            depthTest: false,
            fog: false,
        });

        this.skyMaterial = material;
        this.sky = new THREE.Mesh(new THREE.SphereGeometry(180, 48, 24), material);
        this.sky.renderOrder = -10;
        this.sky.frustumCulled = false;
        this.scene.add(this.sky);
    }

    buildLights() {
        this.scene.add(new THREE.AmbientLight(0x243842, 0.35));
        this.scene.add(new THREE.HemisphereLight(AMBIENT_SKY, AMBIENT_GROUND, 0.65));

        const sun = new THREE.DirectionalLight(0xf7cf9c, 0.7);
        sun.position.set(-9, 5.5, 8);
        this.scene.add(sun);

        const rim = new THREE.DirectionalLight(0x7fa2b8, 0.55);
        rim.position.set(7, 4.5, -9);
        this.scene.add(rim);

        const fill = new THREE.DirectionalLight(0x93b9c4, 0.5);
        fill.position.set(-5, 6, 9);
        this.scene.add(fill);
    }

    createTerrainMaterial(config) {
        const uniforms = {
            uTime: { value: 0 },
            uSeed: { value: config.seed },
            uAmplitude: { value: config.amplitude },
            uScale: { value: config.scale },
            uRidgePower: { value: config.ridgePower },
            uFlattenRadius: { value: config.flattenRadius ?? 0 },
            uFlatCenter: { value: new THREE.Vector2(config.flatCenter?.[0] ?? 0, config.flatCenter?.[1] ?? 0) },
            uRockColor: { value: new THREE.Color(config.rock) },
            uSnowColor: { value: new THREE.Color(0xc2d0d8) },
            uFogColor: { value: new THREE.Color(config.fog) },
            uSunColor: { value: new THREE.Color(SUN_GOLDEN) },
            uSunDir: { value: SUN_TERRAIN_DIRECTION.clone() },
            uFogDensity: { value: config.fogDensity },
            uSnowLine: { value: config.snowLine },
            uSnowAmount: { value: config.snowAmount },
            uLanternColor: { value: new THREE.Color(LANTERN_AMBER) },
            uLanternPos: { value: this.lanternWorld.clone() },
            uLanternPower: { value: config.lanternPower ?? 0 },
        };

        const material = new THREE.ShaderMaterial({
            uniforms,
            vertexShader: TERRAIN_VERTEX,
            fragmentShader: TERRAIN_FRAGMENT,
            fog: false,
        });

        this.terrainMaterials.push(material);

        return material;
    }

    addTerrainMesh(config) {
        const geometry = new THREE.PlaneGeometry(
            config.width,
            config.depth,
            config.segmentsX,
            config.segmentsZ
        );
        geometry.rotateX(-Math.PI / 2);

        const mesh = new THREE.Mesh(geometry, this.createTerrainMaterial(config));
        mesh.position.set(config.x ?? 0, config.y, config.z);
        mesh.frustumCulled = false;
        mesh.userData = { baseX: config.x ?? 0, parallax: config.parallax ?? 0 };
        this.scene.add(mesh);

        return mesh;
    }

    buildTerrain() {
        const seg = this.mobile ? 0.55 : 1;
        const sx = (n) => Math.max(24, Math.round(n * seg));
        const sz = (n) => Math.max(18, Math.round(n * seg));

        this.ridgeMeshes = [];

        this.ridgeMeshes.push(this.addTerrainMesh({
            width: 200,
            depth: 70,
            segmentsX: sx(170),
            segmentsZ: sz(80),
            x: 0,
            y: -8,
            z: -75,
            amplitude: 14,
            scale: 0.018,
            ridgePower: 1.65,
            seed: 2.1,
            rock: 0x46564f,
            fog: 0x2b3a3d,
            parallax: 0.16,
            fogDensity: 0.009,
            snowLine: -0.4,
            snowAmount: 0.55,
        }));

        this.ridgeMeshes.push(this.addTerrainMesh({
            width: 155,
            depth: 50,
            segmentsX: sx(170),
            segmentsZ: sz(80),
            x: -4,
            y: -5,
            z: -56,
            amplitude: 9,
            scale: 0.028,
            ridgePower: 1.55,
            seed: 4.7,
            rock: 0x33443f,
            fog: 0x203032,
            parallax: 0.32,
            fogDensity: 0.013,
            snowLine: 0.1,
            snowAmount: 0.35,
        }));

        this.ridgeMeshes.push(this.addTerrainMesh({
            width: 130,
            depth: 40,
            segmentsX: sx(170),
            segmentsZ: sz(88),
            x: 4,
            y: -4,
            z: -36,
            amplitude: 6,
            scale: 0.045,
            ridgePower: 1.45,
            seed: 7.3,
            rock: 0x253531,
            fog: 0x172626,
            parallax: 0.56,
            fogDensity: 0.018,
            snowLine: 0.9,
            snowAmount: 0.15,
        }));

        this.ledge = this.addTerrainMesh({
            width: 36,
            depth: 32,
            segmentsX: sx(150),
            segmentsZ: sz(130),
            x: 0,
            y: this.tentBase.y,
            z: 0,
            amplitude: 0.9,
            scale: 0.15,
            ridgePower: 1.2,
            seed: 11.4,
            rock: 0x1b2723,
            fog: 0x0e1613,
            fogDensity: 0.015,
            snowLine: 4,
            snowAmount: 0,
            flattenRadius: 7.2,
            flatCenter: [this.tentBase.x, this.tentBase.z],
            lanternPower: 2.6,
        });
    }

    buildClouds() {
        this.cloudGroup = new THREE.Group();
        this.cloudPlanes = [];

        const textures = [
            createMistTexture(1, 192),
            createMistTexture(2, 192),
            createMistTexture(3, 192),
        ];
        this.cloudTextures = textures;

        const density = cloudDensity();
        const layers = [
            { zMin: -22, zMax: -12, count: 6, parallax: 1.1, opacity: 0.14, size: [7, 15], xSpread: 18, yMin: 1.5, yMax: 10 },
            { zMin: -10, zMax: -3, count: 6, parallax: 3.6, opacity: 0.18, size: [6.5, 14], xSpread: 16, yMin: 0.4, yMax: 8.5 },
            { zMin: -1.5, zMax: 3, count: 4, parallax: 7.2, opacity: 0.2, size: [6, 13], xSpread: 14, yMin: 0.6, yMax: 6.5 },
        ];
        const tints = [0xbfd0cf, 0xd6cfc4, 0xaec4c4, 0xd9d2c6];

        let index = 0;
        for (const layer of layers) {
            const count = Math.max(2, Math.round(layer.count * density));

            for (let i = 0; i < count; i += 1) {
                const material = new THREE.MeshBasicMaterial({
                    map: textures[index % textures.length],
                    transparent: true,
                    opacity: layer.opacity,
                    depthWrite: false,
                    fog: false,
                    side: THREE.DoubleSide,
                    color: tints[(index + i) % tints.length],
                });

                const width = layer.size[0] + (((index * 37) % 100) / 100) * (layer.size[1] - layer.size[0]);
                const mesh = new THREE.Mesh(new THREE.PlaneGeometry(1, 1), material);
                mesh.scale.set(width, width * 0.5, 1);

                const side = i % 2 === 0 ? -1 : 1;
                const x = ((i / Math.max(1, count - 1)) - 0.5) * 2 * layer.xSpread + side * 2.5;
                const y = layer.yMin + (((index * 53) % 100) / 100) * (layer.yMax - layer.yMin);
                const z = layer.zMin + (((i * 41) % 100) / 100) * (layer.zMax - layer.zMin);

                mesh.position.set(x, y, z);
                mesh.userData = {
                    baseX: x,
                    baseY: y,
                    baseZ: z,
                    baseScaleX: width,
                    baseScaleY: width * 0.5,
                    rotation: ((((index * 29) % 100) - 50) / 100) * 0.18,
                    driftSpeed: 0.05 + (((i * 13) % 10) / 100) * 0.11,
                    driftPhase: index * 1.37,
                    driftAmp: 0.2 + (((i * 7) % 10) / 100) * 0.28,
                    parallaxSide: side,
                    parallaxStrength: layer.parallax * (0.75 + (((i * 17) % 50) / 100) * 0.6),
                    baseOpacity: layer.opacity * (0.85 + (((i * 23) % 30) / 100) * 0.45),
                };
                material.opacity = mesh.userData.baseOpacity;

                this.cloudPlanes.push(mesh);
                this.cloudGroup.add(mesh);
                index += 1;
            }
        }

        this.scene.add(this.cloudGroup);
    }

    buildMist() {
        const count = this.mobile ? 60 : 170;
        const positions = new Float32Array(count * 3);
        const speeds = new Float32Array(count);
        const phases = new Float32Array(count);
        const random = mulberry32(4242);

        for (let i = 0; i < count; i += 1) {
            positions[i * 3] = (random() - 0.5) * 22;
            positions[i * 3 + 1] = -1.5 + random() * 8.5;
            positions[i * 3 + 2] = -8 + random() * 12;
            speeds[i] = 0.04 + random() * 0.1;
            phases[i] = random() * Math.PI * 2;
        }

        const geometry = new THREE.BufferGeometry();
        geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));

        this.mistTexture = createRadialSpriteTexture(64);
        const material = new THREE.PointsMaterial({
            map: this.mistTexture,
            color: 0xc8d6d4,
            size: this.mobile ? 0.14 : 0.11,
            sizeAttenuation: true,
            transparent: true,
            opacity: 0.4,
            depthWrite: false,
            blending: THREE.NormalBlending,
            fog: false,
        });

        this.mist = new THREE.Points(geometry, material);
        this.mist.userData = { speeds, phases, count };
        this.mist.frustumCulled = false;
        this.scene.add(this.mist);
    }

    buildEmbers() {
        const count = this.mobile ? 10 : 26;
        const positions = new Float32Array(count * 3);
        const speeds = new Float32Array(count);
        const phases = new Float32Array(count);
        const random = mulberry32(9917);

        for (let i = 0; i < count; i += 1) {
            positions[i * 3] = this.tentBase.x + (random() - 0.5) * 2.4;
            positions[i * 3 + 1] = this.tentBase.y + 0.2 + random() * 1.6;
            positions[i * 3 + 2] = this.tentBase.z + 0.2 + (random() - 0.5) * 2.2;
            speeds[i] = 0.12 + random() * 0.22;
            phases[i] = random() * Math.PI * 2;
        }

        const geometry = new THREE.BufferGeometry();
        geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));

        this.emberTexture = createRadialSpriteTexture(48, 'rgba(255,214,150,0.95)');
        const material = new THREE.PointsMaterial({
            map: this.emberTexture,
            color: 0xffb066,
            size: this.mobile ? 0.09 : 0.075,
            sizeAttenuation: true,
            transparent: true,
            opacity: 0.8,
            depthWrite: false,
            blending: THREE.AdditiveBlending,
            fog: false,
        });

        this.embers = new THREE.Points(geometry, material);
        this.embers.userData = { speeds, phases, count };
        this.embers.frustumCulled = false;
        this.scene.add(this.embers);
    }

    buildTent() {
        this.tent = createGeodesicTent();
        this.tent.position.copy(this.tentBase);
        this.tent.scale.setScalar(this.mobile ? 1.05 : 1.26);
        this.tent.rotation.y = -0.34;
        this.scene.add(this.tent);

        this.lanternLight = this.tent.getObjectByName('lantern-light') ?? null;
    }

    setScrollProgress(progress) {
        this.scrollProgress = Math.min(1, Math.max(0, progress));
        const altitude = Math.round(2480 - this.scrollProgress * 1240);
        this.options.onAltitude?.(altitude);
    }

    resize() {
        if (!this.renderer || !this.camera) return;

        const width = this.container.clientWidth;
        const height = Math.max(1, this.container.clientHeight);

        this.camera.aspect = width / height;
        this.camera.updateProjectionMatrix();
        this.renderer.setSize(width, height, false);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, pixelRatioCap()));
    }

    startLoop() {
        if (this.rafId || this.disposed || !this.renderer) return;

        const tick = () => {
            if (this.disposed) return;
            this.rafId = requestAnimationFrame(tick);

            if (!this.visible || this.guards?.isContextLost()) {
                cancelAnimationFrame(this.rafId);
                this.rafId = null;
                return;
            }

            const elapsed = (performance.now() - this.startTime) / 1000;
            const dt = Math.min(0.05, Math.max(0, elapsed - this.lastElapsed));
            this.lastElapsed = elapsed;
            const p = this.scrollProgress;

            if (!this.reducedMotion) {
                if (this.skyMaterial) this.skyMaterial.uniforms.uTime.value = elapsed;
                for (const material of this.terrainMaterials) {
                    material.uniforms.uTime.value = elapsed;
                }

                const lookX = this.mobile ? 0.3 : 0.85;
                const targetX = this.pointer.x * 0.62;
                const targetY = 2.65 - p * 1.3 + this.pointer.y * 0.26;
                const targetZ = this.mobile ? 14.8 - p * 2.65 : 11.6 - p * 2.65;

                this.camera.position.x += (targetX - this.camera.position.x) * 0.042;
                this.camera.position.y += (targetY - this.camera.position.y) * 0.052;
                this.camera.position.z += (targetZ - this.camera.position.z) * 0.052;

                const lookAt = new THREE.Vector3(
                    lookX + this.pointer.x * 0.16,
                    1.12 - p * 0.44 + this.pointer.y * 0.1,
                    0
                );
                this.lookTarget.lerp(lookAt, 0.05);
                this.camera.lookAt(this.lookTarget);

                for (const cloud of this.cloudPlanes) {
                    const data = cloud.userData;
                    const parting = p * data.parallaxStrength * data.parallaxSide;
                    const driftScale = this.mobile ? 0.5 : 1;
                    const drift = Math.sin(elapsed * data.driftSpeed + data.driftPhase) * data.driftAmp * driftScale;

                    cloud.position.x = data.baseX + parting + drift;
                    cloud.position.y =
                        data.baseY +
                        Math.cos(elapsed * data.driftSpeed * 0.7 + data.driftPhase) * 0.12 * driftScale +
                        p * 1.4;
                    cloud.position.z = data.baseZ;

                    const scale = 1 + p * 0.24;
                    cloud.scale.set(data.baseScaleX * scale, data.baseScaleY * scale, 1);
                    cloud.material.opacity = Math.max(0.015, data.baseOpacity * (1 - p * 0.9));

                    cloud.quaternion.copy(this.camera.quaternion);
                    cloud.rotateZ(data.rotation);
                }

                if (this.mist) {
                    const attr = this.mist.geometry.getAttribute('position');
                    const { speeds, phases, count } = this.mist.userData;
                    const arr = attr.array;

                    for (let i = 0; i < count; i += 1) {
                        const o = i * 3;
                        arr[o + 1] += speeds[i] * dt;
                        arr[o] += Math.sin(elapsed * 0.24 + phases[i]) * 0.0024;

                        if (arr[o + 1] > 7.5) {
                            arr[o + 1] = -2.0;
                            arr[o] = Math.sin(phases[i] * 12.9) * 11;
                        }
                    }
                    attr.needsUpdate = true;
                    this.mist.position.x = this.pointer.x * 0.35;
                    this.mist.position.y = this.pointer.y * 0.1 - p * 0.45;
                }

                if (this.embers) {
                    const attr = this.embers.geometry.getAttribute('position');
                    const { speeds, phases, count } = this.embers.userData;
                    const arr = attr.array;

                    for (let i = 0; i < count; i += 1) {
                        const o = i * 3;
                        arr[o + 1] += speeds[i] * dt;
                        arr[o] += Math.sin(elapsed * 1.1 + phases[i]) * 0.0016;
                        arr[o + 2] += Math.cos(elapsed * 0.8 + phases[i]) * 0.0012;

                        if (arr[o + 1] > this.tentBase.y + 2.4) {
                            arr[o + 1] = this.tentBase.y + 0.15;
                            arr[o] = this.tentBase.x + Math.sin(phases[i] * 7.3) * 1.1;
                            arr[o + 2] = this.tentBase.z + 0.2 + Math.cos(phases[i] * 5.1) * 1.0;
                        }
                    }
                    attr.needsUpdate = true;
                }

                this.tent.rotation.y = -0.34 + Math.sin(elapsed * 0.2) * 0.045 + this.pointer.x * 0.1;

                if (this.lanternLight) {
                    const flicker = 6.2 + Math.sin(elapsed * 2.3) * 0.45 + Math.sin(elapsed * 5.9) * 0.18;
                    this.lanternLight.intensity = flicker;
                    this.ledge.material.uniforms.uLanternPower.value = flicker * 0.55;
                }

                for (const ridge of this.ridgeMeshes) {
                    ridge.position.x = ridge.userData.baseX + this.pointer.x * ridge.userData.parallax;
                }
            }

            this.renderer.render(this.scene, this.camera);
        };

        this.rafId = requestAnimationFrame(tick);
    }

    dispose() {
        this.disposed = true;
        if (this.rafId) cancelAnimationFrame(this.rafId);

        window.removeEventListener('resize', this.resizeHandler);
        window.removeEventListener('pointermove', this.pointerHandler);
        this.observer?.disconnect();

        this.scene?.traverse((object) => {
            object.geometry?.dispose?.();
            if (object.material) {
                const materials = Array.isArray(object.material) ? object.material : [object.material];
                materials.forEach((material) => {
                    material.map?.dispose?.();
                    material.dispose?.();
                });
            }
        });

        this.renderer?.dispose();
        this.guards?.cleanup();
        this.container.innerHTML = '';
    }
}
