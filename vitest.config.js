import { defineConfig } from 'vitest/config';
import path from 'node:path';

export default defineConfig({
	test: {
		environment: 'jsdom',
		include: ['tests/js/**/*.test.js'],
		coverage: {
			provider: 'v8',
			reporter: ['text', 'lcov'],
			include: ['src/scripts/**/*.js'],
			exclude: ['src/scripts/**/index.js', 'src/scripts/**/index-*.js'],
		},
	},
	resolve: {
		alias: {
			'@scripts': path.resolve(__dirname, 'src/scripts'),
		},
	},
});