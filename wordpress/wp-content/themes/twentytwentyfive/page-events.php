<?php
/* Template Name: Event List FSE Compatible */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style id="global-styles-inline-css">
      <?php echo wp_get_global_stylesheet(); ?>
      <?php echo wp_get_global_stylesheet( array( 'variables' ) ); ?>
    </style>

    <?php wp_head(); ?>
    <style>
        .event-list-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }
        .event-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-top: 2rem;
        }
        .event-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .event-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .event-info {
            padding: 16px;
        }
        .event-info h2 {
            margin-top: 0;
            font-size: 1.25rem;
            color: #222;
        }
        .event-btn {
            display: inline-block;
            margin-top: 10px;
            background-color: #1a73e8;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
        }
        .event-btn:hover {
            background-color: #0f5bd2;
        }
    </style>
</head>
<body <?php body_class(); ?>>

<?php block_template_part( 'header' ); ?>

<main class="event-list-container">
    <!-- tampilkan konten halaman bawaan (gambar, teks, dsb) -->
    <div class="page-content">
        <?php
        while ( have_posts() ) : the_post();
            the_content();
        endwhile;
        ?>
    </div>

    <h1 class="wp-block-heading" style="text-align:center;">Daftar Event</h1>
    <div class="event-grid">
        <?php
        $args = array(
            'post_type' => 'events',
            'posts_per_page' => -1
        );
        $query = new WP_Query($args);

        if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();
                $event_datetime = get_post_meta(get_the_ID(), 'event_datetime', true);
                $event_location = get_post_meta(get_the_ID(), 'event_location', true);
                $event_price = get_post_meta(get_the_ID(), 'event_price', true);
                $event_banner = get_post_meta(get_the_ID(), 'event_banner', true);
                ?>
                <div class="event-card">
                    <img src="<?php echo esc_url(wp_get_attachment_url($event_banner)); ?>" alt="<?php the_title_attribute(); ?>">
                    <div class="event-info">
                        <h2><?php the_title(); ?></h2>
                        <p><?php echo wp_trim_words(get_the_content(), 15); ?></p>
                        <p><strong>Tanggal:</strong> <?php echo esc_html($event_datetime); ?></p>
                        <p><strong>Lokasi:</strong> <?php echo esc_html($event_location); ?></p>
                        <p><strong>Harga:</strong> Rp <?php echo number_format($event_price); ?></p>
                        <a class="event-btn" href="<?php echo esc_url(site_url('/index.php/events-detail?id=' . get_the_ID())); ?>">Lihat Detail</a>
                    </div>
                </div>
                <?php
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p>Belum ada event.</p>';
        endif;
        ?>
    </div>
</main>

<?php
block_template_part( 'footer' );
wp_footer();
?>
</body>
</html>
