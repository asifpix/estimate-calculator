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
define( 'DB_NAME', 'projects_estimate_calculator' );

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
define( 'AUTH_KEY',         ';#U,>iDVzF+JL.xE./&nOAg~*mLbzj9WfR_0m)z(5h1g} 2/!S93q2M<PLD zaMO' );
define( 'SECURE_AUTH_KEY',  'SAq-OD@ 4j N#s$p!VIK57ks4n^{$$L[9U}a![4np1{2+F05w!73qeI:pz9ZhJ*0' );
define( 'LOGGED_IN_KEY',    '#H+GIL5#[#CS>19V?M%x)z|(~|/[m^Zo3#a]f_`*n&oF+*%919@|>5xVPoM#+8jK' );
define( 'NONCE_KEY',        'f2h.*O^hIR]ALG1SiKnlX-kK^fTl6JeOaj:aZ+OM*oN_6ds3-x,:wA`G1~j  }Sp' );
define( 'AUTH_SALT',        '=Zjb-ip e?bU1XDS:)`!Rkp+Yo818VMs@3j[LjZ}K0psTA.tweYTz+s)KE-Z5ua5' );
define( 'SECURE_AUTH_SALT', 'Zu-<`uaVwR[XTqtQOT?a_WiPr)]:@fux]x-8qQ]R<JNU@=r,]CrlKsKRu[=X6Zb=' );
define( 'LOGGED_IN_SALT',   'A*OGoHAt]qa1{a07~rh2iLUac; 3m^G ~KZ!3w*?Gi+4I}A^`mM:EzFUzP~Nw+@I' );
define( 'NONCE_SALT',       'C!lf[XI85FSs4LJQVCAsF3Gac7M^ZL|js}V!0#i,J9Jn6vN#]gb5!z0<J9bm jY+' );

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
$table_prefix = 'esmc26_';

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
