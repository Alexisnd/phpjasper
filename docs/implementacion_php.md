# Plan de Actualización PHPJasper para PHP 7.4+

## Resumen

Actualizar la librería PHPJasper para que funcione con JasperReports 7.0.2 manteniendo compatibilidad con **PHP 7.4+**.

> [!IMPORTANT]
> Se mantiene compatibilidad con PHP 7.4 para soportar proyectos legacy mientras se aprovechan las nuevas capacidades de JasperReports 7.

---

## Cambios Propuestos

### Componente: Configuración del Proyecto

#### [MODIFY] [composer.json](file:///home/carlosortega/proyectos/phpjasper/composer.json)

Actualizar requisitos de PHP y dependencias de desarrollo:

```diff
"require": {
-   "php": "^7.2|^8.0"
+   "php": "^7.4|^8.0|^8.1|^8.2|^8.3"
},
"require-dev": {
-   "phpunit/phpunit": "^8.4|^9.4",
+   "phpunit/phpunit": "^9.6",
    "php-coveralls/php-coveralls": "^2.2",
    "squizlabs/php_codesniffer": "*",
-   "phpstan/phpstan": "^0.12.5"
+   "phpstan/phpstan": "^1.10"
}
```

**Notas:**
- PHPUnit 9.6 soporta PHP 7.4 - 8.3
- PHPStan 1.10 soporta PHP 7.4+
- Se elimina PHP 7.2/7.3 por EOL

---

### Componente: Clase Principal

#### [MODIFY] [PHPJasper.php](file:///home/carlosortega/proyectos/phpjasper/src/PHPJasper.php)

##### 1. Agregar nuevo formato de salida

```diff
protected $formats = [
    'pdf', 'rtf', 'xls', 'xlsx', 'docx', 'odt', 'ods',
-   'pptx', 'csv', 'html', 'xhtml', 'xml', 'jrprint'
+   'pptx', 'csv', 'html', 'xhtml', 'xml', 'jrprint', 'text'
];
```

##### 2. Agregar constantes de versión

```php
/**
 * Versión mínima de Java requerida
 */
public const MIN_JAVA_VERSION = 17;

/**
 * Versión de JasperReports incluida
 */
public const JASPER_REPORTS_VERSION = '7.0.2';
```

##### 3. Agregar método de validación de Java (opcional, no en constructor)

```php
/**
 * Verifica que Java 17+ esté disponible
 *
 * @return array{version: int, full: string}
 * @throws Exception\InvalidJavaVersion
 */
public function validateJavaVersion(): array
{
    $output = [];
    $returnVar = 0;
    exec('java -version 2>&1', $output, $returnVar);

    if ($returnVar !== 0 || empty($output)) {
        throw new Exception\InvalidJavaVersion('Java is not installed or not accessible');
    }

    $version = 0;
    $fullVersion = $output[0] ?? '';

    if (preg_match('/version "(\d+)/', $fullVersion, $matches)) {
        $version = (int) $matches[1];
    }

    if ($version < self::MIN_JAVA_VERSION) {
        throw new Exception\InvalidJavaVersion(
            sprintf('JasperReports 7 requires Java %d+. Found: %d', self::MIN_JAVA_VERSION, $version)
        );
    }

    return ['version' => $version, 'full' => $fullVersion];
}

/**
 * Obtiene información de la versión de JasperStarter
 *
 * @return string
 */
public function getVersion(): string
{
    $output = [];
    $currentDir = getcwd();
    chdir($this->pathExecutable);
    exec($this->checkServer() . ' -V 2>&1', $output);
    chdir($currentDir);

    return implode("\n", $output);
}
```

---

### Componente: Nueva Excepción

#### [NEW] [InvalidJavaVersion.php](file:///home/carlosortega/proyectos/phpjasper/src/Exception/InvalidJavaVersion.php)

```php
<?php

declare(strict_types=1);

namespace PHPJasper\Exception;

use Exception;

/**
 * Exception thrown when Java version is incompatible
 */
class InvalidJavaVersion extends Exception
{
    /**
     * @param string $message
     * @param int $code
     * @param Exception|null $previous
     */
    public function __construct(
        string $message = '',
        int $code = 0,
        ?Exception $previous = null
    ) {
        if (empty($message)) {
            $message = 'Java 17 or higher is required for JasperReports 7';
        }
        parent::__construct($message, $code, $previous);
    }
}
```

---

### Componente: Tests

#### [MODIFY] [PHPJasperTest.php](file:///home/carlosortega/proyectos/phpjasper/tests/PHPJasperTest.php)

Agregar nuevos tests:

