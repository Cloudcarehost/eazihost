<?php

use App\Models\Promotion;

it('uses the isolated content promotions table instead of WHMCS promotions', function () {
    expect((new Promotion())->getTable())->toBe('content_promotions');
});
