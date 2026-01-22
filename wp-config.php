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
define( 'DB_NAME', 'quantum-summit-wordpress' );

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

if ( !defined('WP_CLI') ) {
    define( 'WP_SITEURL', $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] );
    define( 'WP_HOME',    $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] );
}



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
define( 'AUTH_KEY',         'PK2Pc55sJDwQZNjwfQNOyIVeaT4rzk8KAvpn83R7BkRJ9f5MUPp9ztnIcaBixyTZ' );
define( 'SECURE_AUTH_KEY',  'DfmwS54jxqMUg6B87NwFke6tgAyGx3qB5zwVshBnB7nO0iyFso1XzqkhkAnHBwyk' );
define( 'LOGGED_IN_KEY',    'wGNbZiA5MaDIc39BTXdORpcTvkp9mSnrAyJwjiL0wwNj6aD6OjN19QizlsabKw1r' );
define( 'NONCE_KEY',        'vCg4jsEscTGisElY2ly4Oc4TfuBjykkrl1yFm8uhs2LxgkkRZMwtqmlU6CP3YHBr' );
define( 'AUTH_SALT',        'OR0DC70X0bEQprUzFNrZfJOqE1CigNXHdipXmlaCq5WtC9NQxKKHPvhOi8GN466J' );
define( 'SECURE_AUTH_SALT', 'maPwldpoOIc6RZRcut340irr5fTn7pzybXmSR2b4kzCHYBeWAkpwmWGcBeFAE9hW' );
define( 'LOGGED_IN_SALT',   '1YxChgctDdV8EcwHGnievtP1YTvbiCbAo4WkzwNRe8RDzlhors1LDt0EEEwKkmD3' );
define( 'NONCE_SALT',       'VfklN9ArWCbwlmhOUXxKawwhoM0dzEN0jwlrOs0KaTNIVZeVJerh7gOhUXW2a6tM' );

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
