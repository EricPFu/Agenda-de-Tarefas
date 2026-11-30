<?php if (class_exists(\App\Core\Auth::class) && \App\Core\Auth::check()): ?>
        </div>
    </main>
</div>
<?php else: ?>
</div>
<?php endif; ?>
<script src="<?= e(url('/js/main.js')) ?>"></script>
</body>
</html>
