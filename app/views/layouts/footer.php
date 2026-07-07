        </main>
    </div>

    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> <?= htmlspecialchars(APP_NAME) ?>. Layout global cart dan checkout siap digunakan.</p>
    </footer>

    <script>
        window.APP_BASE_URL = <?= json_encode(BASE_URL) ?>;
    </script>
    <script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
