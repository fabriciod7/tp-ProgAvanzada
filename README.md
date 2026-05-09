# Trabajo-Practico-de-Programacion-Avanzada
------------------------------------------------------------PARTE 1---------------------------------------------------------------
Trabajo Practico de la catedra de programacion avanzada

Deberán realizar un trabajo práctico con el fin de profundizar los conocimientos adquiridos en la teoría y práctica a fin de resolver problemas reales del desarrollo de sistemas.

Este primer TP consiste en desarrollar parte de un software de administración de algún tema que les sea de interés. 

Los requerimientos iniciales son:

* Utilizar PHP como lenguaje backend.

* Utilizar HTML5/CSS.

* Desarrollar un formulario de Login (usuario y contraseña) para autenticar el ingreso a su aplicación.

* Desarrollar un script PHP denominado "procesoLogin.php" el cual debe validar los datos enviados por el Form y comprobar el correcto ingreso con el usuario y contraseña:

->usuario: fcytuader.
->contraseña: programacionavanzada.

Si es correcta la autenticación mostrar el texto "ingreso correctamente" en caso contrario informarlo y volver al Form inicial.

* Crear la estructura de directorios necesarias para alojar imágenes, script en javascript, php, css, etc.

* Programación de la cabecera (header)  y del pie (footer) de la aplicación.

Adjuntar un comprimido en el formato que desee, conteniendo todo el código fuente funcional y un archivo con el nombre del grupo y los integrantes.
El TP se evalúa con una nota de 0 a 100, dependiendo del cumplimiento del requerimiento del mismo, contemplando los detalles en su desarrollo.
------------------------------------------------------------PARTE 1---------------------------------------------------------------

------------------------------------------------------------PARTE 2---------------------------------------------------------------
Deberán realizar un trabajo práctico para profundizar los conocimientos adquiridos en la teoría y con ellos también poder resolver problemas reales en sistemas y equipos preparados para tal propósito.

La segunda entrega implica la implementación de captcha y session al formulario de login realizado en la primer entrega.

Se deberá implementar:

-> Captcha con su respectiva validación al formulario de login.

-> Utilización de sesiones y verificación.

-> Redirección luego de un correcto login  a una página inicio.php la cual deberá mostrar una bienvenida a nuestro sitio.

-> En caso de que el login no sea correcto, informarlo y volver al Form inicial.

-> El proceso de login deberá contemplar que el usuario ingrese correctamente el valor del captcha. 



Una vez realizada la autenticación se deberá:

-> Crear una session y almacenar el nombre del usuario en la misma. 

-> Redireccionar la navegacion a un script inicio.php el cual deberá tener incluidos el header y footer. El header deberá mostrar la leyenda "Logueado como: <<nombreDelUsuario>>.

-> Solamente podremos acceder al script inicio.php si está creada la session (si el usuario se ha logueado correctamente). De no ser así se deberá redirigir la navegacion al formulario de login.



Adjuntar un comprimido en el formato que desee, conteniendo todo el código fuente funcional y un archivo con el nombre del grupo y los integrantes.

El TP se evalua con una nota de 0 a 100, dependiendo del cumplimiento del requimiento del TP, contemplando los detalles en su desarrollo.

------------------------------------------------------------PARTE 2---------------------------------------------------------------

      -----------------------AGUS^2-----------------------
      1) Buscar la libreria para meter la notificacion 
      6) Implementar la notificacion
      
     -----------------------JOTA SENTRO----------------------- 
      2) Implementar sessiones 
      4) Armar el logout
      -----------------------FABRI LAUCHA-----------------------
      3) Armar el captcha 
      5) Verificar que no se pueda entrar a traves de la URL
------------------------------------------------------------PARTE 2---------------------------------------------------------------

------------------------------------------------------------PARTE 3---------------------------------------------------------------

Objetivo: realizar un trabajo práctico para profundizar los conocimientos adquiridos en la teoría y con ellos también poder resolver problemas reales en sistemas y equipos preparados para tal propósito.

Requerimiento: La tercera y última entrega implica la modificación de la segunda incorporando un ABM de un producto y la utilización de una base de datos en el SGBD que desee (ej: mysql, mariadb, etc).

Se deberá implementar:

-> Incorporar un ABM (Alta, Baja y Modificación) al sistema desarrollado hasta al momento y que dicho ABM persista en una Base de Datos.

-> Autenticar el usuario y la contraseña con la BD. 
//  crear una forma de registrar usuarios 
-> Crear una base de datos en el SGBD, que contemple como mínimo una tabla para el/los usuario/s y contraseña/s,  y otra para almacenar los datos del producto elegido para el ABM.

-> Validar la conexión a la base de datos, identificando si esta falla, y mostrando un texto amigable al usuario.

-> Incluir código JavaScript al menos en las validaciones del login. esto ya esta!!!

-> Incluir y utilizar al menos una librería JavaScript ( ej: DataTables). esto ya esta!!!

-> Sera contemplado la incorporación de una estructura MVC (Modelo, Vista, Controlador) y/o similares.

Adjuntar un comprimido en el formato que desee, conteniendo todo el código fuente funcional y un archivo con el nombre del grupo y los integrantes.

El TP se evalúa con una nota de 0 a 100, dependiendo del cumplimiento del requerimiento del TP, contemplando los detalles en su desarrollo.

PARA HACER:
1 - armar un sign up 
2 - armar las tablas con php my admin
3 - Armar clase para conexion de bd
4 - Armar clases Nota y Usuario (setDatos)
5 - Armar en mis notas para mostrar las notas , getAll() para conseguir todas las notas del usuario 
6* - Notificacion para cuando se cree o se elimine la nota 
7 - Cargar en bienvenida las 3 ultimas notas 
8* - agregar mail y recuperacion de password 
9* -  Que permita que las notas tengan cierto color y  *la letra tmb* 
10 - Validaciones de seguridad para entrada de datos y sanitizar todo (Esto es para todos)
11 - Si ven alguna parte de codigo vieja que se puede mejorar, digan y mejorenla 
12*- En mi perfil que permita cambiar contrasenia y poner foto de perfil y todo eso 
13* - Mejoras visuales en general (Meterle chiche )
14***** -  Cuando se le haga click a una nota que se le haga zoom y que se ofusque el fondo 
15 - Mostrar las notas
16 - Tiene que permitirse modificar las notas
17** - Armar un tablero para las notas donde se pueda arrastrar
18* - Filtro para notas (Las mas viejas, Mas largas)

BORRAR BRANCHES QUE NO USEN!!!!!

TABLAS PARA LA BD:
Usuario(
      Nombre VARCHAR(150) NOT NULL,
      Id INT PRIMARY KEY,
      Password VARCHAR(150) NOT NULL // HASHEADO
      ** Mail VARCHAR (150) NOT NULL **
)

Notas(
      Titulo VARCHAR(150) NOT NULL,
      Cuerpo VARCHAR(150) NOT NULL,
      ID INT PRIMARY KEY,
      IDUsuario INT NOT NULL
      FK USUARIO // se completa
)

Los puntos que tienen * quieren decir que no son necesarios ni urgentes, sino que son para hacer mas linda la pag
------------------------------------------------------------PARTE 3---------------------------------------------------------------

Integrantes del grupo:
   Pérez Agustina, 
   Carrere Lautaro,
   Demartin Fabricio Ivan,
   Carena Joaquin Nicolas,
   Ricle Santino Tomas,
   Ramirez Agustin Misael.