<?php
// Begin AIOWPSEC Firewall
if (file_exists('/Users/sying/Desktop/shine/app/public/aios-bootstrap.php')) {
	include_once('/Users/sying/Desktop/shine/app/public/aios-bootstrap.php');
}
// End AIOWPSEC Firewall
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          'eA~$?7j = =?e -l%UF]A!<*_<xkO|;9p]dsFC]@p+sU=>KM[mF!s5soY?GYZq_U' );
define( 'SECURE_AUTH_KEY',   '62_xouN3eG)f?G>Q {AaJyS&{MIc4Fv4$_FdjGhzyz8VB@&qKF@U}%}a8<@JRWkz' );
define( 'LOGGED_IN_KEY',     'yrvk%5KHXggP2ks`451,$Vam{*yN`J^ZhrlY]*w|uRb|i8DA!wA(XP:@+RZ%;oEv' );
define( 'NONCE_KEY',         '^r%Kb;LNCE1:]]LrO8{$Z]=iw82liL*VkNE5 h 3QphAq|]1R,d[q&P,ujeFCwfm' );
define( 'AUTH_SALT',         'rwrwjBlHtgRh=IEkh~g~L,,)sI@T#}V[8;K^5?rArnN9~Y99k)#p*kMB{Wmd/r{c' );
define( 'SECURE_AUTH_SALT',  'Lf^3@<n2)&Tnk}8yP?6N}}]#8.+wX%gB)i@a43p3:)F:%%>*9/)G4T>g1mevMk3R' );
define( 'LOGGED_IN_SALT',    '5s>Im,(cLQS>e$jl!@Yg@nX-Wi^-]W`iw*$vy4GWw&f=dsud.+~~Qn,^CxTL=y%h' );
define( 'NONCE_SALT',        'Z<fx.z|<e;!#pQ:4Y5.TzXQ`f%wHgmxZpf1wx~kg2DZx0H:dnM!OO:MG^)jpwi(P' );
define( 'WP_CACHE_KEY_SALT', 'y#x|y^[)Yn**l?: GBpec[d9|EKq/=39?F%Amf/e}]iQI.%?1_65r.3S*nAXH-Qx' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'pkxno_';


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';//Disable File Edits
if (!defined('DISALLOW_FILE_EDIT')) { define('DISALLOW_FILE_EDIT', true); }