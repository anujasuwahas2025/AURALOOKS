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
define( 'DB_NAME', 'aura looks' );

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
define( 'AUTH_KEY',         '(jO S1QYdL[`Kh%Oo>Z:i:SH)+82`|(vjVb[@MNyV7W1NeyNX+9^4]pR;SO05+)i' );
define( 'SECURE_AUTH_KEY',  'Q`?1DG)c&c4;5#wL-BF,iF.GrKN]k;w(|vA>(KtUL~;1R>f-l$Iha+WZc&Aj,cP1' );
define( 'LOGGED_IN_KEY',    'YD<Om[:~TD>^u*L6tvZoST@:2H70=#4 ifX}QgB7l wwCI#=C+>1$*M6KcHL3KQ(' );
define( 'NONCE_KEY',        'em3H={m ?bX#fVGGt8TJnIHP.eb}]Yz!Gt@nYNc)E{F3#mC-e#As5/Q[pv%6Lo}b' );
define( 'AUTH_SALT',        'm_[UM:daT%%H2s1gKD,-*hD1cma}Lx(ya)8d$8<&a&$/7?o[mdYqNFTFJjrzHN3d' );
define( 'SECURE_AUTH_SALT', 'F 92 GM}i;XP0cx$iZzFmN=3t00vG:pK[QWf-E;hIZUcyw27O<0n^D&X7CxmF7U=' );
define( 'LOGGED_IN_SALT',   '2BGpCqJH:w,C|G%b@XC,xAIiU(zL#ns5ku|99`T&(4nz<Uv)k<E%iMJRjT/E{Q&E' );
define( 'NONCE_SALT',       '^7!pM23pOsjOW4lMs|~./(RC[YOR.2*T|_CGSv9fj2y0FN: GH@ &7f6*=;:Z PG' );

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
$table_prefix = 'al_';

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
