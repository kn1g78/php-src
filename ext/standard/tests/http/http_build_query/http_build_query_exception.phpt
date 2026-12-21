--TEST--
http_build_query() stops processing input after an exception
--FILE--
<?php
enum First { case A; }
enum Second { case B; }

foreach ([
    [First::A, Second::B],
    [[First::A], Second::B],
    [First::A, [Second::B]],
] as $data) {
    try {
        http_build_query($data);
    } catch (ValueError $e) {
        echo $e->getMessage(), "\n";
        var_dump($e->getPrevious());
    }
}

set_error_handler(static function () {
    throw new ErrorException('Object deprecation');
}, E_DEPRECATED);

$object = (object) ['value' => First::A];
foreach ([$object, [$object]] as $data) {
    try {
        http_build_query($data);
    } catch (ErrorException $e) {
        echo $e->getMessage(), "\n";
    }
}
restore_error_handler();
?>
--EXPECT--
Unbacked enum First cannot be converted to a string
NULL
Unbacked enum First cannot be converted to a string
NULL
Unbacked enum First cannot be converted to a string
NULL
Object deprecation
Object deprecation
