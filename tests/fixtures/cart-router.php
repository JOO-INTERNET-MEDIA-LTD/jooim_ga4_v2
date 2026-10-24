<?php
// Synthetic loopback-only fixture. No production credentials or customer data.
ob_start();
require dirname(__DIR__) . '/run.php';
ob_end_clean();
$GLOBALS['context']->shop->domain_ssl = 'shop.test';
$GLOBALS['context']->shop->id = 1;
Configuration::$values[1]['JOOIM_GA4_ENABLED'] = ($_GET['fixture'] ?? '') === 'disabled' ? 0 : 1;
Configuration::$values[1]['JOOIM_GA4_MEASUREMENT_ID'] = 'G-TEST1234';
$GLOBALS['context']->cart = new class {
    public $id = 1;
    public $id_shop = 1;
    public function getProducts() {
        return [['id_product'=>7,'id_product_attribute'=>12,'name'=>'Synthetic product','cart_quantity'=>2,'price_with_reduction_without_tax'=>10.25]];
    }
};
if (($_GET['fixture'] ?? '') === 'foreign') { $GLOBALS['context']->cart->id_shop = 2; }
if (($_GET['fixture'] ?? '') === 'empty') { $GLOBALS['context']->cart = null; }
class ModuleFrontController {
    public $module;
    public $context;
    public $ajax = false;
    public $display_header = true;
    public $display_footer = true;
    public function __construct() {
        $this->module = $GLOBALS['module'];
        $this->context = $GLOBALS['context'];
        // Relevant Controller constructor behavior in PrestaShop 8.2 and 9.0.
        $this->ajax = !empty($_GET['ajax']) || strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;
    }
    public function initContent() { throw new RuntimeException('Storefront header initialization must not run.'); }
    public function run() {
        if ($this->display_header || $this->display_footer) { throw new RuntimeException('Snapshot must not render theme assets.'); }
        $this->initContent();
        if ($this->ajax) { $this->displayAjax(); }
        else { throw new RuntimeException('Missing page template: response was not routed to displayAjax.'); }
    }
}
require dirname(__DIR__, 2) . '/controllers/front/cart.php';
(new Jooim_ga4_v2CartModuleFrontController())->run();
