<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Coupon extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('CouponStore');
        $this->load->helper('coupon');
        header('Content-Type: application/json');
    }

    public function create() {
        $coupon = json_decode(file_get_contents("php://input"), true);
        CouponStore::$coupons[$coupon['code']] = $coupon;
        echo json_encode(['message' => 'Coupon created']);
    }

    public function index() {
        echo json_encode(array_values(CouponStore::$coupons));
    }

    public function bestCoupon() {
        $data = json_decode(file_get_contents("php://input"), true);
        $user = $data['user'];
        $cart = $data['cart'];

        $now = strtotime(date('Y-m-d'));
        $cartValue = cart_value($cart);
        $itemsCount = cart_items_count($cart);
        $categories = cart_categories($cart);

        $eligible = [];

        foreach (CouponStore::$coupons as $coupon) {
            if ($now < strtotime($coupon['startDate']) || $now > strtotime($coupon['endDate'])) continue;
            $e = $coupon['eligibility'] ?? [];

            if (!empty($e['allowedUserTiers']) && !in_array($user['userTier'], $e['allowedUserTiers'])) continue;
            if (!empty($e['minLifetimeSpend']) && $user['lifetimeSpend'] < $e['minLifetimeSpend']) continue;
            if (!empty($e['minOrdersPlaced']) && $user['ordersPlaced'] < $e['minOrdersPlaced']) continue;
            if (!empty($e['firstOrderOnly']) && $user['ordersPlaced'] > 0) continue;
            if (!empty($e['allowedCountries']) && !in_array($user['country'], $e['allowedCountries'])) continue;
            if (!empty($e['minCartValue']) && $cartValue < $e['minCartValue']) continue;
            if (!empty($e['minItemsCount']) && $itemsCount < $e['minItemsCount']) continue;
            if (!empty($e['applicableCategories']) && !array_intersect($categories, $e['applicableCategories'])) continue;
            if (!empty($e['excludedCategories']) && array_intersect($categories, $e['excludedCategories'])) continue;

            $coupon['computedDiscount'] = calculate_discount($coupon, $cartValue);
            $eligible[] = $coupon;
        }

        if (!$eligible) {
            echo json_encode(null);
            return;
        }

        usort($eligible, function($a, $b) {
            return [$b['computedDiscount'], $a['endDate'], $a['code']]
                <=>
                   [$a['computedDiscount'], $b['endDate'], $b['code']];
        });

        echo json_encode($eligible[0]);
    }
}
