import { describe, expect, it } from 'vitest';
import {
	isStringArray,
	isValidLockerData,
	safeJsonParse,
	sanitizeErrorMessage,
} from '../../src/scripts/checkout/utils/validation-helpers.js';

describe('validation-helpers', () => {
	it('safeJsonParse returns fallback on invalid JSON', () => {
		expect(safeJsonParse('not-json', { ok: false })).toEqual({ ok: false });
	});

	it('validates locker data schema', () => {
		expect(
			isValidLockerData({
				locker_id: '1',
				name: 'Locker',
				addressLine1: 'Street 1',
				postalCode: '10000',
			}),
		).toBe(true);
		expect(isValidLockerData({ locker_id: '1' })).toBe(false);
	});

	it('validates string arrays and sanitizes errors', () => {
		expect(isStringArray(['a', 'b'])).toBe(true);
		expect(isStringArray([1])).toBe(false);
		expect(sanitizeErrorMessage(new Error('Boom at foo (bar)'))).toContain('Boom');
	});
});