<script>
    let status = $state(null);

    async function loadStatus() {
        try {
            const res = await fetch('/api/health');
            status = await res.json();
        } catch (e) { console.error(e); }
    }

    $effect(() => { loadStatus(); });
</script>

<div class="min-h-screen flex items-center justify-center p-4">
    <div class="text-center">
        <h1 class="text-5xl font-bold mb-2">
            <span class="text-[var(--color-primary)]">RLSQ</span><span class="text-[var(--color-accent)]">-FRAM</span>
        </h1>
        <p class="text-[var(--color-muted)] text-lg mb-8">Votre application est prete.</p>

        {#if status}
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[var(--color-border)] text-sm">
                <span class="w-2 h-2 rounded-full bg-[var(--color-success)]"></span>
                PHP {status.php} — {status.status}
            </div>
        {/if}

        <div class="flex gap-4 justify-center mt-8">
            <a href="/_welcome" class="px-5 py-2.5 rounded-[var(--radius)] bg-[var(--color-primary)] text-white font-medium hover:opacity-90">Documentation</a>
            <a href="/api/docs" class="px-5 py-2.5 rounded-[var(--radius)] border border-[var(--color-border)] text-[var(--color-foreground)] font-medium hover:bg-[var(--color-border)]">Swagger UI</a>
            <a href="/graphiql" class="px-5 py-2.5 rounded-[var(--radius)] border border-[var(--color-border)] text-[var(--color-foreground)] font-medium hover:bg-[var(--color-border)]">GraphiQL</a>
        </div>
    </div>
</div>
