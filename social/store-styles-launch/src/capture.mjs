/**
 * Capture the store-styles launch video frames with headless Edge.
 *
 *   node social/store-styles-launch/src/capture.mjs
 *
 * Reads promo.html, drives its deterministic `window.__render(ms)` timeline,
 * and writes JPEG frames to social/store-styles-launch/video/frames/.
 */
import { spawn } from 'node:child_process';
import { existsSync, statSync } from 'node:fs';
import { mkdir, rm, writeFile } from 'node:fs/promises';
import path from 'node:path';

const edge = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const root = path.resolve('social/store-styles-launch');
const src = path.join(root, 'src', 'promo.html');
const out = path.join(root, 'video', 'frames');
const preview = path.join(root, 'video', 'preview');
const profile = path.join(process.env.TEMP, 'dukkani-store-styles-cdp');
const port = 9335;
const fps = 30;
const timesArg = process.argv.find((a) => a.startsWith('--times='));
const times = timesArg ? timesArg.split('=')[1].split(',').map(Number) : null;
const resume = process.argv.includes('--resume');

if (times) {
  await rm(preview, { recursive: true, force: true });
  await mkdir(preview, { recursive: true });
} else {
  if (!resume) await rm(out, { recursive: true, force: true });
  await mkdir(out, { recursive: true });
}

const browser = spawn(edge, [
  '--headless=new',
  '--disable-gpu',
  '--hide-scrollbars',
  '--no-first-run',
  '--no-default-browser-check',
  `--remote-debugging-port=${port}`,
  `--user-data-dir=${profile}`,
  'about:blank',
], { stdio: 'ignore' });

process.on('exit', () => browser.kill());

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

async function waitForDevtools() {
  for (let i = 0; i < 80; i++) {
    try {
      const res = await fetch(`http://127.0.0.1:${port}/json/version`);
      if (res.ok) return;
    } catch {}
    await sleep(250);
  }
  throw new Error('DevTools did not start');
}

await waitForDevtools();

const targets = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json();
const page = targets.find((t) => t.type === 'page');
if (!page) throw new Error('No page target');

const ws = new WebSocket(page.webSocketDebuggerUrl);
await new Promise((resolve, reject) => {
  ws.onopen = resolve;
  ws.onerror = reject;
});

let id = 0;
const pending = new Map();
const events = new Map();

ws.onmessage = (event) => {
  const msg = JSON.parse(event.data);
  if (msg.id && pending.has(msg.id)) {
    const { resolve, reject } = pending.get(msg.id);
    pending.delete(msg.id);
    if (msg.error) reject(new Error(JSON.stringify(msg.error)));
    else resolve(msg.result);
  } else if (msg.method && events.has(msg.method)) {
    for (const resolve of events.get(msg.method)) resolve(msg.params);
    events.delete(msg.method);
  }
};

function send(method, params = {}) {
  const messageId = ++id;
  ws.send(JSON.stringify({ id: messageId, method, params }));
  return new Promise((resolve, reject) => pending.set(messageId, { resolve, reject }));
}

function once(method) {
  return new Promise((resolve) => {
    const list = events.get(method) ?? [];
    list.push(resolve);
    events.set(method, list);
  });
}

await send('Page.enable');
await send('Runtime.enable');
await send('Emulation.setDeviceMetricsOverride', {
  width: 1080,
  height: 1920,
  deviceScaleFactor: 1,
  mobile: false,
});

const url = `file:///${src.replaceAll('\\', '/')}`;
const loaded = once('Page.loadEventFired');
await send('Page.navigate', { url });
await loaded;
await send('Runtime.evaluate', { expression: 'window.__ready', awaitPromise: true });

const totalResult = await send('Runtime.evaluate', {
  expression: 'window.__total',
  returnByValue: true,
});
const total = Number(totalResult.result.value);

async function shotAt(seconds, file) {
  await send('Runtime.evaluate', { expression: `window.__render(${seconds * 1000})` });
  await send('Runtime.evaluate', {
    expression: 'new Promise(r => requestAnimationFrame(() => requestAnimationFrame(r)))',
    awaitPromise: true,
  });
  const shot = await send('Page.captureScreenshot', {
    format: 'jpeg',
    quality: 92,
    fromSurface: true,
    captureBeyondViewport: false,
  });
  await writeFile(file, Buffer.from(shot.data, 'base64'));
}

if (times) {
  for (const seconds of times) {
    const file = path.join(preview, `t-${String(seconds).replace('.', '_')}.jpg`);
    await shotAt(seconds, file);
    console.log('preview', file);
  }
} else {
  const frames = Math.round(total * fps);
  console.log(`rendering ${frames} frames (${total}s at ${fps}fps)`);
  const started = Date.now();

  for (let f = 0; f < frames; f++) {
    const file = path.join(out, String(f).padStart(5, '0') + '.jpg');
    if (resume && existsSync(file) && statSync(file).size > 0) continue;
    await shotAt(f / fps, file);
    if (f % 60 === 0 || f === frames - 1) {
      console.log(`frame ${f + 1}/${frames} (${((Date.now() - started) / 1000).toFixed(0)}s)`);
    }
  }

  console.log(`done: ${frames} frames in ${((Date.now() - started) / 1000).toFixed(0)}s`);
}

ws.close();
browser.kill();
