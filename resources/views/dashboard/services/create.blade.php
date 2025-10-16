<x-dashboard-layout>
    <x-slot name="title">Create service</x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'Services' => 'services.index', 'active' => 'Create']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <form action="{{ route('services.store') }}" method="POST">
        @csrf
        @include('dashboard.services.partials.form', ['service' => null, 'locations' => $locations])
    </form>
</x-dashboard-layout>
