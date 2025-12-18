<x-layout>
    <div class="container mx-auto py-10 px-10">
        <h2 class="text-3xl font-semibold text-gray-800 mb-6">Edit Customer</h2>

        <form action="{{ URL('customers/update', $customer->id) }}" method="POST" enctype="multipart/form-data"
            class="bg-white p-6 rounded-lg shadow-md">
            @csrf
            @method('PUT')
            <!-- Full Name -->
            <div class="mb-4">
                <label for="full_name" class="block text-gray-700">Full Name</label>
                <input type="text" name="full_name" id="full_name"
                    class="mt-1 p-2 w-full border border-gray-300 rounded"
                    value="{{ old('full_name', $customer->full_name) }}" required>
                {{-- @error('full_name') 
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror --}}
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-gray-700">Email</label>
                <input type="email" name="email" id="email"
                    class="mt-1 p-2 w-full border border-gray-300 rounded" value="{{ old('email', $customer->email) }}"
                    required>
                {{-- @error('email') 
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror --}}
            </div>

            <!-- Phone -->
            <div class="mb-4">
                <label for="phone" class="block text-gray-700">Phone</label>
                <input type="text" name="phone" id="phone"
                    class="mt-1 p-2 w-full border border-gray-300 rounded" value="{{ old('phone', $customer->phone) }}"
                    required>
                {{-- @error('phone') 
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror --}}
            </div>

            <!-- Address -->
            <div class="mb-4">
                <label for="address" class="block text-gray-700">Address</label>
                <textarea name="address" id="address" rows="4" class="mt-1 p-2 w-full border border-gray-300 rounded">{{ old('address', $customer->address) }}</textarea>
                {{-- @error('address') 
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror --}}
            </div>

            <!-- Photo Upload -->
            <div class="mb-4">
                <label for="photo" class="block text-gray-700">Profile Photo</label>
                <input type="file" name="photo" id="photo"
                    class="mt-1 p-2 w-full border border-gray-300 rounded">
                    <div class="m-4">
                         <img src="{{ asset('storage/photo/customer') }}/{{ $customer->photo }}" alt="John's Photo" class="rounded-full w-12 h-12 object-cover">
                    </div>
                {{-- @error('photo') 
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror --}}
                {{-- @if ($customer->photo)
                    <div class="mt-4">
                        <img src="{{ asset('storage/' . $customer->photo) }}" alt="Customer's Photo" class="w-24 h-24 rounded-full">
                    </div>
                @endif --}}
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit" class="bg-blue-500 text-white p-2 px-4 rounded hover:bg-blue-600">
                    Update Customer
                </button>
            </div>
        </form>
    </div>
</x-layout>
