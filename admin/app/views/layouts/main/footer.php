</main>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    window.addEventListener("load", ()=>{
        window.lucide.createIcons();
    })
    
    // Auto-hide flash message
    const flash = document.getElementById('flash-msg');
    if(flash) {
        setTimeout(() => {
            flash.classList.add('opacity-0', 'translate-x-10');
            setTimeout(() => flash.remove(), 500);
        }, 3000);
    }
</script>
</body>
</html>