<?php
/** Joobox GA4 v2. See LICENSE. */
if (!defined('_PS_VERSION_')) {
    exit;
}
require_once __DIR__ . '/classes/JooboxAdminUi.php';
require_once __DIR__ . '/classes/JooboxTranslations.php';
require_once __DIR__ . '/classes/Ga4Payload.php';
require_once __DIR__ . '/classes/ReleaseChecker.php';

class Jooim_ga4_v2 extends Module
{
    const PREFIX = 'JOOIM_GA4_';
    const REPOSITORY = 'https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_ga4_v2';
    private $catalog;

    public function __construct()
    {
        $this->name = 'jooim_ga4_v2';
        $this->tab = 'analytics_stats';
        $this->version = '1.01.00';
        $this->author = 'JOO INTERNET MEDIA LTD';
        $this->bootstrap = true;
        $this->need_instance = 0;
        $this->ps_versions_compliancy = array('min' => '8.0.0', 'max' => '9.99.99');
        parent::__construct();
        $this->displayName = $this->text('module_name');
        $this->description = $this->text('module_description');
    }

    public function text($key) { return JooboxModuleTranslations::text(__DIR__, $this->name, $this->context, $key); }

    public function install()
    {
        // Missing configuration means disabled. Do not change the current multishop context.
        return parent::install() && $this->registerHook('displayFooter')
            && $this->registerHook('displayOrderConfirmation');
    }

    public function uninstall()
    {
        foreach (array('ENABLED', 'MEASUREMENT_ID', 'DEBUG', 'RELEASE', 'CONSENT_SOURCE') as $key) {
            if (!Configuration::deleteByName(self::PREFIX . $key)) {
                return false;
            }
        }
        return parent::uninstall();
    }

    public function setting($key)
    {
        return Configuration::get(self::PREFIX . $key, null, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id);
    }

    public function enabled()
    {
        return $this->active && $this->setting('ENABLED') && Ga4Payload::validMeasurementId($this->setting('MEASUREMENT_ID'));
    }

