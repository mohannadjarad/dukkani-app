import { spawn } from "node:child_process";
import { writeFile } from "node:fs/promises";
import path from "node:path";

const edge = "C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe";
const root = path.resolve("C:/Users/mohannad/projects/arch/Projects/dukkani/social/launch-post");
const profile = path.join(process.env.TEMP, "dukkani-cdp-profile");
const port = 9333;

const jobs = [
  { html: "post-4x5.html", png: "post-4x5.png", width: 1080, height: 1350 },
  { html: "end-card-9x16.html", png: "end-card-9x16.png", width: 1080, height: 1920 },
];

const browser = spawn(edge, [
  "--headless=new",
  "--disable-gpu",
  "--hide-scrollbars",
  "--no-first-run",
  "--no-default-browser-check",
  `--remote-debugging-port=${port}`,
  `--user-data-dir=${profile}`,
  "about:blank",
], { stdio: "ignore" });

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

async function waitForDevtools() {
  for (let i = 0; i < 60; i++) {
    try {
      const res = await fetch(`http://127.0.0.1:${port}/json/version`);
      if (res.ok) return;
    } catch {}
    await sleep(250);
  }
  throw new Error("DevTools did not start");
}

await waitForDevtools();

const targets = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json();
const page = targets.find((t) => t.type === "page");
if (!page) throw new Error("No page target");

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
    for (const cb of events.get(msg.method)) cb(msg.params);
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

await send("Page.enable");
await send("Runtime.enable");

for (const job of jobs) {
  await send("Emulation.setDeviceMetricsOverride", {
    width: job.width,
    height: job.height,
    deviceScaleFactor: 1,
    mobile: false,
  });

  const loaded = once("Page.loadEventFired");
  await send("Page.navigate", { url: `file:///${root.replaceAll("\\", "/")}/${job.html}` });
  await loaded;
  await send("Runtime.evaluate", {
    expression: "document.fonts.ready.then(() => new Promise(r => requestAnimationFrame(() => requestAnimationFrame(r))))",
    awaitPromise: true,
  });
  await sleep(400);

  const metrics = await send("Runtime.evaluate", {
    expression: "JSON.stringify({w: document.documentElement.scrollWidth, h: document.documentElement.scrollHeight, iw: innerWidth, ih: innerHeight})",
    returnByValue: true,
  });
  console.log(job.html, metrics.result.value);

  const shot = await send("Page.captureScreenshot", {
    format: "png",
    captureBeyondViewport: false,
    fromSurface: true,
  });
  await writeFile(path.join(root, job.png), Buffer.from(shot.data, "base64"));
  console.log(`saved ${job.png}`);
}

ws.close();
browser.kill();