```php
/** @test */
public function validateJavaVersionReturnsVersionInfo(): void
{
    $javaInfo = $this->instance->validateJavaVersion();
    
    $this->assertIsArray($javaInfo);
    $this->assertArrayHasKey('version', $javaInfo);
    $this->assertArrayHasKey('full', $javaInfo);
    $this->assertGreaterThanOrEqual(17, $javaInfo['version']);
}

/** @test */
public function getVersionReturnsJasperStarterInfo(): void
{
    $version = $this->instance->getVersion();
    
    $this->assertStringContainsString('JasperStarter', $version);
    $this->assertStringContainsString('7.0.2', $version);
}

/** @test */
public function supportsTextFormat(): void
{
    $result = $this->instance->process(
        'examples/hello_world.jrxml',
        '{output_file}',
        ['format' => ['text']]
    );
    
    $this->assertStringContainsString('-f text', $result->output());
}

/** @test */
public function hasCorrectConstants(): void
{
    $this->assertEquals(17, PHPJasper::MIN_JAVA_VERSION);
    $this->assertEquals('7.0.2', PHPJasper::JASPER_REPORTS_VERSION);
}
```

---

### Componente: Documentación

#### [MODIFY] [CHANGES.md](file:///home/carlosortega/proyectos/phpjasper/CHANGES.md)

Agregar entrada para nueva versión:

```markdown
## 4.0.0 (2026-01-28)

### Breaking Changes
- **Java 17+ requerido** - JasperReports 7 requiere Java 17 o superior
- **PHP 7.4+ requerido** - Se elimina soporte para PHP 7.2 y 7.3
- Los reportes .jrxml existentes deben ser actualizados a formato JRXML 7

### Added
- JasperReports actualizado a **7.0.2**
- JasperStarter actualizado a **3.7.0**
- Nuevo método `validateJavaVersion()` para verificar compatibilidad
- Nuevo método `getVersion()` para obtener información de JasperStarter
- Nueva excepción `InvalidJavaVersion`
- Nuevo formato de salida: `text`
- Constantes `MIN_JAVA_VERSION` y `JASPER_REPORTS_VERSION`
- 125 JARs actualizados (antes 70)

### Changed
- Groovy actualizado de 2.4.12 a 4.0.24
- Jackson actualizado a 2.17.1
- iText reemplazado por OpenPDF 1.3.32
- Arquitectura modular de JasperReports 7

### Removed
- Soporte para gráficos 3D (ahora se renderizan en 2D)
- Componente Google Maps
- Query executer para PL/SQL
```

---

## Plan de Verificación

### Tests Automatizados

Ejecutar los tests existentes más los nuevos:

```bash
cd /home/carlosortega/proyectos/phpjasper
composer install
composer test
```

**Tests existentes (15 tests):**
- `constructor` - Verifica instanciación
- `compile` - Verifica comando compile
- `process` - Verifica comando process
- `processWithOptions` - Verifica opciones
- `listParameters` - Verifica list_parameters
- `compileWithWrongInput` - Excepción InvalidInputFile
- `outputWithUserOnExecute` - Ejecución como usuario
- `executeWithoutCompile` - Excepción InvalidCommandExecutable
- `invalidInputFile` - Excepción InvalidInputFile
- `execute` - Ejecución básica
- `executeWithOutput` - Ejecución con output
- `executeThrowsInvalidResourceDirectory` - Excepción InvalidResourceDirectory
- `listParametersWithWrongInput` - Excepción InvalidInputFile
- `processWithWrongInput` - Excepción InvalidInputFile
- `processWithWrongFormat` - Excepción InvalidFormat

**Nuevos tests propuestos (4 tests):**
- `validateJavaVersionReturnsVersionInfo` - Verificación de Java 17+
- `getVersionReturnsJasperStarterInfo` - Información de JasperStarter
- `supportsTextFormat` - Nuevo formato text
- `hasCorrectConstants` - Constantes de versión

### Verificación Manual

1. **Verificar versión de Java:**
   ```bash
   java -version
   # Debe mostrar versión 17+
   ```

2. **Verificar JasperStarter funciona:**
   ```bash
   cd /home/carlosortega/proyectos/phpjasper
   ./bin/jasperstarter/bin/jasperstarter -V
   # Debe mostrar: JasperStarter 3.7 ... JasperReports: 7.0.2
   ```

3. **Compilar un reporte de ejemplo:**
   ```bash
   php -r "
   require 'vendor/autoload.php';
   \$jasper = new PHPJasper\PHPJasper();
   echo \$jasper->compile('examples/hello_world.jrxml')->output();
   "
   ```

---

## Resumen de Archivos a Modificar

| Archivo | Acción | Descripción |
|---------|--------|-------------|
| `composer.json` | MODIFY | Requisitos PHP 7.4+, PHPUnit 9.6, PHPStan 1.10 |
| `src/PHPJasper.php` | MODIFY | Nuevo formato, constantes, métodos de versión |
| `src/Exception/InvalidJavaVersion.php` | NEW | Excepción para Java incompatible |
| `tests/PHPJasperTest.php` | MODIFY | 4 nuevos tests |
| `CHANGES.md` | MODIFY | Documentar versión 4.0.0 |

---

## Notas de Compatibilidad

- **PHP 7.4**: Soportado (mínimo requerido)
- **PHP 8.0-8.3**: Soportado
- **Java 17+**: Requerido (hardcoded en JasperReports 7)
- **Reportes existentes**: Deben migrarse a formato JRXML 7 usando Jaspersoft Studio 7
