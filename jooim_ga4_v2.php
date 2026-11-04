<?php
/** Joobox GA4 v2. See LICENSE. */
if (!defined('_PS_VERSION_')) {
    exit;
}
require_once __DIR__ . '/classes/JooboxAdminUi.php';
require_once __DIR__ . '/classes/JooboxManual.php';
require_once __DIR__ . '/classes/JooboxTranslations.php';
require_once __DIR__ . '/classes/Ga4Payload.php';
require_once __DIR__ . '/classes/Ga4Options.php';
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
        $this->version = '1.01.02';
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
        foreach (array('ENABLED', 'MEASUREMENT_ID', 'DEBUG', 'RELEASE', 'CONSENT_SOURCE', 'OPTIONS', 'IDENTITY_SALT') as $key) {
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
        $values = ['enabled' => (bool) $this->setting('ENABLED'), 'identity' => ['userId'=>$this->options()['user_id'], 'enhanced'=>$this->options()['enhanced'], 'endpoint'=>$this->context->link->getModuleLink($this->name, 'identity', [], true)],
                'debug' => (bool) $this->setting('DEBUG'), 'measurement_id' => $this->setting('MEASUREMENT_ID'), 'consent_source' => $this->setting('CONSENT_SOURCE') ?: 'auto'];
        $options = $this->options();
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
                $options = Ga4Options::validate([
                    'category_mode'=>Tools::getValue('category_mode', $options['category_mode']),
                    'order_identifier'=>Tools::getValue('order_identifier', $options['order_identifier']),
                    'min_order_id'=>Tools::getValue('min_order_id', $options['min_order_id']),
                    'user_id'=>Tools::getValue('user_id', '0'), 'enhanced'=>Tools::getValue('enhanced', '0')
                ]);
                if ($options === null || !JooboxModuleAdminUi::validSource($source) || ($id !== '' && !Ga4Payload::validMeasurementId($id)) || ($enabled && $id === '')) {
                    $options = $options === null ? $this->options() : $options;
                    $html .= $this->displayError($this->text('Invalid settings.'));
                } else {
                    $ok = true;
                    if ($options['user_id'] && !$this->setting('IDENTITY_SALT')) {
                        $ok = Configuration::updateValue(self::PREFIX.'IDENTITY_SALT', bin2hex(random_bytes(32)), false, (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id);
                    }
                    foreach (array('CONSENT_SOURCE' => $source, 'MEASUREMENT_ID' => $id, 'ENABLED' => (int) $enabled, 'DEBUG' => (int) (Tools::getValue('debug') === '1'), 'OPTIONS'=>json_encode($options)) as $key => $value) {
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
        $active = Tools::getValue('ga4_tab', 'measurement');
        if (!in_array($active, ['measurement','orders','advanced','manual'], true)) { $active = 'measurement'; }
        $html .= '<section class="panel jb-settings" data-ga4-settings>'.$ui->heading('module_name', $this->version, $this->_path.'logo.png');
        $html .= '<nav class="jb-tabs" role="tablist">';
        foreach (['measurement'=>'Measurement','orders'=>'Orders','advanced'=>'Advanced','manual'=>JooboxModuleManual::title(__DIR__, $this->context->language)] as $id=>$label) {
            $url = $this->context->link->getAdminLink('AdminModules', true, [], ['configure'=>$this->name]);
            $url .= (strpos($url, '?') === false ? '?' : '&').'ga4_tab='.$id;
            $html .= '<a role="tab" id="ga4-tab-'.$id.'" aria-controls="ga4-panel-'.$id.'" aria-selected="'.($id === $active ? 'true' : 'false').'" href="'.$this->escape($url).'" data-ga4-tab="'.$id.'">'.$ui->t($label).'</a>';
        }
        $panel = function ($id) use ($active) { return '<section role="tabpanel" id="ga4-panel-'.$id.'" aria-labelledby="ga4-tab-'.$id.'" data-ga4-panel="'.$id.'"'.($active !== $id ? ' hidden' : '').'>'; };
        $html .= '</nav><form method="post" class="jb-form">'.$token.'<input type="hidden" name="ga4_tab" value="'.$active.'">'.$panel('measurement');
        $html .= '<div class="jb-switches">'.$ui->toggle('enabled', 'Enable tracking', $values['enabled']).$ui->toggle('debug', 'Debug / Test mode', $values['debug']).'</div><div class="jb-grid">';
        $html .= $ui->field('measurement_id', 'Measurement ID', $values['measurement_id'], 'text', [], 'Use the G- identifier of the selected shop.');
        $html .= $ui->field('consent_source', 'Consent source', $values['consent_source'], 'select', JooboxModuleAdminUi::sourceOptions());
        $html .= $ui->field('category_mode', 'Product categories', $options['category_mode'], 'select', ['none'=>'No categories','default'=>'Default category','hierarchy'=>'Category hierarchy']);
        $html .= '</div>'.$ui->diagnostics(['Possible duplicate tracking'=>JooboxModuleAdminUi::duplicateWarning('ga4'), 'GA4 Measurement ID'=>Ga4Payload::validMeasurementId($this->setting('MEASUREMENT_ID')) ? 'Yes' : 'No', 'Consent source'=>JooboxModuleAdminUi::sourceOptions()[$values['consent_source']], 'Runtime readiness'=>'Verify on storefront', 'Remote acceptance'=>'Not verified']).'</section>'.$panel('orders');
        $html .= '<div class="jb-grid">'.$ui->field('order_identifier', 'Order identifier', $options['order_identifier'], 'select', ['id'=>'Order ID','reference'=>'Order reference']).$ui->field('min_order_id', 'Send orders from ID', $options['min_order_id'], 'number').'</div>';
        $html .= '<p class="jb-help">'.$ui->t('New orders only; zero means no limit. Changing identifiers can duplicate purchases.').'</p><p>'.$ui->t('Value excludes tax, shipping and wrapping and deducts discounts. Tax and shipping are sent separately.').'</p></section>'.$panel('advanced');
        $html .= '<div class="jb-switches">'.$ui->toggle('user_id', 'Enable User-ID', $options['user_id']).$ui->toggle('enhanced', 'Enhanced conversions for purchases', $options['enhanced']).'</div>';
        $html .= '<p class="jb-help">'.$ui->t('Optional identifiers require analytics and ad user data consent. Enhanced conversions also require Google configuration.').'</p>';
        return $html.'</section>'.$ui->save('saveGa4').'</form>'.$panel('manual').JooboxModuleManual::render(__DIR__, $this->context->language, $this->name, $this->version).'</section></section></div><script defer src="'.$this->escape($this->_path.'views/js/settings.js?v='.substr(hash_file('sha256', __DIR__.'/views/js/settings.js'),0,12)).'"></script>';

    }

    protected function fetchRelease() { return Ga4ReleaseChecker::check(); }

    public function options()
    {
        $saved = json_decode((string) $this->setting('OPTIONS'), true);
        return is_array($saved) ? (Ga4Options::validate($saved) ?: Ga4Options::defaults()) : Ga4Options::defaults();
    }

    /** Never put identifiers or email hashes into shared/cacheable storefront HTML. */
    public function identityPayload($orderId = 0)
    {
        $v = $this->options(); $result = ['user_id'=>null, 'user_data'=>null];
        $customer = $this->context->customer;
        if (!$this->enabled() || !$customer || !method_exists($customer, 'isLogged') || !$customer->isLogged(true)) { return $result; }
        $salt = $this->setting('IDENTITY_SALT');
        if ($v['user_id'] && empty($customer->is_guest) && is_string($salt) && preg_match('/^[a-f0-9]{64}$/D', $salt)) {
            $result['user_id'] = hash_hmac('sha256', (int) $this->context->shop->id.':'.(int) $customer->id, $salt);
        }
        if ($orderId > 0 && $v['enhanced']) {
            $order = new Order((int) $orderId);
            if (!Validate::isLoadedObject($order) || (int) $order->id !== (int) $orderId
                || (int) $order->id_shop !== (int) $this->context->shop->id
                || (int) $order->id_customer !== (int) $customer->id) { return $result; }
            $email = Ga4Options::normalizedEmail($customer->email);
            if ($email !== null) { $result['user_data'] = ['sha256_email_address'=>hash('sha256', $email)]; }
        }
        return $result;
    }

    private function categories(array $payload)
    {
        $mode = $this->options()['category_mode'];
        if ($mode === 'none' || !class_exists('Category')) { return $payload; }
        $names = [];
        foreach ($payload['items'] as &$item) {
            $productId = (int) $item['item_id'];
            if (!isset($names[$productId])) {
                $product = new Product($productId, false, (int) $this->context->language->id, (int) $this->context->shop->id);
                $path = []; $seen = []; $id = (int) $product->id_category_default;
                if (Validate::isLoadedObject($product) && $product->isAssociatedToShop((int) $this->context->shop->id)) {
                    while ($id > 1 && !isset($seen[$id]) && count($seen) < 30) {
                        $seen[$id] = true;
                        $category = new Category($id, (int) $this->context->language->id, (int) $this->context->shop->id);
                        if (!Validate::isLoadedObject($category) || !$category->isAssociatedToShop((int) $this->context->shop->id)) { break; }
                        if ((int) $category->id_parent > 1) { array_unshift($path, (string) $category->name); }
                        if ($mode === 'default') { if (!$path) { $path = [(string) $category->name]; } break; }
                        $id = (int) $category->id_parent;
                    }
                }
                $names[$productId] = array_slice($path, 0, 5);
            }
            foreach ($names[$productId] as $index=>$name) { $item['item_category'.($index ? $index+1 : '')] = $name; }
        }
        unset($item);
        return $payload;
    }

    public function cartPayload()
    {
        $products = $this->context->cart && $this->context->cart->id
            && (int) $this->context->cart->id_shop === (int) $this->context->shop->id
            ? $this->context->cart->getProducts() : array();
        return $this->categories(Ga4Payload::cart($products, $this->context->currency->iso_code));
    }

    public function hookDisplayFooter($params)
    {
        $events = array();
        if ($this->enabled()) {
            $page = isset($this->context->controller->php_self) ? $this->context->controller->php_self : '';
            $cart = $this->cartPayload();
            // Core controller identity covers supported overrides that change php_self.
            $checkout = $page === 'order'
                || (class_exists('OrderControllerCore', false) && $this->context->controller instanceof OrderControllerCore);
            if ($page === 'cart' || ($checkout && !empty($cart['items']))) {
                $events[] = array('name' => $checkout ? 'begin_checkout' : 'view_cart', 'params' => $cart);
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
            foreach ($events as &$event) { $event['params'] = $this->categories($event['params']); } unset($event);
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
        $options = $this->options();
        if ((int) $order->id < $options['min_order_id']) { return ''; }
        $currency = new Currency((int) $order->id_currency);
        $payload = $this->categories(Ga4Payload::purchase($order, $order->getOrderDetailList(), $currency->iso_code));
        if ($options['order_identifier'] === 'reference') {
            if (empty($order->reference)) { return ''; }
            $payload['transaction_id'] = (int) $order->id_shop.'-'.(string) $order->reference.'-'.(int) $order->id;
        }
        $this->context->smarty->assign('joobox_ga4_purchase', Ga4Payload::json(array('name' => 'purchase', 'params' => $payload, 'identityOrder'=>(int) $order->id)));
        return $this->display(__FILE__, 'views/templates/hook/purchase.tpl');
    }
}
