# Análisis del Proyecto PHPJasper

## Información General

| Aspecto | Descripción |
|---------|-------------|
| **Nombre del Paquete** | `alexisortega/phpjasper` |
| **Descripción** | Generador de reportes PHP utilizando JasperReports |
| **Licencia** | MIT |
| **Autor Principal** | Carlos Alexis Ortega |
| **Versión Actual** | 3.4.0 |
| **PHP Requerido** | `^7.2 \| ^8.0` |

---

## Descripción del Proyecto

**PHPJasper** es una librería PHP que actúa como wrapper para **JasperStarter**, permitiendo generar reportes en múltiples formatos (PDF, RTF, XLS, XLSX, DOCX, ODT, ODS, PPTX, CSV, HTML, XHTML, XML, JRPRINT) a partir de plantillas JasperReports (.jrxml).

### Propósito Principal
- Proporcionar una interfaz PHP simple y fluida para compilar y procesar reportes de JasperReports
- Abstraer la complejidad de JasperStarter mediante una API orientada a objetos
- Soportar múltiples fuentes de datos (bases de datos, JSON, XML)

---

## Arquitectura del Proyecto

### Estructura de Directorios

```
phpjasper/
├── bin/                          # Binarios de JasperStarter
│   └── jasperstarter/           # Motor de JasperReports (79 archivos)
├── docs/                         # Documentación
├── examples/                     # Ejemplos de uso
│   ├── hello_world.jrxml        # Reporte básico
│   ├── hello_world_params.jrxml # Reporte con parámetros
│   ├── json.jrxml               # Ejemplo con fuente JSON
│   ├── CancelAck.jrxml          # Ejemplo avanzado
│   └── contacts.json            # Datos de ejemplo
├── src/                          # Código fuente principal
│   ├── PHPJasper.php            # Clase principal
│   └── Exception/               # Excepciones personalizadas
├── tests/                        # Pruebas unitarias
│   ├── PHPJasperTest.php        # Tests con PHPUnit
│   └── test.jrxml               # Archivo de prueba
├── composer.json                 # Dependencias y configuración
├── docker-compose.yml           # Configuración Docker
├── phpunit.xml.dist             # Configuración PHPUnit
├── phpcs.xml                    # Configuración PHP CodeSniffer
├── .travis.yml                  # Integración continua (Travis CI)
└── CHANGES.md                   # Historial de cambios
```

---

## Componentes Principales

### 1. Clase Principal: `PHPJasper`

**Archivo:** `src/PHPJasper.php` (300 líneas)

#### Propiedades

| Propiedad | Tipo | Descripción |
|-----------|------|-------------|
| `$command` | string | Comando ejecutable construido |
| `$executable` | string | Nombre del ejecutable (jasperstarter) |
| `$pathExecutable` | string | Ruta al directorio del ejecutable |
| `$windows` | bool | Indica si el sistema operativo es Windows |
| `$formats` | array | Formatos de salida soportados |

#### Métodos Públicos

| Método | Parámetros | Retorno | Descripción |
|--------|------------|---------|-------------|
| `__construct()` | `string $pathExecutable = null` | - | Constructor con ruta configurable |
| `compile()` | `string $input, string $output = ''` | `$this` | Compila archivo .jrxml a .jasper |
| `process()` | `string $input, string $output, array $options = []` | `$this` | Procesa reporte y genera salida |
| `listParameters()` | `string $input` | `$this` | Lista parámetros del reporte |
| `execute()` | `$user = false` | `mixed` | Ejecuta el comando construido |
| `output()` | - | `string` | Retorna el comando construido |
| `printOutput()` | - | `void` | Imprime el comando en consola |

#### Formatos Soportados

```php
$formats = [
    'pdf', 'rtf', 'xls', 'xlsx', 'docx', 
    'odt', 'ods', 'pptx', 'csv', 'html', 
    'xhtml', 'xml', 'jrprint'
];
```

