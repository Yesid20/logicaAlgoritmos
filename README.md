# 🚀 PHP Technical Interview Preparation Lab

¡Bienvenido a mi repositorio de preparación para entrevistas técnicas! Este espacio está dedicado a resolver desafíos algorítmicos comunes utilizando **PHP**. 

El objetivo principal de este repositorio no es solo encontrar soluciones funcionales, sino aplicar principios de **Clean Code**, optimización de rendimiento a bajo nivel y el uso eficiente de las funciones nativas del lenguaje.

## 🎯 Propósito del Repositorio

En los procesos de selección técnica, no basta con que el código "funcione". Los líderes técnicos evalúan la eficiencia computacional (Complejidad Temporal y Espacial), el manejo de estructuras de datos y el conocimiento profundo del lenguaje de programación.

Cada ejercicio en este repositorio cuenta con:
1. **Solución Estándar:** Enfoque algorítmico clásico (bucles, condicionales) priorizando la legibilidad.
2. **Solución Optimizada:** Refactorización avanzada aprovechando el motor de PHP (C nativo), reduciendo la complejidad o eliminando ciclos innecesarios.

---

## 🛠️ Desafíos Destacados

### 1. Bitwise One (Compuerta OR en Cadenas)
* **Problema:** Realizar una operación de bits tipo OR entre dos cadenas binarias de igual tamaño.
* **Enfoque Avanzado:** En lugar de recorrer las cadenas con un bucle `for` $O(N)$, se implementó una optimización utilizando los operadores bitwise directamente sobre strings (`$a | $b`). Esto aprovecha la tabla ASCII a nivel de memoria en C, reduciendo el algoritmo a una sola línea de ejecución.

### 2. Star Rating (Aproximación y Renderizado de Estrellas)
* **Problema:** Convertir un número flotante (calificación) en una lista de strings que representen estrellas (`full`, `half`, `empty`) redondeadas al `0.5` más cercano.
* **Enfoque Avanzado:** Se eliminó el uso de bucles condicionales iterativos. Se utilizó matemática directa para calcular las cantidades y funciones nativas del núcleo de PHP como `array_pad()` para la reserva e inyección de memoria en bloque.

---

## 🚀 Tecnologías y Buenas Prácticas Aplicadas

* **Lenguaje:** PHP (Tipado estricto donde aplica).
* **Análisis de Algoritmos:** Big O Notation (Búsqueda de soluciones $O(1)$ o $O(N)$ óptimas).
* **Paradigma:** Programación Funcional y Algorítmica Pura.

---

## 👨‍💻 Sobre mí

Soy un desarrollador enfocado en construir software eficiente y mantenible. Si estás revisando este repositorio como parte de un proceso de selección, ¡gracias por tu tiempo! Estoy abierto a discutir la lógica detrás de cualquiera de estas soluciones.

---
*Configurado y ejecutado en un entorno macOS.*