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
define( 'DB_NAME', 'gogoy' );

/** Database username */
define( 'DB_USER', 'dariya' );

/** Database password */
define( 'DB_PASSWORD', '123456' );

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
define( 'AUTH_KEY',         'm~%<Mgt!/F0S-u8X)hr_CzkOlRvxt#KnlLw:0g{A)hLYdh(Kd^hF[E]K=4%Eu,A#' );
define( 'SECURE_AUTH_KEY',  'UoI&ff0}<XrS2OGuhN*s1w&d836M[srGffV*dQd{=4(Ba< 8a5u!~riRkI(4Vw.(' );
define( 'LOGGED_IN_KEY',    'Ch3UEgn%^re5wo}j8^Xy?|FLFzGd4@8+#$mm2K,&ya2cTFnoq-B~Cpl{`8a9s=}G' );
define( 'NONCE_KEY',        'E!hwNSg~g}/wwcJ=3)z]@PC@WV^+I)W2ZO@Ig:r Rd9HF{%yF&d~jb^9hiN`,x%}' );
define( 'AUTH_SALT',        '3}GG?:btkj(k{cu^jO7ooG4UTeGw)>dULk4^u:.?-W0QB6M)XfaiIAkXdS6jp{aU' );
define( 'SECURE_AUTH_SALT', ')*Lz+~~GmMY2^l-GwKe hb{HH/cV+d44H8tvcg{U*b8So/q`7[r6CCi1BCu/U&2x' );
define( 'LOGGED_IN_SALT',   'YP+sL5T4#)qk^ QN&/8FY(lZQ1II&@1a0*d;(uwrq^c5,HJxx$A:+)ywBH qL4bF' );
define( 'NONCE_SALT',       'Sg]XUTHEVvwVt$U=P]2Wv1c{nHOi;rmRO$8{1|N9CD|H<z|34F#Nsq}hA7A7~>D*' );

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
