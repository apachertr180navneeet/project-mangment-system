@php use App\Support\ErpHelper; @endphp
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="financialReportTable">
        <thead>
            <tr>
                <th>Project</th>
                <th>Client</th>
                <th class="text-end">Approved Value</th>
                <th class="text-end">Received</th>
                <th class="text-end">Outstanding</th>
                <th class="text-end">Expenses</th>
                <th class="text-end">Net Cashflow</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $row)
                @php $p = $row['project']; $f = $row['fin']; @endphp
                <tr>
                    <td>
                        <a href="{{ route('projects.show', $p) }}" class="fw-semibold text-dark text-decoration-none">{{ $p->name }}</a>
                        <div class="text-muted font-monospace" style="font-size: 11px;">{{ $p->code }}</div>
                    </td>
                    <td class="text-secondary">{{ $p->client->company ?? ($p->client->name ?? '—') }}</td>
                    <td class="text-end fw-medium">{{ ErpHelper::inr($f['total_amount']) }}</td>
                    <td class="text-end text-success fw-medium">{{ ErpHelper::inr($f['confirmed_payments']) }}</td>
                    <td class="text-end text-warning fw-medium">{{ ErpHelper::inr($f['remaining_balance']) }}</td>
                    <td class="text-end text-danger fw-medium">{{ ErpHelper::inr($f['total_expenses']) }}</td>
                    <td class="text-end fw-bold {{ $f['profit'] >= 0 ? 'text-primary' : 'text-danger' }}">{{ ErpHelper::inr($f['profit']) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-0 border-0">
                        <div class="erp-empty-state py-5 text-center">
                            <div class="erp-empty-icon mx-auto mb-3 bg-soft-primary text-primary">
                                <i data-lucide="indian-rupee" style="width: 24px; height: 24px;"></i>
                            </div>
                            <h6 class="fw-semibold text-dark mb-1">No financial records found</h6>
                            <p class="text-muted small mb-0">Add projects, payments, or expenses to see project-wise profitability.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($projects->isNotEmpty())
            <tfoot class="bg-light fw-bold">
                <tr>
                    <td colspan="2" class="text-dark">Filtered Totals ({{ $projects->count() }} Projects)</td>
                    <td class="text-end">{{ ErpHelper::inr($projects->sum(fn($r) => $r['fin']['total_amount'])) }}</td>
                    <td class="text-end text-success">{{ ErpHelper::inr($projects->sum(fn($r) => $r['fin']['confirmed_payments'])) }}</td>
                    <td class="text-end text-warning">{{ ErpHelper::inr($projects->sum(fn($r) => $r['fin']['remaining_balance'])) }}</td>
                    <td class="text-end text-danger">{{ ErpHelper::inr($projects->sum(fn($r) => $r['fin']['total_expenses'])) }}</td>
                    <td class="text-end text-primary">{{ ErpHelper::inr($projects->sum(fn($r) => $r['fin']['profit'])) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
</div>
