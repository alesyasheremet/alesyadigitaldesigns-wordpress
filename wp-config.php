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
define( 'DB_NAME', 'wordpress_db' );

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
define( 'AUTH_KEY',         's#n9y-<T|I_d~54FCz^,7d5jt&: J XN+Zw/R&|>}%gIk14!*pyT!d#ka.YNdi2P' );
define( 'SECURE_AUTH_KEY',  '[#{Y0`^C)q&L{aGrZVw0Kgz#H.]tlx5K{TndL0}>!]sh}fSw9edx8t/YTv*|9[PH' );
define( 'LOGGED_IN_KEY',    'Hx?tc>Tl3/OZFF6[&9{xp.}B7(MNLg8;Akb|$+<$=R6u>O,3ptv+C3dyz` k/HGH' );
define( 'NONCE_KEY',        '_UpN5i*,@z6WPd17u+Z%r}2](^/zf_dLR6s`df-I?2d~%JPg^as6!xefsoDBj?]P' );
define( 'AUTH_SALT',        'R9^4H8nE!>,0n1aLZ4Dr7#Oh0i=vD{+f5U*.ez;#yi++2~z!8<azFy~I1~zx0~aH' );
define( 'SECURE_AUTH_SALT', '-4!v;m{(4p@Y&X3z^eqgqrdFhOZY3x1KuqLOBsa$ ^)y]?qH*jKY9i<!-|B$0uaS' );
define( 'LOGGED_IN_SALT',   'K>vMQyK!Wx<Sp.9$2|?t2B.6u9LKT|uyxbP(j`Q>$I86I)T]S`H-90UnTnsys!gg' );
define( 'NONCE_SALT',       '.fD~+}Vw/d$q{|1hn2[`P?pxh]K?U*UB/f(xG*x,QVL&wB=JAKl.!/q)KOL`JbL^' );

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
