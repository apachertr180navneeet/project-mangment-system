@php use App\Support\ErpHelper; @endphp
<div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="projectsReportTable">
        <thead>
            <tr>
                <th>Project</th>
                <th>Client</th>
                <th>Milestones</th>
                <th>Tasks (Done / Total)</th>
                <th style="width: 180px;">Overall Progress</th>
                <th>Delivery Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $p)
                @php
                    $done = $p->tasks->whereIn('status', ['Done', 'Completed'])->count();
                    $tot = $p->tasks->count();
                    $msDone = $p->milestones->where('status', 'Completed')->count();
                    $msTot = $p->milestones->count();
                @endphp
                <tr>
                    <td>
                        <a href="{{ route('projects.show', $p) }}" class="fw-semibold text-dark text-decoration-none">{{ $p->name }}</a>
                        <div class="text-muted font-monospace" style="font-size: 11px;">{{ $p->code }}</div>
                    </td>
                    <td class="text-secondary">{{ $p->client->company ?? ($p->client->name ?? '—') }}</td>
                    <td class="text-secondary small">{{ $msDone }} / {{ $msTot }}</td>
                    <td class="text-secondary small">{{ $done }} / {{ $tot }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height: 6px;">
                                <div class="progress-bar {{ $p->progress >= 100 ? 'bg-success' : 'bg-primary' }}" style="width: {{ $p->progress }}%;"></div>
                            </div>
                            <span class="small fw-semibold text-dark" style="min-width: 36px;">{{ $p->progress }}%</span>
                        </div>
                    </td>
                    <td class="text-muted small">{{ $p->delivery_date ?: '—' }}</td>
                    <td>{!! ErpHelper::badge($p->status) !!}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-0 border-0">
                        <div class="erp-empty-state py-5 text-center">
                            <div class="erp-empty-icon mx-auto mb-3 bg-soft-primary text-primary">
                                <i data-lucide="folder-kanban" style="width: 24px; height: 24px;"></i>
                            </div>
                            <h6 class="fw-semibold text-dark mb-1">No matching projects</h6>
                            <p class="text-muted small mb-0">Try adjusting your search or status filter.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