#### Patrón de Diseño: Fluent Interface

```php
$jasper = new PHPJasper();
$jasper->process($input, $output, $options)->execute();
```

---

### 2. Sistema de Excepciones

**Directorio:** `src/Exception/`

| Excepción | Descripción |
|-----------|-------------|
| `ErrorCommandExecutable` | Error al ejecutar el comando (incluye salida de error) |
| `InvalidCommandExecutable` | No hay comando para ejecutar |
| `InvalidFormat` | Formato de salida no válido |
| `InvalidInputFile` | Archivo de entrada no encontrado |
| `InvalidResourceDirectory` | Directorio de recursos no válido |

#### Ejemplo de Manejo de Errores

```php
try {
    $jasper->compile($input)->execute();
} catch (Exception\InvalidInputFile $e) {
    // Archivo no encontrado
} catch (Exception\ErrorCommandExecutable $e) {
    // Error en ejecución (mensaje incluye detalle del error)
}
```

---

## Opciones de Configuración

### Conexión a Base de Datos

```php
$options = [
    'db_connection' => [
        'driver' => 'mysql',          // Tipo de driver
        'username' => 'user',         // Usuario
        'password' => 'pass',         // Contraseña
        'host' => 'localhost',        // Host
        'database' => 'mydb',         // Base de datos
        'port' => '3306',             // Puerto
        'jdbc_driver' => '',          // Driver JDBC personalizado
        'jdbc_url' => '',             // URL JDBC personalizada
        'jdbc_dir' => '',             // Directorio de drivers JDBC
        'db_sid' => '',               // SID (para Oracle)
        'xml_xpath' => '',            // XPath para XML
        'data_file' => '',            // Archivo de datos
        'json_query' => ''            // Query JSON
    ]
];
```

### Opciones de Proceso

```php
$options = [
    'format' => ['pdf'],              // Formatos de salida (array)
    'params' => [                     // Parámetros del reporte
        'param_name' => 'value'
    ],
    'resources' => '/path/to/resources',  // Directorio de recursos
    'locale' => 'es_ES'                   // Configuración regional
];
```

---

## Dependencias

### Producción
- **PHP**: `^7.2 | ^8.0`

### Desarrollo

| Paquete | Versión | Propósito |
|---------|---------|-----------|
| `phpunit/phpunit` | `^8.4 \| ^9.4` | Pruebas unitarias |
| `php-coveralls/php-coveralls` | `^2.2` | Cobertura de código |
| `squizlabs/php_codesniffer` | `*` | Estándar de código (PSR-12) |
| `phpstan/phpstan` | `^0.12.5` | Análisis estático |

---

## Scripts de Composer

```bash
# Verificar estándar de código PSR-12
composer phpcs

# Análisis estático con PHPStan
composer phpstan

# Ejecutar tests con cobertura
composer unit

# Ejecutar tests en formato testdox
composer testdox

# Ejecutar todas las verificaciones
composer test
```

---

## Pruebas Unitarias

**Archivo:** `tests/PHPJasperTest.php`

### Cobertura de Tests

| Método Testeado | Casos de Prueba |
|-----------------|-----------------|
| `constructor()` | Instanciación correcta |
| `compile()` | Compilación básica |
| `process()` | Procesamiento básico y con opciones |
| `listParameters()` | Listado de parámetros |
| `execute()` | Ejecución con/sin usuario |
| Excepciones | Todos los tipos de excepción |

### Ejecutar Tests

```bash
# Con Docker
docker-compose up -d
docker exec -it phpjasper composer test

# Sin Docker (requiere Java)
composer test
```

---

## Integración Continua

### Travis CI

**Archivo:** `.travis.yml`

- **Versiones PHP testeadas**: 7.2, 7.3, 7.4, 8.0
- **Cobertura de código**: Coveralls
- **Scripts ejecutados**: `composer test`

---

## Docker

**Archivo:** `docker-compose.yml`

