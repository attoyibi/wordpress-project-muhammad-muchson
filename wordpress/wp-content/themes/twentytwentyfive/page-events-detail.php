<?php
/* Template Name: Event Detail FSE Compatible */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style id="global-styles-inline-css">
      <?php echo wp_get_global_stylesheet(); ?>
      <?php echo wp_get_global_stylesheet(array('variables')); ?>
    </style>

    <?php wp_head(); ?>

    <style>
        .event-detail-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
        }
        .event-detail-container img {
            width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .event-detail-container h1 {
            font-size: 2.5em;
            color: #333333;
            border-bottom: 3px solid #ff6600;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .event-detail-container h2 {
            font-size: 1.6em;
            color: #555555;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        .event-detail-container ul {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
        }
        .event-detail-container ul li {
            background: #f9f9f9;
            padding: 10px 15px;
            border-left: 5px solid #ff9900;
            margin-bottom: 8px;
            border-radius: 4px;
        }
        .event-detail-container p {
            line-height: 1.7;
            color: #444;
        }
        #countdown {
            text-align: center;
            padding: 20px;
            border: 1px solid #eeeeee;
            border-radius: 8px;
            background-color: #f7f7f7;
            margin: 20px 0;
        }
        .countdown-timer-wrapper {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 10px;
            flex-wrap: wrap;
        }
        .countdown-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 60px;
        }
        .countdown-value {
            font-size: 3em;
            font-weight: bold;
            color: #ff6600;
            line-height: 1;
            margin-bottom: 5px;
        }
        .countdown-label {
            font-size: 0.9em;
            color: #666;
            text-transform: uppercase;
        }
        .countdown-separator {
            font-size: 3em;
            color: #333333;
            font-weight: 300;
            margin: 0 5px;
            align-self: flex-start;
            margin-top: -5px;
        }
        @media (max-width: 768px) {
            .event-detail-container {
                margin: 20px;
                padding: 15px;
            }
            .countdown-timer-wrapper {
                gap: 5px;
            }
            .countdown-value {
                font-size: 2.5em;
            }
            .countdown-separator {
                font-size: 2.5em;
                margin-top: 0;
            }
        }
        @media (max-width: 480px) {
            .countdown-timer-wrapper {
                flex-wrap: wrap;
                justify-content: space-around;
            }
            .countdown-item {
                min-width: 45px;
                margin: 5px 0;
            }
            .countdown-value {
                font-size: 2em;
            }
            .countdown-separator {
                display: none;
            }
        }
    </style>
</head>

<body <?php body_class(); ?>>

<?php block_template_part('header'); ?>

<!-- 🟩 Tambahkan wrapper ini agar layout sama dengan halaman utama -->
<div class="wp-site-blocks">
<main class="event-detail-container">
<?php
if (isset($_GET['id'])) {
    $event_id = intval($_GET['id']);
    $event = get_post($event_id);

    if ($event) {
        $event_datetime = get_post_meta($event_id, 'event_datetime', true);
        $event_location = get_post_meta($event_id, 'event_location', true);
        $event_price = get_post_meta($event_id, 'event_price', true);
        $event_banner = get_post_meta($event_id, 'event_banner', true);

        $dt = DateTime::createFromFormat('Y-m-d H:i:s', $event_datetime, new DateTimeZone('Asia/Jakarta'));
        $iso_datetime = $dt ? $dt->format('Y-m-d\TH:i:sP') : $event_datetime;
        ?>
        <img src="<?php echo esc_url(wp_get_attachment_url($event_banner)); ?>" alt="<?php echo esc_attr($event->post_title); ?>">
        <h1><?php echo esc_html($event->post_title); ?></h1>
        <p><?php echo apply_filters('the_content', $event->post_content); ?></p>
        <ul>
            <li><strong>Tanggal:</strong> <?php echo esc_html($event_datetime); ?></li>
            <li><strong>Lokasi:</strong> <?php echo esc_html($event_location); ?></li>
            <li><strong>Harga:</strong> Rp <?php echo number_format($event_price); ?></li>
        </ul>

        <h2>Hitung Mundur ke Event:</h2>
        <div id="countdown">Loading...</div>

        <script>
        const eventDateStr = "<?php echo esc_js($event_datetime); ?>";
        const eventDate = new Date(eventDateStr).getTime();
        const countdownEl = document.getElementById("countdown");

        const timer = setInterval(() => {
            const now = new Date().getTime();
            const distance = eventDate - now;

            if (distance < 0) {
                clearInterval(timer);
                countdownEl.innerHTML = "<strong>Event Sedang Berlangsung atau Sudah Selesai!</strong>";
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            countdownEl.innerHTML = `
                <div class="countdown-timer-wrapper">
                    <div class="countdown-item">
                        <span class="countdown-value">${days}</span>
                        <span class="countdown-label">Hari</span>
                    </div>
                    <span class="countdown-separator">:</span>
                    <div class="countdown-item">
                        <span class="countdown-value">${hours}</span>
                        <span class="countdown-label">Jam</span>
                    </div>
                    <span class="countdown-separator">:</span>
                    <div class="countdown-item">
                        <span class="countdown-value">${minutes}</span>
                        <span class="countdown-label">Menit</span>
                    </div>
                    <span class="countdown-separator">:</span>
                    <div class="countdown-item">
                        <span class="countdown-value">${seconds}</span>
                        <span class="countdown-label">Detik</span>
                    </div>
                </div>
            `;
        }, 1000);
        </script>
        <?php
    } else {
        echo "<p>Event tidak ditemukan.</p>";
    }
} else {
    echo "<p>ID event tidak diberikan.</p>";
}
?>
</main>
</div> <!-- 🟩 penutup wrapper wp-site-blocks -->

<?php block_template_part('footer'); wp_footer(); ?>
</body>
</html>
