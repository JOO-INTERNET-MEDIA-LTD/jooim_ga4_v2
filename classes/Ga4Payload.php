<?php
/** Pure ecommerce mapping; deliberately excludes customer fields. */
class Ga4Payload
{
    public static function validMeasurementId($value)
    {
        return is_string($value) && (bool) preg_match('/^G-[A-Z0-9]{4,30}$/D', $value);
    }

    public static function json(array $value)
    {
        return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public static function cart(array $products, $currency)
    {
        $items = array();
        $value = 0.0;
        foreach ($products as $row) {
            $quantity = max(0, (int) $row['cart_quantity']);
            $price = max(0, (float) $row['price_with_reduction_without_tax']);
            if ($quantity === 0) {
                continue;
            }
            $key = (string) $row['id_product'] . ':' . (string) $row['id_product_attribute'] . ':' . (string) (isset($row['id_customization']) ? (int) $row['id_customization'] : 0);
            if (isset($items[$key])) {
                $oldQuantity = $items[$key]['quantity'];
                $items[$key]['price'] = ($items[$key]['price'] * $oldQuantity + $price * $quantity) / ($oldQuantity + $quantity);
                $items[$key]['quantity'] += $quantity;
            } else {
                $items[$key] = array('item_id' => (string) $row['id_product'], 'item_variant' => (string) $row['id_product_attribute'], 'item_name' => (string) $row['name'], 'price' => $price, 'quantity' => $quantity);
            }
            if (!empty($row['id_customization'])) {
                $items[$key]['id_customization'] = (string) (int) $row['id_customization'];
            }
            $value += $quantity * $price;
        }
        return array('currency' => (string) $currency, 'value' => round($value, 6), 'items' => array_slice(array_values($items), 0, 200));
    }

    public static function purchase($order, array $details, $currency)
    {
        $items = array();
        $value = 0.0;
        foreach ($details as $row) {
            $quantity = (int) $row['product_quantity'];
            if ($quantity <= 0) {
                continue;
            }
            $total = max(0, (float) $row['total_price_tax_excl']);
            $items[] = array('item_id' => (string) $row['product_id'], 'item_variant' => (string) $row['product_attribute_id'], 'item_name' => (string) $row['product_name'], 'price' => round($total / $quantity, 6), 'quantity' => $quantity);
            $value += $total;
        }
        $netValue = max(0, (float) $order->total_paid_tax_excl - (float) $order->total_shipping_tax_excl - (float) $order->total_wrapping_tax_excl);
        if ($value > 0) {
            $factor = $netValue / $value;
            foreach ($items as &$item) {
                $item['price'] = round($item['price'] * $factor, 6);
            }
            unset($item);
        }
        $value = $netValue;
        return array('transaction_id' => (string) $order->id_shop . '-' . (string) $order->id,
            'currency' => (string) $currency, 'value' => round($value, 6),
            'tax' => round(max(0, (float) $order->total_paid_tax_incl - (float) $order->total_paid_tax_excl), 6),
            'shipping' => (float) $order->total_shipping_tax_excl, 'items' => array_slice(array_values($items), 0, 200));
    }
}
