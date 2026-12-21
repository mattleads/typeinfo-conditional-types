# Conditional return types in Symfony TypeInfo: before and after 7.4.24

Two scripts that show what `symfony/type-info` does with a conditional PHPDoc type such as
`($grouped is true ? array<string, list<Line>> : list<Line>)` before and after the fix released in
Symfony 7.4.24 (also in 8.1.12 and 8.2.0).

```bash
mkdir before after

(cd before && composer require symfony/type-info:7.4.23 'symfony/property-info:7.4.*' phpstan/phpdoc-parser phpdocumentor/type-resolver symfony/form:8.2.1 symfony/http-foundation:8.2.1)
(cd after  && composer require symfony/type-info:7.4.24 'symfony/property-info:7.4.*' phpstan/phpdoc-parser phpdocumentor/type-resolver symfony/form:8.2.1 symfony/http-foundation:8.2.1)

php resolve.php before    # every conditional type throws UnsupportedException
php resolve.php after     # each one resolves to the union of its branches

php property.php before   # PhpStanExtractor returns null, the chain falls back to the native "array"
php property.php after    # the getter's docblock type reaches PropertyInfo
```

`results/output.txt` holds the output recorded on PHP 8.4.22 with phpstan/phpdoc-parser 2.6.1.
