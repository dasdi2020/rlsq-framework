<script>
    import Router from 'svelte-spa-router';
    import Home from './routes/Home.svelte';

    // Ajoutez vos routes ici
    const routes = {
        '/': Home,
        // '/login': Login,
        // '/dashboard': Dashboard,
    };
</script>

<Router {routes} />
