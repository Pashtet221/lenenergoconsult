<section class="contacts" id="contacts" aria-labelledby="contacts-title">
      <div class="container contact-grid">
        <div class="contact-card">
          <h2 id="contacts-title">Обсудим ваш проект</h2>
          <dl>
            <div><dt>Телефоны</dt><dd class="contact-phones"><a href="<?php echo esc_url( lec_phone_url( 'phone_main' ) ); ?>"><?php echo esc_html( lec_setting( 'phone_main' ) ); ?></a><a href="<?php echo esc_url( lec_phone_url( 'phone_extra' ) ); ?>"><?php echo esc_html( lec_setting( 'phone_extra' ) ); ?></a></dd></div>
            <div><dt>Адрес</dt><dd><?php echo esc_html( lec_setting( 'address' ) ); ?></dd></div>
            <div><dt>Электронная почта</dt><dd><a href="<?php echo esc_url( 'mailto:' . lec_setting( 'public_email' ) ); ?>"><?php echo esc_html( lec_setting( 'public_email' ) ); ?></a></dd></div>
          </dl>
          <a class="route-link" href="<?php echo esc_url( lec_setting( 'map_url' ) ); ?>" target="_blank" rel="noopener">Построить маршрут <span class="external-arrow" aria-hidden="true"></span></a>
        </div>
        <a class="map" href="<?php echo esc_url( lec_setting( 'map_url' ) ); ?>" target="_blank" rel="noopener" aria-label="Открыть карту проезда"><img src="<?php echo esc_url( lec_asset( 'assets/contact-map.png' ) ); ?>" alt="" loading="lazy"></a>
      </div>
    </section>
