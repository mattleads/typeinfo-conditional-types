<?php
require ($argv[1] ?? 'after').'/vendor/autoload.php';

use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\TypeInfo\Exception\UnsupportedException;
use Symfony\Component\TypeInfo\TypeResolver\TypeResolver;

$resolver = TypeResolver::create();
printf("symfony/type-info %s\n", \Composer\InstalledVersions::getPrettyVersion('symfony/type-info'));

$subjects = [
    '(T is string ? int : float)',
    '($foo is not string ? int : float)',
    '($foo is null ? null : string)',
    '($foo is null ? int : int)',
    '($foo is null ? mixed : int)',
    '($deep is true ? ($flatten is true ? int : float) : string)',
    '($fqcn is null ? array<class-string<Stringable>, list<Stringable>> : list<Stringable>)',
    new \ReflectionMethod(ResponseHeaderBag::class, 'getCookies'),
    new \ReflectionMethod(FormInterface::class, 'getErrors'),
];

foreach ($subjects as $subject) {
    $label = $subject instanceof \ReflectionMethod ? $subject->class.'::'.$subject->name.'()' : $subject;
    try {
        printf("%-90s => %s\n", $label, $resolver->resolve($subject));
    } catch (UnsupportedException $e) {
        printf("%-90s => %s: %s\n", $label, $e::class, $e->getMessage());
    }
}
