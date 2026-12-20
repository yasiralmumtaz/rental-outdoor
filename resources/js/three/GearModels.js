import * as THREE from 'three';

function clamp01(value) {
    return Math.min(1, Math.max(0, value));
}

function smoothstep(edge0, edge1, value) {
    const t = clamp01((value - edge0) / (edge1 - edge0));
    return t * t * (3 - 2 * t);
}

function createSeededRandom(seed = 1) {
    let state = seed >>> 0;

    return () => {
        state = (Math.imul(state, 1664525) + 1013904223) >>> 0;
        return state / 4294967296;
    };
}

const TENT_HALF = 1.1;
const TENT_PEAK = 1.35;
const TENT_SKIRT_T = 0.15;
const TENT_DOOR_BOTTOM = 0.3;
const TENT_DOOR_TOP = 1.0;
const TENT_DOOR_MAX_HALF_ANGLE = 0.33;
const TENT_TIE_V = 0.5;

function tentCornerRidge(theta) {
    const corners = [-Math.PI * 0.75, -Math.PI * 0.25, Math.PI * 0.25, Math.PI * 0.75];
    let nearest = Math.PI;

    for (const corner of corners) {
        let delta = Math.abs(theta - corner);
        delta = Math.min(delta, Math.PI * 2 - delta);
        nearest = Math.min(nearest, delta);
    }

    return Math.exp(-Math.pow(nearest / 0.15, 2));
}

function tentDomePoint(theta, t, radialOffset = 0) {
    const clampedT = clamp01(t);
    const profile = Math.pow(Math.max(0, Math.cos(clampedT * Math.PI * 0.5)), 0.74);
    const squareFactor = 1 / Math.max(Math.abs(Math.cos(theta)), Math.abs(Math.sin(theta)));
    const baseFlare = 1 - smoothstep(0.01, 0.3, clampedT);
    const crownSquare = 0.24 * smoothstep(0.74, 0.98, clampedT);
    const squareness = Math.min(0.66, 0.3 + 0.7 * baseFlare + crownSquare);
    const ridge = tentCornerRidge(theta);
    const seamBulge = 0.062 * ridge * Math.sin(Math.PI * clampedT) * (0.75 + 0.25 * clampedT);
    const panelPuff = 0.02 * Math.pow(1 - ridge, 2) * Math.sin(Math.PI * clampedT);
    const radius = Math.max(
        0.0001,
        TENT_HALF * profile * ((1 - squareness) + squareness * squareFactor) +
            seamBulge +
            panelPuff +
            radialOffset
    );

    return new THREE.Vector3(Math.sin(theta) * radius, TENT_PEAK * clampedT, Math.cos(theta) * radius);
}

function tentDoorArchHalfAngle(y) {
    const s = clamp01((y - TENT_DOOR_BOTTOM) / (TENT_DOOR_TOP - TENT_DOOR_BOTTOM));
    const arch = Math.pow(Math.max(0, 1 - Math.pow(s, 1.7)), 0.58);
    const flatThreshold = 1 + 0.06 * Math.exp(-Math.pow(s / 0.14, 2));

    return TENT_DOOR_MAX_HALF_ANGLE * arch * flatThreshold;
}

function tentDoorPoint(side, y, radialOffset = 0) {
    const halfAngle = Math.max(0.0001, tentDoorArchHalfAngle(y));

    return tentDomePoint(side * halfAngle, y / TENT_PEAK, radialOffset);
}

function tentDoorArchCurve(radialOffset) {
    const points = [];
    const samples = 22;

    for (let i = 0; i <= samples; i += 1) {
        const y = TENT_DOOR_BOTTOM + (TENT_DOOR_TOP - TENT_DOOR_BOTTOM) * (i / samples);
        points.push(tentDoorPoint(-1, y, radialOffset));
    }

    points.push(tentDomePoint(0, TENT_DOOR_TOP / TENT_PEAK, radialOffset));

    for (let i = samples; i >= 0; i -= 1) {
        const y = TENT_DOOR_BOTTOM + (TENT_DOOR_TOP - TENT_DOOR_BOTTOM) * (i / samples);
        points.push(tentDoorPoint(1, y, radialOffset));
    }

    return new THREE.CatmullRomCurve3(points, false, 'centripetal', 0.5);
}

function tentThresholdCurve(radialOffset) {
    const points = [];
    const halfAngle = tentDoorArchHalfAngle(TENT_DOOR_BOTTOM);

    for (let i = 0; i <= 24; i += 1) {
        const theta = -halfAngle + (halfAngle * 2 * i) / 24;
        points.push(tentDomePoint(theta, TENT_DOOR_BOTTOM / TENT_PEAK, radialOffset));
    }

    return new THREE.CatmullRomCurve3(points, false, 'centripetal', 0.5);
}

