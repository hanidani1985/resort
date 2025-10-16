<x-dashboard-layout>
    <x-slot name="title">Edit location</x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'Locations' => 'locations.index', 'active' => 'Edit']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <form action="{{ route('locations.update', $location) }}" method="POST">
        @csrf
        @method('PUT')
        @include('dashboard.locations.partials.form', ['location' => $location])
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
