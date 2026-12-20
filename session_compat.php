<?php
/*
Compatibility shim: sessions created by MadelineProto 8.6.x serialize
BigInteger values from the phpseclib4 namespace. MadelineProto 8.7 moved to
phpseclib3, so those objects come back as __PHP_Incomplete_Class and every
request using an existing session fails with a TypeError.

Aliasing the old class name to the current one lets old sessions load without
forcing every user to log in again.
*/
require_once __DIR__ . '/vendor/autoload.php';

if (!class_exists('phpseclib4\\Math\\BigInteger', false)
    && class_exists('phpseclib3\\Math\\BigInteger')) {
    class_alias('phpseclib3\\Math\\BigInteger', 'phpseclib4\\Math\\BigInteger');
}
