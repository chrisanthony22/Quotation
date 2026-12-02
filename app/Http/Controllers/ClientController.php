<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $clients = Client::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('company_name', 'like', "%{$q}%")
                      ->orWhere('client_code', 'like', "%{$q}%")
                      ->orWhere('contact_person', 'like', "%{$q}%");
                });
            })
            ->orderBy('company_name')
            ->paginate(15)
            ->withQueryString();

        return view('clients.index', compact('clients', 'q'));
    }

    public function create()
    {
        return view('clients.create', ['client' => new Client(['status' => 'active'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if (empty($data['client_code'])) {
            $data['client_code'] = 'CL-' . str_pad((string) ((int) Client::max('id') + 1), 4, '0', STR_PAD_LEFT);
        }

        $client = Client::create($data);

        return redirect()->route('clients.show', $client)->with('success', 'Client created.');
    }

    public function show(Client $client)
    {
        $client->load(['quotations' => fn ($q) => $q->latest(), 'projects' => fn ($q) => $q->latest()]);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate($this->rules($client));

        if (empty($data['client_code'])) {
            $data['client_code'] = $client->client_code;
        }

        $client->update($data);

        return redirect()->route('clients.show', $client)->with('success', 'Client updated.');
    }

    public function destroy(Client $client)
    {
        if ($client->quotations()->exists() || $client->projects()->exists()) {
            return back()->with('error', 'This client has quotations or projects and cannot be deleted. Set its status to inactive instead.');
        }

        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client deleted.');
    }

    private function rules(?Client $client = null): array
    {
        return [
            'client_code'    => ['nullable', 'string', 'max:50', Rule::unique('clients', 'client_code')->ignore($client?->id)],
            'company_name'   => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'email'          => ['nullable', 'email', 'max:255'],
            'phone'          => ['nullable', 'string', 'max:50'],
            'address'        => ['nullable', 'string'],
            'tax_number'     => ['nullable', 'string', 'max:100'],
            'status'         => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
