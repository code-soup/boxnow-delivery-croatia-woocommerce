import { describe, expect, it, vi } from 'vitest';
import { EventBus, Events } from '../../src/scripts/checkout/core/event-bus.js';

describe('EventBus', () => {
	it('notifies subscribers and supports once/unsubscribe', () => {
		const bus = new EventBus();
		const spy = vi.fn();
		const onceSpy = vi.fn();

		const unsubscribe = bus.on('test', spy);
		bus.once('test', onceSpy);

		bus.emit('test', 1);
		bus.emit('test', 2);

		expect(spy).toHaveBeenCalledTimes(2);
		expect(onceSpy).toHaveBeenCalledTimes(1);

		unsubscribe();
		bus.emit('test', 3);
		expect(spy).toHaveBeenCalledTimes(2);
	});

	it('exposes standard event names', () => {
		expect(Events.LOCKER_SELECTED).toBe('locker:selected');
	});
});