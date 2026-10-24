<?php
// Loopback-only synthetic identity boundary fixture.
$method=$_SERVER['REQUEST_METHOD'];
ob_start();require dirname(__DIR__).'/advanced.php';ob_end_clean();
$_SERVER['REQUEST_METHOD']=$method;
Tools::$input=$_GET;
$GLOBALS['context']->shop->id=1;
$GLOBALS['context']->shop->domain_ssl='shop.test';
$GLOBALS['context']->customer->logged=($_GET['fixture'] ?? '') !== 'anonymous';
$GLOBALS['context']->customer->is_guest=($_GET['fixture'] ?? '') === 'guest';
Configuration::$values[1]['JOOIM_GA4_ENABLED']=1;
Configuration::$values[1]['JOOIM_GA4_OPTIONS']=json_encode(array_merge(Ga4Options::defaults(),['user_id'=>true,'enhanced'=>true]));
Order::$fixtures[55]=['id_shop'=>1,'id_customer'=>8];
Order::$fixtures[56]=['id_shop'=>1,'id_customer'=>9];
Order::$fixtures[57]=['id_shop'=>2,'id_customer'=>8];
class ModuleFrontController {
    public $context; public $module; public $ajax=false;
    public function __construct() { $this->context=$GLOBALS['context'];$this->module=$GLOBALS['module'];$this->ajax=false; }
    public function run() { $this->initContent();if(!$this->ajax)throw new RuntimeException('Not JSON');$this->displayAjax(); }
}
require dirname(__DIR__,2).'/controllers/front/identity.php';
(new Jooim_ga4_v2IdentityModuleFrontController())->run();
