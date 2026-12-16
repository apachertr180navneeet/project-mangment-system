/* ==========================================================================
   GSG WebSoft ERP - Main Business Dashboard Controller
   ========================================================================== */

(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    const db = window.ERPData.loadDB();
    const { formatINR, calcDocumentTotals } = window.ERPData;
    const { statusBadge, escapeHtml } = window.ERPApp;
    const { clientName, projectName } = window.ERPModules;

    // 1. Compute KPIs
    const totalLeads = db.leads.length;
    const newLeads = db.leads.filter(l => l.status === 'New').length;
    const convertedLeads = db.leads.filter(l => l.status === 'Converted').length;

    const activeProjects = db.projects.filter(p => !['Completed', 'Delivered', 'Cancelled'].includes(p.status)).length;
    const completedProjects = db.projects.filter(p => ['Completed', 'Delivered'].includes(p.status)).length;

    const todayStr = '2026-12-16';
    const delayedProjectsList = db.projects.filter(p => !['Completed', 'Delivered', 'Cancelled'].includes(p.status) && p.expectedDelivery && p.expectedDelivery < todayStr);

    const totalQuotationVal = db.quotations.reduce((s, q) => s + calcDocumentTotals(q).grandTotal, 0);
    const totalProjectVal = db.projects.reduce((s, p) => s + Number(p.amount || 0), 0);
    const paymentReceived = db.payments.filter(p => p.status === 'Confirmed').reduce((s, p) => s + Number(p.amount || 0), 0);
    const paymentPending = Math.max(0, totalProjectVal - paymentReceived);
    const pendingTasks = db.tasks.filter(t => t.status !== 'Done').length;

    const kpis = [
      { label: 'Total Leads', value: totalLeads, meta: `${convertedLeads} converted`, icon: 'bi-person-lines-fill', color: 'primary', href: 'pages/crm/leads.html' },
      { label: 'New Leads', value: newLeads, meta: 'Awaiting first touch', icon: 'bi-stars', color: 'info', href: 'pages/crm/leads.html' },
      { label: 'Converted Leads', value: convertedLeads, meta: `${Math.round((convertedLeads / Math.max(1, totalLeads)) * 100)}% conversion`, icon: 'bi-check-circle', color: 'success', href: 'pages/crm/leads.html' },
      { label: 'Active Projects', value: activeProjects, meta: `${delayedProjectsList.length} delayed`, icon: 'bi-kanban', color: 'primary', href: 'pages/projects/projects.html' },
      { label: 'Completed Projects', value: completedProjects, meta: 'Delivered on time', icon: 'bi-trophy', color: 'success', href: 'pages/projects/projects.html' },
      { label: 'Total Quotation Value', value: formatINR(totalQuotationVal), meta: `${db.quotations.length} quotations`, icon: 'bi-file-earmark-text', color: 'info', href: 'pages/quotations/quotations.html' },
      { label: 'Total Project Value', value: formatINR(totalProjectVal), meta: `${db.projects.length} projects`, icon: 'bi-briefcase', color: 'primary', href: 'pages/projects/projects.html' },
      { label: 'Payment Received', value: formatINR(paymentReceived), meta: `${db.payments.length} transactions`, icon: 'bi-currency-rupee', color: 'success', href: 'pages/finance/payments.html' },
      { label: 'Payment Pending', value: formatINR(paymentPending), meta: 'Outstanding balance', icon: 'bi-hourglass-split', color: 'warning', href: 'pages/finance/outstanding.html' },
      { label: 'Pending Tasks', value: pendingTasks, meta: `${db.tasks.filter(t => t.delayed && t.status !== 'Done').length} delayed tasks`, icon: 'bi-list-task', color: 'warning', href: 'pages/tasks/tasks.html' },
      { label: 'Delayed Projects', value: delayedProjectsList.length, meta: 'Past expected delivery', icon: 'bi-exclamation-triangle', color: 'danger', href: 'pages/projects/projects.html' }
    ];

    const kpiContainer = document.getElementById('dashboardKpis');
    if (kpiContainer) {
      kpiContainer.innerHTML = kpis.map(k => `
        <div class="col-6 col-md-4 col-xl-3">
          <a href="${k.href}" class="kpi-card d-block text-decoration-none">
            <div class="d-flex justify-content-between align-items-start gap-2">
              <div>
                <div class="kpi-label">${k.label}</div>
                <div class="kpi-value">${k.value}</div>
                <div class="kpi-meta">${k.meta}</div>
              </div>
              <div class="kpi-icon bg-soft-${k.color}">
                <i class="bi ${k.icon}"></i>
              </div>
            </div>
          </a>
        </div>
      `).join('');
    }

    // 2. Charts (Chart.js)
    if (window.Chart) {
      // Monthly Revenue
      new Chart(document.getElementById('chartMonthlyRevenue'), {
        type: 'bar',
        data: {
          labels: ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
          datasets: [{
            label: 'Revenue (INR)',
            data: [280000, 340000, 410000, 660800, 829160, 494850],
            backgroundColor: '#2563EB',
            borderRadius: 6
          }]
        },
        options: { responsive: true, plugins: { legend: { display: false } } }
      });

      // Lead Conversion
      const leadStatuses = ['New', 'Contacted', 'Follow-up', 'Quotation Sent', 'Converted', 'Lost'];
      new Chart(document.getElementById('chartLeadConversion'), {
        type: 'doughnut',
        data: {
          labels: leadStatuses,
          datasets: [{
            data: leadStatuses.map(st => db.leads.filter(l => l.status === st).length),
            backgroundColor: ['#0284C7', '#2563EB', '#F59E0B', '#6366F1', '#16A34A', '#DC2626']
          }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
      });

      // Project Status Distribution
      const projStatuses = ['New', 'Planning', 'In Progress', 'Testing', 'Client Review', 'On Hold', 'Completed', 'Delivered'];
      new Chart(document.getElementById('chartProjectStatus'), {
        type: 'bar',
        data: {
          labels: projStatuses,
          datasets: [{
            label: 'Projects',
            data: projStatuses.map(st => db.projects.filter(p => p.status === st).length),
            backgroundColor: '#0284C7',
            borderRadius: 5
          }]
        },
        options: { indexAxis: 'y', responsive: true, plugins: { legend: { display: false } } }
      });

      // Payment Collection
      new Chart(document.getElementById('chartPaymentCollection'), {
        type: 'pie',
        data: {
          labels: ['Received (INR)', 'Pending (INR)'],
          datasets: [{
            data: [paymentReceived, paymentPending],
            backgroundColor: ['#16A34A', '#F59E0B']
          }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
      });

      // Employee Productivity (Completed vs Pending Tasks)
      const devs = db.employees.filter(e => ['Developer', 'Project Manager'].includes(e.role));
      new Chart(document.getElementById('chartEmployeeProductivity'), {
        type: 'bar',
        data: {
          labels: devs.map(d => d.name.split(' ')[0]),
          datasets: [
            {
              label: 'Completed Tasks',
              data: devs.map(d => db.tasks.filter(t => t.assignees.includes(d.name) && t.status === 'Done').length),
              backgroundColor: '#16A34A'
            },
            {
              label: 'Active Tasks',
              data: devs.map(d => db.tasks.filter(t => t.assignees.includes(d.name) && t.status !== 'Done').length),
              backgroundColor: '#2563EB'
            }
          ]
        },
        options: { responsive: true, scales: { x: { stacked: true }, y: { stacked: true } } }
      });
    }

    // 3. Dashboard Tables
    document.getElementById('tblRecentLeads').innerHTML = db.leads.slice(0, 5).map(l => `
      <tr>
        <td><a href="pages/crm/lead-details.html?id=${l.id}" class="fw-semibold">${escapeHtml(l.id)}</a></td>
        <td>${escapeHtml(l.company)}<div class="small text-muted">${escapeHtml(l.clientName)}</div></td>
        <td>${formatINR(l.budget)}</td>
        <td>${statusBadge(l.status)}</td>
      </tr>
    `).join('');

    document.getElementById('tblRecentProjects').innerHTML = db.projects.slice(0, 5).map(p => `
      <tr>
        <td><a href="pages/projects/project-details.html?id=${p.id}" class="fw-semibold">${escapeHtml(p.name)}</a><div class="small text-muted">${escapeHtml(clientName(db, p.clientId))}</div></td>
        <td>
          <div class="progress" style="height:6px;width:85px;">
            <div class="progress-bar bg-primary" style="width:${p.progress}%"></div>
          </div>
          <span class="small">${p.progress}%</span>
        </td>
        <td>${statusBadge(p.status)}</td>
      </tr>
    `).join('');

    document.getElementById('tblUpcomingFollowups').innerHTML = db.leads
      .filter(l => !['Converted', 'Lost'].includes(l.status))
      .slice(0, 5)
      .map(l => `
        <tr>
          <td><a href="pages/crm/lead-details.html?id=${l.id}">${escapeHtml(l.company)}</a></td>
          <td>${escapeHtml(l.followUpDate)}</td>
          <td>${statusBadge(l.status)}</td>
        </tr>
      `).join('');

    const upcomingPayments = db.projects.map(p => {
      const paid = db.payments.filter(pay => pay.projectId === p.id && pay.status === 'Confirmed').reduce((s, pay) => s + pay.amount, 0);
      return { project: p, balance: Math.max(0, p.amount - paid) };
    }).filter(x => x.balance > 0).slice(0, 5);

    document.getElementById('tblUpcomingPayments').innerHTML = upcomingPayments.map(x => `
      <tr>
        <td><a href="pages/projects/project-details.html?id=${x.project.id}">${escapeHtml(x.project.name)}</a></td>
        <td class="fw-semibold text-warning">${formatINR(x.balance)}</td>
        <td>${escapeHtml(x.project.expectedDelivery)}</td>
      </tr>
    `).join('');

    document.getElementById('tblPendingTasks').innerHTML = db.tasks
      .filter(t => t.status !== 'Done')
      .slice(0, 5)
      .map(t => `
        <tr>
          <td><a href="pages/tasks/task-details.html?id=${t.id}">${escapeHtml(t.title)}</a><div class="small text-muted">${escapeHtml(projectName(db, t.projectId))}</div></td>
          <td>${escapeHtml(t.deadline)}</td>
          <td>${statusBadge(t.priority)}</td>
        </tr>
      `).join('');

    document.getElementById('tblDelayedProjects').innerHTML = delayedProjectsList.length
      ? delayedProjectsList.map(p => `
        <tr>
          <td><a href="pages/projects/project-details.html?id=${p.id}" class="text-danger fw-semibold">${escapeHtml(p.name)}</a></td>
          <td>${escapeHtml(p.expectedDelivery)}</td>
          <td>${statusBadge(p.status)}</td>
        </tr>
      `).join('')
      : `<tr><td colspan="3" class="text-center text-muted py-3">No delayed projects</td></tr>`;

    document.getElementById('tblRecentActivities').innerHTML = db.auditLogs.slice(0, 5).map(a => `
      <tr>
        <td class="small text-muted">${escapeHtml(a.timestamp)}</td>
        <td><strong>${escapeHtml(a.user)}</strong> <span class="badge bg-light text-dark border">${escapeHtml(a.role)}</span></td>
        <td>${escapeHtml(a.action)}</td>
      </tr>
    `).join('');
  });
})();
