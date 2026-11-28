<?php
class Checkout {
    static function calculate($qty, $price) {
        return $qty * $price;
    }
}