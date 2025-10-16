<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Vehicles</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-7xl mx-auto bg-white shadow rounded-lg p-6">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Vehicles & Assigned Employees</h1>

        @foreach ($vehicles as $vehicle)
            <div class="mb-6 border border-gray-300 rounded p-4 bg-gray-50">
                <h2 class="text-xl font-semibold mb-1">{{ $vehicle->brand }}</h2>
                <p class="mb-2 text-gray-600">Price: ${{ number_format($vehicle->price, 2) }}</p>

                <ul class="list-disc list-inside text-gray-700">
                    @forelse ($vehicle->employees as $employee)
                        <li>
                            {{ $employee->name }} — Department: {{ $employee->department->name }}
                        </li>
                    @empty
                        <li>No employees assigned.</li>
                    @endforelse
                </ul>
            </div>
        @endforeach
    </div>
</body>
</html>
