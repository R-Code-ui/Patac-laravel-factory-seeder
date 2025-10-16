<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Employees</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-7xl mx-auto bg-white shadow rounded-lg p-6">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Employees</h1>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200 text-gray-700">
                        <th class="border border-gray-300 px-4 py-2 text-left">Name</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Department</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Salary</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Vehicle Brand</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Vehicle Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employees as $employee)
                    <tr class="hover:bg-gray-50 even:bg-gray-100">
                        <td class="border border-gray-300 px-4 py-2">{{ $employee->name }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $employee->department->name }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-right">${{ number_format($employee->salary, 2) }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $employee->vehicle ? $employee->vehicle->brand : 'N/A' }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-right">
                            {{ $employee->vehicle ? '$'.number_format($employee->vehicle->price, 2) : 'N/A' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
