<x-dashboard-layout>
    <x-slot name="title">Edit service</x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'Services' => 'services.index', 'active' => 'Edit']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <form action="{{ route('services.update', $service) }}" method="POST">
        @csrf
        @method('PUT')
        @include('dashboard.services.partials.form', ['service' => $service, 'locations' => $locations])
    </form>
</x-dashboard-layout>
