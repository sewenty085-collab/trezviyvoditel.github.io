import { spawn } from 'node:child_process';
import { existsSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { setTimeout as wait } from 'node:timers/promises';

const root = fileURLToPath(new URL('../', import.meta.url));
const phpInWorkspace = fileURLToPath(new URL('../../показы/детейлинг/tools/php/php.exe', import.meta.url));
const phpOnThisComputer = 'D:\\codex\\показы\\детейлинг\\tools\\php\\php.exe';
const workspacePhp = process.platform === 'win32' && [phpInWorkspace, phpOnThisComputer].find((path) => existsSync(path));
const php = process.env.PILOT_PHP || workspacePhp || 'php';
const port = process.env.PILOT_PREVIEW_PORT || '8786';
if (!/^[0-9]{4,5}$/.test(port) || Number(port) < 1024 || Number(port) > 65535) throw new Error('Invalid PILOT_PREVIEW_PORT');
const address = '127.0.0.1:' + port;
const url = 'http://' + address + '/';

async function servesPilot() {
  try {
    const response = await fetch(url, { signal: AbortSignal.timeout(600) });
    return response.ok && response.headers.get('x-pilot-preview') === '1';
  } catch {
    return false;
  }
}

function showAddress() {
  console.log('Трезвый водитель — ' + url);
  if (process.argv.includes('--open') && process.platform === 'win32') {
    const browser = spawn('rundll32.exe', ['url.dll,FileProtocolHandler', url], { windowsHide: true, detached: true, stdio: 'ignore' });
    browser.on('error', () => console.log('Откройте адрес в браузере.'));
    browser.unref();
  }
}

if (await servesPilot()) {
  showAddress();
} else {
  const server = spawn(php, ['-S', address, '-t', 'public', 'private/router.php'], { cwd: root, windowsHide: true, stdio: 'inherit' });
  let stopped = false;
  server.once('error', (error) => {
    stopped = true;
    process.exitCode = 1;
    console.error('PHP не удалось запустить. Укажите путь к PHP 8.3 в PILOT_PHP.', error.code || '');
  });
  server.once('exit', (code) => {
    stopped = true;
    if (code) process.exitCode = code;
  });

  for (let attempt = 0; attempt < 20 && !stopped; attempt++) {
    if (await servesPilot()) {
      showAddress();
      break;
    }
    if (attempt === 19) {
      server.kill();
      process.exitCode = 1;
      console.error('Не удалось открыть сервер на ' + url);
    }
    await wait(140);
  }
}
