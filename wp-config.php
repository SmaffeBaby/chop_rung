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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wp_runglocal_db' );

/** Database username */
define( 'DB_USER', 'wp_runglocal_user' );

/** Database password */
define( 'DB_PASSWORD', 'wp_runglocal_pw' );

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
define( 'AUTH_KEY',          'G*L~1a>A7[TX+X~{rJ5t>Wqrf3Ci<Ul@:wJ2,k)`H)*Y8^}e{d*~~ohA%evS>p?4' );
define( 'SECURE_AUTH_KEY',   '%k!G|-ZbVJFH<je*<~/( ;>wH09Im7o3asKed<c9>X0/Y?OWT>/7b4x!f*B=MuUA' );
define( 'LOGGED_IN_KEY',     ')&>q1w .PO<8+@=7OP2w=A:2xURTg4YSeE.lyXPYt2!S(4pB}pU5)hqW%mb47P-0' );
define( 'NONCE_KEY',         'lnP4QSvCpaIhNkGNc|<A%nsx^b;Y 2WN`-Wh~^IReZVF8q_H#3brF#:x5JzLBT}U' );
define( 'AUTH_SALT',         'A.jir2-Cy.LcYkEk1S69eZj[0LWl577eB[2)qF7ENaKu)s<boUOPP)}mNXT?oE}R' );
define( 'SECURE_AUTH_SALT',  'L2Yui|Kai]n])jxs(B6z)|~4|XAs)R{NlmuB/xLZYK&HTKMc#4(_GK`bWYaH[.x^' );
define( 'LOGGED_IN_SALT',    'p{ISl6V{%b-}I+C[W/jdX@;QMx~z4M-R!/3U#ODn*u~2hVWR>EB9K#w=W>azPT/?' );
define( 'NONCE_SALT',        '[5vt+9EL2>Y!uD<ss(@Wf |TuuA$LeQzN$m7!sE)-{f>pKhODSlQjh|lp>n$Z Wq' );
define( 'WP_CACHE_KEY_SALT', 'J sfvv2D0w`n|8xf;VCVS!fuPIcw(,h/`/J7 n~E32bp{`SZaP,2 _oA#exDP}.3' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
