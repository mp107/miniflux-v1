<?php

// The unit tests still use the PHPUnit 4 class name. PHPUnit 9 removed it,
// so provide the old alias without affecting the legacy PHPUnit 4 jobs.
if (class_exists('PHPUnit\\Framework\\TestCase') && !class_exists('PHPUnit_Framework_TestCase', false)) {
    class_alias('PHPUnit\\Framework\\TestCase', 'PHPUnit_Framework_TestCase');
}
