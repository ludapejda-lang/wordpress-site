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
define( 'DB_NAME', 'magaz' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         '@J~xeUaJUBhJY+Jz0YVvo^e[2r$/C%<W5| QC2(-_U[wzIH]Fn==]KCs^*Q%uA!+' );
define( 'SECURE_AUTH_KEY',  '7?]rW]K<P4`=iBlH#1xu+7M%PQtzm-,@68{51v*RcQ= K/v7X4crgqMKC`F2g9|@' );
define( 'LOGGED_IN_KEY',    'Xa?`OH}{HljW^=+b Wr&+_7yen(Kj!do+{C$ OltmQ@KOF}lyP7tfdNf&z-^e;MI' );
define( 'NONCE_KEY',        'h5!NvQ}g}.ZP]jm7feu$@4()7`mFu-l@0m}+5N&;T3Et.:)7%TbgPL76Ik+7r<&f' );
define( 'AUTH_SALT',        '@-obCL~5{(?+&R?5{,6D^.G4Rn5hg?y+Wt]$_Q;kmWV~XC31%Zq,19oi)BLgCXPw' );
define( 'SECURE_AUTH_SALT', 'MkP7w4Jo(wyHA2(P#E(e*D}<6qe| 92v:sv@@Hum+sI7/^c#Y=7g{,:OImMeKkeF' );
define( 'LOGGED_IN_SALT',   'v6Oq*}w@=b4:oayH+N3GU &Aw6_3~6U~8j$G5a,fHzTOBH%(wg4cY59.mMX>R<KX' );
define( 'NONCE_SALT',       '+#qFsu;XaN]Y:XR[:wEy5OQ!ZyWRPz7vrkeMq8RwA#3IT0j$<xhBs?D7OYZzp0up' );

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
