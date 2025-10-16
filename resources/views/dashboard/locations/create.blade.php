<x-dashboard-layout>
    <x-slot name="title">Create location</x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'Locations' => 'locations.index', 'active' => 'Create']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <form action="{{ route('locations.store') }}" method="POST">
        @csrf
        @include('dashboard.locations.partials.form', ['location' => null])
    </form>

    <x-slot name="footer_extend">
        <script>
            window.locationGallery = {
                tempFiles: @json(old('gallery_images') ? json_decode(old('gallery_images'), true) : []),
                deleted: @json(old('deleted_images') ? json_decode(old('deleted_images'), true) : [])
            };
        </script>
        <script src="{{ asset('admin/resources/js/location-img-upload.js') }}"></script>
    </x-slot>
</x-dashboard-layout>
