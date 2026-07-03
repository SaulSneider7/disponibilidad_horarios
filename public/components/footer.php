</main>

<script>
// Lógica para toggle de sidebar móvil
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('toggleMobileSidebar');
    const sidebar = document.getElementById('sidebarMenu');
    const backdrop = document.getElementById('mobileSidebarBackdrop');

    if (toggleBtn && sidebar && backdrop) {
        const toggleMenu = () => {
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        };

        toggleBtn.addEventListener('click', toggleMenu);
        backdrop.addEventListener('click', toggleMenu);
    }
});
</script>
</body>
</html>
