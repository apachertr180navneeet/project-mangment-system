/* ==========================================================================
   GSG WebSoft ERP - Shared Application Shell, Navigation & UI Helpers
   ========================================================================== */

(function (window) {
  'use strict';

  const SIDEBAR_MENU = [
    { section: 'DASHBOARD' },
    { id: 'dashboard', label: 'Dashboard', icon: 'bi-speedometer2', href: 'index.html' },
    { id: 'sitemap', label: 'All Pages Index', icon: 'bi-grid-3x3-gap', href: 'pages/dashboard/sitemap.html' },

    { section: 'CRM & SALES' },
    { id: 'leads', label: 'Leads', icon: 'bi-person-lines-fill', href: 'pages/crm/leads.html' },
    { id: 'lead-followups', label: 'Lead Follow-ups', icon: 'bi-calendar-check', href: 'pages/crm/lead-followups.html' },
    { id: 'clients', label: 'Clients', icon: 'bi-buildings', href: 'pages/clients/clients.html' },
    { id: 'quotations', label: 'Quotations', icon: 'bi-file-earmark-text', href: 'pages/quotations/quotations.html' },
    { id: 'packages', label: 'Packages', icon: 'bi-box-seam', href: 'pages/packages/packages.html' },

    { section: 'PROJECT MANAGEMENT' },
    { id: 'projects', label: 'Projects', icon: 'bi-kanban', href: 'pages/projects/projects.html' },
    { id: 'modules', label: 'Project Modules', icon: 'bi-layers', href: 'pages/modules/modules.html' },
    { id: 'tasks', label: 'Tasks', icon: 'bi-check2-square', href: 'pages/tasks/tasks.html' },
    { id: 'milestones', label: 'Milestones', icon: 'bi-flag', href: 'pages/projects/milestones.html' },
    { id: 'timeline', label: 'Project Timeline', icon: 'bi-clock-history', href: 'pages/projects/project-timeline.html' },

    { section: 'TEAM MANAGEMENT' },
    { id: 'employees', label: 'Employees', icon: 'bi-people', href: 'pages/employees/employees.html' },
    { id: 'departments', label: 'Departments', icon: 'bi-diagram-3', href: 'pages/employees/departments.html' },
    { id: 'attendance', label: 'Attendance', icon: 'bi-fingerprint', href: 'pages/attendance/attendance.html' },
    { id: 'leaves', label: 'Leave Management', icon: 'bi-calendar-x', href: 'pages/attendance/leaves.html' },
    { id: 'work-reports', label: 'Work Reports', icon: 'bi-journal-text', href: 'pages/employees/work-reports.html' },

    { section: 'FINANCE' },
    { id: 'payments', label: 'Payments', icon: 'bi-currency-rupee', href: 'pages/finance/payments.html' },
    { id: 'outstanding', label: 'Outstanding Payments', icon: 'bi-exclamation-circle', href: 'pages/finance/outstanding.html' },
    { id: 'invoices', label: 'Invoices', icon: 'bi-receipt', href: 'pages/invoices/invoices.html' },
    { id: 'expenses', label: 'Expenses', icon: 'bi-wallet2', href: 'pages/expenses/expenses.html' },

    { section: 'COMMUNICATION' },
    { id: 'whatsapp', label: 'WhatsApp Messages', icon: 'bi-whatsapp', href: 'pages/whatsapp/whatsapp.html' },
    { id: 'templates', label: 'Message Templates', icon: 'bi-chat-square-text', href: 'pages/whatsapp/templates.html' },
    { id: 'reminders', label: 'Reminders', icon: 'bi-alarm', href: 'pages/reminders/reminders.html' },
    { id: 'notifications', label: 'Notifications', icon: 'bi-bell', href: 'pages/reminders/notifications.html' },

    { section: 'REPORTS' },
    { id: 'business-reports', label: 'Business Reports', icon: 'bi-graph-up-arrow', href: 'pages/reports/business-reports.html' },
    { id: 'project-reports', label: 'Project Reports', icon: 'bi-bar-chart-line', href: 'pages/reports/project-reports.html' },
    { id: 'financial-reports', label: 'Financial Reports', icon: 'bi-pie-chart', href: 'pages/reports/financial-reports.html' },
    { id: 'employee-reports', label: 'Employee Reports', icon: 'bi-person-workspace', href: 'pages/reports/employee-reports.html' },

    { section: 'CLIENT PORTAL' },
    { id: 'cp-dashboard', label: 'Client Dashboard', icon: 'bi-house-door', href: 'pages/client-portal/dashboard.html' },
    { id: 'cp-projects', label: 'My Projects', icon: 'bi-folder2-open', href: 'pages/client-portal/projects.html' },
    { id: 'cp-quotations', label: 'Quotations', icon: 'bi-file-earmark-check', href: 'pages/client-portal/quotations.html' },
    { id: 'cp-invoices', label: 'Invoices', icon: 'bi-receipt-cutoff', href: 'pages/client-portal/invoices.html' },
    { id: 'cp-payments', label: 'Payments', icon: 'bi-credit-card', href: 'pages/client-portal/payments.html' },
    { id: 'cp-feedback', label: 'Feedback', icon: 'bi-chat-heart', href: 'pages/client-portal/feedback.html' }
  ];

  const CLIENT_PORTAL_MENU = [
    { section: 'CLIENT PORTAL' },
    { id: 'cp-dashboard', label: 'Client Dashboard', icon: 'bi-house-door', href: 'pages/client-portal/dashboard.html' },
    { id: 'cp-projects', label: 'My Projects', icon: 'bi-folder2-open', href: 'pages/client-portal/projects.html' },
    { id: 'cp-quotations', label: 'Quotations', icon: 'bi-file-earmark-check', href: 'pages/client-portal/quotations.html' },
    { id: 'cp-invoices', label: 'Invoices', icon: 'bi-receipt-cutoff', href: 'pages/client-portal/invoices.html' },
    { id: 'cp-payments', label: 'Payment History', icon: 'bi-credit-card', href: 'pages/client-portal/payments.html' },
    { id: 'cp-feedback', label: 'Feedback & Messages', icon: 'bi-chat-heart', href: 'pages/client-portal/feedback.html' },
    { section: 'SWITCH VIEW' },
    { id: 'dashboard', label: 'Back to ERP Admin', icon: 'bi-arrow-left-circle', href: 'index.html' }
  ];

  function getBase() {
    return document.body.getAttribute('data-base') || '.';
  }

  function resolveUrl(relPath) {
    const base = getBase().replace(/\/$/, '');
    return base + '/' + relPath.replace(/^\//, '');
  }

  function statusBadge(status) {
    const map = {
      'New': 'bg-soft-info',
      'Contacted': 'bg-soft-primary',
      'Follow-up': 'bg-soft-warning',
      'Quotation Sent': 'bg-soft-primary',
      'Converted': 'bg-soft-success',
      'Lost': 'bg-soft-danger',
      'Active': 'bg-soft-success',
      'Inactive': 'bg-soft-secondary',
      'Draft': 'bg-soft-secondary',
      'Sent': 'bg-soft-info',
      'Approved': 'bg-soft-success',
      'Rejected': 'bg-soft-danger',
      'Planning': 'bg-soft-info',
      'In Progress': 'bg-soft-primary',
      'Testing': 'bg-soft-warning',
      'Client Review': 'bg-soft-info',
      'On Hold': 'bg-soft-warning',
      'Completed': 'bg-soft-success',
      'Delivered': 'bg-soft-success',
      'Cancelled': 'bg-soft-danger',
      'To Do': 'bg-soft-secondary',
      'Review': 'bg-soft-info',
      'Done': 'bg-soft-success',
      'Present': 'bg-soft-success',
      'Late': 'bg-soft-warning',
      'Half Day': 'bg-soft-info',
      'Absent': 'bg-soft-danger',
      'Pending': 'bg-soft-warning',
      'Confirmed': 'bg-soft-success',
      'Paid': 'bg-soft-success',
      'Partially Paid': 'bg-soft-warning',
      'Unpaid': 'bg-soft-danger',
      'Delayed': 'bg-soft-danger',
      'Critical': 'bg-soft-danger',
      'High': 'bg-soft-warning',
      'Medium': 'bg-soft-primary',
      'Low': 'bg-soft-secondary'
    };
    const cls = map[status] || 'bg-soft-secondary';
    return `<span class="badge-status ${cls}">${escapeHtml(status || '-')}</span>`;
  }

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function toast(message, icon) {
    if (window.Swal) {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: icon || 'success',
        title: message,
        showConfirmButton: false,
        timer: 2600,
        timerProgressBar: true
      });
    } else {
      alert(message);
    }
  }

  function confirmDelete(title, text, onConfirm) {
    if (window.Swal) {
      Swal.fire({
        title: title || 'Are you sure?',
        text: text || 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#DC2626',
        cancelButtonColor: '#64748B',
        confirmButtonText: 'Yes, delete it'
      }).then((res) => {
        if (res.isConfirmed && typeof onConfirm === 'function') {
          onConfirm();
        }
      });
    } else if (confirm(text || 'Are you sure?')) {
      onConfirm();
    }
  }

  function getQueryParam(key) {
    const params = new URLSearchParams(window.location.search);
    return params.get(key);
  }

  function buildWhatsAppUrl(phone, message) {
    const digits = String(phone || '').replace(/\D/g, '');
    const normalized = digits.length === 10 ? '91' + digits : digits;
    return `https://wa.me/${normalized}?text=${encodeURIComponent(message || '')}`;
  }

  function renderShell() {
    const db = window.ERPData.loadDB();
    const pageId = document.body.getAttribute('data-page') || 'dashboard';
    const pageTitle = document.body.getAttribute('data-title') || 'Dashboard';
    const breadcrumb = document.body.getAttribute('data-breadcrumb') || pageTitle;
    const isPortal = document.body.getAttribute('data-portal') === 'client';

    const menu = isPortal ? CLIENT_PORTAL_MENU : SIDEBAR_MENU;
    const navHtml = menu.map(item => {
      if (item.section) {
        return `<div class="erp-nav-section">${item.section}</div>`;
      }
      const active = item.id === pageId ? 'active' : '';
      return `<a href="${resolveUrl(item.href)}" class="erp-nav-link ${active}" title="${item.label}">
        <i class="bi ${item.icon}"></i>
        <span>${item.label}</span>
      </a>`;
    }).join('');

    const unreadCount = db.notifications.filter(n => n.unread).length;
    const notifHtml = db.notifications.slice(0, 5).map(n => `
      <a href="${resolveUrl('pages/reminders/notifications.html')}" class="dropdown-item py-2 border-bottom text-wrap">
        <div class="d-flex justify-content-between align-items-center">
          <strong class="small">${escapeHtml(n.title)}</strong>
          <span class="text-muted" style="font-size:0.7rem;">${escapeHtml(n.time)}</span>
        </div>
        <div class="text-muted small">${escapeHtml(n.text)}</div>
      </a>
    `).join('');

    const rolesOptions = db.roles.map(r => `<option value="${r.name}" ${db.meta.currentRole === r.name ? 'selected' : ''}>${r.name}</option>`).join('');

    const clientSwitcherHtml = isPortal ? `
      <select id="erpClientSwitcher" class="form-select form-select-sm" style="width:auto;max-width:200px;" title="Switch Demo Client">
        ${db.clients.map(c => `<option value="${c.id}" ${db.meta.currentClientId === c.id ? 'selected' : ''}>${escapeHtml(c.company)}</option>`).join('')}
      </select>
    ` : '';

    const mainContentEl = document.getElementById('erp-page-content');
    const existingHtml = mainContentEl ? mainContentEl.innerHTML : '';

    const shellHtml = `
      <div class="erp-sidebar-backdrop" id="erpSidebarBackdrop"></div>
      <div class="erp-wrapper">
        <aside class="erp-sidebar" id="erpSidebar">
          <a href="${resolveUrl(isPortal ? 'pages/client-portal/dashboard.html' : 'index.html')}" class="erp-sidebar-brand">
            <div class="erp-brand-logo">G</div>
            <div class="erp-brand-text">
              <div class="erp-brand-title">GSG WebSoft</div>
              <div class="erp-brand-sub">${isPortal ? 'Client Portal' : 'CRM & Project ERP'}</div>
            </div>
          </a>
          <nav class="erp-sidebar-nav">${navHtml}</nav>
        </aside>

        <div class="erp-main">
          <header class="erp-topbar no-print">
            <div class="erp-topbar-left">
              <button class="btn btn-sm btn-outline-secondary" id="erpSidebarToggle" type="button" title="Toggle Sidebar">
                <i class="bi bi-list fs-5"></i>
              </button>
              <h1 class="erp-page-title">${escapeHtml(pageTitle)}</h1>
            </div>

            <div class="erp-topbar-search">
              <i class="bi bi-search"></i>
              <input type="text" class="form-control form-control-sm" id="erpGlobalSearch" placeholder="Search leads, clients, projects..." autocomplete="off">
              <div class="erp-search-results" id="erpGlobalSearchResults"></div>
            </div>

            <div class="erp-topbar-right">
              ${clientSwitcherHtml}
              <div class="d-none d-md-flex align-items-center gap-2">
                <span class="erp-role-badge"><i class="bi bi-shield-check me-1"></i>${escapeHtml(db.meta.currentRole)}</span>
              </div>

              <div class="dropdown">
                <button class="btn btn-sm btn-light border position-relative" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                  <i class="bi bi-bell"></i>
                  ${unreadCount > 0 ? `<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.65rem;">${unreadCount}</span>` : ''}
                </button>
                <div class="dropdown-menu dropdown-menu-end shadow-sm p-0" style="width:310px;">
                  <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center bg-light">
                    <strong class="small">Notifications</strong>
                    <a href="${resolveUrl('pages/reminders/notifications.html')}" class="small">View All</a>
                  </div>
                  ${notifHtml}
                </div>
              </div>

              <div class="dropdown">
                <button class="btn btn-sm btn-light border d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                  <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:24px;height:24px;font-size:0.75rem;font-weight:700;">
                    ${escapeHtml(db.meta.currentUser.charAt(0))}
                  </span>
                  <span class="d-none d-sm-inline small fw-semibold">${escapeHtml(db.meta.currentUser)}</span>
                  <i class="bi bi-chevron-down small"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end shadow-sm p-2" style="width:240px;">
                  <div class="px-2 py-1 border-bottom mb-2">
                    <div class="fw-bold small">${escapeHtml(db.meta.currentUser)}</div>
                    <div class="text-muted" style="font-size:0.72rem;">${escapeHtml(db.meta.companyName)}</div>
                  </div>
                  <div class="px-2 mb-2">
                    <label class="form-label small fw-semibold mb-1">Switch Demo Role</label>
                    <select class="form-select form-select-sm" id="erpRoleSwitcher">${rolesOptions}</select>
                  </div>
                  <a class="dropdown-item rounded small" href="${resolveUrl('pages/client-portal/dashboard.html')}"><i class="bi bi-person-badge me-2"></i>Client Portal Demo</a>
                  <a class="dropdown-item rounded small" href="${resolveUrl('pages/dashboard/sitemap.html')}"><i class="bi bi-grid-3x3-gap me-2"></i>Prototype Page Index</a>
                  <div class="dropdown-divider"></div>
                  <button class="dropdown-item rounded small text-danger" id="erpResetDemoBtn" type="button"><i class="bi bi-arrow-counterclockwise me-2"></i>Reset Demo Data</button>
                </div>
              </div>
            </div>
          </header>

          <div class="erp-breadcrumb-bar no-print">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="${resolveUrl('index.html')}">Home</a></li>
                ${breadcrumb.split('/').map((b, i, arr) =>
                  i === arr.length - 1
                    ? `<li class="breadcrumb-item active" aria-current="page">${escapeHtml(b.trim())}</li>`
                    : `<li class="breadcrumb-item">${escapeHtml(b.trim())}</li>`
                ).join('')}
              </ol>
            </nav>
            <div class="small text-muted">
              <i class="bi bi-calendar3 me-1"></i>FY 2026-27 &bull; INR (₹)
            </div>
          </div>

          <main class="erp-content" id="erpMainContent">${existingHtml}</main>

          <footer class="erp-footer no-print">
            <span>&copy; 2026 <strong>GSG WebSoft Solutions</strong> &bull; Enterprise CRM &amp; Project Management ERP Prototype</span>
            <span><a href="${resolveUrl('pages/dashboard/sitemap.html')}">All Modules Index</a> &bull; LocalStorage Persistence Active</span>
          </footer>
        </div>
      </div>
    `;

    document.body.innerHTML = shellHtml;
    bindShellEvents();
  }

  function bindShellEvents() {
    const toggleBtn = document.getElementById('erpSidebarToggle');
    const backdrop = document.getElementById('erpSidebarBackdrop');

    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        if (window.innerWidth < 992) {
          document.body.classList.toggle('sidebar-mobile-open');
        } else {
          document.body.classList.toggle('sidebar-collapsed');
        }
      });
    }

    if (backdrop) {
      backdrop.addEventListener('click', () => {
        document.body.classList.remove('sidebar-mobile-open');
      });
    }

    const roleSwitcher = document.getElementById('erpRoleSwitcher');
    if (roleSwitcher) {
      roleSwitcher.addEventListener('change', (e) => {
        const db = window.ERPData.loadDB();
        db.meta.currentRole = e.target.value;
        window.ERPData.saveDB(db);
        toast(`Switched role to ${e.target.value}`, 'info');
        setTimeout(() => {
          if (e.target.value === 'Client') {
            window.location.href = resolveUrl('pages/client-portal/dashboard.html');
          } else {
            window.location.reload();
          }
        }, 500);
      });
    }

    const clientSwitcher = document.getElementById('erpClientSwitcher');
    if (clientSwitcher) {
      clientSwitcher.addEventListener('change', (e) => {
        const db = window.ERPData.loadDB();
        db.meta.currentClientId = e.target.value;
        window.ERPData.saveDB(db);
        window.location.reload();
      });
    }

    const resetBtn = document.getElementById('erpResetDemoBtn');
    if (resetBtn) {
      resetBtn.addEventListener('click', () => {
        window.ERPData.resetDB();
        toast('Demo data reset to defaults!', 'success');
        setTimeout(() => window.location.reload(), 600);
      });
    }

    // Global Search
    const searchInput = document.getElementById('erpGlobalSearch');
    const resultsBox = document.getElementById('erpGlobalSearchResults');
    if (searchInput && resultsBox) {
      searchInput.addEventListener('input', () => {
        const q = searchInput.value.trim().toLowerCase();
        if (q.length < 2) {
          resultsBox.classList.remove('show');
          return;
        }
        const db = window.ERPData.loadDB();
        const hits = [];
        db.leads.forEach(l => {
          if ((l.clientName + ' ' + l.company + ' ' + l.id).toLowerCase().includes(q)) {
            hits.push({ type: 'Lead', label: `${l.company} (${l.clientName})`, url: `pages/crm/lead-details.html?id=${l.id}` });
          }
        });
        db.clients.forEach(c => {
          if ((c.company + ' ' + c.name + ' ' + c.code).toLowerCase().includes(q)) {
            hits.push({ type: 'Client', label: `${c.company} (${c.code})`, url: `pages/clients/client-profile.html?id=${c.id}` });
          }
        });
        db.projects.forEach(p => {
          if ((p.name + ' ' + p.code + ' ' + p.id).toLowerCase().includes(q)) {
            hits.push({ type: 'Project', label: `${p.name} (${p.code})`, url: `pages/projects/project-details.html?id=${p.id}` });
          }
        });
        db.quotations.forEach(qt => {
          if ((qt.id + ' ' + qt.projectName).toLowerCase().includes(q)) {
            hits.push({ type: 'Quotation', label: `${qt.id} - ${qt.projectName}`, url: `pages/quotations/quotation-details.html?id=${qt.id}` });
          }
        });
        db.invoices.forEach(inv => {
          if (inv.id.toLowerCase().includes(q)) {
            hits.push({ type: 'Invoice', label: inv.id, url: `pages/invoices/invoice-details.html?id=${inv.id}` });
          }
        });
        db.tasks.forEach(t => {
          if ((t.id + ' ' + t.title).toLowerCase().includes(q)) {
            hits.push({ type: 'Task', label: `${t.id}: ${t.title}`, url: `pages/tasks/task-details.html?id=${t.id}` });
          }
        });

        if (hits.length === 0) {
          resultsBox.innerHTML = `<div class="p-3 text-muted small">No matches found for "${escapeHtml(q)}"</div>`;
        } else {
          resultsBox.innerHTML = hits.slice(0, 10).map(h => `
            <a href="${resolveUrl(h.url)}" class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom text-dark small">
              <span>${escapeHtml(h.label)}</span>
              <span class="badge bg-light text-secondary border">${h.type}</span>
            </a>
          `).join('');
        }
        resultsBox.classList.add('show');
      });

      document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
          resultsBox.classList.remove('show');
        }
      });
    }
  }

  window.ERPApp = {
    renderShell,
    resolveUrl,
    statusBadge,
    escapeHtml,
    toast,
    confirmDelete,
    getQueryParam,
    buildWhatsAppUrl
  };
})(window);
