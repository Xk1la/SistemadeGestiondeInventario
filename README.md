# 📦 Sistema de Gestión de Inventario

Aplicación web para controlar el stock de productos, registrar sus movimientos y detectar a tiempo lo que está por agotarse.

## ✨ Funciones
- Inicio y cierre de sesión
- Dashboard con totales, alertas de bajo stock y gráfico por categoría
- Gestión de productos, proveedores y trabajadores
- Registro de entradas, asignaciones y mermas
- Reportes

## 🛠️ Tecnologías
- PHP
- MySQL
- Bootstrap
- Chart.js
- HTML y CSS

## 📁 Estructura
```
├── config/        Conexión a la base de datos
├── includes/      Encabezado, menú y pie de página
├── dashboard/     Panel principal
├── productos/     Módulos del sistema (también proveedores,
│                  trabajadores, entradas, asignaciones y mermas)
├── reportes/      Reportes
├── assets/css/    Estilos
└── login.php      Acceso
```

## 🚀 Instalación (XAMPP)
1. Clona el repositorio dentro de `C:\xampp\htdocs\`:
   ```bash
   git clone https://github.com/Xk1la/SistemadeGestiondeInventario.git
   ```
2. Inicia **Apache** y **MySQL** desde XAMPP.
3. En `http://localhost/phpmyadmin`, crea la base `inventario` e importa `database/inventario.sql`.
4. Ajusta los datos de conexión en `config/conexion.php`.
5. Abre `http://localhost/SistemadeGestiondeInventario/login.php`.

**Usuario de prueba:** `admin` · **Clave:** `[123456]`



## 👤 Autor
**Benjamín Domínguez Yáñez**
Técnico en Programación y Análisis de Sistemas (AIEP)


---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

---

# 📦 Inventory Management System

A web application to control product stock, record its movements and spot items that are running low.

## ✨ Features
- Login and logout
- Dashboard with totals, low-stock alerts and a chart by category
- Management of products, suppliers and workers
- Records of stock entries, assignments and losses
- Reports

## 🛠️ Tech Stack
- PHP
- MySQL
- Bootstrap
- Chart.js
- HTML and CSS

## 🚀 Setup (XAMPP)
1. Clone the repository into `C:\xampp\htdocs\`:
   ```bash
   git clone https://github.com/Xk1la/SistemadeGestiondeInventario.git
   ```
2. Start **Apache** and **MySQL** from XAMPP.
3. In `http://localhost/phpmyadmin`, create the `inventario` database and import `database/inventario.sql`.
4. Set your connection details in `config/conexion.php`.
5. Open `http://localhost/SistemadeGestiondeInventario/login.php`.

**Demo user:** `admin` · **Password:** `[123456]`

## 👤 Author
**Benjamín Domínguez Yáñez**
Programming and Systems Analysis Technician (AIEP)




