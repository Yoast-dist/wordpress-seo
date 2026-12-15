<?php

declare (strict_types=1);
namespace YoastSEO_Vendor\GuzzleHttp\Promise;

/**
 * @deprecated Is will be removed in guzzlehttp/promises:4.0. Use State instead.
 */
final class Is
{
    /**
     * Returns true if a promise is pending.
     *
     * @deprecated Is::pending() will be removed in guzzlehttp/promises:4.0. Use
     *             State::isPending() instead.
     */
    public static function pending(\YoastSEO_Vendor\GuzzleHttp\Promise\PromiseInterface $promise) : bool
    {
        \YoastSEO_Vendor\trigger_deprecation('guzzlehttp/promises', '2.6', '%s() is deprecated and will be removed in 4.0. Use %s::isPending() instead.', __METHOD__, \YoastSEO_Vendor\GuzzleHttp\Promise\State::class);
        return \YoastSEO_Vendor\GuzzleHttp\Promise\State::isPending($promise);
    }
    /**
     * Returns true if a promise is fulfilled or rejected.
     *
     * @deprecated Is::settled() will be removed in guzzlehttp/promises:4.0. Use
     *             State::isSettled() instead.
     */
    public static function settled(\YoastSEO_Vendor\GuzzleHttp\Promise\PromiseInterface $promise) : bool
    {
        \YoastSEO_Vendor\trigger_deprecation('guzzlehttp/promises', '2.6', '%s() is deprecated and will be removed in 4.0. Use %s::isSettled() instead.', __METHOD__, \YoastSEO_Vendor\GuzzleHttp\Promise\State::class);
        return \YoastSEO_Vendor\GuzzleHttp\Promise\State::isSettled($promise);
    }
    /**
     * Returns true if a promise is fulfilled.
     *
     * @deprecated Is::fulfilled() will be removed in guzzlehttp/promises:4.0.
     *             Use State::isFulfilled() instead.
     */
    public static function fulfilled(\YoastSEO_Vendor\GuzzleHttp\Promise\PromiseInterface $promise) : bool
    {
        \YoastSEO_Vendor\trigger_deprecation('guzzlehttp/promises', '2.6', '%s() is deprecated and will be removed in 4.0. Use %s::isFulfilled() instead.', __METHOD__, \YoastSEO_Vendor\GuzzleHttp\Promise\State::class);
        return \YoastSEO_Vendor\GuzzleHttp\Promise\State::isFulfilled($promise);
    }
    /**
     * Returns true if a promise is rejected.
     *
     * @deprecated Is::rejected() will be removed in guzzlehttp/promises:4.0.
     *             Use State::isRejected() instead.
     */
    public static function rejected(\YoastSEO_Vendor\GuzzleHttp\Promise\PromiseInterface $promise) : bool
    {
        \YoastSEO_Vendor\trigger_deprecation('guzzlehttp/promises', '2.6', '%s() is deprecated and will be removed in 4.0. Use %s::isRejected() instead.', __METHOD__, \YoastSEO_Vendor\GuzzleHttp\Promise\State::class);
        return \YoastSEO_Vendor\GuzzleHttp\Promise\State::isRejected($promise);
    }
}
