/**
 * Encode the store-styles launch frames into the final videos.
 *
 *   node social/store-styles-launch/encode-video.cjs
 *
 * Requires social/launch-post/tools/ffmpeg.exe and the 750 frames captured by
 * capture.mjs. Writes a silent master and a music version with a 2.2-second
 * fade-out so the 25-second cut does not end abruptly.
 */
const { spawnSync } = require('node:child_process');
const fs = require('node:fs');
const path = require('node:path');

const root = path.resolve(__dirname);
const ffmpeg = path.resolve(root, '..', 'launch-post', 'tools', 'ffmpeg.exe');
const framesDir = path.join(root, 'video', 'frames');
const frames = path.join(framesDir, '%05d.jpg');
const music = path.resolve(root, '..', 'dukkani-promo', 'assets', 'music', 'inspired.mp3');
const silentOut = path.join(root, 'video', 'dukkani-store-styles-silent.mp4');
const musicOut = path.join(root, 'video', 'dukkani-store-styles.mp4');
const fps = 30;
const seconds = 25;

if (!fs.existsSync(ffmpeg)) {
  throw new Error(`ffmpeg not found: ${ffmpeg}`);
}

const expected = seconds * fps;
const captured = fs.readdirSync(framesDir).filter((name) => name.endsWith('.jpg')).length;
if (captured !== expected) {
  throw new Error(`expected ${expected} frames, found ${captured} in ${framesDir}`);
}

function encode(args) {
  const result = spawnSync(ffmpeg, args, { stdio: 'inherit' });
  if (result.status !== 0) throw new Error(`ffmpeg exited with ${result.status}`);
}

const input = ['-y', '-framerate', String(fps), '-i', frames];
const video = [
  '-c:v', 'libx264',
  '-preset', 'slow',
  '-crf', '18',
  '-pix_fmt', 'yuv420p',
];

console.log('encoding silent master');
encode([...input, ...video, '-movflags', '+faststart', silentOut]);

console.log('encoding music version');
encode([
  ...input,
  '-i', music,
  '-filter_complex', `[1:a]atrim=0:${seconds},afade=t=out:st=22.8:d=2.2[a]`,
  '-map', '0:v:0',
  '-map', '[a]',
  ...video,
  '-c:a', 'aac',
  '-b:a', '192k',
  '-t', String(seconds),
  '-movflags', '+faststart',
  musicOut,
]);

for (const file of [silentOut, musicOut]) {
  const mb = (fs.statSync(file).size / 1024 / 1024).toFixed(1);
  console.log(`${path.relative(process.cwd(), file)}  ${mb} MB`);
}
