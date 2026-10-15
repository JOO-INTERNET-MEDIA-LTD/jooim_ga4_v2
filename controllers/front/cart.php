<?php
if (!defined('_PS_VERSION_')) {
    exit;
}
/** Read-only snapshot of the current visitor's cart; no supplied shop/cart IDs. */
class Jooim_ga4_v2CartModuleFrontController extends ModuleFrontController
{
    public $ssl = true;
    public $ajax = true;

    public function displayAjax()
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : null;
        $expected = 'https://' . $this->context->shop->domain_ssl;
        if (!$this->module->enabled() || ($origin !== null && $origin !== $expected)
            || (isset($_SERVER['HTTP_SEC_FETCH_SITE']) && $_SERVER['HTTP_SEC_FETCH_SITE'] === 'cross-site')) {
            http_response_code(403);
            echo '{}';
            exit;
        }
        echo Ga4Payload::json($this->module->cartPayload());
        exit;
    }
}
