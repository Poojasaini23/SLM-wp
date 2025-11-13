<?php
define( 'WP_CACHE', true );
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u521485282_dYoNE' );

/** Database username */
define( 'DB_USER', 'u521485282_WUt48' );

/** Database password */
define( 'DB_PASSWORD', '1aoHigrvK2' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'RH@,};C_h7RBBQkyjwwX%ygYqNnm6/;*RA+$hfqDa.M+9U-rF|V(t+h$|&FsaHKY' );
define( 'SECURE_AUTH_KEY',   '6w10%Ve)34+`[8g2TVJ.6.>*b7SHei$ f7~2u.QifUCi>e;kyZVEYF;1r9yUZRH0' );
define( 'LOGGED_IN_KEY',     'J5#N5b2#IN1#rsv?lgEO[fo)8fBBzn,U-oKwXe=ub-4#eCCt&/w#Q{y]]N/]Q,/v' );
define( 'NONCE_KEY',         'fdQUhe#s:~x<L>~O8F1H_v5Nfp P2W*7ny.Z#Aw8/rld@db_`P/Oez@vo]y^&a}z' );
define( 'AUTH_SALT',         '=fJH@,ld9@TW|4Cgal++T[e,c*j}[H&16iUT:OLG0NhH2T9Mjn#w6jBbn N3.Bds' );
define( 'SECURE_AUTH_SALT',  'f;.3=Ui7f`cFWV4r]BJ;AnEotQqL}D&57G{L7:XrL=f<K;{,}JQ6WQ !ae3U#e/9' );
define( 'LOGGED_IN_SALT',    '^ P&mZ+d4hQGX-8 -vC{| }4tvW#`2 8M?aDUc:_}ESO`Xe*ZbYC61GD;FBI!<J]' );
define( 'NONCE_SALT',        '(fBJ>0Ms.11=<b 7FrdX.%%hHh8|.m`+xl2MYD16^!]-=zeTA<z@fL@NzA69)Qdn' );
define( 'WP_CACHE_KEY_SALT', 'QvT*Q!3/5BA`8h%!/>Fhu?m%).- .)Ugei!-znU1co/B[!!d4W-THBLiv SCSyK0' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'aso_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
