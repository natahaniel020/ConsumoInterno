1. URL del repositorio en GitHub (público)
   - [https://github.com/natahaniel020/ConsumoInterno.git]

2. URL de la aplicación en Railway (funcionando)
   - [consumointerno-production.up.railway.app]
   wed : - [latiendadejames.xyz]

3. Usuario admin y contraseña para revisar el panel.
admin@petshop.com - password
manager@petshop.com - 24284240
ana@petshop.com - 24284240

4. Archivo README.md en el repositorio con:

   * Nombre del proyecto : ConsumoInterno
   * Estudiante : Nathaniel Chavez y Cristian Arango
 
   * Descripción breve :
     ConsumoInterno es una aplicación web para gestionar solicitudes de suministros dentro de una empresa.
     Los empleados piden materiales, los managers los aprueban o rechazan, y el administrador gestiona
     las entregas y el catálogo.

   * Tablas implementadas y sus relaciones :

    Tablas del sistema ConsumoInterno

     A) departments — Los departamentos de la organización. 
        - id, name, description
     B) users — Usuarios del sistema, compartidos entre web y API.
        - id, name, email (único), password
        - role: enum (admin, manager, employee)
        - department_id: FK opcional a departments (nullable, se pone en null si se borra el departamento)
        - deleted_at: soft delete (no se borran físicamente, se marcan como eliminados)

     C) items — Catálogo de suministros disponibles para pedir.
        - id, name, description
        - unit: enum (unidad, caja, kg)
        - estimated_price: decimal
        - active: booleano — controla si aparece en el catálogo para nuevas solicitudes

     D) supply_requests — El corazón del sistema: cada solicitud de suministros hecha por un empleado.
        - id
        - employee_id: FK a users — quién creó la solicitud (borrado en cascada si se borra el usuario)
        - department_id: FK a departments (borrado en cascada)
        - status: enum (draft, pending, approved, rejected, delivered)
        - priority: enum (low, medium, high)
        - notes: texto libre
        - approved_by: FK opcional a users — quién aprobó/rechazó (nullable, se pone en null si se borra ese usuario)
        - approved_at, delivered_at: timestamps de cada evento

     E) request_items — Tabla intermedia: qué ítems y en qué cantidad contiene cada solicitud.
        - id
        - request_id: FK a supply_requests (cascada)
        - item_id: FK a items (cascada)
        - quantity: entero
        - justification: texto opcional, por qué se pide ese ítem puntual

     F) personal_access_tokens — La agregó Sanctum, guarda los tokens de autenticación de la API (uno por sesión de login desde Insomnia/Flet).

Relaciones, explicadas

* departments 1 → N users: un departamento tiene muchos usuarios (empleados y managers); un usuario pertenece a un solo departamento.
* departments 1 → N supply_requests: un departamento recibe muchas solicitudes (así el manager filtra "las de mi departamento").
* users 1 → N supply_requests (como employee_id): un empleado puede crear muchas solicitudes; cada solicitud tiene un solo dueño.
* users 1 → N supply_requests (como approved_by): un manager/admin puede haber aprobado o rechazado muchas solicitudes. Es una segunda relación 
        distinta hacia la misma tabla users — por eso el diagrama la marca aparte (línea punteada).
* supply_requests N ↔ N items, a través de request_items: una solicitud puede tener varios ítems,
         y un mismo ítem puede aparecer en muchas solicitudes distintas. request_items es la tabla que resuelve esa relación muchos-a-muchos, 
         y de paso guarda datos propios de esa combinación específica (quantity, justification) que no le pertenecen ni a la solicitud
         ni al ítem por separado, sino a la combinación de ambos.


5) Instrucciones para correr localmente
   https://docs.google.com/document/d/1I-ZpoIYVwesoLl0tkwV8HGWTGRVzZfnmo4ty_wkLgss/edit?usp=drive_link


6) Capturas de pantalla del proyecto funcionando
   https://drive.google.com/file/d/1Es0WmEL-i26e9WCWJ56gWLdFG-XIazrQ/view?usp=sharing
   https://drive.google.com/file/d/1zhHApI5SMKLLXENFTV7u2FKAx9N-6tLx/view?usp=sharing
   https://drive.google.com/file/d/15qneAACrW1dUSxcZaqGFJ8zZHxWDvUvo/view?usp=sharing
   https://drive.google.com/file/d/1d5u0-8DOmyFgtHRwgUXNWzRErN26TTsF/view?usp=sharing

7) Video  
   
   https://drive.google.com/file/d/1pkmZ72Fm0XMas_2ed4G8ECKHRnQuDcfk/view?usp=sharing