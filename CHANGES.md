Release Notes - PHPJasper - Version 4.0.0 (2026-01-28)
========================================================
* Breaking Changes
    * **Java 17+ requerido** - JasperReports 7 requiere Java 17 o superior
    * **PHP 7.4+ requerido** - Se elimina soporte para PHP 7.2 y 7.3
    * Los reportes .jrxml existentes deben ser actualizados a formato JRXML 7
* Added
    * JasperReports actualizado a **7.0.2**
    * JasperStarter actualizado a **3.7.0**
    * Nuevo método `validateJavaVersion()` para verificar compatibilidad
    * Nuevo método `getVersion()` para obtener información de JasperStarter
    * Nueva excepción `InvalidJavaVersion`
    * Nuevo formato de salida: `text`
    * Constantes `MIN_JAVA_VERSION` y `JASPER_REPORTS_VERSION`
    * 125 JARs actualizados (antes 70)
* Changed
    * Groovy actualizado de 2.4.12 a 4.0.24
    * Jackson actualizado a 2.17.1
    * iText reemplazado por OpenPDF 1.3.32
    * Arquitectura modular de JasperReports 7
    * PHPUnit actualizado a 9.6
    * PHPStan actualizado a 1.10
* Removed
    * Soporte para gráficos 3D (ahora se renderizan en 2D)
    * Componente Google Maps
    * Query executer para PL/SQL
________________________________________________
Release Notes - PHPJasper - Version 3.4.0
========================================================
* Update
  * Exception::__construct(): Passing null to parameter #2 ($code) of type int is deprecated (Solved)
  * Capture JasperStarter errors and include them in ErrorCommandExecutable exception message
  * PathExecutable parameter
  * Update composer libs
  * Update phpjasper docker image
  * Update doc
________________________________________________
Release Notes - PHPJasper - Version 3.3.0
========================================================
* Improvement
    * add support to coverage tests
    * add support to travisCI
    * Static Analysis with phpstan
    * add phpunit.xml.dist
    * new badges
________________________________________________
Release Notes - PHPJasper - Version 3.2.0
========================================================
* Improvement
    * minimum PHP version now is 7.2
    https://www.php.net/supported-versions.php
    * phpunit minimal now is 8.*
* Update
    * suggested jdbc drivers in the folder bin/jasperstarter/jdbc
    * update tests and phpunit.xml
    * docs
* Remove
    * break test
________________________________________________
Release Notes - PHPJasper - Version 3.1.0
========================================================
* Improvement
    * added printOutput() method
* Refactoring
    * output() method
________________________________________________________
Release Notes - PHPJasper - Version 3.0.0
========================================================
* Improvement
    * added Semantic Versioning 2.0.0
* Update
    * updated for jasperstarter 3.5.0
* Bug
    * solved problems with useSSL at MySQL connections
________________________________________________________
Release Notes - PHPJasper - Version 2.7
========================================================
* Improvement https://github.com/PHPJasper/phpjasper/issues/99
    * improvement in resource '-r' parameter,
      it's no longer necessary to be connected in database
      to use resources
________________________________________________________
Release Notes - PHPJasper - Version 2.6
========================================================
* Update
    * updated for jasperstarter 3.2.1
________________________________________________________
Release Notes - PHPJasper - Version 2.5
========================================================
* https://github.com/PHPJasper/phpjasper/pull/77
* https://github.com/PHPJasper/phpjasper/pull/78
* https://github.com/PHPJasper/phpjasper/pull/79
* https://github.com/PHPJasper/phpjasper/pull/80
________________________________________________________

Release Notes - PHPJasper - Version 2.2
========================================================
* Improvement: https://github.com/PHPJasper/phpjasper/issues/30
    * add support for resource option
________________________________________________________

Release Notes - PHPJasper - Version 2.1
========================================================
* Refactoring
    * strict types activate
    * add type declarations
________________________________________________________
Release Notes - PHPJasper - Version 2.0
========================================================
* Improvement
    * Support php 7.1 above
________________________________________________________

Release Notes - PHPJasper - Version 1.15
========================================================
* Improvement
    * Updated JasperStarter to Version 3.1.0
________________________________________________________

Release Notes - JasperStarter - Version 3.1.0
========================================================

* New Feature
    * [JAS-83] - JSON file as a data source

* Task
    * [JAS-95] - Include JasperReports 6.4.0

* Improvement
    * [JAS-84] - How to pass $P{XML_DATA_DOCUMENT} to sub report - additional documentation
________________________________________________________
