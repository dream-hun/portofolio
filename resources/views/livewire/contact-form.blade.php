<form wire:submit.prevent="submit" class="space-y-4">
    @if ($sent)
        <div class="rounded-lg border border-primary/40 bg-primary/10 px-4 py-3 text-sm text-primary">
            Thanks for reaching out – your message has been sent.
        </div>
    @endif

    <div class="space-y-2">
        <label for="name" class="block text-sm font-medium text-foreground">Name</label>
        <input
            id="name"
            type="text"
            wire:model.live="name"
            class="block w-full rounded-md border border-border bg-secondary px-4 py-2 text-sm text-foreground outline-none transition-colors focus:border-primary focus:ring-2 focus:ring-primary/20"
            placeholder="Your name"
            required
        >
        @error('name')
            <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-2">
        <label for="email" class="block text-sm font-medium text-foreground">Email</label>
        <input
            id="email"
            type="email"
            wire:model.live="email"
            class="block w-full rounded-md border border-border bg-secondary px-4 py-2 text-sm text-foreground outline-none transition-colors focus:border-primary focus:ring-2 focus:ring-primary/20"
            placeholder="you@email.com"
            required
        >
        @error('email')
            <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-2">
        <label for="message" class="block text-sm font-medium text-foreground">Message</label>
        <textarea
            id="message"
            rows="5"
            wire:model.live="message"
            class="block w-full resize-y rounded-md border border-border bg-secondary px-4 py-2 text-sm text-foreground outline-none transition-colors focus:border-primary focus:ring-2 focus:ring-primary/20"
            placeholder="Tell me about your project..."
            required
        ></textarea>
        @error('message')
            <p class="mt-1 text-xs text-destructive">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-2">
        <p class="text-xs text-muted-foreground">
            I aim to reply within 1–2 business days.
        </p>

        <button
            type="submit"
            class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-6 py-2.5 text-sm font-semibold text-primary-foreground shadow-lg shadow-primary/30 hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 focus:ring-offset-background disabled:cursor-not-allowed disabled:opacity-60 transition-all"
            wire:loading.attr="disabled"
        >
            <span wire:loading.remove>Send Message</span>
            <span wire:loading>
                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Sending…
            </span>
        </button>
    </div>
</form>