function createCanopyMap(size = 512) {
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');

    const gradient = ctx.createLinearGradient(0, 0, 0, size);
    gradient.addColorStop(0, '#ff9a00');
    gradient.addColorStop(0.55, '#f59e0b');
    gradient.addColorStop(1, '#d97706');
    ctx.fillStyle = gradient;
    ctx.fillRect(0, 0, size, size);

    for (let i = 0; i <= size; i += 8) {
        const strong = i % 32 === 0;
        ctx.strokeStyle = strong ? 'rgba(255, 224, 168, 0.11)' : 'rgba(255, 220, 160, 0.055)';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(i, 0);
        ctx.lineTo(i, size);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(0, i);
        ctx.lineTo(size, i);
        ctx.stroke();
    }

    for (const x of [size * 0.25, size * 0.75]) {
        ctx.strokeStyle = 'rgba(108, 48, 0, 0.25)';
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.moveTo(x, 0);
        ctx.lineTo(x, size);
        ctx.stroke();
        ctx.strokeStyle = 'rgba(255, 226, 170, 0.16)';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(x + 2.5, 0);
        ctx.lineTo(x + 2.5, size);
        ctx.stroke();
    }

    const random = createSeededRandom(17);
    ctx.lineCap = 'round';

    for (let i = 0; i < 64; i += 1) {
        const x0 = random() * size;
        const y0 = size * (0.1 + random() * 0.85);
        const length = size * (0.03 + random() * 0.1);
        const angle = (random() - 0.5) * 1.7 + (random() < 0.5 ? -0.62 : 0.62);
        ctx.strokeStyle = random() < 0.5 ? 'rgba(112, 48, 0, 0.11)' : 'rgba(255, 228, 174, 0.1)';
        ctx.lineWidth = 0.7 + random() * 1.1;
        ctx.beginPath();
        ctx.moveTo(x0, y0);
        ctx.quadraticCurveTo(
            x0 + Math.cos(angle) * length * 0.5 + (random() - 0.5) * 12,
            y0 + Math.sin(angle) * length * 0.5 + (random() - 0.5) * 9,
            x0 + Math.cos(angle) * length,
            y0 + Math.sin(angle) * length
        );
        ctx.stroke();
    }

    const texture = new THREE.CanvasTexture(canvas);
    texture.wrapS = THREE.RepeatWrapping;
    texture.wrapT = THREE.ClampToEdgeWrapping;
    texture.colorSpace = THREE.SRGBColorSpace;
    texture.anisotropy = 4;

    return texture;
}

function createCanopyDetailMap(size = 512) {
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');

    ctx.fillStyle = '#c8c8c8';
    ctx.fillRect(0, 0, size, size);

    for (let i = 0; i <= size; i += 8) {
        const strong = i % 32 === 0;
        ctx.fillStyle = strong ? 'rgba(255,255,255,0.18)' : 'rgba(40,40,40,0.1)';
        ctx.fillRect(i, 0, 1, size);
        ctx.fillRect(0, i, size, 1);
    }

    for (const x of [size * 0.25, size * 0.75]) {
        ctx.fillStyle = 'rgba(52, 52, 52, 0.34)';
        ctx.fillRect(x - 3, 0, 6, size);
        ctx.fillStyle = 'rgba(255, 255, 255, 0.22)';
        ctx.fillRect(x + 3.5, 0, 2, size);
    }

    const random = createSeededRandom(29);
    ctx.lineCap = 'round';

    for (let i = 0; i < 150; i += 1) {
        const x0 = random() * size;
        const y0 = random() * size;
        const length = size * (0.025 + random() * 0.11);
        const angle = random() * Math.PI;
        ctx.strokeStyle = random() < 0.55 ? 'rgba(255,255,255,0.3)' : 'rgba(20,20,20,0.32)';
        ctx.lineWidth = 0.9 + random() * 2;
        ctx.beginPath();
        ctx.moveTo(x0, y0);
        ctx.quadraticCurveTo(
            x0 + Math.cos(angle) * length * 0.5 + (random() - 0.5) * 14,
            y0 + Math.sin(angle) * length * 0.5 + (random() - 0.5) * 10,
            x0 + Math.cos(angle) * length,
            y0 + Math.sin(angle) * length
        );
        ctx.stroke();
    }

    const texture = new THREE.CanvasTexture(canvas);
    texture.wrapS = THREE.RepeatWrapping;
    texture.wrapT = THREE.ClampToEdgeWrapping;
    texture.anisotropy = 4;

    return texture;
}

function createTarpTextures(size = 256) {
    const colorCanvas = document.createElement('canvas');
    colorCanvas.width = size;
    colorCanvas.height = size;
    const colorCtx = colorCanvas.getContext('2d');
    colorCtx.fillStyle = '#17191c';
    colorCtx.fillRect(0, 0, size, size);

    const bumpCanvas = document.createElement('canvas');
    bumpCanvas.width = size;
    bumpCanvas.height = size;
    const bumpCtx = bumpCanvas.getContext('2d');
    bumpCtx.fillStyle = '#808080';
    bumpCtx.fillRect(0, 0, size, size);

    const random = createSeededRandom(42);
    colorCtx.lineCap = 'round';
    bumpCtx.lineCap = 'round';

    for (let i = 0; i < 110; i += 1) {
        const segments = 2 + Math.floor(random() * 3);
        let x = random() * size;
        let y = random() * size;
        const points = [[x, y]];

        for (let s = 0; s < segments; s += 1) {
            x += (random() - 0.5) * size * 0.34;
            y += (random() - 0.5) * size * 0.42;
            points.push([x, y]);
        }

        const highlight = random() < 0.62;
        const colorStroke = highlight ? 'rgba(148, 162, 182, 0.28)' : 'rgba(0, 0, 0, 0.42)';
        const bumpStroke = highlight ? 'rgba(255, 255, 255, 0.72)' : 'rgba(0, 0, 0, 0.62)';
        const colorWidth = 0.8 + random() * 1.4;
        const bumpWidth = 1 + random() * 2.6;

        for (const shift of [-size, 0, size]) {
            colorCtx.strokeStyle = colorStroke;
            colorCtx.lineWidth = colorWidth;
            colorCtx.beginPath();
            colorCtx.moveTo(points[0][0] + shift, points[0][1]);
            for (let p = 1; p < points.length; p += 1) {
                colorCtx.lineTo(points[p][0] + shift, points[p][1]);
            }
            colorCtx.stroke();

            bumpCtx.strokeStyle = bumpStroke;
            bumpCtx.lineWidth = bumpWidth;
            bumpCtx.beginPath();
            bumpCtx.moveTo(points[0][0] + shift, points[0][1]);
            for (let p = 1; p < points.length; p += 1) {
                bumpCtx.lineTo(points[p][0] + shift, points[p][1]);
            }
            bumpCtx.stroke();
        }
    }

    for (let i = 0; i < 14; i += 1) {
        const y = random() * size;
        const angle = (random() - 0.5) * 0.8;
        colorCtx.strokeStyle = 'rgba(156, 170, 190, 0.09)';
        colorCtx.lineWidth = 4 + random() * 7;
        colorCtx.beginPath();
        colorCtx.moveTo(-10, y);
        colorCtx.lineTo(size + 10, y + Math.tan(angle) * size);
        colorCtx.stroke();
    }

    const map = new THREE.CanvasTexture(colorCanvas);
    map.wrapS = THREE.RepeatWrapping;
    map.wrapT = THREE.ClampToEdgeWrapping;
    map.colorSpace = THREE.SRGBColorSpace;
    map.anisotropy = 4;

    const bumpMap = new THREE.CanvasTexture(bumpCanvas);
    bumpMap.wrapS = THREE.RepeatWrapping;
    bumpMap.wrapT = THREE.ClampToEdgeWrapping;
    bumpMap.anisotropy = 4;

    return { map, bumpMap };
}

