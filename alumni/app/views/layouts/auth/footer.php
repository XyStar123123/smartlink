<script>
    lucide.createIcons();
    const flashMsg = document.getElementById('flash-msg');
    if(flashMsg) {
        setTimeout(() => {
            flashMsg.classList.add('opacity-0', 'translate-x-full', 'transition-all', 'duration-500');
            setTimeout(() => flashMsg.remove(), 500);
        }, 5000);
    }
</script>
</body>
</html>