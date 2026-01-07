<div class="mt-4 space-y-4">
    <h2 class="text-2xl font-bold" style="font-weight: 700;">Counter</h2>
    <p class="text-lg">{{ $count }}</p>
    <div class="flex gap-2">
        <button wire:click="increment" style="background-color: #3b82f6; color: white; padding: 0.5rem 1rem; border-radius: 0.375rem; cursor: pointer;">Increment</button>
        <button wire:click="decrement" style="background-color: #ef4444; color: white; padding: 0.5rem 1rem; border-radius: 0.375rem; cursor: pointer;">Decrement</button>
    </div>
</div>