function createMosquitoMap(size = 128) {
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');

    ctx.fillStyle = '#4a4d52';
    ctx.fillRect(0, 0, size, size);

    for (let i = 0; i <= size; i += 8) {
        ctx.fillStyle = i % 32 === 0 ? 'rgba(12, 14, 17, 0.9)' : 'rgba(16, 18, 22, 0.76)';
        ctx.fillRect(i, 0, 1.5, size);
        ctx.fillRect(0, i, size, 1.5);
    }

    const texture = new THREE.CanvasTexture(canvas);
    texture.wrapS = THREE.RepeatWrapping;
    texture.wrapT = THREE.RepeatWrapping;
    texture.colorSpace = THREE.SRGBColorSpace;
    texture.anisotropy = 2;

    return texture;
}

function createLanternGlowTexture(size = 128) {
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');
    const gradient = ctx.createRadialGradient(size / 2, size / 2, 0, size / 2, size / 2, size / 2);

    gradient.addColorStop(0, 'rgba(255, 194, 112, 0.9)');
    gradient.addColorStop(0.16, 'rgba(255, 154, 64, 0.62)');
    gradient.addColorStop(0.34, 'rgba(255, 128, 36, 0.34)');
    gradient.addColorStop(0.55, 'rgba(255, 108, 20, 0.14)');
    gradient.addColorStop(0.76, 'rgba(255, 96, 12, 0.04)');
    gradient.addColorStop(1, 'rgba(255, 90, 10, 0)');
    ctx.fillStyle = gradient;
    ctx.fillRect(0, 0, size, size);

    const texture = new THREE.CanvasTexture(canvas);
    texture.colorSpace = THREE.SRGBColorSpace;

    return texture;
}

