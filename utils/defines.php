<?php

// Defines
define('MOBBEX_WC_TEXT_DOMAIN', 'mobbex-for-woocommerce');

// API host: production unless MOBBEX_API_URL is set (test environments only, see \Mobbex\Api::getBaseUrl)
define('MOBBEX_API_BASE_URL', \Mobbex\Api::getBaseUrl());

define('MOBBEX_CHECKOUT', MOBBEX_API_BASE_URL . '/p/checkout');
define('MOBBEX_REFUND', MOBBEX_API_BASE_URL . '/p/operations/{ID}/refund');
define('MOBBEX_CAPTURE_PAYMENT', MOBBEX_API_BASE_URL . '/p/operations/{id}/capture');

// Sources and plans
define('MOBBEX_SOURCES', MOBBEX_API_BASE_URL . '/p/sources');
define('MOBBEX_ADVANCED_PLANS', MOBBEX_API_BASE_URL . '/p/sources/rules/{rule}/installments');

// Coupon URL
define('MOBBEX_COUPON', 'https://mobbex.com/console/{entity.uid}/operations/?oid={payment.id}');

define('MOBBEX_WC_GATEWAY', 'WC_Gateway_Mobbex');
define('MOBBEX_WC_TRANSPARENT', 'WC_Gateway_Mobbex_Transparent');
define('MOBBEX_WC_GATEWAY_ID', 'mobbex');
define('MOBBEX_WC_GATEWAY_TRANSPARENT_ID', 'mobbex_transparent');

define('MOBBEX_VERSION', '6.0.1');
define('MOBBEX_SDK_VERSION', '1.1.0');
define('MOBBEX_EMBED_VERSION', '1.2.0');

define('MOBBEX_LIST_PLANS', MOBBEX_API_BASE_URL . '/p/sources/list/arg/{tax_id}?total={total}');

define('MOBBEX_PAYMENT_IMAGE', 'https://res.mobbex.com/images/sources/{reference}.png');

