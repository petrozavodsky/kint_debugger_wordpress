<?php

/**
 * Debug Bar Console prints the AJAX response as text, so Kint's HTML renderer
 * shows scripts and markup instead of a readable dump.
 *
 * @return bool
 */
function kint_debugger_master_is_console()
{
    return function_exists('wp_doing_ajax')
        && wp_doing_ajax()
        && isset($_POST['action'])
        && $_POST['action'] === 'debug_bar_console';
}

/**
 * Alias of Kint::dump()
 *
 * @return string
 */
if (!function_exists('d')) {
    function d()
    {
        global $kint_debug;

        Kint::$aliases[] = 'd';
        if (!Kint::$enabled_mode) {
            return '';
        }
        $_ = func_get_args();

        $mode = Kint::$enabled_mode;
        $calledFrom = Kint::$display_called_from;
        if (kint_debugger_master_is_console()) {
            Kint::$enabled_mode = Kint::MODE_TEXT;
            Kint::$display_called_from = false;
        }

        $return = Kint::$return;
        Kint::$return = true;
        $dump = @Kint::dump($_);
        Kint::$return = $return;

        Kint::$enabled_mode = $mode;
        Kint::$display_called_from = $calledFrom;

        $dump = apply_filters('kint_debugger_master_raw_dump', $dump, 'd');
        $kint_debug[] = $dump;

        if (kint_debugger_master_is_console()) {
            echo $dump;
        }

        return $dump;
    }
}


if (!function_exists('s')) {
    function s()
    {
        global $kint_debug;
        $enabled = Kint::$enabled_mode;
        if (!$enabled) {
            return '';
        }

        Kint::$aliases[] = 's';
        $stash = Kint::$enabled_mode;
        $calledFrom = Kint::$display_called_from;

        if (Kint::MODE_TEXT !== Kint::$enabled_mode) {
            Kint::$enabled_mode = kint_debugger_master_is_console() ? Kint::MODE_TEXT : Kint::MODE_PLAIN;
            if (PHP_SAPI === 'cli' && true === Kint::$cli_detection) {
                Kint::$enabled_mode = Kint::$mode_default_cli;
            }
        }
        if (kint_debugger_master_is_console()) {
            Kint::$display_called_from = false;
        }

        $args = \func_get_args();
        $out = \call_user_func_array(['Kint', 'dump'], $args);

        $out = apply_filters('kint_debugger_master_raw_dump', $out, 's');

        Kint::$enabled_mode = $stash;
        Kint::$display_called_from = $calledFrom;

        $kint_debug[] = $out;

        return $out;
    }
}

/**
 * @return string
 * @see s()
 *
 * [!!!] IMPORTANT: execution will halt after call to this function
 *
 */
if (!function_exists('sd')) {
    function sd()
    {
        global $kint_debug;
        $enabled = Kint::$enabled_mode;
        if (!$enabled) {
            return '';
        }
        Kint::$aliases[] = 'sd';
        $stash = Kint::$enabled_mode;
        $calledFrom = Kint::$display_called_from;

        if (Kint::MODE_TEXT !== Kint::$enabled_mode) {
            Kint::$enabled_mode = kint_debugger_master_is_console() ? Kint::MODE_TEXT : Kint::MODE_PLAIN;
            if (PHP_SAPI === 'cli' && true === Kint::$cli_detection) {
                Kint::$enabled_mode = Kint::$mode_default_cli;
            }
        }
        if (kint_debugger_master_is_console()) {
            Kint::$display_called_from = false;
        }

        $args = \func_get_args();
        $return = Kint::$return;
        Kint::$return = true;
        $out = \call_user_func_array(['Kint', 'dump'], $args);
        Kint::$return = $return;

        $out = apply_filters('kint_debugger_master_raw_dump', $out, 'sd');

        Kint::$enabled_mode = $stash;
        Kint::$display_called_from = $calledFrom;

        $kint_debug[] = $out;

        echo $out;
        die;
    }
}