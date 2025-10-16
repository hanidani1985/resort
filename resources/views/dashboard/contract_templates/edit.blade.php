<x-dashboard-layout>
    <x-slot name="title">Edit contract template</x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'Contract templates' => 'contract-templates.index', 'active' => 'Edit']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <form action="{{ route('contract-templates.update', $template) }}" method="POST">
        @csrf
        @method('PUT')
        @include('dashboard.contract_templates.partials.form', ['template' => $template])
        <div class="mt-3 text-right">
            <a href="{{ route('contract-templates.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-theme">Update template</button>
        </div>
    </form>
</x-dashboard-layout>
