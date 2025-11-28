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
define( 'DB_NAME', 'projetogu' );

/** Database username */
define( 'DB_USER', 'projetogu' );

/** Database password */
define( 'DB_PASSWORD', 'gUsT63j92jd' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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

define('AUTH_KEY',         ']5?nxxBJ+4L!(@,O2^qC(Fq<]#<j,U2^+3T|j@iKb>{Y>Bo>ElmlIL]n2gji4r?7');
define('SECURE_AUTH_KEY',  'HIiTh.&V2O}>bF|f]z-z0}u-1}O|$ Pdaa +%`j#BW:_-KyDu@iE=32-(2I.>jiV');
define('LOGGED_IN_KEY',    'yB7-ddop2n,S^_x4:qW]Ft,){As(ziKPj.gTd8[F7ujKvjFg&%BR]o7O{+)mbD~z');
define('NONCE_KEY',        '-Q&f^HN?Hnv:ni|vcI)z >^r~ew+:Q%p~KkiGl3<{HLvmu44Ej`hx6WQlpzwamQB');
define('AUTH_SALT',        '-h:|9?N51g)5l%RB*&Vkoy$/D!2NHJ2lN ,uAUgLXPH7caB+87s~5QRH}S3Wu(vU');
define('SECURE_AUTH_SALT', 'kElqW70>8u[6c%tM3uG)6-<o9|4T0P8PK{NUt^;{?i*9c|SqyOLz<VBW|$:~*8l#');
define('LOGGED_IN_SALT',   'T:EonQ2:;b!a|l/G=Ga~j|%bs53a9%c0+3v&8pzCg.A25tcqJ.Aeam:nIg8Yz x(');
define('NONCE_SALT',       '?jWq0T|O-.N|sRFY#;[34M*Qs-GJ@-?6GCrJ=f|cPcFu>#ggP&MwRs}V6/q}*-_K');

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
