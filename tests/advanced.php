<?php
ob_start(); require __DIR__.'/run.php'; ob_end_clean();
$before = $count;
check(Ga4Options::validate([]) === Ga4Options::defaults(), 'Backwards-compatible defaults');
foreach ([['category_mode'=>'injected'],['order_identifier'=>'user'],['min_order_id'=>'-1'],['min_order_id'=>['bad']],['min_order_id'=>'1e2'],['min_order_id'=>'2147483648'],['enhanced'=>'true']] as $bad) {
    check(Ga4Options::validate($bad) === null, 'Strict advanced option validation');
}
check(Ga4Options::normalizedEmail(' Test.Example@Gmail.com ') === 'testexample@gmail.com', 'Google email normalization');
check(Ga4Options::normalizedEmail('test.example@shop.test') === 'test.example@shop.test', 'Other domains preserve dots');
check(Ga4Options::normalizedEmail('invalid') === null, 'Invalid email excluded');
$GLOBALS['context']->shop->id=1;
Configuration::$values[1]['JOOIM_GA4_ENABLED']=1;
$original = Configuration::$values[1];
Tools::$input=['saveGa4'=>'1','ga4_token'=>'isolated-test-nonce','measurement_id'=>'G-ABCD123456','enabled'=>'1','user_id'=>'1','enhanced'=>'1','min_order_id'=>'-1'];
check(strpos($module->getContent(),'ERROR:') !== false && Configuration::$values[1] === $original, 'Invalid advanced values never write configuration');
Tools::$input['min_order_id']='0';
check(strpos($module->getContent(),'OK:') !== false, 'Authorized optional identity configuration saved');
check(strlen(Configuration::$values[1]['JOOIM_GA4_IDENTITY_SALT']) === 64, 'Salt generated only on authorized save');
$salt=Configuration::$values[1]['JOOIM_GA4_IDENTITY_SALT'];
$admin=$module->getContent();
check(strpos($admin,$salt) === false, 'Secret never rendered in settings');
check(strpos($admin,'Meranie') !== false && strpos($admin,'Objednávky') !== false && strpos($admin,'Pokročilé') !== false, 'All three tabs localized');
Tools::$input=[];
foreach (['measurement','orders','advanced','bad'] as $tab) {
    Tools::$input=['ga4_tab'=>$tab];$html=$module->getContent();
    $previous=libxml_use_internal_errors(true);$dom=new DOMDocument();$dom->loadHTML($html);libxml_clear_errors();libxml_use_internal_errors($previous);$xpath=new DOMXPath($dom);
    check($xpath->query('//section[@role="tabpanel" and not(@hidden)]')->length===1,'Exactly one server-visible tab');
}
Tools::$input=[];
$GLOBALS['context']->customer = new class {
    public $id=8; public $is_guest=false; public $email='Test.Example@gmail.com'; public $logged=true;
    public function isLogged($guests = false) { return $this->logged && ($guests || !$this->is_guest); }
};
Order::$fixtures[55]=['id_shop'=>1,'id_customer'=>8];
$identity=$module->identityPayload(55);
check(preg_match('/^[a-f0-9]{64}$/D',$identity['user_id'])===1 && $identity['user_id'] !== hash('sha256','8'), 'User-ID is opaque HMAC');
check($identity['user_data']['sha256_email_address'] === hash('sha256','testexample@gmail.com'), 'Enhanced email hashed server-side');
check(strpos(Ga4Payload::json($identity),'@')===false && strpos(Ga4Payload::json($identity),$salt)===false, 'No raw email or signing secret in response');
check($module->identityPayload()['user_data']===null,'No email hash outside purchase');
Order::$fixtures[55]['id_customer']=9;
check($module->identityPayload(55)['user_data']===null,'Foreign owner purchase never receives buyer hash');
Order::$fixtures[55]=['id_shop'=>2,'id_customer'=>8];
check($module->identityPayload(55)['user_data']===null,'Cross-shop order rejected');
Order::$fixtures[55]=['id_shop'=>1,'id_customer'=>8];
$GLOBALS['context']->customer->is_guest=true;
check($module->identityPayload(55)['user_id']===null && $module->identityPayload(55)['user_data']!==null,'Guest owned purchase may use hash but never User-ID');
$GLOBALS['context']->customer->logged=false;
check($module->identityPayload(55)===['user_id'=>null,'user_data'=>null],'Logged-out session gets no identifiers');
$GLOBALS['context']->customer->logged=true;$GLOBALS['context']->customer->is_guest=false;
$module->hookDisplayFooter([]);$public=$smarty->values['joobox_ga4_config'];
check(strpos($public,$identity['user_id'])===false && strpos($public,$identity['user_data']['sha256_email_address'])===false && strpos($public,'@')===false,'Shared HTML contains flags only, no private identifiers');
$v=$module->options();$v['order_identifier']='reference';$v['min_order_id']=56;Configuration::$values[1]['JOOIM_GA4_OPTIONS']=json_encode($v);
$order=new Order(55);
check($module->hookDisplayOrderConfirmation(['order'=>$order])==='','Lower order threshold suppresses old order events');
$v['min_order_id']=55;Configuration::$values[1]['JOOIM_GA4_OPTIONS']=json_encode($v);
check($module->hookDisplayOrderConfirmation(['order'=>$order])!=='','Threshold is inclusive');
$payload=json_decode($smarty->values['joobox_ga4_purchase'],true);
check($payload['params']['transaction_id']==='1-SYNTHETIC-55-55','Reference identity includes shop and unique internal order ID');
check($payload['params']['value']===20.5 && $payload['params']['tax']===4.1,'Order identity options do not change revenue calculation');
// Exercise category hierarchy using minimal native API doubles and a cycle.
class Product {
    public $id; public $id_category_default=4;
    public function __construct($id,$full=false,$lang=null,$shop=null) { $this->id=$id; }
    public function isAssociatedToShop($shop) { return $shop===1; }
}
class Category {
    public $id;public $id_parent;public $name;
    public static $parents=[2=>1,3=>2,4=>3];
    public function __construct($id,$lang=null,$shop=null){$this->id=$id;$this->id_parent=self::$parents[$id]??0;$this->name=($lang===2?'FR':'SK').'-'.$id;}
    public function isAssociatedToShop($shop){return $shop===1;}
}
$GLOBALS['context']->language->id=2;
$v['category_mode']='hierarchy';Configuration::$values[1]['JOOIM_GA4_OPTIONS']=json_encode($v);
$reflect=new ReflectionMethod($module,'categories');$reflect->setAccessible(true);
$categorized=$reflect->invoke($module,['items'=>[['item_id'=>'7']]]);
check($categorized['items'][0]['item_category']==='FR-3' && $categorized['items'][0]['item_category2']==='FR-4','Localized taxonomy root-to-leaf excluding home');
$v['category_mode']='default';Configuration::$values[1]['JOOIM_GA4_OPTIONS']=json_encode($v);
check($reflect->invoke($module,['items'=>[['item_id'=>'7']]])['items'][0]['item_category']==='FR-4','Default category only');
Category::$parents[3]=4;$v['category_mode']='hierarchy';Configuration::$values[1]['JOOIM_GA4_OPTIONS']=json_encode($v);
check(count($reflect->invoke($module,['items'=>[['item_id'=>'7']]])['items'][0])<=6,'Cyclic taxonomy bounded');
$GLOBALS['context']->shop->id=2;
check($module->options()===Ga4Options::defaults(),'Options remain shop isolated');
echo 'PASS '.($count-$before)." advanced options/identity/category/security assertions\n";
