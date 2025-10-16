<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Departments</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-7xl mx-auto bg-white shadow rounded-lg p-6">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Departments & Employees</h1>

        @foreach ($departments as $department)
            <div class="mb-6 border border-gray-300 rounded p-4 bg-gray-50">
                <h2 class="text-xl font-semibold mb-2">{{ $department->name }}</h2>
                <ul class="list-disc list-inside text-gray-700">
                    @forelse ($department->employees as $employee)
                        <li>
                            {{ $employee->name }} — Salary: ${{ number_format($employee->salary, 2) }}
                            <br />
                            Vehicle: {{ $employee->vehicle ? $employee->vehicle->brand : 'N/A' }}
                        </li>
                    @empty
                        <li>No employees found.</li>
                    @endforelse
                </ul>
            </div>
        @endforeach
    </div>
</body>
</html>
