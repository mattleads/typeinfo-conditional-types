<?php
require ($argv[1] ?? 'after').'/vendor/autoload.php';

use Symfony\Component\PropertyInfo\Extractor\PhpStanExtractor;
use Symfony\Component\PropertyInfo\Extractor\ReflectionExtractor;
use Symfony\Component\PropertyInfo\PropertyInfoExtractor;

final class Invoice
{
    private array $lines = [];

    /**
     * @return ($grouped is true ? array<string, list<InvoiceLine>> : list<InvoiceLine>)
     */
    public function getLines(bool $grouped = false): array
    {
        return $this->lines;
    }
}

final class InvoiceLine
{
}

printf("symfony/type-info %s, symfony/property-info %s\n", \Composer\InstalledVersions::getPrettyVersion('symfony/type-info'), \Composer\InstalledVersions::getPrettyVersion('symfony/property-info'));

$phpstan = new PhpStanExtractor();
$reflection = new ReflectionExtractor();
$chain = new PropertyInfoExtractor(typeExtractors: [$phpstan, $reflection]);

printf("PhpStanExtractor::getType(Invoice, lines)      => %s\n", $phpstan->getType(Invoice::class, 'lines') ?? 'null');
printf("ReflectionExtractor::getType(Invoice, lines)   => %s\n", $reflection->getType(Invoice::class, 'lines') ?? 'null');
printf("PropertyInfoExtractor chain getType            => %s\n", $chain->getType(Invoice::class, 'lines') ?? 'null');
