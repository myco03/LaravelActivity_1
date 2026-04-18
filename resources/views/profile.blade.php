<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gray-100 min-h-screen font-sans antialiased">

    <div class="max-w-6xl mx-auto py-10 px-4">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md p-6 sticky top-10 border border-gray-200">
                    <h2 class="text-xl font-bold text-gray-700 mb-6 border-b pb-2">Add New Profile</h2>

                    <form action="/save" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-gray-600">Full Name</label>
                            <input type="text" name="name" required class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-600">Age</label>
                                <input type="number" name="age" required class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-1">Gender</label>
                                <div class="flex items-center space-x-4 mt-2">
                                    <label class="flex items-center cursor-pointer group">
                                        <input type="radio" name="gender" value="Male" required class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700 group-hover:text-blue-600 transition">Male</span>
                                    </label>
                                    <label class="flex-1 flex items-center cursor-pointer group">
                                        <input type="radio" name="gender" value="Female" class="w-4 h-4 text-pink-500 border-gray-300 focus:ring-pink-500">
                                        <span class="ml-2 text-sm text-gray-700 group-hover:text-pink-500 transition">Female</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-600">Program / Course</label>
                            <input type="text" name="program" required placeholder="e.g. BSIT" class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-600">Email Address</label>
                            <input type="email" name="email" required class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-2">Hobbies</label>
                            <div class="grid grid-cols-2 gap-2 text-sm text-gray-600 max-h-40 overflow-y-auto p-2 border rounded-lg bg-gray-50">
                                @foreach(['Gaming', 'Coding', 'Music', 'Reading', 'Sports', 'Cooking', 'Drawing', 'Traveling'] as $hobby)
                                <label class="flex items-center space-x-2 cursor-pointer hover:text-blue-600 transition">
                                    <input type="checkbox" name="hobbies[]" value="{{ $hobby }}" class="rounded text-blue-600 focus:ring-blue-500">
                                    <span>{{ $hobby }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-600">Bio</label>
                            <textarea name="bio" rows="3" required class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none resize-none"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition transform hover:scale-[1.02] active:scale-95 shadow-lg shadow-blue-200">
                            Save Profile
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Saved Profiles ({{ count($profiles) }})</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($profiles as $index => $profile)
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden group">
                        <div class="p-5">
                            <div class="flex justify-between items-start mb-4">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center {{ $profile['gender'] == 'Male' ? 'bg-blue-100 text-blue-600' : 'bg-pink-100 text-pink-600' }}">
                                    <i class="fas fa-{{ $profile['gender'] == 'Male' ? 'mars' : 'venus' }} fa-lg"></i>
                                </div>
                                <form action="/delete/{{ $index }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-gray-300 hover:text-red-500 transition opacity-0 group-hover:opacity-100">
                                        <i class="fas fa-times-circle text-xl"></i>
                                    </button>
                                </form>
                            </div>

                            <h3 class="text-lg font-bold text-gray-800">{{ $profile['name'] }}</h3>
                            <p class="text-sm text-blue-600 font-medium mb-3">{{ $profile['program'] }} • {{ $profile['age'] }} yrs</p>

                            <p class="text-gray-600 text-sm italic mb-4">"{{ $profile['bio'] }}"</p>

                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach($profile['hobbies'] as $hobby)
                                <span class="px-2 py-1 bg-gray-100 text-gray-500 text-[10px] uppercase font-bold rounded tracking-wider">
                                    {{ $hobby }}
                                </span>
                                @endforeach
                            </div>

                            <div class="pt-4 border-t flex items-center text-gray-500 text-xs">
                                <i class="fas fa-envelope mr-2"></i> {{ $profile['email'] }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

</body>

</html>