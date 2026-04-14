<p align="center">
  <img src="img/f1.png" width="700">
</p>
<h1 align="center">F1 STRATEGY SYSTEM 🏎️🏁</h1>

Sistema web desarrollado en PHP con arquitectura MVC que permite gestionar pilotos, carreras y resultados, calculando automáticamente los puntos del campeonato según las reglas de la Fórmula 1.

<h2>🚀 Características:</h2>

- Index
- Test
- Registro de pilotos
- Registro de carreras
- Registro de resultados
- Cálculo automático de puntos (sistema oficial F1)
- Tabla de campeonato con:
    - Piloto
    - Escudería
    - Promedio de posición final
    - Total de puntos
    - Total de pit stops
    - Vueltas totales
- Búsqueda de pilotos
- Paginación de resultados
- Validación de datos (Frontend y Backend)
- Seguridad con prepared statements (Prevención de SQL Injection)
- Manejo de errores con try/catch
- Sistema de logs

<p align="center">
  <img src="img/tablaCampeonato.PNG" width="700">
</p>

<h2>🧠Tecnologías utilizadas</h2>

- HTML5
- CSS
- PHP (Programación backend)
- MySQL (Base de datos)
- Arquitectura MVC

<h2>📁 Estructura del proyecto</h2>
/config

    └── conexion.php

    └── menu.php 

/controllers 

    └── campeonatoController.php

    └── carreraController.php

    └── pilotoController.php 

    └── resultadoController.php 

    └── resultadoFormController.php

/css

    └── styles.css

/img

    └── f1.png
  (vacío - preparado para mejoras futuras) 

logs

    └── errores.log

/models

    └── campeonatoModel.php

    └── carreraModel.php 

    └── pilotoModel.php 

    └── resultadoModel.php 

/views 

    └── campeonato.php

    └── registrar_carrera.php

    └── registrar_piloto.php

    └── registrar_resultado.php

index.html

test.php

<h2>⚙️ Instalación</h2>

1. Clonar el repositorio
2. Importar la base de datos en MySQL
3. Configurar conexión en:
    config/conexion.php
4. Ejecutar en el servidor local (XAMPP, WAMP, etc.)

<h2>🗄️Base de datos</h2>

<h3>Tabla Pilotos</h3>

- id (INT, PK)
- nombre (VARCHAR)
- escuderia (VARCHAR)
- numero_piloto (INT, UNIQUE)

<h3>Tabla Carreras</h3>

- id (INT, PK)
- nombre_carrera (VARCHAR)
- pais (VARCHAR)
- fecha (DATE)

<h3>Tabla Resultados</h3>

- id (INT, PK)
- piloto_id (FK)
- carrera_id (FK)
- posicion_final (INT)
- vueltas_completadas (INT)
- pit_stop (BOOLEAN)
- puntos (INT)

<p align="center">
  <img src="img/BD.PNG" width="700">
</p>

<h2>🔐Seguridad</h2>

- Uso de prepared statements
- Validación de datos backend
- Sanitización con htmlspecialchars y trim

<h2>📊Lógica de negocio</h2>

Sistema de puntos basado en Fórmula F1:

| Posición | Puntos |
| :--- | :--- |
| 1 | 25 |
| 2 | 18 |
| 3 | 15 |
| 4 | 12 |
| 5 | 10 |
| 6 | 8 |
| 7 | 6 |
| 8 | 4 |
| 9 | 2 |
| 10 | 1 |

<p align="center">
  <img src="img/registroPilotos.PNG" width="450">
</p>

<h2>🧪Estado del proyecto</h2>

✅Funcional

✅Estable

<h2>Autor🏎️🏁</h2>
Desarrollado por Yenifer Uz [Visita mi perfil](https://linktr.ee/yen_hzu)

    VB77 MODE 🚲 ☕