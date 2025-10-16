<x-dashboard-layout>
    <x-slot name="title">Create contract template</x-slot>
    @php $navItems = json_encode(['Home' => 'dashboard', 'Contract templates' => 'contract-templates.index', 'active' => 'Create']); @endphp
    <x-dashboard-breadcumb :navItems="$navItems" />

    <form action="{{ route('contract-templates.store') }}" method="POST">
        @csrf
        @include('dashboard.contract_templates.partials.form', ['template' => new \App\Models\ContractTemplate])
        <div class="mt-3 text-right">
            <a href="{{ route('contract-templates.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-theme">Save template</button>
        </div>
    </form>
</x-dashboard-layout>
