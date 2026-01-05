<?php
function cart_value($cart) {
    $total = 0;
    foreach ($cart['items'] as $item) {
        $total += $item['unitPrice'] * $item['quantity'];
    }
    return $total;
}

function cart_items_count($cart) {
    return array_sum(array_column($cart['items'], 'quantity'));
}

function cart_categories($cart) {
    return array_unique(array_column($cart['items'], 'category'));
}

function calculate_discount($coupon, $cartValue) {
    if ($coupon['discountType'] === 'FLAT') return $coupon['discountValue'];
    $discount = ($coupon['discountValue'] / 100) * $cartValue;
    return isset($coupon['maxDiscountAmount']) ? min($discount, $coupon['maxDiscountAmount']) : $discount;
}
