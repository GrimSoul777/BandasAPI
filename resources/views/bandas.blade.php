<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Laravel/Retrofit Bandas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gray-100 p-8">

    <nav class="bg-cyan-700 text-white p-4 rounded flex justify-between mb-6 shadow">
        <div class="font-semibold text-lg">Panel CRUD</div>
        <div class="space-x-6">
            <a href="/artistas" class="hover:underline">Artistas</a>
            <a href="/bandas" class="underline font-bold">Bandas</a>
        </div>
    </nav>

    <h1 class="text-2xl font-semibold mb-6">Bandas</h1>

    <div class="flex gap-3">
        <button onclick="openCreateDialog()" class="bg-cyan-600 hover:bg-cyan-700 text-white px-4 py-2 rounded">
            Crear Banda
        </button>

        <button onclick="loadBandas()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
            <i class="fa-solid fa-rotate-right mr-2"></i>Recargar
        </button>
    </div>

    <table class="min-w-full mt-6 bg-white shadow rounded-lg overflow-hidden">
        <thead class="bg-cyan-600 text-white">
            <tr>
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Nombre</th>
                <th class="p-3 text-left">Descripción</th>
                <th class="p-3 text-left">Género</th>
                <th class="p-3 text-left">Origen</th>
                <th class="p-3 text-left">Acciones</th>
            </tr>
        </thead>

        <tbody id="bandsTable"></tbody>
    </table>

    <div id="dialog" class="hidden fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center">
        <div class="bg-white p-6 rounded-lg w-96 shadow-xl animate-fadeIn">
            <h2 id="dialogTitle" class="text-xl font-semibold mb-4"></h2>

            <input type="hidden" id="bandId">

            <label class="block mb-2">Nombre:</label>
            <input id="bandName" class="w-full border p-2 rounded mb-4">

            <label class="block mb-2">Descripción:</label>
            <input id="bandDescription" class="w-full border p-2 rounded mb-4">

            <label class="block mb-2">Género:</label>
            <input id="bandGenre" class="w-full border p-2 rounded mb-4">

            <label class="block mb-2">Origen:</label>
            <input id="bandOrigin" class="w-full border p-2 rounded mb-4">

            <div class="flex justify-end gap-3">
                <button onclick="closeDialog()" class="px-3 py-2 rounded border">Cancelar</button>
                <button id="dialogSubmit" class="px-3 py-2 rounded bg-cyan-600 text-white"></button>
            </div>
        </div>
    </div>

<script>
const API = "/api";

document.addEventListener("DOMContentLoaded", () => {
    loadBandas();
});

function toast(msg, color = "#0ea5e9") {
    Toastify({
        text: msg,
        duration: 2000,
        gravity: "top",
        position: "right",
        style: { background: color }
    }).showToast();
}

function loadBandas() {
    fetch(`${API}/bandas`)
        .then(r => r.json())
        .then(data => {
            const table = document.getElementById("bandsTable");
            table.innerHTML = "";

            data.forEach(b => {
                table.innerHTML += `
                    <tr class="border-b">
                        <td class="p-3">${b.id}</td>
                        <td class="p-3">${b.nombre}</td>
                        <td class="p-3">${b.descripcion}</td>
                        <td class="p-3">${b.genero}</td>
                        <td class="p-3">${b.origen}</td>
                        <td class="p-3 space-x-3">

                            <button onclick="openEditDialog(${b.id}, '${b.nombre}', '${b.descripcion}', '${b.genero}', '${b.origen}')"
                                class="text-blue-600 text-lg">
                                <i class="fa-solid fa-pencil"></i>
                            </button>

                            <button onclick="deleteBanda(${b.id})"
                                class="text-red-600 text-lg">
                                <i class="fa-solid fa-trash"></i>
                            </button>

                        </td>
                    </tr>
                `;
            });
        })
        .catch(() => toast("Error cargando bandas", "red"));
}

function openCreateDialog() {
    document.getElementById("dialogTitle").textContent = "Crear Banda";
    document.getElementById("dialogSubmit").textContent = "Guardar";

    document.getElementById("bandId").value = "";
    document.getElementById("bandName").value = "";
    document.getElementById("bandDescription").value = "";
    document.getElementById("bandGenre").value = "";
    document.getElementById("bandOrigin").value = "";

    document.getElementById("dialogSubmit").onclick = createBanda;

    document.getElementById("dialog").classList.remove("hidden");
}

function openEditDialog(id, nombre, descripcion, genero, origen) {
    document.getElementById("dialogTitle").textContent = "Editar Banda";
    document.getElementById("dialogSubmit").textContent = "Actualizar";

    document.getElementById("bandId").value = id;
    document.getElementById("bandName").value = nombre;
    document.getElementById("bandDescription").value = descripcion;
    document.getElementById("bandGenre").value = genero;
    document.getElementById("bandOrigin").value = origen;

    document.getElementById("dialogSubmit").onclick = updateBanda;

    document.getElementById("dialog").classList.remove("hidden");
}

function closeDialog() {
    document.getElementById("dialog").classList.add("hidden");
}

function createBanda() {
    const nombre = document.getElementById("bandName").value;
    const descripcion = document.getElementById("bandDescription").value;
    const genero = document.getElementById("bandGenre").value;
    const origen = document.getElementById("bandOrigin").value;

    fetch(`${API}/bandas`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ nombre, descripcion, genero, origen })
    })
    .then(() => {
        closeDialog();
        toast("Banda creada");
        loadBandas();
    })
    .catch(() => toast("Error al crear", "red"));
}

function updateBanda() {
    const id = document.getElementById("bandId").value;
    const nombre = document.getElementById("bandName").value;
    const descripcion = document.getElementById("bandDescription").value;
    const genero = document.getElementById("bandGenre").value;
    const origen = document.getElementById("bandOrigin").value;

    fetch(`${API}/bandas/${id}`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ nombre, descripcion, genero, origen })
    })
    .then(() => {
        closeDialog();
        toast("Banda actualizada", "#22c55e");
        loadBandas();
    })
    .catch(() => toast("Error al actualizar", "red"));
}

function deleteBanda(id) {
    if (!confirm("¿Eliminar esta banda?")) return;

    fetch(`${API}/bandas/${id}`, { method: "DELETE" })
        .then(() => {
            toast("Banda eliminada", "orange");
            loadBandas();
        })
        .catch(() => toast("Error al eliminar", "red"));
}
</script>

</body>
</html>