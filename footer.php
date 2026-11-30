  <footer class="footer">
    <div class="container">
      <div class="footer-main">
        <div class="footer-about">
          <a class="brand" href="<?php echo esc_url( lec_section_url( 'top' ) ); ?>"><strong><span>ЛЕНЭНЕРГО</span>КОНСАЛТ</strong></a>
          <p>Подключение к электросетям и увеличение мощности в Санкт-Петербурге и Ленинградской области.</p>
        </div>
        <nav class="footer-nav" aria-label="Навигация в подвале">
          <?php lec_nav_links( 'footer' ); ?>
        </nav>
        <div class="footer-contacts">
          <a href="<?php echo esc_url( lec_phone_url( 'phone_main' ) ); ?>"><?php echo esc_html( lec_setting( 'phone_main' ) ); ?></a><a href="<?php echo esc_url( lec_phone_url( 'phone_extra' ) ); ?>"><?php echo esc_html( lec_setting( 'phone_extra' ) ); ?></a><a href="<?php echo esc_url( 'mailto:' . lec_setting( 'public_email' ) ); ?>"><?php echo esc_html( lec_setting( 'public_email' ) ); ?></a>
          <button type="button" data-request="Обратный звонок">Обратный звонок <span class="external-arrow" aria-hidden="true"></span></button>
        </div>
      </div>
      <div class="footer-bottom">
        <div class="socials footer-socials">
          <a href="<?php echo esc_url( lec_setting( 'telegram_url' ) ); ?>" target="_blank" rel="noopener" aria-label="Telegram"><img src="<?php echo esc_url( lec_asset( 'assets/telegram-light.svg' ) ); ?>" alt=""></a>
          <a href="<?php echo esc_url( lec_setting( 'max_url' ) ); ?>" target="_blank" rel="noopener" aria-label="MAX"><img src="<?php echo esc_url( lec_asset( 'assets/max-light.svg' ) ); ?>" alt=""></a>
          <a href="<?php echo esc_url( lec_setting( 'dzen_url' ) ); ?>" target="_blank" rel="noopener" aria-label="Дзен"><img src="<?php echo esc_url( lec_asset( 'assets/dzen-light.svg' ) ); ?>" alt=""></a>
        </div>
        <div class="footer-legal"><span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Ленэнергоконсалт</span><a href="#privacy-dialog" data-privacy aria-haspopup="dialog" aria-controls="privacy-dialog">Политика конфиденциальности</a></div>
      </div>
    </div>
  </footer>

  <?php get_template_part( 'template-parts/request-dialog' ); ?>
  <?php get_template_part( 'template-parts/privacy-dialog' ); ?>
  <?php wp_footer(); ?>
</body>
</html>
