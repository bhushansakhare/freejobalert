<?php
// footer.php
?>
<!-- FOOTER -->
<footer class="footer">
    © 2025 JobAlert Admin Portal. All rights reserved.
</footer>

<script>
    // Sidebar toggle for mobile
    const menuBtn = document.getElementById("menuBtn");
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    menuBtn.onclick = () => {
        sidebar.classList.toggle("active");
        overlay.classList.toggle("active");
    };

    overlay.onclick = () => {
        sidebar.classList.remove("active");
        overlay.classList.remove("active");
    };
</script>

</body>
</html>
