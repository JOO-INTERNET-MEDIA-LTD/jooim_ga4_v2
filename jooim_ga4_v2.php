<?php
/** Joobox GA4 v2. See LICENSE. */
if (!defined('_PS_VERSION_')) {
    exit;
}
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
        $this->displayName = 'Joobox GA4 v2';
        $this->description = $this->text('description');
    }

    public function text($key)
    {
        if ($this->catalog === null) {
            $english = json_decode(file_get_contents(__DIR__ . '/translations/en.json'), true);
            $locale = isset($this->context->language->locale) ? $this->context->language->locale : 'en';
            $iso = isset($this->context->language->iso_code) ? $this->context->language->iso_code : 'en';
            $locale = strtolower(str_replace('_', '-', $locale));
            $file = __DIR__ . '/translations/' . preg_replace('/[^a-z-]/', '', $locale) . '.json';
            if (!is_file($file)) {
                $file = __DIR__ . '/translations/' . preg_replace('/[^a-z]/', '', $iso) . '.json';
            }
            $this->catalog = array_merge($english, is_file($file) ? (array) json_decode(file_get_contents($file), true) : array());
        }
        return isset($this->catalog[$key]) ? $this->catalog[$key] : $key;
    }

    public function install()
    {
        // Missing configuration means disabled. Do not change the current multishop context.
        return parent::install() && $this->registerHook('displayFooter')
            && $this->registerHook('displayOrderConfirmation');
    }

    public function uninstall()
    {
        foreach (array('ENABLED', 'MEASUREMENT_ID', 'DEBUG', 'RELEASE') as $key) {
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

    public function getContent()
    {
        $this->context->controller->addCSS($this->_path . 'views/css/admin.css');
        $html = '';
        $singleShop = Shop::getContext() === Shop::CONTEXT_SHOP;
        $posted = isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST';
        if ($posted && (Tools::isSubmit('saveGa4') || Tools::isSubmit('checkGa4'))) {
            $token = Tools::getValue('ga4_token');
            $allowed = $singleShop && is_string($token)
                && hash_equals(Tools::getAdminTokenLite('AdminModules'), $token)
                && $this->context->employee && $this->context->employee->can('edit', 'AdminModules')
                && $this->context->employee->hasAuthOnShop((int) $this->context->shop->id);
            if (!$allowed) {
                $html .= $this->displayError($this->text('forbidden'));
            } elseif (Tools::isSubmit('saveGa4')) {
                $id = Tools::getValue('measurement_id');
                $id = is_string($id) ? strtoupper(trim($id)) : '';
                $enabled = Tools::getValue('enabled') === '1';
                if (($id !== '' && !Ga4Payload::validMeasurementId($id)) || ($enabled && $id === '')) {
                    $html .= $this->displayError($this->text('invalid_id'));
                } else {
                    $ok = true;
                    foreach (array('MEASUREMENT_ID' => $id, 'ENABLED' => (int) $enabled, 'DEBUG' => (int) (Tools::getValue('debug') === '1')) as $key => $value) {
                        $ok = Configuration::updateValue(self::PREFIX . $key, $value, false, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id) && $ok;
                    }
                    $html .= $ok ? $this->displayConfirmation($this->text('saved')) : $this->displayError($this->text('failed'));
                }
            } else {
                $previous = json_decode((string) $this->setting('RELEASE'), true);
                if (empty($previous['checked_at']) || time() - (int) $previous['checked_at'] >= 300) {
                    $result = Ga4ReleaseChecker::check();
                    Configuration::updateValue(self::PREFIX . 'RELEASE', json_encode($result), false, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id);
                }
            }
        }
        $html .= '<div class="panel joobox-ga4-support"><h2>Joobox GA4 v2</h2><p>' . $this->escape($this->text('support')) . '</p>'
            . '<a class="btn btn-primary" href="https://joobox.eu/" target="_blank" rel="noopener noreferrer">' . $this->escape($this->text('support_button')) . '</a> '
            . '<a class="btn btn-default" href="' . self::REPOSITORY . '" target="_blank" rel="noopener noreferrer">GitHub</a></div>';
        if (!$singleShop) {
            return $html . $this->displayWarning($this->text('choose_shop'));
        }
        $action = $this->context->link->getAdminLink('AdminModules', true, array(), array('configure' => $this->name));
        $html .= '<form method="post" action="' . $this->escape($action) . '" class="panel"><h3>' . $this->escape($this->text('settings')) . '</h3>'
            . '<input type="hidden" name="ga4_token" value="' . $this->escape(Tools::getAdminTokenLite('AdminModules')) . '">';
        foreach (array('enabled' => 'ENABLED', 'debug' => 'DEBUG') as $field => $key) {
            $html .= '<p><label><input type="checkbox" name="' . $field . '" value="1"' . ($this->setting($key) ? ' checked' : '') . '> ' . $this->escape($this->text($field)) . '</label></p>';
        }
        $html .= '<p><label>' . $this->escape($this->text('measurement_id')) . ' <input class="form-control" name="measurement_id" maxlength="32" placeholder="G-XXXXXXXXXX" value="' . $this->escape($this->setting('MEASUREMENT_ID')) . '"></label></p>'
            . '<p>' . $this->escape($this->text('consent_help')) . '</p><button class="btn btn-primary" name="saveGa4" value="1">' . $this->escape($this->text('save')) . '</button>';
        $release = json_decode((string) $this->setting('RELEASE'), true);
        $status = empty($release['version']) ? 'unknown' : (version_compare($release['version'], $this->version, '>') ? 'available' : 'current');
        if (!empty($release['error'])) {
            $status = 'failed';
        }
        $html .= '<hr><h3>' . $this->escape($this->text('updates')) . '</h3>';
        foreach (array('current_version' => $this->version, 'latest_version' => isset($release['version']) ? $release['version'] : '—', 'last_checked' => empty($release['checked_at']) ? '—' : gmdate('Y-m-d H:i:s', $release['checked_at']) . ' UTC', 'update_status' => $this->text($status)) as $key => $value) {
            $html .= '<p><strong>' . $this->escape($this->text($key)) . ':</strong> ' . $this->escape($value) . '</p>';
        }
        return $html . '<p>' . $this->escape($this->text('zip_warning')) . '</p><button class="btn btn-default" name="checkGa4" value="1">' . $this->escape($this->text('check')) . '</button> '
            . '<a class="btn btn-default" href="' . self::REPOSITORY . '/releases">' . $this->escape($this->text('releases')) . '</a></form>';
    }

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
                'cmpExpected' => Module::isEnabled('jooim_cookie_banner'),
                'debug' => (bool) $this->setting('DEBUG'), 'cart' => $cart, 'events' => $events,
                'endpoint' => $this->context->link->getModuleLink($this->name, 'cart', array(), true),
            )));
        } else {
            $this->context->smarty->assign('joobox_ga4_config', '');
        }
        $this->context->smarty->assign(array('joobox_ga4_footer' => $this->text('footer'), 'joobox_ga4_js' => $this->_path . 'views/js/front.js?v=' . $this->version));
        return $this->display(__FILE__, 'views/templates/hook/footer.tpl');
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
