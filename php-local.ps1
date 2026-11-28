function Get-QuedoPhp {
    param([string]$Xampp = 'C:\xampp', [string]$Php)

    if (!$Php) { $Php = Join-Path $Xampp 'quedo-php-8.5.13' }
    $executable = Join-Path $Php 'php.exe'
    if (!(Test-Path -LiteralPath $executable)) {
        throw "Instala PHP 8.5 para Quedo en $Php."
    }
    $version = & $executable -n -r 'echo PHP_MAJOR_VERSION, ".", PHP_MINOR_VERSION;'
    if ($LASTEXITCODE -ne 0 -or $version -ne '8.5') {
        throw "Quedo necesita PHP 8.5. El ejecutable seleccionado informa $version."
    }
    return (Resolve-Path -LiteralPath $executable).Path
}
