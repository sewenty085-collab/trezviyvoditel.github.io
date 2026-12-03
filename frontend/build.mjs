import { rolldown } from 'rolldown';

const build = await rolldown({
  input: 'frontend/order.jsx',
  platform: 'browser',
  transform: {
    define: { 'process.env.NODE_ENV': '"production"' },
    jsx: { runtime: 'automatic' },
  },
});

await build.write({ file: 'public/assets/order.js', format: 'es', minify: true });
await build.close();
