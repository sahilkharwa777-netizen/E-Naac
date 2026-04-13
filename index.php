<?php include '../includes/header.php'; ?>

<!-- Admin-specific navbar (no sidebar include — admin has its own layout) -->
<nav class="navbar navbar-expand-lg"
    style="background:linear-gradient(135deg,#0d1b4a,#1a237e);height:60px;padding:0 24px;">
    <div class="container-fluid">
        <a class="navbar-brand text-white fw-bold d-flex align-items-center gap-2" href="#">
            <div
                style="width:36px;height:36px;background:rgba(255,255,255,.12);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-shield-halved" style="font-size:1rem;"></i>
            </div>
            <span style="font-size:1rem;">ENnAC Admin</span>
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="badge px-3 py-2"
                style="background:rgba(255,255,255,.1);border-radius:8px;font-size:.78rem;color:rgba(255,255,255,.8);">
                <i class="fas fa-calendar me-1"></i> CAY: <span id="adminCAY">2024-25</span>
            </span>
            <div class="dropdown">
                <button class="btn btn-sm text-white dropdown-toggle d-flex align-items-center gap-2"
                    data-bs-toggle="dropdown" style="font-size:.88rem;">
                    <div
                        style="width:34px;height:34px;background:linear-gradient(135deg,#7c4dff,#536dfe);border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;">
                        AD</div>
                    Admin Panel
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="../auth/login.php"><i
                                class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid" style="padding:28px 32px;background:#f0f2f5;min-height:calc(100vh - 60px);">

    <!-- ===== PAGE HEADER ===== -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="font-size:1.5rem;color:#1e293b;">Admin Dashboard</h2>
            <p class="text-muted mb-0" style="font-size:.85rem;">School of AI — Semester IV — Teaching Action Plan
                Overview</p>
        </div>
        <div class="d-flex gap-2">
            <select class="form-select form-select-sm" id="filterCAY" style="width:150px;border-radius:8px;">
                <option value="2023-24">2023-24</option>
                <option value="2024-25" selected>2024-25</option>
                <option value="2025-26">2025-26</option>
            </select>
            <button class="btn btn-sm btn-outline-primary px-3" style="border-radius:8px;" onclick="refreshAdminData()">
                <i class="fas fa-sync-alt me-1"></i>Refresh
            </button>
            <button class="btn btn-sm btn-primary px-3" style="border-radius:8px;background:var(--academic-blue);"
                onclick="window.print()">
                <i class="fas fa-file-pdf me-1"></i>Export Report
            </button>
        </div>
    </div>

    <!-- ===== STATS CARDS ===== -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"
                style="border-radius:14px;border-left:4px solid #1a237e !important;">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div
                        style="width:50px;height:50px;border-radius:12px;background:linear-gradient(135deg,#e8eaf6,#c5cae9);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-book" style="color:#1a237e;font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <div class="text-muted"
                            style="font-size:.72rem;text-transform:uppercase;font-weight:600;letter-spacing:.4px;">Total
                            Subjects</div>
                        <h3 class="fw-bold mb-0" id="statTotalSubjects">9</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"
                style="border-radius:14px;border-left:4px solid #059669 !important;">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div
                        style="width:50px;height:50px;border-radius:12px;background:linear-gradient(135deg,#d1fae5,#a7f3d0);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-check-circle" style="color:#059669;font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <div class="text-muted"
                            style="font-size:.72rem;text-transform:uppercase;font-weight:600;letter-spacing:.4px;">Plans
                            Completed</div>
                        <h3 class="fw-bold mb-0" id="statCompleted">0</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"
                style="border-radius:14px;border-left:4px solid #f59e0b !important;">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div
                        style="width:50px;height:50px;border-radius:12px;background:linear-gradient(135deg,#fef3c7,#fde68a);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-clock" style="color:#f59e0b;font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <div class="text-muted"
                            style="font-size:.72rem;text-transform:uppercase;font-weight:600;letter-spacing:.4px;">
                            Pending</div>
                        <h3 class="fw-bold mb-0" id="statPending">9</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"
                style="border-radius:14px;border-left:4px solid #8b5cf6 !important;">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div
                        style="width:50px;height:50px;border-radius:12px;background:linear-gradient(135deg,#ede9fe,#ddd6fe);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-users" style="color:#8b5cf6;font-size:1.1rem;"></i>
                    </div>
                    <div>
                        <div class="text-muted"
                            style="font-size:.72rem;text-transform:uppercase;font-weight:600;letter-spacing:.4px;">
                            Faculty</div>
                        <h3 class="fw-bold mb-0" id="statFaculty">5</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== PROGRESS BAR ===== -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0" style="font-size:.95rem;">Overall Completion</h6>
                <span class="fw-bold" style="color:var(--academic-blue);font-size:.95rem;"
                    id="completionPercent">0%</span>
            </div>
            <div class="progress" style="height:12px;border-radius:8px;background:#e2e8f0;">
                <div class="progress-bar" id="completionBar" role="progressbar"
                    style="width:0%;border-radius:8px;background:linear-gradient(90deg,#1a237e,#3949ab);transition:width .8s ease;">
                </div>
            </div>
        </div>
    </div>

    <!-- ===== FACULTY-WISE OVERVIEW ===== -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
        <div class="card-header bg-white border-bottom px-4 py-3 d-flex align-items-center gap-3"
            style="border-radius:14px 14px 0 0;">
            <div
                style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#1a237e,#283593);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-users text-white" style="font-size:.9rem;"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-0">Faculty-wise Completion Status</h6>
                <small class="text-muted">Per-faculty breakdown for the selected academic year</small>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" id="facultyTable">
                    <thead>
                        <tr style="background:#f8fafc;">
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                #</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                Faculty Name</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                Faculty ID</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                Assigned Subjects</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                Completed</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                Progress</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                Status</th>
                        </tr>
                    </thead>
                    <tbody id="facultyTableBody">
                        <!-- Rendered by JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ===== SUBJECT-WISE DETAILS ===== -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
        <div class="card-header bg-white border-bottom px-4 py-3 d-flex align-items-center gap-3"
            style="border-radius:14px 14px 0 0;">
            <div
                style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#059669,#10b981);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-list-check text-white" style="font-size:.9rem;"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-0">Subject-wise Plan Details</h6>
                <small class="text-muted">All subjects with individual course outcome progress</small>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0" id="subjectTable">
                    <thead>
                        <tr style="background:#f8fafc;">
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                #</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                Subject</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                Code</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                Type</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                Faculty</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                COs</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                COs Filled</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                Last Saved</th>
                            <th
                                style="padding:14px 20px;font-size:.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid #e2e8f0;">
                                Status</th>
                        </tr>
                    </thead>
                    <tbody id="subjectTableBody">
                        <!-- Rendered by JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div><!-- /container -->

