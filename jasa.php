<?php
namespace Pbo\Marketplace;

require_once('./propertyconstant.php');
require_once('./payment.php');

use Pbo\Marketplace\produk;
use Pbo\Marketplace\Payment;

class Jasa {
    
use produk;

    public function payment(Payment $payment){
    return $payment->pay();
    }
}