@include('layouts.header', ['title' => 'Tus Reservas | QuantumCars Rent'])

<!-- Contenido principal -->
<section>

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl sm:text-4xl">Tus Reservas</h1>
        </div>

        <div class="overflow-x-auto rounded-lg">
        <table class="min-w-full bg-white border-collapse table-auto">
        <thead>
            <tr class="bg-gray-200">
                <th class="max-sm:px-3 max-sm:py-2 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-3 text-left text-gray-600">Nº</th>
                <th class="max-sm:px-3 max-sm:py-2 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-3 text-left text-gray-600">Fecha Reserva</th>
                <th class="max-sm:px-3 max-sm:py-2 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-3 text-left text-gray-600">Vehículo</th>
                <th class="max-sm:px-3 max-sm:py-2 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-3 text-left text-gray-600">Fecha Inicio</th>
                <th class="max-sm:px-3 max-sm:py-2 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-3 text-left text-gray-600">Fecha Final</th>
                <th class="max-sm:px-3 max-sm:py-2 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-3 text-left text-gray-600">Precio</th>
                <th class="max-sm:px-3 max-sm:py-2 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-3 text-left text-gray-600">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bookings as $index => $booking)
                <tr class="{{ $index % 2 == 0 ? 'bg-gray-100' : 'bg-white' }}">
                    <td class="max-sm:px-3 max-sm:py-3 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-4 text-gray-800">#{{ $booking->id }}</td>
                    <td class="max-sm:px-3 max-sm:py-3 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-4 text-gray-800">{{ date('d/m/Y h:m', strtotime($booking->created_at)) }}</td>
                    
                    <td class="max-sm:px-3 max-sm:py-3 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-4 text-gray-800">{{ $booking->vehicle->brand}} {{ $booking->vehicle->model }}</td>
                    <td class="max-sm:px-3 max-sm:py-3 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-4 text-gray-800">{{ date('d/m/Y', strtotime($booking->start_date)) }}</td>
                    <td class="max-sm:px-3 max-sm:py-3 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-4 text-gray-800">{{ date('d/m/Y', strtotime($booking->end_date)) }}</td>
                    <td class="max-sm:px-3 max-sm:py-3 max-sm:text-sm max-sm:whitespace-nowrap px-6 py-4 text-gray-800">{{ number_format($booking->total_price, 0, ',', '.') }}€</td>
                    <td class="max-sm:px-3 max-sm:py-3 max-sm:whitespace-nowrap">
                        @if($booking->status === 'confirmed')
                            <a class="px-3 py-2 text-green-500 bg-green-200 rounded-full">Confirmada</a>
                        @elseif($booking->status === 'pending')
                            <a class="px-3 py-2 text-yellow-500 bg-yellow-200 rounded-full">Pendiente</a>
                        @else
                            <a class="px-3 py-2 text-red-500 bg-red-200 rounded-full">Cancelada</a>
                        @endif
                    </td>                </tr>
            @endforeach
        </tbody>
    </table>
    </div>

    </section>

@include('layouts.footer')