function tentBuildCanopyGeometry() {
    const thetaSegments = 112;
    const tSegments = 38;
    const tStart = TENT_SKIRT_T;
    const tMax = 0.986;
    const columns = thetaSegments + 1;
    const positions = [];
    const uvs = [];
    const indices = [];

    for (let j = 0; j <= tSegments; j += 1) {
        const t = tStart + (tMax - tStart) * (j / tSegments);

        for (let i = 0; i <= thetaSegments; i += 1) {
            const theta = -Math.PI + (Math.PI * 2 * i) / thetaSegments;
            const point = tentDomePoint(theta, t, 0);
            positions.push(point.x, point.y, point.z);
            uvs.push((i / thetaSegments) * 2, (t - tStart) / (1 - tStart));
        }
    }

    for (let j = 0; j < tSegments; j += 1) {
        const tMid = tStart + (tMax - tStart) * ((j + 0.5) / tSegments);
        const yMid = TENT_PEAK * tMid;

        for (let i = 0; i < thetaSegments; i += 1) {
            const thetaMid = -Math.PI + (Math.PI * 2 * (i + 0.5)) / thetaSegments;
            const insideDoor =
                yMid > TENT_DOOR_BOTTOM &&
                yMid < TENT_DOOR_TOP &&
                Math.abs(thetaMid) < tentDoorArchHalfAngle(yMid);

            if (insideDoor) continue;

            const a = j * columns + i;
            const b = a + 1;
            const c = (j + 1) * columns + i;
            const d = c + 1;
            indices.push(a, b, c, b, d, c);
        }
    }

    const apexIndex = positions.length / 3;
    positions.push(0, TENT_PEAK, 0);
    uvs.push(0.5, 1);

    for (let i = 0; i < thetaSegments; i += 1) {
        const a = tSegments * columns + i;
        const b = a + 1;
        indices.push(a, b, apexIndex);
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    geometry.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    geometry.setIndex(indices);
    geometry.computeVertexNormals();
    geometry.computeBoundingSphere();

    return geometry;
}

function tentBuildSkirtGeometry() {
    const thetaSegments = 88;
    const tSegments = 6;
    const columns = thetaSegments + 1;
    const positions = [];
    const uvs = [];
    const indices = [];

    for (let j = 0; j <= tSegments; j += 1) {
        const ratio = j / tSegments;
        const t = TENT_SKIRT_T * ratio;

        for (let i = 0; i <= thetaSegments; i += 1) {
            const theta = -Math.PI + (Math.PI * 2 * i) / thetaSegments;
            const hemWave = 0.006 * Math.sin(theta * 5 + 0.4) * Math.pow(1 - ratio, 2);
            const point = tentDomePoint(theta, t, 0.012 + hemWave);
            positions.push(point.x, point.y, point.z);
            uvs.push((i / thetaSegments) * 3, ratio);
        }
    }

    for (let j = 0; j < tSegments; j += 1) {
        for (let i = 0; i < thetaSegments; i += 1) {
            const a = j * columns + i;
            const b = a + 1;
            const c = (j + 1) * columns + i;
            const d = c + 1;
            indices.push(a, b, c, b, d, c);
        }
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    geometry.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    geometry.setIndex(indices);
    geometry.computeVertexNormals();
    geometry.computeBoundingSphere();

    return geometry;
}

function tentBuildDoorMeshGeometry() {
    const columns = 24;
    const rows = 18;
    const topY = TENT_DOOR_TOP - 0.004;
    const positions = [];
    const uvs = [];
    const indices = [];

    for (let j = 0; j <= rows; j += 1) {
        const v = j / rows;
        const y = TENT_DOOR_BOTTOM + (topY - TENT_DOOR_BOTTOM) * v;
        const halfAngle = Math.max(0.0001, tentDoorArchHalfAngle(y));

        for (let i = 0; i <= columns; i += 1) {
            const u = i / columns;
            const theta = (-1 + 2 * u) * halfAngle;
            const point = tentDomePoint(theta, y / TENT_PEAK, -0.035);
            positions.push(point.x, point.y, point.z);
            uvs.push(u * 1.9, v * 1.4);
        }
    }

    const width = columns + 1;

    for (let j = 0; j < rows; j += 1) {
        for (let i = 0; i < columns; i += 1) {
            const a = j * width + i;
            const b = a + 1;
            const c = (j + 1) * width + i;
            const d = c + 1;
            indices.push(a, b, c, b, d, c);
        }
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    geometry.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    geometry.setIndex(indices);
    geometry.computeVertexNormals();
    geometry.computeBoundingSphere();

    return geometry;
}

function tentBuildDoorTapeGeometry(side) {
    const columns = 4;
    const rows = 26;
    const positions = [];
    const uvs = [];
    const indices = [];

    for (let j = 0; j <= rows; j += 1) {
        const v = j / rows;
        const y = TENT_DOOR_BOTTOM - 0.015 + (TENT_DOOR_TOP - TENT_DOOR_BOTTOM + 0.018) * v;
        const halfAngle = Math.max(0.0001, tentDoorArchHalfAngle(y));
        const taper = 0.55 + 0.45 * Math.sin(Math.PI * Math.min(1, v * 1.12));

        for (let i = 0; i <= columns; i += 1) {
            const u = i / columns;
            const offset = (1 - u) * 0.065 * taper - u * 0.025;
            const theta = side * (halfAngle + offset);
            const point = tentDomePoint(theta, y / TENT_PEAK, 0.011 + 0.002 * (1 - u));
            positions.push(point.x, point.y, point.z);
            uvs.push(u, v);
        }
    }

    const width = columns + 1;

    for (let j = 0; j < rows; j += 1) {
        for (let i = 0; i < columns; i += 1) {
            const a = j * width + i;
            const b = a + 1;
            const c = (j + 1) * width + i;
            const d = c + 1;
            indices.push(a, b, c, b, d, c);
        }
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    geometry.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    geometry.setIndex(indices);
    geometry.computeVertexNormals();
    geometry.computeBoundingSphere();

    return geometry;
}

function tentBuildBandGeometry() {
    const columns = 34;
    const rows = 3;
    const positions = [];
    const uvs = [];
    const indices = [];
    const maxTheta = 0.46;
    const yBottom = 0.216;
    const yTop = 0.294;

    for (let j = 0; j <= rows; j += 1) {
        const v = j / rows;
        const y = yBottom + (yTop - yBottom) * v;

        for (let i = 0; i <= columns; i += 1) {
            const u = i / columns;
            const theta = -maxTheta + maxTheta * 2 * u;
            const point = tentDomePoint(theta, y / TENT_PEAK, 0.01);
            positions.push(point.x, point.y, point.z);
            uvs.push(u, v);
        }
    }

    const width = columns + 1;

    for (let j = 0; j < rows; j += 1) {
        for (let i = 0; i < columns; i += 1) {
            const a = j * width + i;
            const b = a + 1;
            const c = (j + 1) * width + i;
            const d = c + 1;
            indices.push(a, b, c, b, d, c);
        }
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    geometry.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    geometry.setIndex(indices);
    geometry.computeVertexNormals();
    geometry.computeBoundingSphere();

    return geometry;
}

function tentFlapPoint(side, v, u, radialBoost = 0) {
    const clampedV = clamp01(v);
    const y = TENT_DOOR_BOTTOM + (TENT_DOOR_TOP - TENT_DOOR_BOTTOM - 0.02) * clampedV;
    const halfAngle = Math.max(0.0001, tentDoorArchHalfAngle(y));
    const tieBand = Math.exp(-Math.pow((clampedV - TENT_TIE_V) / 0.1, 2));
    const gathered = 1 - 0.18 * tieBand;
    const width = (0.075 + 0.25 * Math.pow(Math.sin(Math.PI * clampedV), 0.85)) * gathered;
    const theta = side * (halfAngle + 0.012 + width * u);
    const fold = 0.017 * Math.sin(u * Math.PI * 4 + clampedV * 6.4) * Math.sin(Math.PI * u) * tieBand;
    const ripple = 0.008 * Math.sin(clampedV * Math.PI * 7) * Math.sin(Math.PI * u);
    const radialOffset = 0.014 + 0.02 * u + fold + ripple + radialBoost;

    return tentDomePoint(theta, y / TENT_PEAK, radialOffset);
}

function tentBuildFlapGeometry(side) {
    const columns = 8;
    const rows = 24;
    const positions = [];
    const uvs = [];
    const indices = [];

    for (let j = 0; j <= rows; j += 1) {
        const v = j / rows;

        for (let i = 0; i <= columns; i += 1) {
            const u = i / columns;
            const point = tentFlapPoint(side, v, u);
            positions.push(point.x, point.y, point.z);
            uvs.push(0.02 + u * 0.2, 0.2 + v * 0.55);
        }
    }

    const width = columns + 1;

    for (let j = 0; j < rows; j += 1) {
        for (let i = 0; i < columns; i += 1) {
            const a = j * width + i;
            const b = a + 1;
            const c = (j + 1) * width + i;
            const d = c + 1;
            indices.push(a, b, c, b, d, c);
        }
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
    geometry.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
    geometry.setIndex(indices);
    geometry.computeVertexNormals();
    geometry.computeBoundingSphere();

    return geometry;
}

function tentFlapTrimCurve(side) {
    const points = [];

    for (let i = 0; i <= 18; i += 1) {
        points.push(tentFlapPoint(side, i / 18, 1, 0.004));
    }

    return new THREE.CatmullRomCurve3(points, false, 'centripetal', 0.5);
}

function tentPoleRadiusOffset(t) {
    return 0.066 + 0.014 * Math.sin(Math.PI * clamp01(t));
}

function tentPoleCurve(thetaCorner) {
    const points = [];
    const samples = [0.012, 0.15, 0.3, 0.45, 0.6, 0.72, 0.82, 0.9, 0.955];

    for (const t of samples) {
        points.push(tentDomePoint(thetaCorner, t, tentPoleRadiusOffset(t)));
    }

    points.push(new THREE.Vector3(0, TENT_PEAK + 0.072, 0));

    for (const t of [...samples].reverse()) {
        points.push(tentDomePoint(thetaCorner + Math.PI, t, tentPoleRadiusOffset(t)));
    }

    return new THREE.CatmullRomCurve3(points, false, 'centripetal', 0.5);
}

export function createGeodesicTent() {
    const group = new THREE.Group();

    const canopyMap = createCanopyMap(512);
    const canopyDetail = createCanopyDetailMap(512);
    const tarpTextures = createTarpTextures(256);
    const mosquitoMap = createMosquitoMap(128);
    const lanternGlowMap = createLanternGlowTexture(128);

    const canopyMaterial = new THREE.MeshPhysicalMaterial({
        map: canopyMap,
        roughnessMap: canopyDetail,
        bumpMap: canopyDetail,
        bumpScale: 0.032,
        roughness: 0.84,
        metalness: 0.0,
        sheen: 0.18,
        sheenRoughness: 0.85,
        sheenColor: new THREE.Color(0xffc35a),
        emissive: new THREE.Color(0x9e4300),
        emissiveIntensity: 0.28,
        side: THREE.DoubleSide,
    });

    const flapMaterial = canopyMaterial.clone();
    flapMaterial.color = new THREE.Color(0xe8c39a);
    flapMaterial.roughness = 0.88;
    flapMaterial.sheen = 0.08;
    flapMaterial.emissive = new THREE.Color(0xd96100);
    flapMaterial.emissiveIntensity = 0.2;

    const tapeMaterial = new THREE.MeshStandardMaterial({
        color: 0xb96208,
        roughness: 0.74,
        metalness: 0.0,
        bumpMap: canopyDetail,
        bumpScale: 0.012,
        side: THREE.DoubleSide,
    });

    const bandMaterial = new THREE.MeshStandardMaterial({
        color: 0xff9a00,
        roughness: 0.62,
        metalness: 0.0,
        emissive: new THREE.Color(0x6b2f00),
        emissiveIntensity: 0.16,
        side: THREE.DoubleSide,
    });

    const lipMaterial = new THREE.MeshStandardMaterial({
        color: 0xffa51a,
        roughness: 0.52,
        metalness: 0.0,
        emissive: new THREE.Color(0x6b2f00),
        emissiveIntensity: 0.14,
    });

    const tarpMaterial = new THREE.MeshPhysicalMaterial({
        map: tarpTextures.map,
        bumpMap: tarpTextures.bumpMap,
        bumpScale: 0.045,
        roughness: 0.25,
        metalness: 0.04,
        clearcoat: 0.72,
        clearcoatRoughness: 0.18,
        emissive: new THREE.Color(0x0d1116),
        emissiveIntensity: 0.45,
        side: THREE.DoubleSide,
    });

    const poleMaterial = new THREE.MeshStandardMaterial({
        color: 0x202328,
        roughness: 0.32,
        metalness: 0.25,
    });

    const clipMaterial = new THREE.MeshStandardMaterial({
        color: 0x121416,
        roughness: 0.48,
        metalness: 0.12,
    });

    const trimMaterial = new THREE.MeshStandardMaterial({
        color: 0x24272b,
        roughness: 0.86,
        metalness: 0.0,
    });

    const seamMaterial = new THREE.MeshStandardMaterial({
        color: 0xbd6007,
        roughness: 0.8,
        metalness: 0.0,
    });

    const webbingMaterial = new THREE.MeshStandardMaterial({
        color: 0xff9a00,
        roughness: 0.74,
        metalness: 0.0,
        side: THREE.DoubleSide,
    });

    const zipperMaterial = new THREE.MeshStandardMaterial({
        color: 0xd8d2c4,
        roughness: 0.34,
        metalness: 0.32,
    });

    const floorMaterial = new THREE.MeshStandardMaterial({
        color: 0x23262b,
        roughness: 0.95,
        metalness: 0.0,
    });

    const meshMaterial = new THREE.MeshStandardMaterial({
        map: mosquitoMap,
        color: 0xffffff,
        roughness: 0.9,
        metalness: 0.0,
        transparent: true,
        opacity: 0.58,
        depthWrite: false,
        emissive: new THREE.Color(0x22262b),
        emissiveIntensity: 0.55,
        side: THREE.DoubleSide,
    });

    const elasticMaterial = new THREE.MeshStandardMaterial({
        color: 0x18191b,
        roughness: 0.8,
        metalness: 0.0,
    });

    const canopyMesh = new THREE.Mesh(tentBuildCanopyGeometry(), canopyMaterial);
    group.add(canopyMesh);

    const skirtMesh = new THREE.Mesh(tentBuildSkirtGeometry(), tarpMaterial);
    group.add(skirtMesh);

    const floorMesh = new THREE.Mesh(new THREE.BoxGeometry(2.02, 0.036, 2.02), floorMaterial);
    floorMesh.position.y = 0.028;
    group.add(floorMesh);

    const doorMesh = new THREE.Mesh(tentBuildDoorMeshGeometry(), meshMaterial);
    group.add(doorMesh);

    group.add(new THREE.Mesh(tentBuildDoorTapeGeometry(-1), tapeMaterial));
    group.add(new THREE.Mesh(tentBuildDoorTapeGeometry(1), tapeMaterial));

    const zipper = new THREE.Mesh(
        new THREE.TubeGeometry(tentDoorArchCurve(0.022), 96, 0.009, 8, false),
        zipperMaterial
    );
    group.add(zipper);

    const thresholdLip = new THREE.Mesh(
        new THREE.TubeGeometry(tentThresholdCurve(0.014), 36, 0.015, 10, false),
        lipMaterial
    );
    group.add(thresholdLip);

    const doorBand = new THREE.Mesh(tentBuildBandGeometry(), bandMaterial);
    group.add(doorBand);

    for (const side of [-1, 1]) {
        const flap = new THREE.Mesh(tentBuildFlapGeometry(side), flapMaterial);
        group.add(flap);

        const flapTrim = new THREE.Mesh(
            new THREE.TubeGeometry(tentFlapTrimCurve(side), 48, 0.019, 8, false),
            trimMaterial
        );
        group.add(flapTrim);

        const tiePoint = tentFlapPoint(side, TENT_TIE_V, 0.78, 0.014);

        const tieLoop = new THREE.Mesh(new THREE.TorusGeometry(0.046, 0.0055, 6, 18), elasticMaterial);
        tieLoop.rotation.x = Math.PI / 2;
        tieLoop.position.copy(tiePoint);
        group.add(tieLoop);

        const togglePosition = tiePoint
            .clone()
            .add(new THREE.Vector3(side * 0.062, -0.008, 0.024));

        const toggle = new THREE.Mesh(new THREE.CylinderGeometry(0.011, 0.011, 0.058, 8), elasticMaterial);
        toggle.rotation.z = Math.PI / 2;
        toggle.rotation.y = side * 0.35;
        toggle.position.copy(togglePosition);
        group.add(toggle);

        const cordStart = tiePoint.clone().add(new THREE.Vector3(side * 0.036, -0.002, 0.016));
        const cordVector = togglePosition.clone().sub(cordStart);
        const cord = new THREE.Mesh(
            new THREE.CylinderGeometry(0.003, 0.003, cordVector.length(), 6),
            elasticMaterial
        );
        cord.position.copy(cordStart).add(togglePosition).multiplyScalar(0.5);
        cord.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), cordVector.clone().normalize());
        group.add(cord);
    }

    const seamCorners = [-Math.PI * 0.75, -Math.PI * 0.25, Math.PI * 0.25, Math.PI * 0.75];
    for (const corner of seamCorners) {
        const points = [];

        for (let i = 0; i <= 18; i += 1) {
            const t = TENT_SKIRT_T + 0.01 + (0.985 - TENT_SKIRT_T - 0.01) * (i / 18);
            points.push(tentDomePoint(corner, t, 0.007));
        }

        const seamCurve = new THREE.CatmullRomCurve3(points, false, 'centripetal', 0.5);
        const seam = new THREE.Mesh(
            new THREE.TubeGeometry(seamCurve, 40, 0.0085, 6, false),
            seamMaterial
        );
        group.add(seam);
    }

    for (const poleCorner of [-Math.PI * 0.25, Math.PI * 0.25]) {
        const pole = new THREE.Mesh(
            new THREE.TubeGeometry(tentPoleCurve(poleCorner), 96, 0.016, 10, false),
            poleMaterial
        );
        group.add(pole);
    }

    const clipTs = [0.16, 0.34, 0.52, 0.7, 0.86];
    for (const corner of seamCorners) {
        for (const t of clipTs) {
            const seamPoint = tentDomePoint(corner, t, 0.009);
            const polePoint = tentDomePoint(corner, t, tentPoleRadiusOffset(t));
            const connector = polePoint.clone().sub(seamPoint);
            const connectorLength = connector.length();

            const bar = new THREE.Mesh(
                new THREE.BoxGeometry(connectorLength * 0.95, 0.023, 0.028),
                clipMaterial
            );
            bar.position.copy(seamPoint).addScaledVector(connector, 0.55);
            bar.quaternion.setFromUnitVectors(new THREE.Vector3(1, 0, 0), connector.clone().normalize());
            group.add(bar);

            const tangentT = Math.min(0.975, t + 0.015);
            const tangentPoint = tentDomePoint(corner, tangentT, tentPoleRadiusOffset(tangentT));
            const tangent = tangentPoint.clone().sub(polePoint).normalize();

            const ring = new THREE.Mesh(
                new THREE.TorusGeometry(0.025, 0.0055, 6, 12, Math.PI * 1.55),
                clipMaterial
            );
            ring.position.copy(polePoint);
            ring.quaternion.setFromUnitVectors(new THREE.Vector3(0, 0, 1), tangent);
            ring.rotateZ(Math.PI * 0.22);
            group.add(ring);
        }
    }

    for (const sx of [-1, 1]) {
        for (const sz of [-1, 1]) {
            const outward = new THREE.Vector3(sx, 0, sz).normalize();
            const corner = new THREE.Vector3(sx * TENT_HALF, 0.024, sz * TENT_HALF);

            const tab = new THREE.Mesh(new THREE.BoxGeometry(0.085, 0.012, 0.032), webbingMaterial);
            tab.position.copy(corner).addScaledVector(outward, 0.03);
            tab.rotation.y = Math.atan2(-outward.z, outward.x);
            group.add(tab);

            const loopCenter = corner.clone().addScaledVector(outward, 0.078);
            loopCenter.y = 0.031;
            const stakeLoop = new THREE.Mesh(
                new THREE.TorusGeometry(0.038, 0.0105, 6, 16),
                webbingMaterial
            );
            stakeLoop.position.copy(loopCenter);
            stakeLoop.rotation.x = Math.PI / 2;
            group.add(stakeLoop);
        }
    }

    const lanternPosition = new THREE.Vector3(0, 0.52, 0.18);
    const lanternGroup = new THREE.Group();
    lanternGroup.position.copy(lanternPosition);
    group.add(lanternGroup);

    const lanternGlow = new THREE.Mesh(
        new THREE.CylinderGeometry(0.05, 0.056, 0.1, 14, 1, true),
        new THREE.MeshStandardMaterial({
            color: 0xff9a3c,
            emissive: new THREE.Color(0xff5600),
            emissiveIntensity: 1.15,
            roughness: 0.32,
            side: THREE.DoubleSide,
        })
    );
    lanternGroup.add(lanternGlow);

    const lanternFrameMaterial = new THREE.MeshStandardMaterial({
        color: 0x1b1c1e,
        roughness: 0.62,
        metalness: 0.22,
    });

    const lanternTop = new THREE.Mesh(new THREE.CylinderGeometry(0.038, 0.044, 0.018, 12), lanternFrameMaterial);
    lanternTop.position.y = 0.058;
    lanternGroup.add(lanternTop);

    const lanternBase = new THREE.Mesh(new THREE.CylinderGeometry(0.046, 0.052, 0.02, 12), lanternFrameMaterial);
    lanternBase.position.y = -0.058;
    lanternGroup.add(lanternBase);

    const lanternHandle = new THREE.Mesh(
        new THREE.TorusGeometry(0.032, 0.004, 5, 14, Math.PI),
        lanternFrameMaterial
    );
    lanternHandle.position.y = 0.068;
    lanternGroup.add(lanternHandle);

    const lanternHalo = new THREE.Sprite(
        new THREE.SpriteMaterial({
            map: lanternGlowMap,
            color: 0xff8a32,
            transparent: true,
            opacity: 0.62,
            depthWrite: false,
            blending: THREE.AdditiveBlending,
        })
    );
    lanternHalo.scale.set(0.52, 0.52, 1);
    lanternGroup.add(lanternHalo);

    const lanternLight = new THREE.PointLight(0xffa04a, 6.2, 9, 2);
    lanternLight.name = 'lantern-light';
    lanternGroup.add(lanternLight);

    return group;
}

export function createExpeditionBackpack() {
    const group = new THREE.Group();

    const nylon = new THREE.MeshStandardMaterial({ color: 0x1b3b2e, roughness: 0.88, metalness: 0.03 });
    const trim = new THREE.MeshStandardMaterial({ color: 0x268a52, roughness: 0.75, metalness: 0.05 });
    const strap = new THREE.MeshStandardMaterial({ color: 0x18221e, roughness: 0.95 });

    const body = new THREE.Mesh(new THREE.BoxGeometry(0.9, 1.3, 0.55, 2, 3, 2), nylon);
    body.position.y = 0.75;
    group.add(body);

    const topLid = new THREE.Mesh(new THREE.BoxGeometry(0.94, 0.28, 0.58), trim);
    topLid.position.y = 1.48;
    group.add(topLid);

    const frontPocket = new THREE.Mesh(new THREE.BoxGeometry(0.55, 0.5, 0.18), trim);
    frontPocket.position.set(0, 0.7, 0.35);
    group.add(frontPocket);

    const frame = new THREE.Mesh(new THREE.BoxGeometry(0.7, 1.15, 0.06), strap);
    frame.position.set(0, 0.78, -0.32);
    group.add(frame);

    for (const side of [-1, 1]) {
        const shoulder = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.95, 0.1), strap);
        shoulder.position.set(side * 0.22, 0.85, -0.42);
        shoulder.rotation.x = 0.18;
        group.add(shoulder);

        const hip = new THREE.Mesh(new THREE.BoxGeometry(0.3, 0.14, 0.12), strap);
        hip.position.set(side * 0.32, 0.28, -0.18);
        group.add(hip);
    }

    const buckleMaterial = new THREE.MeshStandardMaterial({
        color: 0xa8b7b0,
        roughness: 0.3,
        metalness: 0.9,
    });
    for (const y of [0.45, 0.95]) {
        const buckle = new THREE.Mesh(new THREE.BoxGeometry(0.2, 0.1, 0.05), buckleMaterial);
        buckle.position.set(0, y, 0.45);
        group.add(buckle);
    }

    return group;
}

export function createCarabiner() {
    const group = new THREE.Group();

    const metal = new THREE.MeshStandardMaterial({
        color: 0x84a9c0,
        roughness: 0.28,
        metalness: 0.92,
    });
    const gate = new THREE.MeshStandardMaterial({
        color: 0x268a52,
        roughness: 0.4,
        metalness: 0.75,
    });

    const curve = new THREE.EllipseCurve(0, 0, 0.45, 0.7, Math.PI * 0.15, Math.PI * 1.85, false, 0);
    const points = curve.getPoints(64).map((p) => new THREE.Vector3(p.x, p.y, 0));
    const path = new THREE.CatmullRomCurve3(points, false);
    const body = new THREE.Mesh(new THREE.TubeGeometry(path, 64, 0.07, 12, false), metal);
    group.add(body);

    const gateBar = new THREE.Mesh(new THREE.CylinderGeometry(0.045, 0.045, 0.7, 10), gate);
    gateBar.position.set(0.32, 0.15, 0);
    gateBar.rotation.z = 0.55;
    group.add(gateBar);

    const screw = new THREE.Mesh(new THREE.CylinderGeometry(0.07, 0.07, 0.14, 12), metal);
    screw.position.set(0.38, 0.32, 0);
    screw.rotation.z = 0.55;
    group.add(screw);

    group.scale.setScalar(1.15);

    return group;
}

export function createTrailCompass() {
    const group = new THREE.Group();

    const brass = new THREE.MeshStandardMaterial({
        color: 0x268a52,
        roughness: 0.35,
        metalness: 0.88,
    });
    const faceMaterial = new THREE.MeshStandardMaterial({
        color: 0xf4f7f5,
        roughness: 0.55,
        metalness: 0.05,
    });
    const glass = new THREE.MeshStandardMaterial({
        color: 0xdce4df,
        roughness: 0.08,
        metalness: 0.2,
        transparent: true,
        opacity: 0.35,
    });

    const caseMesh = new THREE.Mesh(new THREE.CylinderGeometry(0.55, 0.55, 0.16, 40), brass);
    group.add(caseMesh);

    const face = new THREE.Mesh(new THREE.CylinderGeometry(0.48, 0.48, 0.04, 40), faceMaterial);
    face.position.y = 0.09;
    group.add(face);

    const bezel = new THREE.Mesh(new THREE.TorusGeometry(0.52, 0.04, 12, 40), brass);
    bezel.rotation.x = Math.PI / 2;
    bezel.position.y = 0.09;
    group.add(bezel);

    const needleGroup = new THREE.Group();
    const north = new THREE.Mesh(
        new THREE.ConeGeometry(0.07, 0.42, 4),
        new THREE.MeshStandardMaterial({ color: 0xb42318, roughness: 0.5, metalness: 0.3 })
    );
    north.rotation.x = Math.PI / 2;
    north.position.z = 0.14;
    needleGroup.add(north);

    const south = new THREE.Mesh(
        new THREE.ConeGeometry(0.07, 0.42, 4),
        new THREE.MeshStandardMaterial({ color: 0x18221e, roughness: 0.5, metalness: 0.3 })
    );
    south.rotation.x = -Math.PI / 2;
    south.position.z = -0.14;
    needleGroup.add(south);

    needleGroup.position.y = 0.13;
    needleGroup.name = 'needle';
    group.add(needleGroup);

    const dome = new THREE.Mesh(
        new THREE.SphereGeometry(0.5, 24, 12, 0, Math.PI * 2, 0, Math.PI / 2.6),
        glass
    );
    dome.scale.y = 0.45;
    dome.position.y = 0.1;
    group.add(dome);

    group.rotation.x = -0.35;

    return group;
}

export function createRidgePlatform() {
    const group = new THREE.Group();

    const rockMaterial = new THREE.MeshStandardMaterial({
        color: 0x2b3631,
        roughness: 0.98,
        metalness: 0.02,
        flatShading: true,
    });
    const mossMaterial = new THREE.MeshStandardMaterial({ color: 0x1f3d30, roughness: 1, metalness: 0 });

    const rock = new THREE.Mesh(new THREE.DodecahedronGeometry(2.25, 1), rockMaterial);
    rock.scale.set(1.7, 0.36, 1.3);
    rock.position.y = -1.58;
    group.add(rock);

    const boulder = new THREE.Mesh(new THREE.DodecahedronGeometry(0.55, 0), rockMaterial);
    boulder.scale.set(1.2, 0.8, 1);
    boulder.position.set(1.85, -1.2, -0.6);
    group.add(boulder);

    const boulderSmall = new THREE.Mesh(new THREE.DodecahedronGeometry(0.34, 0), rockMaterial);
    boulderSmall.position.set(-1.9, -1.3, 0.4);
    group.add(boulderSmall);

    const moss = new THREE.Mesh(new THREE.CylinderGeometry(1.95, 2.05, 0.16, 28), mossMaterial);
    moss.position.y = -1.28;
    moss.scale.set(1.15, 1, 0.88);
    group.add(moss);

    return group;
}
