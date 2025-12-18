<x-layout>
    <div class="container mx-auto py-10 px-10">
        <div class="flex justify-between items-center">
            <h2 class="text-3xl font-semibold text-gray-800 mb-6">Customer List</h2>
            <a href="/customers/create" class="bg-purple-600 py-2 px-4 rounded text-white">+ Create Customer</a>
        </div>

        <!-- Table Section -->
        <table class="min-w-full bg-white border border-gray-200 rounded-lg ">
            <thead>
                <tr class="bg-gray-200 text-black">
                    <th class="py-3 px-4 text-left">Customer ID</th>
                    <th class="py-3 px-4 text-left">Full Name</th>
                    <th class="py-3 px-4 text-left">Photo</th>
                    <th class="py-3 px-4 text-left">Email</th>
                    <th class="py-3 px-4 text-left">Phone</th>
                    <th class="py-3 px-4 text-left">Address</th>
                    <th class="py-3 px-4 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($customers as $customer)
                    <tr class="border-b">
                        <td class="py-3 px-4">#0-{{ $customer->id }}</td>
                        <td class="py-3 px-4">{{ $customer->full_name }}</td>
                        <td class="py-3 px-4">
                            <img src="{{ asset('storage/photo/customer') }}/{{ $customer->photo }}" alt="John's Photo" class="rounded-full w-12 h-12 object-cover">
                        </td>
                        <td class="py-3 px-4">{{ $customer->email }}</td>
                        <td class="py-3 px-4">{{ $customer->phone }}</td>
                        <td class="py-3 px-4">{{ $customer->address }}</td>
                        <td class="py-3 px-4 flex items-center">
                            <a href="{{ URL('customers/edit', $customer->id) }}"><button
                                    class="text-blue-500 hover:text-blue-700">Edit</button></a>

                            <form action="{{ URL('customers/delete', $customer->id) }}" method="POST">
                                @csrf
                                @method('delete')
                                <button class="text-red-500 hover:text-red-700 ml-3" type="submit"
                                    onclick="confirm('Are you Sure to delete {{ $customer->full_name }}')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach


            </tbody>
        </table>
        <div class="my-5 px-6">
            {{ $customers->links() }}
        </div>

    </div>
</x-layout>
