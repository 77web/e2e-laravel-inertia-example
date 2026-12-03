import type { E2EConfig } from 'e2e';
import { web } from '@e2e-dev/web';

export default {
  targets: [{
    engine: web(),
    app: {
      // The runner picks a free port and starts Laravel on it.
      // Frontend assets come from `npm run build` (public/build).
      url: 'http://127.0.0.1:0',
      command: {
        executable: 'php',
        args: ['artisan', 'serve', '--host=127.0.0.1', '--port={port}', '--no-reload'],
        inheritEnv: ['ASDF_*'],
        log: '.e2e/logs/app.log',
      },
    },
  }],
} satisfies E2EConfig;
