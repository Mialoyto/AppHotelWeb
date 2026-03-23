<?php require_once APP_PATH . 'views/layouts/header.php'; ?>
<main>
    <h1 class="text-3xl font-bold text-center mt-8 text-white">Reservas</h1>
    <p class="text-center mt-4 text-white">Aquí podrás ver tus reservas y gestionarlas.</p>
    <div class="flex justify-center mt-8">
        <table class="min-w-full bg-white rounded-lg shadow-md">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">Número de Habitación</
                    <th class="py-2 px-4 border-b">Fecha de Entrada</th>
                    <th class="py-2 px-4 border-b">Fecha de Salida</
                    <th class="py-2 px-4 border-b">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="py-2 px-4 border-b">101</td>
                    <td class="py-2 px-4 border-b">2024-07-01</td>
                    <td class="py-2 px-4 border-b">2024 -07-05</td>
                    <td class="py-2 px-4 border-b">
                        <button class="bg-red-500 text-white px-4 py-2 rounded hover    :bg-red-600">Cancelar</button>
                    </td>
                </tr>
                <tr>
                    <td class="py-2 px-4 border-b">202</td>
                    <td class="py-2 px-4 border-b">2024-08-10</td>
                    <td class="py-2 px-4 border-b">2024-08-15</td>
                    <td class="py-2 px-4 border-b">
                        <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Cancelar</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</main>

<?php require_once APP_PATH . 'views/layouts/footer.php'; ?>