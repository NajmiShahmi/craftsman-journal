<?php

namespace App\Http\Controllers;

use App\Models\ChildReport;
use App\Models\Report;
use App\Models\UsageReport;
use App\Services\ReportBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/*
 * Module 3: Reporting
 *   Create  -> create(), store()     request and save a report
 *   Read    -> index(), show()       list reports, open one report
 *   Update  -> edit(), update()      change status Active / Archived (Administrator only)
 *   Delete  -> destroy()             remove a report (Administrator only)
 *
 * Report figures are never edited (BR-R11). For newer figures, create a new report.
 */
class ReportController extends Controller
{
    public function __construct(private ReportBuilder $builder) {}

    /** READ: list reports, newest first, with filters. */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Report::visibleTo($user)
            ->with(['requester', 'childReport'])
            ->orderByDesc('rpGeneratedDateTime');

        if (in_array($request->query('type'), Report::TYPES, true)) {
            $query->where('rpType', $request->query('type'));
        }
        if (in_array($request->query('status'), Report::STATUSES, true)) {
            $query->where('rpStatus', $request->query('status'));
        }
        if ($request->filled('child')) {
            $query->whereHas('childReport', fn ($q) => $q->where('cID', $request->integer('child')));
        }

        $reports = $query->paginate(10)->withQueryString();

        $visible = Report::visibleTo($user);
        $stats = [
            'total' => (clone $visible)->count(),
            'active' => (clone $visible)->where('rpStatus', 'Active')->count(),
            'archived' => (clone $visible)->where('rpStatus', 'Archived')->count(),
            'month' => (clone $visible)->where('rpGeneratedDateTime', '>=', now()->startOfMonth())->count(),
        ];

        return view('reports.index', [
            'reports' => $reports,
            'stats' => $stats,
            'children' => $this->allowedChildren($user),
            'isAdmin' => Report::isAdmin($user),
        ]);
    }

    /** CREATE: show the request form. */
    public function create(Request $request)
    {
        $user = $request->user();

        return view('reports.create', [
            'types' => Report::typesFor($user),
            'children' => $this->allowedChildren($user),
            'hasChildren' => $this->builder->hasChildren(),
        ]);
    }

    /** CREATE: validate, work out the figures and save the report. */
    public function store(Request $request)
    {
        $user = $request->user();
        $allowedTypes = Report::typesFor($user);
        abort_if(empty($allowedTypes), 403, 'Your role cannot request reports.');

        $data = $request->validate([
            'rpType' => ['required', Rule::in($allowedTypes)],
            'cID' => [
                Rule::requiredIf($request->input('rpType') !== Report::TYPE_USAGE),
                'nullable',
                Rule::in($this->allowedChildren($user)->pluck('cID')->map(fn ($id) => (string) $id)->all()),
            ],
            'rpPeriodStart' => ['required', 'date', 'before_or_equal:today'],
            'rpPeriodEnd' => ['required', 'date', 'after_or_equal:rpPeriodStart', 'before_or_equal:today'],
        ], [
            'cID.required' => 'Please choose a child for this report.',
            'cID.in' => 'You cannot request a report for this child.',
        ]);

        $from = $data['rpPeriodStart'];
        $to = $data['rpPeriodEnd'];

        $report = DB::transaction(function () use ($data, $user, $from, $to) {
            $report = Report::create([
                'uID' => $user->id,
                'rpType' => $data['rpType'],
                'rpPeriodStart' => $from,
                'rpPeriodEnd' => $to,
                'rpGeneratedDateTime' => now(),
                'rpStatus' => 'Active',
            ]);

            if ($data['rpType'] === Report::TYPE_USAGE) {
                UsageReport::create(['rpID' => $report->rpID] + $this->builder->usageFigures($from, $to));
            } else {
                ChildReport::create(['rpID' => $report->rpID] + $this->builder->childFigures((int) $data['cID'], $from, $to));
            }

            return $report;
        });

        return redirect()->route('reports.show', $report)
            ->with('success', $report->rpType.' created.');
    }

    /** READ: open one report with all its figures. */
    public function show(Request $request, Report $report)
    {
        $this->authorizeView($request, $report);
        $report->load(['requester', 'childReport', 'usageReport']);

        return view('reports.show', [
            'report' => $report,
            'isAdmin' => Report::isAdmin($request->user()),
        ]);
    }

    /** UPDATE: form to change the status (Administrator only). */
    public function edit(Request $request, Report $report)
    {
        $this->authorizeAdmin($request);
        $report->load(['requester', 'childReport']);

        return view('reports.edit', ['report' => $report, 'statuses' => Report::STATUSES]);
    }

    /** UPDATE: save the new status (Administrator only). */
    public function update(Request $request, Report $report)
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'rpStatus' => ['required', Rule::in(Report::STATUSES)],
        ]);

        $report->update($data);

        return redirect()->route('reports.show', $report)
            ->with('success', 'Report status changed to '.$data['rpStatus'].'.');
    }

    /** DELETE: remove the report (Administrator only). Its child or usage figures are removed with it. */
    public function destroy(Request $request, Report $report)
    {
        $this->authorizeAdmin($request);

        DB::transaction(function () use ($report) {
            $report->childReport()->delete();
            $report->usageReport()->delete();
            $report->delete();
        });

        return redirect()->route('reports.index')
            ->with('success', 'Report #'.$report->rpID.' deleted.');
    }

    /** BR-R03 and BR-R04: which children this user may pick. */
    private function allowedChildren($user)
    {
        return $this->builder->childrenFor(Report::roleOf($user), (int) $user->id);
    }

    /** BR-R13 */
    private function authorizeView(Request $request, Report $report): void
    {
        $user = $request->user();
        abort_unless(Report::isAdmin($user) || $report->uID === (int) $user->id, 403, 'You can only view your own reports.');
    }

    /** BR-R14 */
    private function authorizeAdmin(Request $request): void
    {
        abort_unless(Report::isAdmin($request->user()), 403, 'Only the Administrator can change or delete reports.');
    }
}
