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
define( 'DB_NAME', 'calculator' );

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
define( 'AUTH_KEY',         '7X6,Y#,(C)Lri`$SPGV4vyadZpB3#us*Gib: |!!TFO1KNK|Mlxj7&QZvi,Kgs2j' );
define( 'SECURE_AUTH_KEY',  ' |ks.y @h,Fuv(-`77FMC}S@C&NZ;1Vuj3fc}PLySsKmmBo=JU 2nG|n{fxJmwz3' );
define( 'LOGGED_IN_KEY',    'Z<VZM<8C+!?6gbM$p->9A=]}<bP@5F0G[=f#T<k~G0DFH59>Dr2ot}snq{bR/Y )' );
define( 'NONCE_KEY',        'Aax&^XIpSz%)X+ ANkwf;rAHp ^lxET1L}^tqf! k:{O[3Y5.EhBY61cP6qM91a{' );
define( 'AUTH_SALT',        'IslA}tRk0p|8>mb}Vs/O(G>TrAU}dvo%?,[j54>^yr]xXBh3,fPB5dHB.WZ>i3mA' );
define( 'SECURE_AUTH_SALT', 'B]y)-wjC$9E!5JaG&Xk@E#i9Rwn0 f21Ihu&0.]^B-cJQBGhcE5Fuw}M{Jf B 2-' );
define( 'LOGGED_IN_SALT',   'GIb%`PxZVfJ[l7K8qPNq9ZA-^_w[<H})rYx^y!pl0q154Ob@%}K5A/|:n(zHP-*Y' );
define( 'NONCE_SALT',       'u}Vx]ko7LA(6#oXe[_a9GPY |V@RuDLbt0=,mn[zj9]cN6~tC@=./sDiH:hQEg.n' );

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
