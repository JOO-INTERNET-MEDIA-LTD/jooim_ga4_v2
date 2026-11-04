<?php
/** Isolated regression tests; no real customer data or credentials. */
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) { throw new ErrorException($message, 0, $severity, $file, $line); });
require __DIR__ . '/../classes/Ga4Payload.php';
require __DIR__ . '/../classes/ReleaseChecker.php';
$count = 0;
function check($condition, $message) {
    global $count;
    ++$count;
    if (!$condition) { throw new RuntimeException($message); }
}
check(Ga4Payload::validMeasurementId('G-ABCD123456'), 'Valid measurement ID');
foreach (array('', 'UA-1234', 'G-abc', "G-ABCD\n", '<script>', array()) as $id) {
    check(!Ga4Payload::validMeasurementId($id), 'Reject invalid ID');
}
$products = array(array('id_product'=>7,'id_product_attribute'=>12,'name'=>'Example','cart_quantity'=>2,'price_with_reduction_without_tax'=>10.25));
$cart = Ga4Payload::cart($products, 'EUR');
check($cart['value'] === 20.5 && $cart['currency'] === 'EUR', 'Tax exclusive cart totals');
check($cart['items'][0]['item_variant'] === '12', 'Variant');
check(Ga4Payload::cart(array(), 'CAD')['value'] === 0.0, 'Empty cart');
$unsafe = Ga4Payload::json(array('name'=>'</script><script>bad</script>', 'invalid'=>"\xFF"));
check(strpos($unsafe, '<') === false && json_decode($unsafe, true) !== null, 'Script-safe JSON and invalid UTF8');
$order = (object) array('id_shop'=>2,'id'=>55,'total_paid_tax_incl'=>24.6,'total_paid_tax_excl'=>20.5,'total_shipping_tax_excl'=>0,'total_wrapping_tax_excl'=>0);
$details = array(array('product_quantity'=>2,'total_price_tax_excl'=>20.5,'product_id'=>7,'product_attribute_id'=>12,'product_name'=>'Example'));
$purchase = Ga4Payload::purchase($order, $details, 'EUR');
check($purchase['transaction_id'] === '2-55' && $purchase['value'] === 20.5 && $purchase['tax'] === 4.1, 'Purchase identity and tax');
$order->total_paid_tax_excl = 15.5;
$discounted = Ga4Payload::purchase($order, $details, 'EUR');
check($discounted['value'] === 15.5 && $discounted['items'][0]['price'] === 7.75, 'Order-level discounts allocated to items');
$many = array();
for ($i=0; $i<201; ++$i) { $row=$products[0]; $row['id_product']=$i+1; $many[]=$row; }
check(count(Ga4Payload::cart($many, 'EUR')['items']) === 200, 'Google item limit');
$merged = Ga4Payload::cart(array($products[0], $products[0]), 'EUR');
check(count($merged['items']) === 1 && $merged['items'][0]['quantity'] === 4 && $merged['value'] === 41.0, 'Merge customized cart lines without losing quantity');
$customA = $products[0]; $customA['id_customization'] = 88;
$customB = $products[0]; $customB['id_customization'] = 89;
$customized = Ga4Payload::cart(array($products[0], $customA, $customB), 'EUR');
check(count($customized['items']) === 3 && $customized['items'][1]['id_customization'] === '88' && $customized['items'][2]['id_customization'] === '89', 'Keep numeric customization identities separate');
$release = array('tag_name'=>'v1.01.00','draft'=>false,'prerelease'=>false,'assets'=>array(array('name'=>'jooim_ga4_v2-v1.01.00.zip'),array('name'=>'jooim_ga4_v2-v1.01.00.zip.sha256')));
check(Ga4ReleaseChecker::parse(json_encode($release), 1)['version'] === '1.01.00', 'Installable release');
$release['assets'] = array();
check(Ga4ReleaseChecker::parse(json_encode($release), 1)['error'], 'Reject source-only release');
$release['tag_name'] = '<script>';
check(Ga4ReleaseChecker::parse(json_encode($release), 1)['error'], 'Reject malformed release tag');
check(Ga4ReleaseChecker::parse('{}', 1)['error'], 'Reject incomplete release');
$english = json_decode(file_get_contents(__DIR__.'/../translations/en.json'), true);
foreach (glob(__DIR__.'/../translations/*.json') as $file) {
    $catalog = json_decode(file_get_contents($file), true);
    check(is_array($catalog) && array_diff_key($english, $catalog) === array() && array_diff_key($catalog, $english) === array(), 'Complete catalog: '.basename($file));
}
// Minimal PrestaShop doubles test module wiring and security boundaries, not platform compatibility.
define('_PS_VERSION_', '9.0.0');
#[AllowDynamicProperties]
class Module {
    public static $cmpEnabled = false;
    public static function isEnabled($name) { return $name === 'jooim_cookie_banner' && self::$cmpEnabled; }
    public $context; public $active = true; public $_path = '/modules/jooim_ga4_v2/';
    public function __construct() { $this->context = $GLOBALS['context']; }
    public function getPermission($name) { return true; }
    public function install() { return true; }
    public function registerHook($name) { $GLOBALS['hooks'][] = $name; return true; }
    public function uninstall() { return true; }
    public function display($file, $template) { return $template; }
    public function displayError($text) { return 'ERROR:'.$text; }
    public function displayConfirmation($text) { return 'OK:'.$text; }
    public function displayWarning($text) { return 'WARNING:'.$text; }
}
class Configuration {
    public static $values = array();
    public static function get($key, $lang=null, $group=null, $shop=null) { return isset(self::$values[$shop][$key]) ? self::$values[$shop][$key] : false; }
    public static function updateValue($key,$value,$html=false,$group=null,$shop=null) { self::$values[$shop][$key]=$value; return true; }
    public static function deleteByName($key) { foreach(self::$values as &$values) unset($values[$key]); return true; }
}
class Shop { public static function isFeatureActive() { return true; } const CONTEXT_SHOP=1; public static $scope=1; public static function getContext() { return self::$scope; } }
class Tools {
    public static $input=array();
    public static function getValue($key, $default=false) { return isset(self::$input[$key]) ? self::$input[$key] : $default; }
    public static function isSubmit($key) { return isset(self::$input[$key]); }
    public static function getAdminTokenLite($controller) { return 'isolated-test-nonce'; }
}
class Validate { public static function isLoadedObject($object) { return !empty($object->id); } }
class Order {
    public static $fixtures = []; public $reference = 'SYNTHETIC-55';
    public $id=55; public $id_shop=2; public $id_customer=8; public $id_currency=1; public $secure_key;
    public $total_paid_tax_incl=24.6; public $total_paid_tax_excl=20.5; public $total_shipping_tax_excl=0; public $total_wrapping_tax_excl=0;
    public function __construct($id = null) { $this->secure_key=bin2hex(random_bytes(16)); if ($id !== null) { $this->id = (int) $id; foreach (self::$fixtures[$id] ?? [] as $key=>$value) { $this->$key=$value; } } }
    public function getOrderDetailList() { return $GLOBALS['details']; }
}
class Currency { public $iso_code='EUR'; public function __construct($id) {} }
$employee = new class { public $edit=true; public $shopAccess=true; public function hasAuthOnShop($id) { return $this->shopAccess; } public function can($action,$controller) { return $this->edit; } };
$smarty = new class { public $values=array(); public function assign($key,$value=null) { if(is_array($key)) $this->values=array_merge($this->values,$key); else $this->values[$key]=$value; } };
$controller = new class { public $php_self='index'; public function addCSS($path) {} };
$link = new class { public function getAdminLink($name,$token,$route,$params) { return '/admin?configure=jooim_ga4_v2'; } public function getModuleLink($name,$controller,$params,$ssl) { return '/module/jooim_ga4_v2/cart'; } };
$GLOBALS['context']=(object)array('shop'=>(object)array('id'=>1,'id_shop_group'=>1),'language'=>(object)array('locale'=>'sk-SK','iso_code'=>'sk'),'currency'=>(object)array('iso_code'=>'EUR'),'employee'=>$employee,'smarty'=>$smarty,'controller'=>$controller,'link'=>$link,'cart'=>null,'customer'=>(object)array('id'=>8));
require __DIR__.'/../jooim_ga4_v2.php';
$module=new class extends Jooim_ga4_v2 { protected function fetchRelease() { return ['checked_at'=>time(),'error'=>false]; } };
check($module->install() && $GLOBALS['hooks']===array('displayFooter','displayOrderConfirmation'), 'Hook registration');
check(!$module->enabled(), 'Disabled until configured');
$_SERVER['REQUEST_METHOD']='POST';
Tools::$input=array('saveGa4'=>'1','ga4_token'=>'invalid','measurement_id'=>'G-ABCD123456','enabled'=>'1');
$module->getContent();
check(Configuration::$values===array(), 'Reject CSRF');
Tools::$input['ga4_token']='isolated-test-nonce';
$employee->edit=false;
$module->getContent();
check(Configuration::$values===array(), 'Reject read-only employee');
$employee->edit=true;
$employee->shopAccess=false;
$module->getContent();
check(Configuration::$values===array(), 'Reject employee without shop access');
$employee->shopAccess=true;
$module->getContent();
check($module->enabled(), 'Save single shop settings');
$admin = $module->getContent();
check(strpos($admin, 'joo-tab-appearance') === false && substr_count($admin, 'role="tab"') === 4, 'Four functional settings tabs including Manual without appearance');
check(strpos($admin, 'views/js/admin.js') === false, 'Unused tab script not loaded');
check(strpos($admin, ': auto</dd>') === false, 'Diagnostics display provider label, not technical key');
$GLOBALS['context']->shop->id=2;
check(!$module->enabled(), 'Shop settings cannot leak');
Shop::$scope=2;
$module->getContent();
check(!isset(Configuration::$values[2]), 'No writes in group context');
Shop::$scope=1;
$GLOBALS['context']->shop->id=1;
check($module->hookDisplayOrderConfirmation(array('order'=>new Order()))==='', 'Reject foreign shop order');
$sameShopOrder=new Order(); $sameShopOrder->id_shop=1;
$GLOBALS['context']->customer->id=9;
Tools::$input=array();
check($module->hookDisplayOrderConfirmation(array('order'=>$sameShopOrder))==='', 'Reject non-owner order without key');
Tools::$input=array('key'=>array());
check($module->hookDisplayOrderConfirmation(array('order'=>$sameShopOrder))==='', 'Reject malformed order key');
Tools::$input=array('key'=>$sameShopOrder->secure_key);
check($module->hookDisplayOrderConfirmation(array('order'=>$sameShopOrder))==='views/templates/hook/purchase.tpl', 'Guest valid key');
$data=json_decode($smarty->values['joobox_ga4_purchase'],true);
check($data['params']['transaction_id']==='1-55' && strpos($smarty->values['joobox_ga4_purchase'], $sameShopOrder->secure_key)===false, 'No secure key in purchase JSON');
Tools::$input=array();
$GLOBALS['context']->customer->id=8;
check($module->hookDisplayOrderConfirmation(array('order'=>$sameShopOrder))==='views/templates/hook/purchase.tpl', 'Owner purchase');
Module::$cmpEnabled=true;
$module->hookDisplayFooter(array());
check(json_decode($smarty->values['joobox_ga4_config'],true)['cmpExpected']===true, 'Frontend knows active Joobox CMP is required');
// Native standard checkout, core overrides and empty/foreign-shop carts.
class OrderControllerCore { public $php_self='custom-order'; }
$GLOBALS['context']->cart=new class { public $id=1; public $id_shop=1; public function getProducts(){return [['id_product'=>7,'id_product_attribute'=>12,'name'=>'Synthetic','cart_quantity'=>2,'price_with_reduction_without_tax'=>10.25]];} };
foreach (['cart'=>'view_cart','order'=>'begin_checkout','unknown'=>''] as $page=>$expected) {
 $GLOBALS['context']->controller=$controller;$controller->php_self=$page;$module->hookDisplayFooter([]);
 $events=json_decode($smarty->values['joobox_ga4_config'],true)['events'];
 check(($events[0]['name']??'')===$expected,'Correct checkout/cart detection: '.$page);
 if($expected)check($events[0]['params']['value']===20.5&&$events[0]['params']['currency']==='EUR','Checkout item sum/currency');
}
$GLOBALS['context']->controller=new OrderControllerCore();$module->hookDisplayFooter([]);
check(json_decode($smarty->values['joobox_ga4_config'],true)['events'][0]['name']==='begin_checkout','Core checkout override with renamed php_self');
$GLOBALS['context']->cart->id_shop=2;$module->hookDisplayFooter([]);
check(json_decode($smarty->values['joobox_ga4_config'],true)['events']===[],'Foreign shop cart cannot create checkout');
$GLOBALS['context']->cart=null;$module->hookDisplayFooter([]);
check(json_decode($smarty->values['joobox_ga4_config'],true)['events']===[],'Empty checkout cannot create begin_checkout');
$GLOBALS['context']->controller=$controller;
Module::$cmpEnabled=false;
Configuration::$values[1]['JOOIM_GA4_ENABLED']=0;
check(strpos($module->hookDisplayFooter(array()), 'views/templates/hook/footer.tpl')!==false && $smarty->values['joobox_ga4_config']==='', 'Attribution survives disabled analytics');
echo 'PASS '.$count." assertions\n";
