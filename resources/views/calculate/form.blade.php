<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form | Payroll Calculator</title>

    @vite('resources/css/app.css')
</head>
<body>
    <div class="flex items-center justify-center min-h-screen">
        <form action="{{ route('calculate.submit') }}" method="post" class="w-full max-w-xl bg-gray-800 p-8 rounded-2xl shadow-lg space-y-6 border-gray-700">
            @csrf

            @if ($errors->any())
                <div class="bg-red-500 text-white p-4 rounded-lg">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <h1 class="block text-4xl mb-3 text-white">Payroll Calculator</h1>
            <div class="p-2">
                <label for="name" class="block text-sm mb-1 text-gray-300">Name:</label>
                <input 
                type="text" 
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
                class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            
            <div class="flex items-center gap-6 p-2">
                <div>
                    <label for="wage" class="block text-sm mb-1 text-gray-300">Hourly Wage:</label>
                    <input 
                    type="number"
                    step="0.01" 
                    id="wage"
                    name="wage"
                    value="{{ old('wage') }}"
                    required
                    class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label for="hours" class="block text-sm mb-1 text-gray-300">Hours Worked:</label>
                    <input 
                    type="number" 
                    id="hours"
                    name="hours"
                    value="{{ old('hours') }}"
                    required
                    class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
            </div>

            <div class="flex items-center gap-6 p-2">
                <div>
                    <label for="exemptions" class="block text-sm mb-1 text-gray-300">Withholding Exemptions:</label>
                    <input 
                    type="number" 
                    id="exemptions"
                    name="exemptions"
                    value="{{ old('exemptions') }}"
                    required
                    class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-md mb-1 text-gray-300">Marital Status:</label>
                    <select 
                        id="status"
                        name="status"
                        class="w-full px-4 py-2 text-center bg-gray-900 border border-gray-700 rounded-lg text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        required
                    >
                        <option value="" class="bg-gray-800 text-gray-400">--Select--</option>
                        <option value="M" {{ old('status') == 'M' ? 'selected' : '' }} class="bg-gray-800">
                            Married
                        </option>
                        <option value="S" {{ old('status') == 'S' ? 'selected' : '' }} class="bg-gray-800">
                            Single
                        </option>
                    </select>
                </div>
            </div>

            <label for="prevPay" class="block text-sm mb-1 text-gray-300">Previous Year-To-Date Earnings:</label>
            <div class="flex items-center justify-center gap-2 p-2">
                <label class="block text-lg mb-1 text-gray-300">PHP</label>
                <input
                placeholder="PHP" 
                type="number"
                step="0.01" 
                id="prevPay"
                name="prevPay"
                value="{{ old('prevPay') }}"
                required
                class="w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 transition-colors py-2 rounded-lg text-white font-medium">Submit</button>
        </form>
    </div>
</body>
</html>