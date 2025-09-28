<?php

namespace PCG\traits;

/**
 * Трейт обработки вызова недоступных методов
 *
 * @author max
 * @package \PCG\traits
 * @example /includes/components/traits/CallNoExistMethods.trait.php
 */

trait CallNoExistMethods {
    public function __call($methodName, $methodArguments) {
        throw new \Exception('Вызов несуществующего метода '.$methodName);
    }

    public static function __callStatic($methodName, $methodArguments) {
        throw new \Exception('Вызов несуществующего метода '.$methodName);
    }
}
