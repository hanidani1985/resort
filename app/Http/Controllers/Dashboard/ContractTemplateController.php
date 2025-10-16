<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ContractTemplate;
use App\Models\Service;
use App\Models\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ContractTemplateController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeManage();

        $templates = ContractTemplate::query()
            ->with(['site', 'service'])
            ->orderBy('name')
            ->paginate(15);

        return view('dashboard.contract_templates.index', compact('templates'));
    }

    public function create(): View
    {
        $this->authorizeManage();

        $sites = Site::orderBy('name')->get();
        $services = Service::with('site')->orderBy('name')->get();

        return view('dashboard.contract_templates.create', compact('sites', 'services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManage();

        $validated = $this->validateTemplate($request);

        ContractTemplate::create($validated);

        return Redirect::route('contract-templates.index')->with('status', 'Contract template created.');
    }

    public function edit(ContractTemplate $contractTemplate): View
    {
        $this->authorizeManage();

        $sites = Site::orderBy('name')->get();
        $services = Service::with('site')->orderBy('name')->get();

        return view('dashboard.contract_templates.edit', [
            'template' => $contractTemplate,
            'sites' => $sites,
            'services' => $services,
        ]);
    }

    public function update(Request $request, ContractTemplate $contractTemplate): RedirectResponse
    {
        $this->authorizeManage();

        $validated = $this->validateTemplate($request, $contractTemplate->id);

        $contractTemplate->update($validated);

        return Redirect::route('contract-templates.index')->with('status', 'Contract template updated.');
    }

    public function destroy(ContractTemplate $contractTemplate): RedirectResponse
    {
        $this->authorizeManage();

        $contractTemplate->delete();

        return Redirect::route('contract-templates.index')->with('status', 'Contract template removed.');
    }

    private function authorizeManage(): void
    {
        if (! Auth::user()->can('manage_contracts')) {
            abort(403);
        }
    }

    private function validateTemplate(Request $request, ?int $id = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'scope' => ['required', 'in:global,site,service'],
            'site_id' => ['nullable', 'exists:sites,id'],
            'service_id' => ['nullable', 'exists:services,id'],
            'body_md' => ['required', 'string'],
            'variables_json' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        if ($validated['scope'] === 'site') {
            $validated['service_id'] = null;
        } elseif ($validated['scope'] === 'service') {
            $validated['site_id'] = null;
        } else {
            $validated['site_id'] = null;
            $validated['service_id'] = null;
        }

        if (! empty($validated['variables_json'])) {
            $decoded = json_decode($validated['variables_json'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw ValidationException::withMessages([
                    'variables_json' => 'Variables must be valid JSON.',
                ]);
            }
            $validated['variables_json'] = $decoded;
        } else {
            $validated['variables_json'] = null;
        }

        if (! $id) {
            $validated['status'] = $validated['status'] ?? 'active';
        }

        return $validated;
    }
}
