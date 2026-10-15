<?php

namespace Test\ICanBoogie;

use function file_put_contents;
use function uniqid;
use function var_export;

final class SetStateHelper
{
    /**
     * @template T of object
     *
     * @param T $object
     *
     * @return T
     */
    public static function export_import(object $object): object
    {
        $code = '<?php return ' . var_export($object, true) . ';';
        $filename = uniqid();
        $pathname = SANDBOX . "/$filename.php";

        file_put_contents($pathname, $code);

        /** @var T */
        return require $pathname;
    }
}
