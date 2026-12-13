</main>
<footer class="sb-footer">
    <div class="container d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 py-4">
        <span class="sb-footer-brand">
            <span class="brand-mark brand-mark-sm" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3h14v18l-3.5-2-3.5 2-3.5-2L5 21V3z"></path>
                    <path d="M9 8h6M9 12h6M9 16h4"></path>
                </svg>
            </span>
            SplitBill &mdash; split the bill, not the friendship.
        </span>
        <span class="sb-footer-meta">PHP &middot; MySQL &middot; Bootstrap 5</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php foreach ($pageScripts as $script): ?>
    <script src="<?= e($script) ?>"></script>
<?php endforeach; ?>
</body>
</html>