```yaml
services:
  php:
    image: geekcom/phpjasper:latest
    container_name: phpjasper
    volumes:
      - .:/var/www/app
```

La imagen Docker incluye:
- PHP con extensiones necesarias
- Java Runtime Environment (JRE)
- JasperStarter preconfigurado

---

## Casos de Uso

### 1. Generar PDF Simple

```php
use PHPJasper\PHPJasper;

$jasper = new PHPJasper();

$jasper->process(
    '/path/to/report.jrxml',
    '/path/to/output',
    ['format' => ['pdf']]
)->execute();
```

### 2. Generar Reporte con Conexión a MySQL

```php
$jasper->process(
    '/path/to/report.jrxml',
    '/path/to/output',
    [
        'format' => ['pdf', 'xlsx'],
        'db_connection' => [
            'driver' => 'mysql',
            'username' => 'root',
            'password' => 'password',
            'host' => 'localhost',
            'database' => 'mydb'
        ]
    ]
)->execute();
```

### 3. Reporte con Parámetros

```php
$jasper->process(
    '/path/to/report.jrxml',
    '/path/to/output',
    [
        'format' => ['pdf'],
        'params' => [
            'fecha_inicio' => '2024-01-01',
            'fecha_fin' => '2024-12-31',
            'titulo' => 'Reporte Anual'
        ]
    ]
)->execute();
```

### 4. Reporte con Fuente de Datos JSON

```php
$jasper->process(
    '/path/to/report.jrxml',
    '/path/to/output',
    [
        'format' => ['pdf'],
        'db_connection' => [
            'driver' => 'json',
            'data_file' => '/path/to/data.json',
            'json_query' => 'contacts.contact'
        ]
    ]
)->execute();
```

---

## Historial de Versiones

| Versión | Principales Cambios |
|---------|---------------------|
| **3.4.0** | Corrección deprecación PHP 8, captura errores JasperStarter, parámetro PathExecutable |
| **3.3.0** | Soporte coveralls, Travis CI, PHPStan |
| **3.2.0** | PHP mínimo 7.2, actualización drivers JDBC |
| **3.1.0** | Método `printOutput()` |
| **3.0.0** | Versionado semántico, JasperStarter 3.5.0, fix SSL MySQL |
| **2.7** | Mejora parámetro resource (-r) |

---

## Requisitos del Sistema

- **PHP**: 7.2 o superior
- **Java**: JRE 8 o superior (para JasperStarter)
- **Sistema Operativo**: Linux, Windows, macOS

---

## Fortalezas del Proyecto

1. **API Fluida**: Uso de method chaining para mayor legibilidad
2. **Multiplataforma**: Soporte para Windows y Unix
3. **Múltiples Formatos**: 13 formatos de salida soportados
4. **Flexibilidad**: Soporta múltiples fuentes de datos
5. **Manejo de Errores**: Sistema de excepciones personalizado con mensajes descriptivos
6. **Documentación**: Ejemplos incluidos en el repositorio
7. **Calidad de Código**: PSR-12, PHPStan, cobertura de tests

---

## Áreas de Mejora Potenciales

1. **README vacío**: El archivo `README.md` está vacío y necesita documentación
2. **Tipado más estricto**: Algunas propiedades podrían tener tipos más específicos
3. **Documentación de API**: Considerar generar documentación con PHPDoc
4. **Logs**: Implementar sistema de logging para debugging
5. **Async**: Considerar procesamiento asíncrono para reportes grandes
6. **Caché**: Sistema de caché para reportes compilados

---

## Conclusión

PHPJasper es una librería madura y bien estructurada que proporciona una interfaz elegante para la generación de reportes con JasperReports en aplicaciones PHP. Su arquitectura orientada a objetos, sistema de excepciones robusto, y amplio soporte de formatos la convierten en una opción sólida para proyectos que requieren generación de reportes empresariales.

---

*Documento generado: 28 de enero de 2026*
