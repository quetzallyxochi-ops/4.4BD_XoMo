# 📊 Actividad 4.4: Operaciones en Bases de Datos - Sistema "SaMy Integral"
Este repositorio contiene el diseño e implementación del sistema de gestión de pacientes para el Hospital "SaMy Integral", desarrollado como parte de la Actividad 4.4 de la materia "Bases de Datos".

## 🎯 Contextualización del Problema
El Hospital "SaMy Integral" requiere modernizar su proceso de gestión de pacientes. Actualmente, el hospital necesita un sistema eficiente que permita registrar, consultar, modificar y eliminar información de los pacientes de manera estructurada, integrando un formulario web con una base de datos MySQL.

## 🧩 Entidades del Proyecto (Tabla: PACIENTES)
![Tabla Entidad "Pacienetes"](TablaPacientes.jpeg)

## Etapas de Implementación
Etapa 1: Instalación del entorno (XAMPP, Apache, MySQL, phpMyAdmin, VS Code, Navegador web).
Etapa 2: Creación de la base de datos hospital_db y la tabla correspondiente.
Etapa 3: Configuración del proyecto en C:\xampp\htdocs\hospital.
Etapa 4: Desarrollo del formulario HTML para la captura de información.
Etapa 5: Implementación de la función para guardar registros.
Etapa 6: Implementación de la consulta y visualización de registros mediante SELECT * FROM pacientes.
Etapa 7: Funcionalidad para modificar registros existentes mediante UPDATE.
Etapa 8: Implementación de la función para eliminar registros mediante DELETE.
Etapa 9: Captura final de la información en la base de datos. 
Etapa 10: Validación de los procesos realizados.

## 💾 Contenido del Repositorio
Este proyecto se organiza para facilitar la implementación del CRUD completo (Crear, Leer, Actualizar, Borrar) solicitado para el hospital. 
* `index.php`: Contiene la página principal (interfaz del formulario) HTML.
* `conexion.php`: Contiene la conexion a la base de datos.
* `Guardar.php`: Contiene la sentencia para insertar registros.
* `mostrar.php`: Contiene la sentencia para mostrar los registros.
* `Editar.php`: Contiene la sentencia para editar registros.
* `Actualizar.php`: Contiene la sentencia para actualizar registros.
* `Eliminar.php`: Contiene la sentencia para eliminar registros.
