<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-violet-900 leading-tight">
      {{ __('Category Management') }}
    </h2>
  </x-slot>

  <div class="py-12 bg-violet-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      <div class="mb-8 p-6 bg-white rounded-2xl shadow-lg border border-violet-200 text-center">
        <h1 class="text-3xl font-extrabold text-violet-700 mb-2">Designer Handbags Admin</h1>
        <p class="text-violet-600 text-sm">Manage your handbag categories with style and elegance</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- Add New Category -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-violet-200">
          <h3 class="text-xl font-semibold mb-6 text-violet-800">Add New Category</h3>

          @if ($errors->any())
          <div class="mb-4">
            <ul class="list-disc list-inside text-sm text-red-600">
              @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          @endif

          @if (session('success'))
          <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
          </div>
          @endif

          <form action="{{ route('admin.categories.store','categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
              <x-input-label for="name" :value="__('Category Name')" class="text-violet-700 font-medium" />
              <x-text-input id="name" class="block mt-1 w-full border-violet-300 focus:border-violet-500 focus:ring-violet-500 rounded-md shadow-sm" type="text" name="name" :value="old('name')" required autofocus />
            </div>

            <div class="flex justify-end">
              <x-primary-button class="bg-violet-600 hover:bg-violet-700 focus:ring-violet-500">
                {{ __('Save Category') }}
              </x-primary-button>
            </div>
          </form>
        </div>

        <!-- Existing Categories Table -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-violet-200 overflow-x-auto">
          <h3 class="text-xl font-semibold mb-6 text-violet-800">Existing Categories</h3>

          <table class="w-full min-w-[480px] border-collapse border border-violet-300 text-violet-900">
            <thead class="bg-violet-100">
              <tr>
                <th class="py-3 px-4 border border-violet-300 text-left font-semibold">Name</th>
                <th class="py-3 px-4 border border-violet-300 text-left font-semibold">Product Count</th>
                <th class="py-3 px-4 border border-violet-300 text-left font-semibold">Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($categories as $category)
              <tr class="hover:bg-violet-50 transition">
                <td class="py-3 px-4 border border-violet-300">{{ $category->name }}</td>
                <td class="py-3 px-4 border border-violet-300">{{ $category->products_count }}</td>
                <td class="py-3 px-4 border border-violet-300">
                  <form action="{{ route('admin.categories.destroy','categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure? This will not delete products.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-900 font-semibold">Delete</button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="3" class="py-4 px-4 border border-violet-300 text-center text-violet-600 italic">No categories found.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>

  <script>
    // Example JavaScript if needed for dynamic enhancements or alerts
    // You can extend this script section for further interactivity
  </script>
</x-app-layout>

