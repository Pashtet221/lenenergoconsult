<section class="services" id="services" aria-labelledby="services-title">
  <div class="container">
    <div class="section-heading services-heading">
      <h2 id="services-title">Наши услуги</h2>
      <p>Поможем с подключением, документами<br> и работами на объекте.</p>
    </div>
    <div class="service-grid">
      <?php foreach ( lec_services() as $index => $service ) : ?>
        <?php
        list( $default_title, $default_description, $file, $crop ) = $service;
        $prefix = 'lec_service_' . ( $index + 1 ) . '_';
        $title = get_theme_mod( $prefix . 'title', $default_title );
        $description = get_theme_mod( $prefix . 'description', $default_description );
        $custom_image = wp_get_attachment_image( absint( get_theme_mod( $prefix . 'image', 0 ) ), 'large', false, array( 'alt' => '', 'loading' => 'lazy' ) );
        $image_class = $custom_image ? 'service-image' : trim( 'service-image ' . $crop );
        ?>
        <article class="service-card">
          <div class="<?php echo esc_attr( $image_class ); ?>">
            <?php if ( $custom_image ) : ?>
              <?php echo $custom_image; // Generated and escaped by WordPress. ?>
            <?php else : ?>
              <img src="<?php echo esc_url( lec_asset( 'assets/' . $file ) ); ?>" alt="" loading="lazy">
            <?php endif; ?>
          </div>
          <div class="service-body">
            <h3><?php echo esc_html( $title ); ?></h3>
            <p><?php echo esc_html( $description ); ?></p>
            <button class="button service-button" type="button" data-request="Получить консультацию" data-topic="<?php echo esc_attr( $title ); ?>">Получить консультацию <img src="<?php echo esc_url( lec_asset( 'assets/link-arrow.svg' ) ); ?>" alt=""></button>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
