import { beforeEach, describe, expect, it } from 'vitest';
import { LockerStorage } from '../../src/scripts/checkout/core/locker-storage.js';

describe('LockerStorage', () => {
	beforeEach(() => {
		localStorage.clear();
	});

	it('persists locker data in localStorage', async () => {
		const storage = new LockerStorage({});

		const locker = {
			locker_id: '42',
			name: 'Locker 42',
			addressLine1: 'Street',
			postalCode: '10000',
		};

		await storage.saveAndSync(locker);

		expect(storage.load()).toEqual(locker);
		expect(storage.hasData()).toBe(true);

		await storage.clearAndSync();
		expect(storage.load()).toBeNull();
	});
});