    private function escape($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public function isUsingNewTranslationSystem()
    {
        return true;
    }

    public function getContent()
    {
        $this->context->controller->addCSS($this->_path . 'views/css/admin.css');
        $html = '';
        $singleShop = !Shop::isFeatureActive() || Shop::getContext() === Shop::CONTEXT_SHOP;
        if (!$singleShop) return $this->displayWarning($this->text('choose_shop'));
        if (!$this->context->employee || !$this->context->employee->hasAuthOnShop((int) $this->context->shop->id)) return $this->displayError($this->text('forbidden'));
        $values = ['enabled' => (bool) $this->setting('ENABLED'), 'debug' => (bool) $this->setting('DEBUG'), 'measurement_id' => $this->setting('MEASUREMENT_ID'), 'consent_source' => $this->setting('CONSENT_SOURCE') ?: 'auto'];
        $posted = isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST';
        if ($posted && (Tools::isSubmit('saveGa4') || Tools::isSubmit('checkGa4'))) {
            $token = Tools::getValue('ga4_token');
            $allowed = $singleShop && is_string($token)
                && hash_equals(Tools::getAdminTokenLite('AdminModules'), $token)
                && $this->context->employee && $this->context->employee->can('edit', 'AdminModulesSf') && $this->getPermission('configure')
                && $this->context->employee->hasAuthOnShop((int) $this->context->shop->id);
            if (!$allowed) {
                return $this->displayError($this->text('forbidden'));
            } elseif (Tools::isSubmit('saveGa4')) {
                $id = Tools::getValue('measurement_id');
                $id = is_string($id) ? strtoupper(trim($id)) : '';
                $enabled = Tools::getValue('enabled') === '1';
                $source = Tools::getValue('consent_source', $values['consent_source']);
                $values = ['enabled' => $enabled, 'debug' => Tools::getValue('debug') === '1', 'measurement_id' => $id, 'consent_source' => is_string($source) ? $source : 'auto'];
                if (!JooboxModuleAdminUi::validSource($source) || ($id !== '' && !Ga4Payload::validMeasurementId($id)) || ($enabled && $id === '')) {
                    $html .= $this->displayError($this->text('invalid_id'));
                } else {
                    $ok = true;
                    foreach (array('CONSENT_SOURCE' => $source, 'MEASUREMENT_ID' => $id, 'ENABLED' => (int) $enabled, 'DEBUG' => (int) (Tools::getValue('debug') === '1')) as $key => $value) {
                        $ok = Configuration::updateValue(self::PREFIX . $key, $value, false, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id) && $ok;
                    }
                    $html .= $ok ? $this->displayConfirmation($this->text('saved')) : $this->displayError($this->text('failed'));
                }
            } else {
                $previous = json_decode((string) $this->setting('RELEASE'), true);
                if (empty($previous['checked_at']) || time() - (int) $previous['checked_at'] >= 300) {
                    $result = $this->fetchRelease();
                    Configuration::updateValue(self::PREFIX . 'RELEASE', json_encode($result), false, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id);
                }
            }
        }
        $ui = new JooboxModuleAdminUi([$this, 'text']);
        $release = (array) json_decode((string) $this->setting('RELEASE'), true);
        if (empty($release['checked_at']) || (int) $release['checked_at'] < time() - 21600) {
            $release = $this->fetchRelease();
            Configuration::updateValue(self::PREFIX . 'RELEASE', json_encode($release), false, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id);
        }
        $status = ($release['status'] ?? '') === 'source_only' ? 'The release has no installation ZIP and SHA-256 assets.' : (!empty($release['error']) ? 'The update check is unavailable.' : (empty($release['version']) ? 'No published release is available.' : (version_compare($release['version'], $this->version, '>') ? 'A new module version is available.' : 'The module is up to date.')));
        $token = $ui->token('ga4_token', Tools::getAdminTokenLite('AdminModules'));
        $html .= '<link rel="stylesheet" href="' . $this->escape($this->_path . 'views/css/admin.css?v=' . substr(hash_file('sha256', __DIR__ . '/views/css/admin.css'), 0, 12)) . '"><div class="joobox-admin">' . $ui->support(self::REPOSITORY);
        $html .= $ui->updates($this->version, $release['version'] ?? '', empty($release['checked_at']) ? '' : gmdate('Y-m-d H:i:s', (int) $release['checked_at']) . ' UTC', $status, $token, 'checkGa4');
        $html .= '<section class="panel jb-settings" data-joo-tabs>' . $ui->heading('module_name', $this->version, $this->_path . 'logo.png') . $ui->tabs() . '<form method="post" class="jb-form">' . $token;
        $html .= '<div class="jb-switches">' . $ui->toggle('enabled', 'Enable tracking', $values['enabled']) . $ui->toggle('debug', 'Debug / Test mode', $values['debug']) . '</div><div class="jb-grid">';
        $html .= $ui->field('measurement_id', 'Measurement ID', $values['measurement_id'], 'text', [], 'Use the G- identifier of the selected shop.');
        $html .= $ui->field('consent_source', 'Consent source', $values['consent_source'], 'select', JooboxModuleAdminUi::sourceOptions());
        $html .= '</div>' . $ui->diagnostics(['Possible duplicate tracking' => JooboxModuleAdminUi::duplicateWarning('ga4'), 'GA4 Measurement ID' => Ga4Payload::validMeasurementId($this->setting('MEASUREMENT_ID')) ? 'Yes' : 'No', 'Consent source' => $values['consent_source'], 'Google signal owner' => Module::isEnabled('jooim_cookie_banner') ? 'GDPR Cookie Consent & Google Consent Mode v2' : 'Custom CMP adapter', 'Runtime readiness' => 'Verify on storefront', 'Remote acceptance' => 'Not verified']);
        return $html . $ui->save('saveGa4') . '</form>' . $ui->appearanceInfo() . '</section></div><script src="' . $this->escape($this->_path.'views/js/admin.js?v='.substr(hash_file('sha256',__DIR__.'/views/js/admin.js'),0,12)) . '"></script>';
    }

    protected function fetchRelease() { return Ga4ReleaseChecker::check(); }

    public function cartPayload()
    {
        $products = $this->context->cart && $this->context->cart->id
            && (int) $this->context->cart->id_shop === (int) $this->context->shop->id
            ? $this->context->cart->getProducts() : array();
        return Ga4Payload::cart($products, $this->context->currency->iso_code);
    }

    public function hookDisplayFooter($params)
    {
        $events = array();
        if ($this->enabled()) {
            $page = isset($this->context->controller->php_self) ? $this->context->controller->php_self : '';
            $cart = $this->cartPayload();
            if ($page === 'cart' || $page === 'order') {
                $events[] = array('name' => $page === 'order' ? 'begin_checkout' : 'view_cart', 'params' => $cart);
            }
            if ($page === 'product' && empty($this->context->controller->errors)) {
                $product = $this->context->controller->getProduct();
                if (Validate::isLoadedObject($product) && $product->active && $product->isAssociatedToShop((int) $this->context->shop->id)) {
                    $attribute = (int) Tools::getValue('id_product_attribute');
                    // Only attributes belonging to this product may influence the event price.
                    if ($attribute) {
                        $validAttributes = array_column(Product::getProductAttributesIds((int) $product->id, true), 'id_product_attribute');
                        if (!in_array($attribute, array_map('intval', $validAttributes), true)) {
                            $attribute = 0;
                        }
                    }
                    $price = (float) Product::getPriceStatic((int) $product->id, false, $attribute ?: null);
                    $events[] = array('name' => 'view_item', 'params' => array('currency' => $this->context->currency->iso_code, 'value' => $price, 'items' => array(array('item_id' => (string) $product->id, 'item_name' => (string) $product->name, 'item_variant' => (string) ($attribute ?: Product::getDefaultAttribute((int) $product->id)), 'price' => $price, 'quantity' => 1))));
                }
            }
            $this->context->smarty->assign('joobox_ga4_config', Ga4Payload::json(array(
                'id' => $this->setting('MEASUREMENT_ID'), 'shop' => (int) $this->context->shop->id,
                'cmpExpected' => Module::isEnabled('jooim_cookie_banner') || (($this->setting('CONSENT_SOURCE') ?: 'auto') !== 'auto'),
                'debug' => (bool) $this->setting('DEBUG'), 'cart' => $cart, 'events' => $events,
                'endpoint' => $this->context->link->getModuleLink($this->name, 'cart', array(), true),
            )));
        } else {
            $this->context->smarty->assign('joobox_ga4_config', '');
        }
        $this->context->smarty->assign(array('joobox_ga4_footer' => $this->text('footer'), 'joobox_ga4_js' => $this->_path . 'views/js/front.js?v=' . $this->version . '-' . substr(hash_file('sha256', __DIR__ . '/views/js/front.js'), 0, 12)));
        return JooboxModuleAdminUi::provider($this->_path . 'views/js/consent-provider.js?v=' . substr(hash_file('sha256', __DIR__ . '/views/js/consent-provider.js'), 0, 12), $this->context->shop->id, $this->setting('CONSENT_SOURCE') ?: 'auto', Module::isEnabled('jooim_cookie_banner')) . $this->display(__FILE__, 'views/templates/hook/footer.tpl');
    }

    public function hookDisplayOrderConfirmation($params)
    {
        $order = isset($params['order']) ? $params['order'] : null;
        if (!$this->enabled() || !$order instanceof Order || !Validate::isLoadedObject($order)
            || (int) $order->id_shop !== (int) $this->context->shop->id) {
            return '';
        }
        $owner = $this->context->customer && (int) $this->context->customer->id === (int) $order->id_customer;
        $key = Tools::getValue('key');
        $guest = is_string($key) && $key !== '' && hash_equals((string) $order->secure_key, $key);
        if (!$owner && !$guest) {
            return '';
        }
        $currency = new Currency((int) $order->id_currency);
        $payload = Ga4Payload::purchase($order, $order->getOrderDetailList(), $currency->iso_code);
        $this->context->smarty->assign('joobox_ga4_purchase', Ga4Payload::json(array('name' => 'purchase', 'params' => $payload)));
        return $this->display(__FILE__, 'views/templates/hook/purchase.tpl');
    }
}