<style>
    :root {
        --academic-blue: #1a237e;
    }

    body {
        font-family: 'Inter', sans-serif;
    }

    .admin-row:hover {
        background: #f8faff;
    }

    .admin-row td {
        padding: 14px 20px !important;
        font-size: .85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .progress-sm {
        height: 8px;
        border-radius: 6px;
        background: #e2e8f0;
    }

    .progress-sm .progress-bar {
        border-radius: 6px;
        transition: width .6s ease;
    }
</style>

<script>
    // ================================================================
    //  SHARED SUBJECT DATA (identical to action-plan/index.php)
    // ================================================================
    const SUBJECTS_DB = {
        'CSG5_01001': { name: 'Java Programming', code: 'CSG5.01001', faculty: 'Rajesh Bhise', type: 'LW', cosCount: 5 },
        'AIM5_03001': { name: 'Advance Data Science, AI & ML', code: 'AIM5.03001', faculty: 'Sagar Shah', type: 'KL', cosCount: 5 },
        'AIM5_03002': { name: 'Advance DS, AI & ML Lab', code: 'AIM5.03002', faculty: 'Sagar Shah', type: 'LW', cosCount: 5 },
        'CSG5_02005': { name: 'Analysis of Algorithm', code: 'CSG5.02005', faculty: 'Sagar Shah', type: 'KL', cosCount: 5 },
        'DSC5_02004': { name: 'Data Integration & Processing', code: 'DSC5.02004', faculty: 'Akash Kadam', type: 'LW', cosCount: 5 },
        'CSG5_02003': { name: 'Computer Networks', code: 'CSG5.02003', faculty: 'Pranav More', type: 'KL', cosCount: 5 },
        'CSG5_02004': { name: 'Computer Networks Lab', code: 'CSG5.02004', faculty: 'Pranav More', type: 'LW', cosCount: 5 },
        'AIM5_02003': { name: 'AI for Sustainability & Ethics', code: 'AIM5.02003', faculty: 'Jyoti Chawan', type: 'SD', cosCount: 5 },
        'CYB5_01001': { name: 'Introduction to Cybersecurity', code: 'CYB5.01001', faculty: 'Pranav More', type: 'KL', cosCount: 5 },
    };

    const FACULTY_LIST = [
        { id: 'FAC001', name: 'Rajesh Bhise' },
        { id: 'FAC002', name: 'Sagar Shah' },
        { id: 'FAC003', name: 'Akash Kadam' },
        { id: 'FAC004', name: 'Pranav More' },
        { id: 'FAC005', name: 'Jyoti Chawan' },
    ];

    // ================================================================
    //  CHECK PLAN COMPLETION FROM localStorage
    //  (When backend exists, replace with fetch('/api/admin/status'))
    // ================================================================
    function getSelectedCAY() {
        return document.getElementById('filterCAY').value;
    }

    function checkPlanStatus(subjectKey, cay) {
        const key = `ennac_tap_${subjectKey}_${cay}`;
        const raw = localStorage.getItem(key);
        if (!raw) return { saved: false, filledCOs: 0, totalCOs: SUBJECTS_DB[subjectKey].cosCount, savedAt: null };

        const plan = JSON.parse(raw);
        let filledCOs = 0;
        const totalCOs = SUBJECTS_DB[subjectKey].cosCount;

        // Count COs that have at least one non-empty field
        if (plan.cos) {
            Object.values(plan.cos).forEach(co => {
                if ((co.cay1 && co.cay1.trim()) || (co.cay && co.cay.trim()) || (co.cay1p && co.cay1p.trim())) {
                    filledCOs++;
                }
            });
        }

        return {
            saved: true,
            filledCOs,
            totalCOs,
            savedAt: plan.savedAt,
            faculty: plan.faculty
        };
    }

    // ================================================================
    //  RENDER FUNCTIONS
    // ================================================================
    function refreshAdminData() {
        const cay = getSelectedCAY();
        document.getElementById('adminCAY').textContent = cay;

        const subjectKeys = Object.keys(SUBJECTS_DB);
        let totalCompleted = 0;
        let totalPending = 0;
        const subjectStatuses = {};
        const facultyStats = {};

        // Initialize faculty stats
        FACULTY_LIST.forEach(f => {
            facultyStats[f.name] = { id: f.id, total: 0, completed: 0, subjects: [] };
        });

        // Compute per-subject status
        subjectKeys.forEach(key => {
            const sub = SUBJECTS_DB[key];
            const status = checkPlanStatus(key, cay);
            subjectStatuses[key] = status;

            const isComplete = status.saved && status.filledCOs >= status.totalCOs;
            if (isComplete) totalCompleted++;
            else totalPending++;

            // Add to faculty stats
            if (facultyStats[sub.faculty]) {
                facultyStats[sub.faculty].total++;
                facultyStats[sub.faculty].subjects.push({ key, name: sub.name, status });
                if (isComplete) facultyStats[sub.faculty].completed++;
            }
        });

        // Update stat cards
        document.getElementById('statTotalSubjects').textContent = subjectKeys.length;
        document.getElementById('statCompleted').textContent = totalCompleted;
        document.getElementById('statPending').textContent = totalPending;
        document.getElementById('statFaculty').textContent = FACULTY_LIST.length;

        const pct = subjectKeys.length > 0 ? Math.round((totalCompleted / subjectKeys.length) * 100) : 0;
        document.getElementById('completionPercent').textContent = pct + '%';
        document.getElementById('completionBar').style.width = pct + '%';

        // Render faculty table
        renderFacultyTable(facultyStats);
        // Render subject table
        renderSubjectTable(subjectKeys, subjectStatuses, cay);
    }

    function renderFacultyTable(facultyStats) {
        const tbody = document.getElementById('facultyTableBody');
        let html = '';
        let i = 1;

        Object.entries(facultyStats).forEach(([name, stats]) => {
            const pct = stats.total > 0 ? Math.round((stats.completed / stats.total) * 100) : 0;
            const statusBadge = pct === 100
                ? '<span class="badge px-2 py-1" style="background:#d1fae5;color:#059669;font-size:.75rem;border-radius:6px;"><i class="fas fa-check me-1"></i>All Done</span>'
                : pct > 0
                    ? '<span class="badge px-2 py-1" style="background:#fef3c7;color:#d97706;font-size:.75rem;border-radius:6px;"><i class="fas fa-clock me-1"></i>In Progress</span>'
                    : '<span class="badge px-2 py-1" style="background:#fee2e2;color:#dc2626;font-size:.75rem;border-radius:6px;"><i class="fas fa-exclamation-circle me-1"></i>Not Started</span>';

            const subjectChips = stats.subjects.map(s => {
                const isComp = s.status.saved && s.status.filledCOs >= s.status.totalCOs;
                const bg = isComp ? '#d1fae5' : '#f1f5f9';
                const col = isComp ? '#059669' : '#64748b';
                return `<span class="badge me-1 mb-1" style="background:${bg};color:${col};font-size:.7rem;border-radius:5px;font-weight:500;">${s.name}</span>`;
            }).join('');

            html += `<tr class="admin-row">
            <td class="fw-semibold text-muted">${i++}</td>
            <td>
                <div class="d-flex align-items-center gap-2">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#1a237e,#3949ab);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.75rem;">
                        ${name.split(' ').map(w => w[0]).join('')}
                    </div>
                    <div>
                        <div class="fw-semibold" style="font-size:.88rem;">${name}</div>
                        <div class="text-muted" style="font-size:.72rem;">${stats.id}</div>
                    </div>
                </div>
            </td>
            <td><span class="text-muted" style="font-size:.82rem;">${stats.id}</span></td>
            <td>
                <div style="max-width:300px;">${subjectChips}</div>
                <div class="text-muted mt-1" style="font-size:.72rem;">${stats.total} subject${stats.total !== 1 ? 's' : ''}</div>
            </td>
            <td class="fw-bold" style="font-size:.95rem;color:${pct === 100 ? '#059669' : '#1e293b'};">${stats.completed} / ${stats.total}</td>
            <td style="min-width:140px;">
                <div class="d-flex align-items-center gap-2">
                    <div class="progress progress-sm flex-grow-1">
                        <div class="progress-bar" style="width:${pct}%;background:${pct === 100 ? '#059669' : pct > 0 ? '#f59e0b' : '#e2e8f0'};"></div>
                    </div>
                    <span class="fw-semibold" style="font-size:.78rem;color:#64748b;">${pct}%</span>
                </div>
            </td>
            <td>${statusBadge}</td>
        </tr>`;
        });

        tbody.innerHTML = html;
    }

    function renderSubjectTable(subjectKeys, statuses, cay) {
        const tbody = document.getElementById('subjectTableBody');
        let html = '';
        let i = 1;

        subjectKeys.forEach(key => {
            const sub = SUBJECTS_DB[key];
            const st = statuses[key];
            const isComplete = st.saved && st.filledCOs >= st.totalCOs;
            const isPartial = st.saved && st.filledCOs > 0 && st.filledCOs < st.totalCOs;

            const statusBadge = isComplete
                ? '<span class="badge px-2 py-1" style="background:#d1fae5;color:#059669;font-size:.73rem;border-radius:6px;"><i class="fas fa-check-circle me-1"></i>Complete</span>'
                : isPartial
                    ? '<span class="badge px-2 py-1" style="background:#fef3c7;color:#d97706;font-size:.73rem;border-radius:6px;"><i class="fas fa-edit me-1"></i>Partial</span>'
                    : '<span class="badge px-2 py-1" style="background:#fee2e2;color:#dc2626;font-size:.73rem;border-radius:6px;"><i class="fas fa-times-circle me-1"></i>Not Started</span>';

            const savedAt = st.savedAt ? new Date(st.savedAt).toLocaleString() : '<span class="text-muted">—</span>';

            html += `<tr class="admin-row">
            <td class="fw-semibold text-muted">${i++}</td>
            <td>
                <div class="fw-semibold" style="font-size:.88rem;">${sub.name}</div>
            </td>
            <td><span class="badge px-2 py-1" style="background:#e8eaf6;color:var(--academic-blue);font-size:.73rem;border-radius:5px;">${sub.code}</span></td>
            <td><span class="text-muted" style="font-size:.82rem;">${sub.type}</span></td>
            <td style="font-size:.85rem;">${sub.faculty}</td>
            <td class="text-center fw-semibold">${st.totalCOs}</td>
            <td>
                <div class="d-flex align-items-center gap-2">
                    <div class="progress progress-sm" style="width:80px;">
                        <div class="progress-bar" style="width:${(st.filledCOs / st.totalCOs * 100)}%;background:${isComplete ? '#059669' : isPartial ? '#f59e0b' : '#e2e8f0'};"></div>
                    </div>
                    <span class="fw-semibold" style="font-size:.8rem;">${st.filledCOs}/${st.totalCOs}</span>
                </div>
            </td>
            <td style="font-size:.78rem;">${savedAt}</td>
            <td>${statusBadge}</td>
        </tr>`;
        });

        tbody.innerHTML = html;
    }

    // ================================================================
    //  INIT
    // ================================================================
    document.addEventListener('DOMContentLoaded', function () {
        refreshAdminData();

        document.getElementById('filterCAY').addEventListener('change', function () {
            refreshAdminData();
        });
    });
</script>

<?php include '../includes/footer.php'; ?>