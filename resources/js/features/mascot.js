const motionIsOff = () => document.documentElement.classList.contains('no-motion');

const mouths = {
    idle: '  \\_/  ',
    smile: '\\_____/',
    hush: '  ---  ',
    peek: '  \\__/ ',
    sad: ' .---. ',
};
const openEyes = { left: '(o  )', center: '( o )', right: '(  o)' };
const halfClosed = '( - )';
const closed = ' --- ';
const leaves = [
    '      ___     ___      \n     (   \\   /   )     ',
    '       ___     ___     \n      (   \\   /   )    ',
];

const wait = (milliseconds) => new Promise((resolve) => setTimeout(resolve, milliseconds));

/** Maskotu yönetir: yüz ifadesi, bakış yönü, göz kırpma ve terminal satırı. */
export function createMascot(root) {
    const part = (name) => root.querySelector(`[data-part="${name}"]`);
    const eyes = [part('eye-left'), part('eye-right')];
    const mouth = part('mouth');
    const line = part('line');
    let state = root.dataset.mascot;
    let gaze = 'center';
    let lineRun = 0;
    let eyeRun = 0;

    const eyeTargets = () => {
        if (state === 'hush') return [closed, closed];
        if (state === 'peek') return [closed, openEyes.center];

        return [openEyes[gaze], openEyes[gaze]];
    };

    const drawEyes = (frames) => eyes.forEach((eye, index) => (eye.textContent = frames[index]));

    /** Kapanan veya açılan gözler yarı kapalı bir kareden geçer. */
    const moveEyes = async () => {
        const run = ++eyeRun;
        const targets = eyeTargets();
        const changes = eyes.map((eye, index) => (eye.textContent === closed) !== (targets[index] === closed));

        if (!motionIsOff() && changes.includes(true)) {
            drawEyes(targets.map((target, index) => (changes[index] ? halfClosed : target)));
            await wait(80);
            if (run !== eyeRun) return;
        }
        drawEyes(targets);
    };

    const say = async (text) => {
        if (line.dataset.text === text) return;
        line.dataset.text = text;
        const run = ++lineRun;

        if (motionIsOff()) {
            line.textContent = text;
            return;
        }
        for (let length = 1; length <= text.length; length++) {
            line.textContent = text.slice(0, length);
            await wait(16);
            if (run !== lineRun) return;
        }
    };

    const setState = (next, text) => {
        state = next;
        root.dataset.mascot = next;
        mouth.textContent = mouths[next];
        moveEyes();
        if (text) say(text);
    };

    const look = (direction) => {
        if (gaze === direction) return;
        gaze = direction;
        moveEyes();
    };

    const blink = async () => {
        await wait(2600 + Math.random() * 2600);
        if (!motionIsOff() && !document.hidden && !['hush', 'peek'].includes(state)) {
            const run = ++eyeRun;
            for (const frame of [halfClosed, closed, halfClosed]) {
                drawEyes([frame, frame]);
                await wait(60);
                if (run !== eyeRun) break;
            }
            if (run === eyeRun) drawEyes(eyeTargets());
        }
        blink();
    };

    let sway = 0;
    setInterval(() => {
        if (motionIsOff() || document.hidden) return;
        sway = 1 - sway;
        part('leaf').textContent = leaves[sway];
    }, 1400);
    blink();

    return { setState, look, say };
}

/** Giriş formları: ad yazılırken gülümser, şifrede gözlerini kapatır, "Göster" denince tek gözünü açar. */
function followForm(mascot) {
    const firstName = (value) => value.trim().split(/\s+/)[0].slice(0, 14);
    const isPassword = (field) => field.closest('.fb-password') !== null || field.type === 'password';

    const react = (field) => {
        if (isPassword(field)) {
            const input = field.closest('.fb-password')?.querySelector('input') ?? field;
            if (input.type === 'text') mascot.setState('peek', 'Tek gözle bakıyorum.');
            else mascot.setState('hush', 'Bakmıyorum, rahat ol.');
            return;
        }

        const position = Math.min(field.value.length / 24, 1);
        mascot.look(position < 0.3 ? 'left' : position < 0.7 ? 'center' : 'right');
        if (field.name === 'name') {
            mascot.setState('smile', field.value.trim() ? `Memnun oldum, ${firstName(field.value)}!` : 'Merhaba! Adın ne?');
        } else if (field.name === 'email') {
            mascot.setState('smile', 'E-posta adresini dinliyorum.');
        } else {
            mascot.setState('idle', 'Kodu bekliyorum.');
        }
    };

    const form = document.querySelector('.fb-auth-content');
    form.addEventListener('focusin', (event) => {
        if (event.target.matches('.fb-input, [data-password-toggle]')) react(event.target);
    });
    form.addEventListener('input', (event) => {
        if (event.target.matches('.fb-input')) react(event.target);
    });
    form.addEventListener('passwordtoggle', (event) => react(event.target));

    if (form.querySelector('.fb-form-error:not(:empty)')) {
        mascot.setState('sad', 'Bir alanı düzeltmemiz gerekiyor.');
    } else if (document.activeElement?.matches('.fb-auth-content .fb-input')) {
        react(document.activeElement);
    }
}

/** Ana sayfa: gözleriyle imleci izler, düğmelere gelince gülümser. */
function followPointer(mascot, root) {
    const hero = root.closest('.fb-home-hero');
    const greeting = root.querySelector('[data-part="line"]').textContent;

    hero.addEventListener('pointermove', (event) => {
        const bounds = root.getBoundingClientRect();
        const offset = event.clientX - (bounds.left + bounds.width / 2);
        mascot.look(Math.abs(offset) < 60 ? 'center' : offset < 0 ? 'left' : 'right');
    });
    hero.querySelectorAll('[data-mascot-line]').forEach((link) => {
        ['pointerenter', 'focus'].forEach((name) => link.addEventListener(name, () => mascot.setState('smile', link.dataset.mascotLine)));
        ['pointerleave', 'blur'].forEach((name) => link.addEventListener(name, () => mascot.setState('idle', greeting)));
    });
}

const root = document.querySelector('[data-mascot]');

if (root) {
    const mascot = createMascot(root);
    if (root.closest('.fb-auth-side')) followForm(mascot);
    if (root.closest('.fb-home-hero')) followPointer(mascot, root);
}
