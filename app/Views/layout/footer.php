<?php if (!$currentUser): ?>
  </main>
  <footer class="auth-footer">Kabankalan Catholic College · Student information management</footer>
</div>
<?php else: ?>
    </main>
    <footer class="workspace-footer"><span>Kabankalan Catholic College</span><span>Student information management</span></footer>
  </section>
  </div>
</div>
<?php endif; ?>
<script src="<?= $escape($basePath) ?>/assets/app.js"></script>
</body>
</html>
