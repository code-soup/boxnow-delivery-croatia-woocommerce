import { describe, expect, it, vi } from 'vitest';
import { LockerState } from '../../src/scripts/checkout/core/locker-state.js';

describe('LockerState', () => {
	it('notifies subscribers on changes', () => {
		const state = new LockerState();
		const callback = vi.fn();

		const unsubscribe = state.subscribe('lockerSelected', callback);
		state.set('lockerSelected', true);
		unsubscribe();
		state.set('lockerSelected', false);

		expect(callback).toHaveBeenCalledTimes(1);
		expect(state.hasLocker()).toBe(false);
	});
});