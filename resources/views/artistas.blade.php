<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel - CRUD Artistas</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gray-100 p-8">

    <!-- Navegación -->
    <nav class="bg-cyan-700 text-white p-4 rounded flex justify-between mb-6 shadow">
        <div class="font-semibold text-lg">
            Panel CRUD
        </div>

        <div class="space-x-6">
            <a href="/artistas" class="underline font-bold">Artistas</a>
            <a href="/bandas" class="hover:underline">Bandas</a>
        </div>
    </nav>

    <h1 class="text-2xl font-semibold mb-6">Artistas</h1>

    <!-- Botones -->
    <div class="flex gap-3">

        <button onclick="openCreateDialog()"
            class="bg-cyan-600 hover:bg-cyan-700 text-white px-4 py-2 rounded">
            Crear Artista
        </button>

        <button onclick="loadArtistas()"
            class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
            <i class="fa-solid fa-rotate-right mr-2"></i>
            Recargar
        </button>

    </div>

    <!-- Tabla -->
    <table class="min-w-full mt-6 bg-white shadow rounded-lg overflow-hidden">

        <thead class="bg-cyan-600 text-white">
            <tr>
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Nombre</th>
                <th class="p-3 text-left">Acerca de</th>
                <th class="p-3 text-left">Rol</th>
                <th class="p-3 text-left">Edad</th>
                <th class="p-3 text-left">Nacionalidad</th>
                <th class="p-3 text-left">Banda</th>
                <th class="p-3 text-left">Acciones</th>
            </tr>
        </thead>

        <tbody id="artistTable"></tbody>

    </table>

    <!-- Ventana emergente -->
    <div id="dialog"
        class="hidden fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center">

        <div class="bg-white p-6 rounded-lg w-96 shadow-xl">

            <h2 id="dialogTitle" class="text-xl font-semibold mb-4"></h2>

            <input type="hidden" id="artistId">

            <label class="block mb-2">Nombre:</label>
            <input id="artistName"
                class="w-full border p-2 rounded mb-4">

            <label class="block mb-2">Acerca de:</label>
            <input id="artistDescription"
                class="w-full border p-2 rounded mb-4">

            <label class="block mb-2">Rol:</label>
            <input id="artistRole"
                class="w-full border p-2 rounded mb-4">

            <label class="block mb-2">Edad:</label>
            <input id="artistAge" type="number"
                class="w-full border p-2 rounded mb-4">

            <label class="block mb-2">Nacionalidad:</label>
            <input id="artistNationality"
                class="w-full border p-2 rounded mb-4">

            <label class="block mb-2">Banda:</label>
            <select id="bandSelect"
                class="w-full border p-2 rounded mb-4">
            </select>

            <div class="flex justify-end gap-3">

                <button onclick="closeDialog()"
                    class="px-3 py-2 rounded border">
                    Cancelar
                </button>

                <button id="dialogSubmit"
                    class="px-3 py-2 rounded bg-cyan-600 text-white">
                    Guardar
                </button>

            </div>

        </div>

    </div>

    <script>

        // Dirección de la API de Laravel
        const API = "/api";

        // Al cargar la página, consultamos las bandas y artistas
        document.addEventListener("DOMContentLoaded", async () => {

            await loadBandas();
            await loadArtistas();

        });

        // Almacena los artistas para poder recuperarlos al editar
        const artistas = new Map();

        // Mostrar notificaciones
        function toast(msg, color = "#0ea5e9") {

            Toastify({
                text: msg,
                duration: 2500,
                gravity: "top",
                position: "right",
                style: {
                    background: color
                }
            }).showToast();

        }

        // Realizar peticiones y manejar respuestas de Laravel
        async function request(url, options = {}) {

            const response = await fetch(url, {
                ...options,
                headers: {
                    "Accept": "application/json",
                    "Content-Type": "application/json",
                    ...options.headers
                }
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {

                let mensaje = data.message || "Ocurrió un error";

                if (data.errors) {
                    mensaje = Object.values(data.errors).flat().join("\n");
                }

                throw new Error(mensaje);

            }

            return data;

        }

        // Consultar todos los artistas
        async function loadArtistas() {

            try {

                const data = await request(`${API}/artistas`);

                const table = document.getElementById("artistTable");

                table.innerHTML = "";
                artistas.clear();

                data.forEach(artista => {

                    artistas.set(artista.id, artista);

                    const row = document.createElement("tr");
                    row.className = "border-b";

                    const valores = [
                        artista.id,
                        artista.nombre,
                        artista.acerca_de || "Sin descripción",
                        artista.rol,
                        artista.edad ?? "No especificada",
                        artista.nacionalidad || "No especificada",
                        artista.banda?.nombre || "Sin banda"
                    ];

                    valores.forEach(valor => {

                        const td = document.createElement("td");
                        td.className = "p-3";
                        td.textContent = valor;
                        row.appendChild(td);

                    });

                    const actions = document.createElement("td");
                    actions.className = "p-3 space-x-3";

                    const editButton = document.createElement("button");
                    editButton.className = "text-blue-600 text-lg";
                    editButton.innerHTML = '<i class="fa-solid fa-pencil"></i>';
                    editButton.title = "Editar";
                    editButton.dataset.action = "edit";
                    editButton.dataset.id = artista.id;

                    const deleteButton = document.createElement("button");
                    deleteButton.className = "text-red-600 text-lg";
                    deleteButton.innerHTML = '<i class="fa-solid fa-trash"></i>';
                    deleteButton.title = "Eliminar";
                    deleteButton.dataset.action = "delete";
                    deleteButton.dataset.id = artista.id;

                    actions.appendChild(editButton);
                    actions.appendChild(deleteButton);

                    row.appendChild(actions);
                    table.appendChild(row);

                });

                if (data.length === 0) {

                    const row = document.createElement("tr");
                    const cell = document.createElement("td");

                    cell.colSpan = 8;
                    cell.className = "p-4 text-center text-gray-500";
                    cell.textContent = "No hay artistas registrados";

                    row.appendChild(cell);
                    table.appendChild(row);

                }

            } catch (error) {

                toast(error.message, "#dc2626");

            }

        }

        // Consultar las bandas para llenar el select
        async function loadBandas() {

            try {

                const data = await request(`${API}/bandas`);

                const select = document.getElementById("bandSelect");

                select.innerHTML = "";

                data.forEach(banda => {

                    const option = document.createElement("option");

                    option.value = banda.id;
                    option.textContent = banda.nombre;

                    select.appendChild(option);

                });

                if (data.length === 0) {

                    const option = document.createElement("option");
                    option.value = "";
                    option.textContent = "No hay bandas registradas";

                    select.appendChild(option);

                }

            } catch (error) {

                toast("Error cargando bandas: " + error.message, "#dc2626");

            }

        }

        // Abrir formulario para crear artista
        function openCreateDialog() {

            document.getElementById("dialogTitle").textContent = "Crear Artista";

            document.getElementById("dialogSubmit").textContent = "Guardar";

            document.getElementById("artistId").value = "";
            document.getElementById("artistName").value = "";
            document.getElementById("artistDescription").value = "";
            document.getElementById("artistRole").value = "";
            document.getElementById("artistAge").value = "";
            document.getElementById("artistNationality").value = "";

            document.getElementById("dialogSubmit").onclick = createArtist;

            document.getElementById("dialog").classList.remove("hidden");

        }

        // Abrir formulario para editar artista
        function openEditDialog(artista) {

            document.getElementById("dialogTitle").textContent = "Editar Artista";

            document.getElementById("dialogSubmit").textContent = "Actualizar";

            document.getElementById("artistId").value = artista.id;
            document.getElementById("artistName").value = artista.nombre;
            document.getElementById("artistDescription").value = artista.acerca_de || "";
            document.getElementById("artistRole").value = artista.rol;
            document.getElementById("artistAge").value = artista.edad ?? "";
            document.getElementById("artistNationality").value = artista.nacionalidad || "";
            document.getElementById("bandSelect").value = artista.banda_id;

            document.getElementById("dialogSubmit").onclick = updateArtist;

            document.getElementById("dialog").classList.remove("hidden");

        }

        // Cerrar formulario
        function closeDialog() {

            document.getElementById("dialog").classList.add("hidden");

        }

        // Obtener los datos del formulario
        function getArtistData() {

            return {

                nombre: document.getElementById("artistName").value.trim(),

                acerca_de: document.getElementById("artistDescription").value.trim() || null,

                rol: document.getElementById("artistRole").value.trim(),

                edad: document.getElementById("artistAge").value === ""
                    ? null
                    : Number(document.getElementById("artistAge").value),

                nacionalidad: document.getElementById("artistNationality").value.trim() || null,

                banda_id: Number(document.getElementById("bandSelect").value)

            };

        }

        // Registrar artista
        async function createArtist() {

            try {

                const body = getArtistData();

                await request(`${API}/artistas`, {

                    method: "POST",

                    body: JSON.stringify(body)

                });

                closeDialog();

                toast("Artista creado correctamente", "#16a34a");

                loadArtistas();

            } catch (error) {

                toast(error.message, "#dc2626");

            }

        }

        // Actualizar artista
        async function updateArtist() {

            try {

                const id = document.getElementById("artistId").value;

                const body = getArtistData();

                await request(`${API}/artistas/${id}`, {

                    method: "PUT",

                    body: JSON.stringify(body)

                });

                closeDialog();

                toast("Artista actualizado correctamente", "#16a34a");

                loadArtistas();

            } catch (error) {

                toast(error.message, "#dc2626");

            }

        }

        // Eliminar artista
        async function deleteArtist(id) {

            if (!confirm("¿Eliminar este artista?")) {
                return;
            }

            try {

                await request(`${API}/artistas/${id}`, {

                    method: "DELETE"

                });

                toast("Artista eliminado correctamente", "#f97316");

                loadArtistas();

            } catch (error) {

                toast(error.message, "#dc2626");

            }

        }

        // Detectar los botones de editar y eliminar
        document.getElementById("artistTable").addEventListener("click", event => {

            const button = event.target.closest("button[data-action]");

            if (!button) {
                return;
            }

            const id = Number(button.dataset.id);

            if (button.dataset.action === "edit") {

                const artista = artistas.get(id);

                if (artista) {
                    openEditDialog(artista);
                }

            }

            if (button.dataset.action === "delete") {

                deleteArtist(id);

            }

        });

    </script>

</body>
</html>