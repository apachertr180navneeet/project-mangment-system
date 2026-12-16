/* ==========================================================================
   GSG WebSoft ERP - Shared Module Helpers (Lookup, Pagination, Sorting)
   ========================================================================== */

(function (window) {
  'use strict';

  function clientName(db, clientId) {
    const c = db.clients.find(x => x.id === clientId);
    return c ? c.company : (clientId || '-');
  }

  function clientObj(db, clientId) {
    return db.clients.find(x => x.id === clientId) || null;
  }

  function projectName(db, projectId) {
    const p = db.projects.find(x => x.id === projectId);
    return p ? p.name : (projectId || '-');
  }

  function moduleName(db, moduleId) {
    const m = db.modules.find(x => x.id === moduleId);
    return m ? m.name : (moduleId || '-');
  }

  function employeeName(db, empId) {
    const e = db.employees.find(x => x.id === empId);
    return e ? e.name : (empId || '-');
  }

  function paginate(items, page, perPage) {
    const total = items.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    const current = Math.min(Math.max(1, page), totalPages);
    const start = (current - 1) * perPage;
    return {
      items: items.slice(start, start + perPage),
      current,
      totalPages,
      total
    };
  }

  function renderPagination(containerEl, pageInfo, onPageChange) {
    if (!containerEl) return;
    if (pageInfo.totalPages <= 1) {
      containerEl.innerHTML = `<span class="small text-muted">Showing ${pageInfo.total} record(s)</span>`;
      return;
    }
    let btns = '';
    for (let i = 1; i <= pageInfo.totalPages; i++) {
      btns += `<li class="page-item ${i === pageInfo.current ? 'active' : ''}">
        <button class="page-link" type="button" data-page="${i}">${i}</button>
      </li>`;
    }
    containerEl.innerHTML = `
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="small text-muted">Page ${pageInfo.current} of ${pageInfo.totalPages} (${pageInfo.total} records)</span>
        <ul class="pagination pagination-sm mb-0">${btns}</ul>
      </div>
    `;
    containerEl.querySelectorAll('button[data-page]').forEach(btn => {
      btn.addEventListener('click', () => onPageChange(Number(btn.getAttribute('data-page'))));
    });
  }

  function logAudit(db, action, module) {
    db.auditLogs.unshift({
      id: window.ERPData.nextId(db.auditLogs, 'AUD-', 2),
      timestamp: new Date().toISOString().slice(0, 16).replace('T', ' '),
      user: db.meta.currentUser,
      role: db.meta.currentRole,
      action,
      module
    });
  }

  window.ERPModules = {
    clientName,
    clientObj,
    projectName,
    moduleName,
    employeeName,
    paginate,
    renderPagination,
    logAudit
  };
})(window);
