<?php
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
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'mehnaz-theme' );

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
define( 'AUTH_KEY',         'ywv2uK&Hd=McGPAK.^!c|m&Qu}w{asP]^+qlVO|!ub(ayhLe1&wvy:3NjYkkOI}u' );
define( 'SECURE_AUTH_KEY',  'qt>wi.i-3D2_3/*zldf(H{3]+=UTA0z0oH|5,eWH1=Ku,uK8jz8ZG`Q[9jiUmS_L' );
define( 'LOGGED_IN_KEY',    ';?ab^Mg[#QDsM-^7|#+)p/?_1,S!R*27{<LQCI;X!t@q(%{>mN?sH^Hx,57kyRO ' );
define( 'NONCE_KEY',        '^@Q%~+0vP-+?Q<F}e]_;3m@B= Uv{XbvLPWS2X7ZUfU=Y%SaP&t_ArpXX3z&!=lN' );
define( 'AUTH_SALT',        'XpNl>Y.SB4VVg2d6740?le[@>_3VKHErTWr!CBP;Iv@IT-#%9iACEvZ1NzXiQPFH' );
define( 'SECURE_AUTH_SALT', 'yzyK,[9eCkB}Tmrh+BNa){SzEtHu$zP60GcJ?9mR{6(1#N%Y@U8q$j_[b:L6oF|n' );
define( 'LOGGED_IN_SALT',   'y{vTA&Gg($C!p~w#YFA^^BEIPg^OYL%lN`=fCY-I.xBa]#q3u@}`PWFj]%;qt;%Q' );
define( 'NONCE_SALT',       'MFdOFch%r;bE9?*FMy`{MVjic+~jG s5)k{|BZ8++MwEl.}5p1&oI?&JIBVS7GZZ' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
