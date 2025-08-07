<x-card heading="Profil Siswa">
    <div class="bg-white p-8 rounded-lg shadow text-center">
        <img src="{{ $student['foto'] }}" class="w-32 h-32 rounded-full mx-auto mb-4" />
        <p class="text-sm text-gray-500">{{ '@' . $student['username'] }}</p>
        <h1 class="text-2xl font-bold mt-2">{{ $student['nama'] }}</h1>
        <p class="text-gray-600 mt-1">{{ $student['kelas'] }} | {{ $student['hobi'] }}</p>
        <p class="mt-4">{{ $student['deskripsi'] }}</p>

        <div class="flex justify-center gap-4 mt-6">
            <x-button>Edit Profile</x-button>
            <x-button>Delete</x-button>
        </div>
    </div>
</x-card>