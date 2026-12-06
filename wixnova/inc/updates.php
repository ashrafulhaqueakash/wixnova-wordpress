<?php
/**
 * Wixnova one-click theme updates (v2.0.4).
 *
 * Minimal, dependency-free update checker built only on WordPress core
 * APIs — no bundled update library. How it works:
 *
 *  1. WordPress asks for theme updates (Dashboard > Updates). This file
 *     fetches a small JSON file from the update server, compares its
 *     version with the installed theme, and reports a newer version.
 *  2. The user clicks "Update" — WordPress downloads the release zip
 *     from GitHub Releases and replaces the theme folder in place.
 *  3. GitHub names extracted release folders
 *     `wixnova-wordpress-<tag>/`, so the upgrader_source_selection
 *     filter renames the folder to `wixnova` before WordPress installs
 *     it — otherwise the update would land in a wrong folder and the
 *     old theme would stay active.
 *
 * The update server is just update.json in the public GitHub repo
 * ashrafulhaqueakash/wixnova-wordpress (raw.githubusercontent.com).
 * No internet / unreachable server: every function fails gracefully,
 * nothing fatal, no admin spam.
 *
 * @package Wixnova
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Default update-server URL (filterable, and editable on the Updates page). */
function wixnova_update_json_url() {
    $default = 'https://raw.githubusercontent.com/ashrafulhaqueakash/wixnova-wordpress/main/update.json';
    $saved   = get_option( 'wixnova_update_json_url', '' );
    $url     = $saved ? $saved : $default;
    return apply_filters( 'wixnova_update_json_url', $url );
}

/** Installed theme version, read from style.css. */
function wixnova_installed_version() {
    $theme = wp_get_theme( 'wixnova' );
    return $theme->exists() ? (string) $theme->get( 'Version' ) : '0';
}

/**
 * Fetch + validate the remote update JSON.
 * Cached in a transient for 12 hours; $force skips the cache.
 * Returns an array (name, slug, version, requires, tested,
 * requires_php, homepage, download_url, sections) or false on any
 * failure (no internet, bad HTTP status, invalid JSON, missing fields).
 */
function wixnova_get_update_info( $force = false ) {
    $key = 'wixnova_update_info';
    if ( ! $force ) {
        $cached = get_transient( $key );
        if ( is_array( $cached ) && ! empty( $cached['version'] ) ) {
            return $cached;
        }
    }

    $response = wp_remote_get( wixnova_update_json_url(), array( 'timeout' => 10 ) );
    if ( is_wp_error( $response ) ) {
        return false;
    }
    if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
        return false;
    }
    $data = json_decode( wp_remote_retrieve_body( $response ), true );
    if ( ! is_array( $data ) || empty( $data['version'] ) || empty( $data['download_url'] ) ) {
        return false;
    }
    if ( 'wixnova' !== (string) ( isset( $data['slug'] ) ? $data['slug'] : '' ) ) {
        return false;
    }

    $info = array(
        'name'         => isset( $data['name'] ) ? (string) $data['name'] : 'Wixnova',
        'slug'         => 'wixnova',
        'version'      => (string) $data['version'],
        'requires'     => isset( $data['requires'] ) ? (string) $data['requires'] : '',
        'tested'       => isset( $data['tested'] ) ? (string) $data['tested'] : '',
        'requires_php' => isset( $data['requires_php'] ) ? (string) $data['requires_php'] : '',
        'homepage'     => isset( $data['homepage'] ) ? esc_url_raw( (string) $data['homepage'] ) : '',
        'download_url' => esc_url_raw( (string) $data['download_url'] ),
        'sections'     => isset( $data['sections'] ) && is_array( $data['sections'] ) ? $data['sections'] : array(),
    );
    set_transient( $key, $info, 12 * HOUR_IN_SECONDS );
    return $info;
}

