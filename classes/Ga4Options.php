<?php
/** Additive shop settings. Existing installations keep their event identities and values. */
class Ga4Options
{
    public static function defaults()
    {
        return ['category_mode'=>'none', 'order_identifier'=>'id', 'min_order_id'=>0, 'user_id'=>false, 'enhanced'=>false];
    }
    public static function validate(array $input)
    {
        $v = array_merge(self::defaults(), array_intersect_key($input, self::defaults()));
        if (!in_array($v['category_mode'], ['none','default','hierarchy'], true)
            || !in_array($v['order_identifier'], ['id','reference'], true)) { return null; }
        foreach (['user_id','enhanced'] as $key) {
            if (!in_array($v[$key], [true,false,0,1,'0','1'], true)) { return null; }
            $v[$key] = (bool) $v[$key];
        }
        if (!is_scalar($v['min_order_id']) || !preg_match('/^(0|[1-9][0-9]{0,9})$/D', (string) $v['min_order_id']) || (float) $v['min_order_id'] > 2147483647) { return null; }
        $v['min_order_id'] = (int) $v['min_order_id'];
        return $v;
    }
    public static function normalizedEmail($email)
    {
        if (!is_string($email)) { return null; }
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { return null; }
        list($local, $domain) = explode('@', $email, 2);
        if ($domain === 'gmail.com' || $domain === 'googlemail.com') { $local = str_replace('.', '', $local); }
        return $local.'@'.$domain;
    }
}
