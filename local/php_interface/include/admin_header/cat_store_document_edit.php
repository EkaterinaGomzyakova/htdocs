<script>
    document.addEventListener("DOMContentLoaded", function() {
        setInterval(() => {
            document.querySelectorAll('#productgrid select').forEach((item) => {
                item.setAttribute('size', 3);
            });
        }, 500);
    });
</script>