/** Tell WordPress about a newer version (Dashboard > Updates). */
add_filter( 'pre_set_site_transient_update_themes', 'wixnova_check_theme_update' );
function wixnova_check_theme_update( $transient ) {
    if ( ! is_object( $transient ) ) {
        return $transient;
    }
    if ( empty( $transient->checked ) || ! is_array( $transient->checked ) ) {
        return $transient;
    }
    $info = wixnova_get_update_info();
    if ( ! $info ) {
        return $transient;
    }
    if ( version_compare( $info['version'], wixnova_installed_version(), '>' ) ) {
        $transient->response['wixnova'] = array(
            'theme'       => 'wixnova',
            'new_version' => $info['version'],
            'url'         => $info['homepage'] ? $info['homepage'] : 'https://wixnova.com',
            'package'     => $info['download_url'],
            'requires'    => $info['requires'],
            'tested'      => $info['tested'],
            'requires_php' => $info['requires_php'],
        );
    }
    return $transient;
}

/** "View version details" — feed the theme-information screen from the same JSON. */
add_filter( 'themes_api', 'wixnova_theme_information', 10, 3 );
function wixnova_theme_information( $result, $action, $args ) {
    if ( 'theme_information' !== $action ) {
        return $result;
    }
    if ( ! is_object( $args ) || 'wixnova' !== (string) ( isset( $args->slug ) ? $args->slug : '' ) ) {
        return $result;
    }
    $info = wixnova_get_update_info();
    if ( ! $info ) {
        return $result;
    }
    $theme = wp_get_theme( 'wixnova' );
    return (object) array(
        'name'         => $info['name'],
        'slug'         => 'wixnova',
        'version'      => $info['version'],
        'author'       => $theme->exists() ? (string) $theme->get( 'Author' ) : 'Wixnova',
        'author_profile' => 'https://wixnova.com',
        'requires'     => $info['requires'],
        'tested'       => $info['tested'],
        'requires_php' => $info['requires_php'],
        'homepage'     => $info['homepage'],
        'download_link' => $info['download_url'],
        'sections'     => array(
            'description' => isset( $info['sections']['description'] ) ? (string) $info['sections']['description'] : '',
            'changelog'   => isset( $info['sections']['changelog'] ) ? (string) $info['sections']['changelog'] : '',
        ),
    );
}

/**
 * Rename the extracted update folder to `wixnova`.
 * GitHub release zips extract as wixnova-wordpress-v2.0.4/ (or similar);
 * without this the update would install into a wrong folder and the old
 * theme would stay active. A zip that already has a top-level wixnova/
 * folder is left alone. Only acts for our own theme update.
 */
