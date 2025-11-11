<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'FLo]DL/NCsh3D4+>^j{*{IH@W:q4]Q><e%{6W]W}Qu+=fG):@(4Q[:@}v>])4h8.' );
define( 'SECURE_AUTH_KEY',  '(2d%.ElW_@HPl_j GQkW[B[ Wb4}A~kn&EaWPklkA9~YRqCh$cqZ?rt4Q#CV2eU]' );
define( 'LOGGED_IN_KEY',    'atRub:Tmt.nmEG0tpn//TzWY-7NAfX(trXe~_vG zu(Q ,<P8.F*KG^R= 5IXr@r' );
define( 'NONCE_KEY',        'hjt(g U4?b#)^B.{G%v+[6)w(.V9*H_~)8ImPg)hMLO@Ki`6etfF9UhkMI<kb$_z' );
define( 'AUTH_SALT',        '_In9ho`3f*gxi_~WS!=UUxz7`m6^_=.Z9TsQ{+[OoTwho^}0{^m@tq=_YeB3 3R&' );
define( 'SECURE_AUTH_SALT', '&JD{VCkJ]KR]Aa&%zwC:cIgvEq>9Pxje_C+o.g4eQMpJ>xM^#m2RU5ON>Jy44A0i' );
define( 'LOGGED_IN_SALT',   'N%O39sBay-/<$,}C`78+G7VxkrNhmPR{$E#4zCWa[V}$:HwGCpwM3R1w[x/BgPKY' );
define( 'NONCE_SALT',       '5)Z%cd?*O)-wv(F{av)y{}mxpxZ1i<RM|gx`T>KiW9%/Ng%2l?Xv/Id=~9A?,36[' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
