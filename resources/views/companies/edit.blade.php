<x-app-layout>
    <div class="max-w-2xl mx-auto p-6 bg-white shadow-md rounded-md mt-8">
        <h2 class="text-2xl font-semibold text-gray-700 mb-6">Edit Company</h2>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('companies.update', $company->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-gray-600 font-medium mb-2">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $company->name) }}"
                    class="w-full border border-gray-300 p-3 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <div>
                <label for="address" class="block text-gray-600 font-medium mb-2">Address</label>
                <textarea name="address" id="address" rows="4"
                    class="w-full border border-gray-300 p-3 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>{{ old('address', $company->address) }}</textarea>
            </div>

            <div>
                <label for="industry" class="block text-gray-600 font-medium mb-2">Industry</label>
                <input type="text" name="industry" id="industry" value="{{ old('industry', $company->industry) }}"
                    class="w-full border border-gray-300 p-3 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
            </div>

            <div class="flex justify-end space-x-2">
                <a href="{{ route('companies.index') }}"
                    class="px-6 py-3 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition duration-300">Cancel</a>
                <button type="submit"
                    class="px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300">Update</button>
            </div>
        </form>
    </div>
</x-app-layout>
