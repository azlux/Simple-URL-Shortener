<?php

function html_escape($value, $double_encode = false) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', $double_encode);
}

function js_escape($value) {
    return json_encode(
        (string) $value,
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE
    );
}

function is_valid_http_url($value) {
    if (!is_string($value) || $value === '' || preg_match('/[\x00-\x20\x7F<>"]/', $value)) {
        return false;
    }

    if (!filter_var($value, FILTER_VALIDATE_URL)) {
        return false;
    }

    $scheme = parse_url($value, PHP_URL_SCHEME);
    return is_string($scheme) && in_array(strtolower($scheme), array('http', 'https'), true);
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . html_escape(csrf_token(), true) . '">';
}

function csrf_validate() {
    $session_token = isset($_SESSION['csrf_token']) && is_string($_SESSION['csrf_token'])
        ? $_SESSION['csrf_token']
        : '';
    $request_token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        ? $_POST['csrf_token']
        : '';

    if ($session_token === '' || $request_token === '' || !hash_equals($session_token, $request_token)) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
}
