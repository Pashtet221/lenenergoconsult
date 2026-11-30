<section class="hero" aria-labelledby="hero-title">
      <div class="hero-image" aria-hidden="true"><img src="<?php echo esc_url( lec_asset( 'assets/hero-transmission-tower.png' ) ); ?>" alt="" fetchpriority="high"></div>
      <div class="container hero-grid">
        <div class="hero-copy">
          <p class="hero-region"><?php echo esc_html( lec_setting( 'hero_region' ) ); ?></p>
          <h1 id="hero-title"><?php foreach ( preg_split( '/\R/u', lec_setting( 'hero_title' ), -1, PREG_SPLIT_NO_EMPTY ) as $line ) : ?><span><?php echo esc_html( $line ); ?></span> <?php endforeach; ?></h1>
          <p class="hero-intro"><?php echo esc_html( lec_setting( 'hero_intro' ) ); ?></p>
          <div class="hero-actions">
            <button class="button hero-cta" type="button" data-request="Получить консультацию">Получить консультацию</button>
            <a class="button hero-secondary" href="#services">Наши услуги <img src="<?php echo esc_url( lec_asset( 'assets/link-arrow.svg' ) ); ?>" alt=""></a>
          </div>
        </div>
        <form class="estimate lead-form" data-lead-form data-kind="estimate" method="post" aria-labelledby="estimate-title">
          <p class="estimate-eyebrow">▪&nbsp; Онлайн-расчёт</p>
          <h2 id="estimate-title">Расчёт стоимости подключения</h2>
          <div class="estimate-fields">
            <div hidden><input type="text" name="company_website" tabindex="-1" autocomplete="off"></div>
            <select class="line-field" name="object_type" aria-label="Тип объекта" required>
              <option value="" selected disabled>Тип объекта</option>
              <?php foreach ( lec_object_types() as $type ) : ?>
                <option value="<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $type ); ?></option>
              <?php endforeach; ?>
            </select>
            <input class="line-field" type="number" name="power" aria-label="Необходимая мощность, кВт" placeholder="Необходимая мощность, кВт" inputmode="decimal" min="0.01" max="1000000" step="any" required>
            <input class="line-field" type="text" name="name" aria-label="Ваше имя" placeholder="Ваше имя" autocomplete="name" required maxlength="100">
            <input class="line-field" type="tel" name="phone" aria-label="Номер телефона" placeholder="Номер телефона" autocomplete="tel" required maxlength="26">
            <input class="line-field" type="email" name="email" aria-label="Электронная почта (необязательно)" placeholder="Электронная почта (необязательно)" autocomplete="email" maxlength="254">
          </div>
          <button class="button estimate-submit" type="submit" disabled>Рассчитать <img src="<?php echo esc_url( lec_asset( 'assets/estimate-arrow.svg' ) ); ?>" alt=""></button>
          <div class="consent"><input id="estimate-consent" type="checkbox" name="consent" value="1" required><span><label for="estimate-consent">Согласие на обработку персональных данных</label><br><a class="consent-policy" href="#privacy-dialog" data-privacy aria-haspopup="dialog" aria-controls="privacy-dialog">Политика конфиденциальности</a></span></div>
          <p class="form-status" aria-live="polite" role="status"></p>
        </form>
      </div>
    </section>
