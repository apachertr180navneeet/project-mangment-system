<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Milestone;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectModule;
use App\Models\Quotation;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use App\Models\WhatsappLog;
use App\Models\WhatsappTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'navneet@gsgwebsoft.com'],
            [
                'name' => 'Navneet',
                'password' => Hash::make('demo1234'),
            ]
        );

        $clientsData = [
            ['GSG-C01', 'Amitabh Mehta', 'ABC Technologies', 'Amitabh Mehta', '9810011223', '919810011223', 'amitabh@abctech.in', '14, Okhla Phase III, New Delhi - 110020', '07AAACA1234B1Z5', 'Enterprise', 'Active'],
            ['GSG-C02', 'Rajesh Sharma', 'Sharma Industries', 'Rajesh Sharma', '9829022334', '919829022334', 'rajesh@sharmaindustries.co.in', 'Plot 88, RIICO Industrial Area, Jaipur - 302013', '08AABCS5678C1Z2', 'Manufacturing', 'Active'],
            ['GSG-C03', 'Dr. Kavita Joshi', 'Bright Future School', 'Dr. Kavita Joshi', '9811433445', '919811433445', 'principal@brightfutureschool.edu.in', 'Sector 15, Gurugram, Haryana - 122001', null, 'Education', 'Active'],
            ['GSG-C04', 'Neha Kapoor', 'Royal Fashion', 'Neha Kapoor', '9820444556', '919820444556', 'neha@royalfashion.in', 'Linking Road, Bandra West, Mumbai - 400050', '27AABCR9012D1Z9', 'Retail & E-Commerce', 'Active'],
            ['GSG-C05', 'Manoj Tiwari', 'Conserve India', 'Manoj Tiwari', '9818555667', '919818555667', 'manoj@conserveindia.org', 'Vasant Kunj, New Delhi - 110070', '07AABCC3456E1Z1', 'NGO / Enterprise', 'Active'],
            ['GSG-C06', 'Siddharth Agarwal', 'Apex Pharma Distributors', 'Siddharth Agarwal', '9831066778', '919831066778', 'siddharth@apexpharma.in', 'Salt Lake Sector V, Kolkata - 700091', '19AABCA7788F1Z3', 'Healthcare', 'Active'],
            ['GSG-C07', 'Deepak Bansal', 'Bansal Logistics Pvt Ltd', 'Deepak Bansal', '9814077889', '919814077889', 'deepak@bansallogistics.in', 'Transport Nagar, Ludhiana - 141003', '03AABCB2345G1Z7', 'Logistics', 'Active'],
            ['GSG-C08', 'Meera Nair', 'Kerala Spice Mart', 'Meera Nair', '9847088990', '919847088990', 'meera@keralaspicemart.in', 'MG Road, Ernakulam, Kochi - 682016', '32AABCK6789H1Z4', 'Retail & E-Commerce', 'Active'],
            ['GSG-C09', 'Harshvardhan Patel', 'Patel Infra Developers', 'Harshvardhan Patel', '9825099001', '919825099001', 'harsh@patelinfra.in', 'SG Highway, Ahmedabad - 380054', '24AABCP1122J1Z6', 'Real Estate', 'Active'],
            ['GSG-C10', 'Ritu Chaudhary', 'EduSpark Academy', 'Ritu Chaudhary', '9717010203', '919717010203', 'ritu@eduspark.in', 'Indirapuram, Ghaziabad - 201014', null, 'Education', 'Inactive'],
        ];

        $clients = [];
        foreach ($clientsData as $c) {
            $clients[$c[0]] = Client::create([
                'code' => $c[0], 'name' => $c[1], 'company' => $c[2], 'contact_person' => $c[3],
                'mobile' => $c[4], 'whatsapp' => $c[5], 'email' => $c[6], 'address' => $c[7],
                'gstin' => $c[8], 'type' => $c[9], 'status' => $c[10],
            ]);
        }

        $leadsData = [
            ['LD-1001', '2026-12-01', 'Amitabh Mehta', 'ABC Technologies', '9810011223', 'amitabh@abctech.in', 'Website', 'Company Website Development', 'Corporate portal redesign with investor relations & careers module.', 180000, '2026-12-17', 'Converted', 'Approved quotation QTN-2026-001'],
            ['LD-1002', '2026-12-02', 'Rajesh Sharma', 'Sharma Industries', '9829022334', 'rajesh@sharmaindustries.co.in', 'Referral', 'Inventory Management System', 'Multi-warehouse stock & barcode billing ERP.', 450000, '2026-12-18', 'Converted', 'Converted to PRJ-003'],
            ['LD-1003', '2026-12-03', 'Dr. Kavita Joshi', 'Bright Future School', '9811433445', 'principal@brightfutureschool.edu.in', 'Google Ads', 'School ERP Software', 'Complete school ERP with fee collection & attendance.', 620000, '2026-12-16', 'Converted', 'Signed annual maintenance too.'],
            ['LD-1004', '2026-12-04', 'Neha Kapoor', 'Royal Fashion', '9820444556', 'neha@royalfashion.in', 'Instagram', 'Mobile Application', 'Android & iOS D2C shopping app with Razorpay integration.', 520000, '2026-12-17', 'Converted', 'Converted to PRJ-004'],
            ['LD-1005', '2026-12-05', 'Manoj Tiwari', 'Conserve India', '9818555667', 'manoj@conserveindia.org', 'LinkedIn', 'CRM Development', 'Donor, volunteer & field program tracking CRM.', 350000, '2026-12-19', 'Converted', 'Phase 1 live.'],
            ['LD-1006', '2026-12-06', 'Vikram Singhania', 'Singhania Motors', '9811229988', 'vikram@singhaniamotors.in', 'Cold Call', 'CRM Development', 'Automobile dealership lead & service booking CRM.', 290000, '2026-12-16', 'Quotation Sent', 'Awaiting MD sign-off.'],
            ['LD-1007', '2026-12-07', 'Pooja Bhatia', 'Bhatia Dental Clinics', '9876501234', 'pooja@bhatiadental.in', 'Website', 'Company Website Development', 'Multi-branch clinic website with online appointment booking.', 120000, '2026-12-17', 'Follow-up', 'Requested sample healthcare designs.'],
            ['LD-1008', '2026-12-08', 'Tarun Khanna', 'Khanna Exports', '9810887766', 'tarun@khannaexports.com', 'IndiaMART', 'Inventory Management System', 'Export order & container tracking portal.', 380000, '2026-12-18', 'Contacted', 'Discovery call completed.'],
            ['LD-1009', '2026-12-09', 'Anjali Menon', 'GreenLeaf Organics', '9845011992', 'anjali@greenleaforganics.in', 'WhatsApp', 'Mobile Application', 'Subscription milk & organic grocery delivery app.', 480000, '2026-12-20', 'New', 'Inbound WhatsApp inquiry.'],
            ['LD-1010', '2026-12-10', 'Sandeep Kulkarni', 'Kulkarni Builders', '9822055443', 'sandeep@kulkarnibuilders.in', 'Referral', 'CRM Development', 'Real estate broker & site-visit CRM.', 310000, '2026-12-16', 'Quotation Sent', 'Follow up for demo feedback.'],
            ['LD-1011', '2026-12-11', 'Nitin Garg', 'Garg Jewellers', '9811900800', 'nitin@gargjewellers.in', 'Google Ads', 'Company Website Development', 'Gold rate live ticker & catalogue website.', 95000, '2026-12-14', 'Lost', 'Went with local freelancer due to budget.'],
            ['LD-1012', '2026-12-12', 'Farhan Siddiqui', 'Crescent Travels', '9820776611', 'farhan@crescenttravels.in', 'Website', 'Mobile Application', 'Corporate cab & tour booking mobile app.', 410000, '2026-12-19', 'Follow-up', 'Asked for milestone-based payment terms.'],
            ['LD-1013', '2026-12-13', 'Shweta Saxena', 'Saxena Diagnostics', '9818123123', 'shweta@saxenadiagnostics.in', 'LinkedIn', 'School ERP Software', 'Lab report portal & patient SMS/WhatsApp alerts.', 240000, '2026-12-21', 'New', 'New inquiry from LinkedIn.'],
            ['LD-1014', '2026-12-14', 'Gaurav Tandon', 'Tandon Electronics', '9811654321', 'gaurav@tandonelectronics.in', 'Referral', 'Inventory Management System', 'Serial number warranty & distributor billing system.', 275000, '2026-12-18', 'Contacted', 'Demo scheduled for Friday.'],
            ['LD-1015', '2026-12-15', 'Komalpreet Kaur', 'Aura Fitness Studio', '9815044332', 'komal@aurafitness.in', 'Instagram', 'Company Website Development', 'Gym membership & trainer booking website.', 85000, '2026-12-22', 'New', 'Needs quick turnaround.'],
        ];

        $leads = [];
        foreach ($leadsData as $l) {
            $leads[$l[0]] = Lead::create([
                'lead_code' => $l[0], 'lead_date' => $l[1], 'client_name' => $l[2], 'company' => $l[3],
                'mobile' => $l[4], 'whatsapp' => '91' . $l[4], 'email' => $l[5], 'source' => $l[6],
                'category' => $l[7], 'description' => $l[8], 'budget' => $l[9],
                'follow_up_date' => $l[10], 'status' => $l[11], 'notes' => $l[12],
            ]);
        }

        $pkgData = [
            ['PKG-001', 'Corporate Website Starter', 'Website Packages', 75000, '3 Weeks', ['Up to 10 Responsive Pages', 'Admin CMS Panel', 'SEO & Speed Optimization', 'WhatsApp Chat Widget']],
            ['PKG-002', 'Enterprise Business Portal', 'Website Packages', 180000, '6 Weeks', ['Custom UI/UX Design', 'Blog & Careers Portal', 'Lead Capture CRM Sync', 'Performance Analytics']],
            ['PKG-003', 'School ERP Complete Suite', 'ERP Packages', 550000, '12 Weeks', ['Student Admission & SIS', 'Online Fee & GST Receipts', 'Attendance & Timetable', 'Exam & Report Cards']],
            ['PKG-004', 'Inventory & Billing ERP', 'ERP Packages', 420000, '10 Weeks', ['Multi-Warehouse Stock', 'Barcode & Batch Tracking', 'GST Invoicing & E-Way Bill', 'Profitability Reports']],
            ['PKG-005', 'D2C Mobile App (Android + iOS)', 'Mobile App Packages', 480000, '12 Weeks', ['Flutter Cross-Platform App', 'Product Catalog & Cart', 'Razorpay / UPI Checkout', 'Push Notifications']],
            ['PKG-006', 'Custom SaaS / CRM Architecture', 'Custom Packages', 320000, '8 Weeks', ['Requirement Discovery', 'Custom Database Schema', 'REST API & Webhooks', 'Cloud Deployment']],
        ];

        $packages = [];
        foreach ($pkgData as $p) {
            $packages[$p[0]] = Package::create([
                'code' => $p[0], 'name' => $p[1], 'category' => $p[2], 'price' => $p[3], 'duration' => $p[4], 'features' => $p[5],
            ]);
        }

        $qtnData = [
            ['QTN-2026-001', '2026-10-05', '2026-10-25', 'GSG-C01', 'Company Website Development', 'Fixed Package Pricing', 'PKG-002', [['name' => 'Enterprise Business Portal Package', 'qty' => 1, 'unit_price' => 180000], ['name' => 'Investor Relations Micro-site', 'qty' => 1, 'unit_price' => 35000]], 15000, true, 18, 'Approved'],
            ['QTN-2026-002', '2026-10-14', '2026-11-05', 'GSG-C03', 'School ERP Software', 'Fixed Package Pricing', 'PKG-003', [['name' => 'School ERP Complete Suite', 'qty' => 1, 'unit_price' => 550000], ['name' => 'Biometric Attendance Integration', 'qty' => 1, 'unit_price' => 70000]], 20000, true, 18, 'Approved'],
            ['QTN-2026-003', '2026-10-22', '2026-11-15', 'GSG-C02', 'Inventory Management System', 'Custom Module Pricing', null, [['name' => 'Warehouse & Stock Master', 'qty' => 1, 'unit_price' => 160000], ['name' => 'Purchase & Vendor Billing', 'qty' => 1, 'unit_price' => 140000], ['name' => 'Barcode & Tally Export', 'qty' => 1, 'unit_price' => 150000]], 0, true, 18, 'Approved'],
            ['QTN-2026-004', '2026-11-02', '2026-11-22', 'GSG-C04', 'Mobile Application', 'Fixed Package Pricing', 'PKG-005', [['name' => 'D2C Mobile App (Android + iOS)', 'qty' => 1, 'unit_price' => 480000], ['name' => 'Loyalty Wallet', 'qty' => 1, 'unit_price' => 60000]], 20000, true, 18, 'Approved'],
            ['QTN-2026-005', '2026-11-10', '2026-11-30', 'GSG-C05', 'CRM Development', 'Custom Module Pricing', null, [['name' => 'Donor & Grant Module', 'qty' => 1, 'unit_price' => 150000], ['name' => 'Field App API & 80G Receipts', 'qty' => 1, 'unit_price' => 200000]], 25000, false, 0, 'Approved'],
            ['QTN-2026-006', '2026-11-20', '2026-12-20', 'GSG-C06', 'Pharma B2B Order Portal', 'Custom Module Pricing', null, [['name' => 'Chemist Order & Batch Expiry', 'qty' => 1, 'unit_price' => 190000], ['name' => 'GST Credit Note Sync', 'qty' => 1, 'unit_price' => 95000]], 10000, true, 18, 'Sent'],
            ['QTN-2026-007', '2026-11-28', '2026-12-28', 'GSG-C07', 'Fleet & LR Tracking System', 'Custom Module Pricing', null, [['name' => 'Consignment LR & POD', 'qty' => 1, 'unit_price' => 210000], ['name' => 'Driver GPS & Expense App', 'qty' => 1, 'unit_price' => 180000]], 15000, true, 18, 'Approved'],
            ['QTN-2026-008', '2026-12-03', '2026-12-25', 'GSG-C08', 'Spice Mart E-Commerce Store', 'Fixed Package Pricing', 'PKG-001', [['name' => 'Corporate Website Starter', 'qty' => 1, 'unit_price' => 75000], ['name' => 'Payment Gateway Setup', 'qty' => 1, 'unit_price' => 45000]], 5000, true, 18, 'Approved'],
            ['QTN-2026-009', '2026-12-08', '2026-12-30', 'GSG-C09', 'Real Estate Lead & Booking CRM', 'Fixed Package Pricing', 'PKG-006', [['name' => 'Custom SaaS / CRM Architecture', 'qty' => 1, 'unit_price' => 320000]], 0, true, 18, 'Draft'],
            ['QTN-2026-010', '2026-12-10', '2026-12-24', 'GSG-C10', 'LMS & Mock Test Portal', 'Custom Module Pricing', null, [['name' => 'Online Test Engine', 'qty' => 1, 'unit_price' => 130000], ['name' => 'Video Course Player', 'qty' => 1, 'unit_price' => 90000]], 20000, true, 18, 'Rejected'],
        ];

        $quotations = [];
        foreach ($qtnData as $q) {
            $quotations[$q[0]] = Quotation::create([
                'quotation_number' => $q[0],
                'quotation_date' => $q[1],
                'expiry_date' => $q[2],
                'client_id' => $clients[$q[3]]->id,
                'project_name' => $q[4],
                'pricing_type' => $q[5],
                'package_id' => $q[6] ? $packages[$q[6]]->id : null,
                'items' => $q[7],
                'discount' => $q[8],
                'gst_enabled' => $q[9],
                'gst_percent' => $q[10],
                'payment_terms' => '40% Advance, 40% UAT Delivery, 20% Go-Live',
                'terms' => "1. GST applicable as per Govt norms.\n2. Delivery timeline starts after advance receipt.",
                'status' => $q[11],
                'revisions' => [['version' => 'v1.0', 'date' => $q[1], 'note' => 'Initial proposal']],
            ]);
        }

        $prjData = [
            ['GSG-P01', 'Company Website Development', 'GSG-C01', 'LD-1001', 'QTN-2026-001', '2026-10-06', '2026-10-08', '2026-10-10', '2026-11-25', '2026-11-24', 236000, 'High', 'Delivered', 100, 'Corporate website & investor relations portal for ABC Technologies.'],
            ['GSG-P02', 'School ERP Software', 'GSG-C03', 'LD-1003', 'QTN-2026-002', '2026-10-15', '2026-10-19', '2026-10-22', '2027-01-15', null, 708000, 'Critical', 'In Progress', 68, 'End-to-end School ERP with fee management, attendance & parent portal.'],
            ['GSG-P03', 'Inventory Management System', 'GSG-C02', 'LD-1002', 'QTN-2026-003', '2026-10-23', '2026-10-25', '2026-10-28', '2026-12-10', null, 531000, 'High', 'Testing', 84, 'Multi-warehouse stock, barcode billing and Tally sync for Sharma Industries.'],
            ['GSG-P04', 'Mobile Application', 'GSG-C04', 'LD-1004', 'QTN-2026-004', '2026-11-03', '2026-11-05', '2026-11-08', '2027-01-30', null, 613600, 'High', 'In Progress', 55, 'Flutter Android & iOS D2C fashion shopping app for Royal Fashion.'],
            ['GSG-P05', 'CRM Development', 'GSG-C05', 'LD-1005', 'QTN-2026-005', '2026-11-11', '2026-11-12', '2026-11-15', '2026-12-12', null, 325000, 'Medium', 'Client Review', 90, 'Donor, grant & 80G compliance CRM for Conserve India.'],
            ['GSG-P06', 'Fleet & LR Tracking System', 'GSG-C07', null, 'QTN-2026-007', '2026-11-29', '2026-12-01', '2026-12-04', '2027-02-15', null, 442500, 'High', 'Planning', 22, 'Logistics consignment LR, POD & driver tracking system.'],
            ['GSG-P07', 'Spice Mart E-Commerce Store', 'GSG-C08', null, 'QTN-2026-008', '2026-12-04', '2026-12-05', '2026-12-07', '2026-12-28', null, 135700, 'Medium', 'In Progress', 45, 'Online spice store with Razorpay checkout and shipping integration.'],
            ['GSG-P08', 'ABC Employee Intranet Upgrade', 'GSG-C01', null, null, '2026-09-01', '2026-09-03', '2026-09-05', '2026-10-05', '2026-10-04', 145000, 'Low', 'Completed', 100, 'Internal HR noticeboard & leave request portal.'],
            ['GSG-P09', 'Apex Pharma B2B Portal', 'GSG-C06', null, 'QTN-2026-006', '2026-11-22', '2026-11-25', '2026-11-28', '2026-12-14', null, 324500, 'Critical', 'On Hold', 35, 'Chemist B2B ordering portal awaiting client GST API credentials.'],
            ['GSG-P10', 'Patel Infra Client Portal', 'GSG-C09', null, 'QTN-2026-009', '2026-12-10', '2026-12-12', '2026-12-15', '2027-02-20', null, 377600, 'Medium', 'New', 10, 'Property buyer document & payment schedule portal.'],
        ];

        $projects = [];
        foreach ($prjData as $p) {
            $projects[$p[0]] = Project::create([
                'code' => $p[0], 'name' => $p[1],
                'client_id' => $clients[$p[2]]->id,
                'lead_id' => $p[3] ? $leads[$p[3]]->id : null,
                'quotation_id' => $p[4] ? $quotations[$p[4]]->id : null,
                'received_date' => $p[5], 'approval_date' => $p[6], 'start_date' => $p[7],
                'expected_delivery' => $p[8], 'actual_delivery' => $p[9], 'amount' => $p[10],
                'priority' => $p[11], 'status' => $p[12], 'progress' => $p[13], 'description' => $p[14],
            ]);
        }

        $mod1 = ProjectModule::create(['code' => 'MOD-001', 'project_id' => $projects['GSG-P02']->id, 'name' => 'Student Admission & SIS', 'description' => 'Student profiles & TC generation.', 'start_date' => '2026-10-22', 'deadline' => '2026-11-30', 'priority' => 'High', 'budget' => 180000, 'progress' => 100, 'status' => 'Completed']);
        $mod2 = ProjectModule::create(['code' => 'MOD-002', 'project_id' => $projects['GSG-P02']->id, 'name' => 'Online Fee & GST Billing', 'description' => 'Term fee plans & Razorpay receipts.', 'start_date' => '2026-11-15', 'deadline' => '2026-12-20', 'priority' => 'Critical', 'budget' => 190000, 'progress' => 75, 'status' => 'In Progress']);
        $mod3 = ProjectModule::create(['code' => 'MOD-003', 'project_id' => $projects['GSG-P03']->id, 'name' => 'Barcode Billing & Tally Sync', 'description' => 'POS barcode scan & Tally XML export.', 'start_date' => '2026-11-18', 'deadline' => '2026-12-08', 'priority' => 'Critical', 'budget' => 180000, 'progress' => 70, 'status' => 'Testing']);
        $mod4 = ProjectModule::create(['code' => 'MOD-004', 'project_id' => $projects['GSG-P04']->id, 'name' => 'Flutter Storefront & Checkout', 'description' => 'Product catalog, UPI & Razorpay.', 'start_date' => '2026-11-08', 'deadline' => '2026-12-22', 'priority' => 'High', 'budget' => 240000, 'progress' => 80, 'status' => 'In Progress']);

        Milestone::create(['code' => 'MLS-001', 'project_id' => $projects['GSG-P02']->id, 'title' => 'Phase 1: Student SIS UAT', 'due_date' => '2026-11-30', 'amount' => 212400, 'status' => 'Completed']);
        Milestone::create(['code' => 'MLS-002', 'project_id' => $projects['GSG-P02']->id, 'title' => 'Phase 2: Fee & Billing Go-Live', 'due_date' => '2026-12-22', 'amount' => 212400, 'status' => 'In Progress']);
        Milestone::create(['code' => 'MLS-003', 'project_id' => $projects['GSG-P03']->id, 'title' => 'Tally Export & Barcode UAT', 'due_date' => '2026-12-10', 'amount' => 159300, 'status' => 'Delayed']);

        $tasksData = [
            ['TSK-101', 'GSG-P02', $mod2->id, 'Design Fee Structure & Concession Schema', '2026-11-16', '2026-11-24', 16, 14, 'High', 'Done', false, false],
            ['TSK-102', 'GSG-P02', $mod2->id, 'Integrate Razorpay Webhook for Fee Receipts', '2026-12-01', '2026-12-14', 20, 22, 'Critical', 'In Progress', true, true],
            ['TSK-103', 'GSG-P02', $mod1->id, 'Build Parent Dashboard UI', '2026-12-05', '2026-12-18', 24, 12, 'High', 'In Progress', false, false],
            ['TSK-104', 'GSG-P03', $mod3->id, 'Tally Prime XML Export Generator', '2026-11-25', '2026-12-08', 24, 28, 'Critical', 'Review', true, true],
            ['TSK-105', 'GSG-P04', $mod4->id, 'UPI Intent & Razorpay Flutter SDK', '2026-12-06', '2026-12-22', 22, 10, 'Critical', 'In Progress', false, false],
            ['TSK-106', 'GSG-P05', null, '80G PDF Certificate Template', '2026-11-20', '2026-12-05', 12, 12, 'High', 'Done', false, false],
            ['TSK-107', 'GSG-P06', null, 'LR Numbering & Consignment Form', '2026-12-05', '2026-12-20', 20, 8, 'High', 'In Progress', false, false],
            ['TSK-108', 'GSG-P07', null, 'Spice Weight Variant Selector', '2026-12-08', '2026-12-17', 12, 9, 'High', 'To Do', false, false],
        ];
        foreach ($tasksData as $t) {
            Task::create([
                'code' => $t[0], 'project_id' => $projects[$t[1]]->id, 'project_module_id' => $t[2],
                'title' => $t[3], 'start_date' => $t[4], 'deadline' => $t[5],
                'est_hours' => $t[6], 'actual_hours' => $t[7], 'priority' => $t[8], 'status' => $t[9],
                'delayed' => $t[10], 'carry_forward' => $t[11],
                'subtasks' => [['title' => 'Core implementation', 'done' => $t[9] === 'Done'], ['title' => 'Client QA review', 'done' => false]],
                'comments' => ['Initial task created by Navneet'],
            ]);
        }

        $payData = [
            ['PAY-1001', 'GSG-C01', 'GSG-P01', 236000, '2026-11-26', 'Bank Transfer', 'NEFT/HDFC/882104', 'Confirmed', 'Full Settlement'],
            ['PAY-1002', 'GSG-C03', 'GSG-P02', 354000, '2026-10-20', 'Cheque', 'CHQ-441022-SBI', 'Confirmed', '50% Advance'],
            ['PAY-1003', 'GSG-C03', 'GSG-P02', 150000, '2026-12-02', 'Bank Transfer', 'NEFT/SBI/774512', 'Confirmed', 'Phase 2 Installment'],
            ['PAY-1004', 'GSG-C02', 'GSG-P03', 362400, '2026-11-28', 'Bank Transfer', 'NEFT/ICICI/551209', 'Confirmed', 'Advance + UAT'],
            ['PAY-1005', 'GSG-C04', 'GSG-P04', 314760, '2026-12-05', 'UPI', 'UPI/998877665544', 'Confirmed', 'Advance + Beta'],
            ['PAY-1006', 'GSG-C05', 'GSG-P05', 162500, '2026-11-13', 'Bank Transfer', 'NEFT/KOTAK/119988', 'Confirmed', '50% Advance'],
            ['PAY-1007', 'GSG-C07', 'GSG-P06', 177000, '2026-12-02', 'Cheque', 'CHQ-889012-PNB', 'Confirmed', '40% Advance'],
            ['PAY-1008', 'GSG-C08', 'GSG-P07', 67850, '2026-12-06', 'UPI', 'UPI/554433221100', 'Confirmed', '50% Advance'],
            ['PAY-1009', 'GSG-C01', 'GSG-P08', 145000, '2026-10-05', 'Bank Transfer', 'NEFT/HDFC/771234', 'Confirmed', 'Full Payment'],
            ['PAY-1010', 'GSG-C09', 'GSG-P10', 100000, '2026-12-13', 'Bank Transfer', 'RTGS/HDFC/102030', 'Confirmed', 'Booking Advance'],
        ];
        foreach ($payData as $p) {
            Payment::create([
                'code' => $p[0], 'client_id' => $clients[$p[1]]->id, 'project_id' => $projects[$p[2]]->id,
                'amount' => $p[3], 'payment_date' => $p[4], 'due_date' => $p[4], 'mode' => $p[5],
                'reference' => $p[6], 'status' => $p[7], 'notes' => $p[8],
            ]);
        }

        Invoice::create(['invoice_number' => 'INV-2026-001', 'client_id' => $clients['GSG-C01']->id, 'project_id' => $projects['GSG-P01']->id, 'invoice_date' => '2026-11-24', 'due_date' => '2026-11-30', 'items' => [['name' => 'Company Website Development', 'qty' => 1, 'unit_price' => 200000]], 'discount' => 0, 'gst_enabled' => true, 'gst_percent' => 18, 'payment_status' => 'Paid']);
        Invoice::create(['invoice_number' => 'INV-2026-002', 'client_id' => $clients['GSG-C03']->id, 'project_id' => $projects['GSG-P02']->id, 'invoice_date' => '2026-12-01', 'due_date' => '2026-12-15', 'items' => [['name' => 'School ERP Software - Phase 2', 'qty' => 1, 'unit_price' => 300000]], 'discount' => 0, 'gst_enabled' => true, 'gst_percent' => 18, 'payment_status' => 'Partially Paid']);
        Invoice::create(['invoice_number' => 'INV-2026-003', 'client_id' => $clients['GSG-C02']->id, 'project_id' => $projects['GSG-P03']->id, 'invoice_date' => '2026-11-28', 'due_date' => '2026-12-12', 'items' => [['name' => 'Inventory Management System', 'qty' => 1, 'unit_price' => 450000]], 'discount' => 0, 'gst_enabled' => true, 'gst_percent' => 18, 'payment_status' => 'Partially Paid']);

        Expense::create(['code' => 'EXP-001', 'project_id' => $projects['GSG-P01']->id, 'category' => 'Cloud Hosting & Domain', 'description' => 'AWS EC2 & Route53 Annual', 'amount' => 18500, 'expense_date' => '2026-10-15', 'mode' => 'Bank Transfer', 'status' => 'Approved']);
        Expense::create(['code' => 'EXP-002', 'project_id' => $projects['GSG-P02']->id, 'category' => 'Third-Party APIs', 'description' => 'SMS & WhatsApp Business API Credits', 'amount' => 14000, 'expense_date' => '2026-11-05', 'mode' => 'UPI', 'status' => 'Approved']);
        Expense::create(['code' => 'EXP-003', 'project_id' => $projects['GSG-P04']->id, 'category' => 'Software Licenses', 'description' => 'Apple Developer & Play Console fees', 'amount' => 10500, 'expense_date' => '2026-11-18', 'mode' => 'Bank Transfer', 'status' => 'Approved']);

        $tpls = [
            ['WTP-01', 'Lead Follow-up', 'Hello {client_name}, thank you for connecting with GSG WebSoft Solutions regarding {project_name}. Let us know a convenient time for a quick call today.'],
            ['WTP-02', 'Quotation Sent', 'Dear {client_name}, we have shared the quotation for {project_name}. Please review and let us know if you need any customizations.'],
            ['WTP-03', 'Project Progress', 'Hello {client_name}, update on {project_name}: current progress is {project_progress}%. Expected delivery date is {delivery_date}.'],
            ['WTP-04', 'Payment Reminder', 'Dear {client_name}, gentle reminder regarding pending payment of {pending_amount} for {project_name} (Due: {due_date}). Kindly share UTR once transferred.'],
            ['WTP-05', 'Project Completed', 'Congratulations {client_name}! {project_name} is now 100% completed and ready for handover. Thank you for partnering with GSG WebSoft Solutions.'],
        ];
        foreach ($tpls as $t) {
            WhatsappTemplate::create(['code' => $t[0], 'name' => $t[1], 'body' => $t[2]]);
        }

        WhatsappLog::create(['client_id' => $clients['GSG-C03']->id, 'template_name' => 'Project Progress', 'phone' => '919811433445', 'message' => 'Hello Dr. Kavita Joshi, update on School ERP Software: current progress is 68%. Expected delivery date is 2027-01-15.']);

        Reminder::create(['code' => 'REM-001', 'title' => 'Follow up with Singhania Motors on QTN-2026-006', 'category' => 'Quotation Follow-up', 'due_date' => '2026-12-16', 'due_time' => '11:00', 'related' => 'LD-1006', 'status' => 'Pending']);
        Reminder::create(['code' => 'REM-002', 'title' => 'Payment due from Bright Future School (Phase 2)', 'category' => 'Payment Due', 'due_date' => '2026-12-16', 'due_time' => '15:00', 'related' => 'GSG-P02', 'status' => 'Pending']);
        Reminder::create(['code' => 'REM-003', 'title' => 'Sharma Industries Tally XML UAT Sign-off', 'category' => 'Project Deadline', 'due_date' => '2026-12-10', 'due_time' => '18:00', 'related' => 'GSG-P03', 'status' => 'Pending']);
        Reminder::create(['code' => 'REM-004', 'title' => 'Weekly Client Update - Royal Fashion App', 'category' => 'Weekly Client Update', 'due_date' => '2026-12-17', 'due_time' => '10:30', 'related' => 'GSG-P04', 'status' => 'Pending']);
    }
}
