<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\Quotation;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public const STATUSES = ['planning', 'ongoing', 'on_hold', 'completed', 'cancelled'];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $projects = Project::with('client')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('project_name', 'like', "%{$q}%")
                      ->orWhere('project_code', 'like', "%{$q}%")
                      ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%{$q}%"));
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('projects.index', [
            'projects' => $projects,
            'q'        => $q,
            'status'   => $status,
            'statuses' => self::STATUSES,
        ]);
    }

    public function create(Request $request)
    {
        // Only approved quotations that don't have a project yet.
        $quotations = Quotation::with('client')
            ->where('status', 'approved')
            ->whereDoesntHave('project')
            ->orderByDesc('id')
            ->get();

        return view('projects.create', [
            'project'            => new Project(['status' => 'planning']),
            'quotations'         => $quotations,
            'selectedQuotationId' => $request->query('quotation_id'),
            'statuses'           => self::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'quotation_id'    => ['required', 'exists:quotations,id', 'unique:projects,quotation_id'],
            'project_name'    => ['required', 'string', 'max:255'],
            'start_date'      => ['nullable', 'date'],
            'target_end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status'          => ['required', Rule::in(self::STATUSES)],
            'description'     => ['nullable', 'string'],
            'copy_items'      => ['nullable', 'boolean'],
        ]);

        $project = DB::transaction(function () use ($data, $request) {
            $quotation = Quotation::with('items')->findOrFail($data['quotation_id']);

            $project = Project::create([
                'project_code'    => 'PRJ-' . now()->format('Y') . '-' . str_pad((string) ((int) Project::max('id') + 1), 4, '0', STR_PAD_LEFT),
                'project_name'    => $data['project_name'],
                'client_id'       => $quotation->client_id,
                'quotation_id'    => $quotation->id,
                'start_date'      => $data['start_date'] ?? null,
                'target_end_date' => $data['target_end_date'] ?? null,
                'contract_amount' => $quotation->total_amount,
                'status'          => $data['status'],
                'description'     => $data['description'] ?? null,
            ]);

            // Copy the quotation lines into project activities.
            if ($request->boolean('copy_items', true)) {
                foreach ($quotation->items as $item) {
                    ProjectActivity::create([
                        'project_id'        => $project->id,
                        'quotation_item_id' => $item->id,
                        'activity_name'     => $item->description,
                        'unit'              => $item->unit,
                        'contract_quantity' => $item->quantity,
                        'unit_rate'         => $item->unit_price,
                        'status'            => 'pending',
                    ]);
                }
            }

            return $project;
        });

        return redirect()->route('projects.show', $project)->with('success', 'Project created from quotation.');
    }

    public function show(Project $project)
    {
        $project->load(['client', 'quotation', 'activities']);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('projects.edit', ['project' => $project, 'statuses' => self::STATUSES]);
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'project_name'    => ['required', 'string', 'max:255'],
            'start_date'      => ['nullable', 'date'],
            'target_end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status'          => ['required', Rule::in(self::STATUSES)],
            'description'     => ['nullable', 'string'],
        ]);

        $project->update($data);

        return redirect()->route('projects.show', $project)->with('success', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        try {
            $project->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'This project has related records (e.g. billings or payments) and cannot be deleted.');
        }

        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }
}
