# AGENTS.md

## Qué es esto
`custom-oshito.php`: fichero PHP (no es un plugin instalable) con Custom Post Types, metaboxes y
shortcodes para sitios WordPress con DIVI. Se incluye a mano en los sitios que ya lo usan.

## Estado
Código **residual**: no se usará en proyectos nuevos; solo se mantiene para los sitios existentes.
- Fuera del mantenimiento de la PROC 626 (plugins WordPress propios): sin Composer, workflows,
  Dependabot, releases ni actualización automática, porque no tiene dependencias ni se distribuye.
- Solo correcciones: compatibilidad con versiones nuevas de PHP/WordPress/DIVI o fallos que
  aparezcan en los sitios. Al corregir, comprobar con `php -l` en las ramas de PHP de esos sitios
  y desplegar a mano en cada uno.

## Pendientes
