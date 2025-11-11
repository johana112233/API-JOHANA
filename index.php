<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link rel="stylesheet" href="css/HojaEstilo1.css?x=1">

</head>
<body>
    <header class="navegación">
        <div class="encabezado">
            <h1>Bienvenidos</h1>
        </div>
    </header>
<section id="formulario" class="formulario-tabla">
    <div class= "formulario">
        <h2>Formulario de Registro</h2>

        <form id="registro">
            <input type="text" id="Matricula" name ="Matricula" placeholder="Matrícula" required>
            <input type="text" id="Nombre" name ="Nombre" placeholder="Nombre" required>
            <input type="text" id="Apaterno" name ="Apaterno" placeholder="Apellido Paterno" required>
            <input type="text" id="Amaterno" name ="Amaterno" placeholder="Apellido Materno" required>
            <input type="email" id="Email" name ="Email" placeholder="Correo Electrónico" required>
            <input type="tel" id="Celular" name ="Celular" placeholder="Teléfono" required>
            <input type="text" id="CP" name ="CP" placeholder="Código Postal" required>
            <select id="Sexo" name ="Sexo" required>
                <option value="" disabled selected>Sexo</option>
                <option value="Masculino">Masculino</option>
                <option value="Femenino">Femenino</option>
                <option value="Otro">Otro</option>
            </select>
            <button type="submit" id="btnAgregar">Registrar alumno</button>
            <button type="button" id="btnActualizar" style="display:none;">Actualizar alumno</button>
   
        </form>
    </div>
    <div class="tabla">
        <h2>Tabla de Datos</h2>
        <table id="tablaAlumnos">
            <tbody id="tabla"></tbody>
        </table>
    </div>
</section>

<script>
let idSeleccionado = null;

const registro = document.getElementById("registro");

const Matricula = document.getElementById("Matricula");
const Nombre = document.getElementById("Nombre");
const Apaterno = document.getElementById("Apaterno");
const Amaterno = document.getElementById("Amaterno");
const Email = document.getElementById("Email");
const Celular = document.getElementById("Celular");
const CP = document.getElementById("CP");
const Sexo = document.getElementById("Sexo");
const btnAgregar = document.getElementById("btnAgregar");
const btnActualizar = document.getElementById("btnActualizar");

registro.addEventListener("submit", function(e) {
    e.preventDefault(); // evita recargar
    // Llama a insertar si estamos en modo agregar, o actualizar si estamos en modo actualizar
    if (btnAgregar.style.display !== "none") {
        insertar();
    }
});

btnActualizar.addEventListener("click", function() {
    actualizar(); // Esto ahora es más seguro si el type es "button"
});

function cargar() {
    fetch("api.php")
        .then(r => r.json())
        .then(data => {
            let tabla = `
                <tr>
                    <th>ID</th>
                    <th>Matrícula</th>
                    <th>Nombre Completo</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>CP</th>
                    <th>Sexo</th>
                    <th>Acciones</th>
                </tr>
            `;
            data.forEach(d => {
                tabla += `
                <tr>
                    <td>${d.id}</td>
                    <td>${d.Matricula}</td>
                    <td>${d.Nombre} ${d.Apaterno} ${d.Amaterno}</td>
                    <td>${d.Email}</td>
                    <td>${d.Celular}</td>
                    <td>${d.CP}</td>
                    <td>${d.Sexo}</td>
                    <td>
                        <button onclick="editar(${d.id}, '${d.Matricula}', '${d.Nombre}', '${d.Apaterno}', '${d.Amaterno}', '${d.Email}', '${d.Celular}', '${d.CP}', '${d.Sexo}')">Editar</button>

                        <button onclick="eliminar(${d.id})">Eliminar</button>
                    </td>
                </tr>`;
            });

            document.getElementById("tabla").innerHTML = tabla;
        });
}

function insertar() {
    fetch("api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            Matricula: Matricula.value,
            Nombre: Nombre.value,
            Apaterno: Apaterno.value,
            Amaterno: Amaterno.value,
            Email: Email.value,
            Celular: Celular.value,
            CP: CP.value,
            Sexo: Sexo.value
        })
    })
    .then(() => {
        registro.reset();
        cargar();
    });
}

function editar(id, Mat, Nom, Ap, Am, Em, Cel, Cp, Sex) {
    // Codifica los datos para pasarlos como parámetros en la URL
    const params = new URLSearchParams({
        id: id,
        Matricula: Mat,
        Nombre: Nom,
        Apaterno: Ap,
        Amaterno: Am,
        Email: Em,
        Celular: Cel,
        CP: Cp,
        Sexo: Sex
    }).toString();

    // Abre una nueva ventana/pestaña con los datos para editar
    window.open(`editar.php?${params}`, '_blank', 'width=600,height=400');
}

function actualizar() {
    fetch("api.php", {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            id: idSeleccionado,
            Matricula: Matricula.value,
            Nombre: Nombre.value,
            Apaterno: Apaterno.value,
            Amaterno: Amaterno.value,
            Email: Email.value,
            Celular: Celular.value,
            CP: CP.value,
            Sexo: Sexo.value
        })
    })
    .then(() => {
        registro.reset();
        btnAgregar.style.display = "inline-block";
        btnActualizar.style.display = "none";
        cargar();
    });
}

function eliminar(id) {
    fetch(`api.php?id=${id}`, { method: "DELETE" })
        .then(() => cargar());
}

cargar();
</script>

</body>
</html>