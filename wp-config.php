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
define( 'DB_NAME', 'wordpress_profile' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'admin' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3308' );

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
define( 'AUTH_KEY',         '2w{*+D1U!.a4Vv}@H|/X6CK<VumdXx<4g!n0s;FZQ%pcBD{el|5k@a}5[nH-k#/}' );
define( 'SECURE_AUTH_KEY',  'EU18MTEL0*6w_;J/?gJqH&0+yGg>>rlpDn/3)efd)UWo?mWBzpxKsHhZ{hy)=8VQ' );
define( 'LOGGED_IN_KEY',    'Q0E^7auA?NCk1ryJ>,qlxQemf|mZCgtq0*x0R3>xQ o{4{ca[?pB%rz2^q)zM%#P' );
define( 'NONCE_KEY',        '*V> n=_!<O7Khjq[OhPA<^<K622UlRWdjiCT|c@q7[PudDoYz$M<sn]+T[UBU_t@' );
define( 'AUTH_SALT',        'i1ah}u{S^q${cdq![8ckIt8D}7l6!2*?C9@)#>=N@ag`S#9ziH9U9t@xyg67iHVc' );
define( 'SECURE_AUTH_SALT', '+xV>5--yW3G?=!eCc5@6VfYK.[PZNG;`,)p_YM=zsYWR~>qz*s]K+pb^br,} SOb' );
define( 'LOGGED_IN_SALT',   '!I/;HlGU2l#|/Q:]Qv6#&.cMwF23WdV>wn3$m9[I,i*TbJ`y7j-#lCCIP{83$JVp' );
define( 'NONCE_SALT',       'mrI^L 7`WjpOwrJFGktX79/jrn^a~^#XP3;vy4l3#/Gq$Ah  zOymy*~}5Bs]MGX' );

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
