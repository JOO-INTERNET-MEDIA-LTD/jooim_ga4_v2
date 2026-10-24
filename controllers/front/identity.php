<?php
if (!defined('_PS_VERSION_')) { exit; }
/** Same-origin, session-owned identifiers. Never accepted from request customer/order IDs. */
class Jooim_ga4_v2IdentityModuleFrontController extends ModuleFrontController
{
    public $ssl = true;
    public $ajax = true;
    public $display_header = false;
    public $display_footer = false;
    public function __construct() { parent::__construct(); $this->ajax = true; }
    public function initContent() {}
    public function displayAjax()
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: private, no-store, max-age=0');
        header('Vary: Cookie');
        header('X-Content-Type-Options: nosniff');
        $origin = $_SERVER['HTTP_ORIGIN'] ?? null;
        $expected = 'https://'.$this->context->shop->domain_ssl;
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET' || !$this->module->enabled()
            || ($origin !== null && $origin !== $expected)
            || ($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') === 'cross-site'
            || ($_SERVER['HTTP_DNT'] ?? '') === '1' || ($_SERVER['HTTP_SEC_GPC'] ?? '') === '1'
            || Tools::getValue('id_shop', null) !== null
            || ($_SERVER['HTTP_X_JOOIM_ANALYTICS'] ?? '') !== 'granted'
            || ($_SERVER['HTTP_X_JOOIM_AD_USER_DATA'] ?? '') !== 'granted') {
            http_response_code(403); echo '{}'; exit;
        }
        $order = $_SERVER['HTTP_X_JOOIM_ORDER'] ?? '0';
        if (!preg_match('/^[0-9]{1,10}$/D', $order) || (float) $order > 2147483647) { http_response_code(400); echo '{}'; exit; }
        echo Ga4Payload::json($this->module->identityPayload((int) $order));
        exit;
    }
}
