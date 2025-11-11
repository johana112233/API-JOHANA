<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Editar Alumno</title>
    <link rel="stylesheet" href="css/HojaEstilo1.css"> </head>
<body>
    <div class="formulario">
        <h2>Editar Registro de Alumno</h2>
        <form id="formularioEditar">
            <input type="hidden" id="editId" name="id">
            <input type="text" id="editMatricula" name="Matricula" placeholder="Matrícula" required>
            <input type="text" id="editNombre" name="Nombre" placeholder="Nombre" required>
            <input type="text" id="editApaterno" name="Apaterno" placeholder="Apellido Paterno" required>
            <input type="text" id="editAmaterno" name="Amaterno" placeholder="Apellido Materno" required>
            <input type="email" id="editEmail" name="Email" placeholder="Correo Electrónico" required>
            <input type="tel" id="editCelular" name="Celular" placeholder="Teléfono" required>
            <input type="text" id="editCP" name="CP" placeholder="Código Postal" required>
            <select id="editSexo" name="Sexo" required>
                <option value="Masculino">Masculino</option>
                <option value="Femenino">Femenino</option>
                <option value="Otro">Otro</option>
            </select>
            <button type="submit" id="btnActualizar">Actualizar</button>
            <button type="button" id="btnCancelar">Cancelar</button>
        </form>
    </div>

    <script>
        // 1. Obtener los parámetros de la URL
        const params = new URLSearchParams(window.location.search);

        // 2. Llenar el formulario con los datos
        document.getElementById("editId").value = params.get('id');
        document.getElementById("editMatricula").value = params.get('Matricula');
        document.getElementById("editNombre").value = params.get('Nombre');
        document.getElementById("editApaterno").value = params.get('Apaterno');
        document.getElementById("editAmaterno").value = params.get('Amaterno');
        document.getElementById("editEmail").value = params.get('Email');
        document.getElementById("editCelular").value = params.get('Celular');
        document.getElementById("editCP").value = params.get('CP');
        document.getElementById("editSexo").value = params.get('Sexo'); // Selecciona la opción correcta

        // 3. Manejar la actualización
        document.getElementById("formularioEditar").addEventListener("submit", function(e) {
            e.preventDefault();
            
            const datosActualizados = {
                id: document.getElementById("editId").value,
                Matricula: document.getElementById("editMatricula").value,
                Nombre: document.getElementById("editNombre").value,
                Apaterno: document.getElementById("editApaterno").value,
                Amaterno: document.getElementById("editAmaterno").value,
                Email: document.getElementById("editEmail").value,
                Celular: document.getElementById("editCelular").value,
                CP: document.getElementById("editCP").value,
                Sexo: document.getElementById("editSexo").value
            };

            fetch("api.php", {
                method: "PUT",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(datosActualizados)
            })
            .then(() => {
                alert("¡Alumno actualizado con éxito!");
                // Opcional: Recargar la ventana principal si está abierta
                if (window.opener && !window.opener.closed && window.opener.cargar) {
                     window.opener.cargar(); 
                }
                window.close(); // Cierra la ventana de edición
            })
            .catch(error => console.error('Error al actualizar:', error));
        });

        // 4. Botón de Cancelar
        document.getElementById("btnCancelar").addEventListener("click", function() {
            window.close(); // Simplemente cierra la ventana de edición
        });

    </script>
</body>
</html><?php
    $id = $_GET['id'] ?? '';
    $matricula = $_GET['Matricula'] ?? '';
    $nombre = $_GET['Nombre'] ?? '';
    $apaterno = $_GET['Apaterno'] ?? '';
    $amaterno = $_GET['Amaterno'] ?? '';
    $email = $_GET['Email'] ?? '';
    $celular = $_GET['Celular'] ?? '';
    $cp = $_GET['CP'] ?? '';
    $sexo = $_GET['Sexo'] ?? '';