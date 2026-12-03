import type { E2EConfig } from 'e2e';
import { web } from '@e2e-dev/web';
import { anthropic } from '@ai-sdk/anthropic';

export default {
  // Kept apart from Laravel's PHPUnit tests under tests/.
  tests: 'tests-e2e/**/*.e2e.ts',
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
  agents: {
    // @ai-sdk/anthropic reads ANTHROPIC_API_KEY from the environment.
    default: { model: anthropic('claude-sonnet-5-5') },
  },
} satisfies E2EConfig;
