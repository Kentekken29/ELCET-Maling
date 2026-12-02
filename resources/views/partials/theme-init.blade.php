<script>
    (() => {
        const savedAppearance = window.localStorage.getItem('appearance');
        const appearance = ['light', 'dark', 'system'].includes(savedAppearance) ? savedAppearance : 'system';
        const darkMode = appearance === 'dark'
            || (appearance === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);

        document.documentElement.classList.toggle('dark', darkMode);
        document.documentElement.dataset.appearance = appearance;
    })();
</script>
