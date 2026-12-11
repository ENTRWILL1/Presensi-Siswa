    </div>

    <footer class="footer">
        <span>Sistem Presensi Siswa</span>
        <span>Administrasi sekolah</span>
    </footer>
</main>
</div>
<script>
(() => {
    const toggle = document.querySelector('[data-menu-toggle]');
    const closeButtons = document.querySelectorAll('[data-menu-close]');
    const sidebar = document.getElementById('app-sidebar');

    if (!toggle || closeButtons.length === 0 || !sidebar) return;

    const setMenu = (isOpen) => {
        document.body.classList.toggle('menu-open', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
        toggle.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
    };

    toggle.addEventListener('click', () => {
        setMenu(!document.body.classList.contains('menu-open'));
    });
    closeButtons.forEach((button) => {
        button.addEventListener('click', () => setMenu(false));
    });
    sidebar.querySelectorAll('.nav-link').forEach((link) => {
        link.addEventListener('click', () => setMenu(false));
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setMenu(false);
    });
})();
</script>
</body>
</html>
