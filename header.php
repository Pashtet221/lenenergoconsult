<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-W9925NZL');</script>
  <!-- End Google Tag Manager -->
  <!-- Yandex.Metrika counter -->
  <script>
  (function (m, e, t, r, i) {
    m[i] = m[i] || function () { (m[i].a = m[i].a || []).push(arguments); };
    m[i].l = Date.now();

    for (var j = 0; j < e.scripts.length; j++) {
      if (e.scripts[j].src === r) return;
    }

    var tag = e.createElement(t);
    var first = e.getElementsByTagName(t)[0];
    tag.async = true;
    tag.src = r;
    first.parentNode.insertBefore(tag, first);
  })(window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

  ym(97753170, "init", {
    webvisor: true,
    clickmap: true,
    referrer: document.referrer,
    url: location.href,
    accurateTrackBounce: true,
    trackLinks: true
  });
  </script>
  <!-- /Yandex.Metrika counter -->
  <?php wp_head(); ?>
</head>
<body id="top" <?php body_class(); ?>>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W9925NZL" title="Google Tag Manager"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
  <?php wp_body_open(); ?>
  <noscript><div><img src="https://mc.yandex.ru/watch/97753170" style="position:absolute;left:-9999px" alt=""></div></noscript>
  <header class="site-header">
    <div class="container header-main">
      <a class="brand" href="<?php echo esc_url( lec_section_url( 'top' ) ); ?>"><strong><span>ЛЕНЭНЕРГО</span>КОНСАЛТ</strong><small>Подключение к электросетям</small></a>
      <div class="header-actions">
        <div class="socials header-socials">
          <a href="<?php echo esc_url( lec_setting( 'dzen_url' ) ); ?>" target="_blank" rel="noopener" aria-label="Дзен"><img src="<?php echo esc_url( lec_asset( 'assets/dzen-dark.svg' ) ); ?>" alt=""></a>
          <a href="<?php echo esc_url( lec_setting( 'max_url' ) ); ?>" target="_blank" rel="noopener" aria-label="MAX"><img src="<?php echo esc_url( lec_asset( 'assets/max-dark.svg' ) ); ?>" alt=""></a>
          <a href="<?php echo esc_url( lec_setting( 'telegram_url' ) ); ?>" target="_blank" rel="noopener" aria-label="Telegram"><img src="<?php echo esc_url( lec_asset( 'assets/telegram-dark.svg' ) ); ?>" alt=""></a>
        </div>
        <div class="header-phones">
          <a href="<?php echo esc_url( lec_phone_url( 'phone_main' ) ); ?>"><?php echo esc_html( lec_setting( 'phone_main' ) ); ?></a>
          <a href="<?php echo esc_url( lec_phone_url( 'phone_extra' ) ); ?>"><?php echo esc_html( lec_setting( 'phone_extra' ) ); ?></a>
        </div>
        <button class="button callback" type="button" data-request="Обратный звонок">Обратный звонок <img src="<?php echo esc_url( lec_asset( 'assets/callback-arrow.svg' ) ); ?>" alt=""></button>
      </div>
    </div>
    <div class="nav-bar">
      <div class="container nav-row">
        <nav class="main-nav" aria-label="Основная навигация">
          <?php lec_nav_links( 'primary' ); ?>
        </nav>
        <a class="mobile-phone" href="<?php echo esc_url( lec_phone_url( 'phone_main' ) ); ?>"><?php echo esc_html( lec_setting( 'phone_main' ) ); ?></a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu-panel"><img src="<?php echo esc_url( lec_asset( 'assets/menu.svg' ) ); ?>" alt="">Меню</button>
        <nav class="menu-panel" id="menu-panel" aria-label="Раскрывающееся меню" hidden>
          <?php lec_nav_links( 'primary' ); ?>
          <button type="button" data-request="Обратный звонок">Обратный звонок</button>
        </nav>
      </div>
    </div>
  </header>
