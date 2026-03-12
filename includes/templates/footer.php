
<footer class="footer seccion">
        <div class="contenedor contenedor-footer">
            <nav class="navegacion">
                <a href="nosotros.php">Sobre Nosotros</a>
                <a href="blog.php">Blog</a>
                <a href="contacto.php">Contacto</a>
            </nav>
        </div>
        <p class="copyright">ByteCrew Todos Los Derechos Reservados <?php echo date('Y'); ?> &copy;</p>
    </footer>

    <div class="lightbox" id="lightbox">
        <img src="" alt="Imagen ampliada">
    </div>

    <script>
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = lightbox.querySelector('img');

        document.querySelectorAll('.anuncio-fotos img').forEach(img => {
            img.addEventListener('click', () => {
                // Si la imagen está en admin, salimos un nivel
                lightboxImg.src = img.src;
                lightbox.style.display = 'flex';
            });
        });

        lightbox.addEventListener('click', (e) => {
            if (e.target !== lightboxImg) {
                lightbox.style.display = 'none';
            }
        });
    </script>
    <script src="/bienesraices/build/js/bundle.min.js"></script>
</body>
</html>