<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class QuotationController extends Controller
{
    public const STATUSES = ['draft', 'sent', 'approved', 'rejected'];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $quotations = Quotation::with('client')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('quotation_number', 'like', "%{$q}%")
                      ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%{$q}%"));
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('quotations.index', [
            'quotations' => $quotations,
            'q'          => $q,
            'status'     => $status,
            'statuses'   => self::STATUSES,
        ]);
    }

    public function create(Request $request)
    {
        $quotation = new Quotation([
            'quotation_date' => now(),
            'status'         => 'draft',
            'discount'       => 0,
            'tax_amount'     => 0,
            'client_id'      => $request->query('client_id'),
        ]);

        return view('quotations.create', $this->formData($quotation));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $quotation = DB::transaction(function () use ($data) {
            $quotation = new Quotation();
            $quotation->quotation_number = 'QT-' . now()->format('Y') . '-' . str_pad((string) ((int) Quotation::max('id') + 1), 4, '0', STR_PAD_LEFT);
            $quotation->created_by = $this->actingUserId();

            return $this->persist($quotation, $data);
        });

        return redirect()->route('quotations.show', $quotation)->with('success', 'Quotation created.');
    }

    public function show(Quotation $quotation)
    {
        $quotation->load(['client', 'items']);
        $project = $quotation->project()->first();

        return view('quotations.show', compact('quotation', 'project'));
    }

    public function edit(Quotation $quotation)
    {
        $quotation->load('items');

        return view('quotations.edit', $this->formData($quotation));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $data = $request->validate($this->rules());

        DB::transaction(fn () => $this->persist($quotation, $data));

        return redirect()->route('quotations.show', $quotation)->with('success', 'Quotation updated.');
    }

    public function destroy(Quotation $quotation)
    {
        if ($quotation->project()->exists()) {
            return back()->with('error', 'This quotation has a project and cannot be deleted.');
        }

        $quotation->delete(); // items are removed by the cascade

        return redirect()->route('quotations.index')->with('success', 'Quotation deleted.');
    }

    /** Saves header + items and recalculates totals on the server. */
    private function persist(Quotation $quotation, array $data): Quotation
    {
        $items = collect($data['items'])->map(function ($item) {
            $qty = (float) $item['quantity'];
            $price = (float) $item['unit_price'];

            return [
                'item_type'  => $item['item_type'],
                'description' => $item['description'],
                'unit'       => $item['unit'] ?? null,
                'quantity'   => $qty,
                'unit_price' => $price,
                'amount'     => round($qty * $price, 2),
            ];
        });

        $subtotal = round($items->sum('amount'), 2);
        $discount = round((float) ($data['discount'] ?? 0), 2);
        $tax = round((float) ($data['tax_amount'] ?? 0), 2);

        $quotation->fill([
            'client_id'        => $data['client_id'],
            'quotation_date'   => $data['quotation_date'],
            'valid_until'      => $data['valid_until'] ?? null,
            'status'           => $data['status'],
            'terms_conditions' => $data['terms_conditions'] ?? null,
            'remarks'          => $data['remarks'] ?? null,
            'subtotal'         => $subtotal,
            'discount'         => $discount,
            'tax_amount'       => $tax,
            'total_amount'     => max(0, round($subtotal - $discount + $tax, 2)),
        ])->save();

        $quotation->items()->delete();
        $quotation->items()->createMany($items->all());

        return $quotation;
    }

    private function formData(Quotation $quotation): array
    {
        return [
            'quotation' => $quotation,
            'clients'   => Client::where('status', 'active')->orderBy('company_name')->get(),
            'statuses'  => self::STATUSES,
        ];
    }

    private function rules(): array
    {
        return [
            'client_id'               => ['required', 'exists:clients,id'],
            'quotation_date'          => ['required', 'date'],
            'valid_until'             => ['nullable', 'date', 'after_or_equal:quotation_date'],
            'status'                  => ['required', Rule::in(self::STATUSES)],
            'discount'                => ['nullable', 'numeric', 'min:0'],
            'tax_amount'              => ['nullable', 'numeric', 'min:0'],
            'terms_conditions'        => ['nullable', 'string'],
            'remarks'                 => ['nullable', 'string'],
            'items'                   => ['required', 'array', 'min:1'],
            'items.*.item_type'       => ['required', Rule::in(['service', 'material'])],
            'items.*.description'     => ['required', 'string', 'max:255'],
            'items.*.unit'            => ['nullable', 'string', 'max:50'],
            'items.*.quantity'        => ['required', 'numeric', 'min:0'],
            'items.*.unit_price'      => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * created_by is a required FK to users. With no login, fall back to a
     * system user (created once, with a random unusable password).
     */
    private function actingUserId(): int
    {
        return auth()->id()
            ?? User::query()->value('id')
            ?? User::create([
                'name'     => 'System',
                'email'    => 'system@localhost',
                'password' => Hash::make(Str::random(40)),
            ])->id;
    }
}
