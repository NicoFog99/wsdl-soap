# Proyecto de Práctica - Servicio Web SOAP

Implementación básica de un servicio web SOAP con WSDL en PHP.

## ¿Qué es esto?

Un servicio web SOAP para aprender arquitectura orientada a servicios:
- Servidor SOAP que expone operaciones
- Cliente SOAP que consume el servicio
- Generación automática de WSDL
- Operaciones matemáticas de ejemplo

Lo hice para practicar:
- Servicios web SOAP
- Diferencia entre SOAP y REST
- Uso de WSDL
- Comunicación entre sistemas

## Tecnologías

- PHP + extensión SOAP
- Composer (para php2wsdl)
- WSDL (descripción del servicio)
- XML (protocolo SOAP)

## Cómo probarlo

1. Clonar el repo:
```bash
git clone https://github.com/tu-usuario/servicio-soap.git
cd servicio-soap
```

2. Instalar dependencias:
```bash
composer install
```

3. Iniciar servidor:
```bash
php -S localhost:8000 -t public
```

4. Ver el servicio:
   - Servidor: `http://localhost:8000/servicio.php`
   - Cliente: `http://localhost:8000/cliente.php`
   - WSDL: `http://localhost:8000/servicio.wsdl`

## Estructura

```
servicio-soap/
├── public/
│   ├── servicio.php      # Servidor SOAP
│   ├── cliente.php       # Cliente de prueba
│   ├── generarWsdl.php   # Genera el WSDL
│   └── servicio.wsdl     # Descripción del servicio
├── src/
│   └── Operaciones.php   # Lógica del servicio
├── vendor/               # No se sube a git
├── composer.json
└── README.md
```

## Operaciones disponibles

El servicio implementa operaciones básicas:
- `sumar(a, b)` - Suma dos números
- `restar(a, b)` - Resta dos números
- `multiplicar(a, b)` - Multiplica
- `dividir(a, b)` - Divide

## Lo que aprendí

- ✅ Diferencia entre SOAP y REST
- ✅ Qué es WSDL y para qué sirve
- ✅ Cómo crear un servidor SOAP en PHP
- ✅ Cómo consumir un servicio SOAP
- ✅ Usar Composer para dependencias

## SOAP vs REST

**SOAP** (este proyecto):
- Protocolo formal con XML
- Contrato estricto (WSDL)
- Más usado en entornos enterprise
- Más verboso

**REST** (proyecto APIs):
- Más simple y ligero
- Usa JSON normalmente
- Más usado en web moderna
- Más flexible

## Nota

Es un proyecto de práctica para entender SOAP. 

En la mayoría de proyectos nuevos se usa REST en vez de SOAP, pero SOAP sigue siendo importante en:
- Sistemas legacy
- Integraciones empresariales
- Cuando se necesita un contrato formal (WSDL)

---

Proyecto de práctica para aprender servicios web SOAP - 2024
