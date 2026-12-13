# Riftbound · Sesiones, cookies y PDO (GitHub)
## URL del repositorio: https://github.com/theshinsp/DWES_park.git
Cada ejercicio es **un único archivo PHP** y es **progresivo**: `ejercicioN.php` contiene lo del anterior más lo nuevo.

> **El ejercicio completo es `ejercicio9.php`**: incluye todo lo de los ejercicios 1 al 9. Los demás son los pasos intermedios.

## Estructura

```
conexion.php                 Conexión PDO (un nivel por encima de los ejercicios)
coleccion_riftbound.sql      Base de datos para importar
ejercicios/
    ejercicio1.php ... ejercicio9.php
```

## Puesta en marcha

1. Arranca Apache y MySQL en XAMPP.
2. Importa `coleccion_riftbound.sql` (phpMyAdmin → Importar).
3. Ajusta usuario y contraseña en `conexion.php` si hace falta.
4. Copia la carpeta en `htdocs` y abre `http://localhost/<carpeta>/ejercicios/ejercicio9.php`.

## Qué añade cada ejercicio

| Ejercicio | Novedad | Se acumula sobre |
|---|---|---|
| 1 | Conexión PDO y catálogo ordenado por nombre (nombre, dominio y tipo) | - |
| 2 | Buscador por nombre y filtros por dominio y tipo, combinables, con contador de resultados | 1 |
| 3 | Ficha de la carta con `?id=` | 1-2 |
| 4 | Identificación con sesión (jugador y colección), mostrar sus datos y cerrar sesión | 1-3 |
| 5 | Tema claro/oscuro en cookie durante 30 días, con opción de borrarla | 1-4 |
| 6 | Añadir carta a la colección (nota de hasta 60 caracteres, cantidad de 1 a 99, sin duplicados) | 1-5 |
| 7 | Listado de la colección con cartas diferentes y total de copias | 1-6 |
| 8 | Editar nota y cantidad con `?editar=` | 1-7 |
| 9 | Retirar carta con confirmación con `?retirar=` | 1-8 |

## Notas

- **Catálogo público, colección privada:** el catálogo y las fichas se ven sin sesión. Añadir, ver, editar y retirar cartas de la colección requiere sesión activa.
- **Cerrar sesión no borra el tema:** la sesión y la cookie del tema son independientes.
- **Ejercicio 7:** los enlaces Editar y Retirar aparecen, pero no hacen nada hasta los ejercicios 8 y 9.
- **Sin `htmlspecialchars`:** los datos se imprimen directamente, como en los ejercicios de clase. Es suficiente para clase, pero en una aplicación real habría que escapar todo lo que escribe el usuario.
