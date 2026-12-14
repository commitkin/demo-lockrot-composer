<?php
require __DIR__.'/../vendor/autoload.php';

register_shutdown_function(static function (): void {
    $name = 'composer/composer';
    $root = realpath(__DIR__.'/../vendor/'.$name);
    if ($root !== realpath(Composer\InstalledVersions::getInstallPath($name))) {
        throw new RuntimeException('Unexpected install path');
    }
    echo "Library $name label=", Composer\InstalledVersions::getPrettyVersion($name),
        " reference=", Composer\InstalledVersions::getReference($name), PHP_EOL;
    foreach ([Composer\DependencyResolver\Pool::class, Lockrot\Solver\SolverInputs::class, Lockrot\Tests\Unit\Solver\ComposerSolverTest::class] as $class) {
        if (!class_exists($class, false)) {
            throw new RuntimeException("$class was not loaded");
        }
        $file = (new ReflectionClass($class))->getFileName();
        if ($class === Composer\DependencyResolver\Pool::class && $file !== $root.'/src/Composer/DependencyResolver/Pool.php') {
            throw new RuntimeException('Unexpected Pool source');
        }
        echo "$file sha256=", hash_file('sha256', $file), PHP_EOL;
    }
    echo 'Library runtime version ', Composer\Composer::getVersion(), PHP_EOL;
});
