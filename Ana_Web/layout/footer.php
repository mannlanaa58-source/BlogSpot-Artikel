    </main>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>BlogSpot</h5>
                    <p>Platform blogging sederhana untuk berbagi artikel dan cerita.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5>Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li><a href="posts/index.php" class="text-white-50 text-decoration-none">Artikel</a></li>
                        <li><a href="categories/index.php" class="text-white-50 text-decoration-none">Kategori</a></li>
                    </ul>
                </div>
            </div>
            <hr class="bg-white-50">
            <div class="text-center">
                <p class="mb-0">&copy; 2026 BlogSpot. Semua Hak Dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Auto-hide alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 3000);
            });
        });

        // Confirm delete
        function konfirmasiHapus(nama = 'item') {
            return confirm(`Apakah Anda yakin ingin menghapus ${nama}?`);
        }
    </script>
</body>
</html>
