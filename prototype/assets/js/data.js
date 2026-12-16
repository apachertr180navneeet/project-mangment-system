/* ==========================================================================
   GSG WebSoft Solutions - Enterprise ERP Demo Database & LocalStorage Engine
   ========================================================================== */

(function (window) {
  'use strict';

  const DB_KEY = 'gsg_websoft_erp_v1';

  const DEFAULT_DATA = {
    meta: {
      companyName: 'GSG WebSoft Solutions',
      tagline: 'IT Consulting, Software & Digital Transformation',
      gstin: '07AABCG4521K1Z8',
      pan: 'AABCG4521K',
      email: 'info@gsgwebsoft.in',
      phone: '+91 98110 45210',
      address: 'Plot 42, Sector 62, Noida, Uttar Pradesh - 201309',
      currency: 'INR',
      defaultGst: 18,
      currentRole: 'Super Admin',
      currentUser: 'Raghavendra Sharma',
      currentClientId: 'CLT-001'
    },

    roles: [
      { id: 'ROL-01', name: 'Super Admin', users: 1, permissions: ['All Modules', 'User Management', 'Audit Logs', 'Financial Approvals', 'Settings'] },
      { id: 'ROL-02', name: 'Admin', users: 2, permissions: ['CRM', 'Projects', 'Team', 'Finance', 'Reports', 'Settings'] },
      { id: 'ROL-03', name: 'Sales Manager', users: 1, permissions: ['Leads', 'Follow-ups', 'Clients', 'Quotations', 'Packages', 'Sales Reports'] },
      { id: 'ROL-04', name: 'Sales Executive', users: 2, permissions: ['Leads', 'Follow-ups', 'Quotations (Draft)', 'WhatsApp'] },
      { id: 'ROL-05', name: 'Project Manager', users: 2, permissions: ['Projects', 'Modules', 'Tasks', 'Milestones', 'Work Reports', 'Project Reports'] },
      { id: 'ROL-06', name: 'Developer', users: 4, permissions: ['Tasks', 'Subtasks', 'Daily Work Reports', 'Attendance', 'Leaves'] },
      { id: 'ROL-07', name: 'Accountant', users: 1, permissions: ['Payments', 'Outstanding', 'Invoices', 'Expenses', 'Financial Reports'] },
      { id: 'ROL-08', name: 'Client', users: 10, permissions: ['Client Portal', 'My Projects', 'Quotations', 'Invoices', 'Payments', 'Feedback'] }
    ],

    departments: [
      { id: 'DEP-01', name: 'Web & Frontend Engineering', head: 'Vikramaditya Nair', members: 3 },
      { id: 'DEP-02', name: 'Backend & ERP Systems', head: 'Ananya Deshmukh', members: 2 },
      { id: 'DEP-03', name: 'Mobile App Development', head: 'Karthik Subramanian', members: 1 },
      { id: 'DEP-04', name: 'Sales & Business Development', head: 'Priya Malhotra', members: 1 },
      { id: 'DEP-05', name: 'Finance & Accounts', head: 'Suresh Iyer', members: 1 }
    ],

    employees: [
      { id: 'EMP-001', name: 'Raghavendra Sharma', email: 'raghav@gsgwebsoft.in', mobile: '9811045210', designation: 'Managing Director', department: 'Management', joiningDate: '2020-04-01', workingHours: '09:30 - 18:30', status: 'Active', role: 'Super Admin' },
      { id: 'EMP-002', name: 'Priya Malhotra', email: 'priya@gsgwebsoft.in', mobile: '9871234560', designation: 'Sales Manager', department: 'Sales & Business Development', joiningDate: '2021-06-15', workingHours: '09:30 - 18:30', status: 'Active', role: 'Sales Manager' },
      { id: 'EMP-003', name: 'Vikramaditya Nair', email: 'vikram@gsgwebsoft.in', mobile: '9820112233', designation: 'Senior Project Manager', department: 'Web & Frontend Engineering', joiningDate: '2021-02-10', workingHours: '10:00 - 19:00', status: 'Active', role: 'Project Manager' },
      { id: 'EMP-004', name: 'Ananya Deshmukh', email: 'ananya@gsgwebsoft.in', mobile: '9765432109', designation: 'Lead Backend Architect', department: 'Backend & ERP Systems', joiningDate: '2021-09-01', workingHours: '10:00 - 19:00', status: 'Active', role: 'Developer' },
      { id: 'EMP-005', name: 'Karthik Subramanian', email: 'karthik@gsgwebsoft.in', mobile: '9840198401', designation: 'Flutter & Mobile Lead', department: 'Mobile App Development', joiningDate: '2022-01-18', workingHours: '10:00 - 19:00', status: 'Active', role: 'Developer' },
      { id: 'EMP-006', name: 'Sneha Kulkarni', email: 'sneha@gsgwebsoft.in', mobile: '9922334455', designation: 'UI/UX & Frontend Developer', department: 'Web & Frontend Engineering', joiningDate: '2022-07-11', workingHours: '09:30 - 18:30', status: 'Active', role: 'Developer' },
      { id: 'EMP-007', name: 'Arjun Verma', email: 'arjun@gsgwebsoft.in', mobile: '9899001122', designation: 'Full Stack Developer', department: 'Backend & ERP Systems', joiningDate: '2023-03-06', workingHours: '10:00 - 19:00', status: 'Active', role: 'Developer' },
      { id: 'EMP-008', name: 'Suresh Iyer', email: 'suresh@gsgwebsoft.in', mobile: '9818776655', designation: 'Accounts & Finance Officer', department: 'Finance & Accounts', joiningDate: '2021-11-22', workingHours: '09:30 - 18:00', status: 'Active', role: 'Accountant' }
    ],

    clients: [
      { id: 'CLT-001', code: 'GSG-C01', name: 'Amitabh Mehta', company: 'ABC Technologies', contactPerson: 'Amitabh Mehta', mobile: '9810011223', whatsapp: '919810011223', email: 'amitabh@abctech.in', address: '14, Okhla Phase III, New Delhi - 110020', gstin: '07AAACA1234B1Z5', type: 'Enterprise', status: 'Active' },
      { id: 'CLT-002', code: 'GSG-C02', name: 'Rajesh Sharma', company: 'Sharma Industries', contactPerson: 'Rajesh Sharma', mobile: '9829022334', whatsapp: '919829022334', email: 'rajesh@sharmaindustries.co.in', address: 'Plot 88, RIICO Industrial Area, Jaipur - 302013', gstin: '08AABCS5678C1Z2', type: 'Manufacturing', status: 'Active' },
      { id: 'CLT-003', code: 'GSG-C03', name: 'Dr. Kavita Joshi', company: 'Bright Future School', contactPerson: 'Dr. Kavita Joshi', mobile: '9811433445', whatsapp: '919811433445', email: 'principal@brightfutureschool.edu.in', address: 'Sector 15, Gurugram, Haryana - 122001', gstin: '', type: 'Education', status: 'Active' },
      { id: 'CLT-004', code: 'GSG-C04', name: 'Neha Kapoor', company: 'Royal Fashion', contactPerson: 'Neha Kapoor', mobile: '9820444556', whatsapp: '919820444556', email: 'neha@royalfashion.in', address: 'Linking Road, Bandra West, Mumbai - 400050', gstin: '27AABCR9012D1Z9', type: 'Retail & E-Commerce', status: 'Active' },
      { id: 'CLT-005', code: 'GSG-C05', name: 'Manoj Tiwari', company: 'Conserve India', contactPerson: 'Manoj Tiwari', mobile: '9818555667', whatsapp: '919818555667', email: 'manoj@conserveindia.org', address: 'Vasant Kunj, New Delhi - 110070', gstin: '07AABCC3456E1Z1', type: 'NGO / Enterprise', status: 'Active' },
      { id: 'CLT-006', code: 'GSG-C06', name: 'Siddharth Agarwal', company: 'Apex Pharma Distributors', contactPerson: 'Siddharth Agarwal', mobile: '9831066778', whatsapp: '919831066778', email: 'siddharth@apexpharma.in', address: 'Salt Lake Sector V, Kolkata - 700091', gstin: '19AABCA7788F1Z3', type: 'Healthcare', status: 'Active' },
      { id: 'CLT-007', code: 'GSG-C07', name: 'Deepak Bansal', company: 'Bansal Logistics Pvt Ltd', contactPerson: 'Deepak Bansal', mobile: '9814077889', whatsapp: '919814077889', email: 'deepak@bansallogistics.in', address: 'Transport Nagar, Ludhiana - 141003', gstin: '03AABCB2345G1Z7', type: 'Logistics', status: 'Active' },
      { id: 'CLT-008', code: 'GSG-C08', name: 'Meera Nair', company: 'Kerala Spice Mart', contactPerson: 'Meera Nair', mobile: '9847088990', whatsapp: '919847088990', email: 'meera@keralaspicemart.in', address: 'MG Road, Ernakulam, Kochi - 682016', gstin: '32AABCK6789H1Z4', type: 'Retail & E-Commerce', status: 'Active' },
      { id: 'CLT-009', code: 'GSG-C09', name: 'Harshvardhan Patel', company: 'Patel Infra Developers', contactPerson: 'Harshvardhan Patel', mobile: '9825099001', whatsapp: '919825099001', email: 'harsh@patelinfra.in', address: 'SG Highway, Ahmedabad - 380054', gstin: '24AABCP1122J1Z6', type: 'Real Estate', status: 'Active' },
      { id: 'CLT-010', code: 'GSG-C10', name: 'Ritu Chaudhary', company: 'EduSpark Academy', contactPerson: 'Ritu Chaudhary', mobile: '9717010203', whatsapp: '919717010203', email: 'ritu@eduspark.in', address: 'Indirapuram, Ghaziabad - 201014', gstin: '', type: 'Education', status: 'Inactive' }
    ],

    leads: [
      { id: 'LD-1001', date: '2026-12-01', clientName: 'Amitabh Mehta', company: 'ABC Technologies', mobile: '9810011223', whatsapp: '919810011223', email: 'amitabh@abctech.in', source: 'Website', category: 'Company Website Development', description: 'Corporate portal redesign with investor relations & careers module.', budget: 180000, salesPerson: 'Priya Malhotra', followUpDate: '2026-12-17', status: 'Converted', notes: 'Approved quotation QTN-2026-001' },
      { id: 'LD-1002', date: '2026-12-02', clientName: 'Rajesh Sharma', company: 'Sharma Industries', mobile: '9829022334', whatsapp: '919829022334', email: 'rajesh@sharmaindustries.co.in', source: 'Referral', category: 'Inventory Management System', description: 'Multi-warehouse stock & barcode billing ERP.', budget: 450000, salesPerson: 'Priya Malhotra', followUpDate: '2026-12-18', status: 'Converted', notes: 'Converted to PRJ-003' },
      { id: 'LD-1003', date: '2026-12-03', clientName: 'Dr. Kavita Joshi', company: 'Bright Future School', mobile: '9811433445', whatsapp: '919811433445', email: 'principal@brightfutureschool.edu.in', source: 'Google Ads', category: 'School ERP Software', description: 'Complete school ERP with fee collection, attendance & parent app.', budget: 620000, salesPerson: 'Priya Malhotra', followUpDate: '2026-12-16', status: 'Converted', notes: 'Signed annual maintenance too.' },
      { id: 'LD-1004', date: '2026-12-04', clientName: 'Neha Kapoor', company: 'Royal Fashion', mobile: '9820444556', whatsapp: '919820444556', email: 'neha@royalfashion.in', source: 'Instagram', category: 'Mobile Application', description: 'Android & iOS D2C shopping app with Razorpay integration.', budget: 520000, salesPerson: 'Raghavendra Sharma', followUpDate: '2026-12-17', status: 'Converted', notes: 'Converted to PRJ-004' },
      { id: 'LD-1005', date: '2026-12-05', clientName: 'Manoj Tiwari', company: 'Conserve India', mobile: '9818555667', whatsapp: '919818555667', email: 'manoj@conserveindia.org', source: 'LinkedIn', category: 'CRM Development', description: 'Donor, volunteer & field program tracking CRM.', budget: 350000, salesPerson: 'Priya Malhotra', followUpDate: '2026-12-19', status: 'Converted', notes: 'Phase 1 live.' },
      { id: 'LD-1006', date: '2026-12-06', clientName: 'Vikram Singhania', company: 'Singhania Motors', mobile: '9811229988', whatsapp: '919811229988', email: 'vikram@singhaniamotors.in', source: 'Cold Call', category: 'CRM Development', description: 'Automobile dealership lead & service booking CRM.', budget: 290000, salesPerson: 'Priya Malhotra', followUpDate: '2026-12-16', status: 'Quotation Sent', notes: 'Sent QTN-2026-006, awaiting MD sign-off.' },
      { id: 'LD-1007', date: '2026-12-07', clientName: 'Pooja Bhatia', company: 'Bhatia Dental Clinics', mobile: '9876501234', whatsapp: '919876501234', email: 'pooja@bhatiadental.in', source: 'Website', category: 'Company Website Development', description: 'Multi-branch clinic website with online appointment booking.', budget: 120000, salesPerson: 'Priya Malhotra', followUpDate: '2026-12-17', status: 'Follow-up', notes: 'Requested sample healthcare designs.' },
      { id: 'LD-1008', date: '2026-12-08', clientName: 'Tarun Khanna', company: 'Khanna Exports', mobile: '9810887766', whatsapp: '919810887766', email: 'tarun@khannaexports.com', source: 'IndiaMART', category: 'Inventory Management System', description: 'Export order & container tracking portal.', budget: 380000, salesPerson: 'Raghavendra Sharma', followUpDate: '2026-12-18', status: 'Contacted', notes: 'Discovery call completed.' },
      { id: 'LD-1009', date: '2026-12-09', clientName: 'Anjali Menon', company: 'GreenLeaf Organics', mobile: '9845011992', whatsapp: '919845011992', email: 'anjali@greenleaforganics.in', source: 'WhatsApp', category: 'Mobile Application', description: 'Subscription milk & organic grocery delivery app.', budget: 480000, salesPerson: 'Priya Malhotra', followUpDate: '2026-12-20', status: 'New', notes: 'Inbound WhatsApp inquiry.' },
      { id: 'LD-1010', date: '2026-12-10', clientName: 'Sandeep Kulkarni', company: 'Kulkarni Builders', mobile: '9822055443', whatsapp: '919822055443', email: 'sandeep@kulkarnibuilders.in', source: 'Referral', category: 'CRM Development', description: 'Real estate broker & site-visit CRM.', budget: 310000, salesPerson: 'Priya Malhotra', followUpDate: '2026-12-16', status: 'Quotation Sent', notes: 'Follow up for demo feedback.' },
      { id: 'LD-1011', date: '2026-12-11', clientName: 'Nitin Garg', company: 'Garg Jewellers', mobile: '9811900800', whatsapp: '919811900800', email: 'nitin@gargjewellers.in', source: 'Google Ads', category: 'Company Website Development', description: 'Gold rate live ticker & catalogue website.', budget: 95000, salesPerson: 'Priya Malhotra', followUpDate: '2026-12-14', status: 'Lost', notes: 'Went with local freelancer due to budget.' },
      { id: 'LD-1012', date: '2026-12-12', clientName: 'Farhan Siddiqui', company: 'Crescent Travels', mobile: '9820776611', whatsapp: '919820776611', email: 'farhan@crescenttravels.in', source: 'Website', category: 'Mobile Application', description: 'Corporate cab & tour booking mobile app.', budget: 410000, salesPerson: 'Raghavendra Sharma', followUpDate: '2026-12-19', status: 'Follow-up', notes: 'Asked for milestone-based payment terms.' },
      { id: 'LD-1013', date: '2026-12-13', clientName: 'Shweta Saxena', company: 'Saxena Diagnostics', mobile: '9818123123', whatsapp: '919818123123', email: 'shweta@saxenadiagnostics.in', source: 'LinkedIn', category: 'School ERP Software', description: 'Lab report portal & patient SMS/WhatsApp alerts.', budget: 240000, salesPerson: 'Priya Malhotra', followUpDate: '2026-12-21', status: 'New', notes: 'New inquiry from LinkedIn.' },
      { id: 'LD-1014', date: '2026-12-14', clientName: 'Gaurav Tandon', company: 'Tandon Electronics', mobile: '9811654321', whatsapp: '919811654321', email: 'gaurav@tandonelectronics.in', source: 'Referral', category: 'Inventory Management System', description: 'Serial number warranty & distributor billing system.', budget: 275000, salesPerson: 'Priya Malhotra', followUpDate: '2026-12-18', status: 'Contacted', notes: 'Demo scheduled for Friday.' },
      { id: 'LD-1015', date: '2026-12-15', clientName: 'Komalpreet Kaur', company: 'Aura Fitness Studio', mobile: '9815044332', whatsapp: '919815044332', email: 'komal@aurafitness.in', source: 'Instagram', category: 'Company Website Development', description: 'Gym membership & trainer booking website.', budget: 85000, salesPerson: 'Priya Malhotra', followUpDate: '2026-12-22', status: 'New', notes: 'Needs quick turnaround.' }
    ],

    packages: [
      { id: 'PKG-001', name: 'Corporate Website Starter', category: 'Website Packages', price: 75000, duration: '3 Weeks', features: ['Up to 10 Responsive Pages', 'Admin CMS Panel', 'SEO & Speed Optimization', 'WhatsApp Chat Widget', '1 Year Free SSL & Support'] },
      { id: 'PKG-002', name: 'Enterprise Business Portal', category: 'Website Packages', price: 180000, duration: '6 Weeks', features: ['Custom UI/UX Design', 'Blog & Careers Portal', 'Lead Capture CRM Sync', 'Role-Based Admin', 'Performance Analytics'] },
      { id: 'PKG-003', name: 'School ERP Complete Suite', category: 'ERP Packages', price: 550000, duration: '12 Weeks', features: ['Student Admission & SIS', 'Online Fee & GST Receipts', 'Attendance & Timetable', 'Exam & Report Cards', 'Parent & Teacher Portal'] },
      { id: 'PKG-004', name: 'Inventory & Billing ERP', category: 'ERP Packages', price: 420000, duration: '10 Weeks', features: ['Multi-Warehouse Stock', 'Barcode & Batch Tracking', 'GST Invoicing & E-Way Bill', 'Vendor Purchase Orders', 'Profitability Reports'] },
      { id: 'PKG-005', name: 'D2C Mobile App (Android + iOS)', category: 'Mobile App Packages', price: 480000, duration: '12 Weeks', features: ['Flutter Cross-Platform App', 'Product Catalog & Cart', 'Razorpay / UPI Checkout', 'Push Notifications', 'Play Store & App Store Launch'] },
      { id: 'PKG-006', name: 'Custom SaaS / CRM Architecture', category: 'Custom Packages', price: 320000, duration: '8 Weeks', features: ['Requirement Discovery', 'Custom Database Schema', 'REST API & Webhooks', 'Role & Permission Matrix', 'Cloud Deployment'] }
    ],

    quotations: [
      {
        id: 'QTN-2026-001', date: '2026-10-05', expiryDate: '2026-10-25', clientId: 'CLT-001', projectName: 'Company Website Development',
        pricingType: 'Fixed Package Pricing', packageId: 'PKG-002',
        items: [
          { name: 'Enterprise Business Portal Package', qty: 1, unitPrice: 180000 },
          { name: 'Investor Relations Micro-site', qty: 1, unitPrice: 35000 }
        ],
        discount: 15000, gstEnabled: true, gstPercent: 18,
        paymentTerms: '40% Advance, 40% Beta Delivery, 20% Final Go-Live',
        terms: '1. Domain & Cloud hosting billed at actuals.\n2. 3 months post-launch warranty included.',
        status: 'Approved', revisions: [{ version: 'v1.0', date: '2026-10-05', note: 'Initial proposal', total: 236000 }]
      },
      {
        id: 'QTN-2026-002', date: '2026-10-14', expiryDate: '2026-11-05', clientId: 'CLT-003', projectName: 'School ERP Software',
        pricingType: 'Fixed Package Pricing', packageId: 'PKG-003',
        items: [
          { name: 'School ERP Complete Suite', qty: 1, unitPrice: 550000 },
          { name: 'Biometric Attendance Integration', qty: 1, unitPrice: 70000 }
        ],
        discount: 20000, gstEnabled: true, gstPercent: 18,
        paymentTerms: '50% Advance, 30% UAT Sign-off, 20% Deployment',
        terms: 'Includes staff training for 5 days onsite in Gurugram.',
        status: 'Approved', revisions: [{ version: 'v1.0', date: '2026-10-14', note: 'Base ERP', total: 649000 }, { version: 'v1.1', date: '2026-10-18', note: 'Added Biometric module', total: 708000 }]
      },
      {
        id: 'QTN-2026-003', date: '2026-10-22', expiryDate: '2026-11-15', clientId: 'CLT-002', projectName: 'Inventory Management System',
        pricingType: 'Custom Module Pricing', packageId: '',
        items: [
          { name: 'Warehouse & Stock Master Module', qty: 1, unitPrice: 160000 },
          { name: 'Purchase & Vendor Billing Module', qty: 1, unitPrice: 140000 },
          { name: 'Barcode Scanner & Dispatch Module', qty: 1, unitPrice: 110000 },
          { name: 'Tally XML Export Connector', qty: 1, unitPrice: 40000 }
        ],
        discount: 0, gstEnabled: true, gstPercent: 18,
        paymentTerms: '40% Advance, 40% UAT, 20% Go-Live',
        terms: 'Source code escrow optional.',
        status: 'Approved', revisions: [{ version: 'v1.0', date: '2026-10-22', note: 'Initial custom scope', total: 531000 }]
      },
      {
        id: 'QTN-2026-004', date: '2026-11-02', expiryDate: '2026-11-22', clientId: 'CLT-004', projectName: 'Mobile Application',
        pricingType: 'Fixed Package Pricing', packageId: 'PKG-005',
        items: [
          { name: 'D2C Mobile App (Android + iOS)', qty: 1, unitPrice: 480000 },
          { name: 'Loyalty & Referral Wallet', qty: 1, unitPrice: 60000 }
        ],
        discount: 20000, gstEnabled: true, gstPercent: 18,
        paymentTerms: '35% Advance, 35% Beta APK/IPA, 30% Store Publish',
        terms: 'Apple Developer & Google Play fees borne by client.',
        status: 'Approved', revisions: [{ version: 'v1.0', date: '2026-11-02', note: 'Approved scope', total: 613600 }]
      },
      {
        id: 'QTN-2026-005', date: '2026-11-10', expiryDate: '2026-11-30', clientId: 'CLT-005', projectName: 'CRM Development',
        pricingType: 'Custom Module Pricing', packageId: '',
        items: [
          { name: 'Donor & Grant Management Module', qty: 1, unitPrice: 150000 },
          { name: 'Volunteer Field App API', qty: 1, unitPrice: 120000 },
          { name: '80G Receipt & Compliance Engine', qty: 1, unitPrice: 80000 }
        ],
        discount: 25000, gstEnabled: false, gstPercent: 0,
        paymentTerms: '50% Advance, 50% Delivery',
        terms: 'NGO special pricing applied.',
        status: 'Approved', revisions: [{ version: 'v1.0', date: '2026-11-10', note: 'NGO custom quote', total: 325000 }]
      },
      {
        id: 'QTN-2026-006', date: '2026-11-20', expiryDate: '2026-12-20', clientId: 'CLT-006', projectName: 'Pharma B2B Order Portal',
        pricingType: 'Custom Module Pricing', packageId: '',
        items: [
          { name: 'Chemist Order & Batch Expiry Module', qty: 1, unitPrice: 190000 },
          { name: 'GST Credit Note & Ledger Sync', qty: 1, unitPrice: 95000 }
        ],
        discount: 10000, gstEnabled: true, gstPercent: 18,
        paymentTerms: '40% Advance, 60% Delivery',
        terms: 'Standard 18% GST applicable.',
        status: 'Sent', revisions: [{ version: 'v1.0', date: '2026-11-20', note: 'Sent to Siddharth', total: 324500 }]
      },
      {
        id: 'QTN-2026-007', date: '2026-11-28', expiryDate: '2026-12-28', clientId: 'CLT-007', projectName: 'Fleet & LR Tracking System',
        pricingType: 'Custom Module Pricing', packageId: '',
        items: [
          { name: 'Consignment LR & POD Module', qty: 1, unitPrice: 210000 },
          { name: 'Driver GPS & Expense App', qty: 1, unitPrice: 180000 }
        ],
        discount: 15000, gstEnabled: true, gstPercent: 18,
        paymentTerms: '40% Advance, 40% UAT, 20% Live',
        terms: 'Google Maps API billed at actuals.',
        status: 'Approved', revisions: [{ version: 'v1.0', date: '2026-11-28', note: 'Approved', total: 442500 }]
      },
      {
        id: 'QTN-2026-008', date: '2026-12-03', expiryDate: '2026-12-25', clientId: 'CLT-008', projectName: 'Spice Mart E-Commerce Store',
        pricingType: 'Fixed Package Pricing', packageId: 'PKG-001',
        items: [
          { name: 'Corporate Website Starter', qty: 1, unitPrice: 75000 },
          { name: 'WooCommerce / Payment Gateway Setup', qty: 1, unitPrice: 45000 }
        ],
        discount: 5000, gstEnabled: true, gstPercent: 18,
        paymentTerms: '50% Advance, 50% Launch',
        terms: 'Includes 100 initial product uploads.',
        status: 'Approved', revisions: [{ version: 'v1.0', date: '2026-12-03', note: 'Approved', total: 135700 }]
      },
      {
        id: 'QTN-2026-009', date: '2026-12-08', expiryDate: '2026-12-30', clientId: 'CLT-009', projectName: 'Real Estate Lead & Booking CRM',
        pricingType: 'Fixed Package Pricing', packageId: 'PKG-006',
        items: [
          { name: 'Custom SaaS / CRM Architecture', qty: 1, unitPrice: 320000 }
        ],
        discount: 0, gstEnabled: true, gstPercent: 18,
        paymentTerms: '40% Advance, 40% Beta, 20% Go-Live',
        terms: 'Includes WhatsApp API webhook setup.',
        status: 'Draft', revisions: [{ version: 'v1.0', date: '2026-12-08', note: 'Draft prepared', total: 377600 }]
      },
      {
        id: 'QTN-2026-010', date: '2026-12-10', expiryDate: '2026-12-24', clientId: 'CLT-010', projectName: 'LMS & Mock Test Portal',
        pricingType: 'Custom Module Pricing', packageId: '',
        items: [
          { name: 'Online Test Engine & Timer', qty: 1, unitPrice: 130000 },
          { name: 'Video Course Player & DRM', qty: 1, unitPrice: 90000 }
        ],
        discount: 20000, gstEnabled: true, gstPercent: 18,
        paymentTerms: '50% Advance, 50% Delivery',
        terms: 'AWS S3 storage extra.',
        status: 'Rejected', revisions: [{ version: 'v1.0', date: '2026-12-10', note: 'Client paused expansion', total: 236000 }]
      }
    ],

    projects: [
      { id: 'PRJ-001', code: 'GSG-P01', name: 'Company Website Development', clientId: 'CLT-001', leadId: 'LD-1001', quotationId: 'QTN-2026-001', receivedDate: '2026-10-06', approvalDate: '2026-10-08', startDate: '2026-10-10', expectedDelivery: '2026-11-25', actualDelivery: '2026-11-24', amount: 236000, manager: 'Vikramaditya Nair', team: ['Vikramaditya Nair', 'Sneha Kulkarni', 'Arjun Verma'], priority: 'High', status: 'Delivered', progress: 100, description: 'Corporate website & investor relations portal for ABC Technologies.' },
      { id: 'PRJ-002', code: 'GSG-P02', name: 'School ERP Software', clientId: 'CLT-003', leadId: 'LD-1003', quotationId: 'QTN-2026-002', receivedDate: '2026-10-15', approvalDate: '2026-10-19', startDate: '2026-10-22', expectedDelivery: '2027-01-15', actualDelivery: '', amount: 708000, manager: 'Vikramaditya Nair', team: ['Vikramaditya Nair', 'Ananya Deshmukh', 'Arjun Verma', 'Sneha Kulkarni'], priority: 'Critical', status: 'In Progress', progress: 68, description: 'End-to-end School ERP with fee management, attendance & parent portal.' },
      { id: 'PRJ-003', code: 'GSG-P03', name: 'Inventory Management System', clientId: 'CLT-002', leadId: 'LD-1002', quotationId: 'QTN-2026-003', receivedDate: '2026-10-23', approvalDate: '2026-10-25', startDate: '2026-10-28', expectedDelivery: '2026-12-10', actualDelivery: '', amount: 531000, manager: 'Ananya Deshmukh', team: ['Ananya Deshmukh', 'Arjun Verma'], priority: 'High', status: 'Testing', progress: 84, description: 'Multi-warehouse stock, barcode billing and Tally sync for Sharma Industries.' },
      { id: 'PRJ-004', code: 'GSG-P04', name: 'Mobile Application', clientId: 'CLT-004', leadId: 'LD-1004', quotationId: 'QTN-2026-004', receivedDate: '2026-11-03', approvalDate: '2026-11-05', startDate: '2026-11-08', expectedDelivery: '2027-01-30', actualDelivery: '', amount: 613600, manager: 'Karthik Subramanian', team: ['Karthik Subramanian', 'Sneha Kulkarni', 'Ananya Deshmukh'], priority: 'High', status: 'In Progress', progress: 55, description: 'Flutter Android & iOS D2C fashion shopping app for Royal Fashion.' },
      { id: 'PRJ-005', code: 'GSG-P05', name: 'CRM Development', clientId: 'CLT-005', leadId: 'LD-1005', quotationId: 'QTN-2026-005', receivedDate: '2026-11-11', approvalDate: '2026-11-12', startDate: '2026-11-15', expectedDelivery: '2026-12-12', actualDelivery: '', amount: 325000, manager: 'Vikramaditya Nair', team: ['Vikramaditya Nair', 'Arjun Verma'], priority: 'Medium', status: 'Client Review', progress: 90, description: 'Donor, grant & 80G compliance CRM for Conserve India.' },
      { id: 'PRJ-006', code: 'GSG-P06', name: 'Fleet & LR Tracking System', clientId: 'CLT-007', leadId: '', quotationId: 'QTN-2026-007', receivedDate: '2026-11-29', approvalDate: '2026-12-01', startDate: '2026-12-04', expectedDelivery: '2027-02-15', actualDelivery: '', amount: 442500, manager: 'Ananya Deshmukh', team: ['Ananya Deshmukh', 'Karthik Subramanian'], priority: 'High', status: 'Planning', progress: 22, description: 'Logistics consignment LR, POD & driver tracking system.' },
      { id: 'PRJ-007', code: 'GSG-P07', name: 'Spice Mart E-Commerce Store', clientId: 'CLT-008', leadId: '', quotationId: 'QTN-2026-008', receivedDate: '2026-12-04', approvalDate: '2026-12-05', startDate: '2026-12-07', expectedDelivery: '2026-12-28', actualDelivery: '', amount: 135700, manager: 'Vikramaditya Nair', team: ['Sneha Kulkarni', 'Arjun Verma'], priority: 'Medium', status: 'In Progress', progress: 45, description: 'Online spice store with Razorpay checkout and shipping integration.' },
      { id: 'PRJ-008', code: 'GSG-P08', name: 'ABC Employee Intranet Upgrade', clientId: 'CLT-001', leadId: '', quotationId: '', receivedDate: '2026-09-01', approvalDate: '2026-09-03', startDate: '2026-09-05', expectedDelivery: '2026-10-05', actualDelivery: '2026-10-04', amount: 145000, manager: 'Vikramaditya Nair', team: ['Sneha Kulkarni', 'Arjun Verma'], priority: 'Low', status: 'Completed', progress: 100, description: 'Internal HR noticeboard & leave request portal.' },
      { id: 'PRJ-009', code: 'GSG-P09', name: 'Apex Pharma B2B Portal', clientId: 'CLT-006', leadId: '', quotationId: 'QTN-2026-006', receivedDate: '2026-11-22', approvalDate: '2026-11-25', startDate: '2026-11-28', expectedDelivery: '2026-12-14', actualDelivery: '', amount: 324500, manager: 'Ananya Deshmukh', team: ['Ananya Deshmukh', 'Arjun Verma'], priority: 'Critical', status: 'On Hold', progress: 35, description: 'Chemist B2B ordering portal awaiting client GST API credentials.' },
      { id: 'PRJ-010', code: 'GSG-P10', name: 'Patel Infra Client Portal', clientId: 'CLT-009', leadId: '', quotationId: 'QTN-2026-009', receivedDate: '2026-12-10', approvalDate: '2026-12-12', startDate: '2026-12-15', expectedDelivery: '2027-02-20', actualDelivery: '', amount: 377600, manager: 'Vikramaditya Nair', team: ['Vikramaditya Nair', 'Sneha Kulkarni'], priority: 'Medium', status: 'New', progress: 10, description: 'Property buyer document & payment schedule portal.' }
    ],

    modules: [
      { id: 'MOD-001', projectId: 'PRJ-001', name: 'UI/UX & Responsive Frontend', description: 'Corporate pages, animations & mobile optimization.', employees: ['Sneha Kulkarni'], startDate: '2026-10-10', deadline: '2026-11-05', priority: 'High', budget: 90000, progress: 100, status: 'Completed' },
      { id: 'MOD-002', projectId: 'PRJ-001', name: 'Investor Relations CMS', description: 'Quarterly PDF reports & press release backend.', employees: ['Arjun Verma'], startDate: '2026-10-25', deadline: '2026-11-20', priority: 'Medium', budget: 85000, progress: 100, status: 'Completed' },
      { id: 'MOD-003', projectId: 'PRJ-002', name: 'Student Admission & SIS', description: 'Student profiles, class allocation & TC generation.', employees: ['Ananya Deshmukh', 'Arjun Verma'], startDate: '2026-10-22', deadline: '2026-11-30', priority: 'High', budget: 180000, progress: 100, status: 'Completed' },
      { id: 'MOD-004', projectId: 'PRJ-002', name: 'Online Fee & GST Billing', description: 'Term fee plans, late fines & Razorpay receipts.', employees: ['Ananya Deshmukh'], startDate: '2026-11-15', deadline: '2026-12-20', priority: 'Critical', budget: 190000, progress: 75, status: 'In Progress' },
      { id: 'MOD-005', projectId: 'PRJ-002', name: 'Biometric & Parent Portal', description: 'Daily SMS/WhatsApp absent alerts & marksheet view.', employees: ['Sneha Kulkarni', 'Arjun Verma'], startDate: '2026-12-01', deadline: '2027-01-10', priority: 'High', budget: 160000, progress: 35, status: 'In Progress' },
      { id: 'MOD-006', projectId: 'PRJ-003', name: 'Warehouse & Stock Master', description: 'Multi-godown stock transfers & reorder alerts.', employees: ['Ananya Deshmukh'], startDate: '2026-10-28', deadline: '2026-11-25', priority: 'High', budget: 160000, progress: 100, status: 'Completed' },
      { id: 'MOD-007', projectId: 'PRJ-003', name: 'Barcode Billing & Tally Sync', description: 'POS barcode scan & Tally XML voucher export.', employees: ['Arjun Verma'], startDate: '2026-11-18', deadline: '2026-12-08', priority: 'Critical', budget: 180000, progress: 70, status: 'Testing' },
      { id: 'MOD-008', projectId: 'PRJ-004', name: 'Flutter Storefront & Cart', description: 'Product filters, size guide & wishlist.', employees: ['Karthik Subramanian', 'Sneha Kulkarni'], startDate: '2026-11-08', deadline: '2026-12-22', priority: 'High', budget: 240000, progress: 80, status: 'In Progress' },
      { id: 'MOD-009', projectId: 'PRJ-004', name: 'Checkout, Wallet & Push Alerts', description: 'UPI intent checkout, order tracking & FCM.', employees: ['Karthik Subramanian', 'Ananya Deshmukh'], startDate: '2026-12-01', deadline: '2027-01-20', priority: 'High', budget: 220000, progress: 30, status: 'In Progress' },
      { id: 'MOD-010', projectId: 'PRJ-005', name: 'Donor & 80G Compliance', description: 'Automated 80G PDF certificates & donor ledger.', employees: ['Arjun Verma'], startDate: '2026-11-15', deadline: '2026-12-10', priority: 'High', budget: 170000, progress: 90, status: 'Client Review' },
      { id: 'MOD-011', projectId: 'PRJ-006', name: 'Consignment LR & POD', description: 'Lorry receipt generation & digital POD upload.', employees: ['Ananya Deshmukh'], startDate: '2026-12-04', deadline: '2027-01-15', priority: 'High', budget: 210000, progress: 25, status: 'In Progress' },
      { id: 'MOD-012', projectId: 'PRJ-007', name: 'E-Commerce Theme & Checkout', description: 'Spice catalog, weight variants & Shiprocket sync.', employees: ['Sneha Kulkarni'], startDate: '2026-12-07', deadline: '2026-12-26', priority: 'Medium', budget: 95000, progress: 45, status: 'In Progress' }
    ],

    milestones: [
      { id: 'MLS-001', projectId: 'PRJ-002', title: 'Phase 1: Student SIS UAT', dueDate: '2026-11-30', amount: 212400, status: 'Completed' },
      { id: 'MLS-002', projectId: 'PRJ-002', title: 'Phase 2: Fee & Billing Go-Live', dueDate: '2026-12-22', amount: 212400, status: 'In Progress' },
      { id: 'MLS-003', projectId: 'PRJ-003', title: 'Tally Export & Barcode UAT', dueDate: '2026-12-10', amount: 159300, status: 'Delayed' },
      { id: 'MLS-004', projectId: 'PRJ-004', title: 'Beta APK & iOS TestFlight', dueDate: '2026-12-28', amount: 214760, status: 'Pending' },
      { id: 'MLS-005', projectId: 'PRJ-005', title: 'Final UAT Sign-off', dueDate: '2026-12-12', amount: 162500, status: 'Pending' }
    ],

    tasks: [
      { id: 'TSK-101', projectId: 'PRJ-002', moduleId: 'MOD-004', title: 'Design Fee Structure & Concession Schema', description: 'Support sibling discount & transport slab.', assignees: ['Ananya Deshmukh'], startDate: '2026-11-16', deadline: '2026-11-24', estHours: 16, actualHours: 14, priority: 'High', status: 'Done', delayed: false, carryForward: false, subtasks: [{ title: 'Create migration', done: true }, { title: 'Seed sample slabs', done: true }], comments: ['Reviewed by Vikram'] },
      { id: 'TSK-102', projectId: 'PRJ-002', moduleId: 'MOD-004', title: 'Integrate Razorpay Webhook for Fee Receipts', description: 'Auto-generate PDF receipt on payment.captured.', assignees: ['Ananya Deshmukh'], startDate: '2026-12-01', deadline: '2026-12-14', estHours: 20, actualHours: 22, priority: 'Critical', status: 'In Progress', delayed: true, carryForward: true, subtasks: [{ title: 'Signature verification', done: true }, { title: 'Retry queue', done: false }], comments: ['Sandbox keys tested'] },
      { id: 'TSK-103', projectId: 'PRJ-002', moduleId: 'MOD-005', title: 'Build Parent Dashboard UI', description: 'Responsive attendance calendar & fee dues card.', assignees: ['Sneha Kulkarni'], startDate: '2026-12-05', deadline: '2026-12-18', estHours: 24, actualHours: 12, priority: 'High', status: 'In Progress', delayed: false, carryForward: false, subtasks: [{ title: 'Attendance widget', done: true }, { title: 'Fee history table', done: false }], comments: [] },
      { id: 'TSK-104', projectId: 'PRJ-002', moduleId: 'MOD-005', title: 'Biometric Device Sync Cron', description: 'Pull punch logs every 15 mins via REST API.', assignees: ['Arjun Verma'], startDate: '2026-12-08', deadline: '2026-12-20', estHours: 18, actualHours: 4, priority: 'Medium', status: 'To Do', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-105', projectId: 'PRJ-003', moduleId: 'MOD-007', title: 'Tally Prime XML Export Generator', description: 'Generate sales & purchase voucher XML.', assignees: ['Arjun Verma'], startDate: '2026-11-25', deadline: '2026-12-08', estHours: 24, actualHours: 28, priority: 'Critical', status: 'Review', delayed: true, carryForward: true, subtasks: [{ title: 'Sales voucher XML', done: true }, { title: 'GST ledger mapping', done: true }], comments: ['Tested with Sharma Industries CA'] },
      { id: 'TSK-106', projectId: 'PRJ-003', moduleId: 'MOD-007', title: 'Thermal Barcode Label Print CSS', description: '50mm x 25mm thermal sticker layout.', assignees: ['Sneha Kulkarni'], startDate: '2026-12-02', deadline: '2026-12-10', estHours: 8, actualHours: 8, priority: 'High', status: 'Done', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-107', projectId: 'PRJ-004', moduleId: 'MOD-008', title: 'Flutter Product Listing & Filter Drawer', description: 'Category, size, color & price range filters.', assignees: ['Karthik Subramanian'], startDate: '2026-11-12', deadline: '2026-11-28', estHours: 28, actualHours: 26, priority: 'High', status: 'Done', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-108', projectId: 'PRJ-004', moduleId: 'MOD-008', title: 'Wishlist & Size Guide Bottom Sheet', description: 'Interactive size chart for ethnic & western wear.', assignees: ['Sneha Kulkarni'], startDate: '2026-12-01', deadline: '2026-12-14', estHours: 14, actualHours: 15, priority: 'Medium', status: 'Review', delayed: true, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-109', projectId: 'PRJ-004', moduleId: 'MOD-009', title: 'UPI Intent & Razorpay Flutter SDK', description: 'GPay, PhonePe, Paytm deep link handling.', assignees: ['Karthik Subramanian'], startDate: '2026-12-06', deadline: '2026-12-22', estHours: 22, actualHours: 10, priority: 'Critical', status: 'In Progress', delayed: false, carryForward: false, subtasks: [{ title: 'Android intent manifest', done: true }, { title: 'iOS URL scheme', done: false }], comments: [] },
      { id: 'TSK-110', projectId: 'PRJ-004', moduleId: 'MOD-009', title: 'Order Tracking Timeline API', description: 'Shiprocket webhook to push notification.', assignees: ['Ananya Deshmukh'], startDate: '2026-12-10', deadline: '2026-12-26', estHours: 16, actualHours: 2, priority: 'Medium', status: 'To Do', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-111', projectId: 'PRJ-005', moduleId: 'MOD-010', title: '80G PDF Certificate Template', description: 'Auto-numbered PDF with digital signature.', assignees: ['Arjun Verma'], startDate: '2026-11-20', deadline: '2026-12-05', estHours: 12, actualHours: 12, priority: 'High', status: 'Done', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-112', projectId: 'PRJ-005', moduleId: 'MOD-010', title: 'Donor Annual Summary Emailer', description: 'Batch email 80G statements for FY 25-26.', assignees: ['Arjun Verma'], startDate: '2026-12-06', deadline: '2026-12-12', estHours: 10, actualHours: 9, priority: 'Medium', status: 'Review', delayed: true, carryForward: true, subtasks: [], comments: ['Awaiting Manoj approval'] },
      { id: 'TSK-113', projectId: 'PRJ-006', moduleId: 'MOD-011', title: 'LR Numbering & Consignment Form', description: 'Branch-wise LR series and GST e-way fields.', assignees: ['Ananya Deshmukh'], startDate: '2026-12-05', deadline: '2026-12-20', estHours: 20, actualHours: 8, priority: 'High', status: 'In Progress', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-114', projectId: 'PRJ-006', moduleId: 'MOD-011', title: 'Driver POD Camera Upload Screen', description: 'Compress and upload signed delivery challan.', assignees: ['Karthik Subramanian'], startDate: '2026-12-12', deadline: '2026-12-28', estHours: 16, actualHours: 0, priority: 'Medium', status: 'To Do', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-115', projectId: 'PRJ-007', moduleId: 'MOD-012', title: 'Spice Weight Variant Selector', description: '100g, 250g, 500g, 1kg dynamic pricing.', assignees: ['Sneha Kulkarni'], startDate: '2026-12-08', deadline: '2026-12-17', estHours: 12, actualHours: 9, priority: 'High', status: 'In Progress', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-116', projectId: 'PRJ-007', moduleId: 'MOD-012', title: 'Pincode Serviceability Checker', description: 'Check COD & prepaid delivery SLA.', assignees: ['Arjun Verma'], startDate: '2026-12-11', deadline: '2026-12-21', estHours: 10, actualHours: 0, priority: 'Medium', status: 'To Do', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-117', projectId: 'PRJ-001', moduleId: 'MOD-001', title: 'Home & Services Page Responsive QA', description: 'Cross-browser QA on Safari, Chrome & Edge.', assignees: ['Sneha Kulkarni'], startDate: '2026-10-28', deadline: '2026-11-04', estHours: 10, actualHours: 10, priority: 'High', status: 'Done', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-118', projectId: 'PRJ-001', moduleId: 'MOD-002', title: 'Investor PDF Upload & Archive', description: 'Year-wise financial disclosures.', assignees: ['Arjun Verma'], startDate: '2026-11-01', deadline: '2026-11-15', estHours: 12, actualHours: 11, priority: 'Medium', status: 'Done', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-119', projectId: 'PRJ-002', moduleId: 'MOD-003', title: 'Student Bulk CSV Importer', description: 'Import 1,800 students with validation.', assignees: ['Arjun Verma'], startDate: '2026-11-01', deadline: '2026-11-12', estHours: 14, actualHours: 16, priority: 'High', status: 'Done', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-120', projectId: 'PRJ-002', moduleId: 'MOD-003', title: 'Transfer Certificate PDF Generator', description: 'School letterhead & serial number.', assignees: ['Ananya Deshmukh'], startDate: '2026-11-14', deadline: '2026-11-25', estHours: 10, actualHours: 9, priority: 'Medium', status: 'Done', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-121', projectId: 'PRJ-003', moduleId: 'MOD-006', title: 'Multi-Warehouse Stock Ledger', description: 'FIFO batch valuation & opening stock.', assignees: ['Ananya Deshmukh'], startDate: '2026-10-30', deadline: '2026-11-14', estHours: 24, actualHours: 24, priority: 'High', status: 'Done', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-122', projectId: 'PRJ-003', moduleId: 'MOD-006', title: 'Low Stock WhatsApp Alert Job', description: 'Daily 9 AM digest to warehouse manager.', assignees: ['Arjun Verma'], startDate: '2026-11-15', deadline: '2026-11-22', estHours: 8, actualHours: 7, priority: 'Low', status: 'Done', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-123', projectId: 'PRJ-004', moduleId: 'MOD-008', title: 'Firebase OTP Login Flow', description: 'Indian +91 mobile OTP authentication.', assignees: ['Karthik Subramanian'], startDate: '2026-11-09', deadline: '2026-11-16', estHours: 12, actualHours: 11, priority: 'High', status: 'Done', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-124', projectId: 'PRJ-004', moduleId: 'MOD-008', title: 'Coupon & Promo Code Engine', description: 'Flat & percentage discounts with min cart.', assignees: ['Ananya Deshmukh'], startDate: '2026-11-20', deadline: '2026-12-02', estHours: 14, actualHours: 14, priority: 'Medium', status: 'Done', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-125', projectId: 'PRJ-005', moduleId: 'MOD-010', title: 'Volunteer Attendance & Task Log', description: 'Mobile-friendly web form for field staff.', assignees: ['Sneha Kulkarni'], startDate: '2026-11-22', deadline: '2026-12-03', estHours: 16, actualHours: 15, priority: 'Medium', status: 'Done', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-126', projectId: 'PRJ-009', moduleId: 'MOD-006', title: 'Chemist Drug License Upload', description: 'Verify license expiry before order.', assignees: ['Ananya Deshmukh'], startDate: '2026-12-01', deadline: '2026-12-10', estHours: 12, actualHours: 14, priority: 'High', status: 'In Progress', delayed: true, carryForward: true, subtasks: [], comments: ['Blocked on client sample data'] },
      { id: 'TSK-127', projectId: 'PRJ-009', moduleId: 'MOD-006', title: 'Batch Expiry Return Note API', description: 'Credit note workflow for near-expiry stock.', assignees: ['Arjun Verma'], startDate: '2026-12-05', deadline: '2026-12-13', estHours: 16, actualHours: 6, priority: 'Medium', status: 'To Do', delayed: true, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-128', projectId: 'PRJ-010', moduleId: 'MOD-001', title: 'Requirement & Wireframe Sign-off', description: 'Prepare Figma wireframes for buyer portal.', assignees: ['Sneha Kulkarni'], startDate: '2026-12-15', deadline: '2026-12-23', estHours: 16, actualHours: 4, priority: 'High', status: 'In Progress', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-129', projectId: 'PRJ-002', moduleId: 'MOD-004', title: 'Defaulter SMS & WhatsApp Reminder', description: 'Schedule monthly fee reminders.', assignees: ['Arjun Verma'], startDate: '2026-12-12', deadline: '2026-12-21', estHours: 10, actualHours: 3, priority: 'Medium', status: 'To Do', delayed: false, carryForward: false, subtasks: [], comments: [] },
      { id: 'TSK-130', projectId: 'PRJ-007', moduleId: 'MOD-012', title: 'Razorpay & GST Invoice Sync', description: 'Generate B2C tax invoice per order.', assignees: ['Ananya Deshmukh'], startDate: '2026-12-14', deadline: '2026-12-24', estHours: 12, actualHours: 2, priority: 'High', status: 'To Do', delayed: false, carryForward: false, subtasks: [], comments: [] }
    ],

    attendance: [
      { id: 'ATT-001', employeeId: 'EMP-001', date: '2026-12-16', checkIn: '09:28', checkOut: '18:40', status: 'Present', manual: false, reason: '', remarks: '' },
      { id: 'ATT-002', employeeId: 'EMP-002', date: '2026-12-16', checkIn: '09:35', checkOut: '18:30', status: 'Present', manual: false, reason: '', remarks: '' },
      { id: 'ATT-003', employeeId: 'EMP-003', date: '2026-12-16', checkIn: '10:02', checkOut: '19:10', status: 'Present', manual: false, reason: '', remarks: '' },
      { id: 'ATT-004', employeeId: 'EMP-004', date: '2026-12-16', checkIn: '10:15', checkOut: '19:00', status: 'Late', manual: true, reason: 'Client call from home before commute', remarks: 'Approved by Vikramaditya' },
      { id: 'ATT-005', employeeId: 'EMP-005', date: '2026-12-16', checkIn: '09:58', checkOut: '19:05', status: 'Present', manual: false, reason: '', remarks: '' },
      { id: 'ATT-006', employeeId: 'EMP-006', date: '2026-12-16', checkIn: '09:30', checkOut: '14:00', status: 'Half Day', manual: true, reason: 'Medical appointment in afternoon', remarks: 'Half day approved' },
      { id: 'ATT-007', employeeId: 'EMP-007', date: '2026-12-16', checkIn: '10:05', checkOut: '19:00', status: 'Present', manual: false, reason: '', remarks: '' },
      { id: 'ATT-008', employeeId: 'EMP-008', date: '2026-12-16', checkIn: '09:25', checkOut: '18:10', status: 'Present', manual: false, reason: '', remarks: '' }
    ],

    leaves: [
      { id: 'LVE-001', employeeId: 'EMP-006', type: 'Casual Leave', fromDate: '2026-12-18', toDate: '2026-12-19', days: 2, reason: 'Family function in Pune', status: 'Pending' },
      { id: 'LVE-002', employeeId: 'EMP-007', type: 'Sick Leave', fromDate: '2026-12-10', toDate: '2026-12-11', days: 2, reason: 'Viral fever', status: 'Approved' },
      { id: 'LVE-003', employeeId: 'EMP-005', type: 'Earned Leave', fromDate: '2026-12-24', toDate: '2026-12-26', days: 3, reason: 'Year-end travel', status: 'Pending' }
    ],

    workReports: [
      { id: 'WR-001', date: '2026-12-16', employeeId: 'EMP-004', projectId: 'PRJ-002', taskId: 'TSK-102', hours: 6.5, summary: 'Completed Razorpay webhook signature validation and tested fee receipt PDF generation.' },
      { id: 'WR-002', date: '2026-12-16', employeeId: 'EMP-005', projectId: 'PRJ-004', taskId: 'TSK-109', hours: 7.0, summary: 'Integrated Android UPI intent flow for GPay and PhonePe.' },
      { id: 'WR-003', date: '2026-12-16', employeeId: 'EMP-006', projectId: 'PRJ-002', taskId: 'TSK-103', hours: 4.5, summary: 'Built parent dashboard attendance calendar UI.' },
      { id: 'WR-004', date: '2026-12-16', employeeId: 'EMP-007', projectId: 'PRJ-003', taskId: 'TSK-105', hours: 7.5, summary: 'Resolved Tally XML GST ledger mapping edge cases.' }
    ],

    payments: [
      { id: 'PAY-1001', clientId: 'CLT-001', projectId: 'PRJ-001', amount: 94400, date: '2026-10-08', dueDate: '2026-10-08', mode: 'Bank Transfer', reference: 'NEFT/HDFC/882104', status: 'Confirmed', notes: '40% Advance' },
      { id: 'PAY-1002', clientId: 'CLT-001', projectId: 'PRJ-001', amount: 94400, date: '2026-11-12', dueDate: '2026-11-12', mode: 'Bank Transfer', reference: 'RTGS/HDFC/991245', status: 'Confirmed', notes: '40% Beta Milestone' },
      { id: 'PAY-1003', clientId: 'CLT-001', projectId: 'PRJ-001', amount: 47200, date: '2026-11-26', dueDate: '2026-11-25', mode: 'UPI', reference: 'UPI/432198761234', status: 'Confirmed', notes: '20% Final Settlement' },
      { id: 'PAY-1004', clientId: 'CLT-003', projectId: 'PRJ-002', amount: 354000, date: '2026-10-20', dueDate: '2026-10-20', mode: 'Cheque', reference: 'CHQ-441022-SBI', status: 'Confirmed', notes: '50% Advance' },
      { id: 'PAY-1005', clientId: 'CLT-003', projectId: 'PRJ-002', amount: 150000, date: '2026-12-02', dueDate: '2026-12-01', mode: 'Bank Transfer', reference: 'NEFT/SBI/774512', status: 'Confirmed', notes: 'Part Phase 2' },
      { id: 'PAY-1006', clientId: 'CLT-002', projectId: 'PRJ-003', amount: 212400, date: '2026-10-26', dueDate: '2026-10-26', mode: 'Bank Transfer', reference: 'NEFT/ICICI/551209', status: 'Confirmed', notes: '40% Advance' },
      { id: 'PAY-1007', clientId: 'CLT-002', projectId: 'PRJ-003', amount: 150000, date: '2026-11-28', dueDate: '2026-11-30', mode: 'Bank Transfer', reference: 'IMPS/ICICI/664321', status: 'Confirmed', notes: 'Module 1 & 2' },
      { id: 'PAY-1008', clientId: 'CLT-004', projectId: 'PRJ-004', amount: 214760, date: '2026-11-06', dueDate: '2026-11-06', mode: 'UPI', reference: 'UPI/998877665544', status: 'Confirmed', notes: '35% Advance' },
      { id: 'PAY-1009', clientId: 'CLT-004', projectId: 'PRJ-004', amount: 100000, date: '2026-12-05', dueDate: '2026-12-05', mode: 'Bank Transfer', reference: 'NEFT/AXIS/331122', status: 'Confirmed', notes: 'Storefront Beta' },
      { id: 'PAY-1010', clientId: 'CLT-005', projectId: 'PRJ-005', amount: 162500, date: '2026-11-13', dueDate: '2026-11-13', mode: 'Bank Transfer', reference: 'NEFT/KOTAK/119988', status: 'Confirmed', notes: '50% Advance' },
      { id: 'PAY-1011', clientId: 'CLT-007', projectId: 'PRJ-006', amount: 177000, date: '2026-12-02', dueDate: '2026-12-02', mode: 'Cheque', reference: 'CHQ-889012-PNB', status: 'Confirmed', notes: '40% Advance' },
      { id: 'PAY-1012', clientId: 'CLT-008', projectId: 'PRJ-007', amount: 67850, date: '2026-12-06', dueDate: '2026-12-06', mode: 'UPI', reference: 'UPI/554433221100', status: 'Confirmed', notes: '50% Advance' },
      { id: 'PAY-1013', clientId: 'CLT-001', projectId: 'PRJ-008', amount: 145000, date: '2026-10-05', dueDate: '2026-10-05', mode: 'Bank Transfer', reference: 'NEFT/HDFC/771234', status: 'Confirmed', notes: 'Full Payment' },
      { id: 'PAY-1014', clientId: 'CLT-006', projectId: 'PRJ-009', amount: 129800, date: '2026-11-26', dueDate: '2026-11-26', mode: 'Bank Transfer', reference: 'NEFT/AXIS/908070', status: 'Confirmed', notes: '40% Advance' },
      { id: 'PAY-1015', clientId: 'CLT-009', projectId: 'PRJ-010', amount: 100000, date: '2026-12-13', dueDate: '2026-12-15', mode: 'Bank Transfer', reference: 'RTGS/HDFC/102030', status: 'Confirmed', notes: 'Booking Advance' }
    ],

    invoices: [
      { id: 'INV-2026-001', clientId: 'CLT-001', projectId: 'PRJ-001', date: '2026-11-24', dueDate: '2026-11-30', items: [{ name: 'Company Website Development (Final)', qty: 1, unitPrice: 200000 }], discount: 0, gstEnabled: true, gstPercent: 18, paymentStatus: 'Paid' },
      { id: 'INV-2026-002', clientId: 'CLT-003', projectId: 'PRJ-002', date: '2026-10-20', dueDate: '2026-10-30', items: [{ name: 'School ERP Software - Phase 1', qty: 1, unitPrice: 300000 }], discount: 0, gstEnabled: true, gstPercent: 18, paymentStatus: 'Paid' },
      { id: 'INV-2026-003', clientId: 'CLT-003', projectId: 'PRJ-002', date: '2026-12-01', dueDate: '2026-12-15', items: [{ name: 'School ERP Software - Phase 2 Milestone', qty: 1, unitPrice: 300000 }], discount: 0, gstEnabled: true, gstPercent: 18, paymentStatus: 'Partially Paid' },
      { id: 'INV-2026-004', clientId: 'CLT-002', projectId: 'PRJ-003', date: '2026-11-28', dueDate: '2026-12-12', items: [{ name: 'Inventory Management System - UAT Billing', qty: 1, unitPrice: 450000 }], discount: 0, gstEnabled: true, gstPercent: 18, paymentStatus: 'Partially Paid' },
      { id: 'INV-2026-005', clientId: 'CLT-004', projectId: 'PRJ-004', date: '2026-11-06', dueDate: '2026-11-20', items: [{ name: 'Mobile Application - Milestone 1 & 2', qty: 1, unitPrice: 266746 }], discount: 0, gstEnabled: true, gstPercent: 18, paymentStatus: 'Paid' },
      { id: 'INV-2026-006', clientId: 'CLT-005', projectId: 'PRJ-005', date: '2026-11-13', dueDate: '2026-12-18', items: [{ name: 'CRM Development - NGO Suite', qty: 1, unitPrice: 325000 }], discount: 0, gstEnabled: false, gstPercent: 0, paymentStatus: 'Partially Paid' },
      { id: 'INV-2026-007', clientId: 'CLT-007', projectId: 'PRJ-006', date: '2026-12-02', dueDate: '2026-12-20', items: [{ name: 'Fleet & LR Tracking System - Advance', qty: 1, unitPrice: 150000 }], discount: 0, gstEnabled: true, gstPercent: 18, paymentStatus: 'Paid' },
      { id: 'INV-2026-008', clientId: 'CLT-008', projectId: 'PRJ-007', date: '2026-12-06', dueDate: '2026-12-25', items: [{ name: 'Spice Mart E-Commerce Store', qty: 1, unitPrice: 115000 }], discount: 0, gstEnabled: true, gstPercent: 18, paymentStatus: 'Partially Paid' },
      { id: 'INV-2026-009', clientId: 'CLT-001', projectId: 'PRJ-008', date: '2026-10-04', dueDate: '2026-10-10', items: [{ name: 'Employee Intranet Upgrade', qty: 1, unitPrice: 145000 }], discount: 0, gstEnabled: false, gstPercent: 0, paymentStatus: 'Paid' },
      { id: 'INV-2026-010', clientId: 'CLT-006', projectId: 'PRJ-009', date: '2026-11-26', dueDate: '2026-12-10', items: [{ name: 'Apex Pharma B2B Portal - Advance', qty: 1, unitPrice: 110000 }], discount: 0, gstEnabled: true, gstPercent: 18, paymentStatus: 'Paid' }
    ],

    expenses: [
      { id: 'EXP-001', projectId: 'PRJ-001', category: 'Cloud Hosting & Domain', description: 'AWS EC2 & Route53 Annual', amount: 18500, date: '2026-10-15', mode: 'Bank Transfer', status: 'Approved' },
      { id: 'EXP-002', projectId: 'PRJ-002', category: 'Third-Party APIs', description: 'SMS & WhatsApp Business API Credits', amount: 14000, date: '2026-11-05', mode: 'UPI', status: 'Approved' },
      { id: 'EXP-003', projectId: 'PRJ-002', category: 'Travel & Onsite', description: 'Gurugram school onsite deployment visit', amount: 6200, date: '2026-11-22', mode: 'Cash', status: 'Approved' },
      { id: 'EXP-004', projectId: 'PRJ-003', category: 'Hardware / Testing', description: 'Barcode scanner test unit', amount: 4800, date: '2026-11-10', mode: 'UPI', status: 'Approved' },
      { id: 'EXP-005', projectId: 'PRJ-004', category: 'Software Licenses', description: 'Apple Developer & Play Console fees', amount: 10500, date: '2026-11-18', mode: 'Bank Transfer', status: 'Approved' },
      { id: 'EXP-006', projectId: 'PRJ-004', category: 'UI/UX Assets', description: 'Premium illustration & icon pack', amount: 4200, date: '2026-11-12', mode: 'UPI', status: 'Approved' },
      { id: 'EXP-007', projectId: 'PRJ-005', category: 'Cloud Hosting & Domain', description: 'DigitalOcean Droplet & Managed DB', amount: 9600, date: '2026-11-20', mode: 'Bank Transfer', status: 'Approved' },
      { id: 'EXP-008', projectId: 'PRJ-006', category: 'Third-Party APIs', description: 'Google Maps Distance Matrix Credits', amount: 12000, date: '2026-12-08', mode: 'Bank Transfer', status: 'Pending' },
      { id: 'EXP-009', projectId: 'PRJ-007', category: 'UI/UX Assets', description: 'E-commerce theme & font license', amount: 5500, date: '2026-12-09', mode: 'UPI', status: 'Approved' },
      { id: 'EXP-010', projectId: '', category: 'Office & Operations', description: 'Noida office internet & power backup', amount: 15800, date: '2026-12-01', mode: 'Bank Transfer', status: 'Approved' }
    ],

    whatsappTemplates: [
      { id: 'WTP-01', name: 'Lead Follow-up', body: 'Hello {client_name}, thank you for connecting with GSG WebSoft Solutions regarding {project_name}. Let us know a convenient time for a quick call today.' },
      { id: 'WTP-02', name: 'Quotation Sent', body: 'Dear {client_name}, we have shared the quotation for {project_name}. Please review and let us know if you need any customizations.' },
      { id: 'WTP-03', name: 'Quotation Follow-up', body: 'Hi {client_name}, following up on our quotation for {project_name}. Our team is ready to start as soon as you approve.' },
      { id: 'WTP-04', name: 'Project Progress', body: 'Hello {client_name}, update on {project_name}: current progress is {project_progress}%. Expected delivery date is {delivery_date}.' },
      { id: 'WTP-05', name: 'Pending Work', body: 'Hi {client_name}, for {project_name} ({project_progress}% complete), we have {pending_tasks} pending tasks remaining before delivery on {delivery_date}.' },
      { id: 'WTP-06', name: 'Payment Reminder', body: 'Dear {client_name}, gentle reminder regarding pending payment of {pending_amount} for {project_name} (Due: {due_date}). Kindly share UTR once transferred.' },
      { id: 'WTP-07', name: 'Invoice Shared', body: 'Hello {client_name}, your tax invoice for {project_name} has been generated. Pending balance: {pending_amount}, Due Date: {due_date}.' },
      { id: 'WTP-08', name: 'Project Completed', body: 'Congratulations {client_name}! {project_name} is now 100% completed and ready for handover. Thank you for partnering with GSG WebSoft Solutions.' }
    ],

    whatsappHistory: [
      { id: 'WA-001', date: '2026-12-16 11:20', clientId: 'CLT-003', template: 'Project Progress', phone: '919811433445', message: 'Hello Dr. Kavita Joshi, update on School ERP Software: current progress is 68%. Expected delivery date is 2027-01-15.' },
      { id: 'WA-002', date: '2026-12-15 16:45', clientId: 'CLT-002', template: 'Payment Reminder', phone: '919829022334', message: 'Dear Rajesh Sharma, gentle reminder regarding pending payment of ₹1,68,600 for Inventory Management System (Due: 2026-12-12).' },
      { id: 'WA-003', date: '2026-12-14 14:10', clientId: 'CLT-005', template: 'Pending Work', phone: '919818555667', message: 'Hi Manoj Tiwari, for CRM Development (90% complete), we have 1 pending tasks remaining before delivery on 2026-12-12.' }
    ],

    reminders: [
      { id: 'REM-001', title: 'Follow up with Singhania Motors on QTN-2026-006', category: 'Quotation Follow-up', dueDate: '2026-12-16', time: '11:00', related: 'LD-1006', status: 'Pending' },
      { id: 'REM-002', title: 'Payment due from Bright Future School (Phase 2)', category: 'Payment Due', dueDate: '2026-12-16', time: '15:00', related: 'PRJ-002', status: 'Pending' },
      { id: 'REM-003', title: 'Follow up with Kulkarni Builders', category: 'Lead Follow-up', dueDate: '2026-12-16', time: '17:00', related: 'LD-1010', status: 'Pending' },
      { id: 'REM-004', title: 'Weekly Client Update - Royal Fashion App', category: 'Weekly Client Update', dueDate: '2026-12-17', time: '10:30', related: 'PRJ-004', status: 'Pending' },
      { id: 'REM-005', title: 'Bhatia Dental Clinics Design Call', category: 'Lead Follow-up', dueDate: '2026-12-17', time: '14:00', related: 'LD-1007', status: 'Pending' },
      { id: 'REM-006', title: 'Sharma Industries Tally XML UAT Sign-off', category: 'Project Deadline', dueDate: '2026-12-10', time: '18:00', related: 'PRJ-003', status: 'Pending' },
      { id: 'REM-007', title: 'Conserve India 80G Emailer Deadline', category: 'Task Deadline', dueDate: '2026-12-12', time: '18:00', related: 'TSK-112', status: 'Pending' },
      { id: 'REM-008', title: 'Spice Mart Weight Variant Review', category: 'Task Deadline', dueDate: '2026-12-17', time: '16:00', related: 'TSK-115', status: 'Pending' },
      { id: 'REM-009', title: 'Khanna Exports Discovery Follow-up', category: 'Lead Follow-up', dueDate: '2026-12-18', time: '11:30', related: 'LD-1008', status: 'Pending' },
      { id: 'REM-010', title: 'ABC Technologies Final Handover', category: 'Project Deadline', dueDate: '2026-11-24', time: '17:00', related: 'PRJ-001', status: 'Completed' }
    ],

    notifications: [
      { id: 'NTF-01', title: '3 Tasks Delayed', text: 'TSK-102, TSK-105, and TSK-112 have passed their target deadlines.', time: '10 mins ago', unread: true, type: 'danger' },
      { id: 'NTF-02', title: 'Payment Received', text: '₹1,00,000 received from Patel Infra Developers via RTGS.', time: '2 hours ago', unread: true, type: 'success' },
      { id: 'NTF-03', title: 'Leave Request', text: 'Sneha Kulkarni applied for 2 days Casual Leave.', time: '4 hours ago', unread: true, type: 'warning' },
      { id: 'NTF-04', title: 'Quotation Sent', text: 'QTN-2026-006 shared with Apex Pharma Distributors.', time: 'Yesterday', unread: false, type: 'info' }
    ],

    auditLogs: [
      { id: 'AUD-01', timestamp: '2026-12-16 18:10', user: 'Raghavendra Sharma', role: 'Super Admin', action: 'Updated Company GST Settings (18%)', module: 'Settings' },
      { id: 'AUD-02', timestamp: '2026-12-16 15:40', user: 'Suresh Iyer', role: 'Accountant', action: 'Recorded Payment PAY-1015 (₹1,00,000)', module: 'Finance' },
      { id: 'AUD-03', timestamp: '2026-12-16 12:15', user: 'Vikramaditya Nair', role: 'Project Manager', action: 'Approved Manual Attendance ATT-004 for Ananya Deshmukh', module: 'Attendance' },
      { id: 'AUD-04', timestamp: '2026-12-15 17:30', user: 'Priya Malhotra', role: 'Sales Manager', action: 'Created Lead LD-1015 (Aura Fitness Studio)', module: 'CRM' }
    ],

    clientFeedback: [
      { id: 'FBK-01', clientId: 'CLT-001', projectId: 'PRJ-001', rating: 5, comment: 'Smooth delivery and clean corporate UI. Team was very responsive.', date: '2026-11-26' },
      { id: 'FBK-02', clientId: 'CLT-003', projectId: 'PRJ-002', rating: 5, comment: 'Student admission module saved our admin staff hours of manual work.', date: '2026-12-03' }
    ],

    clientMessages: [
      { id: 'MSG-01', clientId: 'CLT-001', sender: 'Amitabh Mehta', text: 'Please share the SSL renewal schedule for next year.', date: '2026-12-14 11:00', reply: 'Shared on email and uploaded under Project Documents.' },
      { id: 'MSG-02', clientId: 'CLT-003', sender: 'Dr. Kavita Joshi', text: 'When will the Parent Portal mobile view demo be ready?', date: '2026-12-16 10:15', reply: 'Scheduled for Dec 19 at 3:00 PM.' }
    ]
  };

  function clone(obj) {
    return JSON.parse(JSON.stringify(obj));
  }

  function loadDB() {
    try {
      const raw = localStorage.getItem(DB_KEY);
      if (!raw) {
        const fresh = clone(DEFAULT_DATA);
        localStorage.setItem(DB_KEY, JSON.stringify(fresh));
        return fresh;
      }
      return JSON.parse(raw);
    } catch (e) {
      return clone(DEFAULT_DATA);
    }
  }

  function saveDB(db) {
    localStorage.setItem(DB_KEY, JSON.stringify(db));
  }

  function resetDB() {
    const fresh = clone(DEFAULT_DATA);
    saveDB(fresh);
    return fresh;
  }

  function formatINR(num) {
    const n = Number(num || 0);
    return '₹' + n.toLocaleString('en-IN', { maximumFractionDigits: 0 });
  }

  function calcDocumentTotals(doc) {
    const subtotal = (doc.items || []).reduce((sum, item) => sum + (Number(item.qty || 1) * Number(item.unitPrice || 0)), 0);
    const discount = Number(doc.discount || 0);
    const taxable = Math.max(0, subtotal - discount);
    const gstAmount = doc.gstEnabled ? Math.round(taxable * (Number(doc.gstPercent || 18) / 100)) : 0;
    const grandTotal = taxable + gstAmount;
    return { subtotal, discount, taxable, gstAmount, grandTotal };
  }

  function getProjectFinancials(db, projectId) {
    const project = db.projects.find(p => p.id === projectId);
    const totalAmount = project ? Number(project.amount || 0) : 0;
    const confirmedPayments = db.payments
      .filter(p => p.projectId === projectId && p.status === 'Confirmed')
      .reduce((s, p) => s + Number(p.amount || 0), 0);
    const remainingBalance = Math.max(0, totalAmount - confirmedPayments);
    const totalExpenses = db.expenses
      .filter(e => e.projectId === projectId)
      .reduce((s, e) => s + Number(e.amount || 0), 0);
    return {
      totalAmount,
      confirmedPayments,
      remainingBalance,
      totalExpenses,
      profit: confirmedPayments - totalExpenses
    };
  }

  function nextId(list, prefix, padLen) {
    const maxNum = list.reduce((max, item) => {
      const m = String(item.id || '').match(/(\d+)$/);
      return m ? Math.max(max, parseInt(m[1], 10)) : max;
    }, 0);
    return prefix + String(maxNum + 1).padStart(padLen || 3, '0');
  }

  window.ERPData = {
    loadDB,
    saveDB,
    resetDB,
    formatINR,
    calcDocumentTotals,
    getProjectFinancials,
    nextId
  };
})(window);
