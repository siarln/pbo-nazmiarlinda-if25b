<?php

namespace PBO\Marketplace;

require_once('./Payment.php');

use Pbo\Marketplace\Payment;

class qriss extends Payment {
    public function pay() {
        return "bayar via qriss";
    }

}