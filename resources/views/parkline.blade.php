<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parkline</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #0a0a0a; color: white; overflow-x: hidden; }
        .fade-in { animation: fadeIn 0.7s ease; }
        @keyframes fadeIn { from { opacity:0; transform:translateY(10px);} to{opacity:1; transform:translateY(0);} }
        .scale-btn { transition: transform .2s; }
        .scale-btn:active { transform: scale(0.92); }
        .card-dark { background:#1c1c1c; border:none; color:white; animation:fadeIn .6s ease; }
        .float-map-btn { position: fixed; bottom:20px; right:20px; background:#E50914; width:60px; height:60px; border-radius:50%; display:flex; justify-content:center; align-items:center; box-shadow:0 4px 12px rgba(229,9,20,.5); cursor:pointer; font-size:24px; z-index:999; transition: transform .2s; }
        .float-map-btn:hover { transform: scale(1.07); }
        .nav-custom { background:#111; padding:10px; display:flex; justify-content:space-between; color:white; }
        .btn-red { background:#E50914; color:white; }
        .btn-red:hover { background:#b20710; color:white; }
        .costos-list { display:none; margin-top:15px; padding:15px; background:#1c1c1c; border-radius:10px; animation:fadeIn .5s ease; }
        .map-container iframe { width:100%; height:420px; border-radius:15px; border:none; }
    </style>
</head>
<body>
<style>
/* VIDEO DE FONDO */
.video-bg {
    position: fixed;
    top: 0%;
    left: 0%;
    width: 100%;
    height: 100%;
    object-fit: cover;   /* Hace que el video cubra toda la pantalla */
    z-index: -1;          /* Envía el video al fondo */
    filter: brightness(50%); /* Oscurece un poco para que tus botones/texto resalten */
}

/* CONTENIDO ENCIMA DEL VIDEO */
.content {
    position: relative;
    z-index: 10; /* Esto asegura que se vea por encima del video */
    color: white;
}
</style>

<!-- VIDEO DE FONDO -->
<video autoplay muted loop class="video-bg">
<source src="{{ asset('videos/videoVS.mp4') }}" type="video/mp4">
</video>

    <div class="nav-custom fade-in">
        <div style="display:flex; gap:12px; align-items:center;">
            <h4 class="m-0">🚗 Parkline</h4>
            <button class="btn btn-outline-light btn-sm" onclick="showSection('home')">Inicio</button>
            <button class="btn btn-outline-light btn-sm" onclick="showSection('parqueos')">Parqueos</button>
            <button class="btn btn-outline-light btn-sm" onclick="showSection('reservas')">Reservas</button>
            <button class="btn btn-outline-light btn-sm" onclick="showSection('stations')">Estaciones</button>
            <button class="btn btn-outline-light btn-sm" onclick="showSection('fuels')">Combustibles</button>
        </div>
        <div>
            <button class="btn btn-red btn-sm me-2" data-bs-toggle="modal" data-bs-target="#insertUserModal">Insertar Usuario</button>
        </div>
    </div>

    <section id="home" class="hero fade-in" style="height:90vh; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center;">
        <h1 class="mb-3">Bienvenido a Parkline</h1>
        <p class="mb-4">Reserva tu espacio de estacionamiento fácil y rápido</p>

        <button class="btn btn-red btn-lg mb-2 scale-btn" onclick="showSection('parqueos')">Reservar Parqueo</button>
        <button class="btn btn-outline-light btn-lg scale-btn" id="costosBtn">Costos</button>

        <div class="costos-list fade-in" id="costosList">
            <h5>Tarifas y Horarios</h5>
            <ul>
                <li>Lunes a Viernes: 08:00 - 20:00 | Bs 5/hora</li>
                <li>Sábados: 08:00 - 18:00 | Bs 6/hora</li>
                <li>Domingos y Festivos: 09:00 - 16:00 | Bs 7/hora</li>
            </ul>
        </div>
    </section>

    <section id="parqueos" style="display:none; padding: 20px;" class="fade-in">
        <h2 class="text-center mb-4">Espacios Disponibles</h2>

        <div class="card card-dark p-3 mb-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h5>Espacio A-01</h5>
                    <span class="badge bg-success">Disponible</span>
                </div>
                <button class="btn btn-red scale-btn" data-bs-toggle="modal" data-bs-target="#confirmReserva">Reservar</button>
            </div>
        </div>

        <div class="card card-dark p-3 mb-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h5>Espacio A-02</h5>
                    <span class="badge bg-danger">Ocupado</span>
                </div>
                <button class="btn btn-secondary scale-btn" disabled>Reservar</button>
            </div>
        </div>

        <div class="card card-dark p-3 mb-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h5>Espacio B-15</h5>
                    <span class="badge bg-success">Disponible</span>
                </div>
                <button class="btn btn-red scale-btn" data-bs-toggle="modal" data-bs-target="#confirmReserva">Reservar</button>
            </div>
        </div>

    </section>

    <section id="mapa" style="display:none; padding:20px;" class="fade-in">
        <h2 class="text-center mb-3">Mapa de Parqueos</h2>

        <div class="map-container mb-4">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3825.0000000000005!2d-68.11900000000001!3d-16.500000000000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915eabc123456789%3A0xabcdef1234567890!2sEstacionamiento!5e0!3m2!1ses!2sbo!4v1690000000000!5m2!1ses!2sbo" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

        <div class="text-center">
            <button class="btn btn-red btn-lg scale-btn" onclick="showSection('parqueos')">Ver Lista de Parqueos</button>
        </div>
    </section>

    <!-- Reservas Section -->
    <section id="reservas" style="display:none; padding:20px;" class="fade-in">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Reservas</h2>
            <div>
                <button class="btn btn-red" id="btnNewReserva" data-bs-toggle="modal" data-bs-target="#reservaModal">Nueva Reserva</button>
            </div>
        </div>

        <div class="card card-dark p-3">
            <table id="reservationsTable" class="table table-dark table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Espacio</th>
                        <th>Usuario</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>

    <!-- Stations Section (simple) -->
    <section id="stations" style="display:none; padding:20px;" class="fade-in">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Estaciones</h2>
            <div>
                <button class="btn btn-red" id="btnNewStation" data-bs-toggle="modal" data-bs-target="#stationModal">Nueva Estación</button>
            </div>
        </div>

        <div class="card card-dark p-3">
            <table id="stationsTable" class="table table-dark table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Ubicación</th>
                        <th>Capacidad</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>

    <!-- Fuels Section (simple) -->
    <section id="fuels" style="display:none; padding:20px;" class="fade-in">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Combustibles</h2>
            <div>
                <button class="btn btn-red" id="btnNewFuel" data-bs-toggle="modal" data-bs-target="#fuelModal">Nuevo Combustible</button>
            </div>
        </div>

        <div class="card card-dark p-3">
            <table id="fuelsTable" class="table table-dark table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Estación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>

    <div class="float-map-btn" onclick="showSection('mapa')">🔍</div>

    <div class="modal fade" id="confirmReserva" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background:#1a1a1a; color:white;">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Confirmar Reserva</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">¿Deseas reservar este espacio de parqueo ahora?</div>
                <div class="modal-footer border-0">
                    <button class="btn btn-secondary scale-btn" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-red scale-btn" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#reservaHecha">Confirmar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="reservaHecha" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center" style="background:#0f0f0f; color:white;">
                <div class="modal-body py-5">
                    <h3 class="mb-3">¡Reserva Exitosa!</h3>
                    <p>Tu espacio quedó reservado correctamente.</p>
                    <button class="btn btn-red mt-3 scale-btn" data-bs-dismiss="modal">Aceptar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Insert User Modal -->
    <div class="modal fade" id="insertUserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background:#1a1a1a; color:white;">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Insertar Usuario</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="text-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-red">Guardar Usuario</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <!-- Store routes and CSRF in meta tags -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="api-reservations-data" content="{{ route('reservations.data') }}">
    <meta name="api-reservations-store" content="{{ route('reservations.store') }}">
    <meta name="api-stations-data" content="{{ route('stations.data') }}">
    <meta name="api-stations-store" content="{{ route('stations.store') }}">
    <meta name="api-fuels-data" content="{{ route('fuels.data') }}">
    <meta name="api-fuels-store" content="{{ route('fuels.store') }}">

    <script>
        // Load routes and CSRF from meta tags
        const ROUTES = {
            reservations_data: document.querySelector('meta[name="api-reservations-data"]').content,
            reservations_store: document.querySelector('meta[name="api-reservations-store"]').content,
            stations_data: document.querySelector('meta[name="api-stations-data"]').content,
            stations_store: document.querySelector('meta[name="api-stations-store"]').content,
            fuels_data: document.querySelector('meta[name="api-fuels-data"]').content,
            fuels_store: document.querySelector('meta[name="api-fuels-store"]').content,
            csrf: document.querySelector('meta[name="csrf-token"]').content,
        };
    </script>

    <!-- Reserva Modal -->
    <div class="modal fade" id="reservaModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background:#1a1a1a; color:white;">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Reserva</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="reservaForm">
                        <input type="hidden" name="id" id="reserva_id">
                        <div class="mb-2">
                            <label class="form-label">Espacio</label>
                            <input type="text" class="form-control" name="space" id="space" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Usuario (ID)</label>
                            <input type="number" class="form-control" name="user_id" id="user_id">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Inicio</label>
                            <input type="datetime-local" class="form-control" name="start_at" id="start_at" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Fin</label>
                            <input type="datetime-local" class="form-control" name="end_at" id="end_at">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Precio</label>
                            <input type="number" step="0.01" class="form-control" name="price" id="price">
                        </div>
                        <div class="text-end mt-3">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-red">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showSection(section) {
            document.getElementById('home').style.display = 'none';
            document.getElementById('parqueos').style.display = 'none';
            document.getElementById('mapa').style.display = 'none';
            document.getElementById('reservas') && (document.getElementById('reservas').style.display = 'none');

            document.getElementById(section).style.display = 'block';
            window.scrollTo(0,0);
        }

        const costosBtn = document.getElementById('costosBtn');
        const costosList = document.getElementById('costosList');
        costosBtn.addEventListener('click', () => {
            if(costosList.style.display === 'none' || costosList.style.display === ''){
                costosList.style.display = 'block';
            } else {
                costosList.style.display = 'none';
            }
        });

        // DataTable init
        let reservationsTable;
        $(document).ready(function(){
            reservationsTable = $('#reservationsTable').DataTable({
                ajax: {
                    url: ROUTES.reservations_data,
                    dataSrc: 'data'
                },
                columns: [
                    { data: 'id' },
                    { data: 'code' },
                    { data: 'space' },
                    { data: 'user' },
                    { data: 'start_at' },
                    { data: 'end_at' },
                    { data: 'price' },
                    { data: 'status' },
                    { data: null, render: function(data,type,row){
                        return `
                            <button class="btn btn-sm btn-outline-light btn-edit" data-id="${row.id}">Editar</button>
                            <button class="btn btn-sm btn-danger btn-delete" data-id="${row.id}">Eliminar</button>
                        `;
                    }}
                ]
            });

            // New reserva modal reset
            $('#btnNewReserva').on('click', function(){
                $('#reservaForm')[0].reset();
                $('#reserva_id').val('');
            });

            // Submit reserva (create or update)
            $('#reservaForm').on('submit', function(e){
                e.preventDefault();
                const id = $('#reserva_id').val();
                const url = id ? `/reservations/${id}` : ROUTES.reservations_store;
                const method = id ? 'PUT' : 'POST';

                const payload = {
                    space: $('#space').val(),
                    user_id: $('#user_id').val() || null,
                    start_at: $('#start_at').val(),
                    end_at: $('#end_at').val() || null,
                    price: $('#price').val() || 0,
                };

                $.ajax({
                    url: url,
                    method: method,
                    headers: { 'X-CSRF-TOKEN': ROUTES.csrf },
                    data: payload,
                    success: function(res){
                        $('#reservaModal').modal('hide');
                        reservationsTable.ajax.reload();
                    },
                    error: function(xhr){
                        alert('Error: ' + (xhr.responseJSON?.message || 'Revise los datos'));
                    }
                });
            });

            // Edit button
            $('#reservationsTable').on('click', '.btn-edit', function(){
                const id = $(this).data('id');
                // fetch the row data from table
                const row = reservationsTable.row($(this).parents('tr')).data();
                if(row){
                    $('#reserva_id').val(row.id);
                    $('#space').val(row.space);
                    $('#user_id').val('');
                    $('#start_at').val(row.start_at ? row.start_at.replace(' ', 'T') : '');
                    $('#end_at').val(row.end_at ? row.end_at.replace(' ', 'T') : '');
                    $('#price').val(row.price);
                    $('#reservaModal').modal('show');
                }
            });

            // Delete button
            $('#reservationsTable').on('click', '.btn-delete', function(){
                if(!confirm('¿Eliminar reserva?')) return;
                const id = $(this).data('id');
                $.ajax({
                    url: `/reservations/${id}`,
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': ROUTES.csrf },
                    success: function(){
                        reservationsTable.ajax.reload();
                    },
                    error: function(){ alert('No se pudo eliminar'); }
                });
            });
        });
    </script>

    <!-- Station Modal -->
    <div class="modal fade" id="stationModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background:#1a1a1a; color:white;">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Estación</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="stationForm">
                        <input type="hidden" id="station_id">
                        <div class="mb-2">
                            <label class="form-label">Nombre</label>
                            <input type="text" id="station_name" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Ubicación</label>
                            <input type="text" id="station_location" class="form-control">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Capacidad</label>
                            <input type="number" id="station_capacity" class="form-control">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Estado</label>
                            <select id="station_status" class="form-control">
                                <option value="open">Open</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                        <div class="text-end mt-3">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-red">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Fuel Modal -->
    <div class="modal fade" id="fuelModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background:#1a1a1a; color:white;">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Combustible</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="fuelForm">
                        <input type="hidden" id="fuel_id">
                        <div class="mb-2">
                            <label class="form-label">Nombre</label>
                            <input type="text" id="fuel_name" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Precio</label>
                            <input type="number" step="0.01" id="fuel_price" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Estación (ID)</label>
                            <input type="number" id="fuel_station_id" class="form-control">
                        </div>
                        <div class="text-end mt-3">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-red">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(function(){
            // Stations DataTable
            const stationsTable = $('#stationsTable').DataTable({
                ajax: { url: ROUTES.stations_data, dataSrc: 'data' },
                columns: [
                    { data: 'id' },
                    { data: 'name' },
                    { data: 'location' },
                    { data: 'capacity' },
                    { data: 'status' },
                    { data: null, render: function(data,type,row){
                        return `<button class="btn btn-sm btn-outline-light btn-edit-station" data-id="${row.id}">Editar</button> <button class="btn btn-sm btn-danger btn-del-station" data-id="${row.id}">Eliminar</button>`;
                    }}
                ]
            });

            $('#btnNewStation').on('click', function(){
                $('#stationForm')[0].reset(); $('#station_id').val('');
            });

            $('#stationForm').on('submit', function(e){
                e.preventDefault();
                const id = $('#station_id').val();
                const url = id ? `/stations/${id}` : ROUTES.stations_store;
                const method = id ? 'PUT' : 'POST';
                const payload = {
                    name: $('#station_name').val(),
                    location: $('#station_location').val(),
                    capacity: $('#station_capacity').val() || 0,
                    status: $('#station_status').val(),
                };
                $.ajax({ url, method, headers: {'X-CSRF-TOKEN': ROUTES.csrf}, data: payload, success(){ $('#stationModal').modal('hide'); stationsTable.ajax.reload(); }, error(){ alert('Error estación'); } });
            });

            $('#stationsTable').on('click', '.btn-edit-station', function(){
                const row = stationsTable.row($(this).parents('tr')).data();
                if(row){ $('#station_id').val(row.id); $('#station_name').val(row.name); $('#station_location').val(row.location); $('#station_capacity').val(row.capacity); $('#station_status').val(row.status); $('#stationModal').modal('show'); }
            });

            $('#stationsTable').on('click', '.btn-del-station', function(){
                if(!confirm('Eliminar estación?')) return; const id = $(this).data('id'); $.ajax({ url: `/stations/${id}`, method: 'DELETE', headers:{'X-CSRF-TOKEN': ROUTES.csrf}, success(){ stationsTable.ajax.reload(); }, error(){ alert('No se pudo eliminar'); } });
            });

            // Fuels DataTable
            const fuelsTable = $('#fuelsTable').DataTable({ ajax: { url: ROUTES.fuels_data, dataSrc: 'data' }, columns: [ {data:'id'},{data:'name'},{data:'price'},{data:'station'},{ data: null, render: function(data,type,row){ return `<button class="btn btn-sm btn-outline-light btn-edit-fuel" data-id="${row.id}">Editar</button> <button class="btn btn-sm btn-danger btn-del-fuel" data-id="${row.id}">Eliminar</button>`; } } ] });

            $('#btnNewFuel').on('click', function(){ $('#fuelForm')[0].reset(); $('#fuel_id').val(''); });

            $('#fuelForm').on('submit', function(e){ e.preventDefault(); const id = $('#fuel_id').val(); const url = id ? `/fuels/${id}` : ROUTES.fuels_store; const method = id ? 'PUT' : 'POST'; const payload = { name: $('#fuel_name').val(), price: $('#fuel_price').val(), station_id: $('#fuel_station_id').val() || null }; $.ajax({ url, method, headers: {'X-CSRF-TOKEN': ROUTES.csrf}, data: payload, success(){ $('#fuelModal').modal('hide'); fuelsTable.ajax.reload(); }, error(){ alert('Error combustible'); } }); });

            $('#fuelsTable').on('click', '.btn-edit-fuel', function(){ const row = fuelsTable.row($(this).parents('tr')).data(); if(row){ $('#fuel_id').val(row.id); $('#fuel_name').val(row.name); $('#fuel_price').val(row.price); $('#fuel_station_id').val(''); $('#fuelModal').modal('show'); } });

            $('#fuelsTable').on('click', '.btn-del-fuel', function(){ if(!confirm('Eliminar combustible?')) return; const id = $(this).data('id'); $.ajax({ url: `/fuels/${id}`, method: 'DELETE', headers:{'X-CSRF-TOKEN': ROUTES.csrf}, success(){ fuelsTable.ajax.reload(); }, error(){ alert('No se pudo eliminar'); } }); });
        });
    </script>
    
</body>
</html>
