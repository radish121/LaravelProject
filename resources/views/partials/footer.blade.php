
<footer class="border-top footer text-muted">
    <div class="container d-flex justify-content-between align-items-center py-3">
        <span>
            &copy; 2026 <strong>UTHM MerchHub</strong>
        </span>

        <span id="currentTime" class="small fw-bold text-secondary"></span>
    </div>
</footer>

<script>
    function updateClock() {
        const clock = document.getElementById('currentTime');

        if (clock) {
            const now = new Date();
            const timeString = now.toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            const dateString = now.toLocaleDateString();

            clock.textContent = dateString + " | " + timeString;
        }
    }

    setInterval(updateClock, 1000);
    updateClock();
</script>