add_filter( 'upgrader_source_selection', 'wixnova_upgrader_source_selection', 10, 4 );
function wixnova_upgrader_source_selection( $source, $remote_source, $upgrader, $hook_extra ) {
    $is_ours = false;
    if ( is_array( $hook_extra ) && isset( $hook_extra['theme'] ) && 'wixnova' === (string) $hook_extra['theme'] ) {
        $is_ours = true;
    }
    if ( ! $is_ours && is_object( $upgrader ) && isset( $upgrader->skin ) && isset( $upgrader->skin->options ) && is_array( $upgrader->skin->options ) ) {
        $opts = $upgrader->skin->options;
        if ( isset( $opts['package'] ) && false !== strpos( (string) $opts['package'], 'wixnova-wordpress' ) ) {
            $is_ours = true;
        }
    }
    if ( ! $is_ours ) {
        return $source;
    }
    $source = untrailingslashit( $source );
    if ( 'wixnova' === basename( $source ) ) {
        return $source;
    }
    $target = trailingslashit( $remote_source ) . 'wixnova';
    if ( file_exists( $target ) ) {
        return $source;
    }
    global $wp_filesystem;
    if ( $wp_filesystem && method_exists( $wp_filesystem, 'move' ) ) {
        if ( $wp_filesystem->move( $source, $target ) ) {
            return $target;
        }
        return $source;
    }
    if ( @rename( $source, $target ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
        return $target;
    }
    return $source;
}

/** Appearance > Wixnova Updates admin page. */
add_action( 'admin_menu', 'wixnova_updates_admin_menu' );
function wixnova_updates_admin_menu() {
    add_theme_page(
        __( 'Wixnova Updates', 'wixnova' ),
        __( 'Wixnova Updates', 'wixnova' ),
        'update_themes',
        'wixnova-updates',
        'wixnova_updates_admin_page'
    );
}

function wixnova_updates_admin_page() {
    if ( ! current_user_can( 'update_themes' ) ) {
        wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'wixnova' ) );
    }
    $checked = false;
    if ( isset( $_POST['wixnova_updates_action'] ) && 'check' === (string) $_POST['wixnova_updates_action'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
        check_admin_referer( 'wixnova_updates_check' );
        delete_transient( 'wixnova_update_info' );
        $checked = true;
    }
    if ( isset( $_POST['wixnova_updates_action'] ) && 'save_url' === (string) $_POST['wixnova_updates_action'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
        check_admin_referer( 'wixnova_updates_save_url' );
        $url = isset( $_POST['wixnova_update_json_url'] ) ? esc_url_raw( wp_unslash( $_POST['wixnova_update_json_url'] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        if ( $url ) {
            update_option( 'wixnova_update_json_url', $url );
        } else {
            delete_option( 'wixnova_update_json_url' );
        }
        delete_transient( 'wixnova_update_info' );
        $checked = true;
    }

    $installed = wixnova_installed_version();
    $info      = wixnova_get_update_info();
    $latest    = $info ? $info['version'] : '';
    $available = $info && version_compare( $latest, $installed, '>' );
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Wixnova Updates', 'wixnova' ); ?></h1>
        <?php if ( $checked ) : ?>
            <div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Checked for updates.', 'wixnova' ); ?></p></div>
        <?php endif; ?>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><?php esc_html_e( 'Installed version', 'wixnova' ); ?></th>
                <td><strong><?php echo esc_html( $installed ); ?></strong></td>
            </tr>
            <tr>
                <th scope="row"><?php esc_html_e( 'Latest version', 'wixnova' ); ?></th>
                <td>
                    <?php if ( $info ) : ?>
                        <strong><?php echo esc_html( $latest ); ?></strong>
                        <?php if ( $available ) : ?>
                            <span class="dashicons dashicons-update" aria-hidden="true"></span>
                            <?php esc_html_e( 'An update is available.', 'wixnova' ); ?>
                            <a href="<?php echo esc_url( admin_url( 'update-core.php' ) ); ?>"><?php esc_html_e( 'Go to Dashboard → Updates to install it in one click.', 'wixnova' ); ?></a>
                        <?php else : ?>
                            <?php esc_html_e( 'You are up to date.', 'wixnova' ); ?>
                        <?php endif; ?>
                    <?php else : ?>
                        <?php esc_html_e( 'Could not reach the update server.', 'wixnova' ); ?>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
        <?php if ( ! $info ) : ?>
            <p><?php esc_html_e( 'The update server could not be reached. Check that this site can reach the internet, that the update JSON URL below is correct, then press “Check for updates now”. Until the server is reachable you can still update manually: delete the old wixnova theme folder and upload the new wixnova.zip.', 'wixnova' ); ?></p>
        <?php endif; ?>
        <form method="post" action="">
            <?php wp_nonce_field( 'wixnova_updates_check' ); ?>
            <input type="hidden" name="wixnova_updates_action" value="check">
            <?php submit_button( __( 'Check for updates now', 'wixnova' ), 'secondary' ); ?>
        </form>
        <hr>
        <h2><?php esc_html_e( 'Update server', 'wixnova' ); ?></h2>
        <p><?php esc_html_e( 'Wixnova checks this JSON file for new versions. Change it only if you host the update file somewhere else.', 'wixnova' ); ?></p>
        <form method="post" action="">
            <?php wp_nonce_field( 'wixnova_updates_save_url' ); ?>
            <input type="hidden" name="wixnova_updates_action" value="save_url">
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="wixnova_update_json_url"><?php esc_html_e( 'Update JSON URL', 'wixnova' ); ?></label></th>
                    <td><input type="url" id="wixnova_update_json_url" name="wixnova_update_json_url" value="<?php echo esc_attr( wixnova_update_json_url() ); ?>" class="regular-text" style="width:100%;max-width:640px"></td>
                </tr>
            </table>
            <?php submit_button( __( 'Save update URL', 'wixnova' ), 'primary' ); ?>
        </form>
    </div>
    <?php
}
