</main>

<?php
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/i18n.php';
$fSettings = elSettings();
?>
<footer class="footer">
  <div class="container">
    <div class="footer__grid">
      <div>
        <div class="footer__brand-name">EQUITY LEGAL</div>
        <div class="footer__brand-sub"><?= htmlspecialchars(t('footer_law_firm')) ?></div>
        <p class="footer__desc"><?= htmlspecialchars(tf($fSettings, 'footer_text')) ?></p>
      </div>
      <div>
        <div class="footer__col-title"><?= htmlspecialchars(t('footer_nav')) ?></div>
        <ul class="footer__links">
          <li><a href="<?= lu('/sluzby.php') ?>"><?= htmlspecialchars(t('nav_services')) ?></a></li>
          <li><a href="<?= lu('/pripady.php') ?>"><?= htmlspecialchars(t('nav_blog')) ?></a></li>
          <li><a href="<?= lu('/tym.php') ?>"><?= htmlspecialchars(t('nav_team')) ?></a></li>
          <li><a href="<?= lu('/publikace.php') ?>"><?= htmlspecialchars(t('nav_publications')) ?></a></li>
          <li><a href="<?= lu('/kontakty.php') ?>"><?= htmlspecialchars(t('nav_contacts')) ?></a></li>
          <li><a href="<?= lu('/ochrana-osobnich-udaju.php') ?>"><?= htmlspecialchars(t('nav_privacy')) ?></a></li>
        </ul>
      </div>
      <div>
        <div class="footer__col-title"><?= htmlspecialchars(t('footer_contact')) ?></div>
        <ul class="footer__links">
          <?php if ($fSettings['email']): ?><li><a href="mailto:<?= htmlspecialchars($fSettings['email']) ?>"><?= htmlspecialchars($fSettings['email']) ?></a></li><?php endif; ?>
          <?php if ($fSettings['phone']): ?><li><a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $fSettings['phone'])) ?>"><?= htmlspecialchars($fSettings['phone']) ?></a></li><?php endif; ?>
          <?php if ($fSettings['address_street']): ?>
            <li><a href="<?= htmlspecialchars(elMapUrl($fSettings)) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($fSettings['address_street']) ?><br><?= htmlspecialchars($fSettings['address_city']) ?></a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
    <div class="footer__bottom">
      <span class="footer__copy">© <?= date('Y') ?> <?= htmlspecialchars($fSettings['company_name']) ?> <?= htmlspecialchars(t('footer_rights')) ?></span>
      <div style="display:flex;align-items:center;gap:1rem;">
        <?php if ($fSettings['social_youtube']): ?>
        <a href="<?= htmlspecialchars($fSettings['social_youtube']) ?>" target="_blank" rel="noopener" aria-label="YouTube" style="color:rgba(255,255,255,.35);transition:color var(--tr);" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.35)'">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8zM9.75 15.5v-7l6.5 3.5-6.5 3.5z"/></svg>
        </a>
        <?php endif; ?>
        <?php if ($fSettings['social_linkedin']): ?>
        <a href="<?= htmlspecialchars($fSettings['social_linkedin']) ?>" target="_blank" rel="noopener" style="color:rgba(255,255,255,.35);transition:color var(--tr);" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.35)'" aria-label="LinkedIn">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.35V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>
        </a>
        <?php endif; ?>
        <?php if ($fSettings['social_facebook']): ?>
        <a href="<?= htmlspecialchars($fSettings['social_facebook']) ?>" target="_blank" rel="noopener" style="color:rgba(255,255,255,.35);transition:color var(--tr);" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.35)'" aria-label="Facebook">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.07C24 5.41 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.04V9.41c0-3.02 1.8-4.7 4.54-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.5c-1.5 0-1.96.93-1.96 1.89v2.26h3.33l-.53 3.5h-2.8V24C19.62 23.1 24 18.1 24 12.07z"/></svg>
        </a>
        <?php endif; ?>
        <span class="footer__member"><?= htmlspecialchars(tf($fSettings, 'bar_membership')) ?></span>
      </div>
    </div>
  </div>
</footer>

<!-- Scroll to top -->
<button class="scroll-top" id="scrollTop" aria-label="<?= htmlspecialchars(t('scroll_top')) ?>">↑</button>

<script src="/assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
<?php if (!empty($pageScripts)) echo $pageScripts; ?>
</body>
</html>
