<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">{{ $title }}</h4>
        <p class="text-muted small mb-0">{{ $subtitle }}</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2 no-print">
        <div class="btn-group btn-group-sm bg-white border rounded-3 p-1" role="group">
            <a href="{{ route('reports.business') }}" class="btn btn-sm {{ request()->routeIs('reports.business') ? 'btn-primary rounded-2' : 'btn-light border-0 text-secondary' }}">
                <i data-lucide="trending-up" style="width: 14px; height: 14px;" class="me-1"></i>Business &amp; Sales
            </a>
            <a href="{{ route('reports.projects') }}" class="btn btn-sm {{ request()->routeIs('reports.projects') ? 'btn-primary rounded-2' : 'btn-light border-0 text-secondary' }}">
                <i data-lucide="folder-kanban" style="width: 14px; height: 14px;" class="me-1"></i>Project Delivery
            </a>
            <a href="{{ route('reports.financial') }}" class="btn btn-sm {{ request()->routeIs('reports.financial') ? 'btn-primary rounded-2' : 'btn-light border-0 text-secondary' }}">
                <i data-lucide="indian-rupee" style="width: 14px; height: 14px;" class="me-1"></i>Financial P&amp;L
            </a>
        </div>
        @if(!empty($csvTableId))
            <button type="button" onclick="exportReportCsv('{{ $csvTableId }}', '{{ $csvFilename ?? 'report.csv' }}')" class="btn btn-light border btn-sm d-inline-flex align-items-center gap-1">
                <i data-lucide="download" style="width: 14px; height: 14px;"></i>
                <span>Export CSV</span>
            </button>
        @endif
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
            <i data-lucide="printer" style="width: 14px; height: 14px;"></i>
            <span>Print / PDF</span>
        </button>
    </div>
</div>
