        </main>
    </div>
    <!-- Bascule thème clair / sombre -->
    <script>
(function() {
    function getTheme() { return document.documentElement.getAttribute('data-theme') || 'light'; }
    function setTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        try { localStorage.setItem('theme', theme); } catch (e) {}
        var isDark = theme === 'dark';
        var iconDark = document.getElementById('theme-icon-dark');
        var iconLight = document.getElementById('theme-icon-light');
        if (iconDark) iconDark.classList.toggle('hidden', isDark);
        if (iconLight) iconLight.classList.toggle('hidden', !isDark);
    }
    document.getElementById('theme-toggle')?.addEventListener('click', function() {
        setTheme(getTheme() === 'dark' ? 'light' : 'dark');
    });
    setTheme(getTheme());
})();
    </script>
    <script src="js/scripts.js"></script>
</body>
</html>