<section class="reviews" id="reviews" aria-labelledby="reviews-title">
      <div class="container">
        <div class="section-heading">
          <h2 id="reviews-title">Отзывы</h2>
          <a class="review-source" href="<?php echo esc_url( lec_setting( 'reviews_url' ) ); ?>" target="_blank" rel="noopener">Яндекс Карты&nbsp; · &nbsp;5,0&nbsp;&nbsp;&nbsp; <span class="external-arrow" aria-hidden="true"></span></a>
        </div>
        <div class="review-track" id="review-track" tabindex="0" aria-label="Карточки отзывов">
          <article class="review-card">
            <header class="review-header">
              <img class="avatar" src="<?php echo esc_url( lec_asset( 'assets/review-maria.png' ) ); ?>" width="48" height="48" alt="" loading="lazy">
              <div class="review-author"><h3>Мария Соколова</h3><time datetime="2025-11-20">20 ноября 2025</time></div>
              <div class="rating"><img src="<?php echo esc_url( lec_asset( 'assets/rating-star.svg' ) ); ?>" alt="">5,0</div>
            </header>
            <p>Компания помогла разобраться с документами после раздела участка. Подключение заняло около полугода. Всё это время сотрудники сообщали, на каком этапе работы.</p>
            <a href="<?php echo esc_url( lec_setting( 'reviews_url' ) ); ?>" target="_blank" rel="noopener">Читать отзыв <span class="external-arrow" aria-hidden="true"></span></a>
          </article>
          <article class="review-card">
            <header class="review-header">
              <img class="avatar" src="<?php echo esc_url( lec_asset( 'assets/review-yulia.png' ) ); ?>" width="48" height="48" alt="" loading="lazy">
              <div class="review-author"><h3>Юля Набокова</h3><time datetime="2025-11-20">20 ноября 2025</time></div>
              <div class="rating"><img src="<?php echo esc_url( lec_asset( 'assets/rating-star.svg' ) ); ?>" alt="">5,0</div>
            </header>
            <p>Подключали 15 кВт по льготе для многодетной семьи. Менеджер объяснил порядок действий, а документы удалось передать дистанционно.</p>
            <a href="<?php echo esc_url( lec_setting( 'reviews_url' ) ); ?>" target="_blank" rel="noopener">Читать отзыв <span class="external-arrow" aria-hidden="true"></span></a>
          </article>
          <article class="review-card">
            <header class="review-header">
              <img class="avatar" src="<?php echo esc_url( lec_asset( 'assets/review-vera.png' ) ); ?>" width="48" height="48" alt="" loading="lazy">
              <div class="review-author"><h3>Вера Максименко</h3><time datetime="2025-11-20">20 ноября 2025</time></div>
              <div class="rating"><img src="<?php echo esc_url( lec_asset( 'assets/rating-star.svg' ) ); ?>" alt="">5,0</div>
            </header>
            <p>Помогли составить заявку на подключение участка и сопровождали процесс до получения документов от энергоснабжающей организации.</p>
            <a href="<?php echo esc_url( lec_setting( 'reviews_url' ) ); ?>" target="_blank" rel="noopener">Читать отзыв <span class="external-arrow" aria-hidden="true"></span></a>
          </article>
        </div>
        <div class="review-pagination" aria-label="Выбрать отзыв" hidden>
          <img src="<?php echo esc_url( lec_asset( 'assets/review-pagination.svg' ) ); ?>" alt="">
          <button type="button" aria-label="Первый отзыв" aria-controls="review-track" aria-pressed="true"></button>
          <button type="button" aria-label="Второй отзыв" aria-controls="review-track" aria-pressed="false"></button>
          <button type="button" aria-label="Третий отзыв" aria-controls="review-track" aria-pressed="false"></button>
        </div>
        <details class="review-card review-widget">
          <summary>Все отзывы на Яндекс Картах</summary>
          <iframe
            src="https://yandex.ru/maps-reviews-widget/154634449466?comments"
            title="Отзывы о ЛенЭнергоКонсалт на Яндекс Картах"
            width="560"
            height="800"
            loading="lazy"></iframe>
          <a href="<?php echo esc_url( lec_setting( 'reviews_url' ) ); ?>" target="_blank" rel="noopener">ЛенЭнергоКонсалт на Яндекс Картах <span class="external-arrow" aria-hidden="true"></span></a>
        </details>
      </div>
    </section>
