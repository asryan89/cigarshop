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
define( 'DB_NAME', 'cigars' );

/** Database username */
define( 'DB_USER', 'r00t' );

/** Database password */
define( 'DB_PASSWORD', 'Kepdat_2015' );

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
define( 'AUTH_KEY',         'U8p])>>=e[jeyzA2l@_=~?xL.$Q!UqbFn8mtgUa5]CX~qW&gye+uqhGD(kWOS~O_' );
define( 'SECURE_AUTH_KEY',  'fhU462NmGZrOD`..iIY}0H!MtOy7B{hdR6sqwIFx[FJPeMMIi,VgRdki>66!;+4/' );
define( 'LOGGED_IN_KEY',    'o2C<aHC3>XdCRPlA7mV4YjR-a}!;{:Dv{UQc;@??(&^.l5,hHk{],AUX(QB[ynyj' );
define( 'NONCE_KEY',        ' <gd;X!31EmnLD;fbI]|qV2q%,(^,5@~RL)H840{spCE4EfI)C0DWeX+}M~|s2<7' );
define( 'AUTH_SALT',        ';~>xNz.pOPHn 7*O7tb<-hlKhMpM(os5AXTr#(BF!SOn:pr,u4|VY(eM7`N0kMk#' );
define( 'SECURE_AUTH_SALT', 'YHHPJj%R)^iAw<AV^)W>E$APdpc/ZDa`aL]{/fmRqF}nVx{}pZ>gl;_zs^G3Ax*a' );
define( 'LOGGED_IN_SALT',   '@,fD`oB-B}:m,grn6GuQ/J@>xCh_^U.7@3OZ&lH:R4P4*f%2mQ:}d!X?2Yodf/J!' );
define( 'NONCE_SALT',       '/NyZNP~q7b:sbJ!88PxuFa<SY0G|~GF[6L!U0fNMEc7`Z${F) o{:ds8mUshP]qn' );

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
